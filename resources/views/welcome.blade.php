@extends('layouts.guest')

@section('title', 'Bienvenue')

@push('styles')
<style>
    .landing-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 40px;
        background: white;
        border-bottom: 1px solid #dde3f0;
    }

    .landing-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 17px;
        color: #1a2744;
    }

    .brand-icon {
        width: 38px; height: 38px;
        background: #1a2744;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
    }

    .signin-btn {
        padding: 8px 20px;
        background: white;
        border: 1.5px solid #dde3f0;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        color: #1a2744;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
    }
    .signin-btn:hover { background: #f0f2f7; }

    .hero {
        text-align: center;
        padding: 80px 40px 60px;
    }

    .hero h1 {
        font-size: 40px;
        font-weight: 800;
        color: #1a2744;
        margin-bottom: 16px;
        letter-spacing: -0.5px;
    }

    .hero p {
        font-size: 17px;
        color: #6b7a99;
        max-width: 520px;
        margin: 0 auto 48px;
        line-height: 1.6;
    }

    .portal-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 40px;
    }

    .portal-card {
        background: white;
        border-radius: 16px;
        padding: 32px 28px;
        border: 1.5px solid #dde3f0;
        text-align: left;
        transition: all 0.2s;
        text-decoration: none;
        color: inherit;
    }
    .portal-card:hover {
        border-color: #3d6dd4;
        box-shadow: 0 8px 32px rgba(61,109,212,0.12);
        transform: translateY(-2px);
    }

    .portal-icon {
        width: 52px; height: 52px;
        background: #f0f2f7;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
        margin-bottom: 20px;
    }

    .portal-card h2 {
        font-size: 18px;
        font-weight: 700;
        color: #1a2744;
        margin-bottom: 8px;
    }

    .portal-card .desc {
        font-size: 13px;
        color: #6b7a99;
        margin-bottom: 18px;
        line-height: 1.5;
    }

    .portal-features {
        list-style: none;
        margin-bottom: 24px;
    }
    .portal-features li {
        font-size: 13px;
        color: #6b7a99;
        padding: 3px 0;
    }
    .portal-features li::before {
        content: '•';
        color: #3d6dd4;
        margin-right: 8px;
    }

    .portal-link {
        font-size: 14px;
        font-weight: 600;
        color: #3d6dd4;
    }

    .footer {
        text-align: center;
        padding: 40px;
        color: #6b7a99;
        font-size: 13px;
        margin-top: 60px;
        border-top: 1px solid #dde3f0;
    }
</style>
@endpush

@section('content')

<nav class="landing-nav">
    <div class="landing-brand">
        <div class="brand-icon">🎓</div>
        UniPortal
    </div>
    <a href="{{ route('login') }}" class="signin-btn">Se connecter</a>
</nav>

<section class="hero">
    <h1>Gestion Notes et Bulletins</h1>
    <p>Une plateforme complète pour la gestion des notes académiques, des bulletins et des flux administratifs à tous les niveaux de l'université.</p>
</section>

<div class="portal-grid">
    <a href="{{ route('login') }}" class="portal-card">
        <div class="portal-icon">📖</div>
        <h2>Portail Étudiant</h2>
        <p class="desc">Voir ses notes, télécharger ses bulletins et soumettre des rapports</p>
        <ul class="portal-features">
            <li>Notes et historique du semestre</li>
            <li>Téléchargement des bulletins</li>
            <li>Soumission de rapports</li>
        </ul>
        <span class="portal-link">Entrer dans le portail </span>
    </a>

    <a href="{{ route('login') }}" class="portal-card">
        <div class="portal-icon">📋</div>
        <h2>Portail Enseignant</h2>
        <p class="desc">Gérer les cours et saisir les notes des étudiants</p>
        <ul class="portal-features">
            <li>Interface de saisie des notes</li>
            <li>Gestion des cours</li>
            <li>Suivi des progrès</li>
        </ul>
        <span class="portal-link">Entrer dans le portail </span>
    </a>

    <a href="{{ route('login') }}" class="portal-card">
        <div class="portal-icon">🏛️</div>
        <h2>Portail Chef de Département</h2>
        <p class="desc">Surveiller les étudiants, générer des bulletins, gérer les rapports</p>
        <ul class="portal-features">
            <li>Records des étudiants</li>
            <li>Génération de bulletins</li>
            <li>Gestion des rapports</li>
        </ul>
        <span class="portal-link">Entrer dans le portail →</span>
    </a>
</div>

<footer class="footer">
    Isiportal © 2024. By paco paco Tous droits réservés.
</footer>

@endsection
