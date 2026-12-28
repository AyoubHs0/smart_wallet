USE smart_wallet;

CREATE table users(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    full_name VARCHAR(100) NOT null,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    user_id INT NOT NULL,

    FOREIGN KEY (user_id) REFERENCES users(id)
    on delete CASCADE
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT,
    type ENUM('revenu', 'depense') NOT NULL,
    transaction_date DATE NOT NULL,
    category_id INT,
    user_id INT NOT NULL,

    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
    on delete CASCADE
);