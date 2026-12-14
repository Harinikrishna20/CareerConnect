USE career_connect;
START TRANSACTION;

INSERT INTO users (name,email,mobile,password_hash,role)
VALUES ('Demo Recruiter','employer@northstar-demo.test','0000000000','$2y$10$1JBXhRbft/ys/0uV0PlofeOPYEbGKLBqJVrBMyXgXTWPfRw.hI/SO','employer')
ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), name=VALUES(name), mobile=VALUES(mobile), password_hash=VALUES(password_hash), role=VALUES(role);
SET @demo_employer_id=LAST_INSERT_ID();

INSERT INTO users (name,email,mobile,password_hash,role)
VALUES ('Demo Job Seeker','seeker@careerconnect-demo.test','0000000001','$2y$10$1JBXhRbft/ys/0uV0PlofeOPYEbGKLBqJVrBMyXgXTWPfRw.hI/SO','jobseeker')
ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id), name=VALUES(name), mobile=VALUES(mobile), password_hash=VALUES(password_hash), role=VALUES(role);
SET @demo_seeker_user_id=LAST_INSERT_ID();

INSERT INTO companies (name,website,description,address)
SELECT 'Northstar Labs Demo','https://northstar-demo.test','A sample technology company profile for demonstrating employer tools.','Remote-first'
WHERE NOT EXISTS (SELECT 1 FROM companies WHERE name='Northstar Labs Demo');
SET @demo_company_id=(SELECT id FROM companies WHERE name='Northstar Labs Demo' ORDER BY id LIMIT 1);

INSERT INTO job_seekers (user_id,seeker_id,date_of_birth,gender,address,qualification,department,skills,experience_level,work_experience)
VALUES (@demo_seeker_user_id,'JS-DEMO-0001','1998-06-15','Prefer not to say','Remote, United States','Bachelor of Science','Computer Science','PHP, MySQL, JavaScript, HTML, CSS','Experienced','Three years building responsive web applications and database-backed features.')
ON DUPLICATE KEY UPDATE seeker_id=VALUES(seeker_id), qualification=VALUES(qualification), department=VALUES(department), skills=VALUES(skills), experience_level=VALUES(experience_level), work_experience=VALUES(work_experience);
SET @demo_seeker_id=(SELECT id FROM job_seekers WHERE user_id=@demo_seeker_user_id);

INSERT INTO employers (user_id,company_id,designation)
VALUES (@demo_employer_id,@demo_company_id,'Talent Partner')
ON DUPLICATE KEY UPDATE company_id=VALUES(company_id), designation=VALUES(designation);

INSERT INTO jobs (employer_id,title,company_name,description,skills,qualification,experience_level,location,employment_type,salary_range,deadline,status,posted_at)
SELECT @demo_employer_id,'Junior Software Developer','Northstar Labs Demo','Build and improve customer-facing web features with a collaborative product engineering team. Work with modern PHP, MySQL, JavaScript, and accessible UI patterns.','PHP, MySQL, JavaScript, HTML, CSS','Bachelor degree or equivalent practical experience','Experienced','Remote - United States','Full-time','$75,000 - $95,000 per year',CURDATE()+INTERVAL 45 DAY,'Open',NOW()-INTERVAL 1 DAY
WHERE NOT EXISTS (SELECT 1 FROM jobs WHERE employer_id=@demo_employer_id AND title='Junior Software Developer');

INSERT INTO jobs (employer_id,title,company_name,description,skills,qualification,experience_level,location,employment_type,salary_range,deadline,status,posted_at)
SELECT @demo_employer_id,'Product Designer','Northstar Labs Demo','Shape clear, thoughtful product experiences from early concepts through polished interfaces. Partner with engineering and research to make complex workflows easier to use.','Figma, prototyping, design systems, user research','Portfolio demonstrating product design work','Experienced','Austin, TX - Hybrid','Full-time','$90,000 - $120,000 per year',CURDATE()+INTERVAL 60 DAY,'Open',NOW()-INTERVAL 2 DAY
WHERE NOT EXISTS (SELECT 1 FROM jobs WHERE employer_id=@demo_employer_id AND title='Product Designer');

INSERT INTO jobs (employer_id,title,company_name,description,skills,qualification,experience_level,location,employment_type,salary_range,deadline,status,posted_at)
SELECT @demo_employer_id,'Data Analyst Intern','Northstar Labs Demo','Help the team turn product and customer data into clear insights. Support dashboard updates, data quality checks, and exploratory analysis with guidance from experienced analysts.','SQL, spreadsheets, data visualization, Python','Currently pursuing a degree in analytics, statistics, or a related field','Fresher','Chicago, IL - Hybrid','Internship','$24 - $30 per hour',CURDATE()+INTERVAL 30 DAY,'Open',NOW()-INTERVAL 3 DAY
WHERE NOT EXISTS (SELECT 1 FROM jobs WHERE employer_id=@demo_employer_id AND title='Data Analyst Intern');

SET @demo_job_id=(SELECT id FROM jobs WHERE employer_id=@demo_employer_id AND title='Junior Software Developer' ORDER BY id LIMIT 1);
SET @demo_saved_job_id=(SELECT id FROM jobs WHERE employer_id=@demo_employer_id AND title='Product Designer' ORDER BY id LIMIT 1);

INSERT INTO job_applications (reference_number,job_id,job_seeker_id,applicant_name,email,mobile,qualification,skills,work_experience,resume_path,cover_letter,status,applied_at)
SELECT 'APP-DEMO-0001',@demo_job_id,@demo_seeker_id,'Demo Job Seeker','seeker@careerconnect-demo.test','0000000001','Bachelor of Science','PHP, MySQL, JavaScript, HTML, CSS','Three years building responsive web applications and database-backed features.',NULL,'This sample application demonstrates application tracking for the demo job seeker.','Under Review',NOW()-INTERVAL 2 DAY
WHERE NOT EXISTS (SELECT 1 FROM job_applications WHERE job_id=@demo_job_id AND job_seeker_id=@demo_seeker_id);

INSERT INTO saved_jobs (job_seeker_id,job_id)
SELECT @demo_seeker_id,@demo_saved_job_id
WHERE NOT EXISTS (SELECT 1 FROM saved_jobs WHERE job_seeker_id=@demo_seeker_id AND job_id=@demo_saved_job_id);

COMMIT;
