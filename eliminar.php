<?php

require_once 'database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();

    try {
        $query = "DELETE FROM estudiantes WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $_GET['id'], PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            header("Location: index.php?status=deleted");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error al intentar eliminar el registro: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit();
}