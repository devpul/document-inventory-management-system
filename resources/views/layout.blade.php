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
      background-color: #f8fafc;;
      border-radius: 5px;
      transition: all 0.3s ease;
      padding: 10px 15px !important;
      outline:none;
      border:1px solid #ebecee;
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

    #aside{
        transition: all 0.3s ease;
    }
    

    #aside.active{
        width: 70px;
        transition: all 0.3s ease;
    }

    #aside .logo-name.active{
        display: none;
        transition: all 0.3s ease;
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">
  
    <!-- Wrapper -->
    <div class="flex min-h-screen relative">
        {{-- SweetAlert untuk flash message --}}
        @if(session('welcome'))
            <script>
                Swal.fire({
                    iconHtml: '👋',
                    title: 'Halo, Selamat Datang {{ ucfirst(Auth()->user()->role->nama_role) }}',
                    text: "{{ session('welcome') }}",
                    confirmButtonColor: '#8bc34a',
                    showConfirmButton: true,   
                    timer: null               
                })
            </script>
        @endif

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    iconColor: '#8bc34a',   
                    confirmButtonColor: '#8bc34a',
                    showConfirmButton: true,   
                    timer: null               
                })
            </script>
        @endif

        @if(session('success_edit'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Edit!',
                    text: "{{ session('success_edit') }}",
                    iconColor: '#fbc02d',  
                    confirmButtonColor: '#fbc02d',
                    showConfirmButton: true, 
                    timer: null             
                })
            </script>
        @endif

        @if(session('failed'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: "{{ session('failed') }}",
                    showConfirmButton: true,   
                    timer: null              
                })
            </script>
        @endif

        {{-- Konten utama --}}
        @yield('content')


        <!-- stack script -->
        @stack('scripts')
    </div>
</body>
</html>
