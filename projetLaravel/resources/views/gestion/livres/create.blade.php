@extends('layouts.app', ['title' => 'Ajouter un livre'])

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter un livre</h1>

    <div class="card">
        <div class="card-body">
            @include('gestion.livres._formulaire')
        </div>
    </div>
</div>
@endsection
