# 6_db.php

# Program 6: MySQL Database Connectivity

## Description
This program demonstrates how PHP connects to a MySQL database and performs basic operations like inserting and displaying records.

## Features
- Connects PHP with MySQL
- Inserts sample student data
- Retrieves and displays records

## Requirements
- XAMPP installed
- Apache and MySQL running

## Database Setup
Open phpMyAdmin and run:

```sql
CREATE DATABASE college;
USE college;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(50)
);
