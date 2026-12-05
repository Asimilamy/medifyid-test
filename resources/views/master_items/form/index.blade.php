@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">

                @if($method == 'new')
                <div class="card-header">Buat Master Item Baru</div>
                @else
                <div class="card-header">Edit Master Item</div>
                @endif

                <div class="card-body">
                    @include('master_items.form.form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    const imageInput = document.getElementById('item_image');
    const imagePreview = document.getElementById('item_image_preview');

    const removeInput = document.getElementById('remove_image');
    const removeButton = document.getElementById('item_image_remove');

    function updatePreview() {
        const file = imageInput.files[0];

        if (imagePreview.src.startsWith('blob:')) URL.revokeObjectURL(imagePreview.src);

        let src = removeInput.value === '1' ? '' : imagePreview.dataset.original;
        if (file && file.type.startsWith('image/')) src = URL.createObjectURL(file);

        if (src) {
            imagePreview.src = src;
        } else {
            imagePreview.removeAttribute('src');
        }
        imagePreview.classList.toggle('d-none', !src);
        removeButton.classList.toggle('d-none', !src && !file);
    }

    imageInput.addEventListener('change', () => {
        if (imageInput.files.length) removeInput.value = '0';
        updatePreview();
    });

    // A newly chosen file is cancelled first; otherwise the saved photo is marked for removal.
    removeButton.addEventListener('click', () => {
        if (imageInput.files.length) {
            imageInput.value = '';
        } else {
            removeInput.value = '1';
        }
        updatePreview();
    });
</script>
@endsection