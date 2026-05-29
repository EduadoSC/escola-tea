<?php
require 'includes/conexao.php';

$mensagem = '';
$tipo_msg = '';

// Valida o ID recebido via GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: alunos.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome          = trim(htmlspecialchars($_POST['nome']          ?? ''));
    $data_nasc     = trim($_POST['data_nasc']                      ?? '');
    $genero        = trim($_POST['genero']                         ?? '');
    $responsavel   = trim(htmlspecialchars($_POST['responsavel']   ?? ''));
    $telefone      = trim(htmlspecialchars($_POST['telefone']      ?? ''));
    $email         = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $nivel_suporte = trim($_POST['nivel_suporte']                  ?? '');
    $observacoes   = trim(htmlspecialchars($_POST['observacoes']   ?? ''));

    // Validação
    $erros = [];
    if (empty($nome))          $erros[] = 'Nome do aluno é obrigatório.';
    if (empty($data_nasc))     $erros[] = 'Data de nascimento é obrigatória.';
    if (empty($genero))        $erros[] = 'Gênero é obrigatório.';
    if (empty($responsavel))   $erros[] = 'Nome do responsável é obrigatório.';
    if (empty($telefone))      $erros[] = 'Telefone é obrigatório.';
    if (empty($nivel_suporte)) $erros[] = 'Nível de suporte é obrigatório.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';

    if (empty($erros)) {
        try {
            $pdo = conectar();
            $sql = "UPDATE alunos SET
                        nome = :nome, data_nasc = :data_nasc, genero = :genero,
                        responsavel = :responsavel, telefone = :telefone, email = :email,
                        nivel_suporte = :nivel_suporte, observacoes = :observacoes
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'          => $nome,
                ':data_nasc'     => $data_nasc,
                ':genero'        => $genero,
                ':responsavel'   => $responsavel,
                ':telefone'      => $telefone,
                ':email'         => $email,
                ':nivel_suporte' => $nivel_suporte,
                ':observacoes'   => $observacoes ?: null,
                ':id'            => $id,
            ]);

            $mensagem = "Dados de <strong>{$nome}</strong> atualizados com sucesso.";
            $tipo_msg = 'sucesso';

        } catch (PDOException $e) {
            error_log("Erro ao atualizar aluno: " . $e->getMessage());
            $mensagem = 'Erro ao atualizar. Tente novamente.';
            $tipo_msg = 'erro';
        }
    } else {
        $mensagem = 'Corrija os campos: <ul>'
                  . implode('', array_map(fn($e) => "<li>{$e}</li>", $erros))
                  . '</ul>';
        $tipo_msg = 'erro';
    }
}

try {
    $pdo  = conectar();
    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $aluno = $stmt->fetch();

    if (!$aluno) {
        // Aluno não encontrado: redireciona
        header('Location: alunos.php');
        exit;
    }
} catch (PDOException $e) {
    error_log("Erro ao buscar aluno: " . $e->getMessage());
    header('Location: alunos.php');
    exit;
}

$titulo_pagina = 'Editar Aluno';
require 'includes/header.php';
?>

