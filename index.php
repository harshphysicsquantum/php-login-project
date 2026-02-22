<?php
    include("header.html");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label >Username:</label><br>
        <input type="text" name="username"><br>
        <label >Password:</label><br>
        <input type="password" name="password"><br>
        <input type="submit" name="submit">
    </form>
</body>
</html>

<?php
    if (isset($_POST["submit"])){
        if (!empty($_POST["username"] && !empty($_POST["password"]))){
            $username = $_POST["username"];
            $password = $_POST["password"];

            if($username == "admin" && $password == "admin"){
                if (isset($_POST["submit"])){
                    header("Location: admin.html");
                }

            }
            else{
                if (isset($_POST["submit"])){
                    header("Location: user.html");
                }
            }
            

        }

        elseif(empty($_POST["username"] && empty($_POST["password"]))){
            echo "Enter the credentials!<br>";
        }

        elseif(empty($_POST["username"])){
            echo"Please enter the username<br>";
        }
        elseif(empty($_POST["password"])){
            echo "Please enter the password<br>";
        }

            
    }


?>

<?php
    include("footer.html")
?>

