# Aplicação PHP: gerenciador de tarefas

Aplicação de estudo em PHP (PDO) com login, cadastro e tarefas por usuário.

## Arquivos

- `login.php`, `cadastro.php`, `tarefas.php`, `logout.php` e `style.css`
- `conexao.example.php`: modelo da conexão com o banco, com valores falsos
- O `conexao.php` real **não é versionado** (está no `.gitignore`)

## Requisitos

nginx, PHP 8.4 com PHP-FPM e MariaDB. A configuração do servidor está em `../docs/web.md`.

## Instalação

1. Criar o banco e importar a estrutura (sem dados):

```bash
sudo mariadb -e 'CREATE DATABASE todo_app'
sudo mariadb todo_app < ../configs/web/schema.sql
```

2. Criar um usuário do banco com permissão só nesse banco:

```bash
sudo mariadb -e "CREATE USER 'app'@'localhost' IDENTIFIED BY 'TROQUE_ESTA_SENHA'"
sudo mariadb -e "GRANT SELECT,INSERT,UPDATE,DELETE ON todo_app.* TO 'app'@'localhost'"
```

3. Copiar `conexao.example.php` para `conexao.php` e preencher usuário e senha.
4. Copiar os arquivos para a raiz do site no nginx.

## Segurança

Este é um projeto de estudo e tem falhas conhecidas: IDOR em `tarefas.php` (um usuário consegue apagar tarefas de outro), sem proteção CSRF, sem limite de tentativas no login e sem expiração de sessão. Os testes e as correções estão na fase de testes de segurança do projeto.
