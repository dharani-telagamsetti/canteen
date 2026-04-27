-- Database Setup Script for Smart Canteen
-- Run this after setting up your MySQL database on Railway/PlanetScale/etc.

-- Create database (if not already created by hosting provider)
CREATE DATABASE IF NOT EXISTS smart_canteen;
USE smart_canteen;

-- Run the schema from schema.sql
SOURCE database/schema.sql;

-- Load sample data (optional, for testing)
SOURCE database/sample_data.sql;

-- Verify setup
SELECT 'Database setup complete!' as status;
SHOW TABLES;