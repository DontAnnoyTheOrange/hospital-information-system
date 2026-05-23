-- Hospital Information System Database Schema
CREATE DATABASE IF NOT EXISTS hospital_system;
USE hospital_system;

-- Users table (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('staff', 'patient') NOT NULL,
    name VARCHAR(100) NOT NULL,
    staff_id VARCHAR(20),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Patients table
CREATE TABLE IF NOT EXISTS patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    patient_number VARCHAR(20) UNIQUE NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    admission_date DATE NOT NULL,
    ward VARCHAR(50) NOT NULL,
    diagnosis TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Billing table
CREATE TABLE IF NOT EXISTS billing (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Paid', 'Pending', 'Overdue') NOT NULL DEFAULT 'Pending',
    date DATE NOT NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

-- Medications table
CREATE TABLE IF NOT EXISTS medications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    medication_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    frequency VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

-- Clinical monitoring table
CREATE TABLE IF NOT EXISTS clinical_monitoring (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    iv_fluid_level INT NOT NULL DEFAULT 0,
    blood_pressure VARCHAR(20) NOT NULL,
    temperature DECIMAL(4,2) NOT NULL,
    heart_rate INT NOT NULL,
    recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

-- Indexes for performance
-- Drop existing indexes if present to avoid duplicate-key errors on re-import
DROP INDEX IF EXISTS idx_users_email ON users;
DROP INDEX IF EXISTS idx_patients_number ON patients;
DROP INDEX IF EXISTS idx_billing_status ON billing;

CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_patients_number ON patients(patient_number);
CREATE INDEX idx_billing_status ON billing(status);

-- Trigger: Prevent invalid medication date ranges
-- Drop existing triggers if present to avoid import errors
DROP TRIGGER IF EXISTS before_medications_insert;
DROP TRIGGER IF EXISTS after_billing_insert;
DELIMITER $$
CREATE TRIGGER before_medications_insert
BEFORE INSERT ON medications
FOR EACH ROW
BEGIN
    IF NEW.end_date < NEW.start_date THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Medication end_date cannot be earlier than start_date';
    END IF;
END$$
DELIMITER ;

-- Trigger: Automatically mark large bills as Overdue
-- Ensure existing billing trigger is removed before creation
DROP TRIGGER IF EXISTS before_billing_insert;
DELIMITER $$
CREATE TRIGGER before_billing_insert
BEFORE INSERT ON billing
FOR EACH ROW
BEGIN
    -- Avoid updating the same table in a trigger (not allowed in MySQL); set NEW.status instead
    IF NEW.amount >= 1000.00 AND NEW.status = 'Pending' THEN
        SET NEW.status = 'Overdue';
    END IF;
END$$
DELIMITER ;

-- Stored Procedure: Create a new patient account (user + patient record)
-- Drop existing procedures if present to avoid import errors
DROP PROCEDURE IF EXISTS sp_create_patient_account;
DROP PROCEDURE IF EXISTS sp_process_payment;
DELIMITER $$
CREATE PROCEDURE sp_create_patient_account(
    IN p_email VARCHAR(100),
    IN p_password VARCHAR(255),
    IN p_name VARCHAR(100),
    IN p_patient_number VARCHAR(20),
    IN p_age INT,
    IN p_gender ENUM('Male','Female','Other'),
    IN p_blood_type VARCHAR(5),
    IN p_admission_date DATE,
    IN p_ward VARCHAR(50),
    IN p_diagnosis TEXT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Failed to create patient account';
    END;

    START TRANSACTION;

    INSERT INTO users (email, password, role, name)
    VALUES (p_email, p_password, 'patient', p_name);

    INSERT INTO patients (user_id, patient_number, age, gender, blood_type, admission_date, ward, diagnosis)
    VALUES (LAST_INSERT_ID(), p_patient_number, p_age, p_gender, p_blood_type, p_admission_date, p_ward, p_diagnosis);

    COMMIT;
END$$
DELIMITER ;

-- Stored Procedure: Process a billing payment with transaction handling
DELIMITER $$
CREATE PROCEDURE sp_process_payment(
    IN p_bill_id INT,
    IN p_amount_paid DECIMAL(10,2)
)
BEGIN
    DECLARE v_total_amount DECIMAL(10,2);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Payment processing failed';
    END;

    START TRANSACTION;

    SELECT amount INTO v_total_amount FROM billing WHERE id = p_bill_id FOR UPDATE;

    IF p_amount_paid >= v_total_amount THEN
        UPDATE billing
        SET status = 'Paid', date = CURRENT_DATE
        WHERE id = p_bill_id;
        COMMIT;
    ELSE
        ROLLBACK;
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient payment amount';
    END IF;
END$$
DELIMITER ;

-- Sample data
INSERT INTO users (email, password, role, name, staff_id) VALUES
('staff@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'Dr. Maria Santos', 'STF001'),
('patient@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient', 'Juan Dela Cruz', NULL)
ON DUPLICATE KEY UPDATE
password = VALUES(password), role = VALUES(role), name = VALUES(name), staff_id = VALUES(staff_id);

INSERT INTO patients (user_id, patient_number, age, gender, blood_type, admission_date, ward, diagnosis)
VALUES ((SELECT id FROM users WHERE email = 'patient@hospital.com'), 'PT001', 45, 'Male', 'O+', '2024-01-15', 'Ward A', 'Hypertension')
ON DUPLICATE KEY UPDATE
age = VALUES(age), gender = VALUES(gender), blood_type = VALUES(blood_type), admission_date = VALUES(admission_date), ward = VALUES(ward), diagnosis = VALUES(diagnosis);

INSERT INTO billing (patient_id, service_name, amount, status) VALUES
((SELECT id FROM patients WHERE patient_number = 'PT001'), 'Urinalysis', 500.00, 'Paid'),
((SELECT id FROM patients WHERE patient_number = 'PT001'), 'Check-up', 1200.00, 'Pending');

INSERT INTO medications (patient_id, medication_name, dosage, frequency, start_date, end_date) VALUES
((SELECT id FROM patients WHERE patient_number = 'PT001'), 'Amlodipine', '5mg', 'Once daily', '2024-01-15', '2024-02-15');

INSERT INTO clinical_monitoring (patient_id, iv_fluid_level, blood_pressure, temperature, heart_rate) VALUES
((SELECT id FROM patients WHERE patient_number = 'PT001'), 75, '120/80', 36.5, 72);
