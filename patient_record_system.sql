CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mrn VARCHAR(20) UNIQUE NOT NULL,      -- Medical Record Number
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    email VARCHAR(100),
    insurance_provider VARCHAR(100),      -- Captured during registration 
    encrypted_data TEXT,                  -- Stores sensitive info (AES-256) [cite: 22]
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Prescriptions Table (Core Module: E-Prescribing )
CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    medication_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    instructions TEXT,
    pharmacy_destination VARCHAR(100),    -- For sending orders to pharmacies 
    prescribed_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

-- 3. Lab Results Table (Core Module: Lab Integration )
CREATE TABLE lab_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    test_type VARCHAR(100) NOT NULL,      -- e.g., Blood Work, Imaging
    result_summary TEXT,
    image_path VARCHAR(255),              -- For unstructured data like medical images [cite: 16]
    test_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);

-- 4. Audit Logs (Security: Audit Logs )
-- Records every person who views or edits a file.
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,                          -- The staff member accessing the record
    action_type VARCHAR(50),              -- e.g., "VIEW_DASHBOARD", "CREATE_RX"
    details TEXT,
    ip_address VARCHAR(45),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);