<?php
require 'vendor/autoload.php'; // Composer autoload for MongoDB

use MongoDB\Client;

// Set content type
header('Content-Type: application/json');

// ✅ Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form input
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validate input
    if (empty($name) || empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    try {
        // Connect to MongoDB
        $client = new Client("mongodb://localhost:27017");
        $collection = $client->mydatabase->users;

        // Check if email already exists
        $existing = $collection->findOne(['email' => $email]);
        if ($existing) {
            echo json_encode(['status' => 'error', 'message' => 'User already exists.']);
            exit;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $collection->insertOne([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        echo json_encode(['status' => 'success', 'message' => 'User registered successfully.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }

} else {
    // ❌ Not a POST request — return 405
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Only POST requests are allowed.']);
}
