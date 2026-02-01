@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit"></i> Edit Kategori</h3>
                </div>
                <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="ket_kategori">Nama Kategori <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="ket_kategori" 
                                id="ket_kategori" 
                                class="form-control @error('ket_kategori') is-invalid @enderror"
                                placeholder="Contoh: Ruang Kelas, Toilet, Listrik"
                                value="{{ old('ket_kategori', $kategori->ket_kategori) }}"
                                required
                            >
                            @error('ket_kategori')
                                <span class="error invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save"></i> Perbarui Kategori
                        </button>
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
