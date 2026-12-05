@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <div class="form-group mb-2">
                <a href="{{ route('categories.create') }}" class="btn btn-secondary">+ Kategori Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Kategori Items</div>

                <div class="card-body">
                    @include('categories.index.filter')
                    @include('categories.index.table')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@include('categories.index.js')
@endsection
