<?php
namespace App\Http\Controllers;
use App\Models\Assignment;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssignmentsController extends Controller
{
    public function index(Request $r)
    {
        $q = Assignment::with(['equipment', 'user.service'])
            ->latest('date_affectation');

        if ($r->user()->hasRole(User::ROLE_SERVICE)) {
            $q->whereHas('user', fn ($u) =>
                $u->where('service_id', $r->user()->service_id)
            );
        }

        $affectations = $q
            ->when(
                $r->statut === 'active',
                fn ($x) => $x->whereNull('date_retour')
            )
            ->when(
                $r->statut === 'returned',
                fn ($x) => $x->whereNotNull('date_retour')
            )
            ->paginate(12)
            ->withQueryString();

        return view('affectations.index', compact('affectations'));
    }

    public function create()
    {
        $equipements = Equipment::whereNull('archived_at')
            ->whereDoesntHave('assignments', fn ($q) =>
                $q->whereNull('date_retour')
            )
            ->orderBy('code_inventaire')
            ->get();

        $utilisateurs = User::where('active', true)
            ->with('service')
            ->orderBy('nom')
            ->get();

        return view(
            'affectations.create',
            compact('equipements', 'utilisateurs')
        );
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'id_equipement' => [
                'required',
                'exists:equipements,id_equipement',
            ],
            'id_utilisateur' => [
                'required',
                'exists:users,id',
            ],
            'date_affectation' => [
                'required',
                'date',
            ],
            'observation' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($d) {

            $e = Equipment::whereKey($d['id_equipement'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($e->archived_at) {
                throw ValidationException::withMessages([
                    'id_equipement' => 'Cet équipement est archivé.',
                ]);
            }

            if (
                Assignment::where('id_equipement', $e->id_equipement)
                    ->whereNull('date_retour')
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'id_equipement' => 'Cet équipement est déjà affecté.',
                ]);
            }

            Assignment::create($d);
        });

        return redirect()
            ->route('affectations.index')
            ->with('success', 'Affectation enregistrée.');
    }

    public function returnEquipment(Request $r, Assignment $affectation)
    {
        if ($affectation->date_retour) {
            return back()->with(
                'error',
                'Cette affectation est déjà clôturée.'
            );
        }

        $d = $r->validate([
            'date_retour' => [
                'required',
                'date',
                'after_or_equal:' . $affectation->date_affectation->format('Y-m-d'),
            ],
            'observation' => [
                'nullable',
                'string',
            ],
        ]);

        $affectation->update($d);

        return back()->with(
            'success',
            'Retour de l’équipement enregistré.'
        );
    }
}
