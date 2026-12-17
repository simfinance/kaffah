@extends('layouts.admin')

@section('title', 'Integrasi Telegram')
@section('page-heading', 'Integrasi Telegram')

@section('content')
<div id="kf-page">
    <telegram-settings-page
        :webhook-url='@json($webhookUrl)'
        :webhook-info='@json($webhookInfo)'
        :success='@json(session("success", ""))'
        :error='@json(session("error") ?: $error)'
        :csrf='@json(csrf_token())'
        :routes='@json(["settings" => route("settings.index"), "register" => route("settings.telegram.register"), "remove" => route("settings.telegram.remove")])'
    ></telegram-settings-page>
</div>
@endsection
