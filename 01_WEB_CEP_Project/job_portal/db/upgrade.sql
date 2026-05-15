
USE job_portal;

--  Applicant Profile columns on users table 
-- I am adding --> these to the existing users table
-- All are NULL by default so existing accounts are not broken

ALTER TABLE users
    ADD COLUMN profile_type     ENUM('student','graduate','professional','other') DEFAULT NULL AFTER role,
    ADD COLUMN university       VARCHAR(150) DEFAULT NULL AFTER profile_type,
    ADD COLUMN degree           VARCHAR(150) DEFAULT NULL AFTER university,
    ADD COLUMN semester         VARCHAR(50)  DEFAULT NULL AFTER degree,
    ADD COLUMN graduation_year  YEAR         DEFAULT NULL AFTER semester,
    ADD COLUMN skills           TEXT         DEFAULT NULL AFTER graduation_year,
    ADD COLUMN experience       TEXT         DEFAULT NULL AFTER skills,
    ADD COLUMN phone            VARCHAR(30)  DEFAULT NULL AFTER experience,
    ADD COLUMN profile_complete TINYINT(1)   DEFAULT 0   AFTER phone;

--  Resume + employer note columns on applications table 
ALTER TABLE applications
    ADD COLUMN resume_path    VARCHAR(255) DEFAULT NULL AFTER cover_note,
    ADD COLUMN employer_note  VARCHAR(500) DEFAULT NULL AFTER resume_path;

-- For  Verify changes

DESCRIBE users;
DESCRIBE applications;
