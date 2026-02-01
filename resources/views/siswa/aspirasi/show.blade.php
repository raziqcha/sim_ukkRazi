@extends('layouts.siswa')

@section('title', 'Detail Aspirasi')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Informasi Aspirasi</h3>
                <div class="card-tools">
                    <a href="{{ route('siswa.aspirasi.index') }}" class="btn btn-default btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 30%">Kategori</th>
                        <td>{{ $aspirasi->kategori->ket_kategori }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $aspirasi->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lapor</th>
                        <td>{{ $aspirasi->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($aspirasi->status == 'Menunggu')
                                <span class="badge badge-danger">Menunggu</span>
                            @elseif($aspirasi->status == 'Proses')
                                <span class="badge badge-warning">Proses</span>
                            @else
                                <span class="badge badge-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $aspirasi->keterangan }}</td>
                    </tr>
                </table>

                @if($aspirasi->feedback)
                <div class="mt-4 p-3 bg-light border rounded">
                    <h5><i class="fas fa-comment-dots mr-2"></i> Feedback dari Admin:</h5>
                    <p class="mb-0 text-primary font-italic">"{{ $aspirasi->feedback }}"</p>
                </div>
                @endif
            </div>
            <div class="card-footer">
                @if($aspirasi->status == 'Menunggu')
                    <a href="{{ route('siswa.aspirasi.edit', $aspirasi->id_aspirasi) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Aspirasi
                    </a>
                    <form action="{{ route('siswa.aspirasi.destroy', $aspirasi->id_aspirasi) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus Aspirasi
                        </button>
                    </form>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> Aspirasi ini sudah dalam status <strong>{{ $aspirasi->status }}</strong>, sehingga tidak dapat diubah atau dihapus.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
