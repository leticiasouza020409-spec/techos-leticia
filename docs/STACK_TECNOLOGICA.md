# Seleção de Stack Tecnológica — TechOS

Este documento apresenta a análise comparativa de tecnologias de backend e define a stack oficial adotada para o desenvolvimento do sistema TechOS.

## 1. Matriz Comparativa: Node.js vs. PHP (XAMPP)

| Critério de Avaliação | Node.js + Express | PHP 8 (Apache / XAMPP) |
| :--- | :--- | :--- |
| **Tipagem e Ecossistema** | JavaScript moderno, dinâmico. Gerenciamento de pacotes robusto via **NPM** (milhares de bibliotecas assíncronas). | PHP 8 com tipagem estrita opcional. Gerenciamento de dependências via **Composer**. |
| **Modelo de Execução** | Baseado em **Event Loop assíncrono** e I/O não bloqueante, ideal para APIs leves em tempo real. | Modelo tradicional **Request/Response** síncrono gerenciado pelo servidor web Apache. |
| **Integração com JSON e MySQL** | Natividade total com JSON (JavaScript Object Notation) e excelente integração com drivers MySQL. | Manipulação nativa de JSON e forte integração histórica com MySQL via PDO/MySQLi no ecossistema XAMPP. |

---

## 2. Declaração Oficial da Stack Tecnológica do TechOS

Para o desenvolvimento do **TechOS**, adotamos oficialmente a seguinte stack cliente-servidor:
* **Frontend (Apresentação):** HTML5, CSS3 e JavaScript puro (Vanilla JS), garantindo leveza e compatibilidade universal nos navegadores.
* **Backend (Aplicação):** API RESTful desenvolvida em **Node.js com Express** (ou PHP 8 via XAMPP, conforme a preferência de implementação do desenvolvedor).
* **Banco de Dados (Persistência):** MySQL Server gerenciado localmente via XAMPP / MySQL Workbench na porta padrão `3306`.

---

## 3. Justificativa Técnica Vinculada aos RNFs (ISO 25010)

A escolha da stack tecnológica atende diretamente aos Requisitos Não Funcionais estabelecidos em `docs/RNF.md`:
* **Desempenho (RNF01):** O modelo assíncrono do ecossistema escolhido assegura respostas rápidas aos endpoints, cumprindo o limite de até 250ms sob carga simultânea.
* **Segurança e Criptografia (RNF02 e RNF03):** Facilidade na implementação de middlewares de segurança para hash de senhas (`bcrypt`) e validação de tokens de autenticação `Bearer JWT`.
* **Compatibilidade e Portabilidade (RNF07 e RNF08):** A arquitetura desacoplada em API RESTful com payloads em JSON permite escalabilidade e suporte a múltiplos clientes (web e mobile).
