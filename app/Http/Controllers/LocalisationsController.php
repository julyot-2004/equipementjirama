<?php

namespace App\Http\Controllers;

use App\Models\Localisation;
use Illuminate\Http\Request;

class LocalisationsController extends Controller
{
    /**
     * Afficher la liste des localisations.
     */
    public function index(Request $r)
    {
        $localisations = Localisation::withCount('equipments')
            ->when(
                $r->q,
                fn ($q, $term) => $q->where(
                    'nom_localisation',
                    'like',
                    "%{$term}%"
                )
            )
            ->orderBy('nom_localisation')
            ->paginate(10)
            ->withQueryString();

        return view(
            'localisations.index',
            compact('localisations')
        );
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('localisations.form', [
            'localisation' => new Localisation(),
        ]);
    }

    /**
     * Enregistrer une nouvelle localisation.
     */
    public function store(Request $r)
    {
        $d = $r->validate([
            'nom_localisation' => [
                'required',
                'string',
                'max:100',
            ],
            'adresse' => [
                'nullable',
                'string',
                'max:200',
            ],
            'batiment' => [
                'nullable',
                'string',
                'max:100',
            ],
            'salle' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        Localisation::create($d);

        return redirect()
            ->route('localisations.index')
            ->with('success', 'Localisation ajoutée.');
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Localisation $localisation)
    {
        return view(
            'localisations.form',
            compact('localisation')
        );
    }

    /**
     * Mettre à jour une localisation.
     */
    public function update(Request $r, Localisation $localisation)
    {
        $d = $r->validate([
            'nom_localisation' => [
                'required',
                'string',
                'max:100',
            ],
            'adresse' => [
                'nullable',
                'string',
                'max:200',
            ],
            'batiment' => [
                'nullable',
                'string',
                'max:100',
            ],
            'salle' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $localisation->update($d);

        return redirect()
            ->route('localisations.index')
            ->with('success', 'Localisation mise à jour.');
    }

    /**
     * Supprimer une localisation.
     */
    public function destroy(Localisation $localisation)
    {
        if ($localisation->equipments()->exists()) {
            return back()->with(
                'error',
                'Cette localisation est utilisée par des équipements.'
            );
        }

        $localisation->delete();

        return back()->with(
            'success',
            'Localisation supprimée.'
        );
    }
}
