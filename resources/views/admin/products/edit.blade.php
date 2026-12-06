@extends('layouts.admin')
@section('title', 'Ubah Produk')
@section('heading', 'Ubah produk')
@section('content')
  @include('admin.products._form', ['action' => route('admin.products.update', $product), 'product' => $product])
@endsection
