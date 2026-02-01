@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-paper-plane"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Total Aspirasi</span>
        <span class="info-box-number">
          {{ $stats['total'] }}
          <small>Laporan</small>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-clock"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Menunggu</span>
        <span class="info-box-number">{{ $stats['menunggu'] }}</span>
      </div>
    </div>
  </div>

  <div class="clearfix hidden-md-up"></div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-tools"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Proses</span>
        <span class="info-box-number">{{ $stats['proses'] }}</span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Selesai</span>
        <span class="info-box-number">{{ $stats['selesai'] }}</span>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header border-transparent">
        <h3 class="card-title">Statistik Aspirasi Saya</h3>
      </div>
      <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <p class="text-center">
                    <strong>Grafik Status</strong>
                </p>
                <div class="chart">
                    <canvas id="salesChart" height="180" style="height: 180px;"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <p class="text-center">
                    <strong>Persentase Progress</strong>
                </p>

                @php
                    $total = $stats['total'] > 0 ? $stats['total'] : 1;
                    $p_menunggu = ($stats['menunggu'] / $total) * 100;
                    $p_proses = ($stats['proses'] / $total) * 100;
                    $p_selesai = ($stats['selesai'] / $total) * 100;
                @endphp

                <div class="progress-group">
                    Menunggu Konfirmasi
                    <span class="float-right"><b>{{ $stats['menunggu'] }}</b>/{{ $stats['total'] }}</span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-danger" style="width: {{ $p_menunggu }}%"></div>
                    </div>
                </div>

                <div class="progress-group">
                    Sedang Diproses
                    <span class="float-right"><b>{{ $stats['proses'] }}</b>/{{ $stats['total'] }}</span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-warning" style="width: {{ $p_proses }}%"></div>
                    </div>
                </div>

                <div class="progress-group">
                    Selesai Diperbaiki
                    <span class="float-right"><b>{{ $stats['selesai'] }}</b>/{{ $stats['total'] }}</span>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-success" style="width: {{ $p_selesai }}%"></div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="card-footer">
        <div class="row">
            <div class="col-sm-3 col-6 text-center border-right">
                <span class="text-danger"><i class="fas fa-caret-right"></i> {{ round($p_menunggu) }}%</span>
                <h5 class="mb-0">{{ $stats['menunggu'] }}</h5>
                <small class="text-uppercase">Menunggu</small>
            </div>
            <div class="col-sm-3 col-6 text-center border-right">
                <span class="text-warning"><i class="fas fa-caret-right"></i> {{ round($p_proses) }}%</span>
                <h5 class="mb-0">{{ $stats['proses'] }}</h5>
                <small class="text-uppercase">Proses</small>
            </div>
            <div class="col-sm-3 col-6 text-center border-right">
                <span class="text-success"><i class="fas fa-caret-right"></i> {{ round($p_selesai) }}%</span>
                <h5 class="mb-0">{{ $stats['selesai'] }}</h5>
                <small class="text-uppercase">Selesai</small>
            </div>
            <div class="col-sm-3 col-6 text-center">
                <span class="text-info"><i class="fas fa-list"></i></span>
                <h5 class="mb-0">{{ $stats['total'] }}</h5>
                <small class="text-uppercase">Total Laporan</small>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  var pieChartCanvas = $('#salesChart').get(0).getContext('2d')
  var pieData = {
    labels: ['Menunggu', 'Proses', 'Selesai'],
    datasets: [{
        data: [{{ $stats['menunggu'] }}, {{ $stats['proses'] }}, {{ $stats['selesai'] }}],
        backgroundColor : ['#dc3545', '#ffc107', '#28a745'],
    }]
  }
  var pieOptions = {
    maintainAspectRatio : false,
    responsive : true,
    legend: { display: true, position: 'bottom' }
  }
  new Chart(pieChartCanvas, {
    type: 'doughnut',
    data: pieData,
    options: pieOptions
  })
</script>
@endpush
