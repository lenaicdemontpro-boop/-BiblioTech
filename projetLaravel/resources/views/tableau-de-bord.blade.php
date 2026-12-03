@extends('layouts.app')

@section('content')

<div class="container">

    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">
            <i class="fas fa-chart-bar text-primary"></i>
            Tableau de bord
        </h1>

        <p class="lead text-muted">
            Découvrez les statistiques de notre médiathèque.
        </p>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">
                Statistiques par catégorie
            </h2>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Catégorie</th>
                            <th class="text-center">Nombre total de livres</th>
                            <th class="text-center">Livres disponibles</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($categories as $categorie)

                            <tr>
                                <td>
                                    <strong>{{ $categorie->nom }}</strong>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-primary">
                                        {{ $categorie->livres_count }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-success">
                                        {{ $categorie->livres_disponibles }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    Aucune catégorie active trouvée.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
