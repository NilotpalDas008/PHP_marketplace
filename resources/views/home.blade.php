@extends('layouts.app')
@section('content')
    <h3>{{ auth()->check() ? 'Welcome, '.auth()->user()->name : 'Welcome to Marketplace' }}</h3>
@endsection