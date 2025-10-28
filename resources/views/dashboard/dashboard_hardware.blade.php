@extends('layout')

{{-- {{ dd($hardwares, $softwares) }} --}}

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
        <main class="px-6 bg-transparent flex-1 mt-5 min-h-[1500px] flex flex-col gap-y-10">
            <!-- Card-Group -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Card 1 -->
                    <div class="bg-red-500 hover:bg-red-600 transition-all duration-300 rounded-2xl shadow p-6  ">
                        <a href="{{ route('dashboard.index_hardwares') }}">
                            <h2>Total Hardwares</h2>
                            <p class="text-2xl font-bold">{{ $total_hardware }}</p>
                        </a>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-yellow-500 hover:bg-yellow-600 transition-all duration-300 rounded-2xl shadow p-6  ">
                        <a href="{{ route('dashboard.index_softwares') }}">
                            <h2>Total Softwares</h2>
                            <p class="text-2xl font-bold">{{ $total_software }}</p>
                        </a>
                    </div>
                </div>

            <!-- Hardwares -->
            <div class="bg-white  shadow-2xl shadow-indigo-100 rounded-2xl p-6">            
                    <h2 class="flex items-center gap-x-3 text-lg font-semibold mb-4 ml-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M2.25 5.25a3 3 0 0 1 3-3h13.5a3 3 0 0 1 3 3V15a3 3 0 0 1-3 3h-3v.257c0 .597.237 1.17.659 1.591l.621.622a.75.75 0 0 1-.53 1.28h-9a.75.75 0 0 1-.53-1.28l.621-.622a2.25 2.25 0 0 0 .659-1.59V18h-3a3 3 0 0 1-3-3V5.25Zm1.5 0v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5Z" clip-rule="evenodd" />
                        </svg>
                        <span>Recent Hardwares</span>
                    </h2>
                    <div class="mt-5">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-center">
                                    <th class="p-3">Hardware</th>
                                    @if(Auth()->user()->role_id == 2)
                                    <th class="p-3">Owner</th>
                                    @endif
                                    <th class="p-3">Department</th>
                                    <th class="p-3">Ip Address</th>
                                    <th class="p-3">Memory</th>
                                    <th class="p-3">Model</th>
                                    <th class="p-3">Merk</th>
                                    <th class="p-3">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hardwares as $hardware)
                                <tr class="border-t hover:bg-gray-100 text-center">
                                    <td class="p-3">{{ strtoupper($hardware->jenis) }}</td>
                                    @if(Auth()->user()->role_id == 2)
                                    <td class="p-3">{{ implode(' ', array_slice(explode(' ', $hardware->user->nama), 0 , 2)) }}</td>
                                    @endif
                                    
                                    <td class="p-3">{{ $hardware->ip_address }}</td>
                                    <td class="p-3">{{ $hardware->memori ?? "-" }}</td>
                                    <td class="p-3">{{ $hardware->model ?? "-" }}</td>
                                    <td class="p-3">{{ $hardware->merk ?? "-" }}</td>
                                    <td class="p-3">{{ strtoupper($hardware->kondisi) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
            </div>

            <!-- Softwares -->
            <div class="bg-white shadow-2xl shadow-indigo-100 rounded-2xl  p-6">            
                    <h2 class="flex items-center gap-x-3 text-lg font-semibold mb-4 ml-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <span>Recent Softwares</span>
                    </h2>
                    <div class="mt-5">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-center">
                                    @if(Auth()->user()->role_id == 2)
                                    <th class="p-3">Software</th>
                                    <th class="p-3">Owner</th>
                                    @endif
                                    <th class="p-3">Department</th>
                                    <th class="p-3">Purchased</th>
                                    <th class="p-3">Assigned</th>
                                    <th class="p-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($softwares as $software)
                                <tr class="border-t hover:bg-gray-100 text-center">
                                    <td class="p-3">{{ $software->software_name }}</td>
                                    @if(Auth()->user()->role_id == 2)
                                    <td class="p-3">{{ implode(' ', array_slice(explode(' ', $software->user->nama), 0 , 2)) }}</td>
                                    @endif
    
                                    
                                    <td class="p-3">{{ $software->license->qty_purchased }}</td>
                                    <td class="p-3">{{ $software->license->qty_assigned }}</td>
                                    
                                    @if($software->license->status == 'active')
                                    <td class="p-3 font-semibold">✅ ACTIVE</td>
                                    @else
                                    <td class="p-3 text-red-500">{{ strtoupper($software->license->status) }}</td>
                                    @endif
                                    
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
