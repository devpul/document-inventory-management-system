@extends('layout')
@section('title', 'Dashboard')

@section('content')
        <!-- Sidebar -->
        @include('partials.sidebar')
        <!-- Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            @include('partials.header')

            <!-- Dashboard Header -->
            <div class="p-6 items-center">
                <div class="bg-transparent py-0 px-4 flex justify-between items-center">
                    <h1 class="text-2xl font-semibold">Document Dashboard</h1>
                    <div class="flex items-center space-x-3">
                        <h2 class="font-bold text-xl">Selamat Datang <span class=" text-blue-600">{{ auth()->user()->nama }}</span> 👋</h2>
                    </div>
                </div>
            </div>
            

            <!-- Main -->
            <main class="p-6 relative flex-grow min-h-screen">
                <!-- Card-Group -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Card 1 -->
                    <div class="bg-blue-100 transition-all duration-300 rounded-2xl shadow-md p-6 ">
                        <a href="{{ route('dashboard.documents') }}">
                            <div class="flex justify-between">
                                <div>
                                    <h2 class="text-blue-700">Total Dokumen</h2>
                                    @if(auth()->user()->role_id == 1)
                                        <p class="text-2xl text-blue-700 font-bold">  {{ $total_dokumen_user }}</p>
                                    @endif
                                    @if(auth()->user()->role_id == 2)
                                        <p class="text-2xl text-blue-700 font-bold">  {{ $total_dokumen_users }}</p>
                                    @endif
                                </div> 
                                <span class="bg-blue-200 rounded-full p-3">
                                    <svg class="text-blue-700 w-[30px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z" />
                                        <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                                    </svg>
                                </span> 
                            </div>                       
                        </a>
                        
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-yellow-100 text-gray-900 transition-all duration-300 rounded-2xl shadow p-6 ">
                        <a href="{{ route('dashboard.document_shared_page') }}">
                            <div class="flex justify-between">
                                <div>
                                    <h2 class="text-yellow-700">Dibagikan</h2>
                                    <p class="text-2xl text-yellow-700 font-bold">{{ $total_dibagikan }}</p> <!-- here ........ -->
                                </div>

                                <span class="bg-yellow-200 rounded-full p-3">
                                    <svg class="text-yellow-700 w-[30px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path fill-rule="evenodd" d="M15.75 4.5a3 3 0 1 1 .825 2.066l-8.421 4.679a3.002 3.002 0 0 1 0 1.51l8.421 4.679a3 3 0 1 1-.729 1.31l-8.421-4.678a3 3 0 1 1 0-4.132l8.421-4.679a3 3 0 0 1-.096-.755Z" clip-rule="evenodd" />
                                    </svg>
                                </span> 
                            </div>
                        </a>
                    </div>

                    @if( auth()->user()->role_id == 1)
                        <div class="bg-green-100 transition-all duration-300 rounded-2xl shadow p-6 ">
                            <a>
                                 <div class="flex justify-between">
                                    <div>
                                        <h2 class="text-green-700">Total Kategori</h2>
                                        <p class="text-2xl text-green-700 font-bold">{{ $total_kategori }}</p>
                                    </div>

                                    <span class="bg-green-200 rounded-full p-3">
                                        <svg class="text-green-700 w-[30px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd" />
                                            <path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                                        </svg>
                                    </span> 
                                </div>
                            </a>
                        </div>
                    @endif

                    <!-- Card 3 -->
                    @if( auth()->user()->role_id == 2)
                        <div class="bg-emerald-500 hover:bg-emerald-600 transition-all duration-300 rounded-2xl shadow p-6 ">
                            <a href="{{ route('dashboard.manage_users') }}">
                                <h2>Total User</h2>
                                <p class="text-2xl font-bold">{{ $total_user }}</p>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Table 1 -->
                <div class="bg-white rounded-2xl shadow p-6">            
                    <h2 class="text-lg font-semibold mb-4 ml-3">Dokumen Terbaru 📁</h2>
                    <div class="mt-5">
                        <table class="w-full text-left border-collapse">
                            <thead class="">
                                <tr class="text-center">
                                    <th class="p-3 text-left">Nomor Dokumen</th>
                                    <th class="p-3">Nama Dokumen</th>
                                    {{-- <th class="p-3">Deskripsi</th> --}}
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Jenis File</th>
                                    <th class="p-3">Ukuran</th>
                                    <th class="p-3">Tanggal Upload</th>                  
                                </tr>
                            </thead>
                            <tbody>
                                <!-- user -->
                                @if(auth()->user()->role_id == 1)
                                    @forelse($dokumen_terbaru as $dokumen)
                                        <tr class="border-t hover:bg-gray-100 text-center">
                                            <td class="p-3 text-left">{{ $dokumen->nomor_dokumen }}</td>
                                            <td class="p-3">{{ $dokumen->nama_dokumen }}</td>
                                            <td class="p-3">{{ $dokumen->status }}</td>
                                            <td class="p-3">{!! getFileBadge($dokumen->file_attachment) !!}</td>
                                            <td class="p-3">{{ formatSizeUnits(getFileSizeSafe($dokumen->file_attachment)) }}</td>
                                            <td class="p-3">{{ $dokumen->log_dokumen->tanggal_dibuat->format('d M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-20">
                                                <a href="{{ route('dashboard.document_create') }}" class="text-xl text-blue-500 font-light italic">
                                                    klik di sini untuk membuat dokumen
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                @endif
                                <!-- admin -->
                                @if(auth()->user()->role_id == 2)
                                    @forelse($dokumen_terbaru_admin as $dokumen)
                                        <tr class="border-t hover:bg-gray-100 text-center">
                                            <td class="p-3 text-left">{{ $dokumen->nomor_dokumen }}</td>
                                            <td class="p-3">{{ $dokumen->nama_dokumen }}</td>
                                            <td class="p-3">{{ $dokumen->status }}</td>
                                            <td class="p-3">{!! getFileBadge($dokumen->file_attachment) !!}</td>
                                            <td class="p-3">{{ formatSizeUnits(getFileSizeSafe($dokumen->file_attachment)) }}</td>
                                            <td class="p-3">{{ $dokumen->log_dokumen->tanggal_dibuat->format('d M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-20">
                                                <a href="{{ route('dashboard.document_create') }}" class="text-xl text-blue-500 font-light italic">
                                                    klik di sini untuk membuat dokumen
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer -->
                @include('partials.footer')
            </main>
        </div>
@endsection