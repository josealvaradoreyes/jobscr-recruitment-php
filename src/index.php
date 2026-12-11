<?php
require_once "seguridad.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>JobsCR - Reclutamiento Profesional</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
  :root {
    --navy: #0d1b2a;
    --navy2: #1b2d42;
    --teal: #00b894;
    --teal2: #00cba7;
    --gold: #f4a623;
    --light: #f0f4f8;
    --white: #ffffff;
    --gray: #8a9bb0;
    --gray2: #c8d6e3;
    --text: #1a2a3a;
    --radius: 14px;
    --shadow: 0 4px 24px rgba(13,27,42,0.10);
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--light);
    color: var(--text);
    min-height: 100vh;
  }
  
  .user-greeting {
  color: var(--gray2);
  font-size: 0.88rem;
  font-weight: 500;
  margin-left: 0.8rem;
  display: flex;
  align-items: center;
	}
.user-greeting strong {
  color: var(--teal2);
  margin-left: 0.3rem;
	}

  /* ===== NAV ===== */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    background: var(--navy);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 3rem;
    height: 68px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.25);
  }
  .nav-logo {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 1.55rem;
    color: var(--white);
    letter-spacing: -0.5px;
    display: flex; align-items: center; gap: 8px;
    text-decoration: none;
  }
  .nav-logo span { color: var(--teal); }
  .nav-logo-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--teal);
    display: inline-block; margin-bottom: 2px;
  }
  .nav-links {
    display: flex; gap: 0.2rem; list-style: none; align-items: center;
  }
  .nav-links a {
    color: var(--gray2);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 400;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    transition: all 0.2s;
    letter-spacing: 0.01em;
  }
  .nav-links a:hover, .nav-links a.active {
    color: var(--white);
    background: rgba(255,255,255,0.08);
  }
  .nav-links .btn-nav {
    background: var(--teal);
    color: var(--navy) !important;
    font-weight: 500;
    margin-left: 0.5rem;
    padding: 0.5rem 1.2rem;
  }
  .nav-links .btn-nav:hover { background: var(--teal2); }

  /* Dropdown */
  .nav-dropdown { position: relative; }
  .nav-dropdown-menu {
    display: none;
    position: absolute; top: calc(100% + 10px); left: 0;
    background: var(--navy2);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius);
    min-width: 200px;
    padding: 0.5rem;
    box-shadow: var(--shadow);
  }
  .nav-dropdown:hover .nav-dropdown-menu { display: block; }
  .nav-dropdown-menu a {
    display: block; padding: 0.5rem 1rem;
    color: var(--gray2) !important; font-size: 0.88rem;
  }
  .nav-dropdown-menu a:hover { color: var(--teal) !important; }

  /* ===== SECTIONS ===== */
  section { padding: 5rem 0; }
  .container { max-width: 1180px; margin: 0 auto; padding: 0 2rem; }

  /* ===== PAGE: INICIO ===== */
  #inicio {
    min-height: 100vh;
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy2) 60%, #1e3a5f 100%);
    display: flex; align-items: center;
    padding-top: 68px;
    position: relative;
    overflow: hidden;
  }
  #inicio::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 70% 50%, rgba(0,184,148,0.13) 0%, transparent 60%);
    pointer-events: none;
  }
  .hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
  }
  .hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(0,184,148,0.15);
    border: 1px solid rgba(0,184,148,0.35);
    color: var(--teal2);
    font-size: 0.82rem;
    font-weight: 500;
    padding: 0.35rem 0.9rem;
    border-radius: 999px;
    margin-bottom: 1.5rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  .hero-badge::before { content: '●'; font-size: 0.5rem; }
  .hero-title {
    font-family: 'Syne', sans-serif;
    font-size: 3.4rem;
    font-weight: 800;
    color: var(--white);
    line-height: 1.08;
    letter-spacing: -1.5px;
    margin-bottom: 1.4rem;
  }
  .hero-title .hl { color: var(--teal); }
  .hero-desc {
    font-size: 1.05rem;
    color: var(--gray2);
    line-height: 1.75;
    margin-bottom: 2rem;
    font-weight: 300;
    max-width: 460px;
  }
  .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2.5rem; }
  .btn-primary {
    background: var(--teal);
    color: var(--navy);
    border: none;
    padding: 0.85rem 2rem;
    border-radius: 999px;
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-block;
  }
  .btn-primary:hover { background: var(--teal2); transform: translateY(-2px); }
  .btn-outline {
    background: transparent;
    color: var(--white);
    border: 1.5px solid rgba(255,255,255,0.3);
    padding: 0.85rem 2rem;
    border-radius: 999px;
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-block;
  }
  .btn-outline:hover { border-color: var(--teal); color: var(--teal); }
  .hero-stats {
    display: flex; gap: 2rem;
  }
  .hero-stat { }
  .hero-stat .num {
    font-family: 'Syne', sans-serif;
    font-size: 1.7rem;
    font-weight: 700;
    color: var(--white);
  }
  .hero-stat .label {
    font-size: 0.8rem;
    color: var(--gray);
    letter-spacing: 0.03em;
  }

  /* Hero Right */
  .hero-visual {
    display: flex; flex-direction: column; gap: 1rem;
    animation: fadeUp 0.8s ease both;
  }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .job-card {
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: var(--radius);
    padding: 1.1rem 1.4rem;
    display: flex; align-items: center; gap: 1rem;
  }
  .job-card-icon {
    width: 44px; height: 44px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
  }
  .job-card-icon.teal { background: rgba(0,184,148,0.2); }
  .job-card-icon.gold { background: rgba(244,166,35,0.2); }
  .job-card-icon.blue { background: rgba(52,152,219,0.2); }
  .job-card-body { flex: 1; }
  .job-card-title {
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--white);
  }
  .job-card-meta {
    font-size: 0.8rem;
    color: var(--gray);
    margin-top: 2px;
  }
  .job-card-badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    background: rgba(0,184,148,0.2);
    color: var(--teal2);
  }

  /* ===== SEARCH BAR on hero ===== */
  .hero-search {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 14px;
    padding: 1rem 1.4rem;
    margin-bottom: 0.5rem;
    display: flex; align-items: center; gap: 1rem;
  }
  .hero-search input {
    background: none; border: none; outline: none;
    color: var(--white); font-size: 0.95rem; flex: 1;
    font-family: 'DM Sans', sans-serif;
  }
  .hero-search input::placeholder { color: var(--gray); }
  .hero-search button {
    background: var(--teal); border: none;
    color: var(--navy); font-weight: 600; font-size: 0.88rem;
    padding: 0.5rem 1.2rem; border-radius: 8px; cursor: pointer;
  }

  /* ===== ACERCA DE ===== */
  #acerca {
    background: var(--white);
  }
  .section-label {
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--teal);
    margin-bottom: 0.75rem;
  }
  .section-title {
    font-family: 'Syne', sans-serif;
    font-size: 2.3rem;
    font-weight: 700;
    color: var(--navy);
    line-height: 1.2;
    margin-bottom: 1.2rem;
    letter-spacing: -0.5px;
  }
  .section-desc {
    font-size: 1rem;
    color: #5a7080;
    line-height: 1.75;
    max-width: 560px;
  }
  .about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
  }
  .about-visual {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }
  .about-card {
    background: var(--light);
    border-radius: var(--radius);
    padding: 1.5rem;
    border: 1px solid var(--gray2);
  }
  .about-card.accent {
    background: var(--navy);
    border-color: var(--navy);
  }
  .about-card .icon { font-size: 1.6rem; margin-bottom: 0.75rem; }
  .about-card h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1rem; font-weight: 600;
    color: var(--navy); margin-bottom: 0.4rem;
  }
  .about-card.accent h3 { color: var(--white); }
  .about-card p { font-size: 0.85rem; color: #7a90a0; line-height: 1.5; }
  .about-card.accent p { color: var(--gray2); }
  .about-num {
    font-family: 'Syne', sans-serif;
    font-size: 2rem; font-weight: 800;
    color: var(--teal); margin-top: 0.5rem;
  }

  /* Mission values */
  .mission-list { list-style: none; margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem; }
  .mission-list li {
    display: flex; align-items: flex-start; gap: 0.75rem;
    font-size: 0.95rem; color: #4a6070; line-height: 1.55;
  }
  .mission-list li::before {
    content: '';
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--teal);
    flex-shrink: 0; margin-top: 7px;
  }

  /* ===== SERVICIOS ===== */
  #servicios {
    background: var(--light);
  }
  .services-header { text-align: center; margin-bottom: 3rem; }
  .services-header .section-desc { margin: 0 auto; }
  .services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
  }
  .service-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 2rem 1.75rem;
    border: 1px solid var(--gray2);
    transition: all 0.25s;
    cursor: pointer;
  }
  .service-card:hover {
    border-color: var(--teal);
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,184,148,0.12);
  }
  .service-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    background: rgba(0,184,148,0.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1.2rem;
  }
  .service-card h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.05rem; font-weight: 700;
    color: var(--navy); margin-bottom: 0.6rem;
  }
  .service-card p { font-size: 0.88rem; color: #6a8090; line-height: 1.65; }
  .service-card .tag {
    display: inline-block; margin-top: 1rem;
    font-size: 0.75rem; font-weight: 500;
    color: var(--teal);
    background: rgba(0,184,148,0.08);
    padding: 0.25rem 0.7rem;
    border-radius: 999px;
  }

  /* ===== MAPA ===== */
  #mapa {
    background: var(--white);
  }
  .mapa-header { text-align: center; margin-bottom: 3rem; }
  .mapa-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 2rem;
    align-items: start;
  }
  .mapa-filters { display: flex; flex-direction: column; gap: 0.75rem; }
  .mapa-filter-group label {
    font-size: 0.8rem; font-weight: 600; color: var(--navy);
    letter-spacing: 0.04em; text-transform: uppercase;
    display: block; margin-bottom: 0.4rem;
  }
  .mapa-filter-group select,
  .mapa-filter-group input {
    width: 100%;
    padding: 0.6rem 0.9rem;
    border: 1px solid var(--gray2);
    border-radius: 8px;
    font-size: 0.88rem;
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    background: var(--light);
    outline: none;
    transition: border 0.2s;
  }
  .mapa-filter-group select:focus,
  .mapa-filter-group input:focus { border-color: var(--teal); }
  .btn-teal {
    background: var(--teal); color: var(--navy);
    border: none; padding: 0.7rem 1.4rem;
    border-radius: 8px; font-size: 0.9rem; font-weight: 600;
    cursor: pointer; width: 100%;
    transition: background 0.2s;
  }
  .btn-teal:hover { background: var(--teal2); }
  .mapa-embed {
    border-radius: var(--radius);
    overflow: hidden;
    border: 1px solid var(--gray2);
    box-shadow: var(--shadow);
    background: #e0e8f0;
    height: 440px;
    display: flex; flex-direction: column;
  }
  .mapa-embed iframe {
    width: 100%; flex: 1; border: none;
  }
  .mapa-embed-bar {
    background: var(--navy);
    color: var(--gray2);
    font-size: 0.8rem;
    padding: 0.5rem 1rem;
    display: flex; justify-content: space-between; align-items: center;
  }
  .mapa-embed-bar span { color: var(--teal); }
  .mapa-locations {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 0.75rem; margin-top: 1rem;
  }
  .mapa-loc-card {
    background: var(--light);
    border-radius: 10px;
    padding: 0.8rem 1rem;
    border: 1px solid var(--gray2);
    display: flex; align-items: center; gap: 0.75rem;
    cursor: pointer; transition: all 0.2s;
  }
  .mapa-loc-card:hover { border-color: var(--teal); background: rgba(0,184,148,0.04); }
  .mapa-loc-pin {
    width: 34px; height: 34px; flex-shrink: 0;
    border-radius: 50%; background: rgba(0,184,148,0.15);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
  }
  .mapa-loc-card h4 {
    font-family: 'Syne', sans-serif;
    font-size: 0.88rem; font-weight: 600; color: var(--navy);
  }
  .mapa-loc-card p { font-size: 0.75rem; color: var(--gray); }

  /* ===== PRIVADO: RECLUTAMIENTO ===== */
  #privado {
    background: var(--navy);
    min-height: 100vh;
    padding: 7rem 0;
  }
  .privado-header { text-align: center; margin-bottom: 3rem; }
  .privado-header .section-title { color: var(--white); }
  .privado-header .section-desc { color: var(--gray); margin: 0 auto; }
  .privado-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(244,166,35,0.15);
    border: 1px solid rgba(244,166,35,0.35);
    color: var(--gold);
    font-size: 0.75rem; font-weight: 600;
    padding: 0.3rem 0.8rem; border-radius: 999px;
    margin-bottom: 1rem;
    letter-spacing: 0.06em; text-transform: uppercase;
  }
  .privado-badge::before { content: '🔒'; font-size: 0.7rem; }

  /* Recruitment Table */
  .rec-table-wrap {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius);
    overflow: hidden;
  }
  .rec-table-head {
    display: grid;
    grid-template-columns: 2fr 1.5fr 1fr 1fr 1fr;
    padding: 0.85rem 1.5rem;
    background: rgba(255,255,255,0.07);
    font-size: 0.75rem; font-weight: 600;
    letter-spacing: 0.08em; text-transform: uppercase;
    color: var(--gray);
  }
  .rec-row {
    display: grid;
    grid-template-columns: 2fr 1.5fr 1fr 1fr 1fr;
    padding: 1rem 1.5rem;
    border-top: 1px solid rgba(255,255,255,0.06);
    align-items: center;
    transition: background 0.15s;
  }
  .rec-row:hover { background: rgba(255,255,255,0.04); }
  .rec-candidate { display: flex; align-items: center; gap: 0.8rem; }
  .rec-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg, var(--teal), #0088cc);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; font-weight: 600; color: var(--white);
    flex-shrink: 0;
  }
  .rec-name {
    font-weight: 500; font-size: 0.9rem; color: var(--white);
  }
  .rec-role {
    font-size: 0.78rem; color: var(--gray); margin-top: 1px;
  }
  .rec-info { font-size: 0.85rem; color: var(--gray2); }
  .rec-status {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.75rem; font-weight: 600;
    padding: 0.25rem 0.65rem; border-radius: 999px;
  }
  .rec-status::before { content: '●'; font-size: 0.4rem; }
  .rec-status.aplicado { background: rgba(52,152,219,0.2); color: #74b9ff; }
  .rec-status.entrevista { background: rgba(244,166,35,0.2); color: var(--gold); }
  .rec-status.aprobado { background: rgba(0,184,148,0.2); color: var(--teal2); }
  .rec-status.rechazado { background: rgba(231,76,60,0.2); color: #ff7675; }
  .rec-actions { display: flex; gap: 0.5rem; }
  .rec-btn {
    font-size: 0.75rem; font-weight: 500;
    padding: 0.3rem 0.7rem; border-radius: 6px;
    cursor: pointer; border: none; transition: all 0.15s;
  }
  .rec-btn.view {
    background: rgba(255,255,255,0.1); color: var(--white);
  }
  .rec-btn.view:hover { background: rgba(255,255,255,0.18); }
  .rec-btn.interview {
    background: rgba(0,184,148,0.2); color: var(--teal2);
  }
  .rec-btn.interview:hover { background: rgba(0,184,148,0.35); }

  /* Stats Row */
  .rec-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem; margin-bottom: 2rem;
  }
  .rec-stat {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
  }
  .rec-stat .num {
    font-family: 'Syne', sans-serif;
    font-size: 1.8rem; font-weight: 800; color: var(--white);
  }
  .rec-stat .num span { color: var(--teal); }
  .rec-stat .lbl {
    font-size: 0.8rem; color: var(--gray);
    margin-top: 0.25rem; letter-spacing: 0.03em;
  }
  .rec-stat .delta {
    font-size: 0.75rem; color: var(--teal2);
    margin-top: 4px;
  }

  /* Job posting form */
  .privado-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 2rem;
  }
  .priv-form {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius);
    padding: 1.75rem;
  }
  .priv-form h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem; font-weight: 700;
    color: var(--white); margin-bottom: 1.25rem;
  }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
  .form-group { margin-bottom: 1rem; }
  .form-group label {
    font-size: 0.78rem; font-weight: 600; letter-spacing: 0.05em;
    text-transform: uppercase; color: var(--gray);
    display: block; margin-bottom: 0.4rem;
  }
  .form-group input,
  .form-group select,
  .form-group textarea {
    width: 100%;
    padding: 0.65rem 1rem;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 8px;
    font-size: 0.88rem;
    font-family: 'DM Sans', sans-serif;
    color: var(--white);
    outline: none;
    transition: border 0.2s;
  }
  .form-group input::placeholder,
  .form-group textarea::placeholder { color: var(--gray); }
  .form-group input:focus,
  .form-group select:focus,
  .form-group textarea:focus { border-color: var(--teal); }
  .form-group select option { background: var(--navy2); }
  .form-group textarea { resize: vertical; min-height: 90px; }
  .btn-form {
    background: var(--teal); color: var(--navy);
    border: none; padding: 0.8rem 2rem;
    border-radius: 8px; font-size: 0.95rem; font-weight: 600;
    cursor: pointer; transition: background 0.2s; width: 100%;
    font-family: 'DM Sans', sans-serif;
  }
  .btn-form:hover { background: var(--teal2); }

  /* Sidebar pipeline */
  .priv-pipeline {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: var(--radius);
    padding: 1.75rem;
  }
  .priv-pipeline h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem; font-weight: 700;
    color: var(--white); margin-bottom: 1.25rem;
  }
  .pipeline-step {
    display: flex; align-items: center; gap: 1rem;
    padding: 0.85rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.06);
  }
  .pipeline-step:last-child { border-bottom: none; }
  .ps-dot {
    width: 10px; height: 10px; border-radius: 50%;
    flex-shrink: 0;
  }
  .ps-dot.t { background: var(--teal); }
  .ps-dot.g { background: var(--gold); }
  .ps-dot.b { background: #74b9ff; }
  .ps-dot.r { background: #ff7675; }
  .ps-info { flex: 1; }
  .ps-info h4 { font-size: 0.88rem; font-weight: 500; color: var(--white); }
  .ps-info p { font-size: 0.75rem; color: var(--gray); margin-top: 2px; }
  .ps-count {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem; font-weight: 700;
    color: var(--white);
  }

  /* ===== FOOTER ===== */
  footer {
    background: #080f18;
    padding: 3rem 0 1.5rem;
    color: var(--gray);
  }
  .footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 3rem;
    margin-bottom: 2.5rem;
  }
  .footer-brand .nav-logo { font-size: 1.35rem; margin-bottom: 0.85rem; text-decoration: none; }
  .footer-brand p { font-size: 0.85rem; line-height: 1.7; max-width: 260px; }
  footer h4 {
    font-family: 'Syne', sans-serif;
    font-size: 0.85rem; font-weight: 600;
    color: var(--white); margin-bottom: 1rem;
    letter-spacing: 0.04em; text-transform: uppercase;
  }
  footer ul { list-style: none; display: flex; flex-direction: column; gap: 0.5rem; }
  footer ul a { color: var(--gray); text-decoration: none; font-size: 0.85rem; transition: color 0.2s; }
  footer ul a:hover { color: var(--teal); }
  .footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.06);
    padding-top: 1.5rem;
    display: flex; justify-content: space-between; align-items: center;
    font-size: 0.8rem;
  }
  .footer-bottom span { color: var(--teal); }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 900px) {
    .hero-grid, .about-grid { grid-template-columns: 1fr; }
    .hero-visual { display: none; }
    .services-grid { grid-template-columns: 1fr 1fr; }
    .mapa-container { grid-template-columns: 1fr; }
    .privado-grid { grid-template-columns: 1fr; }
    .rec-table-head, .rec-row { grid-template-columns: 1fr 1fr 1fr; }
    .rec-table-head div:nth-child(4),
    .rec-table-head div:nth-child(5),
    .rec-row > div:nth-child(4),
    .rec-row > div:nth-child(5) { display: none; }
    .footer-grid { grid-template-columns: 1fr 1fr; }
    nav { padding: 0 1.2rem; }
    .hero-title { font-size: 2.4rem; }
    .rec-stats { grid-template-columns: 1fr 1fr; }
  }
