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
## ⚙️ Configuração de Ambiente (.env)
Para executar o TechOS localmente:
1. Copie o arquivo `.env.example` e renomeie a cópia para `.env`.
2. Preencha as variáveis de conexão com o seu MySQL local (XAMPP na porta 3306).
