@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('page-heading', 'Pengaturan Toko')

@section('content')
<div id="kf-page">
    <settings-menu
        :routes='@json(['banks' => route('settings.bank.index'), 'expeditions' => route('settings.expeditions.index')])'
        logo-url="{{ asset('images/kaffah_hijab.png') }}"
    ></settings-menu>
</div>

@endsection
