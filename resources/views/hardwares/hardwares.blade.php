@extends('layout')

@section('title_link')
    <span class="text-md font-normal">Hardware Inventory / </span>
@endsection

@section('title', 'Hardwares')

@section('content')
    {{-- Sidebar --}}
    @include('partials.sidebar_hardware')

    {{-- Konten kanan --}}
    <div class="flex-1 flex flex-col relative">
        {{-- Header --}}
        <div class="w-full">
            @include('partials.header')
        </div>

        {{-- Header Dashboard --}}
        <div class="p-6 items-center">
            <div class="bg-transparent py-0 px-4 flex justify-between items-center">
                <h1 class="text-2xl font-semibold">List Hardwares</h1>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard.create_hardware') }}"
                       class="bg-green-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-600 transition flex gap-x-3 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M12 1.5a.75.75 0 0 1 .75.75V7.5h-1.5V2.25A.75.75 0 0 1 12 1.5ZM11.25 7.5v5.69l-1.72-1.72a.75.75 0 0 0-1.06 1.06l3 3a.75.75 0 0 0 1.06 0l3-3a.75.75 0 1 0-1.06-1.06l-1.72 1.72V7.5h3.75a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3v-9a3 3 0 0 1 3-3h3.75Z" />
                        </svg>


                        <span>Import from Excel</span>   
                    </a>
                    <a href="{{ route('dashboard.manualCreate_hardware') }}"
                       class="bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-600 transition flex gap-x-3 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z" clip-rule="evenodd" />
                        </svg>

                       <span>Add New Hardware</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <main class="px-6 bg-transparent flex-1 min-h-screen">
            <div class="bg-white rounded-2xl shadow p-6">
                {{-- Search Bar + Filter --}}
                <div class="mb-6 flex justify-between items-center">
                    <div class="flex items-center relative">
                        <input type="text" id="searchInput"
                               placeholder="Cari berdasarkan IP Address / Nama PC / Merk"
                               class="border-2 rounded-lg px-4 py-2 w-[400px] focus:border-blue-400 focus:outline-none text-sm mt-1">
                        <div class="absolute right-3 text-gray-600 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 
                                      5.196 5.196a7.5 7.5 0 0 0 
                                      10.607 10.607Z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <label for="sortBy" class="font-medium">Sort By </label>
                        <select id="sortBy" class="rounded-lg px-2 py-2 border">
                            <option value="device_type">Hardware</option>
                            <option value="departemen">Department</option>
                            <option value="brand">Brand</option>
                            <option value="model">Model</option>
                            <option value="purchase_date">Purchase Date</option>
                        </select>

                        <select id="sortOrder" class="rounded-lg px-2 py-2 border">
                            <option value="asc">Ascending</option>
                            <option value="desc" selected>Descending</option>
                        </select>
                    </div>
                </div>

                <!-- modal -->



                {{-- Table --}}
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-center bg-gray-100">
                            <th class="p-3">No</th>
                            @if(Auth()->user()->role_id == 2)
                                <th class="p-3">Owner</th>
                            @endif
                            <th class="p-3">Department</th>
                            <th class="p-3">Hardware</th>
                            <th class="p-3">Brand</th>
                            <th class="p-3">Model</th>
                            <th class="p-3">Serial Number</th>
                            <th class="p-3">Purchase Date</th>
                            <th class="p-3">Warranty Expiry</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Condition</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="hardwareTableBody">
                        {{-- Akan diisi AJAX --}}
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div id="pagination" class="mb-4 mt-6 flex space-x-2 justify-center"></div>
            </div>
        </main>

        {{-- Footer --}}
        @include('partials.footer')
    </div>
@endsection

