@extends('layouts.app')

@section('title', 'Mes Notes')
@section('portal-name', 'Portail Étudiant')
@section('user-initials', 'AB')
@section('user-name', $student->name ?? 'Ahmed Benali')
@section('user-email', $student->email ?? 'ahmed.benali@univ.dz')

@section('nav-links')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Accueil
    </a>
    <a href="{{ route('student.grades') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        Mes notes
    </a>
    <a href="{{ route('student.bulletins') }}" class="nav-link">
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
    .semester-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .tab-btn {
        padding: 8px 16px;
        border-radius: 8px;
        border: 1.5px solid #dde3f0;
        background: white;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        color: #6b7a99;
        transition: all 0.15s;
    }
    .tab-btn:hover { border-color: #3d6dd4; color: #3d6dd4; }
    .tab-btn.active { background: #1a2744; border-color: #1a2744; color: white; }

    .grade-table {
        width: 100%;
        border-collapse: collapse;
    }
    .grade-table th {
        text-align: left;
        padding: 12px 22px;
        font-size: 12px;
        font-weight: 600;
        color: #6b7a99;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #dde3f0;
        background: #fafbfd;
    }
    .grade-table td {
        padding: 14px 22px;
        font-size: 14px;
        border-bottom: 1px solid #dde3f0;
        vertical-align: middle;
    }
    .grade-table tr:last-child td { border-bottom: none; }
    .grade-table tr:hover td { background: #fafbfd; }

    .grade-value {
        font-weight: 700;
        font-size: 15px;
    }
    .grade-value.good { color: #065f46; }
    .grade-value.average { color: #92400e; }
    .grade-value.bad { color: #991b1b; }

    .semester-summary {
        padding: 20px 22px;
        background: #f0f2f7;
        border-top: 1px solid #dde3f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .summary-label { font-size: 14px; font-weight: 600; color: #1a2744; }
    .summary-avg { font-size: 22px; font-weight: 800; color: #1a2744; }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Mes notes</h1>
    <p>Relevé académique pour tous les semestres</p>
</div>

<!-- Semester selector -->
<div class="semester-tabs">
    @forelse($semesters ?? [] as $sem)
        <button class="tab-btn {{ $loop->last ? 'active' : '' }}" onclick="showSem('{{ $sem->id }}')">{{ $sem->label }}</button>
    @empty
        <button class="tab-btn" onclick="showSem('l1s1')">L1 — S1</button>
        <button class="tab-btn" onclick="showSem('l1s2')">L1 — S2</button>
        <button class="tab-btn" onclick="showSem('l2s1')">L2 — S1</button>
        <button class="tab-btn" onclick="showSem('l2s2')">L2 — S2</button>
        <button class="tab-btn active" onclick="showSem('l3s1')">L3 — S1 (en cours)</button>
    @endforelse
</div>

<!-- Grades table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">L3 — Semestre 1 &nbsp;<span style="color:#6b7a99;font-weight:400;font-size:13px">Sept 2024 - Jan 2025</span></span>
        <span class="badge badge-inprogress">En progression</span>
    </div>
    <div class="card-body">
        <table class="grade-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Matière</th>
                    <th>Coefficient</th>
                    <th>TD</th>
                    <th>TP</th>
                    <th>Examen</th>
                    <th>Note finale</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades ?? [] as $grade)
                <tr>
                    <td style="color:#6b7a99;font-size:12px">{{ $grade->code ?? '—' }}</td>
                    <td style="font-weight:500">{{ $grade->subject ?? '—' }}</td>
                    <td>{{ $grade->coefficient ?? '—' }}</td>
                    <td>{{ $grade->note_td ?? '—' }}</td>
                    <td>{{ $grade->note_tp ?? '—' }}</td>
                    <td>{{ $grade->note_exam ?? '—' }}</td>
                    <td><span class="grade-value {{ ($grade->note_finale ?? 0) >= 10 ? 'good' : (($grade->note_finale ?? null) !== null ? 'bad' : '') }}">{{ $grade->note_finale !== null ? $grade->note_finale . '/20' : '—' }}</span></td>
                    <td><span class="badge badge-provisional">Provisoire</span></td>
                </tr>
                @empty
                @foreach([
                    ['INF401','Intelligence Artificielle','3','14','16','15.5','15','good'],
                    ['INF402','Compilation','3','11','—','12.5','12','average'],
                    ['INF403','Securite Informatique','2','13','15','14.5','14.5','good'],
                    ['INF404','Projet Integre','3','17','18','16','17','good'],
                    ['INF405','Reseaux Avances','2','9','12','11','11','average'],
                ] as $g)
                <tr>
                    <td style="color:#6b7a99;font-size:12px">{{ $g[0] }}</td>
                    <td style="font-weight:500">{{ $g[1] }}</td>
                    <td>{{ $g[2] }}</td>
                    <td>{{ $g[3] }}</td>
                    <td>{{ $g[4] }}</td>
                    <td>{{ $g[5] }}</td>
                    <td><span class="grade-value {{ $g[7] }}">{{ $g[6] }}/20</span></td>
                    <td><span class="badge badge-provisional">Provisoir</span></td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
        <div class="semester-summary">
            <span class="summary-label">Moyenne du semestre</span>
            <span class="summary-avg">{{ $semesterAverage !== null ? round($semesterAverage, 2) . '/20' : '—' }}</span>
        </div>
    </div>
</div>

@endsection
