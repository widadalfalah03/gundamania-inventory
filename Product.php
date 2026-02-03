<?php
require_once "Database.php";

class Product {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM gundam");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByPage($sortKey, $order, $limit, $offset) {
        $allowedSort = ['latest', 'name', 'price', 'stock', 'sold'];
        if ($sortKey === 'latest') {
            $sortKey = 'id';
            $order = 'DESC';
        } else {
            $sortKey = in_array($sortKey, $allowedSort) ? $sortKey : 'id';
            $order = ($order === 'desc') ? 'DESC' : 'ASC';
        }

        $stmt = $this->pdo->prepare("SELECT * FROM gundam ORDER BY $sortKey $order LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM gundam WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($data, $file) {
        $imagePath = '';
        if ($file['size'] > 0) {
            $imagePath = 'uploads/' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $imagePath);
        }

        $stmt = $this->pdo->prepare("INSERT INTO gundam (name, sold, stock, price, image) VALUES (:name, :sold, :stock, :price, :image)");
        $stmt->execute([
            ':name' => $data['name'],
            ':sold' => preg_replace('/\D/', '', $data['sold']),
            ':stock' => preg_replace('/\D/', '', $data['stock']),
            ':price' => preg_replace('/\D/', '', $data['price']),
            ':image' => $imagePath
        ]);
    }

    public function update($data, $file) {
        if ($file['size'] > 0) {
            $imagePath = 'uploads/' . basename($file['name']);
            move_uploaded_file($file['tmp_name'], $imagePath);
            $stmt = $this->pdo->prepare("UPDATE gundam SET name = :name, sold = :sold, stock = :stock, price = :price, image = :image WHERE id = :id");
            $stmt->execute([
                ':id' => $data['id'],
                ':name' => $data['name'],
                ':sold' => preg_replace('/\D/', '', $data['sold']),
                ':stock' => preg_replace('/\D/', '', $data['stock']),
                ':price' => preg_replace('/\D/', '', $data['price']),
                ':image' => $imagePath
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE gundam SET name = :name, sold = :sold, stock = :stock, price = :price WHERE id = :id");
            $stmt->execute([
                ':id' => $data['id'],
                ':name' => $data['name'],
                ':sold' => preg_replace('/\D/', '', $data['sold']),
                ':stock' => preg_replace('/\D/', '', $data['stock']),
                ':price' => preg_replace('/\D/', '', $data['price'])
            ]);
        }
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM gundam WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
