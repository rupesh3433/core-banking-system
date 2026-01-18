DROP DATABASE IF EXISTS core_banking;
CREATE DATABASE core_banking;
USE core_banking;

-- ================= USERS (EMAIL LOGIN) =================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= CUSTOMERS (ONE-TO-ONE WITH USERS) =================
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,

    -- KYC INFORMATION
    full_name VARCHAR(100),
    govt_id VARCHAR(50),
    address TEXT,

    kyc_status ENUM('PENDING','VERIFIED') DEFAULT 'PENDING',
    kyc_verified_at TIMESTAMP NULL,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
);

-- ================= ACCOUNT TYPES =================
CREATE TABLE account_types (
    type_id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(50) NOT NULL UNIQUE,
    interest_rate DECIMAL(5,2) NOT NULL
);

-- ================= ACCOUNTS (ONE PER CUSTOMER) =================
CREATE TABLE accounts (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL UNIQUE,
    type_id INT NOT NULL,
    branch VARCHAR(50) DEFAULT 'Main Branch',
    balance DECIMAL(12,2) DEFAULT 0,
    status ENUM('ACTIVE','SUSPENDED') DEFAULT 'ACTIVE',

    -- TIMESTAMP ORDERING
    RTS TIMESTAMP NULL,
    WTS TIMESTAMP NULL,

    FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id)
        ON DELETE CASCADE,

    FOREIGN KEY (type_id)
        REFERENCES account_types(type_id)
);

-- ================= TRANSACTIONS =================
CREATE TABLE transactions (
    txn_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    txn_type ENUM('DEPOSIT','WITHDRAW','TRANSFER') NOT NULL,
    amount DECIMAL(12,2) NOT NULL CHECK (amount > 0),
    TS TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (account_id)
        REFERENCES accounts(account_id)
        ON DELETE CASCADE
);

-- ================= AUDIT LOG =================
CREATE TABLE audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    action TEXT NOT NULL,
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= TRIGGER: SUSPICIOUS ACTIVITY =================
DELIMITER $$

CREATE TRIGGER suspend_large_txn
AFTER INSERT ON transactions
FOR EACH ROW
BEGIN
    IF NEW.amount > 100000 THEN
        UPDATE accounts
        SET status = 'SUSPENDED'
        WHERE account_id = NEW.account_id;

        INSERT INTO audit_logs(action)
        VALUES (CONCAT('Account ', NEW.account_id, ' suspended due to large transaction'));
    END IF;
END$$

DELIMITER ;

-- ================= PROCEDURE: INTEREST CALCULATION =================
DELIMITER $$

CREATE PROCEDURE calculate_interest(IN acc INT)
BEGIN
    DECLARE rate DECIMAL(5,2);

    SELECT at.interest_rate
    INTO rate
    FROM account_types at
    JOIN accounts a ON at.type_id = a.type_id
    WHERE a.account_id = acc;

    UPDATE accounts
    SET balance = balance + (balance * rate / 100)
    WHERE account_id = acc;
END$$

DELIMITER ;

-- ================= SYSTEM DATA =================
INSERT INTO account_types (type_name, interest_rate)
VALUES
    ('Savings', 4.5),
    ('Current', 0.0);
