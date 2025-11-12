@extends('adminlte::page')
@section('title','Thêm sách')
@section('content')
<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('books.store') }}">
      @csrf
      @include('books.partials.form', ['book' => new \App\Models\Book()])
      <button class="btn btn-success">Lưu</button>
      <a href="{{ route('books.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
  </div>
</div>
@endsection
