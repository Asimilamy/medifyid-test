<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
    @csrf
    @if($category->exists)
    @method('PUT')
    @endif

    <div class="form-group">
        <label>Kode</label>
        <input type="text" class="form-control @error('kode') is-invalid @enderror" name="kode" required maxlength="50" value="{{ old('kode', $category->kode) }}">
        @error('kode')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required maxlength="255" value="{{ old('nama', $category->nama) }}">
        @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary mt-3">Submit</button>
</form>
