<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Equipment;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $eq = Equipment::whereNull('archived_at');

        if ($user->hasRole(User::ROLE_SERVICE)) {
            $eq->whereHas('assignments', fn ($q) =>
                $q->whereNull('date_retour')
                    ->whereHas('user', fn ($u) =>
                        $u->where('service_id', $user->service_id)
                    )
            );
        }

        $stateStats = (clone $eq)
            ->selectRaw('etat, COUNT(*) total')
            ->groupBy('etat')
            ->pluck('total', 'etat');

        $aq = Assignment::with(['equipment', 'user.service'])
            ->latest('date_affectation');

        $mq = Maintenance::with('equipment')
            ->latest('date_maintenance');

        if ($user->hasRole(User::ROLE_SERVICE)) {
            $aq->whereHas('user', fn ($q) =>
                $q->where('service_id', $user->service_id)
            );

            $mq->whereHas('equipment.assignments', fn ($q) =>
                $q->whereHas('user', fn ($u) =>
                    $u->where('service_id', $user->service_id)
                )
            );
        }

        $stats = [
            'equipements' => (clone $eq)->count(),

            'fonctionnels' => (clone $eq)
                ->where('etat', 'Fonctionnel')
                ->count(),

            'en_panne' => (clone $eq)
                ->where('etat', 'En panne')
                ->count(),

            'en_maintenance' => (clone $eq)
                ->where('etat', 'En maintenance')
                ->count(),

            'affectations_actives' => (clone $aq)
                ->whereNull('date_retour')
                ->count(),

            'maintenances_ouvertes' => (clone $mq)
                ->whereIn('statut', ['En attente', 'En cours'])
                ->count(),

            'utilisateurs' => $user->hasRole(User::ROLE_SERVICE)
                ? null
                : User::where('active', true)->count(),
        ];

        $recentAssignments = $aq->take(6)->get();
        $recentMaintenances = $mq->take(5)->get();

        return view('dashboard', [
            'stats' => $stats,
            'stateStats' => $stateStats,
            'recentAssignments' => $recentAssignments,
            'recentMaintenances' => $recentMaintenances,
        ]);
    }
}
