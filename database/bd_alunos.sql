-- Selecione primeiro o banco criado no painel da hospedagem.
-- No InfinityFree, use o nome completo fornecido pelo painel (com prefixo).
CREATE TABLE IF NOT EXISTS usuarios (
  codigo INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  senha VARCHAR(255) NOT NULL,
  rua VARCHAR(160) DEFAULT NULL,
  numero VARCHAR(20) DEFAULT NULL,
  bairro VARCHAR(100) DEFAULT NULL,
  cidade VARCHAR(100) DEFAULT NULL,
  estado CHAR(2) DEFAULT NULL,
  PRIMARY KEY (codigo),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
