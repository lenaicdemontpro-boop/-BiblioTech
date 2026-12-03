@extends('layouts.app', ['title' => 'Page introuvable'])

@section('content')
<div class="container text-center">
    <h1>Page introuvable</h1>
    <p>La page demandée n’existe pas ou a été déplacée.</p>
    <a class="btn btn-primary" href="{{ route('livres.index') }}">Retour au catalogue</a>
</div>
@endsection