</style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>
<body>

<!-- ====== NAVBAR ====== -->
<nav>
  <a href="#inicio" class="nav-logo">
    <span class="nav-logo-dot"></span>Jobs<span>CR</span>
  </a>
  <ul class="nav-links">
  	<li><a href="#inicio" class="active">Inicio</a></li>
  	<li class="nav-dropdown">
    	<a href="#servicios">Servicios ▾</a>
    	<div class="nav-dropdown-menu">
      		<a href="#servicios">Para Empresas</a>
      		<a href="#servicios">Para Candidatos</a>
      		<a href="#servicios">Headhunting</a>
      		<a href="#servicios">Evaluaciones</a>
    	</div>
  	</li>
  	<li><a href="#acerca">Acerca de</a></li>
  	<li><a href="#mapa">Sucursales</a></li>

  	<?php if (isset($_SESSION["identificacion"])): ?>
			<li class="user-greeting">
			Hola, <strong><?php echo htmlspecialchars($_SESSION["nombre"]); ?></strong>
      </li>
      		<li><a href="reclutamiento.php">Mi perfil</a></li>
      		<li><a href="logout.php" class="btn-nav">Cerrar sesión</a></li>
  	<?php else: ?>
			<li><a href="registro.php">Registro</a></li>
      		<li><a href="login.php">Login</a></li>
      		<li><a href="reclutamiento.php" class="btn-nav">Reclutamiento</a></li>
  	<?php endif; ?>
