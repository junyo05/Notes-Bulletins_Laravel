@extends('layouts.app')

@section('title', 'Mes bulletins')
@section('portal-name', 'Portail Étudiant')
@section('user-initials', 'AB')
@section('user-name', $student->name ?? 'Étudiant')
@section('user-email', $student->email ?? '')

@section('nav-links')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Accueil
    </a>
    <a href="{{ route('student.grades') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        Mes notes
    </a>
    <a href="{{ route('student.bulletins') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Mes bulletins
    </a>
    <a href="{{ route('student.report') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Signaler un problème
    </a>
@endsection

@push('styles')
<style>
    .bulletin-table { width: 100%; border-collapse: collapse; }
    .bulletin-table th {
        padding: 12px 20px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7a99;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #fafbfd;
        border-bottom: 1px solid #dde3f0;
    }
    .bulletin-table td {
        padding: 14px 20px;
        border-bottom: 1px solid #dde3f0;
        font-size: 14px;
    }
    .bulletin-table tr:last-child td { border-bottom: none; }
    .bulletin-table tr:hover td { background: #fafbfd; }
    .icon-btn {
        padding: 6px 12px;
        border: 1px solid #dde3f0;
        border-radius: 7px;
        font-size: 12px;
        background: white;
        cursor: pointer;
        text-decoration: none;
        color: #1a2744;
        transition: all 0.15s;
    }
    .icon-btn:hover { background: #1a2744; color: white; }
    .icon-btn:disabled, .icon-btn.disabled { opacity: 0.6; cursor: not-allowed; }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Mes bulletins</h1>
    <p>Consultez et téléchargez vos bulletins de notes</p>
</div>

@if(session('error'))
    <div class="card" style="margin-bottom:20px; border-color:#ef4444; background:#fef2f2">
        <div class="card-body" style="padding:14px 22px; color:#991b1b">{{ session('error') }}</div>
    </div>
@endif
@if(session('info'))
    <div class="card" style="margin-bottom:20px; border-color:#3d6dd4; background:#eff6ff">
        <div class="card-body" style="padding:14px 22px; color:#1e40af">{{ session('info') }}</div>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <span class="card-title">Bulletins disponibles</span>
    </div>
    <div class="card-body">
        <table class="bulletin-table">
            <thead>
                <tr>
                    <th>Niveau</th>
                    <th>Semestre</th>
                    <th>Année</th>
                    <th>Moyenne</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bulletins ?? [] as $bulletin)
                <tr>
                    <td style="font-weight:600">{{ $bulletin->niveau }}</td>
                    <td>{{ $bulletin->semestre }}</td>
                    <td>{{ $bulletin->annee_universitaire }}</td>
                    <td style="font-weight:700">{{ $bulletin->moyenne !== null ? $bulletin->moyenne . '/20' : '—' }}</td>
                    <td><span class="badge badge-{{ $bulletin->status_class }}">{{ $bulletin->status }}</span></td>
                    <td>
                        @if($bulletin->is_available)
                            <a href="{{ route('student.bulletins.download', $bulletin->id) }}" class="icon-btn">⬇ Télécharger PDF</a>
                        @else
                            <span class="icon-btn disabled">Bientôt disponible</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding: 32px; color: #6b7a99;">Aucun bulletin généré pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
