@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
    <div class="row">
        <div class="col-12">
            <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-alt"></i> Informasi Aspirasi</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-primary"><i class="fas fa-user"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Nama Siswa</span>
                                    <span class="info-box-number">{{ $aspirasi->siswa->nama ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-info"><i class="fas fa-school"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Kelas</span>
                                    <span class="info-box-number">{{ $aspirasi->siswa->kelas ?? 'N/A' }} - {{ $aspirasi->siswa->jurusan ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-warning"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Kategori</span>
                                    <span class="info-box-number">{{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><i class="fas fa-map-marker-alt"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Lokasi</span>
                                    <span class="info-box-number">{{ $aspirasi->inputAspirasi->lokasi ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-secondary"><i class="fas fa-calendar"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tanggal Aspirasi</span>
                                    <span class="info-box-number">{{ $aspirasi->inputAspirasi->tanggal ? $aspirasi->inputAspirasi->tanggal->format('d M Y') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon 
                                    @if($aspirasi->status === 'menungu') bg-warning
                                    @elseif($aspirasi->status === 'proses') bg-info
                                    @else bg-success
                                    @endif">
                                    <i class="fas fa-flag"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Status Saat Ini</span>
                                    <span class="info-box-number">
                                        @if ($aspirasi->status === 'menungu')
                                            <span class="badge badge-warning">Menungu</span>
                                        @elseif ($aspirasi->status === 'proses')
                                            <span class="badge badge-info">Diproses</span>
                                        @else
                                            <span class="badge badge-success">Selesai</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h5><i class="fas fa-align-left"></i> Deskripsi Aspirasi</h5>
                        <div class="callout callout-secondary">
                            {{ $aspirasi->inputAspirasi->ket ?? 'Tidak ada deskripsi' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit"></i> Update Status & Feedback</h3>
                </div>
                <form action="{{ route('admin.aspirasi.update-status', $aspirasi->id_aspirasi) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="menungu" {{ $aspirasi->status === 'menungu' ? 'selected' : '' }}>⏳ Menunggu</option>
                                <option value="proses" {{ $aspirasi->status === 'proses' ? 'selected' : '' }}>🔄 Diproses</option>
                                <option value="selesai" {{ $aspirasi->status === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="feedback">Feedback/Catatan</label>
                            <textarea name="feedback" id="feedback" class="form-control" rows="5" placeholder="Berikan feedback atau catatan untuk siswa...">{{ $aspirasi->feedback }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
