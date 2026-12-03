@php($modification = isset($livre))

@extends('layouts.app', ['title' => $modification ? 'Modifier un livre' : 'Ajouter un livre'])

@section('content')
<div class="container">
    <h1 class="mb-4">{{ $modification ? 'Modifier un livre' : 'Ajouter un livre' }}</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ $modification ? route('gestion.livres.update', $livre) : route('gestion.livres.store') }}" method="POST">
                @csrf
                @if ($modification)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre', $livre->titre ?? '') }}"
                           class="form-control @error('titre') is-invalid @enderror">
                    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="auteur_id" class="form-label">Auteur</label>
                        <select name="auteur_id" id="auteur_id" class="form-select @error('auteur_id') is-invalid @enderror">
                            <option value="">Choisir un auteur</option>
                            @foreach ($auteurs as $auteur)
                                <option value="{{ $auteur->id }}" @selected(old('auteur_id', $livre->auteur_id ?? '') == $auteur->id)>
                                    {{ $auteur->nom_complet }}
                                </option>
                            @endforeach
                        </select>
                        @error('auteur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="categorie_id" class="form-label">Catégorie</label>
                        <select name="categorie_id" id="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
                            <option value="">Choisir une catégorie</option>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->id }}" @selected(old('categorie_id', $livre->categorie_id ?? '') == $categorie->id)>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('categorie_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="annee" class="form-label">Année</label>
                        <input type="number" name="annee" id="annee" min="1450" max="{{ now()->year }}"
                               value="{{ old('annee', $livre->annee ?? '') }}"
                               class="form-control @error('annee') is-invalid @enderror">
                        @error('annee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="nb_pages" class="form-label">Nombre de pages</label>
                        <input type="number" name="nb_pages" id="nb_pages" min="1"
                               value="{{ old('nb_pages', $livre->nb_pages ?? '') }}"
                               class="form-control @error('nb_pages') is-invalid @enderror">
                        @error('nb_pages') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $livre->isbn ?? '') }}"
                               class="form-control @error('isbn') is-invalid @enderror">
                        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="resume" class="form-label">Résumé</label>
                    <textarea name="resume" id="resume" rows="4" class="form-control @error('resume') is-invalid @enderror">{{ old('resume', $livre->resume ?? '') }}</textarea>
                    @error('resume') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="disponible" id="disponible" value="1" class="form-check-input"
                           @checked(old('disponible', $livre->disponible ?? true))>
                    <label for="disponible" class="form-check-label">Disponible</label>
                </div>

                <button type="submit" class="btn btn-primary">{{ $modification ? 'Enregistrer les modifications' : 'Enregistrer' }}</button>
                <a href="{{ route('gestion.livres.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
