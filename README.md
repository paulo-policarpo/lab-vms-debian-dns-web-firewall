# Lab de redes: DNS, web e firewall em VMs Debian

Laboratório em VirtualBox com duas redes host-only, um firewall Debian com NAT, servidor DNS (BIND9), servidor web (nginx, PHP-FPM e MariaDB com HTTPS) e uma aplicação PHP de gerenciamento de tarefas.

Projeto documentado fase por fase, com saídas reais de comandos e evidências de testes, feito como parte dos estudos para a área de infraestrutura e suporte técnico.

## Arquitetura

```
Internet
   │
hatdebian (host, Debian 12)
   │  vboxnet0 (192.168.56.0/24)      vboxnet1 (192.168.57.0/24)
   │          │                                │
   └── deb-FIREWALL (Debian 13, gateway e NAT das duas redes)
              │                                │
        deb-DNS (BIND9)                      tuxx (Linux Mint, cliente)
        deb-WEB (nginx, PHP-FPM, MariaDB)
```

- Rede 56: servidores (DNS e web)
- Rede 57: cliente de teste
- O firewall é o único caminho entre as duas redes e para a internet

## Componentes

| VM | Função | Documentação |
|---|---|---|
| deb-FIREWALL | Firewall e NAT (iptables) | [`docs/firewall.md`](docs/firewall.md) |
| deb-DNS | DNS autoritativo (BIND9) | [`docs/dns.md`](docs/dns.md) |
| deb-WEB | nginx, PHP-FPM e MariaDB | [`docs/web.md`](docs/web.md) |
| tuxx | Cliente de teste (Linux Mint) | [`docs/inventario.md`](docs/inventario.md) |

## Aplicação

Gerenciador de tarefas em PHP (PDO), com login, cadastro e lista de tarefas por usuário. Código em [`app/`](app/), com instruções de instalação em [`app/README.md`](app/README.md).

## Documentação

| Arquivo | Conteúdo |
|---|---|
| [`docs/inventario.md`](docs/inventario.md) | Sistema, versões e rede de cada máquina |
| [`docs/dns.md`](docs/dns.md) | Zona, testes e correção de um problema real nos forwarders |
| [`docs/web.md`](docs/web.md) | nginx, PHP-FPM, MariaDB, HTTPS e banco de dados |
| [`docs/firewall.md`](docs/firewall.md) | Regras, NAT e testes de bloqueio |
| [`docs/seguranca.md`](docs/seguranca.md) | Testes de IDOR, SQL injection e força bruta |
| [`docs/firewall-review.md`](docs/firewall-review.md) | Revisão do firewall e reversão |
| [`docs/registro-2026-12-14.md`](docs/registro-2026-12-14.md) | Hardening de SSH, proxy, atualização e NTP |

## Problema real resolvido

O servidor DNS apresentava timeouts constantes ao tentar resolver nomes externos. A investigação (ping, dig em UDP e TCP, comparação com outros servidores e teste a partir do host) mostrou que o bloqueio estava fora do lab, na rede, e não no firewall. A correção foi trocar o forwarder problemático por outro. Detalhes em [`docs/dns.md`](docs/dns.md).

## Administração e operação

- SSH por chave nas três VMs do lab (firewall, DNS e web), sem login de root nem por senha.
- No firewall, SSH aceito somente do host de administração.
- Acesso dos clientes à internet pelo Squid, sem saída direta.
- Horário sincronizado por NTP (`systemd-timesyncd`).

## Testes de segurança

Na aplicação PHP, com evidências reais via `curl`:

| Teste | Resultado |
|---|---|
| IDOR em `tarefas.php` | Falha confirmada (um usuário apaga a tarefa de outro) |
| SQL injection no login | Bloqueado (prepared statements) |
| Força bruta no login | Sem proteção |

Detalhes em [`docs/seguranca.md`](docs/seguranca.md).

## Como reproduzir

1. Criar as 4 VMs no VirtualBox, nas redes 192.168.56.0/24 e 192.168.57.0/24, conforme [`docs/inventario.md`](docs/inventario.md).
2. Configurar o firewall com as regras de [`configs/firewall/iptables-save.txt`](configs/firewall/iptables-save.txt) (salve como arquivo de regras e ajuste interfaces e IPs).
3. Configurar o BIND9 com os arquivos de [`configs/dns/`](configs/dns/).
4. Configurar o nginx com [`configs/web/nginx-site.conf`](configs/web/nginx-site.conf) e instalar a aplicação conforme [`app/README.md`](app/README.md).

## O que aprendi

- Diagnosticar um problema de rede isolando cada ponto do caminho (ping, UDP, TCP, host vs. VM) antes de mudar qualquer configuração.
- A diferença entre o firewall de uma VM e o do host, e por que testar do lugar certo importa (o host não passa pelo firewall do lab).
- Ler regras de iptables e identificar redundância e ordem de precedência (uma regra mais permissiva anterior anula as que vêm depois).
- Reproduzir uma falha de segurança (IDOR) com `curl`, guardando sessão em cookies, e confirmar com evidência antes e depois.
- Usar Git e GitHub no dia a dia: commits pequenos, `.gitignore` para nunca versionar segredos, e `--force-with-lease` para corrigir histórico com segurança.

## Melhorias futuras

**Segurança da aplicação**
- Corrigir o IDOR em `tarefas.php` (excluir, concluir, editar), conferindo o `usuario_id` da sessão.
- Adicionar limite de tentativas de login.
- Adicionar proteção CSRF e expiração de sessão.
- Usar certificado de uma CA interna no lugar do autoassinado (vence em 11/03/2027).

**DNS**
- Trocar o sufixo `.local` por um não reservado ao mDNS, como `.lab`.
- Atualizar o registro `windows` para `tuxx` (aumentando o serial da zona).
- Restringir a recursão às redes do lab.

**Infraestrutura**
- Backup do banco com teste de restauração.
- Monitoramento com Zabbix e logs centralizados.
- Máquina dedicada de administração.
- Revisar as regras de saída do Squid.

## Ferramentas

VirtualBox, Debian 12 (host), Debian 13 (servidores), Linux Mint 22.3 (cliente), iptables, BIND9, nginx, PHP 8.4, MariaDB, Git e GitHub.
