<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('vendors/font-awesome/css/font-awesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">

    <!-- select -->
    <link rel="stylesheet" href="{{ asset('vendors/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/select2-bootstrap-theme/select2-bootstrap.min.css') }}">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Flatpickr Theme (opcional, ejemplo: material_blue) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">

    <!-- datatable -->
    <link rel="stylesheet" href="{{ asset('vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertical-light/style.css') }}">
    <!-- ajax query -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- chart -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/imprimir.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}">
    <title>Sistema Administrador</title>
    <style>
        @media (max-width: 576px) {

            #datatable-length,
            #fecha-inicio,
            #fecha-fin,
            #search-input {
                width: 100% !important;
                min-width: 0 !important;
            }

            .row.g-2>div {
                margin-bottom: 10px;
            }
        }

        .fs-13 {
            font-size: 13px !important;
        }

        .default-layout-navbar {
            box-shadow: 0 6px 24px 0 rgba(44, 62, 80, 0.07), 0 1.5px 4px 0 rgba(44, 62, 80, 0.03);
            border-radius: 12px;
            margin: 12px 8px 0 8px;
            background: #fff;
        }

        .sidebar-offcanvas {
            box-shadow: 0 6px 24px 0 rgba(44, 62, 80, 0.07), 0 1.5px 4px 0 rgba(44, 62, 80, 0.03);
            border-radius: 16px;
            background: #fff;

        }

        .dataTables_wrapper div.dataTables_filter input {
            border: 1px solid #a8a8a8 !important;
            border-radius: 15px;
        }

        .dataTables_wrapper div.dataTables_length select {
            border: 1px solid #a8a8a8;
            border-radius: 15px;
            padding: 15px;
        }

        .form-control,
        .typeahead,
        .tt-query,
        .tt-hint,
        .select2-container--default .select2-selection--single .select2-search__field,
        .select2-container--default .select2-selection--single,
        .form-select {
            border: 1px solid #c8c7c7;
            border-radius: 10px;
        }

        .modal .modal-dialog .modal-content .modal-header {
            background: #d8eeff;
        }

        .detalle-span {
            font-size: 14px;
        }

        @media (max-width: 576px) {

            .card-header h5,
            .card-header a {
                font-size: 1rem !important;
                word-break: break-word;
            }

            .card-header .badge,
            .card-header .btn {
                font-size: 0.85rem !important;
            }

            .card-header .d-flex.flex-wrap.gap-2.mt-3>span {
                display: block;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container-scroller">

        <!-- partial:partials/_navbar.html -->
        @include('include.header')
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
            @include('include.menu')
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">

                    @yield('content')


                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                @include('include.footer')
                <!-- partial -->
            </div>

            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ asset('vendors/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/misc.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <script src="{{ asset('js/jquery.cookie.js') }}"></script>
    <!-- alertsweet -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom js for this page -->
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <!-- End custom js for this page -->
    <script src="{{ asset('/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('vendors/select2/select2.min.js') }}"></script>
    <!-- DataTables Scripts -->
    <script src="{{ asset('vendors/datatables.net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('js/data-table.js') }}"></script>

    <script src="{{ asset('js/file-upload.js') }}"></script>
    <script src="{{ asset('js/select2.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>



    <script>
        // Pausar y reiniciar cada video al cerrar su modal
        $('#modalTutorialListar').on('hidden.bs.modal', function() {
            var video = document.getElementById('videoListar');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        });
        $('#modalTutorialCrear').on('hidden.bs.modal', function() {
            var video = document.getElementById('videoCrear');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        });
        $('#modalTutorialEditar').on('hidden.bs.modal', function() {
            var video = document.getElementById('videoEditar');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        });
        $('#modalTutorialEliminar').on('hidden.bs.modal', function() {
            var video = document.getElementById('videoEliminar');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        });
    </script>

    <!-- Librerías para exportación -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    @yield('script')

</body>

</html>
