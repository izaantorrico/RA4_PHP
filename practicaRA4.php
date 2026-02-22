<!DOCTYPE html>
<html lang="en">


<?php
session_start();
$numbers = array (10,20,30);
if(!isset($_SESSION['numbers'])){
    $_SESSION['numbers'] = [10,20,30];

    
}
if(isset($_POST['modify'])){
    $pos = $_POST['position'];
    $val = $_POST['value'];
    if ($val !== "") { // Evitar guardar valores vacíos
        $_SESSION['numbers'][$pos] = (int)$val;
    }
}

if (isset($_POST['average'])) {
    $sum = array_sum($_SESSION['numbers']);
    $count = count($_SESSION['numbers']);
    $average = $sum / $count;
}

// Lógica para RESETEAR (opcional: si quieres que el botón reset limpie la sesión)
if (isset($_POST['reset_session'])) {
    $_SESSION['numbers'] = [10, 20, 30];
    header("Location: " . $_SERVER['PHP_SELF']); // Recarga la página
    exit;
}
?>




<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify array in saved session</title>
</head>

<body>
    <form method="POST">
        <label for="position">Position to modify</label>
        <select id="position" name="position">

            <option value="0">0</option>
            <option value="1">1</option>
            <option value="2">2</option>

        </select>
    <label for="value">New value:</label>
    <input type ="number" id="value" name="value" value=""><br><br>
    <input type="submit" value="Modify" name="modify">
    <input type="submit" value="Average" name="average">
    <input type="reset" value="Reset">
    </form>
    <p>Current away: <?php echo implode(separator: ", ", array:$_SESSION['numbers']); ?> </p>
    <?php if (isset($average)){
        echo "<p>Average: $average </p>";

    }?>


</body>

</html>