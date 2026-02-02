@extends('adminlte::page')

@section('title', 'Dashboard Superadmin')

@section('content_header')
    <h1>Dashboard Superadmin</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            Halo {{ auth()->user()->nama }}
        </div>
    </div>
@stop
@section('footer')
    @include('components.logout-modal')
@endsection
