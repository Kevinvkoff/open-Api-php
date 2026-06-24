<?php
// 1. En-têtes HTTP (Headers)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE ");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 2. Inclusion de la connexion
include_once 'config.php';

// 3. Récupération de la méthode HTTP
$method = $_SERVER['REQUEST_METHOD'];

// 4. Traitement des requêtes selon la méthode     
switch($method) {
    
    // ---- READ (Lire les données) ----
    case 'GET':
        if (isset($_GET['id'])) {
            $query = "SELECT * FROM products WHERE id = :id LIMIT 1";
            $stmt = $conn->prepare($query);
            $stmt->execute(['id' => $_GET['id']]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($product ? $product : ["message" => "Produit non trouvé."]);
        } else {
            $query = "SELECT * FROM products";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($products);
        }
        break;

    // ---- CREATE (Ajouter un produit) ----
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['name']) && !empty($data['price'])) {
            $query = "INSERT INTO products (name, price) VALUES (:name, :price)";
            $stmt = $conn->prepare($query);
            if ($stmt->execute(['name' => $data['name'], 'price' => $data['price']])) {
                http_response_code(201);
                echo json_encode(["message" => "Produit créé avec succès."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Données incomplètes."]);
        }
        break;

    // ---- UPDATE (Modifier un produit) ----
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!empty($data['id']) && !empty($data['name']) && !empty($data['price'])) {
            $query = "UPDATE products SET name = :name, price = :price WHERE id = :id";
            $stmt = $conn->prepare($query);
            if ($stmt->execute(['name' => $data['name'], 'price' => $data['price'], 'id' => $data['id']])) {
                echo json_encode(["message" => "Produit mis à jour."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Données ."]);
        }
        break;

    // ---- DELETE (Supprimer un produit) ----
    case 'DELETE':
        if (isset($_GET['id'])) {
            $query = "DELETE FROM products WHERE id = :id";
            $stmt = $conn->prepare($query);
            if ($stmt->execute(['id' => $_GET['id']])) {
                echo json_encode(["message" => "Produit supprimé."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "ID manquant."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Méthode non autorisée."]);
        break;
}
?>