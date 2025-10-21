@extends('layout')

<!-- -->
@section('title_link')
    <span class="text-md font-normal">HAHA /</span>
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
                <h1 class="text-2xl font-semibold">FORM IMPORT HARDWARE</h1>

                {{-- form --}}
                <form action="{{ route('dashboard.import_hardware') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex items-center space-x-3">
                    <button type="submit" class="bg-blue-500 text-white font-semibold px-4 py-2">Import Data</button>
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

                        @if(Auth()->user()->role_id == 1)
                        <div class="input-group flex flex-col space-y-3">
                            <label for="">User</label>
                            <input type="text" name="user_id" value="{{ $users->id }}" hidden>
                            <input value="{{ $users->nama }}" readonly>
                            @error('user_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        @endif


                        @if(Auth()->user()->role_id == 2)
                        <div class="input-group flex flex-col space-y-3">
                            <select name="user_id">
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
                            <label>Pilih Departemen:</label>
                            <select name="departemen_id" required>
                                @foreach($departemens as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->nama_departemen }} - {{ $dept->deskripsi }}</option>
                                @endforeach
                            </select>
                            @error('departemen_id')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="input-group flex flex-col space-y-3">
                            <label>Pilih Kondisi:</label>
                            <select name="kondisi" required>
                                <option value="ok">OK</option>
                                <option value="rusak">Rusak</option>
                            </select>
                            @error('kondisi')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group flex flex-col space-y-3">
                            <label>File Excel:</label>
                            <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
                        </div>
                </form>
            </div>
        </main>

        <!-- footer -->
        @include('partials.footer')
    </div>
@endsection
