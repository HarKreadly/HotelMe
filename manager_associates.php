<?php
    session_start();
    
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
    
    //REGESTERS A NEW ASSOCIATE
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["addassociate"])) {
        $required_fields = ["name", "fname", "username", "password", "re-password", "type", "status"];
        $errors = [];
        if ($_POST["password"] != $_POST["re-password"]){
            $errors[] = "Password Mismatch";
        }
    
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = ucfirst($field) . " is required";
            }
        }
    
        if (count($errors) > 0) {
            $_SESSION['assoc_message'] = "error";
            header('Location: manager_associates.php');
            exit();
        } else {
            $name = trim(ucwords($_POST['name']));
            $fname = trim(ucwords(strtoupper($_POST['fname'])));
            $username = trim(strtolower($_POST['username']));
            $password = trim($_POST['password']);;
            $type = trim(ucwords($_POST['type']));
            $status = trim(ucwords($_POST['status']));

            $statement = $connect->prepare("INSERT INTO users_app (First_Name, Last_Name, Username, Password, User_Type, Status)
            VALUES (:name, :fname, :username, :password, :type, :status)");
            $statement->execute([
                'name' => $name,
                'fname' => $fname,
                'username' => $username,
                'password' => $password,
                'type' => $type,
                'status' => $status
            ]);
    
            $_SESSION['assoc_message'] = "success";
            header('Location: manager_associates.php');
            exit();
        }
    }
    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manager</title>
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link href="css_main.css" rel='stylesheet'></link>
    </head>
