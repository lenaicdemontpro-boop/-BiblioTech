@extends('layouts.app', ['title' => $livre->titre])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $livre->titre }}</h1>
        <a href="{{ route('gestion.livres.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>

    <dl class="row">
        <dt class="col-sm-3">Auteur</dt>
        <dd class="col-sm-9">{{ is_string($livre->auteur) ? $livre->auteur : ($livre->auteur?->nom_complet ?? 'Auteur inconnu') }}</dd>

        <dt class="col-sm-3">Catégorie</dt>
        <dd class="col-sm-9">{{ $livre->categorie?->nom ?? 'Non classé' }}</dd>

        <dt class="col-sm-3">Année</dt>
        <dd class="col-sm-9">{{ $livre->annee }}</dd>

        <dt class="col-sm-3">Pages</dt>
        <dd class="col-sm-9">{{ $livre->nb_pages }}</dd>

        <dt class="col-sm-3">ISBN</dt>
        <dd class="col-sm-9">{{ $livre->isbn }}</dd>

        <dt class="col-sm-3">Résumé</dt>
        <dd class="col-sm-9">{{ $livre->resume }}</dd>
    </dl>
</div>
@endsection
