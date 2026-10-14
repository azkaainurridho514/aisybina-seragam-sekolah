@extends('layouts.admin.main')
@section('title', 'Product')
@section('page', 'Product')
@section('description', 'Kelola semua produk di katalog')
@section('main')
  @include('layouts.admin.stat-card')
  @include('layouts.admin.table')
@endsection