@push('scripts')
    {{-- ✅ jQuery harus paling atas --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- ✅ Script Custom --}}
    <script>
        $(document).ready(function () {
            const userRole = "{{ Auth()->user()->role_id }}";

            const route_detail = "{{ route('dashboard.detail_hardware', [':id']) }}";
            const route_edit = "{{ route('dashboard.edit_hardware', [':id']) }}";
            const route_delete = "{{ route('dashboard.delete_hardware', [':id']) }}";
            const csrfToken    = "{{ csrf_token() }}";

            let query = "";
            let currentPage = 1;

            function fetchHardwares(page = 1, q = "") {
                let sortBy = $("#sortBy").val() || 'ip_address';
                let sortOrder = $("#sortOrder").val() || 'desc';

                $.ajax({
                    url: "{{ route('dashboard.hardwares_search') }}",
                    type: "GET",
                    data: { page: page, q: q, sort_by: sortBy, sort_order: sortOrder },
                    success: function (res) {
                        let rows = "";
                        let no = res.from ?? 1;

                        if (res.data.length > 0) {
                            $.each(res.data, function (i, hw) {

                                let detailUrl = route_detail.replace(':id', hw.id);
                                let editUrl = route_edit.replace(':id', hw.id);
                                let deleteUrl = route_delete.replace(':id', hw.id);

                                rows += `
                                    <tr class="border-t hover:bg-gray-50 text-center">
                                        <td class="p-3">${no++}</td>
                                        ${userRole == 2 ? `<td class="p-3">${hw.user ? hw.user.nama : '-'}</td>` : ''}
                                        <td class="p-3">${hw.departemen ? hw.departemen.nama_departemen : '-'}</td>
                                        <td class="p-3">${hw.device_type ?? '-'}</td>
                                        <td class="p-3">${hw.brand ?? '<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                        <td class="p-3">${hw.model ?? '<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                        <td class="p-3">${hw.serial_number ?? '<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                         <td class="p-3">${hw.purchase_date ?? '<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                        <td class="p-3">${hw.waranty_expiry ??'<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                        <td class="p-3">${hw.status ??'<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                        <td class="p-3">${hw.condition ??'<span class="italic text-gray-500 text-sm">Not filled in</span>'}</td>
                                        
                                        <td class="p-3 flex space-x-2 justify-center">
                                            <!-- DETAIL --> 
                                            <a href="${detailUrl}">
                                                <div class="bg-gray-200 border flex items-center rounded-full p-2  hover:bg-gray-300 text-gray-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    </svg>
                                                </div>
                                            </a>

                                            <!-- EDIT --> 
                                            <a href="${editUrl}">
                                                <div class="bg-yellow-200 border flex items-center rounded-full p-2  hover:bg-yellow-300 text-yellow-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                    </svg>
                                                </div>
                                            </a>

                                            <!-- DELETE -->
                                            <form action="${deleteUrl}" method="POST">
                                                <input type="hidden" name="_token" value="${csrfToken}">
                                                <input type="hidden" name="_method" value="DELETE">

                                                <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">
                                                    <div class="bg-red-200 border flex items-center rounded-full p-2  hover:bg-red-300 text-red-600 ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                        </svg>
                                                    </div>
                                                </button>
                                            </form>
                                        </td>   
                                    </tr>
                                `;
                            });
                        } else {
                            rows = `<tr><td colspan="11" class="py-10 text-center text-gray-500">Tidak ada data ditemukan</td></tr>`;
                        }

                        $("#hardwareTableBody").html(rows);

                        // Pagination
                        let pagination = "";
                        for (let i = 1; i <= res.last_page; i++) {
                            pagination += `<button data-page="${i}" class="px-3 py-1 border rounded ${i == res.current_page ? 'bg-blue-600 text-white' : ''}">${i}</button>`;
                        }
                        $("#pagination").html(pagination);
                    },
                    error: function (xhr) {
                        console.error("AJAX error:", xhr.responseText);
                    }
                });
            }

            // Load awal
            fetchHardwares();

            // Search realtime
            $("#searchInput").on("keyup", function () {
                query = $(this).val();
                fetchHardwares(1, query);
            });

            // Sort
            $("#sortBy, #sortOrder").on("change", function () {
                fetchHardwares(1, query);
            });

            // Pagination
            $(document).on("click", "#pagination button", function () {
                currentPage = $(this).data("page");
                fetchHardwares(currentPage, query);
            });
        });
    </script>
@endpush
