@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => $auteur->nom_complet, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1>{{ $auteur->nom_complet }}</h1>

    @if ($auteur->biographie)
        <p>{{ $auteur->biographie }}</p>
    @endif

    <h2 class="h4 mt-4">Livres de cet auteur</h2>
    <div class="row g-4">
        @forelse ($auteur->livres as $livre)
            <div class="col-md-6 col-lg-4">
                <x-livre-card :livre="$livre" />
            </div>
        @empty
            <p>Cet auteur n’a pas encore de livre dans le catalogue.</p>
        @endforelse
    </div>
</div>
@endsection
