<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Localisation;
use App\Models\User;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    /**
     * Récupérer les équipements visibles par l'utilisateur connecté.
     */
    private function visibleEquipment(Request $request)
    {
        $query = Equipment::whereNull('archived_at');

        // Limiter les équipements au service de l'utilisateur connecté.
        if ($request->user()->hasRole(User::ROLE_SERVICE)) {
            $query->whereHas('assignments', function ($assignmentQuery) use ($request) {
                $assignmentQuery
                    ->whereNull('date_retour')
                    ->whereHas('user', function ($userQuery) use ($request) {
                        $userQuery->where(
                            'service_id',
                            $request->user()->service_id
                        );
                    });
            });
        }

        return $query;
    }

    /**
     * Afficher les statistiques et les rapports.
     */
    public function index(Request $request)
    {
        $equipmentQuery = $this->visibleEquipment($request);

        // Statistiques par état.
        $byState = (clone $equipmentQuery)
            ->selectRaw('etat, COUNT(*) total')
            ->groupBy('etat')
            ->orderBy('etat')
            ->get();

        // Statistiques par catégorie.
        $byCategory = Category::withCount([
            'equipments' => function ($query) use ($request) {
                $query->whereNull('archived_at');

                if ($request->user()->hasRole(User::ROLE_SERVICE)) {
                    $query->whereHas('assignments', function ($assignmentQuery) use ($request) {
                        $assignmentQuery
                            ->whereNull('date_retour')
                            ->whereHas('user', function ($userQuery) use ($request) {
                                $userQuery->where(
                                    'service_id',
                                    $request->user()->service_id
                                );
                            });
                    });
                }
            },
        ])
            ->orderBy('nom_categorie')
            ->get();

        // Statistiques par localisation.
        $byLocation = Localisation::withCount([
            'equipments' => function ($query) use ($request) {
                $query->whereNull('archived_at');

                if ($request->user()->hasRole(User::ROLE_SERVICE)) {
                    $query->whereHas('assignments', function ($assignmentQuery) use ($request) {
                        $assignmentQuery
                            ->whereNull('date_retour')
                            ->whereHas('user', function ($userQuery) use ($request) {
                                $userQuery->where(
                                    'service_id',
                                    $request->user()->service_id
                                );
                            });
                    });
                }
            },
        ])
            ->orderBy('nom_localisation')
            ->get();

        // Valeur totale des équipements visibles.
        $totalValue = (clone $equipmentQuery)
            ->sum('prix_acquisition');

        return view('reports.index', compact(
            'byState',
            'byCategory',
            'byLocation',
            'totalValue'
        ));
    }

    /**
     * Exporter les équipements au format CSV.
     */
    public function csv(Request $request)
    {
        $items = $this->visibleEquipment($request)
            ->with([
                'category',
                'localisation',
                'currentAssignment.user.service',
            ])
            ->orderBy('code_inventaire')
            ->get();

        return response()->streamDownload(function () use ($items) {
            $output = fopen('php://output', 'w');

            // BOM UTF-8 pour assurer la compatibilité avec Excel.
            fwrite($output, "\xEF\xBB\xBF");

            // En-têtes du fichier CSV.
            fputcsv($output, [
                'Code inventaire',
                'Désignation',
                'Catégorie',
                'Marque',
                'Modèle',
                'N° série',
                'Date acquisition',
                'Prix',
                'État',
                'Localisation',
                'Affecté à',
                'Service',
            ], ';');

            // Données des équipements.
            foreach ($items as $equipment) {
                fputcsv($output, [
                    $equipment->code_inventaire,
                    $equipment->designation,
                    $equipment->category?->nom_categorie,
                    $equipment->marque,
                    $equipment->modele,
                    $equipment->numero_serie,
                    $equipment->date_acquisition?->format('d/m/Y'),
                    $equipment->prix_acquisition,
                    $equipment->etat,
                    $equipment->localisation?->nom_localisation,
                    $equipment->currentAssignment?->user?->full_name,
                    $equipment->currentAssignment?->user?->service?->nom_service,
                ], ';');
            }

            fclose($output);
        }, 'rapport-equipements-jirama.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
