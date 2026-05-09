-- Hospital Information System Database Schema
CREATE DATABASE IF NOT EXISTS hospital_system;
USE hospital_system;

-- Users table (for authentication)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('staff', 'patient') NOT NULL,
    name VARCHAR(100) NOT NULL,
    staff_id VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients table
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    patient_number VARCHAR(20) UNIQUE,
    age INT,
    gender ENUM('Male', 'Female', 'Other'),
    blood_type VARCHAR(5),
    admission_date DATE,
    ward VARCHAR(50),
    diagnosis TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Billing table
CREATE TABLE billing (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,
    service_name VARCHAR(100),
    amount DECIMAL(10,2),
    status ENUM('Paid', 'Pending', 'Overdue') DEFAULT 'Pending',
    date DATE,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);

-- Medications table
CREATE TABLE medications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,
    medication_name VARCHAR(100),
    dosage VARCHAR(50),
    frequency VARCHAR(50),
    start_date DATE,
    end_date DATE,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);

-- Clinical monitoring
CREATE TABLE clinical_monitoring (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT,
    iv_fluid_level INT,
    blood_pressure VARCHAR(20),
    temperature DECIMAL(4,2),
    heart_rate INT,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);

-- Sample data
INSERT INTO users (email, password, role, name, staff_id) VALUES
('staff@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'Dr. Maria Santos', 'STF001'),
('patient@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient', 'Juan Dela Cruz', NULL);

INSERT INTO patients (user_id, patient_number, age, gender, blood_type, admission_date, ward, diagnosis) VALUES
(2, 'PT001', 45, 'Male', 'O+', '2024-01-15', 'Ward A', 'Hypertension');

INSERT INTO billing (patient_id, service_name, amount, status, date) VALUES
(1, 'Urinalysis', 500.00, 'Paid', '2024-01-15'),
(1, 'Check-up', 1200.00, 'Pending', '2024-01-16');

INSERT INTO medications (patient_id, medication_name, dosage, frequency, start_date, end_date) VALUES
(1, 'Amlodipine', '5mg', 'Once daily', '2024-01-15', '2024-02-15');

INSERT INTO clinical_monitoring (patient_id, iv_fluid_level, blood_pressure, temperature, heart_rate) VALUES
(1, 75, '120/80', 36.5, 72);
