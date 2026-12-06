@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('heading', 'Tambah produk')
@section('content')
  @include('admin.products._form', ['action' => route('admin.products.store')])
@endsection
