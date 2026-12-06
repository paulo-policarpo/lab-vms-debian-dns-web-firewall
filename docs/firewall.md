# Firewall (deb-FIREWALL)

## Visão geral

- VM deb-FIREWALL (hostname `firewall`), Debian 13, iptables 1.8.11 (legacy), `ip_forward` = 1
- Interfaces: `enp0s3` (NAT do VirtualBox, 10.0.2.15), `enp0s8` (rede 56, 192.168.56.250) e `enp0s9` (rede 57, 192.168.57.250)
- Funções: gateway das redes 56 e 57, NAT para a internet e filtro entre as redes
- Regras em `configs/firewall/iptables-save.txt`, com as portas do port knocking mascaradas

## Políticas

| Chain | Política |
|---|---|
| INPUT | DROP |
| FORWARD | DROP |
| OUTPUT | ACCEPT |
| NAT (POSTROUTING) | MASQUERADE das redes 56 e 57 pela `enp0s3` |

## INPUT (tráfego para o próprio firewall)

| Regra | Função |
|---|---|
| Loopback | aceito |
| RELATED, ESTABLISHED | respostas a conexões já aceitas |
| SSH (22) das redes 56 e 57 | administração |
| Ping das redes 56 e 57 | diagnóstico |
| Porta 3128 da rede 57 | proxy |
| Porta 80 | registrada em log com o prefixo `Acesso-80` e descartada |
| Port knocking | batidas na porta XXXXX são registradas; 4 batidas em 10 segundos liberam o SSH; a porta YYYYY remove a origem da lista |

## FORWARD (tráfego entre redes)

| Origem para destino | Regra |
|---|---|
| Rede 56 para a internet | tudo permitido |
| Rede 57 para a internet | tudo permitido |
| Rede 57 para a deb-DNS | DNS (UDP e TCP 53) |
| Rede 57 para a deb-web | HTTPS (443) |
| Rede 57 para a rede 56 | ping |
| Retorno das conexões | RELATED, ESTABLISHED |
| Todo o resto | DROP (política) |

## Testes (a partir do tuxx)

| Teste | Esperado | Resultado |
|---|---|---|
| `dig @192.168.56.100 www.workshop.local +short` | passa | 192.168.56.120 |
| `curl -skI` em `/login.php` por HTTPS | passa | HTTP/2 200 |
| `ping -c 2 8.8.8.8` | passa | 2 de 2 respostas, 0% de perda |
| HTTP (porta 80) na deb-web | bloqueado | timeout (código 28) |
| Porta 23 da deb-DNS | bloqueado | timeout (código 28) |

Evidência dos contadores das regras e do NAT: `evidencias/firewall-contadores.txt`.

## Observações

- As regras de SSH das redes 56 e 57 vêm **antes** do port knocking. Por isso o knocking só tem efeito para origens fora dessas redes. A interface externa é a NAT do VirtualBox, que não recebe conexões de entrada, então neste desenho o knocking não pode ser exercitado.
- O teste de bloqueio da porta 80 foi feito a partir do tuxx. Do host, a porta responde, porque o host está na mesma rede da deb-web, sem firewall no caminho.
- Há regras redundantes na FORWARD: as de HTTP, HTTPS e DNS da rede 56 e as de e-mail da rede 57 já são cobertas pelas regras gerais de saída para a internet.

## Melhorias

- Remover as regras redundantes e limitar as regras por interface.
- Restringir a saída da rede 56 a HTTP, HTTPS, DNS e NTP, em vez de liberar tudo.
- Trocar o SSH como root com senha por um usuário comum com chave.
- Usar `-m conntrack` no lugar de `-m state`, que é o módulo antigo.
- Posicionar o knocking antes das regras de SSH, ou removê-lo.
- Salvar as regras após cada mudança (`netfilter-persistent save`) e documentar o IPv6.
