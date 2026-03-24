@extends('layouts.app')

@section('title', 'Bulletins')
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
    <a href="{{ route('department.bulletins') }}" class="nav-link active">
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
    .bulletin-gen-card {
        background: white;
        border-radius: 14px;
        border: 1.5px solid #dde3f0;
        padding: 24px;
        margin-bottom: 24px;
    }
    .bulletin-gen-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .gen-form {
        display: flex;
        gap: 12px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .gen-form-group { display: flex; flex-direction: column; gap: 6px; }
    .gen-form-group label { font-size: 13px; font-weight: 600; color: #1a2744; }
    .gen-select {
        padding: 9px 14px;
        border: 1.5px solid #dde3f0;
        border-radius: 9px;
        font-size: 14px;
        outline: none;
        background: white;
        min-width: 180px;
    }
    .gen-select:focus { border-color: #3d6dd4; }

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

    .action-btns { display: flex; gap: 8px; }
    .icon-btn {
        padding: 5px 10px;
        border: 1px solid #dde3f0;
        border-radius: 7px;
        font-size: 12px;
        background: white;
        cursor: pointer;
        text-decoration: none;
        color: #1a2744;
        transition: all 0.15s;
    }
    .icon-btn:hover { background: #1a2744; color: white; border-color: #1a2744; }
    .icon-btn.danger:hover { background: #ef4444; border-color: #ef4444; }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Bulletins</h1>
    <p>Générez et gérez les bulletins académiques des étudiants</p>
</div>

<!-- Generate section -->
<div class="bulletin-gen-card">
    <div class="bulletin-gen-header">
        <div>
            <div style="font-size:16px;font-weight:700;margin-bottom:4px">Générer des bulletins</div>
            <div style="font-size:13px;color:#6b7a99">Créer des bulletins officiels pour un groupe d'étudiants</div>
        </div>
    </div>
    <form method="POST" action="{{ route('department.bulletins.generate') }}" class="gen-form">
        @csrf
        <div class="gen-form-group">
            <label>Niveau</label>
            <select name="level" class="gen-select" required>
                <option value="">Sélectionnez un niveau</option>
                <option value="L1">L1</option>
                <option value="L2">L2</option>
                <option value="L3">L3</option>
            </select>
        </div>
        <div class="gen-form-group">
            <label>Semestre</label>
            <select name="semester" class="gen-select" required>
                <option value="">Sélectionnez un semestre</option>
                <option value="S1">Semestre 1</option>
                <option value="S2">Semestre 2</option>
            </select>
        </div>
        <div class="gen-form-group">
            <label>Année académique</label>
            <select name="year" class="gen-select" required>
                <option value="2024-2025">2024 - 2025</option>
                <option value="2023-2024">2023 - 2024</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">⚡ Générer</button>
    </form>
</div>

<!-- Bulletins list -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Bulletins générés</span>
    </div>
    <div class="card-body">
        <table class="bulletin-table">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Niveau</th>
                    <th>Semestre</th>
                    <th>Moyenne</th>
                    <th>Généré</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bulletins ?? [] as $bulletin)
                <tr>
                    <td style="font-weight:600">{{ $bulletin->student_name }}</td>
<<<<<<< HEAD
                    <td>{{ $bulletin->level }}</td>
                    <td>{{ $bulletin->semester }}</td>
                    <td style="font-weight:700">{{ $bulletin->average }}/20</td>
                    <td style="color:#6b7a99;font-size:12px">{{ $bulletin->generated_at->format('d M Y') }}</td>
=======
                    <td>{{ $bulletin->niveau }}</td>
                    <td>{{ $bulletin->semestre }} {{ $bulletin->annee_universitaire }}</td>
                    <td style="font-weight:700">{{ $bulletin->moyenne !== null ? $bulletin->moyenne . '/20' : '—' }}</td>
                    <td style="color:#6b7a99;font-size:12px">{{ $bulletin->generated_at ? $bulletin->generated_at->format('d M Y') : '—' }}</td>
>>>>>>> e1617b859cbfa5c6ca6e309f7b426888502acbb2
                    <td><span class="badge badge-{{ $bulletin->status_class }}">{{ $bulletin->status }}</span></td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('department.bulletins.download', $bulletin->id) }}" class="icon-btn">⬇ PDF</a>
                            <a href="{{ route('department.bulletins.preview', $bulletin->id) }}" class="icon-btn">👁 Prévisualiser</a>
                        </div>
                    </td>
                </tr>
                @empty
                @foreach([
                    ['Ahmed Benali','L3','S1 2024-25','13.96','12 Jan 2025','validated','Validated'],
                    ['Sara Mourad','L2','S2 2023-24','12.4','20 Jun 2024','validated','Validated'],
                    ['Yassine Taleb','L3','S1 2024-25','14.7','12 Jan 2025','validated','Validated'],
                    ['Lina Boudjemaa','L1','S1 2024-25','11.2','12 Jan 2025','pending','Pending'],
                ] as $b)
                <tr>
                    <td style="font-weight:600">{{ $b[0] }}</td>
                    <td>{{ $b[1] }}</td>
                    <td>{{ $b[2] }}</td>
                    <td style="font-weight:700">{{ $b[3] }}/20</td>
                    <td style="color:#6b7a99;font-size:12px">{{ $b[4] }}</td>
                    <td><span class="badge badge-{{ $b[5] }}">{{ $b[6] }}</span></td>
                    <td>
                        <div class="action-btns">
                            <a href="#" class="icon-btn">⬇ PDF</a>
                            <a href="#" class="icon-btn">👁 Preview</a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
