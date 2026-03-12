@extends('layouts.app')

@section('title', 'Signaler un problème')
@section('portal-name', 'Portail Étudiant')
@section('user-initials', 'AB')
@section('user-name', $student->name ?? 'Ahmed Benali')
@section('user-email', $student->email ?? 'ahmed.benali@univ.dz')

@section('nav-links')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Accueil
    </a>
    <a href="{{ route('student.grades') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        Mes notes
    </a>
    <a href="{{ route('student.bulletins') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Mes bulletins
    </a>
    <a href="{{ route('student.report') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Signaler un problème
    </a>
@endsection

@push('styles')
<style>
    .report-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
        align-items: start;
    }

    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #1a2744;
        margin-bottom: 6px;
    }
    .form-group .hint { font-weight: 400; color: #6b7a99; font-size: 12px; margin-left: 6px; }
    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 10px;
        font-size: 14px;
        color: #1a2744;
        background: white;
        transition: border-color 0.15s;
        outline: none;
        font-family: inherit;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: #3d6dd4; }
    .form-textarea { min-height: 120px; resize: vertical; }
    .form-select { appearance: none; cursor: pointer; }

    .submit-area {
        display: flex;
        gap: 12px;
        align-items: center;
        padding: 20px 22px;
        border-top: 1px solid #dde3f0;
    }

    .past-reports { display: flex; flex-direction: column; }

    .report-item {
        padding: 16px 22px;
        border-bottom: 1px solid #dde3f0;
    }
    .report-item:last-child { border-bottom: none; }
    .report-item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
    }
    .report-subject { font-size: 14px; font-weight: 600; }
    .report-desc { font-size: 12px; color: #6b7a99; }
    .report-date { font-size: 11px; color: #6b7a99; margin-top: 6px; }

    .success-alert {
        background: #d1fae5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 14px 18px;
        color: #065f46;
        font-size: 14px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Signaler les problèmes</h1>
    <p>Soumettre le bulletin concerné</p>
</div>

@if(session('success'))
    <div class="success-alert">✓ {{ session('success') }}</div>
@endif

<div class="report-layout">
    <!-- FORM -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Nouveau Signalement</span>
        </div>
        <div class="card-body" style="padding: 22px">
            <form method="POST" action="{{ route('student.report.store') }}">
                @csrf

                <div class="form-group">
                    <label for="type">Types du problème</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="" disabled selected>Sélectionnez un type</option>
                        <option value="grade_error">Erreur de Note</option>
                        <option value="bulletin_error">Erreur de Bulletin</option>
                        <option value="missing_grade">Note Manquante</option>
                        <option value="other">Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="subject">Matière Associée <span class="hint">(optionnel)</span></label>
                    <select name="subject_id" id="subject" class="form-select">
                        <option value="">-- Sélectionnez une matière --</option>
                        @forelse($subjects ?? [] as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->code }} — {{ $subject->name }}</option>
                        @empty
                            <option value="inf401">INF401 — Intelligence Artificielle</option>
                            <option value="inf402">INF402 — Compilation</option>
                            <option value="inf403">INF403 — Securite Informatique</option>
                            <option value="inf404">INF404 — Projet Integre</option>
                        @endforelse
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea
                        name="description"
                        id="description"
                        class="form-textarea"
                        placeholder="Décrivez le problème en détail..."
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <div class="submit-area">
                    <button type="submit" class="btn btn-primary">Soumettre signalement</button>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>

    <!-- PAST REPORTS -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Mes signalements</span>
        </div>
        <div class="past-reports">
            @forelse($myReports ?? [] as $report)
                <div class="report-item">
                    <div class="report-item-header">
                        <span class="report-subject">{{ $report->subject_name ?? 'General' }}</span>
                        <span class="badge badge-{{ strtolower($report->status) }}">{{ $report->status }}</span>
                    </div>
                    <div class="report-desc">{{ Str::limit($report->description, 60) }}</div>
                    <div class="report-date">{{ $report->created_at->format('d M Y') }}</div>
                </div>
            @empty
                <div class="report-item">
                    <div class="report-item-header">
                        <span class="report-subject">MATH101 — Analyse 1</span>
                        <span class="badge badge-resolved">Résolu</span>
                    </div>
                    <div class="report-desc">Note semblait incorrecte après le recalcul</div>
                    <div class="report-date">15 Oct 2024</div>
                </div>
                <div class="report-item">
                    <div class="report-item-header">
                        <span class="report-subject">L2 — S1 Bulletin</span>
                        <span class="badge badge-review">En revue</span>
                    </div>
                    <div class="report-desc">Note manquante pour INF201</div>
                    <div class="report-date">03 Nov 2024</div>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
