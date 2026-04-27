-- Sample Data for Smart Canteen Database

-- Insert Sample Menu Items
INSERT INTO menu_items (item_name, description, price, category, available, preparation_time) VALUES
('Samosa', 'Crispy potato and pea filling', 20, 'Snacks', TRUE, 5),
('Vada Pav', 'Potato dumpling in spicy batter', 15, 'Snacks', TRUE, 7),
('Spring Rolls', 'Vegetable spring rolls (4 pcs)', 40, 'Snacks', TRUE, 8),
('Paneer Tikka', 'Grilled paneer cubes with masala', 80, 'Appetizers', TRUE, 15),
('Chicken Tikka', 'Marinated chicken pieces, grilled', 100, 'Appetizers', TRUE, 18),
('Biryani (Veg)', 'Fragrant rice with vegetables', 120, 'Main Course', TRUE, 20),
('Biryani (Chicken)', 'Fragrant rice with chicken', 150, 'Main Course', TRUE, 22),
('Dal Makhani', 'Creamy lentil curry', 90, 'Main Course', TRUE, 15),
('Butter Chicken', 'Tender chicken in creamy tomato sauce', 140, 'Main Course', TRUE, 18),
('Chow Mein', 'Stir-fried noodles with vegetables', 70, 'Main Course', TRUE, 12),
('Fried Rice', 'Vegetable or chicken fried rice', 80, 'Main Course', TRUE, 10),
('Chole Bhature', 'Spicy chickpeas with fried bread', 60, 'Main Course', TRUE, 15),
('Idli', 'Steamed rice and lentil cakes (3 pcs)', 40, 'Breakfast', TRUE, 8),
('Dosa', 'Crispy rice pancake with sambar', 50, 'Breakfast', TRUE, 10),
('Upma', 'Savory semolina breakfast', 35, 'Breakfast', TRUE, 7),
('Roti', 'Plain flour bread (2 pcs)', 20, 'Bread', TRUE, 3),
('Paratha', 'Stuffed flatbread (2 pcs)', 30, 'Bread', TRUE, 5),
('Rice', 'Plain steamed rice (1 plate)', 30, 'Rice', TRUE, 10),
('Lassi', 'Yogurt-based drink (250ml)', 30, 'Beverages', TRUE, 2),
('Mango Shake', 'Fresh mango shake (250ml)', 40, 'Beverages', TRUE, 3),
('Coffee', 'Black coffee or with milk', 20, 'Beverages', TRUE, 2),
('Tea', 'Masala chai', 15, 'Beverages', TRUE, 2),
('Gulab Jamun', 'Soft fried balls in sugar syrup', 50, 'Desserts', TRUE, 5),
('Ice Cream', 'Vanilla or chocolate (1 scoop)', 35, 'Desserts', TRUE, 1),
('Kheer', 'Rice pudding with condensed milk', 45, 'Desserts', TRUE, 8),
('Jalebi', 'Spiral sweet (4 pcs)', 40, 'Desserts', TRUE, 5);

