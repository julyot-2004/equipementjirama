@extends('layouts.app')

@section('title', 'Affectations')

@section('page-heading', 'Affectations')

@section('content')

<div class="page-heading-row">
    <div>
        <div class="eyebrow">MOUVEMENTS DU MATÉRIEL</div>
        <h1>Affectations</h1>
        <p>Suivez les attributions et les retours des équipements.</p>
    </div>

    @if(auth()->user()->hasAnyRole(['admin', 'responsable_informatique']))
        <a class="btn btn-primary" href="{{ route('affectations.create') }}">
            <i class="bi bi-plus-lg me-2"></i>
            Nouvelle affectation
        </a>
    @endif
</div>

<div class="panel-card">

    <div class="panel-toolbar">

        <form method="GET" class="d-flex gap-2">

            <select class="form-select form-select-sm" name="statut">

                <option value="">Tous les mouvements</option>

                <option
                    value="active"
                    @selected(request('statut') === 'active')
                >
                    En cours
                </option>

                <option
                    value="returned"
                    @selected(request('statut') === 'returned')
                >
                    Retournés
                </option>

            </select>

            <button type="submit" class="btn btn-light btn-sm">
                Filtrer
            </button>

        </form>

        <span class="result-count">
            {{ $affectations->total() }} mouvement(s)
        </span>

    </div>

    <div class="table-responsive">

        <table class="table data-table">

            <thead>
                <tr>
                    <th>ÉQUIPEMENT</th>
                    <th>UTILISATEUR</th>
                    <th>SERVICE</th>
                    <th>AFFECTATION</th>
                    <th>RETOUR</th>
                    <th>STATUT / ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($affectations as $a)

                    <tr>

                        <td>
                            <strong>
                                {{ $a->equipment?->designation ?? '—' }}
                            </strong>

                            <small class="d-block text-muted">
                                {{ $a->equipment?->code_inventaire ?? '—' }}
                            </small>
                        </td>

                        <td>
                            {{ $a->user?->full_name ?? '—' }}
                        </td>

                        <td>
                            {{ $a->user?->service?->nom_service ?? '—' }}
                        </td>

                        <td>
                            {{ $a->date_affectation?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td>
                            {{ $a->date_retour?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td>

                            @if($a->date_retour)

                                <span class="status-pill status-neutral">
                                    Retourné
                                </span>

                            @else

                                <span class="status-pill status-blue">
                                    En cours
                                </span>

                                @if(auth()->user()->hasAnyRole(['admin', 'responsable_informatique']))

                                    <form
                                        class="d-inline"
                                        method="POST"
                                        action="{{ route('affectations.return', $a) }}"
                                        onsubmit="return confirm('Confirmer le retour de ce matériel aujourd’hui ?')"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="date_retour"
                                            value="{{ now()->toDateString() }}"
                                        >

                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                            Retour
                                        </button>

                                    </form>

                                @endif

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty-state">
                            Aucune affectation trouvée.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="panel-pagination">
        {{ $affectations->links() }}
    </div>

</div>

@endsection