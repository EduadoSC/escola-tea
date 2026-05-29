<?php
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo_pagina ?? 'Escola TEA' ?> — Sistema de Gestão</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <div class="logo-marca"></div>
            <div class="logo-text">
                <strong>EscolaTEA</strong>
                <small>Gestão Escolar</small>
            </div>
        </a>

        <button class="menu-toggle" id="menuToggle"
                aria-label="Abrir menu de navegação"
                aria-expanded="false"
                aria-controls="navMenu">
            <span></span><span></span><span></span>
        </button>

        <nav id="navMenu" class="nav-menu" role="navigation" aria-label="Menu principal">
            <ul>
                <li><a href="index.php" class="<?= $pagina_atual === 'index.php' ? 'ativo' : '' ?>">Início</a></li>
                <li><a href="cadastro.php" class="<?= $pagina_atual === 'cadastro.php' ? 'ativo' : '' ?>">Cadastrar Aluno</a></li>
                <li><a href="alunos.php" class="<?= ($pagina_atual === 'alunos.php' || $pagina_atual === 'editar.php' || $pagina_atual === 'visualizar.php') ? 'ativo' : '' ?>">Lista de Alunos</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="menu-overlay" id="menuOverlay" aria-hidden="true"></div>

<main class="main-content">
