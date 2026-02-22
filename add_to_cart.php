<?php
session_start();
include('database/connection.php'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {

    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if ($product_id === false || $product_id === null) {
        header('Location: shop.php?error=invalid_id');
        exit;
    }

    $stmt = $conn->prepare("SELECT productName, price, productImage FROM product WHERE productID = ?");
    if ($stmt === false) {
        error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        header('Location: shop.php?error=db_prepare');
        exit;
    }

    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {

            $_SESSION['cart'][$product_id]['quantity']++;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_id'   => $product_id,
                'product_name' => $product['productName'],
                'price'        => $product['price'],
                'image'        => $product['productImage'],
                'quantity'     => 1
            ];
        }

        header('Location: shop.php?added=' . urlencode($product['productName']));
        exit;

    } else {
        header('Location: shop.php?error=not_found');
        exit;
    }

    $stmt->close();
    $conn->close();

} else {
    header('Location: shop.php');
    exit;
}
?>