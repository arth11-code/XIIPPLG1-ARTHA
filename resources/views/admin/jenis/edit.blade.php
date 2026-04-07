@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Edit Jenis</h1>
            <p class="text-gray-600 mt-1">Perbarui informasi jenis barang</p>
        </div>

        <!-- Form -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <form action="{{ route('jenis.update', $jenis->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6">
                    <!-- ID Jenis -->
                    <div>
                        <label for="id_jenis" class="block text-sm font-medium text-gray-700 mb-2">
                            ID Jenis
                        </label>
                        <input type="text" id="id_jenis" name="id_jenis" value="{{ $jenis->id_jenis }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                    </div>

                    <!-- Nama Jenis -->
                    <div>
                        <label for="nama_jenis" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Jenis
                        </label>
                        <input type="text" id="nama_jenis" name="nama_jenis" value="{{ $jenis->nama_jenis }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                    </div>

                    <!-- Harga Sewa -->
                    <div>
                        <label for="harga_sewa" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga Sewa (Rp)
                        </label>
                        <input type="number" id="harga_sewa" name="harga_sewa" value="{{ $jenis->harga_sewa }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status
                        </label>
                        <select id="status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="tersedia" {{ $jenis->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="tidak_tersedia" {{ $jenis->status == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                        </select>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-8 flex justify-end space-x-3">
                    <a href="{{ route('jenis.index') }}"
                       class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
