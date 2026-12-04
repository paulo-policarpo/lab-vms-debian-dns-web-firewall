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


## hatdebian (host)

| Item | Valor |
|---|---|
| Sistema | Debian GNU/Linux 12 (bookworm) |
| Kernel | 6.1.0-54-amd64 |
| Hipervisor | VirtualBox 7.2.22 |
| enp3s0 | 192.168.1.8/24 (rede doméstica, por DHCP) |
| vboxnet0 | 192.168.56.1/24 (rede dos servidores) |
| vboxnet1 | 192.168.57.1/24 (rede dos clientes) |
| Gateway padrão | 192.168.1.1 |
| Encaminhamento de pacotes (ip_forward) | 0 (desligado) |

O host não encaminha pacotes entre as redes. Quem faz isso é a deb-FIREWALL.


## deb-FIREWALL (hostname: firewall)

| Item | Valor |
|---|---|
| Sistema | Debian GNU/Linux 13 (trixie) |
| Kernel | 6.12.90+deb13.1-amd64 |
| enp0s3 | 10.0.2.15/24 (NAT do VirtualBox, saída para a internet) |
| enp0s8 | 192.168.56.250/24 (rede dos servidores) |
| enp0s9 | 192.168.57.250/24 (rede dos clientes) |
| Rota padrão | via 10.0.2.2, pela enp0s3 |
| Encaminhamento de pacotes (ip_forward) | 1 (ligado) |
| iptables | 1.8.11 (legacy) |
| Regras no boot | netfilter-persistent habilitado |

Esta VM é o gateway das redes 56 e 57 e faz o NAT para a internet.


## tuxx (cliente de teste)

| Item | Valor |
|---|---|
| Hostname | tux-VirtualBox |
| Sistema | Linux Mint 22.3 |
| Kernel | 7.0.0-29-generic |
| Interface | enp0s3 |
| IP | 192.168.57.50/24 (estático) |
| Gateway | 192.168.57.250 (deb-FIREWALL) |
| DNS | 192.168.56.100 (deb-DNS) |

Os dados foram coletados no terminal da própria VM, porque o acesso por SSH ainda não funciona nela.
