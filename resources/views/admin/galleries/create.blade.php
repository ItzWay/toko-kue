@extends('layouts.admin')
@section('title', 'Tambah Foto')
@section('heading', 'Tambah foto galeri')
@section('content')
  @include('admin.galleries._form', ['action' => route('admin.galleries.store')])
@endsection
