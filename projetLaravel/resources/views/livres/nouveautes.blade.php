@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="mb-4">
        <i class="fas fa-star text-warning"></i>
        Les nouveautés
    </h1>

    <p class="text-muted">
        Découvrez les 6 derniers livres disponibles dans notre médiathèque.
    </p>

    <div class="row">

        @forelse ($livres as $livre)

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow-sm">

                    <div class="book-cover"
                         style="--couleur: {{ $livre->categorie->couleur ?? '#6c757d' }}">

                        <span class="book-title">
                            {{ $livre->titre }}
                        </span>

                    </div>

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $livre->titre }}
                        </h5>

                        <p class="card-text">
                            <strong>Auteur :</strong>
                            {{ $livre->auteur->nom_complet ?? 'Auteur inconnu' }}
                        </p>

                        <p class="card-text">
                            <strong>Catégorie :</strong>
                            {{ $livre->categorie->nom ?? 'Non classé' }}
                        </p>

                        <span class="badge bg-success">
                            Disponible
                        </span>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Aucun livre disponible pour le moment.
                </div>
            </div>

        @endforelse

    </div>

</div>

@endsection

