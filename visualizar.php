<?php
require 'includes/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: alunos.php');
    exit;
}

$aluno = null;
try {
    $pdo  = conectar();
    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $aluno = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Erro ao buscar aluno: " . $e->getMessage());
}

if (!$aluno) {
    header('Location: alunos.php');
    exit;
}

$data_nasc_br = date('d/m/Y', strtotime($aluno['data_nasc']));
$criado_em_br = date('d/m/Y \à\s H:i', strtotime($aluno['criado_em']));
$atualizado_em_br = date('d/m/Y \à\s H:i', strtotime($aluno['atualizado_em']));

// Calcula a idade
$hoje     = new DateTime();
$nascimento = new DateTime($aluno['data_nasc']);
$idade    = $hoje->diff($nascimento)->y;

$nivel_badge = [
    'Nível 1 - Apoio Pontual'            => ['classe' => 'badge-nivel1', 'descricao' => 'Leve'],
    'Nível 2 - Apoio Substancial'        => ['classe' => 'badge-nivel2', 'descricao' => 'Moderado'],
    'Nível 3 - Apoio Muito Substancial'  => ['classe' => 'badge-nivel3', 'descricao' => 'Severo'],
];
$nivel_info   = $nivel_badge[$aluno['nivel_suporte']] ?? ['classe' => '', 'descricao' => ''];

// Primeira letra do nome para o avatar
$inicial = mb_strtoupper(mb_substr($aluno['nome'], 0, 1));

$titulo_pagina = 'Detalhes do Aluno';
require 'includes/header.php';
?>

<div class="container">

    <div class="pagina-topo">
        <h1>Detalhes do Aluno</h1>
        <div class="topo-acoes">
            <a href="alunos.php" class="btn btn-secundario">← Voltar</a>
            <a href="editar.php?id=<?= $aluno['id'] ?>" class="btn btn-edicao">Editar</a>
        </div>
    </div>

    <!-- ===== CARD PRINCIPAL DO ALUNO ===== -->
    <div class="detalhe-grid">

        <!-- Coluna esquerda: Identificação -->
        <section class="detalhe-card detalhe-perfil" aria-label="Dados pessoais do aluno">
            <div class="perfil-avatar" aria-hidden="true"><?= $inicial ?></div>
            <h2 class="perfil-nome"><?= htmlspecialchars($aluno['nome']) ?></h2>
            <span class="badge-nivel <?= $nivel_info['classe'] ?>">
                <?= htmlspecialchars($aluno['nivel_suporte']) ?>
            </span>
            <div class="perfil-meta">
                <div class="perfil-meta-item">
                    <span class="meta-label">Idade</span>
                    <span class="meta-valor"><?= $idade ?> anos</span>
                </div>
                <div class="perfil-meta-item">
                    <span class="meta-label">Gênero</span>
                    <span class="meta-valor"><?= htmlspecialchars($aluno['genero']) ?></span>
                </div>
                <div class="perfil-meta-item">
                    <span class="meta-label">Nascimento</span>
                    <span class="meta-valor"><?= $data_nasc_br ?></span>
                </div>
                <div class="perfil-meta-item">
                    <span class="meta-label">ID do Registro</span>
                    <span class="meta-valor">#<?= $aluno['id'] ?></span>
                </div>
            </div>
        </section>

        <!-- Coluna direita: Dados do responsável + informações pedagógicas -->
        <div class="detalhe-coluna-direita">

            <!-- Card: Dados do Responsável -->
            <section class="detalhe-card" aria-label="Dados do responsável">
                <h3 class="detalhe-card-titulo">Dados do Responsável</h3>
                <dl class="detalhe-lista">
                    <div class="detalhe-item">
                        <dt>Nome</dt>
                        <dd><?= htmlspecialchars($aluno['responsavel']) ?></dd>
                    </div>
                    <div class="detalhe-item">
                        <dt>Telefone / WhatsApp</dt>
                        <dd>
                            <a href="tel:<?= preg_replace('/\D/', '', $aluno['telefone']) ?>"
                               class="link-contato">
                                <?= htmlspecialchars($aluno['telefone']) ?>
                            </a>
                        </dd>
                    </div>
                    <div class="detalhe-item">
                        <dt>E-mail</dt>
                        <dd>
                            <a href="mailto:<?= htmlspecialchars($aluno['email']) ?>"
                               class="link-contato">
                                <?= htmlspecialchars($aluno['email']) ?>
                            </a>
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Card: Nível de Suporte -->
            <section class="detalhe-card" aria-label="Nível de suporte TEA">
                <h3 class="detalhe-card-titulo">Nível de Suporte (DSM-5)</h3>
                <div class="nivel-detalhe">
                    <span class="badge-nivel <?= $nivel_info['classe'] ?> badge-grande">
                        <?= htmlspecialchars($aluno['nivel_suporte']) ?>
                    </span>
                    <p class="nivel-descricao">
                        <?php if ($aluno['nivel_suporte'] === 'Nível 1 - Apoio Pontual'): ?>
                            Requer apoio pontual. A pessoa apresenta dificuldades na comunicação social sem suporte,
                            porém consegue iniciar interações. As inflexibilidades de comportamento causam interferência
                            significativa em ao menos uma área do funcionamento.
                        <?php elseif ($aluno['nivel_suporte'] === 'Nível 2 - Apoio Substancial'): ?>
                            Requer apoio substancial. Déficits notáveis na comunicação social verbal e não verbal.
                            As inflexibilidades de comportamento, as dificuldades para lidar com mudanças ou
                            outros comportamentos restritos/repetitivos são aparentes a observadores comuns.
                        <?php else: ?>
                            Requer apoio muito substancial. Déficits graves nas habilidades de comunicação social.
                            Inflexibilidade de comportamento, extrema dificuldade em lidar com mudanças e outros
                            comportamentos restritos/repetitivos que interferem acentuadamente no funcionamento
                            em todas as esferas.
                        <?php endif; ?>
                    </p>
                </div>
            </section>

        </div>
    </div>

    <!-- Card: Observações Pedagógicas (largura total) -->
    <section class="detalhe-card detalhe-card-full" aria-label="Observações pedagógicas">
        <h3 class="detalhe-card-titulo">Observações Pedagógicas</h3>
        <?php if (!empty($aluno['observacoes'])): ?>
            <div class="observacoes-texto">
                <?= nl2br(htmlspecialchars($aluno['observacoes'])) ?>
            </div>
        <?php else: ?>
            <p class="sem-observacoes">Nenhuma observação pedagógica registrada.</p>
        <?php endif; ?>
    </section>

    <div class="detalhe-rodape">
        <small>Cadastrado em: <strong><?= $criado_em_br ?></strong></small>
        <small>Última atualização: <strong><?= $atualizado_em_br ?></strong></small>
    </div>

</div>

<?php require 'includes/footer.php'; ?>