</ul>
</nav>

<!-- ====== PÁGINA PRINCIPAL / INICIO ====== -->
<section id="inicio">
  <div class="container">
    <div class="hero-grid">
      <div>
        <div class="hero-badge">Plataforma #1 de Reclutamiento en Costa Rica</div>
        <h1 class="hero-title">Conectamos <span class="hl">talento</span><br>con oportunidades</h1>
        <p class="hero-desc">JobsCR es la plataforma líder en Costa Rica que une a empresas con los mejores profesionales del país. Ágil, confiable y enfocado en resultados.</p>
        <div class="hero-search">
          <input type="text" placeholder="Busca un puesto, empresa o área...">
          <button>Buscar</button>
        </div>
        <div class="hero-btns">
  			<?php if (isset($_SESSION["identificacion"])): ?>
      			<a href="reclutamiento.php" class="btn-primary">Ir a mi reclutamiento</a>
      			<a href="logout.php" class="btn-outline">Cerrar sesión</a>
  			<?php else: ?>
      			<a href="registro.php" class="btn-primary">Registrarme</a>
      			<a href="login.php" class="btn-outline">Iniciar sesión</a>
  			<?php endif; ?>
		</div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="num">4,200+</div>
            <div class="label">Vacantes activas</div>
          </div>
          <div class="hero-stat">
            <div class="num">850+</div>
            <div class="label">Empresas registradas</div>
          </div>
          <div class="hero-stat">
            <div class="num">98%</div>
            <div class="label">Satisfacción</div>
          </div>
        </div>
      </div>
      <div class="hero-visual">
        <div class="job-card" style="animation-delay:0.1s">
          <div class="job-card-icon teal">💻</div>
          <div class="job-card-body">
            <div class="job-card-title">Desarrollador Full Stack</div>
            <div class="job-card-meta">TechSoft CR · San José · ₡1,800,000</div>
          </div>
          <span class="job-card-badge">Nuevo</span>
        </div>
        <div class="job-card" style="animation-delay:0.25s">
          <div class="job-card-icon gold">📊</div>
          <div class="job-card-body">
            <div class="job-card-title">Analista de Datos</div>
            <div class="job-card-meta">Grupo Financiero · Heredia · ₡1,500,000</div>
          </div>
          <span class="job-card-badge" style="background:rgba(244,166,35,0.2);color:#f4a623;">Urgente</span>
        </div>
        <div class="job-card" style="animation-delay:0.4s">
          <div class="job-card-icon blue">🎨</div>
          <div class="job-card-body">
            <div class="job-card-title">UX/UI Designer</div>
            <div class="job-card-meta">Agencia Digital · Alajuela · ₡1,200,000</div>
          </div>
          <span class="job-card-badge">Remoto</span>
        </div>
        <div class="job-card" style="animation-delay:0.55s">
          <div class="job-card-icon teal">🔧</div>
          <div class="job-card-body">
            <div class="job-card-title">Ingeniero de Sistemas</div>
            <div class="job-card-meta">Corporativo Nacional · Cartago · ₡2,000,000</div>
          </div>
          <span class="job-card-badge">Destacado</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ====== ACERCA DE ====== -->
