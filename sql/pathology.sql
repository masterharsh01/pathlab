-- PathLab: Pathology Management System (MySQL 8.0)
CREATE DATABASE IF NOT EXISTS pathology;
USE pathology;

CREATE TABLE staff (
  staff_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(80) NOT NULL,
  role ENUM('Admin','Technician','Receptionist') NOT NULL DEFAULT 'Receptionist'
);
CREATE TABLE patient (
  patient_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  gender ENUM('M','F','O') NOT NULL,
  dob DATE NOT NULL,
  phone VARCHAR(15) NOT NULL,
  email VARCHAR(100),
  address VARCHAR(200),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_patient_phone (phone),
  INDEX idx_patient_name (name)
);
CREATE TABLE doctor (
  doctor_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  speciality VARCHAR(60),
  phone VARCHAR(15),
  commission_pct DECIMAL(5,2) NOT NULL DEFAULT 10,
  CHECK (commission_pct BETWEEN 0 AND 50)
);
CREATE TABLE test_category (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
);
CREATE TABLE test (
  test_id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(80) NOT NULL UNIQUE,
  sample_type VARCHAR(30) NOT NULL DEFAULT 'Blood',
  unit VARCHAR(20),
  ref_low DECIMAL(10,2) NULL,
  ref_high DECIMAL(10,2) NULL,
  price DECIMAL(8,2) NOT NULL,
  tat_hours INT NOT NULL DEFAULT 24,
  FOREIGN KEY (category_id) REFERENCES test_category(category_id),
  CHECK (price >= 0),
  CHECK (ref_low IS NULL OR ref_high IS NULL OR ref_low <= ref_high)
);
CREATE TABLE booking (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NULL,
  staff_id INT NOT NULL,
  booking_dt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  home_collection BOOLEAN NOT NULL DEFAULT FALSE,
  status ENUM('Booked','Sample Collected','Completed') NOT NULL DEFAULT 'Booked',
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  discount DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (patient_id) REFERENCES patient(patient_id),
  FOREIGN KEY (doctor_id) REFERENCES doctor(doctor_id),
  FOREIGN KEY (staff_id) REFERENCES staff(staff_id),
  CHECK (discount >= 0),
  INDEX idx_booking_dt (booking_dt)
);
CREATE TABLE booking_test (
  bt_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  test_id INT NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  result_value DECIMAL(10,2) NULL,
  flag ENUM('Pending','Normal','Low','High') NOT NULL DEFAULT 'Pending',
  UNIQUE (booking_id, test_id),
  FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE,
  FOREIGN KEY (test_id) REFERENCES test(test_id)
);
CREATE TABLE payment (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  mode ENUM('Cash','UPI','Card') NOT NULL DEFAULT 'Cash',
  paid_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE,
  CHECK (amount > 0)
);

-- View: bill balance per booking
CREATE VIEW v_bill AS
SELECT b.booking_id, b.patient_id, b.total_amount, b.discount,
       IFNULL(SUM(p.amount),0) AS paid,
       b.total_amount - b.discount - IFNULL(SUM(p.amount),0) AS balance
FROM booking b LEFT JOIN payment p ON p.booking_id = b.booking_id
GROUP BY b.booking_id;

DELIMITER $$
-- Trigger 1: bill total is updated automatically when a test is added
CREATE TRIGGER trg_bt_total AFTER INSERT ON booking_test FOR EACH ROW
BEGIN
  UPDATE booking SET total_amount = total_amount + NEW.price WHERE booking_id = NEW.booking_id;
END$$
-- Trigger 2: result is flagged Low / Normal / High against the reference range
CREATE TRIGGER trg_flag BEFORE UPDATE ON booking_test FOR EACH ROW
BEGIN
  DECLARE lo DECIMAL(10,2); DECLARE hi DECIMAL(10,2);
  IF NEW.result_value IS NOT NULL THEN
    SELECT ref_low, ref_high INTO lo, hi FROM test WHERE test_id = NEW.test_id;
    IF lo IS NOT NULL AND NEW.result_value < lo THEN SET NEW.flag = 'Low';
    ELSEIF hi IS NOT NULL AND NEW.result_value > hi THEN SET NEW.flag = 'High';
    ELSE SET NEW.flag = 'Normal'; END IF;
  END IF;
END$$
-- Trigger 3: booking becomes Completed when every test has a result
CREATE TRIGGER trg_complete AFTER UPDATE ON booking_test FOR EACH ROW
BEGIN
  IF (SELECT COUNT(*) FROM booking_test WHERE booking_id = NEW.booking_id AND flag = 'Pending') = 0 THEN
    UPDATE booking SET status = 'Completed' WHERE booking_id = NEW.booking_id;
  END IF;
END$$
DELIMITER ;

-- Sample data (login: admin / password)
INSERT INTO staff (username,password,full_name,role) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Lab Admin','Admin');
INSERT INTO test_category (name) VALUES ('Haematology'),('Biochemistry'),('Thyroid'),('Lipid Profile');
INSERT INTO test (category_id,name,sample_type,unit,ref_low,ref_high,price,tat_hours) VALUES
(1,'Haemoglobin','Blood','g/dL',12.00,17.00,120,6),
(1,'Total WBC Count','Blood','/cumm',4000,11000,150,6),
(1,'Platelet Count','Blood','lakh/cumm',1.50,4.50,200,6),
(2,'Fasting Blood Sugar','Blood','mg/dL',70,100,80,4),
(2,'Serum Creatinine','Blood','mg/dL',0.60,1.30,180,12),
(3,'TSH','Blood','uIU/mL',0.40,4.20,350,24),
(4,'Total Cholesterol','Blood','mg/dL',0,200,220,12),
(4,'Triglycerides','Blood','mg/dL',0,150,240,12);
INSERT INTO doctor (name,speciality,phone,commission_pct) VALUES
('Dr. A. Sharma','Physician','9999000001',10),('Dr. R. Verma','Endocrinologist','9999000002',15);
INSERT INTO patient (name,gender,dob,phone,email,address) VALUES
('Asha Sharma','F','1995-04-12','9999001001','asha@example.com','Indore'),
('Rahul Jain','M','1988-09-30','9999001002','rahul@example.com','Indore');
