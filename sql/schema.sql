-- Create Database
CREATE DATABASE IF NOT EXISTS mediqueue;
USE mediqueue;

-- 1. USERS TABLE (Authentication & Roles)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('patient', 'staff', 'admin') NOT NULL DEFAULT 'patient',
    failed_attempts INT DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. PATIENTS TABLE (Patient Profiles)
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. SERVICES TABLE (Clinic Departments)
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    room VARCHAR(20) NOT NULL,
    avg_minutes INT DEFAULT 15,
    active TINYINT DEFAULT 1
);

-- 4. TOKENS TABLE (Queue Management)
CREATE TABLE tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    service_id INT NOT NULL,
    token_number INT NOT NULL,
    symptoms TEXT,
    urgency TINYINT NOT NULL DEFAULT 1,
    position INT NOT NULL DEFAULT 0,
    status ENUM('waiting', 'called', 'done', 'cancelled') DEFAULT 'waiting',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    called_at DATETIME NULL,
    done_at DATETIME NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- 5. AI ACTIONS TABLE (AI Decision Audit Log)
CREATE TABLE ai_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token_id INT NOT NULL,
    action VARCHAR(50) NOT NULL, 
    input_text TEXT,
    output_value VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (token_id) REFERENCES tokens(id) ON DELETE CASCADE
);

-- 6. OVERRIDES TABLE (Staff Overrides)
CREATE TABLE overrides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token_id INT NOT NULL,
    staff_id INT NOT NULL,
    old_value TINYINT NOT NULL,
    new_value TINYINT NOT NULL,
    reason TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (token_id) REFERENCES tokens(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 7. NOTIFICATIONS TABLE (Patient Alerts)
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (token_id) REFERENCES tokens(id) ON DELETE CASCADE
);

-- 8. MCP LOGS TABLE (Agentic AI Tool Calling Log)
CREATE TABLE mcp_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agent_name VARCHAR(50) DEFAULT 'UrgencyScorer',
    tool_called VARCHAR(100), 
    parameters TEXT, 
    status VARCHAR(20) DEFAULT 'success',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);