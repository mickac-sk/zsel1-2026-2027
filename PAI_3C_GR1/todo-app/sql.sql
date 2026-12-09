CREATE TABLE zadania(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nazwa_zadania VARCHAR(45) NOT NULL,
    wykonane BOOL NOT NULL DEFAULT false
);