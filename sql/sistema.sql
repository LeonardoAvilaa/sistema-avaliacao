-- ==============================================
--  TABELAS DO SISTEMA DE AVALIAÇÃO
-- ==============================================

-- ========== Usuários Administradores ==========
CREATE TABLE usuarios (
    id_usuario SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- ================= Perguntas ==================
CREATE TABLE perguntas (
    id_pergunta SERIAL PRIMARY KEY,
    texto TEXT NOT NULL,
    status BOOLEAN DEFAULT TRUE
);

-- ================= Dispositivos ===============
CREATE TABLE dispositivos (
    id_dispositivo SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    setor VARCHAR(100) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE
);

-- ===== Relação dispositivo-pergunta ===========
CREATE TABLE dispositivos_perguntas (
    id_dispositivo INT NOT NULL,
    id_pergunta INT NOT NULL,
    PRIMARY KEY (id_dispositivo, id_pergunta),
    FOREIGN KEY (id_dispositivo) REFERENCES dispositivos(id_dispositivo) ON DELETE CASCADE,
    FOREIGN KEY (id_pergunta) REFERENCES perguntas(id_pergunta) ON DELETE CASCADE
);

-- ================= Avaliações =================
CREATE TABLE avaliacoes (
    id_avaliacao SERIAL PRIMARY KEY,
    id_dispositivo INT NOT NULL,
    id_pergunta INT NOT NULL,
    resposta INT NOT NULL CHECK (resposta >= 0 AND resposta <= 10),
    feedback TEXT,
    data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_dispositivo) REFERENCES dispositivos(id_dispositivo) ON DELETE CASCADE,
    FOREIGN KEY (id_pergunta) REFERENCES perguntas(id_pergunta) ON DELETE CASCADE
);

-- ==============================================
--  DADOS INICIAIS
-- ==============================================

-- Usuário admin (senha: 1234 — hash bcrypt)
INSERT INTO usuarios (nome, login, senha) VALUES 
('Administrador', 'admin', '$2y$10$9E2CnZJ3TWicJlxO.4TroONssKOmMjw1kW98oOjpYAwYuu4qSrVhi');
