# Firewall (deb-FIREWALL)

## Visão geral

- VM deb-FIREWALL (hostname `firewall`), Debian 13, iptables 1.8.11 (legacy), `ip_forward` = 1
- Interfaces: `enp0s3` (NAT do VirtualBox, 10.0.2.15), `enp0s8` (rede 56, 192.168.56.250) e `enp0s9` (rede 57, 192.168.57.250)
- Funções: gateway das redes 56 e 57, NAT para a rede 56, proxy (Squid) e filtro entre as redes
- Regras em `configs/firewall/iptables-save.txt`

## Políticas

| Chain | Política |
|---|---|
| INPUT | DROP |
| FORWARD | DROP |
| OUTPUT | ACCEPT |
| NAT (POSTROUTING) | MASQUERADE da rede 56 pela `enp0s3` |

## INPUT (tráfego para o próprio firewall)

| Regra | Função |
|---|---|
| Loopback | aceito |
| RELATED, ESTABLISHED | respostas a conexões já aceitas |
| SSH (22) somente de 192.168.56.1 | administração |
| Ping das redes 56 e 57 | diagnóstico |
| Porta 3128 da rede 57, da deb-DNS e da deb-web | proxy |
| Porta 80 | descartada |

## FORWARD (tráfego entre redes)

| Origem para destino | Regra |
|---|---|
| deb-DNS para 1.1.1.1 e 8.8.8.8 | DNS (UDP e TCP 53) |
| deb-DNS e deb-web para a internet | NTP (UDP 123) |
| Rede 57 para a internet | DROP explícito (usar o proxy) |
| Rede 57 para a deb-DNS | DNS (UDP e TCP 53) |
| Rede 57 para a deb-web | HTTPS (443) |
| Rede 57 para a rede 56 | ping |
| Retorno das conexões | RELATED, ESTABLISHED |
| Todo o resto | DROP (política) |

## Testes (a partir do tuxx, 14/12/2026)

| Teste | Esperado | Resultado |
|---|---|---|
| `getent hosts www.workshop.local` | passa | 192.168.56.120 |
| `curl -k -I https://www.workshop.local` | passa | HTTP/2 200 |
| HTTPS em `deb.debian.org` pelo proxy | passa | HTTP/2 200 |
| HTTPS em `example.com` sem proxy | bloqueado | timeout (código 28) |

Saídas em [`evidencias/evidencias-2026-12-14.md`](evidencias/evidencias-2026-12-14.md).

## Histórico

A configuração anterior liberava toda a saída das redes 56 e 57 e usava port knocking, que não tinha efeito para essas redes. Detalhes da mudança em [`firewall-review.md`](firewall-review.md).

## Melhorias

- Usar `-m conntrack` no lugar de `-m state`.
- Revisar as regras de saída do Squid.
- Restringir o SSH a uma máquina dedicada de administração.
