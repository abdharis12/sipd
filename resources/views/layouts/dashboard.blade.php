@extends('main')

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
              <a href="{{ route('pegawai.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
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
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $total_sppd }}</h3>

                <p>Total Surat</p>
              </div>
              <div class="icon">
                <i class="ion ion-document-text"></i>
              </div>
              <a href="{{ route('pegawai.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ Str::rupiah($total_anggaran) }}</h3>

                <p>Total Anggaran /Tahun</p>
              </div>
              <div class="icon">
                <i class="ion ion-cash"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->

        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Hallo, Selamat Datang</h3>
          </div>
          <div class="card-body">
            <div class="row">
                <div class="col-lg-6 p-5">
                    <div id="barChart"></div>
                </div>
                <div class="col-lg-6 p-5">
                    <div id="pieChart"></div>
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
<script src="https://code.highcharts.com/highcharts.js"></script>

<script>
    Highcharts.chart('barChart', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Total SPPD per Bulan'
    },
    xAxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Des']
    },
    credits: {
        enabled: false
    },
    plotOptions: {
        column: {
            borderRadius: '25%'
        }
    },
    series: [{
        name: 'John',
        data: [5, 3, 4, 7, 2, 2, 4, 4, 6, 5, 4, 1]
    }, {
        name: 'Jane',
        data: [2, -2, -3, 2, 1, 2, 10, 9, 3, 6, 5, 4]
    }, {
        name: 'Joe',
        data: [3, 4, 4, -2, 5, 2, 1, 4, 4, 9, 4, 9]
    }]
});
</script>

<script>
    Highcharts.chart('pieChart', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Total Anggaran per Rekening'
    },
    tooltip: {
        valueSuffix: '%'
    },
    credits: {
        enabled: false
    },

    plotOptions: {
        series: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: [{
                enabled: true,
                distance: 20
            }, {
                enabled: true,
                distance: -40,
                format: '{point.percentage:.1f}%',
                style: {
                    fontSize: '1.2em',
                    textOutline: 'none',
                    opacity: 0.7
                },
                filter: {
                    operator: '>',
                    property: 'percentage',
                    value: 10
                }
            }]
        }
    },
    series: [
        {
            name: 'Percentage',
            colorByPoint: true,
            data: [
                {
                    name: 'Water',
                    y: 55.02
                },
                {
                    name: 'Fat',
                    sliced: true,
                    selected: true,
                    y: 26.71
                },
                {
                    name: 'Carbohydrates',
                    y: 1.09
                },
                {
                    name: 'Protein',
                    y: 15.5
                },
                {
                    name: 'Ash',
                    y: 1.68
                }
            ]
        }
    ]
});

</script>
@endsection


{{-- Developed with ❤️ by Abdul Haris --}}

