-- KIMBUSA Database Schema
-- MySQL Database

-- Create database
CREATE DATABASE IF NOT EXISTS kimbusa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kimbusa;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    year_of_study INT NOT NULL,
    district VARCHAR(100) NOT NULL,
    membership_status ENUM('pending', 'active', 'inactive', 'expired') DEFAULT 'pending',
    membership_type ENUM('regular', 'executive', 'alumni') DEFAULT 'regular',
    role ENUM('member', 'executive', 'admin') DEFAULT 'member',
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT '',
    date_joined DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_student_id (student_id),
    INDEX idx_membership_status (membership_status),
    INDEX idx_role (role)
);

-- Events table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    time VARCHAR(10) NOT NULL,
    location VARCHAR(255) NOT NULL,
    event_type ENUM('meeting', 'social', 'academic', 'cultural', 'sports', 'workshop', 'fundraiser', 'other') NOT NULL,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    organizer_id INT NOT NULL,
    max_attendees INT DEFAULT 0,
    registration_deadline DATETIME NOT NULL,
    images JSON,
    tags JSON,
    requirements JSON,
    agenda JSON,
    is_recurring BOOLEAN DEFAULT FALSE,
    recurring_pattern ENUM('weekly', 'monthly', 'yearly'),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_date (date),
    INDEX idx_status (status),
    INDEX idx_event_type (event_type),
    INDEX idx_organizer (organizer_id)
);

-- Event Attendees table
CREATE TABLE event_attendees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    registered_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (event_id, user_id),
    INDEX idx_event (event_id),
    INDEX idx_user (user_id)
);

-- Leadership table
CREATE TABLE leadership (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position VARCHAR(100) NOT NULL,
    user_id INT NOT NULL,
    term_start DATE NOT NULL,
    term_end DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    responsibilities JSON,
    achievements JSON,
    contact_info JSON,
    profile_image VARCHAR(255) DEFAULT '',
    bio TEXT,
    department ENUM('Executive', 'Academic', 'Welfare', 'Sports', 'Cultural', 'IT', 'Public Relations', 'Finance'),
    voting_record JSON,
    reports JSON,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_position (position),
    INDEX idx_user (user_id),
    INDEX idx_department (department),
    INDEX idx_term_dates (term_start, term_end)
);

-- Contact Messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    reason ENUM('general', 'membership', 'complaint', 'suggestion', 'partnership', 'other') NOT NULL,
    status ENUM('pending', 'read', 'replied') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Newsletter Subscriptions table
CREATE TABLE newsletter_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(100),
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Constitution Chapters table (for future use)
CREATE TABLE constitution_chapters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    order_index INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_order (order_index)
);

-- Constitution Amendments table
CREATE TABLE constitution_amendments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chapter_id INT,
    section_id INT,
    proposed_amendment TEXT NOT NULL,
    justification TEXT NOT NULL,
    proposed_by INT NOT NULL,
    proposed_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'under_review', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (chapter_id) REFERENCES constitution_chapters(id),
    FOREIGN KEY (proposed_by) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_proposed_by (proposed_by)
);

-- Insert sample constitution data
INSERT INTO constitution_chapters (title, content, order_index) VALUES
('Name and Objectives', 'The association shall be known as Kigezi Mbarara University Students Association, hereinafter referred to as KIMBUSA. The objectives of KIMBUSA shall be: 1. To promote unity among students of Kigezi origin at MUST. 2. To preserve and promote Kigezi culture. 3. To support academic excellence among members. 4. To provide welfare support to members. 5. To foster development initiatives in Kigezi region.', 1),
('Membership', 'Membership shall be open to all students of Kigezi origin studying at Mbarara University of Science and Technology, regardless of their program of study or year of study. All eligible students shall register with association by providing proof of origin and student status. Registration shall be renewed annually.', 2),
('Leadership Structure', 'The association shall be led by an Executive Committee consisting of: Chairperson, Vice Chairperson, Secretary, Assistant Secretary, Treasurer, and Assistant Treasurer. The association shall have representatives for: Academic Affairs, Welfare, Sports, Culture, IT, and Public Relations.', 3),
('Meetings', 'General meetings shall be held at least once per semester. Special meetings may be called by Executive Committee or upon written request by at least 20% of members. The Executive Committee shall meet at least once per month to discuss association affairs and plan activities.', 4),
('Finances', 'Annual membership dues shall be determined by Executive Committee and approved by General Assembly. Dues shall be paid at the beginning of each academic year. The Treasurer shall be responsible for managing association finances. All expenditures above UGX 50,000 shall require approval by Executive Committee.', 5),
('Disciplinary Measures', 'Any member found guilty of misconduct, including but not limited to: bringing the association into disrepute, financial mismanagement, or violation of constitution, shall face disciplinary action. A disciplinary committee shall be formed to investigate and recommend appropriate action for cases of misconduct.', 6),
('Amendments', 'This constitution may be amended by a two-thirds majority vote at a General Assembly meeting, provided that proposed amendments have been circulated to all members at least 14 days prior to meeting.', 7);

-- Insert admin user (password: admin123)
INSERT INTO users (first_name, last_name, email, phone, student_id, course, year_of_study, district, membership_status, role, password, is_active) VALUES
('Admin', 'User', 'admin@kimbusa.org', '+256123456789', 'ADMIN001', 'Computer Science', 4, 'Kampala', 'active', 'admin', '$2y$10$abcdefghijklmnopqrstuvwx', TRUE);

-- Insert sample executive user (password: executive123)
INSERT INTO users (first_name, last_name, email, phone, student_id, course, year_of_study, district, membership_status, role, password, is_active) VALUES
('Executive', 'User', 'executive@kimbusa.org', '+256123456788', 'EXEC001', 'Business Administration', 3, 'Kabale', 'active', 'executive', '$2y$10$abcdefghijklmnopqrstuv', TRUE);

-- Insert sample member user (password: member123)
INSERT INTO users (first_name, last_name, email, phone, student_id, course, year_of_study, district, membership_status, role, password, is_active) VALUES
('John', 'Doe', 'john@kimbusa.org', '+256123456787', 'STD001', 'Software Engineering', 2, 'Kisoro', 'active', 'member', '$2y$10$abcdefghijklmnopqrstu', TRUE);
