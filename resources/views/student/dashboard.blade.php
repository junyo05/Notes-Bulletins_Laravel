@extends('layouts.app')

@section('title', 'Tableau de bord étudiant')
@section('portal-name', 'Portail Étudiant')
@section('user-initials', 'AB')
@section('user-name', $student->name ?? 'Ahmed Benali')
@section('user-email', $student->email ?? 'ahmed.benali@univ.dz')
@section('has-notif', true)

@section('nav-links')
    <a href="{{ route('student.dashboard') }}" class="nav-link active">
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
    <a href="{{ route('student.report') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Signaler un problème
    </a>
@endsection

@section('content')

<div class="page-header">
    <h1>Bon retour, {{ explode(' ', $student->name ?? 'Ahmed Benali')[0] }}</h1>
    <p>Votre overview academique</p>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Moyenne Globale</div>
            <div class="stat-value">{{ $student->overall_average ?? '13.96' }}</div>
            <div class="stat-sub">{{ $student->validated_semesters ?? 4 }} semestre valider</div>
        </div>
        <div class="stat-icon">icone</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Semestre en cours</div>
            <div class="stat-value" style="font-size:20px; margin-top:4px;">{{ $currentSemester->label ?? 'L3 - Semester 1' }}</div>
            <div class="stat-sub">{{ $currentSemester->period ?? 'Sept 2024 - Jan 2025' }}</div>
        </div>
        <div class="stat-icon">📅</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Bulletins disponibles</div>
            <div class="stat-value">{{ $bulletinsAvailable ?? 4 }}</div>
            <div class="stat-sub">{{ $bulletinsTotal ?? 5 }} au total</div>
        </div>
        <div class="stat-icon">📄</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Rapports ouverts</div>
            <div class="stat-value">{{ $openReports ?? 1 }}</div>
            <div class="stat-sub">Awaiting review</div>
        </div>
        <div class="stat-icon">⚠️</div>
    </div>
</div>

<!-- GRADES + PROGRESS -->
<div class="two-col">
    <!-- Current Grades -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Notes actuelles</span>
            <a href="{{ route('student.grades') }}" class="card-link">Tous voir </a>
        </div>
        <div class="card-body">
            @forelse($currentGrades ?? [] as $grade)
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">{{ $grade->subject_name }}</span>
                    <span class="list-row-sub">{{ $grade->code }} — Coeff. {{ $grade->coefficient }}</span>
                </div>
                <div class="list-row-right">
                    <span class="list-row-value">{{ $grade->value }}/20</span>
                    <span class="badge badge-provisional">Provisoir</span>
                </div>
            </div>
            @empty
            <!-- Fallback data for demo -->
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Intelligence Artificielle</span>
                    <span class="list-row-sub">INF401 — Coeff. 3</span>
                </div>
                <div class="list-row-right">
                    <span class="list-row-value">15/20</span>
                    <span class="badge badge-provisional">Provisoir</span>
                </div>
            </div>
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Compilation</span>
                    <span class="list-row-sub">INF402 — Coeff. 3</span>
                </div>
                <div class="list-row-right">
                    <span class="list-row-value">12/20</span>
                    <span class="badge badge-provisional">Provisoir</span>
                </div>
            </div>
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Securite Informatique</span>
                    <span class="list-row-sub">INF403 — Coeff. 2</span>
                </div>
                <div class="list-row-right">
                    <span class="list-row-value">14.5/20</span>
                    <span class="badge badge-provisional">Provisoir</span>
                </div>
            </div>
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Projet Integre</span>
                    <span class="list-row-sub">INF404 — Coeff. 3</span>
                </div>
                <div class="list-row-right">
                    <span class="list-row-value">17/20</span>
                    <span class="badge badge-provisional">Provisoir</span>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Academic Progress -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Progression Academique</span>
        </div>
        <div class="card-body">
            @forelse($semesterHistory ?? [] as $sem)
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">{{ $sem->label }}</span>
                    <span class="list-row-sub">{{ $sem->period }}</span>
                </div>
                <div class="list-row-right">
                    <span class="list-row-value">{{ $sem->average }}/20</span>
                    <span class="badge badge-{{ $sem->status === 'Validated' ? 'validated' : 'inprogress' }}">{{ $sem->status }}</span>
                </div>
            </div>
            @empty
            @foreach([
                ['L1 - Semester 1','Sept 2022 - Jan 2023','13.75','validated','Validated'],
                ['L1 - Semester 2','Feb 2023 - Jun 2023','14.2','validated','Validated'],
                ['L2 - Semester 1','Sept 2023 - Jan 2024','13.1','validated','Validated'],
                ['L2 - Semester 2','Feb 2024 - Jun 2024','14.8','validated','Validated'],
                ['L3 - Semester 1','Sept 2024 - Jan 2025','—','inprogress','In Progress'],
            ] as $s)
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">{{ $s[0] }}</span>
                    <span class="list-row-sub">{{ $s[1] }}</span>
                </div>
                <div class="list-row-right">
                    @if($s[2] !== '—')
                        <span class="list-row-value">{{ $s[2] }}/20</span>
                    @endif
                    <span class="badge badge-{{ $s[3] }}">{{ $s[4] }}</span>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</div>

@endsection