<section id="acerca">
  <div class="container">
    <div class="about-grid">
      <div>
        <div class="section-label">Acerca de nosotros</div>
        <h2 class="section-title">Más de 10 años conectando al mejor talento costarricense</h2>
        <p class="section-desc">JobsCR nació con la misión de transformar el mercado laboral costarricense, creando puentes sólidos entre candidatos talentosos y empresas que buscan crecer.</p>
        <ul class="mission-list">
          <li>Plataforma tecnológica de última generación para gestión de talentos</li>
          <li>Equipo especializado de headhunters con amplio conocimiento del mercado local</li>
          <li>Procesos de selección transparentes, rápidos y efectivos</li>
          <li>Presencia en las cuatro provincias principales de Costa Rica</li>
          <li>Comprometidos con la diversidad e inclusión laboral</li>
        </ul>
      </div>
      <div class="about-visual">
        <div class="about-card accent" style="grid-column: span 2;">
          <div class="icon">🚀</div>
          <h3>Nuestra Misión</h3>
          <p>Democratizar el acceso a oportunidades laborales de calidad en Costa Rica, conectando talento con empresas líderes de forma ágil y transparente.</p>
        </div>
        <div class="about-card">
          <div class="icon">🏆</div>
          <h3>Experiencia</h3>
          <p>Más de una década de trayectoria en el mercado laboral costarricense.</p>
          <div class="about-num">10+</div>
        </div>
        <div class="about-card">
          <div class="icon">👥</div>
          <h3>Candidatos</h3>
          <p>Miles de profesionales han encontrado su oportunidad ideal con nosotros.</p>
          <div class="about-num" style="color:var(--gold);">25K+</div>
        </div>
        <div class="about-card" style="grid-column: span 2;">
          <div class="icon">🌐</div>
          <h3>Presencia Nacional</h3>
          <p>Operamos en San José, Heredia, Alajuela y Cartago, con soporte remoto para todo el país.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ====== SERVICIOS ====== -->
