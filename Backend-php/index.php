<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Authorization, Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require 'config/db.php';
require 'src/AuthController.php';
require 'src/ProductController.php';
require 'vendor/autoload.php';

$uri = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/auth/login' && $method === 'POST') {
    login($conn);
}

if ($uri === '/products' && $method === 'POST') {
    requireAuth();
    addProduct($conn);
}

if (preg_match('#^/products/(\d+)$#', $uri, $matches) && $method === 'PUT') {
    requireAuth();
    editProduct($conn, $matches[1]);
}

if (preg_match('#^/products/(\d+)$#', $uri, $matches) && $method === 'DELETE') {
    requireAuth();
    deleteProduct($conn, $matches[1]);
}

if ($uri === '/products' && $method === 'GET') {
    listProducts($conn);
}

if ($uri === '/products/search' && $method === 'GET') {
    searchProducts($conn);
}
