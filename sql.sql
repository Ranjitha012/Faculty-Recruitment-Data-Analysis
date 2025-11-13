-- Create Database --
CREATE DATABASE college_jobs;

-- Use the database --
USE college_jobs;

-- Users Table --
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'principal') NOT NULL,
    branch VARCHAR(100) NULL
);

-- Jobs Table --
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    branch VARCHAR(100) NOT NULL,
    posted_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id)
);

-- Applications Table --
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    applicant_name VARCHAR(100) NOT NULL,
    applicant_email VARCHAR(100) NOT NULL,
    qualification ENUM('SSLC', '10+2', 'Diploma', 'Engineering Degree', 'M.E', 'MCA', 'MBA', 'M.Com', 'PhD', 'Others') NOT NULL,
    experience ENUM('Fresher', '0-1 Year', '1-2 Years', '2-3 Years', '3-4 Years', '4-5 Years', '5+ Years') NOT NULL,
    mobile_number VARCHAR(15) NOT NULL,
    resume VARCHAR(255),
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_by INT NULL,
    FOREIGN KEY (job_id) REFERENCES jobs(id),
    FOREIGN KEY (reviewed_by) REFERENCES users(id)
);
ALTER TABLE jobs ADD COLUMN qualification VARCHAR(255);
ALTER TABLE jobs ADD COLUMN last_date DATE NOT NULL;
ALTER TABLE users MODIFY role ENUM('admin', 'staff', 'principal', 'applicant') NOT NULL;
