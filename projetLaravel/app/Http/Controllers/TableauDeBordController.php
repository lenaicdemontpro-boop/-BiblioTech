<?php

namespace App\Http\Controllers;

use App\Models\Categorie;

class TableauDeBordController extends Controller
{
    public function index()
    {
        $categories = Categorie::where('active', true)
            ->withCount('livres')
            ->withCount([
                'livres as livres_disponibles' => function ($query) {
                    $query->where('disponible', true);
                }
            ])
            ->orderByDesc('livres_count')
            ->get();

        return view('tableau-de-bord', compact('categories'));
    }
}
