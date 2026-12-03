<main class="max-w-7xl mx-auto px-2 pb-5">
<div class="bg-white p-4 rounded-xl border border-slate-200 mb-8 flex flex-wrap gap-4 items-center shadow-sm md:justify-between">
    <form action="{{ route('data-ruangan-kaprodi') }}" method="GET" class="flex flex-wrap gap-2 items-center flex-grow">
        <div class="relative flex-grow max-w-md">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input name="cari_ruang" class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-primary text-sm outline-none" placeholder="Cari nama ruangan" type="search" value="{{ $cari }}" maxlength="100" aria-label="Cari nama ruangan">
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg! text-sm font-semibold">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('data-ruangan-kaprodi') }}" class="text-sm text-slate-600">Reset</a>
        @endif
    </form>
    <span class="text-sm text-slate-600">Program Studi: <strong>{{ $namaProdi }}</strong></span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @forelse ($DataRuangan as $ruang)
                <div
                    class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm flex flex-col group hover:shadow-md transition-shadow">
                    <div class="p-6 flex-grow">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <span
                                    class="inline-block py-0.5 bg-primary/10 text-primary text-[10px] font-bold uppercase tracking-wider rounded mb-2">
                                    {{ $ruang->nama_tipe_room }}
                                </span>
                                <h5 class="text-xl font-bold text-slate-900">{{ $ruang->nama_room }}</h5>
                            </div>
                            <div class="flex gap-2">
                                @if ($ruang->kondisi_room === 'Baik')
                                    <span
                                        class="px-3 py-1 bg-emerald-500 text-white text-xs font-bold rounded-full shadow-sm">
                                        Baik
                                    </span>
                                @else
                                    <span
                                        class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-sm">
                                        Rusak
                                    </span>
                                @endif
                                @if ($ruang->visibility_room === '1')
                                    <span
                                        class="px-3 py-1 bg-emerald-500 text-white text-xs font-bold rounded-full shadow-sm">
                                        Visible
                                    </span>
                                @else
                                    <span
                                        class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-sm">
                                        Invisible
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center text-slate-600 text-sm gap-2 mb-4">
                            <i class="fa-solid fa-university w-6 text-primary text-base"></i>
                            <span>Lingkup Pengelolaan:
                                <span class="font-semibold text-slate-900">
                                    {{ $ruang->kepemilikan_pengelolaan }}
                                </span>
                            </span>
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Daftar Barang
                                </h4>
                            </div>
                            <ul class="space-y-2 p-0!">
                                @forelse($ruang->items->take(3) as $items)
                                    <li
                                        class="flex items-center justify-between group/item p-2 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <i class="fa-solid fa-box text-blue-400"></i>
                                            <span class="text-sm font-medium">{{ $items->nama_item }}
                                                ({{ $items->qty_item }} Unit)
                                            </span>
                                        </div>
                                    </li>
                                @empty
                                    <li
                                        class="flex items-center justify-between group/item p-2 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <i class="fa-solid fa-circle-xmark text-red-400"></i>
                                            <span class="text-sm font-medium text-red-500">Tidak ada barang</span>
                                        </div>
                                    </li>
                                @endforelse
                            </ul>
                            @if ($ruang->total_items_count > 3)
                                <details class="text-sm">
                                    <summary class="cursor-pointer text-blue-600">Lebih banyak ({{ $ruang->total_items_count - 3 }})</summary>
                                    <ul class="space-y-2 p-0! mt-2">
                                        @foreach ($ruang->items->slice(3) as $items)
                                            <li class="p-2 rounded-lg bg-slate-50 flex items-center gap-3">
                                                <i class="fa-solid fa-box text-blue-400"></i>
                                                <span>{{ $items->nama_item }} ({{ $items->qty_item }} Unit)</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 mt-auto flex gap-2">
                        @if ($ruang->gambar_room)
                            <button type="button" data-bs-toggle="modal" data-bs-target="#kaprodiRoomPhoto{{ $loop->index }}" class="w-full py-2.5 bg-white hover:bg-blue-600 hover:text-white text-primary border border-slate-200 rounded-lg! flex items-center justify-center gap-2 text-sm font-semibold">
                                <i class="fa-solid fa-images"></i> Lihat foto ruangan
                            </button>
                        @else
                            <span class="text-sm text-slate-500">Foto belum tersedia</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Tidak ada ruangan yang sesuai pada program studi ini.</div>
            @endforelse
        </div>
        @foreach ($DataRuangan as $ruang)
            @if ($ruang->gambar_room)
                <div class="modal fade" id="kaprodiRoomPhoto{{ $loop->index }}" tabindex="-1" aria-labelledby="kaprodiRoomPhotoTitle{{ $loop->index }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="kaprodiRoomPhotoTitle{{ $loop->index }}">{{ $ruang->nama_room }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ Storage::disk('public')->url(str_replace('//', '/', $ruang->gambar_room)) }}" alt="{{ $ruang->nama_room }}" class="img-fluid" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
<div class="flex flex-wrap gap-3 items-center justify-between mb-12">
    <div class="text-sm text-slate-500 font-medium">Menampilkan <span class="text-slate-900 font-bold">{{ $DataRuangan->count() }}</span> dari <span class="text-slate-900 font-bold">{{ $DataRuangan->total() }}</span> ruangan</div>
    <div class="flex flex-wrap gap-2">
        @if ($DataRuangan->onFirstPage())
            <button disabled class="w-10 h-10 border border-slate-200 rounded-lg text-slate-300 bg-gray-50" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
        @else
            <a href="{{ $DataRuangan->previousPageUrl() }}" class="w-10 h-10 border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 bg-white" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
        @endif
        @foreach ($DataRuangan->getUrlRange(max(1, $DataRuangan->currentPage()-2), min($DataRuangan->lastPage(), $DataRuangan->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="w-10 h-10 border border-slate-200 rounded-lg flex items-center justify-center text-sm font-bold {{ $page == $DataRuangan->currentPage() ? 'bg-primary text-white' : 'bg-white text-slate-600' }}" @if($page == $DataRuangan->currentPage()) aria-current="page" @endif>{{ $page }}</a>
        @endforeach
        @if ($DataRuangan->hasMorePages())
            <a href="{{ $DataRuangan->nextPageUrl() }}" class="w-10 h-10 border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 bg-white" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
        @else
            <button disabled class="w-10 h-10 border border-slate-200 rounded-lg text-slate-300 bg-gray-50" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
        @endif
    </div>
</div>
</main>
