@extends('layouts.app')

@section('content')

<div class="row">

<div class="col-lg-8">

{{-- HEADLINE --}}
@if($headline)

<div class="card mb-4 shadow-sm">

<a href="{{ route('news.show',$headline->id) }}">

<img class="card-img-top"
src="{{ asset('storage/'.$headline->image) }}"
alt="{{ $headline->title }}"
onerror="this.src='https://via.placeholder.com/800x400'">

</a>

<div class="card-body">

<div class="small text-muted">

{{ $headline->created_at->format('d M Y') }}

@if($headline->category)

| {{ $headline->category->name }}

@endif

</div>

<h2 class="card-title">

{{ $headline->title }}

</h2>

<p class="card-text">

{{ Str::limit($headline->content,200) }}

</p>

<a class="btn btn-dark"
href="{{ route('news.show',$headline->id) }}">

Read more →

</a>

</div>

</div>

@endif


{{-- LIST POST --}}
<div class="row">

@foreach($posts as $post)

<div class="col-lg-6">

<div class="card mb-4 shadow-sm">

<a href="{{ route('news.show',$post->id) }}">

<img class="card-img-top"
src="{{ asset('storage/'.$post->image) }}"
alt="{{ $post->title }}"
onerror="this.src='https://via.placeholder.com/400x250'">

</a>

<div class="card-body">

<div class="small text-muted">

{{ $post->created_at->format('d M Y') }}

@if($post->category)

| {{ $post->category->name }}

@endif

</div>

<h2 class="card-title h5">

{{ $post->title }}

</h2>

<p class="card-text">

{{ Str::limit($post->content,100) }}

</p>

<a class="btn btn-outline-dark btn-sm"
href="{{ route('news.show',$post->id) }}">

Read more →

</a>

</div>

</div>

</div>

@endforeach

</div>


<div class="mt-4">

{{ $posts->links() }}

</div>

</div>


{{-- SIDEBAR --}}
<div class="col-lg-4">

{{-- SEARCH --}}
<div class="card mb-4">

<div class="card-header">

Search

</div>

<div class="card-body">

<form action="{{ route('news.search') }}" method="GET">

<div class="input-group">

<input class="form-control"
name="search"
placeholder="Search news...">

<button class="btn btn-dark">

Search

</button>

</div>

</form>

</div>

</div>


{{-- LATEST --}}
<div class="card mb-4">

<div class="card-header">

Latest News

</div>

<div class="card-body">

@foreach($latest as $item)

<p>

<a href="{{ route('news.show',$item->id) }}"
class="text-dark text-decoration-none">

{{ $item->title }}

</a>

</p>

@endforeach

</div>

</div>


{{-- POPULAR --}}
<div class="card">

<div class="card-header">

Popular News

</div>

<div class="card-body">

@foreach($popular as $item)

<p>

<a href="{{ route('news.show',$item->id) }}"
class="text-dark text-decoration-none">

{{ $item->title }}

</a>

<br>

<small>

Views : {{ $item->views }}

</small>

</p>

@endforeach

</div>

</div>

</div>

</div>

@endsection