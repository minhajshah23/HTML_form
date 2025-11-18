<?php
// db.php - single place for DB credentials
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';     // default XAMPP root has no password
$DB_NAME = 'student_form';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);

// check connection
if ($mysqli->connect_error) {
    die('DB connect error: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// create database if not exists
$mysqli->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db($DB_NAME);

// create table if not exists
$create = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    roll VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    hobby VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";
$mysqli->query($create);
