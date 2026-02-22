<!DOCTYPE html>
<html>
<?php
session_start();


if (!isset($_SESSION['milk'])) {
    $_SESSION['milk'] = 0;
}

if (!isset($_SESSION['soft_drink'])) {
    $_SESSION['soft_drink'] = 0;
}

if (!isset($_SESSION['worker'])) {
    $_SESSION['worker'] = "";
}

$error = "";


if (isset($_POST['worker'])) {
    $_SESSION['worker'] = $_POST['worker'];
}


if (isset($_POST['add'])) {
    $product = $_POST['product'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity > 0) {
        if ($product == "milk") {
            $_SESSION['milk'] += $quantity;
        } else {
            $_SESSION['soft_drink'] += $quantity;
        }
    }
}


if (isset($_POST['remove'])) {
    $product = $_POST['product'];
    $quantity = (int)$_POST['quantity'];

    if ($product == "milk") {
        if ($_SESSION['milk'] >= $quantity) {
            $_SESSION['milk'] -= $quantity;
        } else {
            $error = "Error";
        }
    } else {
        if ($_SESSION['soft_drink'] >= $quantity) {
            $_SESSION['soft_drink'] -= $quantity;
        } else {
            $error = "Error";
        }
    }
}






?>

<head>
    <title>Supermarket management</title>
</head>

<body>
    <h2>Supermarket management</h2>

    <form method="POST">
        <label>Worker name:</label>
        <input type="text" name="worker" 
               value="<?php echo $_SESSION['worker']; ?>" required>
        <br><br>

        <label>Choose product:</label>
        <select name="product">
            <option value="milk">Milk</option>
            <option value="soft_drink">Soft Drink</option>
        </select>
        <br><br>

        <label>Product quantity:</label>
        <input type="number" name="quantity" min="1" required>
        <br><br>

        <input type="submit" name="add" value="Add">
        <input type="submit" name="remove" value="Remove">
        <input type="reset" value="Reset">
    </form>

    <h3>Inventory:</h3>
    <p>Worker: <?php echo $_SESSION['worker']; ?></p>
    <p>Units milk: <?php echo $_SESSION['milk']; ?></p>
    <p>Units soft drink: <?php echo $_SESSION['soft_drink']; ?></p>

    <p style="color:red;"><?php echo $error; ?></p>

</body>
</html>



    

