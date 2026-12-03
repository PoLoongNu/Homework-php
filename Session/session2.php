<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productname = trim($_POST['productname']);
    $productprice = $_POST['productprice'];

    if ($action === 'add') {
        array_push($_SESSION['products'], [
            'name' => $productname,
            'price' => $productprice
        ]);
    } elseif ($action === 'edit') {
        $index = $_POST['index'];
        if (isset($_SESSION['products'][$index])) {
            $_SESSION['products'][$index] = [
                'name' => $productname,
                'price' => $productprice
            ];
        }
    }

    header('Location: session1.php');
    exit;
}

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'delete' && isset($_GET['index'])) {
        $index = $_GET['index'];
        if (isset($_SESSION['products'][$index])) {
            unset($_SESSION['products'][$index]);
            $_SESSION['products'] = array_values($_SESSION['products']);
        }
    } elseif ($_GET['action'] === 'clear') {
        unset($_SESSION['products']);
    }

    header('Location: session1.php');
    exit;
}
?>