<body>

    <div class="sidebar">
        <div class="top">
            <div class="logo">
                <i class="bx bxs-hotel"></i>
                <span>HOTELME</span>
            </div>
            <i class="bx bx-menu" id="sidebtn"></i>
        </div>

        <div class="user">
            <img src="manager1.png" alt="" class="user-img">
            <div>
                <p class="bold"><?= $_SESSION["user"] -> First_Name; ?></p>
                <p><?= $_SESSION["user"] -> User_Type; ?></p>
            </div>
        </div>

        <ul>
            <li class="active"><a href="manager_dashboard.php"><i class="bx bxs-dashboard"></i><span class="nav-item">Dashboard</span></a> <span class="tooltip">Dashboard</span></li>
            <li><a href="manager_booking.php"><i class="bx bxs-book-bookmark"></i><span class="nav-item">Bookings</span></a> <span class="tooltip">Bookings</span></li>
            <li><a href="manager_reserve.php"><i class="bx bxs-calendar-plus"></i><span class="nav-item">+Reserve</span></a> <span class="tooltip">Reserve</span></li>
            <li><a href="manager_clients.php"><i class="bx bxs-user-plus"></i><span class="nav-item">+Client</span></a> <span class="tooltip">+Client</span></li>
            <li><a href="manager_rooms.php"><i class="bx bxs-book-add"></i><span class="nav-item">+Room</span></a> <span class="tooltip">+Room</span></li>
            <li><a href="manager_associates.php" class="side-active"><i class="bx bxs-group"></i><span class="nav-item">Associates</span></a> <span class="tooltip">Associates</span></li>
            <li><a href="#"><i class="bx bxs-cog"></i><span class="nav-item">Settings</span></a> <span class="tooltip">Settings</span></li>

            <li class="bottom"><a id="exit" href="#"><i class="bx bxs-log-out"></i><span class="nav-item">Exit</span></a> <span class="tooltip">Exit</span></li>
        </ul>
    </div>

    <script>
        let btn = document.querySelector('#sidebtn');
        let sidebar = document.querySelector('.sidebar')

        btn.onclick = function(){
            sidebar.classList.toggle('active');
        };
        
        document.getElementById("exit").addEventListener("click", function() {
        fetch("logout.php")
            .then(response => response.text())
            .then(data => {
                if (data === "logged_out") {
                    window.location.href = "index.php";
                } else {
                    alert("Failed to log out.");
                }
            })
            .catch(error => console.error("Error:", error));
        });
    </script>

    <?php
        
        if (!empty($_SESSION["username"]) && !empty($_SESSION["password"])){
            function dashboard(){


            }
            function room(){

            }
            function bookings(){

            }
            function users(){
                
            }

        } else {
            session_unset();
            session_destroy();
            header("Location: index.php");

        }
    ?>




    <div class="main-content">
        <div class="container">
            <main class="nav">
                <h3>Associates Managment</h3>

                <div class="form">
                    <input type="search" placeholder="Search">
                    <button><i class="bx bx-search-alt"></i></button>
                </div>
                
                <div class="user1">
                    <img src="manager1.png" alt="" class="user-img1">
                    <div>
                        <p class="bold"><?= $_SESSION["user"] -> First_Name; ?></p>
                        <p><?= $_SESSION["user"] -> User_Type; ?></p>
                    </div>
                </div>

                <div class="language">
                    <select name="" id="">
                        <option value="EN">EN</option>
                        <option value="FR">FR</option>
                        <option value="AR">AR</option>
                    </select>
                </div>
            </main>

            <div class="actionarea">
                <div class="filteritems">
                    <a href="manager_associates.php" class="items-active">Add Associate</a><a href="manager_associates_list.php">Associates List</a> <a href="manager_associates_modify.php">Delete Associates</a>
                </div >

                <div class="searchfilter">
                    <input type="search" placeholder="Search">
                    <button><i class="bx bx-search-alt"></i></button>
                </div>

                <div id="report">
                    <a href="#"><i class="bx bxs-report"></i>Generate Report</a>
                </div>
            </div>
        </div>

        <div class="add-assoc">
            <form action="" method="post">
                <div class="hello">
                    <h3>Welcome New Associate</h3>
                </div>

                <div class="extend1">
                    <div>
                        <label for="name" id="labelname">First Name:</label>
                        <input type="text" name="name" id="name" placeholder="Fisrt Name">
                    </div>

                    <div>
                        <label for="fname" id="labelfname">Last Name:</label>
                        <input type="text" name="fname" id="fname" placeholder="Last Name">
                    </div>
                </div>

                <div class="extend2">
                    <label for="username" id="labelusername">Username:</label>
                    <input type="text" name="username" id="username" placeholder="Username">
                </div>

                <div class="extend1">
                    <div>
                        <label for="password" id="labelpassword">Password:</label>
                        <input type="password" name="password" id="password" placeholder="Password">
                    </div>

                    <div>
                        <label for="re-password" id="labelrepassword">Re-enter Password:</label>
                        <input type="password" name="re-password" id="re-password" placeholder="Re-enter Password">
                    </div>
                </div>

                <div class="extend2">
                    <label for="type" id="labeltype">Type:</label>
                    <select name="type" id="type">
                        <option value="">--</option>
                        <option value="Manager">Manager</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Cashier">Cashier</option>
                    </select>
                </div>

                <div class="extend2">
                    <label for="status" id="labelstatus">Status:</label>
                    <select name="status" id="status">
                        <option value="">--</option>
                        <option value="Active">Active</option>
                        <option value="Blocked">Blocked</option>
                    </select>
                </div>
                
                <div class="btns">
                    <button class="btn" type="submit" name="addassociate" id="addassociate">Add Associate</button><button type="rest">Clear</button>
                </div>
            </form>
        </div>

        <div id="box" class="box"></div>





    </div>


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

        function validateInput(inputElement, labelElement) {
            function checkInput() {
                let errorElement = labelElement.querySelector('.error');
                if (inputElement.value.trim() === '') {
                    if (!errorElement) {
                        errorElement = document.createElement('span');
                        errorElement.className = 'error';
                        errorElement.textContent = ' *';
                        labelElement.appendChild(errorElement);
                    }
                } else {
                    if (errorElement) {
                        labelElement.removeChild(errorElement);
                    }
                }
            }

            // Initial check
            checkInput();
            // Add event listener for input event
            inputElement.addEventListener('input', checkInput);
        }

        // Attaching event listeners to each input field
        document.addEventListener('DOMContentLoaded', function() {
            validateInput(document.getElementById('name'), document.getElementById('labelname'));
            validateInput(document.getElementById('fname'), document.getElementById('labelfname'));
            validateInput(document.getElementById('username'), document.getElementById('labelusername'));
            validateInput(document.getElementById('password'), document.getElementById('labelpassword'));
            validateInput(document.getElementById('re-password'), document.getElementById('labelrepassword'));
            validateInput(document.getElementById('type'), document.getElementById('labeltype'));
            validateInput(document.getElementById('status'), document.getElementById('labelstatus'));
            
        });


        <?php
            if (isset($_SESSION['assoc_message'])) {
                if ($_SESSION['assoc_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['assoc_message']);
            }
        ?>
    </script>

</body>
</html>