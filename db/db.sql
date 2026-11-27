
CREATE DATABASE IF NOT EXISTS bookstoredb;
USE bookstoredb;


CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    genre VARCHAR(100),
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
);


INSERT INTO books (title, author, genre, description, price, image) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 'A novel set in the Roaring Twenties.', 10.99, 'images/book1.jpg'),
('1984', 'George Orwell', 'Dystopian', 'A dystopian social science fiction novel about surveillance and control.', 12.50, 'images/book2.jpg'),
('To Kill a Mockingbird', 'Harper Lee', 'Classic', 'A novel about racial injustice in the Deep South.', 9.99, 'images/book3.jpg');
