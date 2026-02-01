@extends('layouts.admin')

@section('title', 'Daftar Kategori')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tags"></i> Daftar Kategori</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    @if ($kategori->count() > 0)
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kategori as $item)
                                    <tr>
                                        <td>{{ $item->ket_kategori }}</td>
                                        <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.kategori.destroy', $item->id_kategori) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-4 text-center">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Belum Ada Kategori</h4>
                            <p class="text-muted">Mulai tambahkan kategori sekarang!</p>
                            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus"></i> Buat Kategori
                            </a>
                        </div>
                    @endif
                </div>
                @if ($kategori->count() > 0)
                    <div class="card-footer clearfix">
                        {{ $kategori->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
