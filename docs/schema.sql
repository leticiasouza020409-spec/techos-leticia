
-- Índice para acelerar filtros por status e data nas consultas de OS
CREATE INDEX idx_os_status_data ON ordens_servico(status, criado_em);
