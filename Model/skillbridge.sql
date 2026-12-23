-- =====================================================================
-- SkillBridge BD - Database schema and seed data
-- ---------------------------------------------------------------------
-- Database : skillbridge_bd
-- Engine   : MySQL 8+ / MariaDB 10.4+ (InnoDB, utf8mb4)
--
-- HOW TO IMPORT (XAMPP):
--   1. Start Apache + MySQL from the XAMPP control panel.
--   2. Open http://localhost/phpmyadmin
--   3. Import this file (Model/skillbridge.sql). It creates the database
--      skillbridge_bd, every table and the demo data below.
--      (Command line alternative:  mysql -u root < Model/skillbridge.sql )
--
-- DEMO ACCOUNTS (every seeded account uses the password: Password123)
--   Role        Login ID    Email
--   Admin       ADM-1234    admin@skillbridge.bd
--   Moderator   MOD-1234    moderator@skillbridge.bd
--   Freelancer  FRE-1001    rahim@example.com     (also FRE-1002 / FRE-1003 / FRE-1004)
--   Client      CLI-1001    nadia@example.com     (also CLI-1002 / CLI-1003 / CLI-1004)
--
--   Passwords are stored as bcrypt hashes produced by PHP
--   password_hash($password, PASSWORD_DEFAULT).
-- =====================================================================

CREATE DATABASE IF NOT EXISTS skillbridge_bd
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE skillbridge_bd;

SET NAMES utf8mb4;
SET time_zone = '+06:00';

