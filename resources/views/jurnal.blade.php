<x-app-layout>
    <div x-data="{ openModal: false }" class="space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h4 class="text-2xl font-bold text-gray-800 tracking-tight">Jurnal Buku Kas</h4>
                <p class="text-xs text-gray-400 mt-0.5">{{ $transactions->count() }} transaksi tercatat pada sistem</p>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="{{ route('transactions.export_csv') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-xs transition">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i> Export CSV
                </a>
                <button @click="openModal = true" class="bg-[#0084ff] hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-xs transition">
                    <i class="bi bi-plus-lg"></i> Tambah Transaksi
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="p-4 w-12 text-center">No</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Keterangan</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-right">Nominal</th>
                            <th class="p-4 text-right">Sisa Kas</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @foreach($transactions as $index => $trx)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 text-center text-slate-400">{{ $index + 1 }}</td>
                            <td class="p-4 whitespace-nowrap">{{ $trx->tanggal }}</td>
                            <td class="p-4 font-semibold text-slate-800">{{ $trx->kategori }}</td>
                            <td class="p-4 max-w-xs truncate text-slate-500">{{ $trx->keterangan }}</td>
                            <td class="p-4 text-center">
                                @if($trx->jenis == 'masuk')
                                    <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold"><i class="bi bi-arrow-down-left"></i> Masuk</span>
                                @else
                                    <span class="bg-rose-50 text-rose-600 px-2.5 py-1 rounded-md text-[10px] font-bold"><i class="bi bi-arrow-up-right"></i> Keluar</span>
                                @endif
                            </td>
                            <td class="p-4 text-right font-bold {{ $trx->jenis == 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $trx->jenis == 'masuk' ? '+' : '-' }}Rp {{ number_format($trx->nominal, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-right font-bold text-blue-600">
                                Rp {{ number_format($trx->sisa_kas, 0, ',', '.') }}
                            </td>
                            
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('transactions.edit', $trx->id) }}" class="bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded-md text-[10px] font-bold transition flex items-center gap-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    
                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white px-2.5 py-1 rounded-md text-[10px] font-bold transition flex items-center gap-1">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4" x-transition style="display: none;">
            <div @click.away="openModal = false" class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden p-6 space-y-4">
                <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                    <h5 class="text-sm font-bold text-slate-800">Tambah Transaksi Baru</h5>
                    <button @click="openModal = false" class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" class="space-y-3.5 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-500 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full border border-slate-200 rounded-xl p-2.5 outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-500 mb-1">Kategori Anggaran</label>
                        <input type="text" name="kategori" placeholder="Contoh: Iuran Anggota, Konsumsi" required class="w-full border border-slate-200 rounded-xl p-2.5 outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-500 mb-1">Status Transaksi</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="border border-slate-200 rounded-xl p-2.5 flex items-center justify-center gap-2 cursor-pointer hover:bg-slate-50">
                                <input type="radio" name="jenis" value="masuk" checked class="text-emerald-600"> Masuk
                            </label>
                            <label class="border border-slate-200 rounded-xl p-2.5 flex items-center justify-center gap-2 cursor-pointer hover:bg-slate-50">
                                <input type="radio" name="jenis" value="keluar" class="text-rose-600"> Keluar
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-500 mb-1">Keterangan Deskripsi</label>
                        <textarea name="keterangan" rows="2" required placeholder="Deskripsi transaksi..." class="w-full border border-slate-200 rounded-xl p-2.5 outline-none focus:border-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-500 mb-1">Nominal Saldo (Rp)</label>
                        <input type="number" name="nominal" required placeholder="Contoh: 50000" class="w-full border border-slate-200 rounded-xl p-2.5 outline-none focus:border-blue-500">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="openModal = false" class="bg-slate-100 hover:bg-slate-200 px-4 py-2.5 rounded-xl font-semibold">Batal</button>
                        <button type="submit" class="bg-[#0084ff] hover:bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>