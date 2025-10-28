
    <!-- Sidebar -->
    <aside id="aside" class="w-[165px] lg:w-[165px] bg-[#1E293B] text-white shadow-md md:block sticky top-0">
        <div id="toggle" class="p-6 text-xl font-bold border-b hidden md:block cursor-pointer">◀</div>
        {{-- <div class="logo-name p-6 text-xl font-bold border-b hidden md:block">Hardwares Inventory</div> --}}
            <nav class="p-4 space-y-7 relative">
                <!-- Dashboard Software Hardware -->
                <a href="{{ route('dashboard.index_dashboard_hardware') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 hover:text-black hover:transition">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </span>
                    <span class="logo-name ml-3 md:block hidden">Home</span>
                </a>
                <!-- Hardwares -->
                <a href="{{ route('dashboard.index_hardwares') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 hover:text-black hover:transition">
                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                    </svg>
                    <span class="logo-name ml-3 md:block hidden">Hardwares</span>
                </a>
                <!-- Softwares -->
                <a href="{{ route('dashboard.index_softwares') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 hover:text-black hover:transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="logo-name ml-3 md:block hidden">Softwares</span>
                </a> 
               
                <!-- portal -->
                <a href="{{ route('dashboard.main_menu') }}" class="flex items-center p-2 rounded-lg hover:bg-gray-100 hover:text-black hover:transition">
                    <span>
                       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                    </span>
                    <span class="logo-name ml-3 md:block hidden">Portal</span>
                </a>
                <!-- EXIT -->
                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf 
                    <button type="submit" 
                            onclick="return confirm('Anda Yakin Ingin Keluar Akun ?')" 
                            class="flex items-center p-2 rounded-lg hover:bg-red-500 hover:text-white hover:transition w-full">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                    d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                            </svg>
                        </span>
                        <span class="logo-name ml-4 md:block hidden">Exit</span>
                    </button>
                </form>
            </nav>
    </aside>

    @push('scripts')
        <script>
            const toggle = document.getElementById('toggle');
            const sidebar = document.getElementById('aside');
            const logos = document.querySelectorAll('.logo-name');

            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');

                logos.forEach(logo => {
                    logo.classList.toggle('active');
                });
            });

            
        </script>
    @endpush
