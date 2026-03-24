<?php
    include_once 'db/connect.php';

    $ID = $_GET["ID"];
    $select = $pdo->prepare("SELECT * FROM vehicles WHERE ID = :ID");
    $select->bindParam(":ID", $ID);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_ASSOC);
    $response = $row;
    header('Content-Type: application/json');
    echo json_encode($response);
?>