<section id="servicios">
  <div class="container">
    <div class="services-header">
      <div class="section-label">Lo que ofrecemos</div>
      <h2 class="section-title">Servicios diseñados para cada necesidad</h2>
      <p class="section-desc">Desde búsqueda de empleo hasta soluciones corporativas de gestión de talento, JobsCR tiene la herramienta que necesitas.</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">🔍</div>
        <h3>Búsqueda de Empleo</h3>
        <p>Explora miles de vacantes activas en todo el país. Filtra por industria, salario, modalidad y ubicación para encontrar tu trabajo ideal.</p>
        <span class="tag">Para candidatos</span>
		<br><br>
		<a href="registro.php" class="btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem;">Postularme</a>
      </div>
      <div class="service-card">
        <div class="service-icon">🏢</div>
        <h3>Publicación de Vacantes</h3>
        <p>Las empresas pueden publicar sus posiciones abiertas y recibir postulaciones de candidatos calificados de forma inmediata.</p>
        <span class="tag">Para empresas</span>
      </div>
      <div class="service-card">
        <div class="service-icon">🎯</div>
        <h3>Headhunting Ejecutivo</h3>
        <p>Servicio exclusivo de búsqueda de talento para posiciones de nivel ejecutivo y especializado, con proceso confidencial y personalizado.</p>
        <span class="tag">Premium</span>
      </div>
      <div class="service-card">
        <div class="service-icon">📋</div>
        <h3>Evaluaciones Psicométricas</h3>
        <p>Herramientas de evaluación validadas para medir competencias, personalidad y aptitudes de los candidatos en el proceso de selección.</p>
        <span class="tag">Recursos humanos</span>
      </div>
      <div class="service-card">
        <div class="service-icon">📈</div>
        <h3>Consultoría de RRHH</h3>
        <p>Asesoría especializada para el diseño de procesos de selección, estructuras organizacionales y estrategias de retención de talento.</p>
        <span class="tag">Corporativo</span>
      </div>
      <div class="service-card">
        <div class="service-icon">🎓</div>
        <h3>Capacitación y Desarrollo</h3>
        <p>Programas de formación para candidatos y equipos de RRHH enfocados en habilidades blandas, entrevistas y selección efectiva.</p>
        <span class="tag">Formación</span>
      </div>
    </div>
  </div>
