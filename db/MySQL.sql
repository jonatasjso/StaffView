-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS dashboard_etic;
USE dashboard_etic;

-- Tabela de funcionários
CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    efetivo VARCHAR(100) NOT NULL,
    subdivisao VARCHAR(50) NOT NULL,
    localizacao VARCHAR(50) DEFAULT '-',
    servico VARCHAR(50) DEFAULT '-',
    missao VARCHAR(50) DEFAULT '-',
    ferias VARCHAR(50) DEFAULT '-',
    recesso VARCHAR(50) DEFAULT '-',
    aniversario VARCHAR(20) NOT NULL,
    status VARCHAR(20) DEFAULT 'Ativo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Inserir dados iniciais
INSERT INTO funcionarios (efetivo, subdivisao, localizacao, servico, missao, ferias, recesso, aniversario) VALUES
('1T C.BRITO', 'CH. ETIC', '-', '-', '-', '-', '-', '05/fev'),
('3S PAIVA', 'Eng D.T', '-', '-', '-', '-', '-', '16/jan'),
('3S ROGER', 'aux D.T', '-', '-', '-', '-', '-', '26/abr'),
('3S M.BARBOSA', 'aux STEL', '-', '-', '-', '-', '-', '04/jul'),
('3S JÔNATAS', 'aux D.T', '-', '-', '-', '-', '-', '24/ago'),
('3S NADYEL', 'aux D.T', '-', '-', '-', '-', '-', '16/mar'),
('3S LETICIA', 'aux MNT', '-', '-', '-', '-', '-', '02/jan'),
('3S THALITA', 'aux MNT', '-', '-', '-', '-', '-', '28/jan'),
('3S EZEQUIEL', 'aux MNT', '-', '-', '-', '-', '-', '23/set'),
('3S MACLEAN', 'aux MNT', '-', '-', '-', '-', '-', '12/fev'),
('S2 WESLEY', 'aux MNT', '-', '-', '-', '-', '-', '26/fev'),
('S2 MEDEIROS', 'aux MNT', '-', '-', '-', '-', '-', '21/jan');