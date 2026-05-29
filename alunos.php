<?php
require 'includes/conexao.php';

$mensagem = '';
$tipo_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'excluir') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        try {
            $pdo  = conectar();
            $stmt = $pdo->prepare("DELETE FROM alunos WHERE id = :id");
            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() > 0) {
                $mensagem = 'Aluno excluído com sucesso.';
                $tipo_msg = 'sucesso';
            } else {
                $mensagem = 'Registro não encontrado.';
                $tipo_msg = 'aviso';
            }
        } catch (PDOException $e) {
            error_log("Erro ao excluir aluno: " . $e->getMessage());
            $mensagem = 'Erro ao excluir. Tente novamente.';
            $tipo_msg = 'erro';
        }
    } else {
        $mensagem = 'ID inválido para exclusão.';
        $tipo_msg = 'erro';
    }
}

$alunos = [];
try {
    $pdo    = conectar();
    $stmt   = $pdo->query("SELECT * FROM alunos ORDER BY criado_em DESC");
    $alunos = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Erro ao listar alunos: " . $e->getMessage());
    $mensagem = 'Não foi possível carregar os registros.';
    $tipo_msg = 'erro';
}

$nivel_badge = [
    'Nível 1 - Apoio Pontual'           => 'badge-nivel1',
    'Nível 2 - Apoio Substancial'       => 'badge-nivel2',
    'Nível 3 - Apoio Muito Substancial' => 'badge-nivel3',
];

$titulo_pagina = 'Lista de Alunos';
require 'includes/header.php';
?>

<div class="container">

    <div class="pagina-topo">
        <h1>Lista de Alunos</h1>
        <a href="cadastro.php" class="btn btn-primario">+ Cadastrar Aluno</a>
    </div>

    <?php if ($mensagem): ?>
        <div class="alerta alerta-<?= $tipo_msg ?>" role="alert">
            <?= $mensagem ?>
        </div>
    <?php endif; ?>

    <?php if (empty($alunos)): ?>

        <div class="estado-vazio">
            <p>Nenhum aluno cadastrado ainda.</p>
            <a href="cadastro.php" class="btn btn-primario">Cadastrar o primeiro aluno</a>
        </div>

    <?php else: ?>

        <p class="contagem-registros"><?= count($alunos) ?> aluno(s) cadastrado(s)</p>

        <div class="tabela-wrapper">
            <table class="tabela-alunos" role="table" aria-label="Lista de alunos cadastrados">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Nascimento</th>
                        <th scope="col">Responsável</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Nível de Suporte</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <?php
                            $data_br      = date('d/m/Y', strtotime($aluno['data_nasc']));
                            $classe_badge = $nivel_badge[$aluno['nivel_suporte']] ?? '';
                        ?>
                        <tr>
                            <td data-label="#"><?= $aluno['id'] ?></td>
                            <td data-label="Nome">
                                <strong><?= htmlspecialchars($aluno['nome']) ?></strong>
                            </td>
                            <td data-label="Nascimento"><?= $data_br ?></td>
                            <td data-label="Responsável"><?= htmlspecialchars($aluno['responsavel']) ?></td>
                            <td data-label="Telefone"><?= htmlspecialchars($aluno['telefone']) ?></td>
                            <td data-label="Nível de Suporte">
                                <span class="badge-nivel <?= $classe_badge ?>">
                                    <?= htmlspecialchars($aluno['nivel_suporte']) ?>
                                </span>
                            </td>
                            <td data-label="Ações" class="acoes-celula">

                                <a href="visualizar.php?id=<?= $aluno['id'] ?>"
                                   class="btn btn-visualizar"
                                   aria-label="Ver detalhes de <?= htmlspecialchars($aluno['nome']) ?>">
                                    Ver
                                </a>

                                <a href="editar.php?id=<?= $aluno['id'] ?>"
                                   class="btn btn-edicao"
                                   aria-label="Editar <?= htmlspecialchars($aluno['nome']) ?>">
                                    Editar
                                </a>

                                <button
                                    class="btn btn-exclusao"
                                    aria-label="Excluir <?= htmlspecialchars($aluno['nome']) ?>"
                                    onclick="confirmarExclusao(<?= $aluno['id'] ?>, '<?= addslashes(htmlspecialchars($aluno['nome'])) ?>')">
                                    Excluir
                                </button>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</div>

<div class="modal-overlay" id="modalOverlay" aria-hidden="true" role="dialog"
     aria-modal="true" aria-labelledby="modalTitulo">

    <div class="modal">
        
        <h2 id="modalTitulo">Confirmar Exclusão</h2>
        <p id="modalMensagem">Tem certeza que deseja excluir este aluno?</p>
        <p class="modal-aviso">Esta ação <strong>não poderá ser desfeita</strong>.</p>

        <form method="POST" action="alunos.php" id="formExcluir">
            <input type="hidden" name="acao" value="excluir">
            <input type="hidden" name="id" id="idExcluir" value="">
        </form>

        <div class="modal-acoes">
            <button class="btn btn-neutro" onclick="fecharModal()">Cancelar</button>
            <button class="btn btn-exclusao" onclick="document.getElementById('formExcluir').submit()">
                Confirmar exclusão
            </button>
        </div>
    </div>

</div>

<?php require 'includes/footer.php'; ?>
