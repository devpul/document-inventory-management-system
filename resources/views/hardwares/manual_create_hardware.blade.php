@extends('layout')

@section('title_link')
    <span class="text-md font-normal">Hardware Inventory / </span>
@endsection

@section('title', 'Create Hardware')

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
                <h1 class="text-2xl font-semibold mb-4">Add New Hardware</h1>

                {{-- form --}}
                <form action="{{ route('dashboard.store_hardware') }}" method="POST">
                @csrf
                <div class="flex items-center space-x-3">
                    <button type="submit" class="bg-blue-500 text-white font-semibold px-4 py-2">Save</button>
                    <a href="{{ route('dashboard.index_hardwares') }}"
                    class="bg-red-500 text-white font-semibold px-4 py-2">Cancel</a>
                </div>
            </div>
        </div>

        <!-- content -->
        <main class="px-6 bg-transparent flex-1">
            <div class="bg-white rounded-2xl shadow p-6 class=flex flex-col space-y-7">                          

                        @if ($errors->any())
                            <div class="bg-red-100 text-red-700 p-3 rounded mb-3">
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Jika role = 1 --}}
                        @if(Auth()->user()->role_id == 1)
                        <div class="input-group flex flex-col space-y-3">
                            <label for="user_id">User</label>
                            <input type="text" name="user_id" value="{{ Auth()->user()->id }}" hidden>
                            <input value="{{ $users->nama }}" readonly placeholder="Automatically filled">
                            @error('user_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        {{-- Jika role = 2 --}}
                        @if(Auth()->user()->role_id == 2)
                        <div class="input-group flex flex-col space-y-3">
                            <label for="user_id">User</label>
                            <select name="user_id" required>
                                <option value="" disabled selected>Select a user</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->nama }}</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif

                        <div class="input-group flex flex-col space-y-3">
                            <label>Department</label>
                            <select name="departemen_id" required>
                                <option value="" disabled selected>Select a department</option>
                                @foreach($departemens as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->nama_departemen }} - {{ $dept->deskripsi }}</option>
                                @endforeach
                            </select>
                            @error('departemen_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label>Status</label>
                            <select name="kondisi" required>
                                <option value="" disabled selected>Select hardware condition</option>
                                <option value="ok">GOOD</option>
                                <option value="rusak">BROKEN</option>
                            </select>
                            @error('kondisi')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="nama_pc">Device Name</label>
                            <input type="text" name="nama_pc" placeholder="e.g., Jhon Dhoe">
                            <small class="text-gray-500 text-sm">Enter the Device Name must be at least 3 characters</small>
                            @error('nama_pc')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="ip_address">IP Address</label>
                            <input type="text" name="ip_address" placeholder="e.g., 192.168.1.1 or else">
                            <small class="text-gray-500 text-sm">Enter the IP Address must be a valid IP</small>
                            @error('ip_address')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="">Memory</label>
                            <input type="text" name="memori" placeholder="e.g., 8 GB DDR4">
                            <small class="text-gray-500 text-sm">Enter memory size and type (e.g., 8 GB DDR4)</small>
                            @error('memori')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="model">Model</label>
                            <input type="text" name="model" placeholder="e.g., ThinkPad T14">
                            <small class="text-gray-500 text-sm">Enter the device model name</small>
                            @error('model')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="">Brand</label>
                            <input type="text" name="merk" placeholder="e.g., Lenovo">
                            <small class="text-gray-500 text-sm">Enter the device brand</small>
                            @error('merk')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="">Monitor Type</label>
                            <input type="text" name="tipe_monitor" placeholder="e.g., LED 24 inch">
                            <small class="text-gray-500 text-sm">Specify the monitor type and size</small>
                            @error('tipe_monitor')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label for="jenis">Device</label>
                            <select name="jenis" required>
                                <option value="" disabled selected>Select device type</option>
                                <option value="pc">PC</option>
                                <option value="laptop">LAPTOP</option>
                            </select>
                            @error('jenis')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                </form>
            </div>
        </main>
    </div>
@endsection
