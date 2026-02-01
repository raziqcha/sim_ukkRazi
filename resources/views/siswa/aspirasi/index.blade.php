@extends('layouts.siswa')

@section('title', 'Riwayat Aspirasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Aspirasi Saya</h3>
                <div class="card-tools">
                    <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Aspirasi
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasis as $aspirasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $aspirasi->kategori->ket_kategori }}</td>
                            <td>{{ $aspirasi->lokasi }}</td>
                            <td>{{ Str::limit($aspirasi->keterangan, 50) }}</td>
                            <td>
                                @if($aspirasi->status == 'Menunggu')
                                    <span class="badge badge-danger">Menunggu</span>
                                @elseif($aspirasi->status == 'Proses')
                                    <span class="badge badge-warning">Proses</span>
                                @else
                                    <span class="badge badge-success">Selesai</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($aspirasi->tanggal)->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('siswa.aspirasi.show', $aspirasi->id_aspirasi) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data aspirasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>
@endsection
