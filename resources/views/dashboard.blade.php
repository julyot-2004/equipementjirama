
@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-heading', 'Tableau de bord')

@section('content')

    {{-- En-tête du tableau de bord --}}
    <div class="page-heading-row">
        <div>
            <div class="eyebrow">APERÇU GÉNÉRAL</div>

            <h1>
                Bonjour, {{ auth()->user()->prenom ?: auth()->user()->nom }}
              
            </h1>

            <p>
                Voici un aperçu de l'activité de votre parc informatique.
            </p>
        </div>

        <a href="{{ route('equipements.index') }}" class="btn btn-primary">
            <i class="bi bi-pc-display me-2"></i>
            Voir les équipements
        </a>
    </div>


    {{-- Statistiques principales --}}
    <div class="stats-grid">

        <div class="stat-card stat-primary">
            <div class="stat-top">
                <span>Parc informatique</span>

                <span class="stat-icon">
                    <i class="bi bi-pc-display-horizontal"></i>
                </span>
            </div>

            <div class="stat-value">
                {{ number_format($stats['equipements'], 0, ',', ' ') }}
            </div>

            <div class="stat-foot">
                Équipements actifs recensés
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-top">
                <span>Fonctionnels</span>

                <span class="stat-icon icon-green">
                    <i class="bi bi-check2-circle"></i>
                </span>
            </div>

            <div class="stat-value">
                {{ number_format($stats['fonctionnels'], 0, ',', ' ') }}
            </div>

            <div class="stat-foot">
                En bon état de fonctionnement
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-top">
                <span>En panne</span>

                <span class="stat-icon icon-red">
                    <i class="bi bi-exclamation-triangle"></i>
                </span>
            </div>

            <div class="stat-value">
                {{ number_format($stats['en_panne'], 0, ',', ' ') }}
            </div>

            <div class="stat-foot">
                Équipements à diagnostiquer
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-top">
                <span>En maintenance</span>

                <span class="stat-icon icon-orange">
                    <i class="bi bi-tools"></i>
                </span>
            </div>

            <div class="stat-value">
                {{ number_format($stats['en_maintenance'], 0, ',', ' ') }}
            </div>

            <div class="stat-foot">
                Interventions en cours
            </div>
        </div>

    </div>


    {{-- Statistiques secondaires --}}
    <div class="stats-grid stats-grid-secondary">

        <div class="mini-stat">
            <span class="mini-stat-icon">
                <i class="bi bi-arrow-left-right"></i>
            </span>

            <div>
                <strong>{{ $stats['affectations_actives'] }}</strong>
                <small>Affectations actives</small>
            </div>
        </div>


        <div class="mini-stat">
            <span class="mini-stat-icon">
                <i class="bi bi-wrench-adjustable"></i>
            </span>

            <div>
                <strong>{{ $stats['maintenances_ouvertes'] }}</strong>
                <small>Interventions ouvertes</small>
            </div>
        </div>


        @if (!is_null($stats['utilisateurs']))
            <div class="mini-stat">
                <span class="mini-stat-icon">
                    <i class="bi bi-people"></i>
                </span>

                <div>
                    <strong>{{ $stats['utilisateurs'] }}</strong>
                    <small>Comptes actifs</small>
                </div>
            </div>
        @endif

    </div>


    {{-- État du parc et dernières maintenances --}}
    <div class="dashboard-grid">

        {{-- Répartition des équipements --}}
        <section class="panel-card">

            <div class="panel-header">
                <div>
                    <h2>État du parc</h2>
                    <p>Répartition des équipements par état</p>
                </div>

                <a href="{{ route('rapports.index') }}" class="text-link">
                    Rapports
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>


            @php
                $colors = [
                    'Fonctionnel' => '#16a477',
                    'En panne' => '#e05d65',
                    'En maintenance' => '#e9a23b',
                    'Hors service' => '#7c8798',
                ];
            @endphp


            <div class="state-list">

                @foreach (['Fonctionnel', 'En panne', 'En maintenance', 'Hors service'] as $state)

                    @php
                        $count = (int) ($stateStats[$state] ?? 0);

                        $percentage = $stats['equipements']
                            ? round(($count / $stats['equipements']) * 100)
                            : 0;
                    @endphp

                    <div class="state-row">

                        <div class="state-label">
                            <span
                                class="state-dot"
                                style="--state-color: {{ $colors[$state] }}"
                            ></span>

                            {{ $state }}

                            <strong>{{ $count }}</strong>
                        </div>


                        <div class="progress state-progress">
                            <div
                                class="progress-bar"
                                style="
                                    width: {{ $percentage }}%;
                                    background: {{ $colors[$state] }};
                                "
                            ></div>
                        </div>

                    </div>

                @endforeach

            </div>

        </section>


        {{-- Dernières maintenances --}}
        <section class="panel-card">

            <div class="panel-header">
                <div>
                    <h2>Dernières maintenances</h2>
                    <p>Activité technique récente</p>
                </div>

                <a href="{{ route('maintenances.index') }}" class="text-link">
                    Tout voir
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>


            <div class="activity-list">

                @forelse ($recentMaintenances as $m)

                    <div class="activity-item">

                        <span class="activity-icon">
                            <i class="bi bi-tools"></i>
                        </span>


                        <div class="activity-copy">
                            <strong>
                                {{ $m->equipment?->designation ?? 'Équipement supprimé' }}
                            </strong>

                            <small>
                                {{ $m->type_maintenance }}
                                ·
                                {{ $m->date_maintenance->format('d/m/Y') }}
                            </small>
                        </div>


                        <span class="status-pill {{
                            $m->statut === 'Terminée'
                                ? 'status-green'
                                : ($m->statut === 'En cours'
                                    ? 'status-orange'
                                    : 'status-neutral')
                        }}">
                            {{ $m->statut }}
                        </span>

                    </div>

                @empty

                    <div class="empty-state">
                        Aucune maintenance enregistrée.
                    </div>

                @endforelse

            </div>

        </section>

    </div>


    {{-- Affectations récentes --}}
    <section class="panel-card mt-4">

        <div class="panel-header">
            <div>
                <h2>Affectations récentes</h2>
                <p>Derniers mouvements du matériel</p>
            </div>

            <a href="{{ route('affectations.index') }}" class="text-link">
                Historique complet
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>


        <div class="table-responsive">

            <table class="table data-table">

                <thead>
                    <tr>
                        <th>ÉQUIPEMENT</th>
                        <th>UTILISATEUR</th>
                        <th>SERVICE</th>
                        <th>DATE</th>
                        <th>STATUT</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse ($recentAssignments as $a)

                        <tr>

                            <td>
                                <strong>
                                    {{ $a->equipment?->designation }}
                                </strong>

                                <small class="d-block text-muted">
                                    {{ $a->equipment?->code_inventaire }}
                                </small>
                            </td>


                            <td>
                                {{ $a->user?->full_name }}
                            </td>


                            <td>
                                {{ $a->user?->service?->nom_service ?? '—' }}
                            </td>


                            <td>
                                {{ $a->date_affectation->format('d/m/Y') }}
                            </td>


                            <td>
                                <span class="status-pill {{
                                    $a->date_retour
                                        ? 'status-neutral'
                                        : 'status-blue'
                                }}">
                                    {{ $a->date_retour ? 'Retourné' : 'En cours' }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                Aucune affectation.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
