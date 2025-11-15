@extends('layouts.app')

@section('content')
    <livewire:superuser.role-list />
    <livewire:superuser.create-role-modal />
    <livewire:superuser.edit-role-modal />
@endsection