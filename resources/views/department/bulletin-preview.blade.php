@extends('layouts.app')

@section('title', 'Prévisualisation bulletin')
@section('portal-name', 'Department')
@section('user-initials', 'PFZ')
@section('user-name', $head->name ?? 'Chef de département')
@section('user-email', $head->email ?? '')

@section('nav-links')
    <a href="{{ route('department.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('department.students') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Étudiants
    </a>
    <a href="{{ route('department.bulletins') }}" class="nav-link active">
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
        <h1>Prévisualisation du bulletin</h1>
        <p>{{ $bulletin->student->user->name ?? '—' }} — {{ $bulletin->label }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('department.bulletins.download', $bulletin->id) }}" class="btn btn-primary">⬇ Télécharger PDF</a>
        <a href="{{ route('department.bulletins') }}" class="btn btn-outline">← Retour aux bulletins</a>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 28px">
        <table style="width:100%; border-collapse: collapse; font-size: 14px;">
            <tr>
                <td style="padding:8px 0; color:#6b7a99; width: 140px">Étudiant</td>
                <td style="padding:8px 0; font-weight: 600">{{ $bulletin->student->user->name ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#6b7a99">N° étudiant</td>
                <td style="padding:8px 0">{{ $bulletin->student->numero_etudiant ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#6b7a99">Niveau</td>
                <td style="padding:8px 0">{{ $bulletin->niveau }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#6b7a99">Semestre</td>
                <td style="padding:8px 0">{{ $bulletin->semestre }} — {{ $bulletin->annee_universitaire }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#6b7a99">Moyenne</td>
                <td style="padding:8px 0; font-size: 18px; font-weight: 700">{{ $bulletin->moyenne ?? '—' }}/20</td>
            </tr>
            <tr>
                <td style="padding:8px 0; color:#6b7a99">Statut</td>
                <td style="padding:8px 0"><span class="badge badge-{{ $bulletin->status_class }}">{{ $bulletin->status }}</span></td>
            </tr>
            @if($bulletin->generated_at)
            <tr>
                <td style="padding:8px 0; color:#6b7a99">Généré le</td>
                <td style="padding:8px 0">{{ $bulletin->generated_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>

@endsection
