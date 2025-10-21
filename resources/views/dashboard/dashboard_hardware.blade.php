@extends('layout')

@section('title_link')
    <span class="text-md font-normal">Inventory / </span>
@endsection
<!-- -->
@section('title')
    Dashboard
@endsection

<!-- layout -->
@section('content')
    <!-- sidebar -->
    @include('partials.sidebar_hardware')

    {{-- Konten kanan --}}
    <div class="flex-1 flex flex-col relative">
        <!-- header -->
        <div class="w-full">
            @include('partials.header')
        </div>

        <!-- Dashboard Header -->
            <div class="p-6 items-center mt-5">
                <div class="bg-transparent py-0 px-4 flex justify-between items-center">
                    <h1 class="text-2xl font-semibold">Dashboard</h1>
                    <div class="flex items-center space-x-3">
                        <h2 class="font-bold text-xl">Selamat Datang <span class=" text-blue-600">{{ auth()->user()->nama }}</span> 👋</h2>                   
                    </div>
                </div>
            </div>

        <!-- content -->
        <main class="px-6 bg-transparent flex-1 mt-5">
            <!-- Card-Group -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <!-- Card 1 -->
                    <div class="bg-red-500 hover:bg-red-600 transition-all duration-300 rounded-2xl shadow p-6 ">
                        <a href="{{ route('dashboard.index_hardwares') }}">
                            <h2>Total Hardware</h2>
                            <p class="text-2xl font-bold">{{ $total_hardware }}</p>
                        </a>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-yellow-500 hover:bg-yellow-600 transition-all duration-300 rounded-2xl shadow p-6 ">
                        <a href="">
                            <h2>Dibagikan</h2>
                            <p class="text-2xl font-bold">12</p>
                        </a>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-green-500 hover:bg-green-600 transition-all duration-300 rounded-2xl shadow p-6 ">
                        <a href="">
                            <h2>Total User</h2>
                            <p class="text-2xl font-bold">12</p>
                        </a>
                    </div>
                </div>


            <div class="bg-white rounded-2xl shadow p-6">            
                    <h2 class="text-lg font-semibold mb-4 ml-3">💻 Recent Hardwares</h2>
                    <div class="mt-5">
                        <table class="w-full text-left border-collapse">
                            <thead class="">
                                <tr class="text-center">
                                    @if(Auth()->user()->role_id == 2)
                                    <th class="p-3">Owner</th>
                                    @endif
                                    <th class="p-3">Department</th>
                                    <th class="p-3">Ip Address</th>
                                    <th class="p-3">PC Name</th>
                                    <th class="p-3">Memory</th>
                                    <th class="p-3">Model</th>
                                    <th class="p-3">Merk</th>
                                    <th class="p-3">Kondisi</th>
                                    <th class="p-3">Monitor Type</th>
                                    <th class="p-3">Device</th>
                                </tr>
                            </thead>
                            <tbody>

                                {{-- @if(Auth()->user()->role_id == 2) --}}

                                @foreach ($hardwares as $hardware)
                                <tr class="border-t hover:bg-gray-100 text-center">
                                    @if(Auth()->user()->role_id == 2)
                                    <td class="p-3">{{ $hardware->user->nama }}</td>
                                    @endif
                                    
                                    <td class="p-3">{{ $hardware->departemen->deskripsi }}</td>
                                    <td class="p-3">{{ $hardware->ip_address }}</td>
                                    <td class="p-3">{{ $hardware->nama_pc }}</td>
                                    <td class="p-3">{{ $hardware->memori ?? "-" }}</td>
                                    <td class="p-3">{{ $hardware->model ?? "-" }}</td>
                                    <td class="p-3">{{ $hardware->merk ?? "-" }}</td>
                                    <td class="p-3">{{ $hardware->kondisi }}</td>
                                    <td class="p-3">{{ $hardware->tipe_monitor ?? "-" }}</td>
                                    <td class="p-3">{{ $hardware->jenis }}</td>
                                </tr>
                                @endforeach
                                {{-- @endif --}}
                                
                            </tbody>
                        </table>
                    </div>
                </div>
        </main>

        <!-- footer -->
        @include('partials.footer')
    </div>
@endsection
