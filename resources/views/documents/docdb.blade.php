@extends('layout')
@section('title', 'Dokumen')

@section('content')
<!-- Sidebar -->
@include('partials.sidebar')

<!-- Content -->
<div class="flex-1 flex flex-col">
    <!-- Header -->
    @include('partials.header')

    <!-- Documents Header -->
    <div class="p-6  min-h-scren">
        <!-- Sub-Header -->
        <div class="bg-transparent py-0 px-4 flex justify-between items-center mb-4">
            <h1 class="text-2xl font-semibold">Documents</h1>
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard.document_create') }}"
                   class="border border-blue-600 py-2 px-5 rounded-lg text-white bg-blue-600 font-semibold cursor-pointer hover:bg-blue-700 hover:transition duration-300">
                   Buat Dokumen
                </a>
            </div>
        </div>

        <!-- Search + Table (AJAX) -->
        <div class="bg-white shadow p-4 rounded-2xl mb-6 ">
            <!-- Search Input -->
            <div class="flex items-center space-x-4 relative  mb-4 w-[400px]" id="divSearch">
                <input id="searchInput" type="text" 
                placeholder="Cari dokumen berdasarkan nama dokumen atau tag"
                class="w-full rounded-lg px-10 py-2 text-sm border-2 focus:border-blue-400" />

                <div class="absolute right-3 text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" 
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 
                            5.196 5.196a7.5 7.5 0 0 0 
                            10.607 10.607Z" />
                    </svg>
                </div>
            </div>

            <table id="myTable" class="display">
                <thead>
                    <tr>
                        <th>Column 1</th>
                        <th>Column 2</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Row 1 Data 1</td>
                        <td>Row 1 Data 1</td>
                    </tr>
                    <tr>
                        <td>Row 2 Data 2</td>
                        <td>Row 2 Data 2</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Main -->
    <main class="px-6 relative flex-grow ">

        <!-- Footer -->
        @include('partials.footer')
    </main>

    
</div>


<!-- jQuery + DataTables JS (CDN) -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>

  <script>
    $(document).ready(function () {
        $('#myTable').DataTable();
    });
  </script>

@endsection
