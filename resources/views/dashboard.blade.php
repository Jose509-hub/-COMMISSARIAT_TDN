@extends('layouts.app')

@section('content')
    <h1>Tableau de bord - Commissariat TDN</h1>
    <p>Bienvenue, {{ auth()->user()->name }}.</p>
@endsection