@extends('layouts.admin')
@section('title', 'Tulis Artikel')
@section('heading', 'Tulis artikel')
@section('content')
  @include('admin.articles._form', ['action' => route('admin.articles.store')])
@endsection
