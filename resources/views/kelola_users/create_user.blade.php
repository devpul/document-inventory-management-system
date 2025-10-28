@extends('layout')

@section('content')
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
                        <h1 class="text-2xl font-semibold px-4">Add New User</h1>
                        <div class="flex justify-between items-center">
                            <div id="btn-group" class="flex justify-end gap-x-5 items-center px-4">
                                <button type="submit" 
                                class="bg-green-500 px-3 py-2 rounded text-white font-semibold ">
                                    Add User
                                </button>  

                                <!-- Kembali -->
                                <a href="{{ route('dashboard.manage_users') }}" 
                                class="bg-red-500 font-semibold px-3 py-2 rounded text-white">Cancel</a>
                            </div>
                        </div>
                    </div>
                    <!-- User Information Form -->
                    <div class="bg-white rounded-2xl shadow p-6">
                        <div class="flex flex-col">
                            <h1 class="text-center py-2 px-4 bg-blue-500 text-white text-xl rounded w-full">
                                User Information
                            </h1>

                            <!-- Full Name -->
                            <label class="mt-4 font-bold" for="nama">Name</label>
                            <input type="text" name="nama" placeholder="Enter your name" required>
                            <small class="text-gray-500 text-sm">Please enter your name as registered.</small>

                            <!-- Role -->
                            <label class="mt-4 font-bold" for="role_id">Role</label>
                            <select name="role_id" required>
                                <option value="1">User</option>
                                <option value="2">Admin</option>
                            </select>
                            <small class="text-gray-500 text-sm">Select the user’s access level within the system.</small>

                            <!-- Email -->
                            <label class="mt-4 font-bold" for="email">Email Address</label>
                            <input type="email" name="email" placeholder="Enter a valid email address" required>
                            <small class="text-gray-500 text-sm">This will be used for login</small>

                            <!-- Password -->
                            <label class="mt-4 font-bold" for="password">Password</label>
                            <input type="password" name="password" placeholder="Enter a secure password" required>
                            <small class="text-gray-500 text-sm">Must be at least 6 characters for security purposes.</small>

                            <!-- Phone Number -->
                            <label class="mt-4 font-bold" for="no_telepon">Phone Number</label>
                            <input type="text" name="no_telepon" placeholder="Enter your phone number">
                            <small class="text-gray-500 text-sm">Optional, used for contact verification if needed.</small>
                        </div>
                    </div>
                    </form>


                
                <!-- footer -->
                @include('partials.footer')
            </main>
        </div>
@endsection