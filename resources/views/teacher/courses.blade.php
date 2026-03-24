@extends('layouts.app')

@section('title', 'Saisie des notes')
@section('portal-name', 'Portail Enseignant')
@section('user-initials', 'DKH')
@section('user-name', $teacher->name ?? 'Dr. Karim Hadj')
@section('user-email', $teacher->email ?? 'k.hadj@univ.dz')

@section('nav-links')
    <a href="{{ route('teacher.dashboard') }}" class="nav-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>
    <a href="{{ route('teacher.courses') }}" class="nav-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        Mes cours
    </a>
@endsection

@push('styles')
<style>
    .course-select-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 14px;
        margin-bottom: 28px;
    }

    .course-select-card {
        background: white;
        border: 1.5px solid #dde3f0;
        border-radius: 12px;
        padding: 18px;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .course-select-card:hover { border-color: #3d6dd4; }
    .course-select-card.active { border-color: #1a2744; background: #f8faff; }

    .grade-table { width: 100%; border-collapse: collapse; }
    .grade-table th {
        padding: 12px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7a99;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #fafbfd;
        border-bottom: 1px solid #dde3f0;
    }
    .grade-table td {
        padding: 10px 16px;
        border-bottom: 1px solid #dde3f0;
        font-size: 14px;
        vertical-align: middle;
    }
    .grade-table tr:last-child td { border-bottom: none; }
    .grade-table tr:hover td { background: #fafbfd; }

    .grade-input {
        width: 70px;
        padding: 6px 10px;
        border: 1.5px solid #dde3f0;
        border-radius: 7px;
        font-size: 14px;
        text-align: center;
        outline: none;
        transition: border-color 0.15s;
    }
    .grade-input:focus { border-color: #3d6dd4; }
    .grade-input:read-only { background: #f0f2f7; color: #6b7a99; }

    .grade-input.invalid { border-color: #ef4444; background: #fff5f5; }

    .form-actions {
        display: flex;
        gap: 12px;
        padding: 18px 22px;
        border-top: 1px solid #dde3f0;
        align-items: center;
    }

    .locked-banner {
        background: #d1fae5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 14px 18px;
        color: #065f46;
        font-size: 14px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h1>Mes Cours</h1>
    <p>Sélectionnez un cours pour saisir ou revoir les notes</p>
</div>

<!-- Course cards -->
<div class="course-select-grid">
    @forelse($courses ?? [] as $course)
        <a href="{{ route('teacher.courses.show', $course->id) }}" class="course-select-card {{ request()->route('course') == $course->id ? 'active' : '' }}">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                <div>
                    <div style="font-size:11px;color:#6b7a99;font-weight:600">{{ $course->code }}</div>
                    <div style="font-size:15px;font-weight:700;margin-top:2px">{{ $course->name }}</div>
                </div>
                <span class="badge badge-{{ $course->status_class }}">{{ $course->status_label }}</span>
            </div>
            <div style="font-size:12px;color:#6b7a99;">{{ $course->level }}</div>
            <div class="progress-bar" style="margin-top:10px">
                <div class="progress-fill" style="width:{{ $course->completion_pct }}%"></div>
            </div>
            <div style="font-size:12px;color:#6b7a99;margin-top:6px">{{ $course->grades_entered }}/{{ $course->grades_total }} Notes</div>
        </a>
    @empty
    @foreach([
        ['INF401','Intelligence Artificielle','L3 - S1','submitted','Submitted',100,'45','45'],
        ['INF301','Programmation Web','L2 - S2','locked','Locked',100,'52','52'],
        ['INF201','Structures de Donnees','L2 - S1','not-submitted','Not Submitted',63,'30','48'],
        ['INF101','Algorithmique 2','L1 - S2','locked','Locked',100,'60','60'],
    ] as $c)
        <a href="#" class="course-select-card {{ $c[0] === 'INF201' ? 'active' : '' }}">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                <div>
                    <div style="font-size:11px;color:#6b7a99;font-weight:600">{{ $c[0] }}</div>
                    <div style="font-size:15px;font-weight:700;margin-top:2px">{{ $c[1] }}</div>
                </div>
                <span class="badge badge-{{ $c[3] }}">{{ $c[4] }}</span>
            </div>
            <div style="font-size:12px;color:#6b7a99;">{{ $c[2] }}</div>
            <div class="progress-bar" style="margin-top:10px">
                <div class="progress-fill" style="width:{{ $c[5] }}%"></div>
            </div>
            <div style="font-size:12px;color:#6b7a99;margin-top:6px">{{ $c[6] }}/{{ $c[7] }} Notes</div>
        </a>
    @endforeach
    @endforelse
</div>

<!-- Grade entry for selected course -->
@if(isset($course))
<div class="card">
    <div class="card-header">
        <div>
            <span class="card-title">{{ $course->code }} — {{ $course->name }}</span>
            <span style="color:#6b7a99;font-size:13px;margin-left:12px">{{ $course->level }} &nbsp;·&nbsp; {{ count($students ?? []) }} étudiant(s)</span>
        </div>
        <span class="badge badge-{{ $course->status_class }}">{{ $course->status_label }}</span>
    </div>

    @if($course->is_locked)
        <div class="locked-banner" style="margin:16px 22px 0">
            Ce cours est verrouillé pour la saisie des notes. Contactez l'administration pour plus d'informations.
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.courses.grades.store', $course->id) }}">
        @csrf
        <table class="grade-table">
            <thead>
                <tr>
                    <th>N° étudiant</th>
                    <th>Nom</th>
                    <th>TD (/20)</th>
                    <th>TP (/20)</th>
                    <th>Examen (/20)</th>
                    <th>Final (/20)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students ?? [] as $student)
                <tr>
                    <td style="color:#6b7a99;font-size:12px">{{ $student->numero_etudiant }}</td>
                    <td style="font-weight:500">{{ $student->user->name ?? $student->name }}</td>
                    <td>
                        <input type="number" name="grades[{{ $student->id }}][td]" class="grade-input"
                            value="{{ $student->grade->note_td ?? '' }}"
                            min="0" max="20" step="0.25"
                            {{ isset($course) && $course->is_locked ? 'readonly' : '' }}>
                    </td>
                    <td>
                        <input type="number" name="grades[{{ $student->id }}][tp]" class="grade-input"
                            value="{{ $student->grade->note_tp ?? '' }}"
                            min="0" max="20" step="0.25"
                            {{ isset($course) && $course->is_locked ? 'readonly' : '' }}>
                    </td>
                    <td>
                        <input type="number" name="grades[{{ $student->id }}][exam]" class="grade-input"
                            value="{{ $student->grade->note_exam ?? '' }}"
                            min="0" max="20" step="0.25"
                            {{ isset($course) && $course->is_locked ? 'readonly' : '' }}>
                    </td>
                    <td style="font-weight:700;color:#1a2744" class="final-grade-cell">
                        {{ $student->grade && $student->grade->note_finale !== null ? round($student->grade->note_finale, 2) : '—' }}
                    </td>
                </tr>
                @empty
                @foreach([
                    ['202200145','Ahmed Benali','14','16','15.5','15.17'],
                    ['202200289','Sara Mourad','12','13','11','11.8'],
                    ['202200312','Yassine Taleb','','','','—'],
                    ['202200178','Lina Boudjemaa','15','17','14','14.93'],
                    ['202200421','Omar Ait Said','','','','—'],
                    ['202200533','Meriem Hamdi','11','12','13','12.27'],
                ] as $s)
                <tr>
                    <td style="color:#6b7a99;font-size:12px">{{ $s[0] }}</td>
                    <td style="font-weight:500">{{ $s[1] }}</td>
                    <td><input type="number" class="grade-input" value="{{ $s[2] }}" min="0" max="20" step="0.25"></td>
                    <td><input type="number" class="grade-input" value="{{ $s[3] }}" min="0" max="20" step="0.25"></td>
                    <td><input type="number" class="grade-input" value="{{ $s[4] }}" min="0" max="20" step="0.25"></td>
                    <td style="font-weight:700;color:#1a2744">{{ $s[5] }}</td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>

        <div class="form-actions">
            <button type="submit" name="action" value="save" class="btn btn-outline">Enregistrer</button>
            <button type="submit" name="action" value="submit" class="btn btn-primary"
                onclick="return confirm('Soumettre les notes pour validation ? Cette action pourra être difficile à annuler.')">
                Soumettre les notes
            </button>
            <span style="font-size:12px;color:#6b7a99;margin-left:auto">Dernière sauvegarde : {{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </form>
</div>
@else
<div class="card">
    <div class="card-body" style="padding: 28px; text-align: center; color: #6b7a99;">
        <p>Sélectionnez un cours dans la liste ci-dessus pour saisir les notes.</p>
    </div>
</div>
@endif

@push('scripts')
<script>
// Auto-calculate final grade when TD/TP/Exam change
document.querySelectorAll('.grade-input').forEach(input => {
    input.addEventListener('input', function() {
        const row = this.closest('tr');
        const inputs = row.querySelectorAll('.grade-input:not([readonly])');
        if (inputs.length >= 3) {
            const td = parseFloat(inputs[0].value) || 0;
            const tp = parseFloat(inputs[1].value) || 0;
            const exam = parseFloat(inputs[2].value) || 0;
            const final = ((td * 0.2) + (tp * 0.3) + (exam * 0.5)).toFixed(2);
            const cell = row.querySelector('.final-grade-cell');
            if (cell) cell.textContent = isNaN(final) || final === '0.00' ? '—' : final;
        }
        // Validate 0-20
        const val = parseFloat(this.value);
        this.classList.toggle('invalid', this.value !== '' && (val < 0 || val > 20));
    });
});
</script>
@endpush

@endsection
