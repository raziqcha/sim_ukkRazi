@extends('layouts.admin')

@section('title', 'Proses Aspirasi')

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title text-bold"><i class="fas fa-info-circle mr-1"></i> Detail Aspirasi</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <tr>
                        <th style="width: 40%">Pengirim</th>
                        <td>{{ $aspirasi->siswa->Nama }} ({{ $aspirasi->siswa->NISN }})</td>
                    </tr>
                    <tr>
                        <th>Kelas / Jurusan</th>
                        <td>{{ $aspirasi->siswa->Kelas }} / {{ $aspirasi->siswa->Jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $aspirasi->kategori->ket_kategori }}</td>
                    </tr>
                    <tr>
                        <th>Lokasi</th>
                        <td>{{ $aspirasi->lokasi }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kejadian</th>
                        <td>{{ \Carbon\Carbon::parse($aspirasi->tanggal)->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Isi Aspirasi</th>
                        <td class="text-justify">{{ $aspirasi->keterangan }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title text-bold"><i class="fas fa-edit mr-1"></i> Tanggapan Admin</h3>
            </div>
            <form action="{{ route('admin.aspirasi.update', $aspirasi->id_aspirasi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="status">Status Progres</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="Menunggu" {{ $aspirasi->status == 'Menunggu' ? 'selected' : '' }}>Menunggu (Belum diproses)</option>
                            <option value="Proses" {{ $aspirasi->status == 'Proses' ? 'selected' : '' }}>Proses (Sedang dikerjakan)</option>
                            <option value="Selesai" {{ $aspirasi->status == 'Selesai' ? 'selected' : '' }}>Selesai (Sudah tuntas)</option>
                        </select>
                        @error('status')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="feedback">Umpan Balik / Solusi</label>
                        <textarea name="feedback" id="feedback" rows="6" class="form-control @error('feedback') is-invalid @enderror" placeholder="Tuliskan tanggapan atau solusi untuk siswa...">{{ old('feedback', $aspirasi->feedback) }}</textarea>
                        @error('feedback')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
