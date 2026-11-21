USE mediqueue;

INSERT INTO services (name, room, avg_minutes, active) VALUES 
('General Medicine', 'Room 101', 15, 1),
('Pediatrics', 'Room 102', 20, 1),
('Emergency', 'Room 001', 10, 1),
('Dental', 'Room 103', 25, 1);

INSERT INTO users (name, email, password_hash, role) VALUES 
('System Admin', 'admin@mediqueue.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin'),
('Nurse Joy', 'staff@mediqueue.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'staff'),
('John Doe', 'patient@mediqueue.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'patient');

INSERT INTO patients (user_id, phone, date_of_birth) VALUES 
(3, '+8801700000000', '1995-05-15');