@extends('layouts.app')
@section('title', 'Acerca de')

@section('styles')
<style>
    .team-card { border:none;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,.08);background:#fff;padding:28px;text-align:center;transition:transform .2s; }
    .team-card:hover { transform:translateY(-4px); }
    .avatar { width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 4px 14px rgba(0,0,0,.12); }
    .team-name-text { font-weight:700;font-size:.95rem;color:#1a1a2e;margin-bottom:4px; }
    .team-role { font-size:.82rem;color:#888; }
    .section-card { border:none;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,.08);background:#fff;padding:28px;margin-bottom:20px; }
    .section-title { font-weight:700;font-size:1.1rem;margin-bottom:16px; }
    .learn-item { background:#f8f9ff;border-radius:12px;padding:12px 16px;margin-bottom:10px;border-left:4px solid #3b4cca; }
    .tech-badge { display:inline-block;background:#1a1a2e;color:#ffcb05;padding:4px 14px;border-radius:20px;font-size:.78rem;font-weight:700;margin:3px; }
    .school-banner { background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;border-radius:20px;padding:28px;text-align:center;margin-bottom:20px; }
    .school-title { font-family:'Press Start 2P',cursive;font-size:.85rem;color:#ffcb05;margin-bottom:8px; }
    .team-name-banner { background:linear-gradient(135deg,#e3350d,#b71c1c);color:#fff;border-radius:20px;padding:22px 28px;text-align:center;margin-bottom:20px; }
</style>
@endsection

@section('content')

<div class="school-banner">
    <p class="school-title">FCITEC &middot; UABC</p>
    <h4 class="fw-700 mb-1">Facultad de Ciencias de la Ingenieria, Tecnologia y Educacion</h4>
    <p class="mb-0" style="color:#ccc;">Ingenieria en Software &mdash; Tecate, Baja California</p>
</div>

<div class="team-name-banner">
    <p class="mb-1" style="font-size:.8rem;opacity:.8;letter-spacing:2px;text-transform:uppercase;">Equipo</p>
    <h2 class="fw-700 mb-0" style="font-family:'Press Start 2P',cursive;font-size:1.4rem;letter-spacing:2px;">LOS PAPUS</h2>
</div>

<div class="section-card">
    <h4 class="section-title"><i class="bi bi-people-fill text-danger me-2"></i>Integrantes</h4>
    <p class="text-muted mb-4">3 jovenes estudiantes <strong>orgullosamente Tecatenses</strong> que estudian Ingenieria en Software.</p>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="team-card" style="border-top:4px solid #3b4cca;">
                <div class="avatar" style="background:#3b4cca22;">
                    <i class="bi bi-person-fill fs-2" style="color:#3b4cca;"></i>
                </div>
                <p class="team-name-text">Lenin Baku Cortez Hernandez</p>
                <p class="team-role"><i class="bi bi-code-slash me-1"></i>Desarrollador Full-Stack</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="team-card" style="border-top:4px solid #e3350d;">
                <div class="avatar" style="background:#e3350d22;">
                    <i class="bi bi-person-fill fs-2" style="color:#e3350d;"></i>
                </div>
                <p class="team-name-text">Jofiel Oryares Ramirez Astorga</p>
                <p class="team-role"><i class="bi bi-code-slash me-1"></i>Desarrollador Full-Stack</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="team-card" style="border-top:4px solid #3CB371;">
                <div class="avatar" style="background:#3CB37122;">
                    <i class="bi bi-person-fill fs-2" style="color:#3CB371;"></i>
                </div>
                <p class="team-name-text">Jesus Arturo Martinez Bazan</p>
                <p class="team-role"><i class="bi bi-code-slash me-1"></i>Desarrollador Full-Stack</p>
            </div>
        </div>
    </div>
</div>

<div class="section-card">
    <h4 class="section-title"><i class="bi bi-bullseye text-primary me-2"></i>Objetivo del Proyecto</h4>
    <p>
        Desarrollar una aplicacion web tipo <strong>Pokedex</strong> que permita a los usuarios explorar,
        buscar y consultar informacion detallada de cualquier Pokemon mediante el consumo de la
        <strong>PokeAPI</strong> en tiempo real.
    </p>
    <p class="mb-0">
        El sistema incluye autenticacion de usuarios, gestion de favoritos personalizada por cuenta,
        y soporte para modo sin conexion mediante la descarga local de datos y sprites,
        todo construido sobre <strong>Laravel 12</strong> siguiendo el patron MVC
        con buenas practicas de desarrollo de software.
    </p>
</div>

<div class="section-card">
    <h4 class="section-title"><i class="bi bi-stack text-warning me-2"></i>Tecnologias Usadas</h4>
    <div>
        <span class="tech-badge">Laravel 12</span>
        <span class="tech-badge">PHP 8.2</span>
        <span class="tech-badge">Bootstrap 5</span>
        <span class="tech-badge">PokeAPI</span>
        <span class="tech-badge">SQLite</span>
        <span class="tech-badge">Laravel Debugbar</span>
        <span class="tech-badge">Laravel Pint</span>
        <span class="tech-badge">Blade Templates</span>
    </div>
</div>

<div class="section-card">
    <h4 class="section-title"><i class="bi bi-rocket-fill text-danger me-2"></i>Que acelero Laravel y las librerias</h4>
    <div class="learn-item"><strong>Laravel Routing:</strong> Definir rutas con parametros dinamicos en segundos, sin configurar servidores manualmente.</div>
    <div class="learn-item"><strong>Blade y Layouts:</strong> La herencia de vistas evito repetir el navbar y footer en cada pagina del proyecto.</div>
    <div class="learn-item"><strong>Http facade:</strong> Consumir la PokeAPI con una sola linea en vez de configurar cURL manualmente.</div>
    <div class="learn-item"><strong>Debugbar:</strong> Visualizar queries, tiempos y requests sin necesidad de agregar var_dump() al codigo.</div>
    <div class="learn-item"><strong>Pint:</strong> Formatear todo el codigo siguiendo PSR-12 automaticamente con un solo comando.</div>
</div>

<div class="section-card mb-0">
    <h4 class="section-title"><i class="bi bi-book-fill text-info me-2"></i>Que aprendimos</h4>
    <div class="learn-item" style="border-left-color:#4CAF50;"><strong>Rutas:</strong> Declarar rutas GET con parametros dinamicos y nombrarlas para usar route() en las vistas.</div>
    <div class="learn-item" style="border-left-color:#FF5722;"><strong>Controlador:</strong> Separar la logica de negocio en metodos y pasar datos a las vistas con compact().</div>
    <div class="learn-item" style="border-left-color:#2196F3;"><strong>Vistas Blade:</strong> Usar extends, section y yield para construir layouts reutilizables.</div>
    <div class="learn-item" style="border-left-color:#9C27B0;"><strong>Auth:</strong> Proteger rutas con middleware y manejar sesiones de usuario de forma segura.</div>
    <div class="learn-item" style="border-left-color:#FF9800;"><strong>Bootstrap:</strong> Construir navbar, cards, badges y grids responsivos sin escribir CSS desde cero.</div>
</div>

@endsection