# Revisão do firewall (14/12/2026)

Complementa o `firewall.md`, sem substituir o histórico.

## Ambiente

| Interface | Endereço | Função |
|---|---|---|
| enp0s3 | 10.0.2.15/24 | WAN simulada |
| enp0s8 | 192.168.56.250/24 | Servidores e serviços |
| enp0s9 | 192.168.57.250/24 | Clientes |

Políticas: INPUT `DROP`, FORWARD `DROP`, OUTPUT `ACCEPT`.

IPv6 desabilitado no firewall via `/etc/sysctl.d/99-disable-ipv6.conf`.

## Problemas encontrados

- A saída das redes 56 e 57 pela WAN estava liberada por completo.
- Havia regras específicas (HTTP, HTTPS, DNS, e-mail) redundantes ou sem necessidade.
- O `rules.v4` salvo estava desatualizado em relação às regras ativas: faltavam o DROP da rede 57, o DNS para 1.1.1.1 e 8.8.8.8 e o proxy para os servidores.

## Alterações

Removidas da cadeia FORWARD:

- `enp0s8 -> enp0s3` sem restrição
- `enp0s9 -> enp0s3` sem restrição
- TCP 80 e 443 da rede 56
- UDP 53 do 192.168.56.100 (regra genérica)
- ICMP e portas de e-mail da rede 57

O estado ativo foi salvo em `/etc/iptables/rules.v4`, com cópia do arquivo anterior em `/root/firewall-audit/`.

O SSH no firewall foi restrito ao host 192.168.56.1, e as regras de port knocking foram removidas.

## Matriz de comunicação

| Origem | Destino | Permitido |
|---|---|---|
| Clientes (57) | DNS 192.168.56.100 | TCP e UDP 53 |
| Clientes (57) | Web 192.168.56.120 | TCP 443 |
| Clientes (57) | Rede 56 | Ping |
| Clientes (57) | Firewall | Proxy 3128, ping |
| Clientes (57) | WAN direta | Negado |
| DNS 192.168.56.100 | 1.1.1.1 e 8.8.8.8 | TCP e UDP 53 |
| Servidores .100 e .120 | Firewall | Proxy 3128 |
| Rede 56 | Firewall | Ping |
| Host de administração 192.168.56.1 | Firewall | SSH |
| DNS .100 e Web .120 | Internet | UDP 123 (NTP) |
| WAN | Redes internas | Somente respostas de conexões iniciadas |

## Validação após reinicialização

| Teste | Resultado |
|---|---|
| `www.workshop.local` resolve para 192.168.56.120 | Passou |
| HTTPS responde `HTTP/2 200` | Passou |
| Acesso direto a `example.com:443` expira | Passou |
| DNS externo e APT via Squid nos servidores | Passou |
| `netfilter-persistent` restaura as regras | Passou |
| SSH da máquina host para o firewall | Passou |

## Reversão

Ponto de retorno: as regras validadas nesta revisão.

Criar a cópia antes de qualquer nova alteração:

```bash
cp -a /etc/iptables/rules.v4 /root/firewall-audit/rules.v4-validado-final
```

Para voltar a esse estado, use o console da VM (não o SSH):

```bash
iptables-restore --test < /root/firewall-audit/rules.v4-validado-final &&
iptables-restore < /root/firewall-audit/rules.v4-validado-final &&
netfilter-persistent save
```

Depois, repetir os testes da seção “Validação após reinicialização”.

Os arquivos `rules.v4-before-update-*` são apenas histórico. **Não restaurar:** estão desatualizados, removem o DNS externo e o proxy dos servidores e reabrem a saída para a WAN.
