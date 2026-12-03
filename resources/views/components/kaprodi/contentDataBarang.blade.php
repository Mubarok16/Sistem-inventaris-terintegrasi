<main class="max-w-7xl mx-auto px-2 pb-10">
<div class="bg-white p-4 rounded-xl border border-slate-200 mb-8 flex flex-wrap gap-4 items-center shadow-sm md:justify-between">
    <form action="{{ route('data-barang-kaprodi') }}" method="GET" class="flex flex-wrap gap-2 items-center flex-grow">
        <div class="relative flex-grow max-w-md">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input name="cari_barang" class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:border-primary text-sm outline-none" placeholder="Cari nama barang" type="search" value="{{ $cari }}" maxlength="100" aria-label="Cari nama barang">
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg! text-sm font-semibold">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('data-barang-kaprodi') }}" class="text-sm text-slate-600">Reset</a>
        @endif
    </form>
    <span class="text-sm text-slate-600">Program Studi: <strong>{{ $namaProdi }}</strong></span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @forelse ($DataBarang as $dataBarang)
                <div
                    class="item-card bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                    <div class="relative h-48 overflow-hidden bg-slate-100">
                        @if ($dataBarang->img_item)
                            <img alt="{{ $dataBarang->nama_item }}" class="w-full h-full object-cover"
                                src="{{ Storage::disk('public')->url(str_replace('//', '/', $dataBarang->img_item)) }}" loading="lazy" />
                        @else
                            <div class="h-full flex items-center justify-center text-slate-400">Foto belum tersedia</div>
                        @endif
                        <div class="absolute top-3 right-3">
                            @if ($dataBarang->visibility_item === '1')
                                <span
                                    class="px-3 py-1 bg-emerald-500 text-white text-xs font-bold rounded-full shadow-sm">
                                    Visible
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-sm">
                                    Invisible
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="p-6 flex-grow">
                        <div class="mb-3">
                            <span class="py-1 text-blue-700 text-[10px] font-bold rounded uppercase">
                                {{-- {{ $dataBarang->nama_tipe_item }} --}}
                                {{ $dataBarang->merek_model }}
                            </span>
                            <h5 class="text-xl font-bold text-slate-900">
                                {{ $dataBarang->nama_item }}</h5>
                            <span
                                class="px-2 py-1 bg-gray-50 text-gray-700 text-[10px] font-bold rounded border border-gray-100 uppercase">
                                {{ $dataBarang->id_item }}
                            </span>
                        </div>
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-slate-600 text-sm gap-2">
                                <i class="fa-solid fa-warehouse w-6 text-primary text-base"></i>
                                <span>Tempat simpan: <span class="font-semibold text-slate-900">Ruang
                                        {{ $dataBarang->nama_room ?? '-' }}</span>
                                </span>
                            </div>
                            <div class="flex items-center text-slate-600 text-sm gap-2">
                                <i class="fa-solid fa-university w-6 text-primary text-base"></i>
                                <span>Lingkup Pengelolaan: <span class="font-semibold text-slate-900">
                                        {{ $dataBarang->kepemilikan_pengelolaan }}</span>
                                </span>
                            </div>
                            <div class="flex items-center text-slate-600 text-sm gap-2">
                                <i class="fa-solid fa-boxes-stacked w-6 text-primary text-base"></i>
                                <span>Tersedia: <span class="font-semibold text-slate-900">{{ $dataBarang->qty_item }}
                                        Unit</span></span>
                            </div>
                            <div class="flex items-center text-red-600 text-sm gap-2">
                                <i class="fa-solid fa-boxes-stacked w-6 text-red text-base"></i>
                                <span>Rusak: <span
                                        class="font-semibold text-slate-900">{{ $dataBarang->qty_perawatan ?? '0' }}
                                        Unit</span></span>
                            </div>
                        </div>
                        
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Tidak ada barang yang sesuai pada program studi ini.</div>
            @endforelse
        </div>
<div class="flex flex-wrap gap-3 items-center justify-between mb-12">
    <div class="text-sm text-slate-500 font-medium">Menampilkan <span class="text-slate-900 font-bold">{{ $DataBarang->count() }}</span> dari <span class="text-slate-900 font-bold">{{ $DataBarang->total() }}</span> barang</div>
    <div class="flex flex-wrap gap-2">
        @if ($DataBarang->onFirstPage())
            <button disabled class="w-10 h-10 border border-slate-200 rounded-lg text-slate-300 bg-gray-50" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
        @else
            <a href="{{ $DataBarang->previousPageUrl() }}" class="w-10 h-10 border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 bg-white" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
        @endif
        @foreach ($DataBarang->getUrlRange(max(1, $DataBarang->currentPage()-2), min($DataBarang->lastPage(), $DataBarang->currentPage()+2)) as $page => $url)
            <a href="{{ $url }}" class="w-10 h-10 border border-slate-200 rounded-lg flex items-center justify-center text-sm font-bold {{ $page == $DataBarang->currentPage() ? 'bg-primary text-white' : 'bg-white text-slate-600' }}" @if($page == $DataBarang->currentPage()) aria-current="page" @endif>{{ $page }}</a>
        @endforeach
        @if ($DataBarang->hasMorePages())
            <a href="{{ $DataBarang->nextPageUrl() }}" class="w-10 h-10 border border-slate-200 rounded-lg flex items-center justify-center text-slate-500 bg-white" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
        @else
            <button disabled class="w-10 h-10 border border-slate-200 rounded-lg text-slate-300 bg-gray-50" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
        @endif
    </div>
</div>
</main>
