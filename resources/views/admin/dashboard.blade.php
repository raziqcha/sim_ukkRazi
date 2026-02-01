@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <!-- Statistics Cards Row -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalSiswa ?? 0 }}</h3>
                    <p>Total Siswa</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('admin.siswa.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $aspirasiSelesai ?? 0 }}</h3>
                    <p>Aspirasi Selesai</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="{{ route('admin.aspirasi.index', ['status' => 'Selesai']) }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $aspirasiProses ?? 0 }}</h3>
                    <p>Aspirasi Diproses</p>
                </div>
                <div class="icon">
                    <i class="fas fa-spinner"></i>
                </div>
                <a href="{{ route('admin.aspirasi.index', ['status' => 'Proses']) }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalAspirasi ?? 0 }}</h3>
                    <p>Total Aspirasi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-list"></i>
                </div>
                <a href="{{ route('admin.aspirasi.index') }}" class="small-box-footer">
                    Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Aspirations Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title text-bold"><i class="fas fa-history mr-1"></i> Aspirasi Terbaru</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    @if (isset($recentAspirasi) && $recentAspirasi->count() > 0)
                        <table class="table table-striped table-valign-middle">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentAspirasi as $aspirasi)
                                    <tr>
                                        <td>{{ $aspirasi->siswa->Nama ?? 'N/A' }}</td>
                                        <td>{{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</td>
                                        <td>
                                            @if ($aspirasi->status === 'Menunggu')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif ($aspirasi->status === 'Proses')
                                                <span class="badge badge-info">Diproses</span>
                                            @elseif ($aspirasi->status === 'Selesai')
                                                <span class="badge badge-success">Selesai</span>
                                            @endif
                                        </td>
                                        <td>{{ $aspirasi->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.aspirasi.detail', $aspirasi->id_aspirasi) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-4 text-center">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada aspirasi masuk.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Students -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title text-bold"><i class="fas fa-graduation-cap mr-1"></i> Data Siswa</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>NISN</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $siswaList = \App\Models\Siswa::limit(5)->get();
                            @endphp
                            @forelse ($siswaList as $siswa)
                                <tr>
                                    <td>{{ $siswa->NISN }}</td>
                                    <td>{{ $siswa->Nama }}</td>
                                    <td>{{ $siswa->Kelas }}</td>
                                    <td>{{ $siswa->Jurusan }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        <i class="fas fa-inbox"></i> Belum ada data siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <!-- Quick Actions Row -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title text-bold"><i class="fas fa-plus-circle mr-1"></i> Tambah Kategori Cepat</h3>
                </div>
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="ket_kategori" class="col-sm-4 col-form-label">Nama Kategori</label>
                            <div class="col-sm-8">
                                <input type="text" name="ket_kategori" class="form-control" id="ket_kategori" placeholder="Contoh: Sarana Prasarana" required>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-info btn-sm">
                            <i class="fas fa-save"></i> Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title text-bold"><i class="fas fa-link mr-1"></i> Navigasi Cepat</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-app">
                        <i class="fas fa-comments"></i> Aspirasi
                    </a>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-app">
                        <i class="fas fa-tags"></i> Kategori
                    </a>
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-app">
                        <i class="fas fa-user-graduate"></i> Data Siswa
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
