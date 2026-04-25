<?php
header("Content-Type: application/json");
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

switch($action) {
    case 'list':
        $keyword = $_GET['keyword'] ?? "";
        $limit = $_GET['limit'] ?? 2;
        $page = $_GET['page'] ?? 1;
        $start = ($page-1)*$limit;

        if($keyword) {
            $stmt = $connect->prepare("SELECT * FROM products WHERE name LIKE :keyword OR description LIKE :keyword LIMIT :start,:limit");
            $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
        } else {
            $stmt = $connect->prepare("SELECT * FROM products LIMIT :start,:limit");
        }
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $countStmt = $keyword ? $connect->prepare("SELECT COUNT(*) FROM products WHERE name LIKE :keyword OR description LIKE :keyword") : $connect->query("SELECT COUNT(*) FROM products");
        if($keyword) $countStmt->execute([':keyword'=>"%$keyword%"]);
        $total = $countStmt->fetchColumn();

        echo json_encode([
            'success'=>true,
            'data'=>$products,
            'total'=>$total,
            'pages'=>ceil($total/$limit)
        ]);
        break;

    case 'create':
        $input = json_decode(file_get_contents("php://input"), true);
        $name = trim($input['name'] ?? '');
        $description = trim($input['description'] ?? '');
        $price = $input['price'] ?? 0;
        $image = trim($input['image'] ?? '');
        $errors = [];

        if(strlen($name) < 5 || strlen($name) > 40) $errors[] = "Tên phải từ 5–40 ký tự.";
        if(strlen($description) > 5000) $errors[] = "Mô tả tối đa 5000 ký tự.";
        if(!is_numeric($price)) $errors[] = "Giá phải là số.";
        if(strlen($image) > 255) $errors[] = "Đường dẫn ảnh tối đa 255 ký tự.";

        if($errors) { echo json_encode(['success'=>false,'errors'=>$errors]); exit; }

        $stmt = $connect->prepare("INSERT INTO products (name,description,price,image) VALUES (:n,:d,:p,:i)");
        $stmt->execute([':n'=>$name,':d'=>$description,':p'=>$price,':i'=>$image]);
        echo json_encode(['success'=>true,'id'=>$connect->lastInsertId()]);
        break;

    case 'update':
        $id = $_GET['id'] ?? 0;
        $input = json_decode(file_get_contents("php://input"), true);
        $name = trim($input['name'] ?? '');
        $description = trim($input['description'] ?? '');
        $price = $input['price'] ?? 0;
        $image = trim($input['image'] ?? '');
        $errors = [];

        if(strlen($name) < 5 || strlen($name) > 40) $errors[] = "Tên phải từ 5–40 ký tự.";
        if(strlen($description) > 5000) $errors[] = "Mô tả tối đa 5000 ký tự.";
        if(!is_numeric($price)) $errors[] = "Giá phải là số.";
        if(strlen($image) > 255) $errors[] = "Đường dẫn ảnh tối đa 255 ký tự.";

        if($errors) { echo json_encode(['success'=>false,'errors'=>$errors]); exit; }

        $stmt = $connect->prepare("UPDATE products SET name=:n,description=:d,price=:p,image=:i WHERE id=:id");
        $stmt->execute([':n'=>$name,':d'=>$description,':p'=>$price,':i'=>$image,':id'=>$id]);
        echo json_encode(['success'=>true]);
        break;

    default:
        echo json_encode(['success'=>false,'message'=>'Invalid action']);
}
