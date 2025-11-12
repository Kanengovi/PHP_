@extends('adminlte::page')
@section('title','Sửa sách')
@section('content')
<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('books.update',$book) }}">
      @csrf @method('PUT')
      @include('books.partials.form', ['book' => $book])
      <button class="btn btn-primary">Cập nhật</button>
      <a href="{{ route('books.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
  </div>
</div>
@endsection
