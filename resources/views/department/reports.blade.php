@extends('layouts.app')

@section('title', 'Reports')
@section('portal-name', 'Department')
@section('user-initials', 'PFZ')
@section('user-name', $head->name ?? 'Pr. Fatima Zerhouni')
@section('user-email', $head->email ?? 'f.zerhouni@univ.dz')

@section('nav-links')
    <a href="{{ route('department.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('department.students') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Étudiants
    </a>
    <a href="{{ route('department.bulletins') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Bulletins
    </a>
    <a href="{{ route('department.reports') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Rapports
    </a>
@endsection

@push('styles')
<style>
    .reports-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
        align-items: start;
    }

    .report-item {
        padding: 18px 22px;
        border-bottom: 1px solid #dde3f0;
        cursor: pointer;
        transition: background 0.15s;
    }
    .report-item:last-child { border-bottom: none; }
    .report-item:hover { background: #fafbfd; }
    .report-item.selected { background: #f0f5ff; border-left: 3px solid #3d6dd4; }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 6px;
    }
    .report-name { font-size: 14px; font-weight: 600; }
    .report-subject { font-size: 13px; color: #6b7a99; }
    .report-desc { font-size: 13px; color: #1a2744; margin-top: 6px; }
    .report-date { font-size: 11px; color: #6b7a99; margin-top: 6px; }

    /* Detail panel */
    .detail-panel {
        position: sticky;
        top: 20px;
    }

    .detail-field { margin-bottom: 16px; }
    .detail-label { font-size: 12px; font-weight: 600; color: #6b7a99; text-transform: uppercase; margin-bottom: 4px; }
    .detail-value { font-size: 14px; color: #1a2744; }

    .response-textarea {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 10px;
        font-size: 14px;
        resize: vertical;
        min-height: 100px;
        font-family: inherit;
        outline: none;
    }
    .response-textarea:focus { border-color: #3d6dd4; }

    .status-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .filter-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 0;
        padding: 14px 22px;
        border-bottom: 1px solid #dde3f0;
    }
    .filter-tab {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        background: #f0f2f7;
        color: #6b7a99;
        transition: all 0.15s;
    }
    .filter-tab.active { background: #1a2744; color: white; }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Rapports étudiants</h1>
    <p>Examiner et répondre aux problèmes soumis</p>
</div>

<div class="reports-layout">
    <!-- Report list -->
    <div class="card">
        <div class="filter-tabs">
            <button class="filter-tab active">Tous (3)</button>
            <button class="filter-tab">En attente (1)</button>
            <button class="filter-tab">En revue (1)</button>
            <button class="filter-tab">Résolus (1)</button>
        </div>
        <div class="card-body">
            @forelse($reports ?? [] as $report)
<<<<<<< HEAD
                <div class="report-item {{ $loop->first ? 'selected' : '' }}">
=======
                <a href="{{ route('department.reports', ['report' => $report->id]) }}" class="report-item {{ ($selectedReport->id ?? null) == $report->id ? 'selected' : '' }}" style="text-decoration:none;color:inherit;display:block">
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
                    <div class="report-header">
                        <div>
                            <div class="report-name">{{ $report->student_name }}</div>
                            <div class="report-subject">{{ $report->subject }}</div>
                        </div>
<<<<<<< HEAD
                        <span class="badge badge-{{ strtolower(str_replace(' ','',$report->status)) }}">{{ $report->status }}</span>
                    </div>
                    <div class="report-desc">{{ Str::limit($report->description, 80) }}</div>
                    <div class="report-date">{{ $report->created_at->format('d M Y') }}</div>
                </div>
=======
                        <span class="badge badge-{{ $report->status_class }}">{{ $report->status_label }}</span>
                    </div>
                    <div class="report-desc">{{ Str::limit($report->description, 80) }}</div>
                    <div class="report-date">{{ $report->created_at->format('d M Y') }}</div>
                </a>
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
            @empty
            <div class="report-item selected">
                <div class="report-header">
                    <div>
                        <div class="report-name">Ahmed Benali</div>
                        <div class="report-subject">MATH101 — Analyse 1</div>
                    </div>
                    <span class="badge badge-resolved">Resolved</span>
                </div>
                <div class="report-desc">Grade seems incorrect after weighted average recalculation</div>
                <div class="report-date">15 Oct 2024</div>
            </div>
            <div class="report-item">
                <div class="report-header">
                    <div>
                        <div class="report-name">Ahmed Benali</div>
                        <div class="report-subject">L2 — Semester 1 Bulletin</div>
                    </div>
                    <span class="badge badge-review">In Review</span>
                </div>
                <div class="report-desc">Missing TP grade for INF201 - Structures de Donnees</div>
                <div class="report-date">03 Nov 2024</div>
            </div>
            <div class="report-item">
                <div class="report-header">
                    <div>
                        <div class="report-name">Sara Mourad</div>
                        <div class="report-subject">INF301 — Programmation Web</div>
                    </div>
                    <span class="badge badge-pending">Pending</span>
                </div>
                <div class="report-desc">Final exam grade does not match corrected copy</div>
                <div class="report-date">22 Nov 2024</div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Detail panel -->
    <div class="detail-panel">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Détail du rapport</span>
<<<<<<< HEAD
                <span class="badge badge-resolved">Resolved</span>
            </div>
            <div class="card-body" style="padding: 22px">
                <div class="detail-field">
                    <div class="detail-label">Étudiant</div>
                    <div class="detail-value" style="font-weight:600">Ahmed Benali</div>
                    <div class="detail-value" style="color:#6b7a99;font-size:12px">202200145 — L3</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Matière</div>
                    <div class="detail-value">MATH101 — Analyse 1</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Type</div>
                    <div class="detail-value">Erreur de note</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Soumis</div>
                    <div class="detail-value">15 Oct 2024 at 14:32</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Description</div>
                    <div class="detail-value" style="line-height:1.5">
                        La note semble incorrecte après le recalcul de la moyenne pondérée. J'ai obtenu 16/20 au TD, 14/20 au TP et 12/20 à l'examen, mais la note finale affichée est 12,5 ce qui ne correspond pas.
                    </div>
=======
                @if(isset($selectedReport))
                <span class="badge badge-{{ $selectedReport->status_class }}">{{ $selectedReport->status_label }}</span>
                @endif
            </div>
            <div class="card-body" style="padding: 22px">
                @if(isset($selectedReport))
                <div class="detail-field">
                    <div class="detail-label">Étudiant</div>
                    <div class="detail-value" style="font-weight:600">{{ $selectedReport->student_name }}</div>
                    <div class="detail-value" style="color:#6b7a99;font-size:12px">{{ $selectedReport->student->numero_etudiant ?? '—' }} — {{ $selectedReport->student->niveau ?? '—' }}</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Sujet</div>
                    <div class="detail-value">{{ $selectedReport->subject }}</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Type</div>
                    <div class="detail-value">{{ $selectedReport->type_label }}</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Soumis</div>
                    <div class="detail-value">{{ $selectedReport->created_at->format('d M Y \à H:i') }}</div>
                </div>
                <div class="detail-field">
                    <div class="detail-label">Description</div>
                    <div class="detail-value" style="line-height:1.5">{{ $selectedReport->description }}</div>
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
                </div>

                <hr style="border:none;border-top:1px solid #dde3f0;margin: 16px 0">

<<<<<<< HEAD
                <form method="POST" action="{{ route('department.reports.update', 1) }}">
=======
                <form method="POST" action="{{ route('department.reports.update', $selectedReport->id) }}">
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
                    @csrf
                    @method('PATCH')

                    <div class="detail-field">
<<<<<<< HEAD
                        <div class="detail-label">Response</div>
                        <textarea name="response" class="response-textarea" placeholder="Écrire une réponse à l'étudiant..."></textarea>Grade verified — calculation was correct (coefficient weighting: TD 20%, TP 30%, Exam 50%). Will contact teacher to confirm.</textarea>
=======
                        <div class="detail-label">Réponse</div>
                        <textarea name="reponse" class="response-textarea" placeholder="Écrire une réponse à l'étudiant...">{{ old('reponse', $selectedReport->reponse) }}</textarea>
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
                    </div>

                    <div class="status-actions">
                        <button type="submit" name="status" value="in_review" class="btn btn-outline btn-sm">🔍 Marquer en revue</button>
                        <button type="submit" name="status" value="resolved" class="btn btn-primary btn-sm">✓ Marquer comme résolu</button>
                    </div>
                </form>
<<<<<<< HEAD
=======
                @else
                <p style="color:#6b7a99">Sélectionnez un rapport dans la liste.</p>
                @endif
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
            </div>
        </div>
    </div>
</div>

@endsection
