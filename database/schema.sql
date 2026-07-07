-- ============================================================
-- Library Management System - Database Schema
-- Engine: MySQL 5.7+ / MariaDB 10.2+
-- ============================================================

CREATE DATABASE IF NOT EXISTS library_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE library_management;

-- ------------------------------------------------------------
-- Admin users (staff who log in to manage the library)
-- ------------------------------------------------------------
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(100) NOT NULL,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Book categories
-- ------------------------------------------------------------
CREATE TABLE categories (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Books
-- ------------------------------------------------------------
CREATE TABLE books (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  title             VARCHAR(200) NOT NULL,
  author            VARCHAR(150) NOT NULL,
  isbn              VARCHAR(30)  NOT NULL UNIQUE,
  category_id       INT NULL,
  total_copies      INT NOT NULL DEFAULT 1,
  available_copies  INT NOT NULL DEFAULT 1,
  shelf_location    VARCHAR(50) DEFAULT NULL,
  created_at        DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Members (library patrons who borrow books)
-- ------------------------------------------------------------
CREATE TABLE members (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  full_name        VARCHAR(150) NOT NULL,
  email            VARCHAR(150) NOT NULL UNIQUE,
  phone            VARCHAR(30)  DEFAULT NULL,
  address          VARCHAR(255) DEFAULT NULL,
  membership_date  DATE NOT NULL,
  status           ENUM('active','suspended') NOT NULL DEFAULT 'active',
  created_at       DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Transactions (issue / return records)
-- ------------------------------------------------------------
CREATE TABLE transactions (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  book_id      INT NOT NULL,
  member_id    INT NOT NULL,
  issue_date   DATE NOT NULL,
  due_date     DATE NOT NULL,
  return_date  DATE NULL,
  fine_amount  DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  status       ENUM('issued','returned') NOT NULL DEFAULT 'issued',
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Seed data
-- ============================================================

-- Default admin login -> username: admin | password: admin123
-- (change this password immediately after first login)
INSERT INTO users (username, password_hash, full_name) VALUES
('admin', '$2y$12$tyXKRtcbcpH23CQF0ImZbeEfeBsHN/hwKP5Iyz1/t9VIzVcMleyii', 'System Administrator');

INSERT INTO categories (name) VALUES
('Fiction'), ('Non-Fiction'), ('Science & Technology'), ('Biography'), ('Children');

INSERT INTO books (title, author, isbn, category_id, total_copies, available_copies, shelf_location) VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 3, 4, 4, 'A1'),
('The Pragmatic Programmer', 'Andrew Hunt & David Thomas', '9780135957059', 3, 3, 3, 'A2'),
('Sapiens', 'Yuval Noah Harari', '9780062316097', 2, 5, 5, 'B1'),
('Long Walk to Freedom', 'Nelson Mandela', '9780316548182', 4, 2, 2, 'C1'),
('The Hobbit', 'J.R.R. Tolkien', '9780547928227', 1, 6, 6, 'D1'),
('Charlotte''s Web', 'E.B. White', '9780064400558', 5, 4, 4, 'E1');

INSERT INTO members (full_name, email, phone, address, membership_date, status) VALUES
('Thandiwe Nkosi', 'thandiwe.nkosi@example.com', '0821234567', '12 Long St, Cape Town', '2025-01-15', 'active'),
('Rajesh Kumar', 'rajesh.kumar@example.com', '0839876543', '45 Church St, Pathankot', '2025-03-02', 'active'),
('Amahle Dlamini', 'amahle.dlamini@example.com', '0715551234', '8 Main Rd, Johannesburg', '2025-05-20', 'active');

-- One sample issued transaction so the dashboard/reports are not empty on first run
INSERT INTO transactions (book_id, member_id, issue_date, due_date, status) VALUES
(1, 1, CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 6 DAY, 'issued');

UPDATE books SET available_copies = available_copies - 1 WHERE id = 1;
