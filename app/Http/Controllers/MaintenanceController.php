<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    /**
     * Afficher la liste des interventions de maintenance.
     */
    public function index(Request $request)
    {
        $query = Maintenance::with('equipment')
            ->latest('date_maintenance');

        // Limiter les interventions au service de l'utilisateur connecté.
        if ($request->user()->hasRole(User::ROLE_SERVICE)) {
            $query->whereHas('equipment.assignments', function ($assignmentQuery) use ($request) {
                $assignmentQuery->whereHas('user', function ($userQuery) use ($request) {
                    $userQuery->where(
                        'service_id',
                        $request->user()->service_id
                    );
                });
            });
        }

        $maintenances = $query
            ->when($request->statut, function ($query, $statut) {
                $query->where('statut', $statut);
            })
            ->paginate(12)
            ->withQueryString();

        return view('maintenances.index', compact('maintenances'));
    }

    /**
     * Afficher le formulaire de création d'une intervention.
     */
    public function create()
    {
        $equipements = Equipment::whereNull('archived_at')
            ->orderBy('code_inventaire')
            ->get();

        return view('maintenances.create', compact('equipements'));
    }

    /**
     * Enregistrer une nouvelle intervention.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_equipement' => [
                'required',
                'exists:equipements,id_equipement',
            ],
            'date_maintenance' => [
                'required',
                'date',
            ],
            'type_maintenance' => [
                'required',
                'string',
                'max:50',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'cout' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'statut' => [
                'required',
                Rule::in([
                    'En attente',
                    'En cours',
                    'Terminée',
                    'Annulée',
                ]),
            ],
        ]);

        $maintenance = Maintenance::create($data);

        // Mettre l'équipement en maintenance si l'intervention commence.
        if ($data['statut'] === 'En cours') {
            $maintenance->equipment()->update([
                'etat' => 'En maintenance',
            ]);
        }

        return redirect()
            ->route('maintenances.index')
            ->with('success', 'Intervention enregistrée.');
    }

    /**
     * Clôturer une intervention.
     */
    public function close(Maintenance $maintenance)
    {
        if ($maintenance->statut === 'Terminée') {
            return back()->with(
                'error',
                'Cette intervention est déjà terminée.'
            );
        }

        $maintenance->update([
            'statut' => 'Terminée',
        ]);

        if ($maintenance->equipment?->etat === 'En maintenance') {
            $maintenance->equipment->update([
                'etat' => 'Fonctionnel',
            ]);
        }

        return back()->with(
            'success',
            'Intervention clôturée.'
        );
    }
}
