@extends('layouts.admin')
@section('title', 'Ubah Foto')
@section('heading', 'Ubah foto galeri')
@section('content')
  @include('admin.galleries._form', ['action' => route('admin.galleries.update', $gallery), 'gallery' => $gallery])
@endsection
