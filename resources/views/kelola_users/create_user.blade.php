@extends('layout')
@section('title', 'Buat User')

@section('content')
<!-- Sidebar -->
        @include('partials.sidebar')
        <!-- Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            @include('partials.header')
    
            <!-- Main -->
            <main class="px-6 relative flex-grow">
                <form action="{{ route('dashboard.manage_store_user') }}" method="POST" class="flex flex-col">
                    @csrf
                    <!-- Documents Header -->
                    <div class="p-6 flex justify-between items-center">
                        <h1 class="text-2xl font-semibold px-4">Buat User</h1>
                        <div class="flex justify-between items-center">
                            <div id="btn-group" class="flex justify-end gap-x-5 items-center px-4">
                                <button type="submit" 
                                class="bg-green-500 px-3 py-2 rounded text-white font-semibold ">
                                    Buat User
                                </button>  

                                <!-- Kembali -->
                                <a href="{{ route('dashboard.manage_users') }}" 
                                class="bg-red-500 font-semibold px-3 py-2 rounded text-white">Batalkan</a>
                            </div>
                        </div>
                    </div>
                    <!-- Table 1 -->
                    <div class="bg-white rounded-2xl shadow p-6">
                        <div class="flex flex-col">
                            <h1 class="text-center py-2 px-4 bg-blue-500 text-white text-xl rounded w-full">Informasi User</h1>
                            <label class="mt-4 font-bold" for="nama">Nama</label>
                            <input type="text" name="nama" placeholder="Masukan Nama di sini" required>
                            
                            <label class="mt-4 font-bold" for="role_id">Role</label>
                            <select name="role_id">
                                <option value="1">User</option>
                                <option value="2">Admin</option>
                            </select>

                            <label class="mt-4 font-bold" for="email">Email</label>
                            <input type="email" name="email" placeholder="Masukan Email di sini" required>

                            <label class="mt-4 font-bold" for="password">Password</label>
                            <input type="password" name="password" placeholder="Masukan Password di sini" required>

                            <label class="mt-4 font-bold" for="no_telepon">No. Telepon</label>
                            <input type="text" name="no_telepon" placeholder="Masukan No. Telepon di sini">
                        </div>  
                    
                    </div>
                </form>
                
                <!-- footer -->
                @include('partials.footer')
            </main>
        </div>
@endsection