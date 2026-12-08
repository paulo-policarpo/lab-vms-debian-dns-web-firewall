# Testes de segurança na aplicação PHP

Testes feitos na aplicação de tarefas (`app/`), a partir do tuxx, simulando o navegador com `curl`.

## 1. IDOR em tarefas.php

- **O que é:** Insecure Direct Object Reference. O código aceita o `id` de uma tarefa vindo do formulário e não confere se ela pertence ao usuário logado.
- **Onde:** nas três operações de `tarefas.php` que recebem um id (excluir, concluir, editar).
- **Teste:** usuário A criou uma tarefa (id 9). Login como usuário A confirmou a tarefa na lista. Login como usuário B e envio de `id=9` para excluir, usando a sessão do usuário B.
- **Resultado:** a tarefa do usuário A foi apagada pelo usuário B (código 302 na exclusão, e a tarefa sumiu da lista do usuário A).
- **Evidência:** `evidencias/idor-antes.txt`.
- **Status:** falha confirmada. Correção planejada para a revisão final do projeto.

## 2. SQL injection no login

- **Teste:** envio de `email=admin' OR '1'='1` e uma senha qualquer.
- **Resultado:** código 200 (não logou), com a mensagem "login e/ou senha incorreto(s) tente novamente!".
- **Conclusão:** bloqueado. O `login.php` usa prepared statements (PDO), que impedem a injeção.
- **Evidência:** `evidencias/sqli-forcabruta.txt`.

## 3. Força bruta no login

- **Teste:** 5 tentativas seguidas de login com senha errada, sem pausa entre elas.
- **Resultado:** as 5 tentativas responderam igual (código 200), sem bloqueio, captcha ou atraso.
- **Conclusão:** não há proteção contra força bruta.
- **Evidência:** `evidencias/sqli-forcabruta.txt`.

## Resumo

| Teste | Resultado |
|---|---|
| IDOR | Falha confirmada |
| SQL injection | Bloqueado |
| Força bruta | Sem proteção |

## Melhorias (para a revisão final)

- Corrigir o IDOR nas três operações de `tarefas.php`, conferindo `usuario_id` da sessão.
- Adicionar limite de tentativas de login (por exemplo, bloqueio temporário após 5 tentativas erradas).
- Adicionar proteção CSRF nos formulários.
- Adicionar expiração de sessão por inatividade.
