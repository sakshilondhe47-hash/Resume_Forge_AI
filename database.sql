-- ResumeForge AI Database Schema
-- Initialize this in your MySQL database

CREATE DATABASE IF NOT EXISTS resumeforge_ai;
USE resumeforge_ai;

-- Resumes Table
CREATE TABLE IF NOT EXISTS resumes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(255) NOT NULL DEFAULT 'Untitled Resume',
    template VARCHAR(50) NOT NULL DEFAULT 'corporate',
    data LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_published BOOLEAN DEFAULT FALSE,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Personal Information Table
CREATE TABLE IF NOT EXISTS personal_info (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    full_name VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    linkedin VARCHAR(255),
    github VARCHAR(255),
    portfolio VARCHAR(255),
    website VARCHAR(255),
    address VARCHAR(255),
    photo_path VARCHAR(255),
    professional_summary LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Education Table
CREATE TABLE IF NOT EXISTS education (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    degree VARCHAR(100),
    college VARCHAR(255),
    university VARCHAR(255),
    cgpa VARCHAR(10),
    percentage VARCHAR(10),
    start_year INT,
    end_year INT,
    thesis VARCHAR(255),
    description LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Experience Table
CREATE TABLE IF NOT EXISTS experience (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    company_name VARCHAR(255),
    role VARCHAR(255),
    duration VARCHAR(50),
    start_date DATE,
    end_date DATE,
    responsibilities LONGTEXT,
    achievements LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Skills Table
CREATE TABLE IF NOT EXISTS skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    skill_type VARCHAR(50),
    skill_name VARCHAR(100),
    proficiency VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id),
    INDEX idx_skill_type (skill_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    title VARCHAR(255),
    description LONGTEXT,
    technologies VARCHAR(500),
    github_link VARCHAR(255),
    live_demo_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Publications Table
CREATE TABLE IF NOT EXISTS publications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    authors VARCHAR(500),
    title VARCHAR(500),
    journal VARCHAR(255),
    year INT,
    doi VARCHAR(100),
    publisher VARCHAR(255),
    bibtex LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Certifications Table
CREATE TABLE IF NOT EXISTS certifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    certificate_name VARCHAR(255),
    organization VARCHAR(255),
    year INT,
    credential_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- References Table
CREATE TABLE IF NOT EXISTS references (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    name VARCHAR(255),
    designation VARCHAR(255),
    organization VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Generated PDFs Table
CREATE TABLE IF NOT EXISTS generated_pdfs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resume_id INT NOT NULL,
    file_path VARCHAR(255),
    latex_version LONGTEXT,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE,
    INDEX idx_resume_id (resume_id),
    INDEX idx_generated_at (generated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data
INSERT INTO resumes (title, template, created_at) VALUES
('My First Resume', 'corporate', NOW()),
('ATS Optimized Resume', 'ats', NOW()),
('Academic CV', 'academic', NOW());

-- Create indexes for better performance
CREATE INDEX idx_resumes_template ON resumes(template);
CREATE INDEX idx_resumes_created_at ON resumes(created_at);
CREATE INDEX idx_education_start_year ON education(start_year);
CREATE INDEX idx_experience_start_date ON experience(start_date);

-- Create views for common queries
CREATE VIEW resume_overview AS
SELECT 
    r.id,
    r.title,
    r.template,
    p.full_name,
    p.email,
    COUNT(DISTINCT e.id) as education_count,
    COUNT(DISTINCT ex.id) as experience_count,
    COUNT(DISTINCT s.id) as skills_count,
    r.created_at,
    r.updated_at
FROM resumes r
LEFT JOIN personal_info p ON r.id = p.resume_id
LEFT JOIN education e ON r.id = e.resume_id
LEFT JOIN experience ex ON r.id = ex.resume_id
LEFT JOIN skills s ON r.id = s.resume_id
GROUP BY r.id;

-- Set character set for the database
ALTER DATABASE resumeforge_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Grant privileges (adjust username/password as needed)
-- GRANT ALL PRIVILEGES ON resumeforge_ai.* TO 'resumeforge'@'localhost' IDENTIFIED BY 'secure_password';
-- FLUSH PRIVILEGES;
