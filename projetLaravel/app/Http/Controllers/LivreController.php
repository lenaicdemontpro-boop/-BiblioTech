<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\LivreRequest;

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

    /**
     * Création d'un livre.
     */
    public function store(LivreRequest $request)
    {
        Livre::create($request->validated());

        return redirect()->route('livres.index');
    }
}
