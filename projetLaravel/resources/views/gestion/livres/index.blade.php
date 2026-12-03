@extends('layouts.app', ['title' => 'Gestion des livres'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des livres</h1>
        <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">Ajouter un livre</a>
    </div>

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
                        <td>{{ $livre->auteur?->nom_complet ?? 'Auteur inconnu' }}</td>
                        <td>{{ $livre->categorie?->nom ?? 'Non classé' }}</td>
                        <td>{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</td>
                        <td class="text-end">
                            <a href="{{ route('gestion.livres.edit', $livre) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.livres.destroy', $livre) }}" method="POST" class="d-inline">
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
