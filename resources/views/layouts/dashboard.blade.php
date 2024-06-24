@extends('main', ['title' => 'Dashboard'])

@section('main-content')

<!-- Navbar -->
@include('Partials.navbar')
<!-- /.navbar -->

<!-- Main Sidebar -->
@include('Partials.sidebar')
<!--/.Main Sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="m-0">{{ $tittle }}</h3>
                </div><!-- /.col -->

            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Small boxes (Start box) -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $jumlah_pegawai }}</h3>

                            <p>Total Pegawai</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="{{ route('pegawai.index') }}" class="small-box-footer">Info lebih lengkap <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $total_sppd }}</h3>

                            <p>Total SPPD</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-filing"></i>
                        </div>
                        <a href="{{ route('sppd.index') }}" class="small-box-footer">Info lebih lengkap <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ Str::rupiah($total_perjalanan_dinas) }}</h3>

                            <p>Total Biaya Perjalanan Dinas</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-cash"></i>
                        </div>
                        <a href="{{ route('pegawai.index') }}" class="small-box-footer">Info lebih lengkap <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ Str::rupiah($total_anggaran) }}</h3>

                            <p>Total Anggaran</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-cash"></i>
                        </div>
                        <a href="{{ route('kegiatan.index') }}" class="small-box-footer">Info lebih lengkap <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <!-- /.row -->

            <div class="row">
                <div class="col-lg-6">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Grafik Anggaran Kegiatan</h3>
                        </div>
                        <div class="card-body">
                            <div id="chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Grafik SPPD Per Bulan</h3>
                        </div>
                        <div class="card-body">
                            <div id="chart_bar"></div>
                        </div>
                    </div>
                </div>
            </div>


        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
@include('partials.footer')

@endsection

@section('script')
<script src="{{ asset('achart/dist/apexcharts.min.js') }}"></script>

<link rel="stylesheet" href="{{ asset('achart/dist/apexcharts.css') }}" />

{{-- script utk Apexchart --}}
<script>
    var options = {
        series: @json($jumlah),
        chart: {
            width: 700,
            type: 'pie',
            toolbar: {
                show: true,
            },
            export: {
                png: {
                    filename: 'Grafik Anggaaran Kegiatan',
                    enabled: true
                }
            }
        },

        labels: @json($kegiatan),
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                }
            }
        }],

        tooltip: {
            y: {
                formatter: function(val) {
                    return val.toLocaleString("id-ID", {
                        style: "currency",
                        currency: "IDR"
                    });
                }
            }
        }

    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();
</script>

<script>
    var options = {
        series: [{
            name: 'Jumlah SPPD Per Bulan',
            data: @json($total_bulan)
        }],

        chart: {
            type: 'bar',
            height: 375,
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: @json($bulan),
        },

        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " SPPD"
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#chart_bar"), options);
    chart.render()
</script>
@endsection


{{-- Developed with ❤️ by Abdul Haris --}}
