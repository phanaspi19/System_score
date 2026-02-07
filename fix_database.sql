-- Add father_name and mother_name columns to students table
ALTER TABLE students ADD COLUMN father_name VARCHAR(100) AFTER parent_id;
ALTER TABLE students ADD COLUMN mother_name VARCHAR(100) AFTER father_name;

-- Add profile_picture column to users table
ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) AFTER password;
