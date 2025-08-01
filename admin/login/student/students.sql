CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    father_name VARCHAR(100),
    mother_name VARCHAR(100),
    dob DATE,
    gender VARCHAR(10),
    mobile VARCHAR(15),
    email VARCHAR(100),
    address TEXT,
    course VARCHAR(100),
    admission_date DATE,
    roll_number VARCHAR(50),  -- ✅ Added this line
    photo VARCHAR(255),
    documents TEXT,
    fee_status VARCHAR(50),
    login_id VARCHAR(50),
    password VARCHAR(100),
    status VARCHAR(20) DEFAULT 'Active'
);
