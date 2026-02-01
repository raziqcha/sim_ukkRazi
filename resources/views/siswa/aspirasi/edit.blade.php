@extends('layouts.siswa')

@section('title', 'Edit Aspirasi')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Edit Aspirasi</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form action="{{ route('siswa.aspirasi.update', $aspirasi->id_aspirasi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="id_kategori">Kategori Fasilitas</label>
                        <select name="id_kategori" id="id_kategori" class="form-control" required>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id_kategori }}" {{ $aspirasi->id_kategori == $k->id_kategori ? 'selected' : '' }}>
                                    {{ $k->ket_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="lokasi">Lokasi / Ruangan</label>
                        <input type="text" name="lokasi" class="form-control" id="lokasi" value="{{ old('lokasi', $aspirasi->lokasi) }}" placeholder="Contoh: Ruang Kelas X-A / Laboratorium D" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Isi Aspirasi / Keluhan</label>
                        <textarea name="keterangan" id="keterangan" rows="5" class="form-control" placeholder="Tuliskan keluhan atau saran Anda..." required>{{ old('keterangan', $aspirasi->keterangan) }}</textarea>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Perbarui Aspirasi</button>
                    <a href="{{ route('siswa.aspirasi.show', $aspirasi->id_aspirasi) }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