</section>

<!-- ====== MAPA DE SUCURSALES ====== -->
<section id="mapa">
  <div class="container">
    <div class="mapa-header">
      <div class="section-label">Ubicaciones</div>
      <h2 class="section-title">Encuéntranos en todo el país</h2>
      <p class="section-desc" style="margin:0 auto;">Tenemos oficinas en las principales ciudades de Costa Rica para atenderte de forma presencial.</p>
    </div>
    <div class="mapa-container">
      <div>
        <div class="mapa-filters">
          <div class="mapa-filter-group">
            <label>Provincia</label>
            <select>
              <option>Todas las provincias</option>
              <option>San José</option>
              <option>Heredia</option>
              <option>Alajuela</option>
              <option>Cartago</option>
            </select>
          </div>
          <div class="mapa-filter-group">
            <label>Tipo de servicio</label>
            <select>
              <option>Todos los servicios</option>
              <option>Reclutamiento</option>
              <option>Consultoría</option>
              <option>Capacitación</option>
            </select>
          </div>
          <div class="mapa-filter-group">
            <label>Buscar por nombre o dirección</label>
            <input type="text" placeholder="Ej: Escazú, Heredia...">
          </div>
          <button class="btn-teal">Buscar sucursal</button>
        </div>
        <div class="mapa-locations">
          <div class="mapa-loc-card">
            <div class="mapa-loc-pin">📍</div>
            <div>
              <h4>San José Centro</h4>
              <p>Av. Central, 200m norte del Correo</p>
            </div>
          </div>
          <div class="mapa-loc-card">
            <div class="mapa-loc-pin">📍</div>
            <div>
              <h4>Heredia</h4>
              <p>Frente al Parque Central</p>
            </div>
          </div>
          <div class="mapa-loc-card">
            <div class="mapa-loc-pin">📍</div>
            <div>
              <h4>Alajuela</h4>
              <p>Barrio San José, 100m al sur</p>
            </div>
          </div>
          <div class="mapa-loc-card">
            <div class="mapa-loc-pin">📍</div>
            <div>
              <h4>Cartago</h4>
              <p>Centro Comercial Los Arcos</p>
            </div>
          </div>
        </div>
      </div>
      <div>
        <div class="mapa-embed">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d125505.37213688!2d-84.18449299999999!3d9.9280694!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa0e343d5b4b4b7%3A0x4c5c5c5c5c5c5c5c!2sSan%20Jos%C3%A9%2C%20Costa%20Rica!5e0!3m2!1ses!2scr!4v1700000000000"
            allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
          <div class="mapa-embed-bar">
            <span>4 sucursales disponibles</span>
            <span>Horario: Lun–Vie 8am–5pm</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ====== SECCIÓN PRIVADA: RECLUTAMIENTO ====== -->
