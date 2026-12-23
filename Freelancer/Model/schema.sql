CREATE DATABASE IF NOT EXISTS skillbridge_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skillbridge_bd;

CREATE TABLE IF NOT EXISTS freelancers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    freelancer_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    freelancer_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    delivery_days INT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (freelancer_id) REFERENCES freelancers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    required_skills VARCHAR(255) DEFAULT '',
    min_budget DECIMAL(10, 2) NOT NULL,
    max_budget DECIMAL(10, 2) NOT NULL,
    deadline DATE NOT NULL,
    status VARCHAR(30) DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    freelancer_id INT NOT NULL,
    cover_letter TEXT NOT NULL,
    proposed_price DECIMAL(10, 2) NOT NULL,
    delivery_days INT NOT NULL,
    portfolio_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_freelancer_project (project_id, freelancer_id),
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (freelancer_id) REFERENCES freelancers(id) ON DELETE CASCADE
);

INSERT INTO projects (title, category, description, required_skills, min_budget, max_budget, deadline)
SELECT 'Build Responsive E-Commerce Website', 'Web Development', 'Need a responsive PHP and MySQL e-commerce site with cart and checkout.', 'PHP, MySQL, CSS', 5000.00, 15000.00, '2026-12-31'
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title = 'Build Responsive E-Commerce Website');

INSERT INTO projects (title, category, description, required_skills, min_budget, max_budget, deadline)
SELECT 'Company Logo & Brand Kit Design', 'Design', 'Modern logo and brand guidelines for a Dhaka-based tech startup.', 'Logo Design, Illustrator, Branding', 2000.00, 6000.00, '2026-12-28'
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title = 'Company Logo & Brand Kit Design');
