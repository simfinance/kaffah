@extends('layouts.admin')

@section('title', 'Ekspedisi')
@section('page-heading', 'Kelola Ekspedisi')

@section('content')
<div id="kf-page">
    <expeditions-page
        :expeditions='@json($expeditions->map(function ($expedition) { return ["id" => $expedition->id, "name" => $expedition->name, "is_active" => (bool) $expedition->is_active]; })->values())'
        :csrf='@json(csrf_token())'
        :routes='@json(["store" => route("settings.expeditions.store"), "update" => route("settings.expeditions.update", ["id" => "__ID__"]), "destroy" => route("settings.expeditions.destroy", ["id" => "__ID__"]), "settings" => route("settings.index")])'
        :success='@json(session("success", ""))'
        :errors='@json($errors->all())'
        :old='@json(old())'
    ></expeditions-page>
</div>
@endsection