<div class="container pagina-form">

    <div class="pagina-topo">
        <h1>Editar Aluno</h1>
        <a href="alunos.php" class="btn btn-secundario">← Voltar</a>
    </div>

    <?php if ($mensagem): ?>
        <div class="alerta alerta-<?= $tipo_msg ?>" role="alert">
            <?= $mensagem ?>
        </div>
    <?php endif; ?>

    <form action="editar.php?id=<?= $id ?>" method="POST" id="formCadastro" novalidate
          aria-label="Formulário de edição de aluno">

        <fieldset class="form-grupo">
            <legend>Dados do Aluno</legend>
            <div class="form-linha">

                <div class="form-campo">
                    <label for="nome">Nome Completo <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input type="text" id="nome" name="nome"
                           value="<?= htmlspecialchars($aluno['nome']) ?>"
                           maxlength="100" required aria-required="true">
                    <span class="campo-erro" id="erro-nome" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="data_nasc">Data de Nascimento <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input type="date" id="data_nasc" name="data_nasc"
                           value="<?= htmlspecialchars($aluno['data_nasc']) ?>"
                           max="<?= date('Y-m-d') ?>" required aria-required="true">
                    <span class="campo-erro" id="erro-data_nasc" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="genero">Gênero <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <select id="genero" name="genero" required aria-required="true">
                        <option value="">Selecione...</option>
                        <option value="Masculino" <?= $aluno['genero'] === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                        <option value="Feminino"  <?= $aluno['genero'] === 'Feminino'  ? 'selected' : '' ?>>Feminino</option>
                        <option value="Outro"     <?= $aluno['genero'] === 'Outro'     ? 'selected' : '' ?>>Outro / Prefiro não informar</option>
                    </select>
                    <span class="campo-erro" id="erro-genero" role="alert"></span>
                </div>

            </div>
        </fieldset>

        <fieldset class="form-grupo">
            <legend>Dados do Responsável</legend>
            <div class="form-linha">

                <div class="form-campo">
                    <label for="responsavel">Nome do Responsável <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input type="text" id="responsavel" name="responsavel"
                           value="<?= htmlspecialchars($aluno['responsavel']) ?>"
                           maxlength="100" required aria-required="true">
                    <span class="campo-erro" id="erro-responsavel" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="telefone">Telefone / WhatsApp <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input type="tel" id="telefone" name="telefone"
                           value="<?= htmlspecialchars($aluno['telefone']) ?>"
                           placeholder="(11) 99999-9999"
                           maxlength="20" required aria-required="true">
                    <span class="campo-erro" id="erro-telefone" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="email">E-mail <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($aluno['email']) ?>"
                           maxlength="150" required aria-required="true">
                    <span class="campo-erro" id="erro-email" role="alert"></span>
                </div>

            </div>
        </fieldset>

        <fieldset class="form-grupo">
            <legend>Informações Pedagógicas</legend>

            <div class="form-campo">
                <label for="nivel_suporte">Nível de Suporte (DSM-5) <span class="obrigatorio" aria-hidden="true">*</span></label>
                <select id="nivel_suporte" name="nivel_suporte" required aria-required="true">
                    <option value="">Selecione o nível...</option>
                    <option value="Nível 1 - Apoio Pontual"
                        <?= $aluno['nivel_suporte'] === 'Nível 1 - Apoio Pontual' ? 'selected' : '' ?>>
                        Nível 1 — Apoio Pontual (leve)
                    </option>
                    <option value="Nível 2 - Apoio Substancial"
                        <?= $aluno['nivel_suporte'] === 'Nível 2 - Apoio Substancial' ? 'selected' : '' ?>>
                        Nível 2 — Apoio Substancial (moderado)
                    </option>
                    <option value="Nível 3 - Apoio Muito Substancial"
                        <?= $aluno['nivel_suporte'] === 'Nível 3 - Apoio Muito Substancial' ? 'selected' : '' ?>>
                        Nível 3 — Apoio Muito Substancial (severo)
                    </option>
                </select>
                <span class="campo-erro" id="erro-nivel_suporte" role="alert"></span>
            </div>

            <div class="form-campo">
                <label for="observacoes">Observações Pedagógicas</label>
                <textarea id="observacoes" name="observacoes" rows="5" maxlength="2000"
                          placeholder="Descreva rotinas, recursos, estratégias..."
                ><?= htmlspecialchars($aluno['observacoes'] ?? '') ?></textarea>
                <small class="campo-dica">Máximo de 2000 caracteres. Campo opcional.</small>
            </div>

        </fieldset>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primario btn-grande">
                Salvar Alterações
            </button>
            <a href="alunos.php" class="btn btn-neutro">Cancelar</a>
        </div>

    </form>

</div>

<?php require 'includes/footer.php'; ?>
