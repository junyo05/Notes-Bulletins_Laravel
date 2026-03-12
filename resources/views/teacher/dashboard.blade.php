@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('portal-name', 'Portail Enseignant')
@section('user-initials', 'DKH')
@section('user-name', $teacher->name ?? 'Dr. Karim Hadj')
@section('user-email', $teacher->email ?? 'k.hadj@univ.dz')

@section('nav-links')
    <a href="{{ route('teacher.dashboard') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('teacher.courses') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        Mes cours
    </a>
@endsection

@push('styles')
<style>
    .course-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid #dde3f0;
        text-decoration: none;
        color: inherit;
        transition: background 0.15s;
    }
    .course-row:last-child { border-bottom: none; }
    .course-row:hover { background: #fafbfd; }

    .course-left { display: flex; flex-direction: column; gap: 6px; }
    .course-code { font-size: 11px; color: #6b7a99; font-weight: 600; text-transform: uppercase; }
    .course-name { font-size: 15px; font-weight: 600; }
    .course-meta { font-size: 12px; color: #6b7a99; }

    .course-right { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }

    .progress-info { font-size: 12px; color: #6b7a99; }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Tableau de bord enseignant</h1>
    <p>Gérez vos cours et les saisies de notes</p>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Cours donnés</div>
            <div class="stat-value">{{ $teacher->courses_count ?? 4 }}</div>
            <div class="stat-sub">Cette année académique</div>
        </div>
        <div class="stat-icon">📖</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Notes saisies</div>
            <div class="stat-value">{{ $gradesEntered ?? 187 }}</div>
            <div class="stat-sub">sur {{ $gradesTotal ?? 205 }} au total</div>
        </div>
        <div class="stat-icon">✅</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Saisies en attente</div>
            <div class="stat-value">{{ $pendingCount ?? 1 }}</div>
            <div class="stat-sub">Cours nécessitant une note</div>
        </div>
        <div class="stat-icon">🕐</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Taux de complétion</div>
            <div class="stat-value">{{ $completionRate ?? 91 }}%</div>
            <div class="stat-sub">Progression globale </div>
        </div>
        <div class="stat-icon">✅</div>
    </div>
</div>

<!-- COURSES -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Mes Cours</span>
    </div>
    <div class="card-body">
        @forelse($courses ?? [] as $course)
            <a href="{{ route('teacher.courses.show', $course->id) }}" class="course-row">
                <div class="course-left">
                    <span class="course-code">{{ $course->code }}</span>
                    <span class="course-name">{{ $course->name }}</span>
                    <span class="course-meta">{{ $course->level }} — {{ $course->grades_entered }}/{{ $course->grades_total }} Notes saisies</span>
                    <div class="progress-bar" style="width:220px">
                        <div class="progress-fill" style="width:{{ $course->completion_pct }}%"></div>
                    </div>
                </div>
                <div class="course-right">
                    <span class="badge badge-{{ $course->status_class }}">{{ $course->status_label }}</span>
                    <span class="arrow-link">›</span>
                </div>
            </a>
        @empty
        @foreach([
            ['INF401','Intelligence Artificielle','L3 - S1','45','45','submitted','Submitted',100],
            ['INF301','Programmation Web','L2 - S2','52','52','locked','Locked',100],
            ['INF201','Structures de Donnees','L2 - S1','30','48','not-submitted','Not Submitted',63],
            ['INF101','Algorithmique 2','L1 - S2','60','60','locked','Locked',100],
        ] as $c)
            <a href="{{ route('teacher.courses') }}" class="course-row">
                <div class="course-left">
                    <span class="course-code">{{ $c[0] }}</span>
                    <span class="course-name">{{ $c[1] }}</span>
                    <span class="course-meta">{{ $c[2] }} &nbsp;·&nbsp; {{ $c[3] }}/{{ $c[4] }} Notes saisies</span>
                    <div class="progress-bar" style="width:220px;margin-top:6px">
                        <div class="progress-fill" style="width:{{ $c[7] }}%"></div>
                    </div>
                </div>
                <div class="course-right">
                    <span class="badge badge-{{ $c[5] }}">{{ $c[6] }}</span>
                    <span class="arrow-link">›</span>
                </div>
            </a>
        @endforeach
        @endforelse
    </div>
</div>

@endsection
