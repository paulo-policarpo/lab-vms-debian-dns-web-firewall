# Evidências: 14/12/2026

Trechos das saídas coletadas entre 21h25 e 21h35 (-03).

## Firewall (192.168.56.250)
```
System clock synchronized: yes
NTP service: active
timesync-status (após reiniciar o serviço): Server 200.160.0.8 (0.debian.pool.ntp.org), Stratum 2

permitrootlogin no
passwordauthentication no
kbdinteractiveauthentication no
allowusers adm-infra

sudo:x:27:adm-infra
0 loaded units listed.   (systemctl --failed)
Serviços principais: squid, ssh, systemd-timesyncd
nginx (página padrão, sem uso) desativado após a coleta
```

### Regras principais (iptables-save)
```
:INPUT DROP
:FORWARD DROP
:OUTPUT ACCEPT
-A INPUT -s 192.168.56.1/32 -p tcp -m tcp --dport 22 -j ACCEPT
-A FORWARD -s 192.168.57.0/24 -i enp0s9 -o enp0s3 -j DROP
-A FORWARD -s 192.168.56.120/32 -i enp0s8 -o enp0s3 -p udp -m udp --dport 123 -j ACCEPT
-A FORWARD -s 192.168.56.100/32 -i enp0s8 -o enp0s3 -p udp -m udp --dport 123 -j ACCEPT
-A FORWARD -s 192.168.57.0/24 -d 192.168.56.120/32 -p tcp -m tcp --dport 443 -j ACCEPT
-A POSTROUTING -s 192.168.56.0/24 -o enp0s3 -j MASQUERADE
```

## DNS (192.168.56.100)
```
System clock synchronized: yes
Server: 200.189.40.8 (1.debian.pool.ntp.org)   Stratum: 2
named ouvindo em 192.168.56.100:53 (TCP e UDP)
0 loaded units listed.   (systemctl --failed)

permitrootlogin no
passwordauthentication no
kbdinteractiveauthentication no
allowusers adm-infra
(após o endurecimento; acesso por chave testado em seguida)
```

## Web (192.168.56.120)
```
System clock synchronized: yes
Server: 200.25.72.83 (2.debian.pool.ntp.org)   Stratum: 1
nginx em 80 e 443; mariadb somente em 127.0.0.1:3306
mariadb, nginx e php8.4-fpm ativos
0 loaded units listed.   (systemctl --failed)

permitrootlogin no
passwordauthentication no
kbdinteractiveauthentication no
allowusers adm-infra
(após o endurecimento; acesso por chave testado em seguida)
```

## Cliente (192.168.57.50)
```
192.168.56.120  www.workshop.local
curl -k -I https://www.workshop.local                 -> HTTP/2 200 (nginx)
curl -I -x http://192.168.57.250:3128 https://deb.debian.org
                                                      -> 200 Connection established, HTTP/2 200
curl -I --noproxy '*' -m 5 https://example.com        -> curl: (28) Connection timed out
```

## Recusa de acesso sem chave (hatdebian)
`ssh -o PubkeyAuthentication=no` como `root` e `adm-infra` nas três VMs (.250, .100 e .120):
```
Permission denied (publickey).   (6 de 6 tentativas)
```
