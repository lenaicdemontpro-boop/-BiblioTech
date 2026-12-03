@extends('layouts.app', ['title' => 'Gestion des livres'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des livres</h1>
        <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">Ajouter un livre</a>
    </div>

    <form action="{{ route('gestion.livres.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <label for="q" class="visually-hidden">Titre ou auteur</label>
            <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Rechercher par titre ou auteur">
        </div>
        <div class="col-md-5">
            <label for="categorie" class="visually-hidden">Catégorie</label>
            <select id="categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(request('categorie') == $categorie->id)>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-outline-primary">Filtrer</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($livres as $livre)
                    <tr>
                        <td><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a></td>
                        <td>{{ is_string($livre->auteur) ? $livre->auteur : ($livre->auteur?->nom_complet ?? 'Auteur inconnu') }}</td>
                        <td>{{ $livre->categorie?->nom ?? 'Non classé' }}</td>
                        <td>{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</td>
                        <td class="text-end">
                            <a href="{{ route('gestion.livres.edit', $livre) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.livres.destroy', $livre) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Retirer ce livre du catalogue ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucun livre à afficher.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection
