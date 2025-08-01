CREATE TABLE `students` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `father_name` VARCHAR(255) NOT NULL,
    `dob` DATE NOT NULL,
    `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
    `contact` VARCHAR(15) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `address` TEXT NOT NULL,
    `class` VARCHAR(50) NOT NULL,
    `previous_school` VARCHAR(255) NOT NULL,
    `marks` DECIMAL(5, 2) NOT NULL,
    `course` VARCHAR(100) NOT NULL,
    `emergency_contact` VARCHAR(255) NOT NULL,
    `emergency_contact_number` VARCHAR(15) NOT NULL,
    `photo` VARCHAR(255) NOT NULL,
    `marksheet` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
