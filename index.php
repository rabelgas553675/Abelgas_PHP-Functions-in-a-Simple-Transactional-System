<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 5px rgba(102,126,234,0.5);
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #667eea;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #5a67d8;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🛒 Transaction Form</h2>

    <form action="process.php" method="POST">
        <input type="text" name="item_name" placeholder="Enter Item Name" required>
        <input type="number" name="price" step="0.01" placeholder="Enter Price" required>
        <input type="number" name="quantity" placeholder="Enter Quantity" required>
        <input type="submit" value="Process Transaction">
    </form>
</div>

</body>
</html>