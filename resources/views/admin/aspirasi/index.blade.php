@extends('layouts.admin')

@section('title', 'Daftar Aspirasi')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title text-bold"><i class="fas fa-list mr-1"></i> Daftar Aspirasi Masuk</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{ route('admin.aspirasi.index') }}" method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-2 col-sm-6 mb-2">
                                <label>Status</label>
                                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 mb-2">
                                <label>Kategori</label>
                                <select name="id_kategori" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $k)
                                        <option value="{{ $k->id_kategori }}" {{ request('id_kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->ket_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 mb-2">
                                <label>Cari Siswa</label>
                                <input type="text" name="siswa" class="form-control form-control-sm" placeholder="Ketik nama siswa..." value="{{ request('siswa') }}">
                            </div>
                            <div class="col-md-2 col-sm-6 mb-2">
                                <label>Per Tanggal</label>
                                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}" onchange="this.form.submit()">
                            </div>
                            <div class="col-md-2 col-sm-6 mb-2">
                                <label>Per Bulan</label>
                                <input type="month" name="bulan" class="form-control form-control-sm" value="{{ request('bulan') }}" onchange="this.form.submit()">
                            </div>
                            <div class="col-md-2 col-sm-6 mb-2 d-flex align-items-end">
                                <div class="btn-group w-100">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                    <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-undo"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                    @if ($aspirasi->count() > 0)
                        <table class="table table-hover table-striped text-nowrap">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($aspirasi as $item)
                                    <tr>
                                        <td>{{ $item->siswa->Nama ?? 'N/A' }}</td>
                                        <td>{{ $item->kategori->ket_kategori ?? 'N/A' }}</td>
                                        <td>{{ $item->lokasi ?? 'N/A' }}</td>
                                        <td>
                                            @if ($item->status === 'Menunggu')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif ($item->status === 'Proses')
                                                <span class="badge badge-info">Diproses</span>
                                            @elseif ($item->status === 'Selesai')
                                                <span class="badge badge-success">Selesai</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.aspirasi.detail', $item->id_aspirasi) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-edit"></i> Proses
                                                </a>
                                                <form action="{{ route('admin.aspirasi.destroy', $item->id_aspirasi) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="p-5 text-center">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Belum Ada Aspirasi</h4>
                            <p class="text-muted">Tidak ada aspirasi dari siswa saat ini.</p>
                        </div>
                    @endif
                </div>
                <!-- /.card-body -->
                @if ($aspirasi->count() > 0)
                    <div class="card-footer clearfix">
                        <div class="float-right">
                            {{ $aspirasi->appends(request()->input())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
            <!-- /.card -->
        </div>
    </div>
@endsection
