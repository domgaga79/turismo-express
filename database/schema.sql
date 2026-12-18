CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(140) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    papel ENUM('ADMIN','VENDEDOR','FINANCEIRO') NOT NULL DEFAULT 'VENDEDOR',
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    cpf VARCHAR(32) NULL,
    telefone VARCHAR(40) NULL,
    email VARCHAR(160) NULL,
    cidade VARCHAR(120) NULL,
    observacoes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_clientes_nome (nome),
    INDEX idx_clientes_telefone (telefone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE destinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    cidade VARCHAR(120) NULL,
    estado VARCHAR(2) NULL,
    pais VARCHAR(80) NOT NULL DEFAULT 'Brasil',
    descricao TEXT NULL,
    imagem VARCHAR(255) NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_destinos_ativo (ativo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pacotes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destino_id INT NOT NULL,
    titulo VARCHAR(180) NOT NULL,
    slug VARCHAR(180) NOT NULL,
    descricao TEXT NULL,
    roteiro TEXT NULL,
    valor_base DECIMAL(10,2) NOT NULL DEFAULT 0,
    duracao_dias INT NOT NULL DEFAULT 1,
    incluso TEXT NULL,
    nao_incluso TEXT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pacotes_destino FOREIGN KEY (destino_id) REFERENCES destinos(id),
    INDEX idx_pacotes_ativo (ativo),
    INDEX idx_pacotes_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE saidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pacote_id INT NOT NULL,
    data_saida DATE NOT NULL,
    data_retorno DATE NULL,
    vagas_total INT NOT NULL DEFAULT 0,
    status ENUM('ABERTA','LOTADA','CANCELADA','FINALIZADA') NOT NULL DEFAULT 'ABERTA',
    observacoes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_saidas_pacote FOREIGN KEY (pacote_id) REFERENCES pacotes(id),
    INDEX idx_saidas_data (data_saida),
    INDEX idx_saidas_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(40) NOT NULL UNIQUE,
    cliente_id INT NOT NULL,
    saida_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    valor_unitario DECIMAL(10,2) NOT NULL DEFAULT 0,
    desconto DECIMAL(10,2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('PRE_RESERVA','CONFIRMADA','PAGA','CANCELADA') NOT NULL DEFAULT 'PRE_RESERVA',
    origem ENUM('WHATSAPP','INSTAGRAM','INDICACAO','SITE','OUTRO') NOT NULL DEFAULT 'WHATSAPP',
    observacoes TEXT NULL,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservas_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    CONSTRAINT fk_reservas_saida FOREIGN KEY (saida_id) REFERENCES saidas(id),
    CONSTRAINT fk_reservas_usuario FOREIGN KEY (created_by) REFERENCES usuarios(id),
    INDEX idx_reservas_status (status),
    INDEX idx_reservas_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reserva_passageiros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reserva_id INT NOT NULL,
    nome VARCHAR(160) NOT NULL,
    documento VARCHAR(60) NULL,
    nascimento DATE NULL,
    telefone VARCHAR(40) NULL,
    CONSTRAINT fk_passageiros_reserva FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pagamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reserva_id INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    metodo ENUM('DINHEIRO','PIX','CARTAO','TRANSFERENCIA','BOLETO') NOT NULL DEFAULT 'PIX',
    data_pagamento DATE NOT NULL,
    observacoes TEXT NULL,
    created_by INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pagamentos_reserva FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE CASCADE,
    CONSTRAINT fk_pagamentos_usuario FOREIGN KEY (created_by) REFERENCES usuarios(id),
    INDEX idx_pagamentos_data (data_pagamento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    telefone VARCHAR(60) NOT NULL,
    email VARCHAR(160) NULL,
    pacote_id INT NULL,
    mensagem TEXT NULL,
    status ENUM('NOVO','EM_ATENDIMENTO','CONVERTIDO','PERDIDO') NOT NULL DEFAULT 'NOVO',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_leads_pacote FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE SET NULL,
    INDEX idx_leads_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_agencia VARCHAR(160) NOT NULL DEFAULT 'Turismo Express',
    whatsapp VARCHAR(40) NULL,
    email VARCHAR(160) NULL,
    cnpj VARCHAR(40) NULL,
    endereco VARCHAR(255) NULL,
    logo VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