DROP TABLE IF EXISTS generated_reports;
DROP TABLE IF EXISTS payment_complaints;
DROP TABLE IF EXISTS disputes;
DROP TABLE IF EXISTS content_reports;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS proposals;
DROP TABLE IF EXISTS service_skills;
DROP TABLE IF EXISTS project_skills;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS category_skills;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS user_permissions;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS freelancer_profiles;
DROP TABLE IF EXISTS client_profiles;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS code_sequences;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    role ENUM('freelancer', 'client', 'admin', 'moderator') NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(20) NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'pending', 'suspended', 'inactive') NOT NULL DEFAULT 'active',
    failed_login_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_phone (phone),
    KEY idx_users_role_status (role, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE freelancer_profiles (
    user_id BIGINT UNSIGNED PRIMARY KEY,
    date_of_birth DATE NULL,
    professional_title VARCHAR(120) NULL,
    bio TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_freelancer_profiles_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE client_profiles (
    user_id BIGINT UNSIGNED PRIMARY KEY,
    company_name VARCHAR(120) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_client_profiles_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE departments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    description VARCHAR(255) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_departments_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_permissions (
    user_id BIGINT UNSIGNED NOT NULL,
    permission VARCHAR(50) NOT NULL,
    PRIMARY KEY (user_id, permission),
    CONSTRAINT fk_user_permissions_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE staff (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(20) NULL,
    staff_role VARCHAR(80) NOT NULL,
    department_id INT UNSIGNED NULL,
    employment_type ENUM('full-time', 'part-time', 'contract') NULL,
    start_date DATE NULL,
    salary DECIMAL(12, 2) NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_staff_user (user_id),
    UNIQUE KEY uq_staff_email (email),
    KEY idx_staff_department (department_id),
    CONSTRAINT fk_staff_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_staff_department
        FOREIGN KEY (department_id) REFERENCES departments (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_staff_creator
        FOREIGN KEY (created_by) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT chk_staff_salary CHECK (salary IS NULL OR salary >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE skills (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_skills_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL,
    name VARCHAR(80) NOT NULL,
    lead_name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    min_budget DECIMAL(12, 2) NOT NULL DEFAULT 0,
    max_budget DECIMAL(12, 2) NULL,
    status ENUM('open', 'paused') NOT NULL DEFAULT 'open',
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_categories_code (code),
    UNIQUE KEY uq_categories_name (name),
    KEY idx_categories_status (status),
    CONSTRAINT fk_categories_creator
        FOREIGN KEY (created_by) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT chk_categories_budgets CHECK (
        min_budget >= 0 AND (max_budget IS NULL OR max_budget >= min_budget)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE category_skills (
    category_id INT UNSIGNED NOT NULL,
    skill_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (category_id, skill_id),
    CONSTRAINT fk_category_skills_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_category_skills_skill
        FOREIGN KEY (skill_id) REFERENCES skills (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE projects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    client_id BIGINT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    min_budget DECIMAL(12, 2) NOT NULL,
    max_budget DECIMAL(12, 2) NOT NULL,
    deadline DATE NOT NULL,
    experience_level ENUM('entry', 'intermediate', 'expert') NOT NULL DEFAULT 'intermediate',
    attachment_path VARCHAR(255) NULL,
    status ENUM('open', 'in_progress', 'closed', 'cancelled') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_projects_client (client_id),
    KEY idx_projects_category_status (category_id, status),
    KEY idx_projects_deadline (deadline),
    CONSTRAINT fk_projects_client
        FOREIGN KEY (client_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_projects_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_projects_budgets CHECK (
        min_budget > 0 AND max_budget >= min_budget
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE project_skills (
    project_id BIGINT UNSIGNED NOT NULL,
    skill_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (project_id, skill_id),
    CONSTRAINT fk_project_skills_project
        FOREIGN KEY (project_id) REFERENCES projects (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_project_skills_skill
        FOREIGN KEY (skill_id) REFERENCES skills (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE services (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    freelancer_id BIGINT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    delivery_days SMALLINT UNSIGNED NOT NULL,
    revisions SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    thumbnail_path VARCHAR(255) NULL,
    status ENUM('draft', 'published', 'paused', 'removed') NOT NULL DEFAULT 'published',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_services_freelancer (freelancer_id),
    KEY idx_services_category_status (category_id, status),
    CONSTRAINT fk_services_freelancer
        FOREIGN KEY (freelancer_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_services_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_services_price CHECK (price > 0),
    CONSTRAINT chk_services_delivery CHECK (delivery_days > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE service_skills (
    service_id BIGINT UNSIGNED NOT NULL,
    skill_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (service_id, skill_id),
    CONSTRAINT fk_service_skills_service
        FOREIGN KEY (service_id) REFERENCES services (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_service_skills_skill
        FOREIGN KEY (skill_id) REFERENCES skills (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE proposals (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED NOT NULL,
    freelancer_id BIGINT UNSIGNED NOT NULL,
    cover_letter TEXT NOT NULL,
    proposed_price DECIMAL(12, 2) NOT NULL,
    delivery_days SMALLINT UNSIGNED NOT NULL,
    portfolio_url VARCHAR(255) NULL,
    additional_info TEXT NULL,
    status ENUM('submitted', 'shortlisted', 'accepted', 'rejected', 'withdrawn') NOT NULL DEFAULT 'submitted',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_proposals_project_freelancer (project_id, freelancer_id),
    KEY idx_proposals_freelancer (freelancer_id),
    KEY idx_proposals_status (status),
    CONSTRAINT fk_proposals_project
        FOREIGN KEY (project_id) REFERENCES projects (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_proposals_freelancer
        FOREIGN KEY (freelancer_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT chk_proposals_price CHECK (proposed_price > 0),
    CONSTRAINT chk_proposals_delivery CHECK (delivery_days BETWEEN 1 AND 90)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(30) NOT NULL,
    client_id BIGINT UNSIGNED NOT NULL,
    freelancer_id BIGINT UNSIGNED NOT NULL,
    project_id BIGINT UNSIGNED NULL,
    service_id BIGINT UNSIGNED NULL,
    proposal_id BIGINT UNSIGNED NULL,
    agreed_price DECIMAL(12, 2) NOT NULL,
    delivery_deadline DATE NOT NULL,
    agreement_accepted TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('pending', 'active', 'delivered', 'completed', 'cancelled', 'disputed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_orders_code (order_code),
    KEY idx_orders_client (client_id),
    KEY idx_orders_freelancer (freelancer_id),
    KEY idx_orders_status (status),
    CONSTRAINT fk_orders_client
        FOREIGN KEY (client_id) REFERENCES users (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_orders_freelancer
        FOREIGN KEY (freelancer_id) REFERENCES users (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_orders_project
        FOREIGN KEY (project_id) REFERENCES projects (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_orders_service
        FOREIGN KEY (service_id) REFERENCES services (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_orders_proposal
        FOREIGN KEY (proposal_id) REFERENCES proposals (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT chk_orders_price CHECK (agreed_price > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    payment_code VARCHAR(30) NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,
    client_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    method ENUM('bkash', 'nagad', 'rocket', 'card') NOT NULL,
    mobile_last4 CHAR(4) NULL,
    card_last4 CHAR(4) NULL,
    provider_reference VARCHAR(100) NULL,
    status ENUM('pending', 'completed', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    paid_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_payments_code (payment_code),
    KEY idx_payments_order (order_id),
    KEY idx_payments_client (client_id),
    KEY idx_payments_status (status),
    CONSTRAINT fk_payments_order
        FOREIGN KEY (order_id) REFERENCES orders (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_payments_client
        FOREIGN KEY (client_id) REFERENCES users (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_payments_amount CHECK (amount > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE content_reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    report_code VARCHAR(20) NOT NULL,
    reporter_id BIGINT UNSIGNED NOT NULL,
    reported_user_id BIGINT UNSIGNED NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    evidence_url VARCHAR(255) NULL,
    evidence_path VARCHAR(255) NULL,
    status ENUM('pending', 'reviewed', 'escalated') NOT NULL DEFAULT 'pending',
    decision VARCHAR(80) NULL,
    moderator_notes TEXT NULL,
    reviewed_by BIGINT UNSIGNED NULL,
    reviewed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_content_reports_code (report_code),
    KEY idx_content_reports_status (status),
    KEY idx_content_reports_reporter (reporter_id),
    KEY idx_content_reports_reported (reported_user_id),
    CONSTRAINT fk_content_reports_reporter
        FOREIGN KEY (reporter_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_content_reports_reported
        FOREIGN KEY (reported_user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_content_reports_reviewer
        FOREIGN KEY (reviewed_by) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE disputes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dispute_code VARCHAR(20) NOT NULL,
    order_id BIGINT UNSIGNED NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    evidence_url VARCHAR(255) NULL,
    evidence_path VARCHAR(255) NULL,
    status ENUM('pending', 'evidence_requested', 'resolved', 'escalated') NOT NULL DEFAULT 'pending',
    decision VARCHAR(80) NULL,
    resolution_notes TEXT NULL,
    reviewed_by BIGINT UNSIGNED NULL,
    reviewed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_disputes_code (dispute_code),
    KEY idx_disputes_order (order_id),
    KEY idx_disputes_status (status),
    CONSTRAINT fk_disputes_order
        FOREIGN KEY (order_id) REFERENCES orders (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_disputes_reviewer
        FOREIGN KEY (reviewed_by) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE payment_complaints (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    payment_id BIGINT UNSIGNED NOT NULL,
    requested_refund DECIMAL(12, 2) NOT NULL DEFAULT 0,
    status ENUM('pending', 'reviewed', 'escalated') NOT NULL DEFAULT 'pending',
    decision VARCHAR(80) NULL,
    investigation_notes TEXT NULL,
    reviewed_by BIGINT UNSIGNED NULL,
    reviewed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_payment_complaints_payment (payment_id),
    KEY idx_payment_complaints_status (status),
    CONSTRAINT fk_payment_complaints_payment
        FOREIGN KEY (payment_id) REFERENCES payments (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_payment_complaints_reviewer
        FOREIGN KEY (reviewed_by) REFERENCES users (id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT chk_payment_complaints_refund CHECK (requested_refund >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE generated_reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    generated_by BIGINT UNSIGNED NOT NULL,
    report_type VARCHAR(80) NOT NULL,
    user_type VARCHAR(40) NOT NULL,
    date_from DATE NOT NULL,
    date_to DATE NOT NULL,
    sections JSON NOT NULL,
    format ENUM('PDF', 'Excel', 'CSV') NOT NULL,
    send_to VARCHAR(190) NOT NULL,
    file_path VARCHAR(255) NULL,
    status ENUM('generated', 'failed') NOT NULL DEFAULT 'generated',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_generated_reports_creator (generated_by),
    CONSTRAINT fk_generated_reports_creator
        FOREIGN KEY (generated_by) REFERENCES users (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT chk_generated_reports_dates CHECK (date_from <= date_to)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE code_sequences (
    prefix VARCHAR(10) PRIMARY KEY,
    next_value INT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO code_sequences (prefix, next_value) VALUES
    ('FRE', 1005),
    ('CLI', 1005),
    ('ORD', 2005),
    ('TXN', 1005),
    ('RP', 105),
    ('DSP', 5);

INSERT INTO departments (id, name, description, status) VALUES
    (1, 'Client Support', 'Handles client account and project support.', 'active'),
    (2, 'Trust & Safety', 'Reviews reports, disputes and policy violations.', 'active'),
    (3, 'Platform Operations', 'Coordinates marketplace operations and staff.', 'active'),
    (4, 'Finance', 'Reviews payment issues and financial reporting.', 'active');

INSERT INTO users (id, username, role, name, email, phone, password, status, created_at) VALUES
    (1, 'ADM-1234', 'admin', 'Ayesha Rahman', 'admin@skillbridge.bd', '01710000001', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-01-05 09:00:00'),
    (2, 'MOD-1234', 'moderator', 'Tanvir Hasan', 'moderator@skillbridge.bd', '01710000002', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-03-01 09:00:00'),
    (3, 'FRE-1001', 'freelancer', 'Rahim Ahmed', 'rahim@example.com', '01712345678', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-01 10:00:00'),
    (4, 'FRE-1002', 'freelancer', 'Nusrat Jahan', 'nusrat@example.com', '01812345678', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-02 10:00:00'),
    (5, 'CLI-1001', 'client', 'Nadia Islam', 'nadia@example.com', '01720000001', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-03 10:00:00'),
    (6, 'CLI-1002', 'client', 'Karim Hossain', 'karim@example.com', '01720000002', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-04 10:00:00'),
    (7, 'FRE-1003', 'freelancer', 'Sadia Rahman', 'sadia@example.com', '01730000003', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-05 10:00:00'),
    (8, 'FRE-1004', 'freelancer', 'Imran Hasan', 'imran@example.com', '01730000004', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-06 10:00:00'),
    (9, 'CLI-1003', 'client', 'Mitu Akter', 'mitu@example.com', '01740000001', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-07 10:00:00'),
    (10, 'CLI-1004', 'client', 'Farhana Yasmin', 'farhana@example.com', '01740000002', '$2y$10$K6W4cTUUzYaLBKSyTX9RX.4xVoWm/O7Yy62Mtr5YLNVyOxVKpfrLC', 'active', '2026-11-08 10:00:00');

INSERT INTO freelancer_profiles (user_id, date_of_birth, professional_title, bio) VALUES
    (3, '1996-05-14', 'Full-Stack Web Developer', 'Builds responsive business websites and web applications.'),
    (4, '1998-09-21', 'UI/UX and Graphic Designer', 'Creates brand identities, interfaces and social media visuals.'),
    (7, '1997-03-02', 'Content Writer and Digital Marketer', 'Writes web content and plans local marketing campaigns.'),
    (8, '1995-12-11', 'Video Editor and Motion Designer', 'Produces short product videos and motion graphics.');

INSERT INTO client_profiles (user_id, company_name) VALUES
    (5, 'Dhaka Threads'),
    (6, 'Meghna Kitchen'),
    (9, 'Jui Organics'),
    (10, 'Chattogram Traders');

INSERT INTO staff (user_id, full_name, email, phone, staff_role, department_id, employment_type, start_date, salary, status, created_by) VALUES
    (1, 'Ayesha Rahman', 'admin@skillbridge.bd', '01710000001', 'Platform Admin', 3, 'full-time', '2026-01-05', 85000.00, 'active', NULL),
    (2, 'Tanvir Hasan', 'moderator@skillbridge.bd', '01710000002', 'Trust & Safety Moderator', 2, 'full-time', '2026-03-01', 60000.00, 'active', 1),
    (NULL, 'Farzana Akter', 'farzana@skillbridge.bd', '01710000003', 'Finance Assistant', 4, 'full-time', '2026-02-01', 45000.00, 'active', 1);

INSERT INTO user_permissions (user_id, permission) VALUES
    (1, 'Freelancers'),
    (1, 'Clients'),
    (1, 'Projects'),
    (1, 'Payments'),
    (1, 'Disputes'),
    (1, 'Reports'),
    (2, 'Disputes'),
    (2, 'Payments'),
    (2, 'Reports');

INSERT INTO skills (id, name) VALUES
    (1, 'HTML/CSS'),
    (2, 'JavaScript'),
    (3, 'Figma'),
    (4, 'UI/UX Design'),
    (5, 'Photoshop'),
    (6, 'SEO'),
    (7, 'Content Writing'),
    (8, 'React'),
    (9, 'Node.js'),
    (10, 'Video & Animation'),
    (11, 'PHP'),
    (12, 'MySQL');

INSERT INTO categories (id, code, name, lead_name, description, min_budget, max_budget, status, created_by) VALUES
    (1, 'WEB-01', 'Web Development', 'Ayesha Rahman', 'Responsive websites, dashboards and web applications for local businesses.', 5000.00, 50000.00, 'open', 1),
    (2, 'UIUX-01', 'UI/UX Design', 'Nusrat Jahan', 'User interfaces, prototypes and mobile-first product experiences.', 3000.00, 30000.00, 'open', 1),
    (3, 'GRAPH-01', 'Graphic Design', 'Nusrat Jahan', 'Brand identities, social media graphics and print-ready visual assets.', 2000.00, 20000.00, 'open', 1),
    (4, 'MKT-01', 'Digital Marketing', 'Sadia Rahman', 'SEO, content planning and social media launch campaigns.', 3000.00, 25000.00, 'open', 1),
    (5, 'VIDEO-01', 'Video & Animation', 'Imran Hasan', 'Product videos, explainers and motion graphics for online promotion.', 4000.00, 30000.00, 'open', 1);

INSERT INTO category_skills (category_id, skill_id) VALUES
    (1, 1), (1, 2), (1, 8), (1, 9), (1, 11), (1, 12),
    (2, 3), (2, 4),
    (3, 3), (3, 5),
    (4, 5), (4, 6), (4, 7),
    (5, 5), (5, 10);

INSERT INTO projects (id, client_id, category_id, title, description, min_budget, max_budget, deadline, experience_level, status, created_at) VALUES
    (1, 5, 2, 'E-Commerce UI Redesign', 'Redesign a mobile-first storefront for a Dhaka fashion retailer with product listing and checkout screens.', 5000.00, 15000.00, '2027-01-20', 'intermediate', 'open', '2026-11-05 09:00:00'),
    (2, 6, 1, 'Restaurant Website and Online Menu', 'Build a responsive site for a family restaurant in Chattogram with an online menu and contact form.', 10000.00, 25000.00, '2027-01-28', 'intermediate', 'open', '2026-11-06 09:00:00'),
    (3, 9, 4, 'Social Media Launch Campaign', 'Create a month of launch content for a local skincare brand across Facebook and Instagram.', 4000.00, 12000.00, '2027-02-02', 'entry', 'open', '2026-11-07 09:00:00'),
    (4, 10, 1, 'Inventory Dashboard for a Small Business', 'Develop a simple dashboard with stock alerts, product entry and sales summaries for a local trader.', 15000.00, 35000.00, '2027-02-10', 'expert', 'open', '2026-11-08 09:00:00'),
    (5, 5, 2, 'Bengali Learning App Prototype', 'Design a friendly mobile learning app prototype for children with lessons and progress screens.', 8000.00, 22000.00, '2027-02-15', 'intermediate', 'open', '2026-11-09 09:00:00'),
    (6, 6, 5, 'Short Product Video and Motion Graphics', 'Edit a 45-second product explainer for a local electronics shop with captions and simple motion graphics.', 6000.00, 18000.00, '2027-01-25', 'intermediate', 'open', '2026-11-10 09:00:00');

INSERT INTO project_skills (project_id, skill_id) VALUES
    (1, 3), (1, 4),
    (2, 1), (2, 2),
    (3, 5), (3, 6),
    (4, 8), (4, 9),
    (5, 3), (5, 4),
    (6, 5), (6, 10);

INSERT INTO services (id, freelancer_id, category_id, title, description, price, delivery_days, revisions, status, created_at) VALUES
    (1, 3, 1, 'Responsive Business Website', 'A clean, mobile-friendly business website with up to five pages and basic contact form integration.', 7500.00, 7, 3, 'published', '2026-11-11 09:00:00'),
    (2, 4, 3, 'Modern Brand and Social Media Kit', 'A coordinated visual identity with a logo concept, colour palette and six editable social media templates.', 5000.00, 5, 2, 'published', '2026-11-11 10:00:00'),
    (3, 7, 4, 'SEO Content Package', 'Four researched blog articles with meta descriptions and internal linking suggestions for a small business.', 6000.00, 6, 2, 'published', '2026-11-11 11:00:00'),
    (4, 8, 5, 'Product Explainer Video', 'A short edited product video with captions, background music and simple motion graphics.', 9000.00, 8, 2, 'published', '2026-11-11 12:00:00');

INSERT INTO service_skills (service_id, skill_id) VALUES
    (1, 1), (1, 2), (1, 11),
    (2, 3), (2, 5),
    (3, 6), (3, 7),
    (4, 5), (4, 10);

INSERT INTO proposals (id, project_id, freelancer_id, cover_letter, proposed_price, delivery_days, portfolio_url, additional_info, status, created_at) VALUES
    (1, 1, 4, 'I have designed several mobile storefronts and would start with a quick review of your product listing and checkout flow before preparing the layout.', 9500.00, 7, 'https://example.com/portfolio/nusrat', 'Includes two design revisions and a clickable prototype.', 'submitted', '2026-11-10 09:00:00'),
    (2, 4, 3, 'I can build the inventory dashboard with stock alerts, product management and a sales summary view using a responsive interface.', 24000.00, 12, 'https://example.com/portfolio/rahim', 'Includes administrator training notes.', 'shortlisted', '2026-11-12 10:00:00');

INSERT INTO orders (id, order_code, client_id, freelancer_id, project_id, service_id, proposal_id, agreed_price, delivery_deadline, agreement_accepted, status, created_at) VALUES
    (1, 'ORD-2001', 5, 3, 4, NULL, 2, 24000.00, '2027-02-10', 1, 'active', '2026-11-15 09:00:00'),
    (2, 'ORD-2002', 6, 4, NULL, 2, NULL, 5000.00, '2027-01-30', 1, 'active', '2026-11-16 09:00:00'),
    (3, 'ORD-2003', 9, 7, NULL, 3, NULL, 6000.00, '2027-02-05', 1, 'active', '2026-11-17 09:00:00'),
    (4, 'ORD-2004', 10, 8, NULL, 4, NULL, 9000.00, '2027-02-08', 1, 'active', '2026-11-18 09:00:00');

INSERT INTO payments (id, payment_code, order_id, client_id, amount, method, mobile_last4, card_last4, provider_reference, status, paid_at, created_at) VALUES
    (1, 'TXN-1001', 1, 5, 1500.00, 'bkash', '5678', NULL, 'SIM-1001', 'completed', '2026-11-15 09:30:00', '2026-11-15 09:29:00'),
    (2, 'TXN-1002', 2, 6, 2000.00, 'nagad', '5678', NULL, 'SIM-1002', 'completed', '2026-11-16 09:30:00', '2026-11-16 09:29:00'),
    (3, 'TXN-1003', 3, 9, 800.00, 'rocket', '5678', NULL, 'SIM-1003', 'pending', NULL, '2026-11-17 09:29:00'),
    (4, 'TXN-1004', 4, 10, 1200.00, 'card', NULL, '4242', 'SIM-1004', 'failed', NULL, '2026-11-18 09:29:00');

INSERT INTO payment_complaints (id, payment_id, requested_refund, status, created_at) VALUES
    (1, 1, 1500.00, 'pending', '2026-11-19 09:00:00'),
    (2, 2, 500.00, 'pending', '2026-11-19 09:10:00'),
    (3, 3, 800.00, 'pending', '2026-11-19 09:20:00'),
    (4, 4, 1200.00, 'pending', '2026-11-19 09:30:00');

INSERT INTO content_reports (id, report_code, reporter_id, reported_user_id, category, description, evidence_url, status, created_at) VALUES
    (1, 'RP-101', 5, 4, 'Fake profile', 'The profile picture and name appear to be copied from another designer account.', 'https://example.com/evidence/101', 'pending', '2026-11-20 09:00:00'),
    (2, 'RP-102', 6, 8, 'Harassment', 'Sent rude messages after a project discussion was cancelled.', 'https://example.com/evidence/102', 'pending', '2026-11-20 09:10:00'),
    (3, 'RP-103', 7, 9, 'Scam', 'Asked to move payment outside the platform before starting the work.', NULL, 'pending', '2026-11-20 09:20:00'),
    (4, 'RP-104', 3, 10, 'Inappropriate content', 'A product image used in a brief was not suitable for the marketplace.', 'https://example.com/evidence/104', 'pending', '2026-11-20 09:30:00');

INSERT INTO disputes (id, dispute_code, order_id, category, description, evidence_url, status, created_at) VALUES
    (1, 'DSP-001', 1, 'Late Delivery', 'The work arrived one week after the agreed delivery date.', 'https://example.com/chat/2001', 'pending', '2026-11-21 09:00:00'),
    (2, 'DSP-002', 2, 'Work Quality', 'The logo concept does not match the design brief.', 'https://example.com/files/2002', 'pending', '2026-11-21 09:10:00'),
    (3, 'DSP-003', 3, 'Incomplete Work', 'Only part of the agreed content package was delivered.', NULL, 'pending', '2026-11-21 09:20:00'),
    (4, 'DSP-004', 4, 'Communication Problem', 'The freelancer has not replied about the video edits for two weeks.', 'https://example.com/chat/2004', 'pending', '2026-11-21 09:30:00');
