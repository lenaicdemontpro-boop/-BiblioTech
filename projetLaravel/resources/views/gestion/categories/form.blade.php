@extends('layouts.app', ['title' => $categorie->exists ? 'Modifier une catégorie' : 'Ajouter une catégorie'])

@section('content')
<div class="container">
    <h1 class="mb-4">{{ $categorie->exists ? 'Modifier une catégorie' : 'Ajouter une catégorie' }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ $categorie->exists ? route('gestion.categories.update', $categorie) : route('gestion.categories.store') }}" method="POST">
                @csrf
                @if ($categorie->exists)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom', $categorie->nom) }}"
                           class="form-control @error('nom') is-invalid @enderror">
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="couleur" class="form-label">Couleur (#RRGGBB)</label>
                    <input type="text" name="couleur" id="couleur" value="{{ old('couleur', $categorie->couleur ?? '#6B7280') }}"
                           pattern="#[0-9A-Fa-f]{6}" class="form-control @error('couleur') is-invalid @enderror">
                    @error('couleur') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ $categorie->exists ? 'Enregistrer les modifications' : 'Enregistrer' }}</button>
                <a href="{{ route('gestion.categories.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
