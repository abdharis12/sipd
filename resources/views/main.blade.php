<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- <title>E-SPPD | {{ $tittle }}</title> --}}
    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/img/favicon-16x16.png">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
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
    {{-- Toastr --}}
    <link rel="stylesheet" href="{{ asset ('/template/plugins/toastr/toastr.min.css') }}">
    {{-- sweat alert 2 --}}
    <link rel="stylesheet" href="{{ asset ('/template/plugins/sweetalert2/sweetalert2.min.css') }}">
    {{-- trix editor --}}
    <link rel="stylesheet" type="text/css" href="{{ asset ('/template/dist/css/trix.css') }}">
    <script type="text/javascript" src="{{ asset ('/template/dist/js/trix.js') }}"></script>
    <!-- daterange picker -->
    <link rel="stylesheet" href="{{ asset('template/plugins/daterangepicker/daterangepicker.css') }}">
    {{-- my style --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
    <!-- Bootstrap 5 -->
    <script src="{{ asset ('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset ('template/plugins/popper/umd/popper.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
    <!-- ChartJS -->
    <script src="{{ asset ('template/plugins/chart.js/Chart.min.js') }}"></script>
    <!-- daterangepicker -->
    <script src="{{ asset ('template/plugins/moment/moment.min.js') }}"></script>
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
    {{-- Toastr --}}
    <script src="{{ asset ('template/plugins/toastr/toastr.min.js') }}"></script>
    {{-- sweatalert --}}
    <script src="{{ asset ('template/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    {{-- input mask --}}
    <script src="{{ asset ('template/plugins/inputmask/jquery.inputmask.min.js') }}"></script>

    <!-- Page specific script -->
    <script>
        $(function() {

            /* initialize the external events
             -----------------------------------------------------------------*/
            function ini_events(ele) {
                ele.each(function() {

                    // create an Event Object (https://fullcalendar.io/docs/event-object)
                    // it doesn't need to have a start or end
                    var eventObject = {
                        title: $.trim($(this).text()) // use the element's text as the event title
                    }

                    // store the Event Object in the DOM element so we can get to it later
                    $(this).data('eventObject', eventObject)

                    // make the event draggable using jQuery UI
                    $(this).draggable({
                        zIndex: 1070,
                        revert: true, // will cause the event to go back to its
                        revertDuration: 0 //  original position after the drag
                    })

                })
            }

            ini_events($('#external-events div.external-event'))

            /* initialize the calendar
             -----------------------------------------------------------------*/
            //Date for the calendar events (dummy data)
            var date = new Date()
            var d = date.getDate(),
                m = date.getMonth(),
                y = date.getFullYear()

            var Calendar = FullCalendar.Calendar;
            var Draggable = FullCalendar.Draggable;

            var containerEl = document.getElementById('external-events');
            var checkbox = document.getElementById('drop-remove');
            var calendarEl = document.getElementById('calendar');



            // initialize the external events
            // -----------------------------------------------------------------

            new Draggable(containerEl, {
                itemSelector: '.external-event',
                eventData: function(eventEl) {
                    return {
                        title: eventEl.innerText,
                        backgroundColor: window.getComputedStyle(eventEl, null).getPropertyValue('background-color'),
                        borderColor: window.getComputedStyle(eventEl, null).getPropertyValue('background-color'),
                        textColor: window.getComputedStyle(eventEl, null).getPropertyValue('color'),
                    };
                }
            });

            var calendar = new Calendar(calendarEl, {
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                themeSystem: 'bootstrap',
                //Random default events
                events: [{
                        title: 'All Day Event',
                        start: new Date(y, m, 1),
                        backgroundColor: '#f56954', //red
                        borderColor: '#f56954', //red
                        allDay: true
                    },
                    {
                        title: 'Long Event',
                        start: new Date(y, m, d - 5),
                        end: new Date(y, m, d - 2),
                        backgroundColor: '#f39c12', //yellow
                        borderColor: '#f39c12' //yellow
                    },
                    {
                        title: 'Meeting',
                        start: new Date(y, m, d, 10, 30),
                        allDay: false,
                        backgroundColor: '#0073b7', //Blue
                        borderColor: '#0073b7' //Blue
                    },
                    {
                        title: 'Lunch',
                        start: new Date(y, m, d, 12, 0),
                        end: new Date(y, m, d, 14, 0),
                        allDay: false,
                        backgroundColor: '#00c0ef', //Info (aqua)
                        borderColor: '#00c0ef' //Info (aqua)
                    },
                    {
                        title: 'Birthday Party',
                        start: new Date(y, m, d + 1, 19, 0),
                        end: new Date(y, m, d + 1, 22, 30),
                        allDay: false,
                        backgroundColor: '#00a65a', //Success (green)
                        borderColor: '#00a65a' //Success (green)
                    },
                    {
                        title: 'Click for Google',
                        start: new Date(y, m, 28),
                        end: new Date(y, m, 29),
                        url: 'https://www.google.com/',
                        backgroundColor: '#3c8dbc', //Primary (light-blue)
                        borderColor: '#3c8dbc' //Primary (light-blue)
                    }
                ],
                editable: true,
                droppable: true, // this allows things to be dropped onto the calendar !!!
                drop: function(info) {
                    // is the "remove after drop" checkbox checked?
                    if (checkbox.checked) {
                        // if so, remove the element from the "Draggable Events" list
                        info.draggedEl.parentNode.removeChild(info.draggedEl);
                    }
                },
            });


            calendar.render();

            // $('#calendar').fullCalendar()

            /* ADDING EVENTS */
            var currColor = '#3c8dbc' //Red by default
            // Color chooser button
            $('#color-chooser > li > a').click(function(e) {
                e.preventDefault()
                // Save color
                currColor = $(this).css('color')
                // Add color effect to button
                $('#add-new-event').css({
                    'background-color': currColor,
                    'border-color': currColor
                })
            })
            $('#add-new-event').click(function(e) {
                e.preventDefault()
                // Get value and make sure it is not null
                var val = $('#new-event').val()
                if (val.length == 0) {
                    return
                }

                // Create events
                var event = $('<div />')
                event.css({
                    'background-color': currColor,
                    'border-color': currColor,
                    'color': '#fff'
                }).addClass('external-event')
                event.text(val)
                $('#external-events').prepend(event)

                // Add draggable funtionality
                ini_events(event)

                // Remove event from text input
                $('#new-event').val('')
            })
        })
    </script>

    {{-- /Data Table --}}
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

    {{-- sweat alert 2 --}}
    <script>
        $(".swal-confirm").click(function(e) {
            id = e.target.dataset.id;

            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Anda akan menghapus data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Terhapus!',
                        'data berhasil dihapus!.',
                        'success'
                    )
                    $(`#delete${id}`).submit();
                }
            });

        });
    </script>

    {{-- Alert Success toast and Error --}}
    <script>
        @if(session() -> has('success'))
        toastr.success("{{ session('success') }}");
        @endif

        @if(session() -> has('error-data'))
        toastr.error("{{ session('error-data') }}");
        @endif
    </script>

    {{-- Number Rupiah --}}
    <script>
        function number(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }
    </script>

    {{-- Input mask Anggaran --}}
    <script>
        $(document).ready(function() {
            $('#kegiatan_nilai').inputmask()
        })
    </script>

    {{-- Input mask Jumlah --}}
    <script>
        $(document).ready(function() {
            $('#jumlah').inputmask()
        })
    </script>

    {{-- Input mask biaya transportasi --}}
    <script>
        $(document).ready(function() {
            $('#biaya_transportasi').inputmask()
        })
    </script>

    {{-- Date TimePicker --}}
    <script>
        //Date picker
        $('#tgl_berangkat').datetimepicker({
            format: 'Y/M/D'
        });
        //Date picker
        $('#tgl_kembali').datetimepicker({
            format: 'Y/M/D'
        });
        //Date picker
        $('#tgl_surat').datetimepicker({
            format: 'Y/M/D'
        });
        //Date picker
        $('#tgl_awal').datetimepicker({
            format: 'Y/M/D'
        });
        //Date picker
        $('#tgl_akhir').datetimepicker({
            format: 'Y/M/D'
        });
    </script>

    {{-- Select options --}}
    <script>
        $(document).ready(function() {
            $('.select_box select').selectpicker();
        })
    </script>

    {{-- alert data pengikut dan dasar hukum --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var pengikutElements = document.querySelectorAll(".pengikut_alert");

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
        });

        document.addEventListener("DOMContentLoaded", function() {
            var dasarElements = document.querySelectorAll(".dasar_alert");

            dasarElements.forEach(function(dasarElement) {
                if (dasarElement.innerHTML.trim() === "") {
                    Swal.fire({
                        icon: 'warning', // Ubah ikon menjadi 'warning'
                        title: 'Peringatan!', // Ubah judul menjadi 'Peringatan!'
                        text: 'Data Dasar tidak boleh kosong.'
                    }).then(function() {
                        window.location.href = '/sppd'; // Pengalihan ke halaman setelah alert ditutup
                    });
                }
            });
        });
    </script>

    {{-- Inputan Otomatis Pengikut --}}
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
        });
    </script>

    {{-- Inputan Otomatis Diperintah --}}
    <script>
        $(document).ready(function() {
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

    {{-- Input mask biaya penginapan --}}
    <script>
        $(document).ready(function() {
            $('.dd').inputmask()
        })
    </script>

    {{-- Input mask biaya kendaraan --}}
    <script>
        $(document).ready(function() {
            $('#biaya_kendaraan').inputmask()
        })
    </script>

    {{-- Input mask biaya inap --}}
    <script>
        $(document).ready(function() {
            $('#biaya_inap').inputmask()
        })
    </script>

    @yield('script')


</body>

</html>

<!-- Developed by abdul haris -->
