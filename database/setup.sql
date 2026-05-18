-- Doctor of Pharmacy Association Maharashtra Database Setup
-- Run this file to create the database structure

CREATE DATABASE IF NOT EXISTS dopa_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dopa_database;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    membership_type ENUM('student', 'professional', 'institution') DEFAULT 'student',
    membership_status ENUM('active', 'expired', 'pending') DEFAULT 'pending',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expiry_date DATE,
    role ENUM('user', 'admin') DEFAULT 'user',
    INDEX idx_email (email),
    INDEX idx_membership_status (membership_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(255),
    event_type ENUM('webinar', 'conference', 'workshop', 'seminar') DEFAULT 'seminar',
    max_participants INT DEFAULT 0,
    registration_deadline DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Event registrations
CREATE TABLE IF NOT EXISTS event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('registered', 'attended', 'cancelled') DEFAULT 'registered',
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (event_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Resources table
CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category ENUM('ce_program', 'research', 'publication', 'guideline') DEFAULT 'publication',
    file_path VARCHAR(500),
    url VARCHAR(500),
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    downloads INT DEFAULT 0,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter subscriptions
CREATE TABLE IF NOT EXISTS newsletter_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(500),
    message TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123 - change this immediately!)
INSERT INTO users (email, password, full_name, role, membership_type, membership_status) 
VALUES ('dopamh@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 'professional', 'active')
ON DUPLICATE KEY UPDATE email=email;

-- Insert sample events
INSERT INTO events (title, description, event_date, event_time, location, event_type) VALUES
('Annual Pharmacy Summit 2024', 'Join us for our flagship event featuring keynote speakers, workshops, and networking opportunities.', '2024-05-15', '09:00:00', 'Mumbai Convention Center', 'conference'),
('Clinical Pharmacy Webinar Series', 'Monthly webinar covering advanced clinical pharmacy topics and case studies.', '2024-05-22', '18:00:00', 'Online', 'webinar'),
('Research Symposium', 'Showcase your research and learn from leading pharmaceutical scientists.', '2024-06-10', '10:00:00', 'Delhi Research Institute', 'conference')
ON DUPLICATE KEY UPDATE title=title;

-- Insert sample resources
INSERT INTO resources (title, description, category) VALUES
('Clinical Guidelines for Hypertension 2024', 'Updated protocols and pharmacological management of adult hypertension.', 'guideline'),
('Pharmacoeconomics in Indian Healthcare', 'An overview of cost-effectiveness analysis for new biologic therapies.', 'research'),
('Advanced Pharmacokinetics CE Module', 'Accredited continuing education course on clinical pharmacokinetics.', 'ce_program'),
('Antibiotic Stewardship Protocol', 'Comprehensive guide for hospital pharmacists managing antibiotic dispensing.', 'guideline')
ON DUPLICATE KEY UPDATE title=title;
