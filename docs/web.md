8# Servidor web (deb-web)

## Visão geral

- VM: deb-web, 192.168.56.120, Debian 13 (trixie)
- nginx 1.26.3, PHP 8.4.24 (PHP-FPM) e MariaDB 11.8.6
- Site: `www.workshop.local`, raiz em `/var/www/www.workshop.local`
- Banco da aplicação: `todo_app`

## Arquivos deste repositório

- `configs/web/nginx-site.conf`: configuração do site no nginx
- `configs/web/schema.sql`: estrutura do banco, sem dados
- `evidencias/web-portas-bancos.txt`: portas em escuta e bancos existentes
- `evidencias/web-certificado.txt`: dados do certificado

## nginx

| Item | Configuração |
|---|---|
| HTTPS | porta 443, HTTP/2, certificado autoassinado em `/etc/ssl/workshop` |
| HTTP | porta 80 redireciona (301) para HTTPS |
| PHP | `php8.4-fpm` por socket Unix |
| Entrada da aplicação | `/login.php` (a raiz do site não tem index) |

## Banco de dados

- Duas tabelas: `usuarios` (id, nome, email único, senha com hash, criado_em) e `tarefas` (id, nome, horario, status, usuario_id).
- `tarefas.usuario_id` tem chave estrangeira para `usuarios.id`.
- O MariaDB escuta apenas em `127.0.0.1:3306`, então só aceita conexões locais.

## Aplicação PHP

Arquivos: `login.php`, `cadastro.php`, `tarefas.php`, `logout.php`, `conexao.php` e `style.css`. O código e a análise de segurança ficam nas fases 5 e 6.

## Testes

| Teste | Onde | Resultado |
|---|---|---|
| Portas em escuta (`ss -tlnp`) | deb-web | nginx 80 e 443, SSH 22, MariaDB só em 127.0.0.1:3306 |
| HTTPS em `/login.php` com `curl -k` | tuxx | HTTP/2 200 |
| HTTPS sem `-k` | tuxx | erro 60: certificado autoassinado |
| HTTP na porta 80 | tuxx | timeout (código 28): bloqueado pelo firewall |
| HTTP na porta 80 | host | 301 para HTTPS (o host está na mesma rede, sem firewall no caminho) |
| Raiz do site | host | HTTP/2 403 (sem arquivo index) |

## Observações

- O teste feito no host não passa pelo firewall. Os testes que provam as regras são os do tuxx.
- A raiz do site retorna 403 porque não existe `index.php` nem `index.html`. Não é erro de configuração do servidor.

## Melhorias

- Criar um `index.php` que redirecione para `/login.php`.
- Usar um certificado de uma CA interna, para eliminar o aviso de site não seguro.
- Adicionar cabeçalhos de segurança no nginx e bloquear arquivos ocultos.
- Limitar tentativas de login (hoje não há proteção contra força bruta).
