<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KaprodiInventarisController extends Controller
{
    // Lingkup berasal dari akun yang login, bukan dari parameter browser.
    private function lingkup(Request $request): array
    {
        abort_unless($request->user() && $request->user()->hak_akses === 'kaprodi', 403);

        $dosen = DB::table('detail_dosen')->where('id_user', $request->user()->id_user)->first();
        $jabatan = trim((string) ($dosen->jabatan ?? ''));
        abort_if($jabatan === '' || strtolower($jabatan) === 'fakultas teknik', 403, 'Program studi akun belum diatur.');

        $prodi = DB::table('prodi')->whereRaw('LOWER(TRIM(nama_prodi)) = LOWER(?)', [$jabatan])->value('nama_prodi');
        abort_if(!$prodi, 403, 'Program studi akun tidak terdaftar.');

        return [$dosen->nama, trim($prodi)];
    }

    public function barang(Request $request)
    {
        [$user, $namaProdi] = $this->lingkup($request);
        $cari = trim($request->validate(['cari_barang' => 'nullable|string|max:100'])['cari_barang'] ?? '');

        // Gunakan rumus stok rusak yang sama dengan halaman admin.
        $perawatanAktif = DB::table('perawatan_barang')
            ->select('id_item')->selectRaw('SUM(qty_perawatan) as qty_perawatan')
            ->where('status_perawatan', '!=', 'selesai')
            ->whereNotNull('id_item')->groupBy('id_item');

        $rusakDariPengembalian = DB::table('pemeriksaan_pengembalian as pp')
            ->leftJoin('perawatan_barang as pb', 'pp.id_pemeriksaan', '=', 'pb.id_pemeriksaan')
            ->where('pp.jenis_aset', 'barang')->where('pp.qty_rusak', '>', 0)
            ->whereNull('pb.id_pemeriksaan')->whereNotNull('pp.id_item')
            ->select('pp.id_item')->selectRaw('SUM(pp.qty_rusak) as qty_rusak')->groupBy('pp.id_item');

        $DataBarang = DB::table('items')
            ->leftJoin('rooms', 'items.id_room', '=', 'rooms.id_room')
            ->leftJoinSub($perawatanAktif, 'perawatan_aktif', function ($join) {
                $join->on('items.id_item', '=', 'perawatan_aktif.id_item');
            })
            ->leftJoinSub($rusakDariPengembalian, 'rusak_pengembalian', function ($join) {
                $join->on('items.id_item', '=', 'rusak_pengembalian.id_item');
            })
            ->select('items.*', 'rooms.nama_room',
                DB::raw('(COALESCE(perawatan_aktif.qty_perawatan, 0) + COALESCE(rusak_pengembalian.qty_rusak, 0)) as qty_perawatan'))
            ->whereRaw('LOWER(TRIM(items.kepemilikan_pengelolaan)) = LOWER(?)', [$namaProdi])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->whereRaw('LOWER(items.nama_item) LIKE LOWER(?)', ['%' . $cari . '%']);
            })
            ->latest('items.created_at')->orderBy('items.id_item')->paginate(6)->appends(['cari_barang' => $cari]);

        $halaman = 'contentDataBarang';
        return view('Page_kaprodi.dashboardKaprodi', compact('halaman', 'user', 'namaProdi', 'DataBarang', 'cari'));
    }

    public function ruangan(Request $request)
    {
        [$user, $namaProdi] = $this->lingkup($request);
        $cari = trim($request->validate(['cari_ruang' => 'nullable|string|max:100'])['cari_ruang'] ?? '');

        $DataRuangan = DB::table('rooms')
            ->join('tipe_rooms', 'rooms.id_tipe_room', '=', 'tipe_rooms.id_tipe_room')
            ->select('rooms.*', 'tipe_rooms.nama_tipe_room')
            ->whereRaw('LOWER(TRIM(rooms.kepemilikan_pengelolaan)) = LOWER(?)', [$namaProdi])
            ->when($cari !== '', function ($query) use ($cari) {
                $query->whereRaw('LOWER(rooms.nama_room) LIKE LOWER(?)', ['%' . $cari . '%']);
            })
            ->latest('rooms.created_at')->orderBy('rooms.id_room')->paginate(5)->appends(['cari_ruang' => $cari]);

        $barang = DB::table('items')
            ->select('id_room', 'nama_item', 'merek_model', 'qty_item')
            ->whereIn('id_room', $DataRuangan->getCollection()->pluck('id_room'))
            ->whereRaw('LOWER(TRIM(items.kepemilikan_pengelolaan)) = LOWER(?)', [$namaProdi])
            ->orderBy('nama_item')->get()->groupBy('id_room');

        $DataRuangan->through(function ($room) use ($barang) {
            $room->items = $barang->get($room->id_room, collect());
            $room->total_items_count = $room->items->count();
            return $room;
        });

        $halaman = 'contentDataRuangan';
        return view('Page_kaprodi.dashboardKaprodi', compact('halaman', 'user', 'namaProdi', 'DataRuangan', 'cari'));
    }
}
