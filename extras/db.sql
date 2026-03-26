drop database if exists odontoPlus ;
create database odontoPlus;
use odontoPlus;

create table users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dentist', 'recepcionist'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

create table patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) UNIQUE,
    phone VARCHAR(20),
    email VARCHAR(100),
    birth_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

create table appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    dentist_id INT NOT NULL,
    date DATE not null,
    time TIME NOT NULL,
    description VARCHAR(255),
    status ENUM('agendado', 'completa', 'cancelada'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (dentist_id) REFERENCES users(id) ON DELETE CASCADE
)

INSERT INTO users(name, email, password, role) 
VALUES('Igor', 'igor@gmail.com', 'a', 'admin');
INSERT INTO users(name, email, password, role) 
VALUES('Jorge', 'jorge@gmail.com', 'a', 'dentist');
INSERT INTO users(name, email, password, role) 
VALUES('Ana', 'ana@gmail.com', 'a', 'recepcionist');