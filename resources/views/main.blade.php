<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/favicon-16x16.png">

    <!-- JQuery Ui CSS -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/jquery-ui/jquery-ui.min.css') }}">
    <!-- Google Font: Source Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin="anonymous" as="font" type="font/woff2">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" as="font" type="font/woff2">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Boostraps Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset ('template/dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/summernote/summernote-bs4.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset ('template/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset ('template/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset ('template/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset ('/template/plugins/toastr/toastr.min.css') }}">
    <!-- sweat alert 2 -->
    <link rel="stylesheet" href="{{ asset ('/template/plugins/sweetalert2/sweetalert2.min.css') }}">
    <!-- trix editor -->
    <link rel="stylesheet" type="text/css" href="{{ asset ('/template/dist/css/trix.css') }}">
    <script type="text/javascript" src="{{ asset ('/template/dist/js/trix.js') }}"></script>
    <!-- my style -->
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
    @vite(['resources/css/app.css'])
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="{{ asset ('/img/me.png') }}" alt="Bepanda-ME" height="60" width="80">
    </div>
    <!-- /.Preloader -->

    <!-- All Content -->
    @yield('main-content')
    <!-- /.All Content -->

    <!-- jQuery -->
    <script src="{{ asset ('template/plugins/jquery/jquery.min.js') }}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset ('template/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap -->
    <script src="{{ asset ('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Popper -->
    <script src="{{ asset ('template/plugins/popper/umd/popper.min.js') }}"></script>
    <!-- Bootstrap Select -->
    <script src="{{ asset ('template/plugins/select2/js/select2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <!-- ChartJS -->
    <script src="{{ asset ('template/plugins/chart.js/Chart.min.js') }}"></script>
    <!-- Moment JS -->
    <script src="{{ asset ('template/plugins/moment/moment.min.js') }}"></script>
    <!-- daterangepicker -->
    <script src="{{ asset ('template/plugins/daterangepicker/daterangepicker.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset ('template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <!-- Summernote -->
    <script src="{{ asset ('template/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset ('template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset ('template/dist/js/adminlte.js') }}"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{ asset ('template/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset ('template/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <!-- Toastr -->
    <script src="{{ asset ('template/plugins/toastr/toastr.min.js') }}"></script>
    <!-- sweatalert -->
    <script src="{{ asset ('template/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- input mask -->
    <script src="{{ asset ('template/plugins/inputmask/jquery.inputmask.min.js') }}"></script>

    <!-- /Data Table -->
    <script>
        $(function() {
            $("#table1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#table1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>

      <!-- sweat alert 2 -->
      <script>
        function initializeSweetAlert() {
             $(document).on('click', '.swal-confirm', function(e) {
                 e.preventDefault();

                 var formId = $(this).data('id');
                 Swal.fire({
                     title: 'Apakah Anda yakin?',
                     text: "Data yang dihapus tidak dapat dikembalikan!",
                     icon: 'warning',
                     showCancelButton: true,
                     confirmButtonColor: '#3085d6',
                     cancelButtonColor: '#d33',
                     confirmButtonText: 'Ya, hapus!'
                 }).then((result) => {
                     if (result.isConfirmed) {
                         $('#delete' + formId).submit();
                     }
                 });
             });
         }

         // Inisialisasi pada saat dokumen siap
         $(document).ready(function() {
             initializeSweetAlert();
         });

         // Re-inisialisasi jika ada event resize atau lainnya
         $(window).resize(function() {
             initializeSweetAlert();
         });
     </script>

    <!-- Alert Success toast and Error -->
    <script>
        @if(session() -> has('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if(session() -> has('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    <!-- Number Rupiah -->
    <script>
        function number(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }
    </script>

    <!-- Input mask Anggaran -->
    <script>
        $(document).ready(function() {
            $('#kegiatan_nilai').inputmask();
            $('#jumlah').inputmask();
            $('#biaya_transportasi').inputmask();
            $('#biaya_inap').inputmask();
            $('#biaya_kendaraan').inputmask();
            $('#biaya_inap').inputmask();
        })
    </script>

    <!-- Select options -->
    <script>
        $(document).ready(function() {
            $('.select_box select').selectpicker();
        })
    </script>

    <!-- alert data pengikut dan dasar hukum -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var pengikutElements = document.querySelectorAll(".pengikut_alert");
            var dasarElements = document.querySelectorAll(".dasar_alert");

            pengikutElements.forEach(function(pengikutElement) {
                if (pengikutElement.innerHTML.trim() === "") {
                    Swal.fire({
                        icon: 'warning', // Ubah ikon menjadi 'warning'
                        title: 'Peringatan!', // Ubah judul menjadi 'Peringatan!'
                        text: 'Data Pengikut tidak boleh kosong.'
                    }).then(function() {
                        window.location.href = '/sppd'; // Pengalihan ke halaman setelah alert ditutup
                    });
                }
            });

            // Cek jika ada element Dasar Hukum yang kosong
            dasarElements.forEach(function(dasarElement) {
                if (dasarElement.innerHTML.trim() === "") {
                    Swal.fire({
                        icon: 'warning', // Ubah ikon menjadi 'warning'
                        title: 'Peringatan!', // Ubah judul menjadi 'Peringatan!'
                        text: 'Data Dasar Hukum tidak boleh kosong.'
                    }).then(function() {
                        window.location.href = '/sppd'; // Pengalihan ke halaman setelah alert ditutup
                    });
                }
            });
        });
    </script>

    <!-- Inputan Otomatis Pengikut -->
    <script>
        $(document).ready(function() {
            // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
            $('#nama_pengikut').on('change', function() {
                // Dapatkan nilai yang dipilih oleh pengguna
                var selectedOption = $(this).find('option:selected');

                // Ambil nilai NIP dan Jabatan dari atribut data
                var nip = selectedOption.data('nip');
                var jabatan = selectedOption.data('jabatan');

                // Isi nilai NIP dan Jabatan ke input sesuai
                $('#nip_pengikut').val(nip);
                $('#jabatan_pengikut').val(jabatan);
            });

            // Fungsi ini akan dipanggil saat pengguna memilih nama pengikut
            $('#nama_diperintah').on('change', function() {
                // Dapatkan nilai yang dipilih oleh pengguna
                var selectedOption = $(this).find('option:selected');

                // Ambil nilai NIP, pangkat dan Jabatan dari atribut data
                var nip = selectedOption.data('nip');
                var jabatan = selectedOption.data('jabatan');
                var pangkat = selectedOption.data('pangkat');

                // Isi nilai NIP dan Jabatan ke input sesuai
                $('#nip_diperintah').val(nip);
                $('#jabatan_diperintah').val(jabatan);
                $('#pangkat_gol_diperintah').val(pangkat);
            });
        });
    </script>

    <!-- Date TimePicker -->
    <script>
        $(function() {
            $("#tgl_berangkat").datepicker({
                dateFormat: 'yy/m/d',
            });
            $("#tgl_kembali").datepicker({
                dateFormat: 'yy/m/d',
            });
            $('#tgl_surat').datepicker({
                dateFormat: 'yy/m/d',
            });
            $('#tanggal_surat').datepicker({
                dateFormat: 'yy/m/d',
            });
            $('#tgl_awal').datepicker({
                dateFormat: 'yy/m/d',
            });
            $('#tgl_akhir').datepicker({
                dateFormat: 'yy/m/d',
            });
        });
    </script>

    @yield('script')

</body>

</html>
<!-- Developed by abdul haris -->