<section id="privado">
  <div class="container">
    <div class="privado-header">
      <div class="privado-badge">Área Privada — Solo personal autorizado</div>
      <h2 class="section-title" style="color:var(--white);">Panel de Reclutamiento</h2>
      <p class="section-desc" style="color:var(--gray)">Gestiona candidatos, vacantes y procesos de selección desde un solo lugar.</p>
    </div>

    <!-- Estadísticas -->
    <div class="rec-stats">
      <div class="rec-stat">
        <div class="num">142<span>+</span></div>
        <div class="lbl">Candidatos activos</div>
        <div class="delta">↑ 12 esta semana</div>
      </div>
      <div class="rec-stat">
        <div class="num">38</div>
        <div class="lbl">Vacantes abiertas</div>
        <div class="delta">↑ 5 nuevas</div>
      </div>
      <div class="rec-stat">
        <div class="num">24</div>
        <div class="lbl">Entrevistas agendadas</div>
        <div class="delta">↑ 3 hoy</div>
      </div>
      <div class="rec-stat">
        <div class="num">91<span>%</span></div>
        <div class="lbl">Tasa de colocación</div>
        <div class="delta">↑ +2% vs mes anterior</div>
      </div>
    </div>

    <!-- Tabla candidatos + formulario -->
    <div class="privado-grid">
      <div>
        <!-- Tabla de candidatos -->
        <div class="rec-table-wrap" style="margin-bottom:1.5rem;">
          <div class="rec-table-head">
            <div>Candidato</div>
            <div>Vacante</div>
            <div>Fecha</div>
            <div>Estado</div>
            <div>Acciones</div>
          </div>
          <div class="rec-row">
            <div class="rec-candidate">
              <div class="rec-avatar">AM</div>
              <div>
                <div class="rec-name">Andrea Mora</div>
                <div class="rec-role">Desarrolladora Backend</div>
              </div>
            </div>
            <div class="rec-info">Full Stack Dev</div>
            <div class="rec-info">12 abr</div>
            <div><span class="rec-status entrevista">Entrevista</span></div>
            <div class="rec-actions">
              <button class="rec-btn view">Ver</button>
              <button class="rec-btn interview">Agendar</button>
            </div>
          </div>
          <div class="rec-row">
            <div class="rec-candidate">
              <div class="rec-avatar" style="background:linear-gradient(135deg,#e17055,#d63031)">CR</div>
              <div>
                <div class="rec-name">Carlos Rojas</div>
                <div class="rec-role">Diseñador UX</div>
              </div>
            </div>
            <div class="rec-info">UX/UI Designer</div>
            <div class="rec-info">11 abr</div>
            <div><span class="rec-status aprobado">Aprobado</span></div>
            <div class="rec-actions">
              <button class="rec-btn view">Ver</button>
              <button class="rec-btn interview">Agendar</button>
            </div>
          </div>
          <div class="rec-row">
            <div class="rec-candidate">
              <div class="rec-avatar" style="background:linear-gradient(135deg,#6c5ce7,#a29bfe)">LV</div>
              <div>
                <div class="rec-name">Laura Vargas</div>
                <div class="rec-role">Analista de Datos</div>
              </div>
            </div>
            <div class="rec-info">Data Analyst</div>
            <div class="rec-info">10 abr</div>
            <div><span class="rec-status aplicado">Aplicado</span></div>
            <div class="rec-actions">
              <button class="rec-btn view">Ver</button>
              <button class="rec-btn interview">Agendar</button>
            </div>
          </div>
          <div class="rec-row">
            <div class="rec-candidate">
              <div class="rec-avatar" style="background:linear-gradient(135deg,#00b894,#00cec9)">MG</div>
              <div>
                <div class="rec-name">Mario González</div>
                <div class="rec-role">Ingeniero de Sistemas</div>
              </div>
            </div>
            <div class="rec-info">Systems Engineer</div>
            <div class="rec-info">09 abr</div>
            <div><span class="rec-status rechazado">Rechazado</span></div>
            <div class="rec-actions">
              <button class="rec-btn view">Ver</button>
              <button class="rec-btn interview">Reactivar</button>
            </div>
          </div>
          <div class="rec-row">
            <div class="rec-candidate">
              <div class="rec-avatar" style="background:linear-gradient(135deg,#fdcb6e,#e17055)">SP</div>
              <div>
                <div class="rec-name">Sofía Pérez</div>
                <div class="rec-role">Gerente RRHH</div>
              </div>
            </div>
            <div class="rec-info">HR Manager</div>
            <div class="rec-info">08 abr</div>
            <div><span class="rec-status entrevista">Entrevista</span></div>
            <div class="rec-actions">
              <button class="rec-btn view">Ver</button>
              <button class="rec-btn interview">Agendar</button>
            </div>
          </div>
        </div>

        <!-- Publicar nueva vacante -->
        <div class="priv-form">
          <h3>📝 Publicar nueva vacante</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Nombre del puesto</label>
              <input type="text" placeholder="Ej: Desarrollador Frontend">
            </div>
            <div class="form-group">
              <label>Empresa</label>
              <input type="text" placeholder="Ej: TechSoft CR">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Área</label>
              <select>
                <option>Tecnología</option>
                <option>Finanzas</option>
                <option>Recursos Humanos</option>
                <option>Operaciones</option>
                <option>Marketing</option>
                <option>Salud</option>
              </select>
            </div>
            <div class="form-group">
              <label>Modalidad</label>
              <select>
                <option>Presencial</option>
                <option>Remoto</option>
                <option>Híbrido</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Salario (₡)</label>
              <input type="text" placeholder="Ej: 1,500,000">
            </div>
            <div class="form-group">
              <label>Provincia</label>
              <select>
                <option>San José</option>
                <option>Heredia</option>
                <option>Alajuela</option>
                <option>Cartago</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Descripción del puesto</label>
            <textarea placeholder="Describe las responsabilidades, requisitos y beneficios del puesto..."></textarea>
          </div>
          <button class="btn-form">Publicar vacante</button>
        </div>
      </div>

      <!-- Pipeline lateral -->
      <div>
        <div class="priv-pipeline">
          <h3>🔄 Pipeline de selección</h3>
          <div class="pipeline-step">
            <div class="ps-dot b"></div>
            <div class="ps-info">
              <h4>Aplicaciones recibidas</h4>
              <p>Nuevos candidatos en proceso</p>
            </div>
            <div class="ps-count">48</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot g"></div>
            <div class="ps-info">
              <h4>En revisión</h4>
              <p>CVs siendo evaluados</p>
            </div>
            <div class="ps-count">31</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot g" style="background:#f4a623"></div>
            <div class="ps-info">
              <h4>Entrevistas agendadas</h4>
              <p>Citas confirmadas</p>
            </div>
            <div class="ps-count">24</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot t"></div>
            <div class="ps-info">
              <h4>Evaluaciones psicométricas</h4>
              <p>Test pendientes</p>
            </div>
            <div class="ps-count">15</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot t" style="background:#00cba7"></div>
            <div class="ps-info">
              <h4>Oferta enviada</h4>
              <p>Propuestas en espera</p>
            </div>
            <div class="ps-count">8</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot r" style="background:#55efc4"></div>
            <div class="ps-info">
              <h4>Contratados</h4>
              <p>Proceso finalizado exitosamente</p>
            </div>
            <div class="ps-count">17</div>
          </div>
        </div>

        <!-- Mini calendario / próximas entrevistas -->
        <div class="priv-pipeline" style="margin-top:1rem;">
          <h3>📅 Próximas entrevistas</h3>
          <div class="pipeline-step">
            <div class="ps-dot t"></div>
            <div class="ps-info">
              <h4>Andrea Mora</h4>
              <p>Hoy 2:00 PM — Full Stack Dev</p>
            </div>
            <div style="font-size:0.75rem;color:var(--teal2);">Hoy</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot g" style="background:#f4a623"></div>
            <div class="ps-info">
              <h4>Sofía Pérez</h4>
              <p>Mañana 10:00 AM — HR Manager</p>
            </div>
            <div style="font-size:0.75rem;color:var(--gold);">Mañana</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot b"></div>
            <div class="ps-info">
              <h4>Rodrigo Castro</h4>
              <p>14 abr 3:30 PM — Data Analyst</p>
            </div>
            <div style="font-size:0.75rem;color:#74b9ff;">14 abr</div>
          </div>
          <div class="pipeline-step">
            <div class="ps-dot b"></div>
            <div class="ps-info">
              <h4>Valeria Solano</h4>
              <p>15 abr 11:00 AM — UX Designer</p>
            </div>
            <div style="font-size:0.75rem;color:#74b9ff;">15 abr</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ====== FOOTER ====== -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#inicio" class="nav-logo">Jobs<span>CR</span></a>
        <p>La plataforma de reclutamiento más confiable de Costa Rica. Conectamos talento con oportunidades desde el 2014.</p>
      </div>
      <div>
        <h4>Navegación</h4>
        <ul>
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#acerca">Acerca de</a></li>
          <li><a href="#servicios">Servicios</a></li>
          <li><a href="#mapa">Sucursales</a></li>
        </ul>
      </div>
      <div>
        <h4>Servicios</h4>
        <ul>
          <li><a href="#">Buscar empleo</a></li>
          <li><a href="#">Publicar vacante</a></li>
          <li><a href="#">Headhunting</a></li>
          <li><a href="#">Consultoría RRHH</a></li>
        </ul>
      </div>
      <div>
        <h4>Contacto</h4>
        <ul>
          <li><a href="#">info@jobscr.com</a></li>
          <li><a href="#">+506 2200-0000</a></li>
          <li><a href="#">San José, Costa Rica</a></li>
          <li><a href="#">Lun–Vie 8am–5pm</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2025 <span>JobsCR</span>. Todos los derechos reservados.</span>
      <span>Hecho con ♥ en Costa Rica 🇨🇷</span>
    </div>
  </div>
</footer>

<script>
  const links = document.querySelectorAll('.nav-links a');
  const sections = document.querySelectorAll('section[id]');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => {
      if (window.scrollY >= s.offsetTop - 80) current = s.id;
    });
    links.forEach(l => {
      l.classList.remove('active');
      if (l.getAttribute('href') === '#' + current) l.classList.add('active');
    });
  });
</script>
</body>
</html>
