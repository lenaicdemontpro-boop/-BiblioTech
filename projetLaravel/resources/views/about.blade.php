@extends('layouts.app')

@section('content')

<div class="container">

    {{-- Présentation --}}
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">
            <i class="fas fa-book-open text-primary"></i>
            Bienvenue à BiblioTech
        </h1>

        <p class="lead text-muted">
            Votre médiathèque, un espace de lecture, de découverte et de partage.
        </p>
    </div>

    {{-- Présentation de la médiathèque --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h2 class="h4 mb-3">
                <i class="fas fa-landmark text-primary"></i>
                Qui sommes-nous ?
            </h2>

            <p>
                BiblioTech est une médiathèque ouverte à tous.
                Nous proposons un large choix de livres pour tous les âges
                et tous les goûts.
            </p>

            <p>
                Notre objectif est de favoriser la lecture,
                la culture et l'accès à l'information.
            </p>

        </div>
    </div>

    <div class="row">

        {{-- Adresse --}}
        <div class="col-md-6 mb-4">

            <div class="card shadow-sm h-100">
                <div class="card-body p-4">

                    <h2 class="h4 mb-3">
                        <i class="fas fa-map-marker-alt text-danger"></i>
                        Notre adresse
                    </h2>

                    <p class="mb-1">
                        BiblioTech
                    </p>

                    <p class="mb-1">
                        À compléter : numéro et nom de rue
                    </p>

                    <p>
                        À compléter : code postal et ville
                    </p>

                </div>
            </div>

        </div>

        {{-- Horaires --}}
        <div class="col-md-6 mb-4">

            <div class="card shadow-sm h-100">
                <div class="card-body p-4">

                    <h2 class="h4 mb-3">
                        <i class="fas fa-clock text-primary"></i>
                        Nos horaires d'ouverture
                    </h2>

                    <table class="table table-striped">

                        <tbody>
                            <tr>
                                <td>Lundi</td>
                                <td>Fermé</td>
                            </tr>

                            <tr>
                                <td>Mardi</td>
                                <td>9h00 - 18h00</td>
                            </tr>

                            <tr>
                                <td>Mercredi</td>
                                <td>9h00 - 18h00</td>
                            </tr>

                            <tr>
                                <td>Jeudi</td>
                                <td>9h00 - 18h00</td>
                            </tr>

                            <tr>
                                <td>Vendredi</td>
                                <td>9h00 - 18h00</td>
                            </tr>

                            <tr>
                                <td>Samedi</td>
                                <td>9h00 - 17h00</td>
                            </tr>

                            <tr>
                                <td>Dimanche</td>
                                <td>Fermé</td>
                            </tr>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection

