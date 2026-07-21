<?php
function addProduct($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $name  = trim(mysqli_real_escape_string($conn, $data['name']));
    $price = (int)$data['price'];
    $stock = (int)$data['stock'];
    $image = trim(mysqli_real_escape_string($conn, $data['image']));
    $description = trim(mysqli_real_escape_string($conn, $data['description']));

    if (strlen($name) < 3) { echo json_encode(["success"=>false,"message"=>"Name must be at least 3 characters"]); return; }
    if ($price <= 0) { echo json_encode(["success"=>false,"message"=>"Price must be greater than 0"]); return; }
    if ($stock < 0) { echo json_encode(["success"=>false,"message"=>"Stock must be 0 or more"]); return; }
    if (!preg_match('/^https?:\/\/.*\.(png|jpg|jpeg|gif)$/i', $image)) { echo json_encode(["success"=>false,"message"=>"Invalid image URL"]); return; }
    if (strlen($description) < 10) { echo json_encode(["success"=>false,"message"=>"Description must be at least 10 characters"]); return; }

    $sql = "INSERT INTO products (name, price, stock, image, description) VALUES ('$name', $price, $stock, '$image', '$description')";
    if (mysqli_query($conn, $sql)) {
        $id = mysqli_insert_id($conn);
        $product = ["id"=>$id,"name"=>$name,"price"=>$price,"stock"=>$stock,"image"=>$image,"description"=>$description];
        echo json_encode(["success"=>true,"message"=>"Product added successfully","data"=>$product]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Failed to add product","error"=>mysqli_error($conn)]);
    }
}


function editProduct($conn, $id) {
    $data = json_decode(file_get_contents("php://input"), true);
    $name  = trim(mysqli_real_escape_string($conn, $data['name']));
    $price = (int)$data['price'];
    $stock = (int)$data['stock'];
    $image = trim(mysqli_real_escape_string($conn, $data['image']));
    $description = trim(mysqli_real_escape_string($conn, $data['description']));

    if (strlen($name) < 3) { echo json_encode(["success"=>false,"message"=>"Name must be at least 3 characters"]); return; }
    if ($price <= 0) { echo json_encode(["success"=>false,"message"=>"Price must be greater than 0"]); return; }
    if ($stock < 0) { echo json_encode(["success"=>false,"message"=>"Stock must be 0 or more"]); return; }
    if (!preg_match('/^https?:\/\/.*\.(png|jpg|jpeg|gif)$/i', $image)) { echo json_encode(["success"=>false,"message"=>"Invalid image URL"]); return; }
    if (strlen($description) < 10) { echo json_encode(["success"=>false,"message"=>"Description must be at least 10 characters"]); return; }

    $sql = "UPDATE products SET name='$name', price=$price, stock=$stock, image='$image', description='$description' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $product = ["id"=>$id,"name"=>$name,"price"=>$price,"stock"=>$stock,"image"=>$image,"description"=>$description];
        echo json_encode(["success"=>true,"message"=>"Product updated successfully","data"=>$product]);
    } else {
        echo json_encode(["success"=>false,"message"=>"Failed to update product","error"=>mysqli_error($conn)]);
    }
}



function deleteProduct($conn, $id) {
    $sql = "DELETE FROM products WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            "success" => true,
            "message" => "Product deleted successfully"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => mysqli_error($conn),
            "message" => "Failed to delete product"
        ]);
    }
}

function listProducts($conn) {
    $page = $_GET['page'] ?? 1;
    $limit = $_GET['limit'] ?? 10;
    $offset = ($page - 1) * $limit;

    $result = mysqli_query($conn, "SELECT * FROM products LIMIT $limit OFFSET $offset");
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    echo json_encode([
        "success" => true,
        "message" => "Products fetched successfully",
        "data" => $products
    ]);
}

function searchProducts($conn) {
    $q = mysqli_real_escape_string($conn, $_GET['q'] ?? '');
    $result = mysqli_query($conn, "SELECT * FROM products WHERE name LIKE '%$q%'");
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    echo json_encode([
        "success" => true,
        "message" => "Search completed",
        "data" => $products
    ]);
}

