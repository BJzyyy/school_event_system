-- Create the database
CREATE DATABASE IF NOT EXISTS school_event_system;
USE school_event_system;

-- Users table with roles (admin/user)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
  ALTER TABLE users
ADD COLUMN profile_image VARCHAR(255) NOT NULL DEFAULT 'images/default.png';

);

-- Events table (created by admin)
CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  event_date DATE NOT NULL,
  event_time TIME NOT NULL,
  place VARCHAR(255) NOT NULL,
  image VARCHAR(255),   -- store image file name or path
  created_by INT NOT NULL, -- foreign key to users(id)
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Registrations table: records which users joined which events
CREATE TABLE IF NOT EXISTS registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  event_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  UNIQUE KEY unique_registration (user_id, event_id) -- prevent double registration
);
