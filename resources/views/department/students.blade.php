@extends('layouts.app')

@section('title', 'Students')
@section('portal-name', 'Department')
@section('user-initials', 'PFZ')
@section('user-name', $head->name ?? 'Pr. Fatima Zerhouni')
@section('user-email', $head->email ?? 'f.zerhouni@univ.dz')

@section('nav-links')
    <a href="{{ route('department.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('department.students') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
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

@push('styles')
<style>
    .filter-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        align-items: center;
    }
    .search-input {
        flex: 1;
        max-width: 320px;
        padding: 9px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 9px;
        font-size: 14px;
        outline: none;
    }
    .search-input:focus { border-color: #3d6dd4; }
    .filter-select {
        padding: 9px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 9px;
        font-size: 14px;
        outline: none;
        cursor: pointer;
        background: white;
    }

    .student-table { width: 100%; border-collapse: collapse; }
    .student-table th {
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
    .student-table td {
        padding: 14px 20px;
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
    }
    .level-badge.l1 { background: #fef3c7; color: #92400e; }
    .level-badge.l2 { background: #d1fae5; color: #065f46; }
    .level-badge.l3 { background: #dbeafe; color: #1e40af; }

    .avg-pill {
        font-weight: 700;
        font-size: 13px;
    }
    .avg-pill.good { color: #065f46; }
    .avg-pill.bad { color: #991b1b; }

    .view-btn {
        padding: 5px 12px;
        border: 1px solid #dde3f0;
        border-radius: 7px;
        font-size: 12px;
        background: white;
        cursor: pointer;
        text-decoration: none;
        color: #1a2744;
        font-weight: 600;
        transition: all 0.15s;
    }
    .view-btn:hover { background: #1a2744; color: white; border-color: #1a2744; }
</style>
@endpush

@section('content')

<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start">
    <div>
        <h1>Students</h1>
        <p>All enrolled students — Department of Computer Science</p>
    </div>
</div>

<div class="filter-bar">
    <input type="text" class="search-input" placeholder="🔍  Rechercher par nom ou identifiant...">
    <select class="filter-select">
        <option value="">All Levels</option>
        <option value="L1">L1</option>
        <option value="L2">L2</option>
        <option value="L3">L3</option>
    </select>
    <select class="filter-select">
        <option value="">All Semesters</option>
        <option value="S1">Semester 1</option>
        <option value="S2">Semester 2</option>
    </select>
</div>

<div class="card">
    <div class="card-body">
        <table class="student-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Level</th>
                    <th>Current Average</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students ?? [] as $student)
                <tr>
                    <td style="font-weight:600">{{ $student->name }}</td>
                    <td style="color:#6b7a99;font-size:12px">{{ $student->student_id }}</td>
                    <td><span class="level-badge {{ strtolower($student->level) }}">{{ $student->level }}</span></td>
                    <td><span class="avg-pill {{ $student->current_avg >= 10 ? 'good' : 'bad' }}">{{ $student->current_avg }}/20</span></td>
                    <td><span class="badge badge-{{ $student->status_class }}">{{ $student->status_label }}</span></td>
                    <td>
                        <a href="{{ route('department.students.show', $student->id) }}" class="view-btn">Voir →</a>
                    </td>
                </tr>
                @empty
                @foreach([
                    ['Ahmed Benali','202200145','L3','13.96','validated','Validated'],
                    ['Sara Mourad','202200289','L2','12.4','inprogress','In Progress'],
                    ['Yassine Taleb','202200312','L3','14.7','validated','Validated'],
                    ['Lina Boudjemaa','202200178','L1','11.2','inprogress','In Progress'],
                    ['Omar Ait Said','202200421','L3','9.8','pending','At Risk'],
                    ['Meriem Hamdi','202200533','L2','13.1','validated','Validated'],
                ] as $s)
                <tr>
                    <td style="font-weight:600">{{ $s[0] }}</td>
                    <td style="color:#6b7a99;font-size:12px">{{ $s[1] }}</td>
                    <td><span class="level-badge {{ strtolower($s[2]) }}">{{ $s[2] }}</span></td>
                    <td><span class="avg-pill {{ floatval($s[3]) >= 10 ? 'good' : 'bad' }}">{{ $s[3] }}/20</span></td>
                    <td><span class="badge badge-{{ $s[4] }}">{{ $s[5] }}</span></td>
                    <td><a href="#" class="view-btn">Voir →</a></td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
