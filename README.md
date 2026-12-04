# 🌐 TechOS — Sistema de Ordens de Serviço

[![TechOS CI Pipeline](https://github.com/leticiasouza020409-spec/techos-leticia/actions/workflows/ci.yml/badge.svg)](https://github.com/leticiasouza020409-spec/techos-leticia/actions)
**URL Pública de Produção (HTTPS):** [https://techos-leticia.onrender.com](https://techos-leticia.onrender.com)

---

## 💻 1. Manual de Instalação Local (XAMPP / PHP / MySQL)
Para executar o TechOS localmente na sua máquina:
1. Clone o repositório para a pasta `htdocs` do seu XAMPP:
   ```bash
   git clone [https://github.com/leticiasouza020409-spec/techos-leticia.git](https://github.com/leticiasouza020409-spec/techos-leticia.git)
# 1. Garante que está na main e atualizada, depois cria a branch de feature
git checkout main
git pull origin main
git checkout -b feature/massa-dados-demo

# 2. Garante que a pasta docs existe
mkdir -p docs

# 3. Cria o script de massa de dados (docs/seed.sql) adaptado para techos_db_borges
cat << 'EOF' > docs/seed.sql
USE techos_db_borges;

-- Inserção de usuários de teste (senha padrão: 123456 com hash bcrypt)
INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES 
  ('Administrador TechOS', 'admin@techos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN'),
  ('Técnico Suporte', 'tecnico@techos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'TECNICO');

-- Inserção de clientes realistas
INSERT INTO clientes (nome, telefone) VALUES 
  ('Indústria Pernambucana Ltda', '(81) 99999-1111'),
  ('Comércio Belo Jardim S/A', '(81) 98888-2222');

-- Inserção de equipamentos vinculados
INSERT INTO equipamentos (cliente_id, modelo, numero_serie) VALUES 
  (1, 'Servidor Dell PowerEdge T40', 'SN-BR-2026-001'),
  (2, 'Workstation Lenovo ThinkStation', 'SN-BR-2026-002');

-- Inserção de ordens de serviço iniciais
INSERT INTO ordens_servico (cliente_id, equipamento_id, tecnico_id, descricao_defeito, status, valor_servico) VALUES 
  (1, 1, 2, 'Servidor não liga após oscilação de energia na rede elétrica.', 'ABERTA', 0.00),
  (2, 2, 2, 'Lentidão extrema e travamentos frequentes no sistema operacional.', 'EM_ANDAMENTO', 150.00);

## 🔑 Credenciais de Acesso para Teste
- **E-mail:** `admin@techos.com`
- **Senha:** `123456`
