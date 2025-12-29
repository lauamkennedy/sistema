
CREATE DATABASE IF NOT EXISTS juridico CHARACTER SET utf8mb4;
USE juridico;

CREATE TABLE usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100),
 email VARCHAR(100) UNIQUE,
 senha VARCHAR(255),
 nivel ENUM('Admin','Advogado','Estagiario')
);

INSERT INTO usuarios (nome,email,senha,nivel) VALUES
('Administrador','admin@admin.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin');

CREATE TABLE clientes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 cpf VARCHAR(14) UNIQUE NOT NULL,
 telefone VARCHAR(20),
 email VARCHAR(100),
 endereco TEXT
);

CREATE TABLE processos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 numero VARCHAR(50) UNIQUE,
 cliente_id INT,
 descricao TEXT,
 status ENUM('Ativo','Suspenso','Finalizado') DEFAULT 'Ativo',
 FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);

CREATE TABLE prazos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 processo_id INT,
 data_prazo DATE,
 descricao TEXT,
 FOREIGN KEY (processo_id) REFERENCES processos(id) ON DELETE CASCADE
);

CREATE TABLE documentos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 processo_id INT,
 arquivo VARCHAR(255),
 FOREIGN KEY (processo_id) REFERENCES processos(id) ON DELETE CASCADE
);
