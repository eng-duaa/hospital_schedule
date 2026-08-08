<?php

include("db.php");

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $department = $_POST['department'];

    $sql = "INSERT INTO doctor
            (Name, Department_ID)
            VALUES
            ('$name', '$department')";

    if(mysqli_query($conn, $sql))
    {
        echo "Doctor Added Successfully";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Doctor</title>
       <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Doctor</h2>

<form method="POST">

    Doctor Name:
    <input type="text" name="name" required>

    <br><br>

    Department ID:
    <input type="number" name="department" required>

    <br><br>

    <button type="submit" name="save">
        Save
    </button>

</form>

</body>
</html>