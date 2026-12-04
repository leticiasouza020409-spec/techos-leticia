# Estimativas Técnicas e Dimensionamento de Prazos (Planning Poker) - TechOS

Este documento apresenta a pontuação de complexidade técnica das User Stories do sistema TechOS utilizando a escala de Fibonacci, acompanhada da justificativa para itens complexos e da distribuição do escopo nas Sprints.

## 1. Tabela de Story Points (Planning Poker)

| ID | User Story (Issue) | Complexidade (Story Points) | Justificativa Técnica | Sprint Alocada |
| :--- | :--- | :---: | :--- | :--- |
| **US01** | Autenticação de Usuários | 8 pts | Envolve criptografia de senhas (bcrypt), geração e validação de tokens JWT. | Sprint 3 (Encontro 27) |
| **US02** | Cadastro e Gestão de Clientes | 2 pts | CRUD básico de clientes com campos textuais simples. | Sprint 2 (Encontro 14) |
| **US03** | Cadastro de Equipamentos | 2 pts | CRUD básico vinculado à tabela de clientes (chave estrangeira). | Sprint 2 (Encontro 14) |
| **US04** | Abertura de Ordem de Serviço | 5 pts | Tela com múltiplos relacionamentos (cliente e equipamento), validações de regras de negócio e integração com API. | Sprint 3 (Encontro 26) |
| **US05** | Atualização de Status da OS | 3 pts | Alteração de estado com restrições lógicas e persistência relacional[cite: 6]. | Sprint 3 / Sprint 4 |
| **US06** | Relatório e Listagem de OS | 5 pts | Tela de listagem avançada com filtros dinâmicos e consultas parametrizadas[cite: 6]. | Sprint 3 / Sprint 4 |

---

## 2. Cronograma de Distribuição nas Sprints

* **Sprint 1 (Encontros 01 a 10):** Concepção, Requisitos, Arquitetura e Modelagem[cite: 2, 3].
* **Sprint 2 (Encontros 11 a 20):** Estrutura POO, Padrões de Projeto (MVC, Singleton, Factory) e Versionamento[cite: 6, 7, 10, 11].
* **Sprint 3 (Encontros 21 a 30):** Frontend responsivo, Consumo de API RESTful com Fetch, Autenticação JWT e Testes de Integração[cite: 3, 12, 14, 15].
* **Sprint 4 (Encontros 31 a 40):** Persistência no MySQL via PDO/ORM, Transações ACID, Testes de Carga, CI/CD e Deploy[cite: 3, 18, 19, 20].
