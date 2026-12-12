@extends('errors.layout')

@section('kode', '403')
@section('judul', __('Akses Ditolak'))
@section('pesan', __($exception?->getMessage() ?: 'Akun Anda tidak punya izin untuk membuka halaman ini.'))
