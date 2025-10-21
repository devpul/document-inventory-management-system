@extends('layout')

<!-- -->
@section('title_link')
    <span class="text-md font-normal">Hardware /</span>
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
            <div class="p-6 items-center">
                <div class="bg-transparent py-0 px-4 flex justify-between items-center">
                    <h1 class="text-2xl font-semibold">List Hardwares</h1>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard.create_hardware') }}"
                        class="bg-blue-500 text-white font-semibold px-4 py-2">Create</a>
                    </div>
                </div>
            </div>

        <!-- content -->
        <main class="px-6 bg-transparent flex-1">
            <div class="bg-white rounded-2xl shadow p-6">            
                    {{-- <h2 class="text-lg font-semibold mb-4 ml-3">Dokumen Terbaru 📁</h2> --}}
                    <div class="mt-5">
                        <table class="w-full text-left border-collapse">
                            <thead class="">
                                <tr class="text-center">
                                    <th class="p-3">No</th>
                                    @if(Auth()->user()->role_id == 2)
                                    <th class="p-3">Owner</th>
                                    @endif
                                    <th class="p-3">Department</th>
                                    <th class="p-3">Ip Address</th>
                                    <th class="p-3">PC Name</th>
                                    <th class="p-3">Memory</th>
                                    <th class="p-3">Model</th>                  
                                    <th class="p-3">Merk</th>                  
                                    <th class="p-3">Tipe Monitor</th>                  
                                    <th class="p-3">Jenis</th> 
                                    <th class="col-span-3">Action</th>                 
                                </tr>
                            </thead>

                            @php $no = 1; @endphp

                            <tbody>
                                @foreach ($hardwares as $hardware)
                                    <tr class="border-t hover:bg-gray-100 text-center">
                                        <td class="p-3">{{ $no++ }}</td>
                                        @if(Auth()->user()->role_id == 2)
                                        <td class="p-3">{{ $hardware->user->nama }}</td>
                                        @endif
                                        <td class="p-3">{{ $hardware->departemen->nama_departemen }}</td>
                                        <td class="p-3">{{ $hardware->ip_address }}</td>
                                        <td class="p-3">{{ $hardware->nama_pc }}</td>
                                        <td class="p-3">
                                            @if ($hardware->memori)
                                                {{ $hardware->memori }}
                                            @else
                                                <p class="text-gray-500 italic">Belum di isi</p>
                                            @endif
                                            @error('user_id')
                                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td class="p-3">
                                            @if ($hardware->model)
                                                {{ $hardware->model }}
                                            @else
                                                <p class="text-gray-500 italic">Belum di isi</p>
                                            @endif
                                            
                                        </td>
                                        <td class="p-3">
                                            @if ($hardware->merk)
                                                {{ $hardware->merk }}
                                            @else
                                                <p class="text-gray-500 italic">Belum di isi</p>
                                            @endif
                                        </td>
                                        <td class="p-3">
                                            @if ($hardware->tipe_monitor)
                                                {{ $hardware->tipe_monitor }}
                                            @else
                                                <p class="text-gray-500 italic">Belum di isi</p>
                                            @endif
                                        </td>
                                        <td class="p-3">
                                            @if ($hardware->jenis)
                                                {{ strtoupper($hardware->jenis) }}
                                            @else
                                                <p class="text-gray-500 italic">Belum di isi</p>
                                            @endif
                                        </td>
                                        <td class="p-3 flex space-x-2 justify-center">
                                            <div>ha</div>
                                            <div>ha</div>
                                            <div>ha</div>
                                            <div>ha</div>
                                        </td>
                                    </tr> 
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
        </main>

        <!-- footer -->
        @include('partials.footer')
    </div>
@endsection
