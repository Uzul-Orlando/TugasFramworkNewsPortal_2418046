@extends('layouts.admin')

@section('title','Tambah Berita')

@section('content')

<div class="card">
<div class="card-body">

<h4 class="mb-3">Tambah Berita</h4>

<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Judul --}}
    <div class="mb-3">
        <label>Judul Berita</label>
        <input type="text"
               name="title"
               class="form-control"
               required>
    </div>

    {{-- Kategori --}}
    <div class="mb-3">
        <label>Kategori Berita</label>
        <select name="category_id"
                class="form-control"
                required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Gambar --}}
    <div class="mb-3">
        <label>Gambar Berita</label>
        <input type="file"
               name="image"
               class="form-control"
               accept=".jpg,.jpeg,.png">
        <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB</small>
    </div>

    {{-- Preview --}}
    <div class="mb-3" id="preview-wrapper" style="display:none;">
        <img id="preview-image" src="" width="200" class="rounded">
    </div>

    {{-- Isi --}}
    <div class="mb-3">
        <label>Isi Berita</label>
        <textarea name="content" id="summernote"></textarea>
    </div>

    {{-- Button --}}
    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('posts.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>

</div>
</div>

@endsection

@push('scripts')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function () {

    // Preview gambar
    $('input[name="image"]').on('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#preview-image').attr('src', e.target.result);
                $('#preview-wrapper').show();
            }
            reader.readAsDataURL(file);
        }
    });

    // Summernote
    $('#summernote').summernote({
        height: 300,
        placeholder: 'Tulis isi berita di sini...'
    });

});
</script>

@endpush