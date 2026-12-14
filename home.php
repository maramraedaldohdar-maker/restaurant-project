<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

if(isset($_POST['order'])){
    $food = $_POST['food'];
    $qty = $_POST['qty'];

    $sql = "INSERT INTO orders (username, food_item, quantity) VALUES ('$user', '$food', '$qty')";
    mysqli_query($conn, $sql);
    $msg = "Order sent successfully";
}
?>

<!DOCTYPE html>
<html>
<head><title>Home</title></head>
<body>
    <h2>Welcome <?php echo $user; ?></h2>
    <a href="logout.php">Logout</a>
    <hr>

    <?php if(isset($msg)) echo $msg; ?>

    <h3>Order Food</h3>
    <form method="POST">
        Choose Food:
        <select name="food">
            <option>Burger</option>
            <option>Pizza</option>
            <option>Shawarma</option>
        </select>
        Quantity: <input type="number" name="qty" value="1" min="1">
        <input type="submit" name="order" value="Order Now">
    </form>

    <hr>
    <h3>My Orders</h3>
    <table border="1">
        <tr>
            <th>Food</th>
            <th>Qty</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM orders WHERE username='$user'");
        while($row = mysqli_fetch_assoc($res)){
            echo "<tr><td>".$row['food_item']."</td><td>".$row['quantity']."</td></tr>";
        }
        ?>
    </table>
</body>
</html>