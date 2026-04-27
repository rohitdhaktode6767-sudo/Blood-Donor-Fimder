-- ============================================================
-- Blood Donor Finder System - Database Setup Script
-- ============================================================
-- Run this SQL file in phpMyAdmin or MySQL CLI to create the
-- database and table required for the project.
-- ============================================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS `blood_donor_system`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

-- Step 2: Select the database
USE `blood_donor_system`;

-- Step 3: Create the donors table
CREATE TABLE IF NOT EXISTS `donors` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `age`         INT(3)       NOT NULL,
  `gender`      VARCHAR(10)  NOT NULL,
  `blood_group` VARCHAR(5)   NOT NULL,
  `phone`       VARCHAR(15)  NOT NULL,
  `email`       VARCHAR(100) NOT NULL,
  `location`    VARCHAR(100) NOT NULL,
  `created_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Step 4: Insert some sample donor data (optional - for testing)
INSERT INTO `donors` (`name`, `age`, `gender`, `blood_group`, `phone`, `email`, `location`) VALUES
('Rahul Sharma',    25, 'Male',   'A+',  '9876543210', 'rahul@example.com',   'Mumbai'),
('Priya Patel',     30, 'Female', 'B+',  '9876543211', 'priya@example.com',   'Delhi'),
('Amit Kumar',      28, 'Male',   'O+',  '9876543212', 'amit@example.com',    'Bangalore'),
('Sneha Reddy',     22, 'Female', 'AB+', '9876543213', 'sneha@example.com',   'Hyderabad'),
('Vikram Singh',    35, 'Male',   'O-',  '9876543214', 'vikram@example.com',  'Chennai'),
('Anjali Desai',    27, 'Female', 'A-',  '9876543215', 'anjali@example.com',  'Pune'),
('Karan Mehta',     31, 'Male',   'B-',  '9876543216', 'karan@example.com',   'Kolkata'),
('Deepika Nair',    24, 'Female', 'AB-', '9876543217', 'deepika@example.com', 'Jaipur');
