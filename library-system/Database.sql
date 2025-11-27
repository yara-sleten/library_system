-- انشاء قاعدة بيانات (غيرت اسم القاعدة الى my_library للتجريب الاستعلامات)
CREATE DATABASE  my_library ;

USE my_library;
-- انشاء جدول المؤلفين
CREATE TABLE IF NOT EXISTS authors (
id INT PRIMARY KEY AUTO_INCREMENT,
first_name VARCHAR(100) NOT NULL,
last_name VARCHAR(100) NOT NULL,
age INT NOT NULL,
join_date DATE NOT NULL
);

-- انشاء جدول الفئات
CREATE TABLE IF NOT EXISTS categories (
id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(100) NOT NULL UNIQUE,
description TEXT
);



-- انشاء جدول الكتب
CREATE TABLE IF NOT EXISTS books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    author_id INT NOT NULL,
    category_id INT NOT NULL,
    publish_year YEAR NOT NULL,
    image VARCHAR(255),

    FOREIGN KEY (author_id) REFERENCES authors(id) ,    
    FOREIGN KEY (category_id) REFERENCES categories(id) 
);


