<?php
// =============================
// USER-DEFINED FUNCTIONS
// =============================

function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

function computeDiscount($subtotal) {
    return ($subtotal > 1000) ? $subtotal * 0.10 : 0;
}

function computeTax($amountAfterDiscount) {
    return $amountAfterDiscount * 0.12;
}

function computeFinalAmount($subtotal, $discount, $tax) {
    return ($subtotal - $discount) + $tax;
}

function formatCurrency($amount) {
    return "₱" . number_format(round($amount, 2), 2);
}

// =============================
// PROCESS FORM DATA
// =============================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemName = strtoupper($_POST["item_name"]);
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    $itemNameLength = strlen($itemName);

    $subtotal = computeSubtotal($price, $quantity);
    $discount = computeDiscount($subtotal);
    $amountAfterDiscount = $subtotal - $discount;
    $tax = computeTax($amountAfterDiscount);
    $finalAmount = computeFinalAmount($subtotal, $discount, $tax);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Receipt</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .receipt {
            background: white;
            width: 400px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 15px;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
            color: #185a9d;
            margin-top: 15px;
            border-top: 2px dashed #ccc;
            padding-top: 10px;
        }

        .btn {
            margin-top: 20px;
            text-align: center;
        }

        .btn a {
            text-decoration: none;
            background: #185a9d;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn a:hover {
            background: #0f3c6e;
        }
    </style>
</head>
<body>

<div class="receipt">
    <h2>🧾 Transaction Receipt</h2>

    <div class="row">
        <span>Item:</span>
        <span><?php echo $itemName; ?></span>
    </div>

    <div class="row">
        <span>Characters:</span>
        <span><?php echo $itemNameLength; ?></span>
    </div>

    <div class="row">
        <span>Price:</span>
        <span><?php echo formatCurrency($price); ?></span>
    </div>

    <div class="row">
        <span>Quantity:</span>
        <span><?php echo $quantity; ?></span>
    </div>

    <div class="row">
        <span>Subtotal:</span>
        <span><?php echo formatCurrency($subtotal); ?></span>
    </div>

    <div class="row">
        <span>Discount:</span>
        <span><?php echo formatCurrency($discount); ?></span>
    </div>

    <div class="row">
        <span>Tax (12% VAT):</span>
        <span><?php echo formatCurrency($tax); ?></span>
    </div>

    <div class="row total">
        <span>Total to Pay:</span>
        <span><?php echo formatCurrency($finalAmount); ?></span>
    </div>

    <div class="btn">
        <a href="index.php">New Transaction</a>
    </div>
</div>

</body>
</html>