-- Insert Sample Students
INSERT INTO students (name, email, phone, password, roll_number, department, semester) VALUES
('Rajesh Kumar', 'rajesh.kumar@college.com', '9876543210', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO', 'CSE001', 'Computer Science', 2),
('Priya Singh', 'priya.singh@college.com', '9876543211', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO', 'CSE002', 'Computer Science', 2),
('Amit Patel', 'amit.patel@college.com', '9876543212', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO', 'ECE001', 'Electronics', 3),
('Neha Sharma', 'neha.sharma@college.com', '9876543213', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO', 'MECH001', 'Mechanical', 2),
('Vikas Gupta', 'vikas.gupta@college.com', '9876543214', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO', 'CIVIL001', 'Civil', 1);

-- Password for all test students: Test@123

-- Insert Sample Admin User
INSERT INTO canteen_admins (name, email, phone, password) VALUES
('Raj Patel', 'admin@canteen.com', '9999999999', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO'),
('Mohan Lal', 'mohan@canteen.com', '9999999998', '$2y$10$NRDlP6kEJzBo8A8X2H9HjejhHvH2vVH2pEbVzYqV0qM1q0O0K0KoO');

-- Password for admins: Admin@123

-- Insert Sample Orders (for testing)
INSERT INTO orders (student_id, total_price, status, order_time, estimated_ready_time, actual_ready_time, payment_status) VALUES
(1, 250.00, 'Completed', NOW() - INTERVAL 2 HOUR, NOW() - INTERVAL 1 HOUR 45 MINUTE, NOW() - INTERVAL 1 HOUR 45 MINUTE, 'Completed'),
(2, 180.50, 'Ready', NOW() - INTERVAL 30 MINUTE, NOW() - INTERVAL 15 MINUTE, NOW() - INTERVAL 15 MINUTE, 'Completed'),
(3, 320.00, 'Preparing', NOW() - INTERVAL 10 MINUTE, NOW() - INTERVAL 5 MINUTE, NULL, 'Completed'),
(1, 150.00, 'Pending', NOW(), NOW() + INTERVAL 15 MINUTE, NULL, 'Pending'),
(4, 95.50, 'Completed', NOW() - INTERVAL 1 HOUR, NOW() - INTERVAL 45 MINUTE, NOW() - INTERVAL 45 MINUTE, 'Completed');

-- Insert Sample Order Items
INSERT INTO order_items (order_id, item_id, quantity, price) VALUES
(1, 10, 2, 70.00),  -- Chow Mein x2
(1, 20, 1, 30.00),  -- Mango Shake
(1, 23, 1, 50.00),  -- Gulab Jamun
(2, 6, 1, 120.00),  -- Veg Biryani
(2, 19, 1, 30.00),  -- Lassi
(2, 24, 1, 35.00),  -- Ice Cream
(3, 8, 1, 140.00),  -- Butter Chicken
(3, 15, 1, 35.00),  -- Upma
(3, 21, 1, 20.00),  -- Coffee
(3, 25, 1, 45.00),  -- Kheer
(4, 9, 1, 100.00),  -- Chicken Tikka
(4, 17, 1, 30.00),  -- Paratha
(4, 20, 1, 20.00),  -- Tea
(5, 1, 2, 40.00),   -- Samosa x2
(5, 3, 1, 40.00),   -- Spring Rolls
(5, 19, 1, 30.00);  -- Lassi

-- Insert Sample Notifications
INSERT INTO notifications (student_id, order_id, message, notification_type, is_read) VALUES
(1, 1, 'Your order #1 has been placed. Estimated ready time: 15 minutes', 'order_placed', TRUE),
(1, 1, 'Your order #1 is now being prepared!', 'order_preparing', TRUE),
(1, 1, 'Your order #1 is ready for pickup!', 'order_ready', TRUE),
(2, 2, 'Your order #2 has been placed. Estimated ready time: 20 minutes', 'order_placed', TRUE),
(2, 2, 'Your order #2 is now being prepared!', 'order_preparing', TRUE),
(2, 2, 'Your order #2 is ready for pickup!', 'order_ready', TRUE),
(3, 3, 'Your order #3 has been placed. Estimated ready time: 22 minutes', 'order_placed', TRUE),
(3, 3, 'Your order #3 is now being prepared!', 'order_preparing', FALSE),
(1, 4, 'Your order #4 has been placed. Estimated ready time: 15 minutes', 'order_placed', FALSE),
(4, 5, 'Your order #5 has been placed. Estimated ready time: 18 minutes', 'order_placed', TRUE);

-- Insert Sample Feedback
INSERT INTO feedback (student_id, order_id, rating, comments) VALUES
(1, 1, 5, 'Excellent food quality and quick service!'),
(2, 2, 4, 'Good taste, could improve on portion size'),
(3, 3, 5, 'Amazing experience, will order again'),
(4, 5, 3, 'Average food, took a bit longer than expected'),
(1, 1, 5, 'Best canteen food in college!');

-- Insert Sample Pre-orders (for scheduling)
INSERT INTO pre_orders (student_id, scheduled_time, status) VALUES
(1, NOW() + INTERVAL 1 DAY + INTERVAL 12 HOUR 30 MINUTE, 'Scheduled'),
(2, NOW() + INTERVAL 2 DAY + INTERVAL 13 HOUR, 'Scheduled'),
(5, NOW() + INTERVAL 1 DAY + INTERVAL 14 HOUR, 'Scheduled');

-- Insert Sample Pre-order Items
INSERT INTO pre_order_items (pre_order_id, item_id, quantity) VALUES
(1, 6, 1),   -- Veg Biryani
(1, 19, 1),  -- Lassi
(2, 8, 1),   -- Butter Chicken
(2, 17, 2),  -- Paratha
(3, 10, 2),  -- Chow Mein
(3, 20, 1);  -- Mango Shake

-- Verify Data Insertion
SELECT COUNT(*) as students FROM students;
SELECT COUNT(*) as admins FROM canteen_admins;
SELECT COUNT(*) as items FROM menu_items;
SELECT COUNT(*) as orders FROM orders;
SELECT COUNT(*) as feedback_count FROM feedback;
