CREATE DATABASE IF NOT EXISTS `ewidencja-2`;
USE `ewidencja-2`;
CREATE TABLE dokumenty(
    id INT PRIMARY KEY AUTO_INCREMENT,
    document_number VARCHAR(50) NOT NULL,
    info VARCHAR(255),
    -- Data wystawienia
    issue_date DATE NOT NULL DEFAULT NOW(),
    -- Data otrzymania
    receive_date DATE NOT NULL DEFAULT NOW(),
    -- Termin platnosci
    due_date DATE NOT NULL DEFAULT NOW(),
    -- Kontrahent
    counterparty VARCHAR(255) NOT NULL
);

ALTER TABLE dokumenty
ADD amount DECIMAL(9,2) NOT NULL DEFAULT 0;