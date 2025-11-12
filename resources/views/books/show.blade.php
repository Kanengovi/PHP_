@extends('adminlte::page')
@section('title',$book->title)
@section('content')
<div class="card">
  <div class="card-header">
    <a class="btn btn-secondary btn-sm" href="{{ route('books.index') }}">← Quay lại</a>
  </div>
  <div class="card-body">
    <h3>{{ $book->title }}</h3>
    <p class="text-muted">Tác giả: {{ $book->author }} • Năm: {{ $book->year }}</p>
    <p>{!! nl2br(e($book->description)) !!}</p>
  </div>
</div>
@endsection
