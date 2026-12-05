<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'new')
    <input type="hidden" name="form_token" value="{{ \Illuminate\Support\Str::uuid() }}">
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required maxlength="255" value="{{ old('nama', $item->nama ?? '') }}">
    </div>

    <div class="form-group">
        <label>Foto Barang</label>
        <input type="file" class="form-control @error('item_image') is-invalid @enderror" name="item_image" id="item_image" accept="image/jpeg,image/png,image/webp">
        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        @php
            $foto = !empty($item->foto) ? asset('storage/' . $item->foto) : '';
            $removed = (bool) old('remove_image');
            $shown = $removed ? '' : $foto;
        @endphp
        <input type="hidden" name="remove_image" id="remove_image" value="{{ $removed ? 1 : 0 }}">
        <img id="item_image_preview" class="img-thumbnail mt-2 d-block @if(!$shown) d-none @endif" @if($shown) src="{{ $shown }}" @endif data-original="{{ $foto }}" alt="Preview foto barang" style="max-height: 200px;">
        <button type="button" id="item_image_remove" class="btn btn-outline-danger btn-sm mt-2 @if(!$shown) d-none @endif">Hapus Foto</button>
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" name="harga_beli" required min="0" value="{{ old('harga_beli', $item->harga_beli ?? '') }}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control @error('laba') is-invalid @enderror" name="laba" required min="0" value="{{ old('laba', $item->laba ?? '') }}">
    </div>

    @php $selected = old('supplier', $item->supplier ?? ''); @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control @error('supplier') is-invalid @enderror" required name="supplier">
            <option value="">--Pilih--</option>
            @foreach(\App\Models\MasterItem::SUPPLIERS as $supplier)
            <option @if($selected == $supplier) selected @endif>{{ $supplier }}</option>
            @endforeach
        </select>
    </div>

    @php $selected = old('jenis', $item->jenis ?? ''); @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control @error('jenis') is-invalid @enderror" required name="jenis">
            <option value="">--Pilih--</option>
            @foreach(\App\Models\MasterItem::JENIS as $jenis)
            <option @if($selected == $jenis) selected @endif>{{ $jenis }}</option>
            @endforeach
        </select>
    </div>

    @php
        $selectedCategories = session()->hasOldInput()
            ? old('categories', [])
            : (!empty($item) ? $item->categories->pluck('id')->all() : []);
    @endphp
    <div class="form-group">
        <label>Kategori</label>
        @forelse($categories as $category)
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="categories[]" id="category_{{ $category->id }}" value="{{ $category->id }}" @if(in_array($category->id, $selectedCategories)) checked @endif>
            <label class="form-check-label" for="category_{{ $category->id }}">{{ $category->kode }} - {{ $category->nama }}</label>
        </div>
        @empty
        <div class="form-text">Belum ada kategori. <a href="{{ route('categories.create') }}">Tambah kategori</a></div>
        @endforelse
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
