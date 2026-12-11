<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Localisation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    public const STATES = [
        'Fonctionnel',
        'En panne',
        'En maintenance',
        'Hors service',
    ];

    /**
     * Afficher la liste des équipements.
     */
    public function index(Request $r)
    {
        $user = $r->user();

        $q = Equipment::with([
            'category',
            'localisation',
            'currentAssignment.user',
        ])->whereNull('archived_at');

        if ($user->hasRole(User::ROLE_SERVICE)) {
            $q->whereHas('assignments', fn ($a) =>
                $a->whereNull('date_retour')
                    ->whereHas('user', fn ($u) =>
                        $u->where('service_id', $user->service_id)
                    )
            );
        }

        $equipements = $q
            ->when($r->q, fn ($x, $term) =>
                $x->where(fn ($w) =>
                    $w->where('code_inventaire', 'like', "%{$term}%")
                        ->orWhere('designation', 'like', "%{$term}%")
                        ->orWhere('marque', 'like', "%{$term}%")
                        ->orWhere('numero_serie', 'like', "%{$term}%")
                )
            )
            ->when($r->etat, fn ($x, $etat) =>
                $x->where('etat', $etat)
            )
            ->when($r->categorie, fn ($x, $cat) =>
                $x->where('id_categorie', $cat)
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('nom_categorie')->get();
        $states = self::STATES;

        return view('equipements.index', compact(
            'equipements',
            'categories',
            'states'
        ));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $equipment = new Equipment();

        $categories = Category::orderBy('nom_categorie')->get();
        $localisations = Localisation::orderBy('nom_localisation')->get();

        return view('equipements.form', compact(
            'equipment',
            'categories',
            'localisations'
        ));
    }

    /**
     * Enregistrer un nouvel équipement.
     */
    public function store(Request $r)
    {
        Equipment::create($this->validated($r));

        return redirect()
            ->route('equipements.index')
            ->with('success', 'Équipement enregistré.');
    }

    /**
     * Afficher les détails d'un équipement.
     */
    public function show(Equipment $equipement)
    {
        if (
            auth()->user()->hasRole(User::ROLE_SERVICE)
            && !$equipement->assignments()
                ->whereNull('date_retour')
                ->whereHas('user', fn ($q) =>
                    $q->where(
                        'service_id',
                        auth()->user()->service_id
                    )
                )
                ->exists()
        ) {
            abort(403);
        }

        $equipement->load([
            'category',
            'localisation',
            'assignments.user.service',
            'maintenances',
        ]);

        return view('equipements.show', compact('equipement'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(Equipment $equipement)
    {
        $equipment = $equipement;

        $categories = Category::orderBy('nom_categorie')->get();
        $localisations = Localisation::orderBy('nom_localisation')->get();

        return view('equipements.form', compact(
            'equipment',
            'categories',
            'localisations'
        ));
    }

    /**
     * Mettre à jour un équipement.
     */
    public function update(Request $r, Equipment $equipement)
    {
        $equipement->update(
            $this->validated($r, $equipement)
        );

        return redirect()
            ->route('equipements.show', $equipement)
            ->with('success', 'Équipement mis à jour.');
    }

    /**
     * Archiver un équipement.
     */
    public function archive(Equipment $equipement)
    {
        if (
            $equipement->assignments()
                ->whereNull('date_retour')
                ->exists()
        ) {
            return back()->with(
                'error',
                'Retournez le matériel avant de l’archiver.'
            );
        }

        $equipement->update([
            'archived_at' => now(),
        ]);

        return redirect()
            ->route('equipements.index')
            ->with('success', 'Équipement archivé.');
    }

    /**
     * Valider les données d'un équipement.
     */
    private function validated(
        Request $r,
        ?Equipment $e = null
    ): array {
        return $r->validate([
            'code_inventaire' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipements', 'code_inventaire')
                    ->ignore($e?->id_equipement, 'id_equipement'),
            ],

            'designation' => [
                'required',
                'string',
                'max:150',
            ],

            'marque' => [
                'nullable',
                'string',
                'max:100',
            ],

            'modele' => [
                'nullable',
                'string',
                'max:100',
            ],

            'numero_serie' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('equipements', 'numero_serie')
                    ->ignore($e?->id_equipement, 'id_equipement'),
            ],

            'date_acquisition' => [
                'nullable',
                'date',
            ],

            'prix_acquisition' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'etat' => [
                'required',
                Rule::in(self::STATES),
            ],

            'id_categorie' => [
                'required',
                'exists:categories,id',
            ],

            'id_localisation' => [
                'nullable',
                'exists:localisations,id',
            ],
        ]);
    }
}