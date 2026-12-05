@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Kategori Items</span>
                    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
                </div>

                <div class="card-body">
                    <form method="GET" action="{{ route('categories.index') }}" class="row g-2 align-items-end mb-3">
                        <div class="col-md-4">
                            <label>Kode</label>
                            <input type="text" class="form-control" name="kode" value="{{ request('kode') }}">
                        </div>
                        <div class="col-md-5">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" value="{{ request('nama') }}">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary">Filter</button>
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jumlah Item</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->kode }}</td>
                                <td>{{ $category->nama }}</td>
                                <td>{{ $category->items_count }}</td>
                                <td>
                                    <a href="{{ route('categories.show', $category) }}" class="btn btn-primary btn-sm">View</a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-info btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada kategori.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
