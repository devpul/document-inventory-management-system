<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ config('app.name') }}</title>
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Sweet Alert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DATATABLES -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

  <style>
    
    input, select, textarea{
      background-color: #eee;
      border-radius: 5px;
      transition: all 0.3s ease;
      padding: 10px 15px !important;
      outline:none;
    }

    input:focus, textarea:focus{
       padding-left:20px !important;
    }

    #divSearch{
        margin-bottom: 1.5rem !important;
    }

    thead{
        background-color: #eee !important;
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">
  
    <!-- Wrapper -->
    <div class="flex min-h-screen">
        {{-- SweetAlert untuk flash message --}}
        @if(session('welcome'))
            <script>
                Swal.fire({
                    iconHtml: '👋',
                    title: 'Halo, Selamat Datang {{ ucfirst(Auth()->user()->role->nama_role) }}',
                    text: "{{ session('welcome') }}",
                    confirmButtonColor: '#8bc34a',
                    showConfirmButton: true,   // tampilkan tombol OK
                    timer: null                // hilangkan auto close
                })
            </script>
        @endif

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    iconColor: '#8bc34a',    // hijau cerah untuk icon
                    confirmButtonColor: '#8bc34a',
                    showConfirmButton: true,   // tampilkan tombol OK
                    timer: null                // hilangkan auto close
                })
            </script>
        @endif

        @if(session('success_edit'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Edit!',
                    text: "{{ session('success_edit') }}",
                    iconColor: '#fbc02d',  // kuning tua untuk icon
                    confirmButtonColor: '#fbc02d',
                    showConfirmButton: true,   // tampilkan tombol OK
                    timer: null                // hilangkan auto close
                })
            </script>
        @endif

        @if(session('failed'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: "{{ session('failed') }}",
                    showConfirmButton: true,   // tampilkan tombol OK
                    timer: null                // hilangkan auto close
                })
            </script>
        @endif

        {{-- Konten utama --}}
        @yield('content')


        {{-- ✅ Stack script (semua script dari @push akan muncul di sini) --}}
        @stack('scripts')
    </div>
</body>
</html>
