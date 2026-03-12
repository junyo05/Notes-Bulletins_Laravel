@extends('layouts.app')

@section('title', 'Department Dashboard')
@section('portal-name', 'Department')
@section('user-initials', 'PFZ')
@section('user-name', $head->name ?? 'Pr. Fatima Zerhouni')
@section('user-email', $head->email ?? 'f.zerhouni@univ.dz')
@section('has-notif', true)

@section('nav-links')
    <a href="{{ route('department.dashboard') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('department.students') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Students
    </a>
    <a href="{{ route('department.bulletins') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        Bulletins
    </a>
    <a href="{{ route('department.reports') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Reports
    </a>
@endsection

@push('styles')
<style>
    .student-table { width: 100%; border-collapse: collapse; }
    .student-table th {
        padding: 12px 22px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7a99;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #fafbfd;
        border-bottom: 1px solid #dde3f0;
    }
    .student-table td {
        padding: 13px 22px;
        border-bottom: 1px solid #dde3f0;
        font-size: 14px;
    }
    .student-table tr:last-child td { border-bottom: none; }
    .student-table tr:hover td { background: #fafbfd; }

    .level-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px; height: 24px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        background: #dbeafe;
        color: #1e40af;
    }
    .level-badge.l1 { background: #fef3c7; color: #92400e; }
    .level-badge.l2 { background: #d1fae5; color: #065f46; }
    .level-badge.l3 { background: #dbeafe; color: #1e40af; }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Department Dashboard</h1>
    <p>Department of Computer Science overview</p>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Students</div>
            <div class="stat-value">{{ $totalStudents ?? 6 }}</div>
            <div class="stat-sub">Enrolled this year</div>
        </div>
        <div class="stat-icon">👥</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Bulletins Generated</div>
            <div class="stat-value">{{ $bulletinsGenerated ?? 4 }}</div>
            <div class="stat-sub">of {{ $bulletinsTotal ?? 5 }} total</div>
        </div>
        <div class="stat-icon">📄</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Pending Reports</div>
            <div class="stat-value">{{ $pendingReports ?? 2 }}</div>
            <div class="stat-sub">Awaiting review</div>
        </div>
        <div class="stat-icon">📥</div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Resolved Reports</div>
            <div class="stat-value">{{ $resolvedReports ?? 1 }}</div>
            <div class="stat-sub">Successfully handled</div>
        </div>
        <div class="stat-icon">✅</div>
    </div>
</div>

<!-- REPORTS + STUDENTS -->
<div class="two-col">
    <!-- Recent Reports -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Reports</span>
            <a href="{{ route('department.reports') }}" class="card-link">View all →</a>
        </div>
        <div class="card-body">
            @forelse($recentReports ?? [] as $report)
                <div class="list-row">
                    <div class="list-row-left">
                        <span class="list-row-name">{{ $report->student_name }}</span>
                        <span class="list-row-sub">{{ $report->subject }}</span>
                    </div>
                    <span class="badge badge-{{ strtolower(str_replace(' ', '', $report->status)) }}">{{ $report->status }}</span>
                </div>
            @empty
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Ahmed Benali</span>
                    <span class="list-row-sub">MATH101 - Analyse 1</span>
                </div>
                <span class="badge badge-resolved">Resolved</span>
            </div>
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Ahmed Benali</span>
                    <span class="list-row-sub">L2 - Semester 1 Bulletin</span>
                </div>
                <span class="badge badge-review">In Review</span>
            </div>
            <div class="list-row">
                <div class="list-row-left">
                    <span class="list-row-name">Sara Mourad</span>
                    <span class="list-row-sub">INF301 - Programmation Web</span>
                </div>
                <span class="badge badge-pending">Pending</span>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Students -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Students</span>
            <a href="{{ route('department.students') }}" class="card-link">View all →</a>
        </div>
        <div class="card-body">
            <table class="student-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>ID</th>
                        <th>Level</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students ?? [] as $student)
                    <tr>
                        <td style="font-weight:500">{{ $student->name }}</td>
                        <td style="color:#6b7a99;font-size:12px">{{ $student->student_id }}</td>
                        <td><span class="level-badge {{ strtolower($student->level) }}">{{ $student->level }}</span></td>
                    </tr>
                    @empty
                    @foreach([
                        ['Ahmed Benali','202200145','L3'],
                        ['Sara Mourad','202200289','L2'],
                        ['Yassine Taleb','202200312','L3'],
                        ['Lina Boudjemaa','202200178','L1'],
                        ['Omar Ait Said','202200421','L3'],
                    ] as $s)
                    <tr>
                        <td style="font-weight:500">{{ $s[0] }}</td>
                        <td style="color:#6b7a99;font-size:12px">{{ $s[1] }}</td>
                        <td><span class="level-badge {{ strtolower($s[2]) }}">{{ $s[2] }}</span></td>
                    </tr>
                    @endforeach
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
