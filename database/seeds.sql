-- Admin padrão (senha: admin123)
INSERT INTO administradores (email, senha)
VALUES (
    'admin@recicla.com',
    -- Hash da senha "admin123" gerado com password_hash no PHP
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaRQuV5M78Zm3rDZrH2SPTF9LMm'
)
ON CONFLICT (email) DO NOTHING;

-- Exemplos de agendamentos (opcional para testes)
INSERT INTO agendamentos (nome, endereco, materiais, data_coleta, telefone, email, protocolo, status)
VALUES
  ('João Silva', 'Rua A, 123 - Centro', 'papel, plástico', '2025-08-10', '48999990000', 'joao@email.com', 'PROTO-001', 'Pendente'),
  ('Maria Souza', 'Av. B, 456 - Bairro X', 'metal, vidro', '2025-08-12', '48988880000', NULL, 'PROTO-002', 'Agendado')
ON CONFLICT (protocolo) DO NOTHING;
