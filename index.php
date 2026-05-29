<?php
$titulo_pagina = 'Início';
require 'includes/header.php';
?>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-texto">
            <p class="hero-label">Sistema de Gestão Escolar</p>
            <h1>Gestão de alunos com <span class="destaque">Transtorno do Espectro Autista</span></h1>
            <p class="hero-desc">
                Centralize cadastros, acompanhamentos e registros pedagógicos
                de alunos com TEA em um ambiente seguro e acessível.
            </p>
            <div class="hero-acoes">
                <a href="cadastro.php" class="btn btn-primario">Cadastrar Aluno</a>
                <a href="alunos.php" class="btn btn-secundario">Ver Lista</a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="hero-card-flutuante">
                <div class="hcf-linha">
                    <div class="hcf-dot nivel1"></div>
                    <span>Nível 1 — Apoio Pontual</span>
                </div>
                <div class="hcf-linha">
                    <div class="hcf-dot nivel2"></div>
                    <span>Nível 2 — Apoio Substancial</span>
                </div>
                <div class="hcf-linha">
                    <div class="hcf-dot nivel3"></div>
                    <span>Nível 3 — Apoio Muito Substancial</span>
                </div>
                <hr class="hcf-divisor">
                <div class="hcf-stat">
                    <strong>DSM-5</strong>
                    <span>Classificação internacional</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="secao-info">
    <div class="container">

        <div class="secao-cabecalho">
            <h2>O que o sistema oferece</h2>
            <p>Ferramentas pensadas para a rotina de profissionais e instituições de ensino inclusivo.</p>
        </div>

        <div class="grid-cards">

            <article class="card">
                <div class="card-numero">01</div>
                <h3>Cadastro completo</h3>
                <p>Registre dados pessoais, do responsável e informações pedagógicas de cada aluno em um único formulário.</p>
            </article>

            <article class="card">
                <div class="card-numero">02</div>
                <h3>Níveis de suporte</h3>
                <p>Classificação conforme o DSM-5, do Nível 1 ao Nível 3, orientando as intervenções pedagógicas adequadas.</p>
            </article>

            <article class="card">
                <div class="card-numero">03</div>
                <h3>Observações pedagógicas</h3>
                <p>Espaço livre para registrar rotinas, estratégias, hipersensibilidades e recursos de comunicação do aluno.</p>
            </article>

            <article class="card">
                <div class="card-numero">04</div>
                <h3>Gestão centralizada</h3>
                <p>Visualize, edite e acompanhe todos os alunos em uma lista organizada, acessível a toda a equipe escolar.</p>
            </article>

        </div>
    </div>
</section>

<section class="secao-tea">
    <div class="container secao-tea-inner">
        <div class="secao-tea-texto">
            <h2>Sobre o TEA</h2>
            <p>O Transtorno do Espectro Autista é uma condição do neurodesenvolvimento que afeta a comunicação social e pode envolver comportamentos repetitivos e hipersensibilidades sensoriais.</p>
            <p>Cada pessoa com TEA tem um perfil único — por isso, o suporte individualizado e o registro detalhado fazem toda a diferença no acompanhamento escolar.</p>
        </div>
        <div class="secao-tea-cta">
            <p class="cta-chamada">Pronto para começar?</p>
            <a href="cadastro.php" class="btn btn-primario">Cadastrar primeiro aluno</a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
