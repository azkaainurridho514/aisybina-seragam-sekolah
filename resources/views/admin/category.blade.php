@extends('layouts.admin.main')
@section('title', 'Category')
@section('page', 'Category')
@section('description', 'Kelola semua kategori di katalog')
@section('main')
  @include('layouts.admin.stat-card')
  @include('layouts.admin.table')
@endsection