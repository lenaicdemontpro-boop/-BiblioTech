<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LivreController extends Controller
{
    /**
     * Catalogue public.
     */
    public function index(): View
    {
        $livres = Livre::with(['categorie', 'auteur'])->orderBy('titre')->get();

        return view('livres.index', [
            'livres' => $livres,
            'categories' => Categorie::actives()->orderBy('nom')->get(),
            'stats' => [
                'totalLivres' => $livres->count(),
                'livresDisponibles' => $livres->where('disponible', true)->count(),
                'totalCategories' => Categorie::actives()->count(),
            ],
        ]);
    }

    /**
     * Fiche d'un livre avec liaison de modèle.
     */
    public function show(Livre $livre): View
    {
        $livre->load(['categorie', 'auteur']);

        $livresAssocies = Livre::with(['categorie', 'auteur'])
            ->where('categorie_id', $livre->categorie_id)
            ->whereKeyNot($livre->id)
            ->take(3)
            ->get();

        return view('livres.show', [
            'livre' => $livre,
            'livresAssocies' => $livresAssocies,
        ]);
    }
    public function nouveautes()
    {
        $livres = Livre::with(['auteur', 'categorie'])
            ->where('disponible', true)
            ->latest()
            ->take(6)
            ->get();

        return view('livres.nouveautes', compact('livres'));
    }

    /**
     * Recherche par titre ou auteur.
     */
    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $livres = Livre::with(['categorie', 'auteur'])
            ->when($query !== '', fn ($builder) => $builder->recherche($query))
            ->orderBy('titre')
            ->get();

        return view('livres.search', [
            'livres' => $livres,
            'query' => $query,
            'total' => $livres->count(),
        ]);
    }
}
