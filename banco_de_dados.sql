-- ============================================================
-- PROJETO FINAL - Sistema de Gestão para Escola TEA
-- Script SQL para criação do banco de dados e tabela principal
-- ============================================================

-- 1. Cria o banco de dados (caso ainda não exista)
CREATE DATABASE IF NOT EXISTS escola_tea
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Seleciona o banco de dados para uso
USE escola_tea;

-- 3. Cria a tabela principal de alunos
CREATE TABLE IF NOT EXISTS alunos (
    id          INT AUTO_INCREMENT PRIMARY KEY,

    -- Dados pessoais do aluno
    nome        VARCHAR(100)  NOT NULL,
    data_nasc   DATE          NOT NULL,
    genero      ENUM('Masculino', 'Feminino', 'Outro') NOT NULL,

    -- Dados do responsável
    responsavel VARCHAR(100)  NOT NULL,
    telefone    VARCHAR(20)   NOT NULL,
    email       VARCHAR(150)  NOT NULL,

    -- Informações clínicas / pedagógicas (específicas ao tema TEA)
    nivel_suporte ENUM('Nível 1 - Apoio Pontual',
                       'Nível 2 - Apoio Substancial',
                       'Nível 3 - Apoio Muito Substancial') NOT NULL,

    -- Observações livres (estratégias, rotinas, recursos pedagógicos)
    observacoes TEXT          NULL,

    -- Controle de registro
    criado_em   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Insere alguns registros de exemplo para testes
INSERT INTO alunos
    (nome, data_nasc, genero, responsavel, telefone, email, nivel_suporte, observacoes)
VALUES
    ('Lucas Oliveira', '2015-03-12', 'Masculino',
     'Maria Oliveira', '(11) 98765-4321', 'maria@email.com',
     'Nível 2 - Apoio Substancial',
     'Tem preferência por atividades com blocos. Responde bem a rotinas visuais.'),

    ('Ana Souza', '2013-07-25', 'Feminino',
     'Carlos Souza', '(11) 91234-5678', 'carlos@email.com',
     'Nível 1 - Apoio Pontual',
     'Comunica-se verbalmente. Participa bem em grupos pequenos.'),

    ('Pedro Lima', '2016-11-08', 'Masculino',
     'Fernanda Lima', '(11) 99999-8888', 'fernanda@email.com',
     'Nível 3 - Apoio Muito Substancial',
     'Utiliza comunicação alternativa aumentativa (CAA). Precisa de ambiente com baixo estímulo sensorial.');
