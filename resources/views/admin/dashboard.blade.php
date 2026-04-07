@extends('layouts.app')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header dengan gaya tegas -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Dashboard Admin</h1>
                <p class="text-gray-600 mt-1">Kelola data master aplikasi Anda</p>
            </div>

            <!-- Grid Card -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- CARD JENIS -->
                <div class="bg-white border-l-4 border-blue-600 shadow-md hover:shadow-lg transition-shadow duration-200 rounded-r-xl overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Data Jenis Kendaraan</h3>
                            </div>
                            <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Master</span>
                        </div>

                        <p class="text-gray-600 mb-6">Kelola jenis kendaraan yang tersedia di sistem</p>

                        <div class="flex gap-3">
                            <a href="{{ route('jenis.index') }}"
                               class="flex-1 text-center bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Lihat Data
                            </a>
                            <a href="{{ route('jenis.create') }}"
                               class="flex-1 text-center border border-blue-600 text-blue-600 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                                Tambah
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CARD PELANGGAN -->
                <div class="bg-white border-l-4 border-blue-600 shadow-md hover:shadow-lg transition-shadow duration-200 rounded-r-xl overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Data Pelanggan</h3>
                            </div>
                            <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Master</span>
                        </div>

                        <p class="text-gray-600 mb-6">Kelola data pelanggan yang terdaftar</p>

                        <div class="flex gap-3">
                            <a href="{{ route('pelanggan.index') }}"
                               class="flex-1 text-center bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Lihat Data
                            </a>
                            <a href="{{ route('pelanggan.create') }}"
                               class="flex-1 text-center border border-blue-600 text-blue-600 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors">
                                Tambah
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opsional: Info tambahan -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>© {{ date('Y') }} Sistem Manajemen Inventory</p>
            </div>
        </div>
    </div>
@endsection
