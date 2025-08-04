-- Criação da tabela de agendamentos
CREATE TABLE IF NOT EXISTS agendamentos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    endereco TEXT NOT NULL,
    materiais TEXT NOT NULL,
    data_coleta DATE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    protocolo VARCHAR(30) UNIQUE NOT NULL,
    status VARCHAR(20) DEFAULT 'Pendente',
    justificativa TEXT,
    atualizado_em TIMESTAMP
);

-- Criação da tabela de administradores
CREATE TABLE IF NOT EXISTS administradores (
    id SERIAL PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
);
