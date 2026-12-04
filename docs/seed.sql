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
