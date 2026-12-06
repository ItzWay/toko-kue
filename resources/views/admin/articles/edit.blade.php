@extends('layouts.admin')
@section('title', 'Ubah Artikel')
@section('heading', 'Ubah artikel')
@section('content')
  @include('admin.articles._form', ['action' => route('admin.articles.update', $article), 'article' => $article])
@endsection
