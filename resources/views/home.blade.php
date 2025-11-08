@extends('adminlte::page')

@section('content_header')
    <h1>Bienvenido a tu Sistema Faultativo</h1>
@stop

@section('content')
    <p>Trabajamos para ti.</p>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop