<?php
// ============================================================
// cadastro.php — Página de Cadastro de Aluno
// Formulário HTML + backend PHP para INSERT no banco de dados
// ============================================================

require 'includes/conexao.php';

$mensagem = '';       // Texto de feedback ao usuário
$tipo_msg = '';       // 'sucesso' | 'erro'

// -------------------------------------------------------
// PROCESSAMENTO DO FORMULÁRIO (quando enviado via POST)
// -------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Coleta e higienização dos dados recebidos
    //    htmlspecialchars() converte caracteres especiais, prevenindo XSS
    $nome          = trim(htmlspecialchars($_POST['nome']          ?? ''));
    $data_nasc     = trim($_POST['data_nasc']                      ?? '');
    $genero        = trim($_POST['genero']                         ?? '');
    $responsavel   = trim(htmlspecialchars($_POST['responsavel']   ?? ''));
    $telefone      = trim(htmlspecialchars($_POST['telefone']      ?? ''));
    $email         = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $nivel_suporte = trim($_POST['nivel_suporte']                  ?? '');
    $observacoes   = trim(htmlspecialchars($_POST['observacoes']   ?? ''));

    // 2. Validação básica no backend (nunca confie só no frontend!)
    $erros = [];
    if (empty($nome))          $erros[] = 'Nome do aluno é obrigatório.';
    if (empty($data_nasc))     $erros[] = 'Data de nascimento é obrigatória.';
    if (empty($genero))        $erros[] = 'Gênero é obrigatório.';
    if (empty($responsavel))   $erros[] = 'Nome do responsável é obrigatório.';
    if (empty($telefone))      $erros[] = 'Telefone é obrigatório.';
    if (empty($nivel_suporte)) $erros[] = 'Nível de suporte é obrigatório.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'E-mail inválido.';
    }

    if (empty($erros)) {
        // 3. INSERT usando Prepared Statement (previne SQL Injection)
        try {
            $pdo = conectar();

            $sql = "INSERT INTO alunos
                        (nome, data_nasc, genero, responsavel, telefone, email, nivel_suporte, observacoes)
                    VALUES
                        (:nome, :data_nasc, :genero, :responsavel, :telefone, :email, :nivel_suporte, :observacoes)";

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
            ]);

            $mensagem = "Aluno <strong>{$nome}</strong> cadastrado com sucesso.";
            $tipo_msg = 'sucesso';

            // Limpa as variáveis para evitar repreenchimento após cadastro
            $nome = $data_nasc = $genero = $responsavel = $telefone
                  = $email = $nivel_suporte = $observacoes = '';

        } catch (PDOException $e) {
            error_log("Erro ao inserir aluno: " . $e->getMessage());
            $mensagem = 'Erro ao salvar. Tente novamente.';
            $tipo_msg = 'erro';
        }

    } else {
        // Exibe todos os erros de validação
        $mensagem = 'Corrija os campos: <ul>'
                  . implode('', array_map(fn($e) => "<li>{$e}</li>", $erros))
                  . '</ul>';
        $tipo_msg = 'erro';
    }
}

$titulo_pagina = 'Cadastrar Aluno';
require 'includes/header.php';
?>

<div class="container pagina-form">

    <div class="pagina-topo">
        <h1>Cadastrar Novo Aluno</h1>
        <a href="alunos.php" class="btn btn-secundario">← Voltar</a>
    </div>

    <!-- Mensagem de feedback (exibida pelo PHP e complementada por JS) -->
    <?php if ($mensagem): ?>
        <div class="alerta alerta-<?= $tipo_msg ?>" role="alert" id="alertaServidor">
            <?= $mensagem ?>
        </div>
    <?php endif; ?>

    <!-- ===== FORMULÁRIO DE CADASTRO ===== -->
    <form
        action="cadastro.php"
        method="POST"
        id="formCadastro"
        novalidate
        aria-label="Formulário de cadastro de aluno"
    >

        <!-- Seção: Dados do Aluno -->
        <fieldset class="form-grupo">
            <legend>Dados do Aluno</legend>

            <div class="form-linha">
                <div class="form-campo">
                    <label for="nome">Nome Completo <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        value="<?= htmlspecialchars($nome ?? '') ?>"
                        placeholder="Ex: Lucas Oliveira"
                        maxlength="100"
                        required
                        aria-required="true"
                    >
                    <span class="campo-erro" id="erro-nome" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="data_nasc">Data de Nascimento <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input
                        type="date"
                        id="data_nasc"
                        name="data_nasc"
                        value="<?= htmlspecialchars($data_nasc ?? '') ?>"
                        required
                        aria-required="true"
                        max="<?= date('Y-m-d') ?>"
                    >
                    <span class="campo-erro" id="erro-data_nasc" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="genero">Gênero <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <select id="genero" name="genero" required aria-required="true">
                        <option value="">Selecione...</option>
                        <option value="Masculino"  <?= ($genero ?? '') === 'Masculino'  ? 'selected' : '' ?>>Masculino</option>
                        <option value="Feminino"   <?= ($genero ?? '') === 'Feminino'   ? 'selected' : '' ?>>Feminino</option>
                        <option value="Outro"      <?= ($genero ?? '') === 'Outro'      ? 'selected' : '' ?>>Outro / Prefiro não informar</option>
                    </select>
                    <span class="campo-erro" id="erro-genero" role="alert"></span>
                </div>
            </div>

        </fieldset>

        <!-- Seção: Dados do Responsável -->
        <fieldset class="form-grupo">
            <legend>Dados do Responsável</legend>

            <div class="form-linha">
                <div class="form-campo">
                    <label for="responsavel">Nome do Responsável <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input
                        type="text"
                        id="responsavel"
                        name="responsavel"
                        value="<?= htmlspecialchars($responsavel ?? '') ?>"
                        placeholder="Ex: Maria Oliveira"
                        maxlength="100"
                        required
                        aria-required="true"
                    >
                    <span class="campo-erro" id="erro-responsavel" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="telefone">Telefone / WhatsApp <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        value="<?= htmlspecialchars($telefone ?? '') ?>"
                        placeholder="(11) 99999-9999"
                        maxlength="20"
                        required
                        aria-required="true"
                    >
                    <span class="campo-erro" id="erro-telefone" role="alert"></span>
                </div>

                <div class="form-campo">
                    <label for="email">E-mail <span class="obrigatorio" aria-hidden="true">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email ?? '') ?>"
                        placeholder="exemplo@email.com"
                        maxlength="150"
                        required
                        aria-required="true"
                    >
                    <span class="campo-erro" id="erro-email" role="alert"></span>
                </div>
            </div>

        </fieldset>

        <!-- Seção: Informações Pedagógicas -->
        <fieldset class="form-grupo">
            <legend>Informações Pedagógicas</legend>

            <div class="form-campo">
                <label for="nivel_suporte">Nível de Suporte (DSM-5) <span class="obrigatorio" aria-hidden="true">*</span></label>
                <select id="nivel_suporte" name="nivel_suporte" required aria-required="true">
                    <option value="">Selecione o nível...</option>
                    <option value="Nível 1 - Apoio Pontual"
                        <?= ($nivel_suporte ?? '') === 'Nível 1 - Apoio Pontual' ? 'selected' : '' ?>>
                        Nível 1 — Apoio Pontual (leve)
                    </option>
                    <option value="Nível 2 - Apoio Substancial"
                        <?= ($nivel_suporte ?? '') === 'Nível 2 - Apoio Substancial' ? 'selected' : '' ?>>
                        Nível 2 — Apoio Substancial (moderado)
                    </option>
                    <option value="Nível 3 - Apoio Muito Substancial"
                        <?= ($nivel_suporte ?? '') === 'Nível 3 - Apoio Muito Substancial' ? 'selected' : '' ?>>
                        Nível 3 — Apoio Muito Substancial (severo)
                    </option>
                </select>
                <span class="campo-erro" id="erro-nivel_suporte" role="alert"></span>
            </div>

            <div class="form-campo">
                <label for="observacoes">Observações Pedagógicas</label>
                <textarea
                    id="observacoes"
                    name="observacoes"
                    rows="5"
                    placeholder="Descreva rotinas, recursos, estratégias, hipersensibilidades ou outras informações relevantes sobre o aluno..."
                    maxlength="2000"
                ><?= htmlspecialchars($observacoes ?? '') ?></textarea>
                <small class="campo-dica">Máximo de 2000 caracteres. Campo opcional.</small>
            </div>

        </fieldset>

        <!-- Botões de ação -->
        <div class="form-acoes">
            <button type="submit" class="btn btn-primario btn-grande">
                Salvar Cadastro
            </button>
            <button type="reset" class="btn btn-neutro">
                Limpar Campos
            </button>
        </div>

    </form>

</div><!-- /container -->

<?php require 'includes/footer.php'; ?>
