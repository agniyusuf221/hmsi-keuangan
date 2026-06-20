<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('transactions.update', $transaction->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="tanggal" class="block font-medium text-sm text-gray-700">Tanggal</label>
                        <input id="tanggal" type="date" name="tanggal" value="{{ $transaction->tanggal }}" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="kategori" class="block font-medium text-sm text-gray-700">Kategori</label>
                        <input id="kategori" type="text" name="kategori" value="{{ $transaction->kategori }}" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="block font-medium text-sm text-gray-700">Keterangan / Deskripsi</label>
                        <input id="keterangan" type="text" name="keterangan" value="{{ $transaction->keterangan }}" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label for="jenis" class="block font-medium text-sm text-gray-700">Status Transaksi</label>
                        <select id="jenis" name="jenis" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="masuk" {{ $transaction->jenis == 'masuk' ? 'selected' : '' }}>Pemasukan (Masuk)</option>
                            <option value="keluar" {{ $transaction->jenis == 'keluar' ? 'selected' : '' }}>Pengeluaran (Keluar)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="nominal" class="block font-medium text-sm text-gray-700">Nominal (Rp)</label>
                        <input id="nominal" type="number" name="nominal" value="{{ $transaction->nominal }}" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" min="1" required>
                    </div>

                    <div class="flex items-center justify-end mt-4 space-x-3">
                        <a href="{{ route('transactions.index') }}" class="text-gray-600 hover:text-gray-900">Batal</a>
                        
                        <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Update Transaksi
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>