@extends('layouts.app')

@section('content')
    <livewire:superuser.user-list />
    <livewire:superuser.edit-user-modal />
    <livewire:superuser.create-user-modal />
@endsection