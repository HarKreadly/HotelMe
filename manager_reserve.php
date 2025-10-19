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

    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reserve"]) && isset($_POST["client"])) {
        $_SESSION["reserve_client"] = $_POST["client"];
        $_SESSION["reserve_message"] = "success";
        header("Location: manager_reserve_room.php");
        exit();
    } elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
        $_SESSION["reserve_message"] = "error";
        header("Location: manager_reserve.php");
        exit();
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
        <style>
            .res_btn{
                background-color: #904cd6;
                color: #fff;
                border: none;
                cursor: pointer;
                position: fixed;
                bottom: 0;
                right: 0;
                width: 52px;
                height: 52px;
                margin: 2rem;
                display: flex;              /* Use flexbox layout */
                justify-content: center;    /* Center items horizontally */
                align-items: center;        /* Center items vertically */
                text-align: center;
                padding: .5rem;
                border-radius: 10px;
                font-size: 30px;
                box-shadow: 2px 2px 10px #eee;
                transition: 0.3s;
                
            }
            .res_btn:hover{
                background-color: hsl(270, 80%, 70%);;
                color:black;
                
            }
        </style>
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
            <li><a href="manager_reserve.php" class="side-active"><i class="bx bxs-calendar-plus"></i><span class="nav-item">+Reserve</span></a> <span class="tooltip">Reserve</span></li>
            <li><a href="manager_clients.php"><i class="bx bxs-user-plus"></i><span class="nav-item">+Client</span></a> <span class="tooltip">+User</span></li>
            <li><a href="manager_rooms.php"><i class="bx bxs-book-add"></i><span class="nav-item">+Room</span></a> <span class="tooltip">+Room</span></li>
            <li><a href="manager_associates.php"><i class="bx bxs-group"></i><span class="nav-item">Associates</span></a> <span class="tooltip">Associates</span></li>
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
                <h3>Reservation Managment</h3>

                <div class="form">
                    <input type="search" placeholder="Search">
                    <button><i class="bx bx-search-alt"></i></button>
                </div>
                
                <div class="user1">
                    <img src="manager1.png" alt="user" class="user-img1">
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
                    <a href="manager_reserve.php" class="items-active">Reserve</a>
                    <a href="manager_reserve_modify.php">Reservation List</a>

                </div >

                <div class="searchfilter">
                    <input type="search" placeholder="Search Client">
                    <button><i class="bx bx-search-alt"></i></button>
                </div>

                <div id="report">
                        <a href="#">Reserve for Client</a>
                </div >

            </div>
        </div>


        <div class="list-client">
            <div class="thead">
                <div style='display:none;'>ID</div>
                <div>Full Name</div>
                <div>Gender</div>
                <div>Birthday</div>
                <div>Age</div>
                <div>Country</div>
                <div>City</div>
                <div>Address</div>
                <div>Phone number</div>
                <div>Email</div>
                <div>Action</div>
            </div>
            <form method='post'>
                <?php
                    //DISPLAY CLIENTS IN CARD.
                    $statement = $connect->prepare("SELECT * FROM client");
                    $statement->execute();
                    $users = $statement->fetchAll(PDO::FETCH_OBJ);
                    
                    foreach ($users as $user) {
                        echo "
                            <div class='card' id='card-{$user->Id_Client}' style='border-right:8px solid #904cd6; height:80px;'>
                                <div class='card-content'>
                                    <div style='display:none;'>" . htmlspecialchars($user->Id_Client) . "</div>
                                    <div style='font-weight:bold;'>" . htmlspecialchars($user->Full_Name) . "</div>
                                    <div>" . htmlspecialchars($user->Gender) . "</div>
                                    <div>" . htmlspecialchars($user->Birth_Date) . "</div>
                                    <div>" . htmlspecialchars($user->Age) . "</div>
                                    <div style='font-weight:bold;'>" . htmlspecialchars($user->Country) . "</div>
                                    <div>" . htmlspecialchars($user->City) . "</div>
                                    <div>" . htmlspecialchars($user->Address) . "</div>
                                    <div class='phones'><i class='bx bxs-phone-call phone'></i><span> " . htmlspecialchars($user->Phone) . "</span></div>
                                    <div>" . htmlspecialchars($user->Email) . "</div>
                                    <div>
                                        <label class='custom-radio'>
                                            <input type='radio' name='client' id='$user->Id_Client' value='$user->Id_Client'>
                                            <span class='checkmark'></span>
                                        </label>
                                        
                                    </div>
                                </div>
                            </div>
                        ";
                    }
                        
                    
                ?>
                <button class="res_btn" name="reserve" type="submit"><i class="bx bxs-plus-square"></i></button>
            </form>
        </div>


    <div id="box" class="box"></div>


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