USE mediqueue;

INSERT INTO services (name, room, avg_minutes) VALUES 
('General Medicine', 'Room 101', 15),
('Pediatrics', 'Room 102', 20),
('Emergency', 'Room 001', 10);


INSERT INTO users (name, email, password_hash, role) VALUES 
('System Admin', 'admin@mediqueue.com', '$2y$10$e.wXq.f2c1.5o2z3y4x5w6u7v8s9a0b1c2d3e4f5g6h7i8j9k0l1m2', 'admin'),
('Nurse Joy', 'staff@mediqueue.com', '$2y$10$e.wXq.f2c1.5o2z3y4x5w6u7v8s9a0b1c2d3e4f5g6h7i8j9k0l1m2', 'staff'),
('John Doe', 'patient@mediqueue.com', '$2y$10$e.wXq.f2c1.5o2z3y4x5w6u7v8s9a0b1c2d3e4f5g6h7i8j9k0l1m2', 'patient');

INSERT INTO patients (user_id, phone, date_of_birth) VALUES 
(3, '+8801700000000', '1995-05-15');