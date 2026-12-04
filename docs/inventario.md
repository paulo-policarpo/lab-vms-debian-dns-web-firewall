# Inventário das VMs

## deb-DNS

| Item | Valor |
|---|---|
| Sistema | Debian GNU/Linux 13 (trixie) |
| Kernel | 6.12.90+deb13.1-amd64 |
| Interface | enp0s3 |
| IP | 192.168.56.100/24 |
| Gateway | 192.168.56.250 (deb-FIREWALL) |
| Serviço | BIND 9.20.23 (`named`), ativo e habilitado no boot |

**Observação:** os logs do `named` mostram timeouts ao consultar 9.9.9.9. Investigar na fase 2.


## deb-web

| Item | Valor |
|---|---|
| Sistema | Debian GNU/Linux 13 (trixie) |
| Kernel | 6.12.101+deb13-amd64 |
| Interface | enp0s3 |
| IP | 192.168.56.120/24 |
| Gateway | 192.168.56.250 (deb-FIREWALL) |
| Servidor web | nginx 1.26.3 |
| PHP | 8.4.24 (PHP-FPM) |
| Banco de dados | MariaDB 11.8.6 |
| Site | `www.workshop.local`, em /var/www/www.workshop.local |

Serviços `nginx`, `php8.4-fpm` e `mariadb` ativos e habilitados no boot. O MariaDB escuta apenas em 127.0.0.1, então só aceita conexões locais.
