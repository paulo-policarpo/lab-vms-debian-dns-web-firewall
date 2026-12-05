# DNS (BIND9) na deb-DNS

## Visão geral

- Servidor: deb-DNS, 192.168.56.100, BIND 9.20.23
- Zona: `workshop.local` (master), arquivo `db.workshop.local`
- Forwarders: 8.8.8.8 e 1.1.1.1
- Configurações em `configs/dns/`

## Registros da zona

| Nome | Tipo | Valor |
|---|---|---|
| ns1 | A | 192.168.56.100 |
| firewall | A | 192.168.56.250 |
| www | A | 192.168.56.120 |
| web | CNAME | www |
| windows | A | 192.168.57.50 |

## Testes

| Teste | Onde | Resultado | Evidência |
|---|---|---|---|
| named-checkzone | deb-DNS | OK, serial 2026030901 | `evidencias/dns-checkzone.txt` |
| dig local | deb-DNS | NOERROR, 192.168.56.120 | `evidencias/dns-dig-local.txt` |
| dig e getent | tuxx | 192.168.56.120 | terminal do tuxx |

## Problemas e soluções

### Timeouts ao consultar o 9.9.9.9

- **Sintoma:** os logs do `named` mostravam `timed out resolving ... 9.9.9.9#53`.
- **Investigação:** o ping ao 9.9.9.9 funcionava, mas a consulta DNS dava timeout em UDP e connection reset em TCP. Os servidores 8.8.8.8 e 1.1.1.1 respondiam. O host também não conseguia consultar o 9.9.9.9, então o bloqueio está fora do lab (rede ou provedor), e não no firewall.
- **Solução:** trocar o 9.9.9.9 por 1.1.1.1 nos forwarders. Foi feito backup do arquivo, validação com `named-checkconf` e `reload`. A diferença está em `evidencias/dns-diff-forwarders.txt`.
- **Resultado:** depois do reload, os logs não mostraram novos timeouts.

## Melhorias

- O sufixo `.local` é reservado ao mDNS. Usar `home.arpa` ou um sufixo próprio, como `.lab`.
- O registro `windows` está desatualizado: o IP 192.168.57.50 é o tuxx (Linux Mint). Renomear para `tuxx` e aumentar o serial.
- A recursão está liberada para qualquer origem. Restringir às redes 56 e 57.
- A validação DNSSEC está desligada. Ligar (`auto`) quando possível.
- Não existe zona reversa.
