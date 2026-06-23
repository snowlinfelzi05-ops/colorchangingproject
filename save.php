<?php

include 'db_connect.php';

$name = $_POST['name'];
$color = $_POST['color'];

$sql = "INSERT INTO users (name, color)
VALUES ('$name', '$color')";

$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>

    <style>
        body{
            background-color: <?php echo $color; ?>;
            font-family: Arial, sans-serif;
            text-align:center;
            margin-top:150px;
        }

        h1{
            color:white;
        }
    </style>
</head>

<body>

<h1>
    Hi, <?php echo htmlspecialchars($name); ?>!
    The color is <?php echo htmlspecialchars($color); ?>
</h1>

</body>
</html>

<?php
$conn->close();
?>