@extends('layouts.admin')

@section('title', 'Rekening Bank')
@section('page-heading', 'Rekening Bank')

@section('content')
<div id="kf-page">
    <bank-accounts-page
        :accounts='@json($bankAccounts->map(function ($account) { return ["id" => $account->id, "bank_name" => $account->bank_name, "account_holder" => $account->account_holder, "account_number" => $account->account_number, "is_active" => (bool) $account->is_active]; })->values())'
        :csrf='@json(csrf_token())'
        :routes='@json(["store" => route("settings.bank.store"), "update" => route("settings.bank.update", ["id" => "__ID__"]), "destroy" => route("settings.bank.destroy", ["id" => "__ID__"]), "settings" => route("settings.index")])'
        :success='@json(session("success", ""))'
        :errors='@json($errors->all())'
        :old='@json(old())'
    ></bank-accounts-page>
</div>
@endsection
