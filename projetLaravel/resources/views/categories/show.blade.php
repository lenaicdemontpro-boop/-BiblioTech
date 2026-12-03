@extends('layouts.app', ['title' => $categorie->nom])

@section('content')
<div class="container">
    <h1>{{ $categorie->nom }}</h1>

    <div class="row g-4">
        @forelse ($categorie->livres as $livre)
            <div class="col-md-6 col-lg-4">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <p>Cette catégorie ne contient aucun livre.</p>
        @endforelse
    </div>
</div>
@endsection
