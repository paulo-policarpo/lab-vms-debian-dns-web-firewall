# Lab de redes: DNS, web e firewall em VMs Debian

Laboratório em VirtualBox com duas redes host-only, um firewall Debian com NAT, servidor DNS (BIND9), servidor web (nginx, PHP-FPM e MariaDB com HTTPS) e uma aplicação PHP de tarefas.

**Status:** em construção. A documentação é feita fase por fase, com saídas reais dos comandos.

## Componentes

| VM | Função |
|---|---|
| deb-FIREWALL | Firewall e NAT (iptables) |
| deb-DNS | DNS autoritativo (BIND9) |
| deb-WEB | nginx, PHP-FPM e MariaDB |
| tuxx | Cliente de teste |

## Ferramentas

VirtualBox, Debian 12 (host), Debian 13 (servidores), Linux Mint 22.3 (cliente), iptables, BIND9, nginx, PHP, MariaDB, Git e GitHub.
