CREATE DATABASE IF NOT EXISTS career_connect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE career_connect;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) UNIQUE NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('jobseeker','employer') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE job_seekers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  seeker_id VARCHAR(30) NOT NULL UNIQUE,
  date_of_birth DATE,
  gender VARCHAR(30),
  address TEXT,
  qualification VARCHAR(180),
  department VARCHAR(180),
  skills TEXT,
  experience_level ENUM('Fresher','Experienced') DEFAULT 'Fresher',
  work_experience TEXT,
  resume_path VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE employers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  company_id INT UNSIGNED,
  designation VARCHAR(120),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE companies (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  website VARCHAR(255),
  logo_path VARCHAR(255),
  description TEXT,
  address VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

ALTER TABLE employers ADD CONSTRAINT fk_employer_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL;

CREATE TABLE jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  employer_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  company_name VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  skills TEXT,
  qualification VARCHAR(180),
  experience_level VARCHAR(30),
  location VARCHAR(180),
  employment_type ENUM('Full-time','Part-time','Internship') NOT NULL,
  salary_range VARCHAR(100),
  deadline DATE NOT NULL,
  status ENUM('Open','Closed') DEFAULT 'Open',
  posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE resumes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_seeker_id INT UNSIGNED NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_seeker_id) REFERENCES job_seekers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE job_applications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_number VARCHAR(30) NOT NULL UNIQUE,
  job_id INT UNSIGNED NOT NULL,
  job_seeker_id INT UNSIGNED NOT NULL,
  applicant_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  qualification VARCHAR(180),
  skills TEXT,
  work_experience TEXT,
  resume_path VARCHAR(255),
  cover_letter TEXT,
  status ENUM('Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected','Withdrawn') DEFAULT 'Applied',
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_application (job_id, job_seeker_id),
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (job_seeker_id) REFERENCES job_seekers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE saved_jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  job_seeker_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_saved_job (job_seeker_id, job_id),
  FOREIGN KEY (job_seeker_id) REFERENCES job_seekers(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE interviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  application_id INT UNSIGNED NOT NULL,
  interview_date DATETIME NOT NULL,
  mode ENUM('Online','In-Person','Phone') DEFAULT 'Online',
  location VARCHAR(255),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES job_applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;
