# Roteiro Oficial de Demonstração (Pitch & Demo) — TechOS

## 1. Introdução e Contexto (1 minuto)
- **Apresentação:** Aluna Letícia Borges (Curso Técnico em Desenvolvimento de Sistemas - SENAI Belo Jardim).
- **Problema Resolvido:** Controle e agilização no gerenciamento de Ordens de Serviço para empresas de assistência técnica e suporte de TI.

## 2. Fluxo da Demonstração (4 minutos)
1. **Autenticação Segura:** Acessar a tela de login com credenciais de administrador (`admin@techos.com`). Mostrar a emissão do token JWT e o armazenamento seguro.
2. **Dashboard e Listagem Dinâmica:** Exibir o carregamento dos dados reais do banco `techos_db_borges` utilizando requisições assíncronas (`fetch` com `async/await`).
3. **Cadastro de Nova OS:** Preencher o formulário de atendimento e demonstrar a persistência via Prepared Statements (proteção contra SQL Injection).
4. **Atualização Transacional:** Concluir uma ordem de serviço aplicando transações ACID (`COMMIT`/`ROLLBACK`) e índices de desempenho (`idx_os_status_data`).
5. **Encerramento de Sessão:** Realizar o logout e validar o bloqueio imediato das rotas protegidas pelo Middleware.
