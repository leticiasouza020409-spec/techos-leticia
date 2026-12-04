# 🌐 TechOS — Sistema de Ordens de Serviço (Produção)
**URL Pública de Acesso (HTTPS):** [https://techos-leticia.onrender.com](https://techos-leticia.onrender.com)

[![TechOS CI Pipeline](https://github.com/leticiasouza020409-spec/techos-leticia/actions/workflows/ci.yml/badge.svg)](https://github.com/leticiasouza020409-spec/techos-leticia/actions)

# Sistema TechOS - Gestão de Ordens de Serviço

- **Aluno(a):** Letícia Borges
- **Turma:** SENAI Belo Jardim
- **Docente:** Ryan Oliveira

## Arquitetura
O sistema utiliza uma arquitetura cliente-servidor em 3 camadas desacopladas:
1. **Frontend (Apresentação):** HTML5, CSS3 e JavaScript executados no navegador.
2. **Backend (Aplicação):** API RESTful em Node.js ou PHP/XAMPP.
3. **Banco de Dados (Persistência):** MySQL Server / Workbench via XAMPP (porta 3306).

![Arquitetura TechOS](docs/arquitetura-techos.png)
## 🚀 Status da Release v2.0-estrutura
- **Bloco 2 Concluído:** Arquitetura MVC implementada, POO com Herança e Polimorfismo, Padrões Singleton e Factory configurados, e gerenciamento de dependências via Composer.

## 🖥️ Como Executar Localmente (XAMPP)
Para visualizar e testar o TechOS no seu ambiente local:
1. Certifique-se de que o **Apache** e o **MySQL** estão ativos no painel de controle do **XAMPP**.
2. Copie a pasta do projeto para o diretório `htdocs` do XAMPP (`C:/xampp/htdocs/techos-leticia`).
3. Acesse o sistema no navegador através do link:
   `http://localhost/techos-Letícia-Borges/techos-leticia/src/views/index.php`

## 🧪 Testes Automatizados
O projeto conta com uma suíte de testes de integração na pasta `tests/` para validar o comportamento dos endpoints da API e os códigos de status HTTP.
- **Execução:** Os testes podem ser rodados diretamente através do ambiente PHP local apontando para a rota de testes ou via script CLI.

## 🚀 Status da Release v3.0-integracao
- **Bloco 3 Concluído:** API RESTful completa com verbos HTTP, autenticação segura via criptografia e tokens, testes de integração automatizados, configuração de CORS para múltiplos clientes e fluxo E2E validado.
