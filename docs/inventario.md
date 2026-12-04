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
