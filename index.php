<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css_login_main.css">
    <title>HotelMe</title>
</head>
<body>
    <?php
        // Connect To DATABASE:
        
            $host = 'localhost';
            $dbname = 'hotelme';
            $username = 'root'; 
            $password = '';
            $port= 3306;
            $charset= 'UTF8'; 

            try { 
                $connect = new PDO("mysql:host=$host;dbname=$dbname;port=$port;charset=$charset", $username, $password);
                
                
            } catch (PDOException $except) {
                die("Error In Connecting to DataBase $dbname :" .$except->getMessage());

            }
            
        
    ?>


    <div class="wrapper">
    <form action="" method="post">
        <h1>HotelMe</h1>
        
        <div class="input-box">
            <label for=""></label>
            <input type="text" name="username" placeholder="Username">
        </div>
        <div class="input-box">
            <label for=""></label>
            <input type="password" name="password" placeholder="Password">
        </div>
        <div class="remember-forgot">
            <input type="checkbox" name="rememberance" id="rememberance" value="true">
            <label for="rememberance">Remember me</label>
            <a href="">Forgot password?</a>
        </div>
        <input class="btn" type="submit" name="login" Value="Log in">
    </form>


    </div>
    <?php


        if (isset($_POST["login"])) {
            if ((!empty($_POST['username'])) && (!empty($_POST['password']))) {
                $username = $_POST['username'];
                $password = $_POST['password'];
                $rememberance = isset($_POST['rememberance']) ? $_POST['rememberance'] : '';

                $statement = $connect->prepare("SELECT * FROM users_app WHERE Username = :username AND Password = :password");
                $statement->execute(['username' => $username, 'password' => $password]);
                $user = $statement->fetch(PDO::FETCH_OBJ);

                if ($user) {
                    session_start();
                    $_SESSION["user"] = $user;
                    $_SESSION["username"] = $username;
                    $_SESSION["password"] = $password;

                    if ($user->User_Type == "Manager" && $user->Status == "Active") {
                        header('Location: manager_dashboard.php');
                        exit;

                    } elseif ($user->User_Type == "Receptionist" && $user->Status == "Active") {
                        header('Location: manager_reserve.php');
                        exit;

                    } elseif ($user->User_Type == "Cashier" && $user->Status == "Active") {
                        header('Location: manager_reserve_list.php');
                        exit;

                    } else {
                        echo "Your account type or status is not recognized.";
                    }

                } else {
                    echo "Your Username or Password are incorrect";
                }
            }
        }

    ?>

<script>
    function box_success() {
        let box = document.querySelector('#box');
        box.classList.add('box-success');
        box.innerHTML = '<p>Action was Successful</p>';
        setTimeout(() => {
            box.classList.remove('box-success');
            box.innerHTML = '';
            box.classList.add('box');
        }, 3000);
    }

    function box_error() {
        let box = document.querySelector('#box');
        box.classList.add('box-error');
        box.innerHTML = '<p>Something Went Wrong</p>';
        setTimeout(() => {
            box.classList.remove('box-error');
            box.innerHTML = '';
            box.classList.add('box');
        }, 3000);
    }

    <?php
        if (isset($_SESSION['reserve_message'])) {
            if ($_SESSION['reserve_message'] == "success") {
        
                echo "box_success();";
            } else {
                echo "box_error();";
            }
            unset($_SESSION['reserve_message']);
        }
    ?>
</script>

</body>
</html>