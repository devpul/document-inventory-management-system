@extends('layout')
@section('title', 'Portal')

@section('content')
        {{-- @include('partials.sidebar') --}}
        <!-- Content -->
        <div class="flex-1 flex flex-col relative">
            <!-- Main -->
            <main class="p-6 mt-[10rem] lg:mt-[8rem] relative flex-grow">           
                   <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-10 mx-auto w-[80%]">
                        <!-- Documents -->
                        <a href="{{ route('dashboard.index_user') }}">
                            <div class="bg-white rounded-2xl py-[4rem] lg:py-[6rem] px-5 shadow hover:shadow-xl cursor-pointer transform hover:-translate-y-1 transition">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-blue-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    <h2 class="font-semibold text-lg text-gray-800">Document Dashboard</h2>
                                </div>
                            </div>
                        </a>

                        <!-- Hardwares -->
                        <a href="{{ route('dashboard.index_dashboard_hardware', Auth()->user()->id) }}">
                            <div class="bg-white rounded-2xl py-[4rem] lg:py-[6rem] px-5 shadow hover:shadow-xl cursor-pointer transform hover:-translate-y-1 transition">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-green-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                                    </svg>

                                    <h2 class="font-semibold text-lg text-gray-800">Hardware Inventory</h2>
                                </div>
                            </div>
                        </a>
                
                        <!-- Manage Users -->
                        @if(Auth()->user()->role_id == 2)
                        <a href="{{ route('dashboard.manage_users', Auth()->user()->id) }}">
                            <div class="bg-white rounded-2xl py-[4rem] lg:py-[6rem] px-5 shadow hover:shadow-xl cursor-pointer transform hover:-translate-y-1 transition">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-yellow-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <h2 class="font-semibold text-lg text-gray-800">Manage User</h2>
                                </div>
                            </div>
                        </a>
                        @endif
                        

                        <!-- Settings -->
                        <a href="{{ route('dashboard.setting', Auth()->user()->id) }}">
                            <div class="bg-white rounded-2xl py-[4rem] lg:py-[6rem] px-5 shadow hover:shadow-xl cursor-pointer transform hover:-translate-y-1 transition">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>

                                    <h2 class="font-semibold text-lg text-gray-800">Settings</h2>
                                </div>
                            </div>
                        </a>
                        
                    </div>
            </main>
            
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf 
                <button type="submit" 
                        onclick="return confirm('Are you sure want to leave?')" 
                        class="flex items-center rounded-lg bg-red-500 text-white px-5 py-3 absolute bottom-10 right-40 w-[127px] font-semibold text-lg hover:bg-red-600">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" 
                                d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                        </svg>
                    </span>
                    <span class="ml-3 md:block hidden">Keluar</span>
                </button>
            </form>
        </div>
@endsection