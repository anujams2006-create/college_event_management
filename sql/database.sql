
USE event_management;

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(100),
    phone int,
    branch VARCHAR(50)
);

CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(100)
);

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100),
    description TEXT,
    event_date DATE
);

CREATE TABLE registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    unique student_id INT,
    unique event_id INT
);
DELIMITER $$

CREATE TRIGGER prevent_duplicate_registration
BEFORE INSERT ON registrations
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT * FROM registrations
        WHERE student_id = NEW.student_id
        AND event_id = NEW.event_id
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Already registered for this event';
    END IF;
END$$

DELIMITER ;

