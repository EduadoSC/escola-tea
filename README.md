# EscolaTEA — Sistema de Gestão Escolar

Sistema web para gestão de alunos com Transtorno do Espectro Autista (TEA), desenvolvido em PHP e MySQL. Permite cadastrar, visualizar, editar e excluir registros de alunos com classificação por nível de suporte conforme o DSM-5.

## Funcionalidades

- Cadastro completo de alunos (dados pessoais, responsável e informações pedagógicas)
- Classificação por nível de suporte TEA (Nível 1, 2 e 3 — DSM-5)
- Listagem com busca e ações por registro
- Página de detalhes do aluno
- Edição e exclusão com confirmação via modal
- Validação em duas camadas: frontend (JS) e backend (PHP)

## Stack

- **Backend:** PHP 8+ com PDO
- **Banco de dados:** MySQL 8
- **Frontend:** HTML5, CSS3 (Grid/Flexbox), JavaScript vanilla
- **Servidor local:** XAMPP / LAMP / WAMP

## Segurança

- Queries com Prepared Statements (prevenção de SQL Injection)
- Sanitização de saída com `htmlspecialchars()`
- Exclusão via método POST (evita deleção acidental por URL)
- Validação de dados no backend independente do frontend

## Como rodar localmente

**1. Clone o repositório**
```bash
git clone https://github.com/EduardoSC/escola-tea.git
```

**2. Mova para a pasta do servidor**
```bash
# XAMPP (Windows)
mv escola-tea C:/xampp/htdocs/

# LAMP (Linux)
mv escola-tea /var/www/html/
```

**3. Crie o banco de dados**

Acesse o phpMyAdmin ou o cliente MySQL de sua preferência e execute o arquivo `banco_de_dados.sql`:

```bash
mysql -u root -p < banco_de_dados.sql
```

**4. Configure a conexão**

Edite `includes/conexao.php` com suas credenciais:

```php
$host   = 'localhost';
$banco  = 'escola_tea';
$usuario = 'root';
$senha  = '';
```

**5. Acesse no navegador**
```
http://localhost/escola-tea
```

## Estrutura do projeto

```
escola-tea/
├── index.php           # Página inicial
├── alunos.php          # Listagem de alunos
├── cadastro.php        # Formulário de cadastro
├── editar.php          # Formulário de edição
├── visualizar.php      # Página de detalhes
├── banco_de_dados.sql  # Script de criação do banco
├── includes/
│   ├── conexao.php     # Configuração PDO
│   ├── header.php      # Cabeçalho e navegação
│   └── footer.php      # Rodapé
└── assets/
    ├── css/style.css
    └── js/script.js
```

## Licença

MIT
