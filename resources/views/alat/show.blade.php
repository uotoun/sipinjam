@extends('layouts.app')
@section('judul', 'Detail Alat')

@section('konten')
  <h2>Detail Alat: {{ $alat->nama }}</h2>
  <ul>
    <li>Kode: {{ $alat->kode }}</li>
    <li>Nama: {{ $alat->nama }}</li>
    <li>Stok: {{ $alat->stok }}</li>
    <li>Kondisi: {{ $alat->kondisi }}</li>
    <li>Lokasi: {{ $alat->lokasi ?? '-' }}</li>
  </ul>
  <a href="{{ route('alat.index') }}">Kembali ke Daftar</a>
@endsection