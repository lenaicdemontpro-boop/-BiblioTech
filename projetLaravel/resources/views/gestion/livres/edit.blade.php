@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container">
    <h1 class="mb-4">Modifier un livre</h1>

    <div class="card">
        <div class="card-body">
            @include('gestion.livres._formulaire')
        </div>
    </div>
</div>
@endsection
