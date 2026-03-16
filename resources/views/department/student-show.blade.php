@extends('layouts.app')

@section('title', 'Fiche étudiant')
@section('portal-name', 'Department')
@section('user-initials', 'PFZ')
@section('user-name', $head->name ?? 'Chef de département')
@section('user-email', $head->email ?? '')

@section('nav-links')
    <a href="{{ route('department.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('department.students') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Étudiants
    </a>
    <a href="{{ route('department.bulletins') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Bulletins
    </a>
    <a href="{{ route('department.reports') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
        Rapports
    </a>
@endsection

@section('content')

<div class="page-header" style="display:flex;justify-content:space-between;align-items:center">
    <div>
        <h1>Fiche étudiant</h1>
        <p>{{ $student->user->name ?? '—' }} — {{ $student->numero_etudiant }}</p>
    </div>
    <a href="{{ route('department.students') }}" class="btn btn-outline">← Liste des étudiants</a>
</div>

<div class="card" style="margin-bottom: 20px">
    <div class="card-header">
        <span class="card-title">Informations</span>
    </div>
    <div class="card-body" style="padding: 22px">
        <p><strong>Nom :</strong> {{ $student->user->name ?? '—' }}</p>
        <p><strong>Email :</strong> {{ $student->user->email ?? '—' }}</p>
        <p><strong>N° étudiant :</strong> {{ $student->numero_etudiant }}</p>
        <p><strong>Niveau :</strong> {{ $student->niveau }}</p>
        <p><strong>Spécialité :</strong> {{ $student->specialite ?? '—' }}</p>
    </div>
</div>

<div class="two-col">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Notes récentes</span>
        </div>
        <div class="card-body">
            @forelse($student->grades->take(10) ?? [] as $grade)
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">{{ $grade->course->code ?? '—' }} — {{ $grade->course->name ?? '—' }}</span>
                    <span class="list-row-sub">TD: {{ $grade->note_td ?? '—' }} · TP: {{ $grade->note_tp ?? '—' }} · Examen: {{ $grade->note_exam ?? '—' }}</span>
                </div>
                <span class="list-row-value">{{ $grade->note_finale !== null ? $grade->note_finale . '/20' : '—' }}</span>
            </div>
            @empty
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-sub">Aucune note enregistrée</span>
                </div>
            </div>
            @endforelse
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <span class="card-title">Bulletins</span>
        </div>
        <div class="card-body">
            @forelse($student->bulletins ?? [] as $bulletin)
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">{{ $bulletin->niveau }} — {{ $bulletin->semestre }}</span>
                    <span class="list-row-sub">{{ $bulletin->annee_universitaire }}</span>
                </div>
                <span class="list-row-value">{{ $bulletin->moyenne ?? '—' }}/20</span>
            </div>
            @empty
            <div class="list-row">
                <span class="list-row-sub">Aucun bulletin</span>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Signalements</span>
    </div>
    <div class="card-body">
        @forelse($student->reports ?? [] as $report)
        <div class="list-row">
            <div class="list-row-left">
                <span class="list-row-name">{{ $report->type_label }}</span>
                <span class="list-row-sub">{{ Str::limit($report->description, 60) }}</span>
            </div>
            <span class="badge badge-{{ $report->status_class }}">{{ $report->status_label }}</span>
        </div>
        @empty
        <div class="list-row">
            <span class="list-row-sub">Aucun signalement</span>
        </div>
        @endforelse
    </div>
</div>

@endsection
