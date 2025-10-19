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

    // ACTIVATES AN ASSOCIATES
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["activate_assoc"])) {
        $id = $_POST['card_id'];
        $status = "Active";
        $statement = $connect->prepare("UPDATE users_app SET Status = :status WHERE User_Id = :id");
    
        $statement->bindParam(':status', $status);
        $statement->bindParam(':id', $id);
        
        if ($statement->execute()) {
            $_SESSION['assoclist_message'] = "success";
        } else {
            $_SESSION['assoclist_message'] = "error";
        }
        header('Location: manager_associates_list.php');
        exit();
    } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["block_assoc"])) {
        $id = $_POST['card_id'];
        $status = "Blocked";
        $statement = $connect->prepare("UPDATE users_app SET Status = :status WHERE User_Id = :id");
    
        $statement->bindParam(':status', $status);
        $statement->bindParam(':id', $id);
    
        if ($statement->execute()) {
            $_SESSION['assoclist_message'] = "success";
        } else {
            $_SESSION['assoclist_message'] = "error";
        }
        header('Location: manager_associates_list.php');
        exit();
    }
    
    // Selecting the number of res from table.
    $statement = $connect->query('SELECT COUNT(*) FROM users_app');
    $total_items = $statement->fetchColumn();
    
    // Number of items to display per page
    $items_per_page = 6;
    $total_pages = ceil($total_items / $items_per_page);

    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($current_page < 1) {
        $current_page = 1;
    } elseif ($current_page > $total_pages) {
        $current_page = $total_pages;
    }

    $offset = ($current_page - 1) * $items_per_page;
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
                    <a href="manager_associates.php">Add Associate</a> <a href="manager_associates_list.php" class="items-active">Associates List</a> <a href="manager_associates_modify.php">Delete Associates</a>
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


        <div class="list-assoc">
            <div class="thead">
                <div>ID</div>
                <div>First Name</div>
                <div>Last Name</div>
                <div>Username</div>
                <div>Password</div>
                <div>Type</div>
                <div>Status</div>
                <div>Action</div>
            </div>

            <?php
                //DISPLAY CLIENTS IN CARD.
            
                $statement = $connect->prepare("SELECT * FROM users_app LIMIT :limit OFFSET :offset");
                $statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
                $statement->execute();
                $users = $statement->fetchAll(PDO::FETCH_OBJ);
                
                
                foreach ($users as $user) {
                    echo "<form method='post'>
                        <div class='card' id='card-{$user->User_Id}' style='border-right:8px solid #904cd6;'>
                            <div class='card-content'>
                                <div>" . htmlspecialchars($user->User_Id) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->First_Name) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->Last_Name) . "</div>
                                <div>" . htmlspecialchars($user->Username) . "</div>
                                <div>" . htmlspecialchars($user->Password) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->User_Type) . "</div>
                                <div>";
                                    if (htmlspecialchars($user->Status) == "Active") {
                                        echo '<span class="status-green">Active</span>';
                                    } else {
                                        echo '<span class="status-red">Blocked</span>';
                                    }
                                echo "</div>
                                <div>
                                    <input type='hidden' name='card_id' value='{$user->User_Id}'>
                                    <button class='status-green' name='activate_assoc'><i class='bx bx-check'></i> Activate</button>
                                    <button class='status-red' name='block_assoc'><i class='bx bx-block'></i> Block</button>
                                </div>
                            </div>
                        </div>
                    </form>";
                }
                
            ?>
        </div>

        <div id="box" class="box"></div>

        <div class="abyss">
            <div class="data">
                <p class="bolder">Showing <?php echo $items_per_page;?> from (<?php echo $total_items;?>) Data.</p>
            </div>
            

            <?php if ($total_pages > 1): ?>
                <nav class="pagination">
                    <ul>
                        <?php if ($current_page > 1): ?>
                            <li><a class="circle bolder" href="?page=<?php echo $current_page - 1; ?>">Previous</a></li>
                        <?php endif; ?>

                        <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                            <li>
                                <a class="circle bolder" href="?page=<?php echo $page; ?>" <?php if ($page == $current_page) echo 'style="font-weight: bold;background-color:#904cd6;color:white;"'; ?>>
                                    <?php echo $page; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($current_page < $total_pages): ?>
                            <li><a class="circle bolder" href="?page=<?php echo $current_page + 1; ?>">Next</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

        </div>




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

        <?php
            if (isset($_SESSION['assoclist_message'])) {
                if ($_SESSION['assoclist_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['assoclist_message']);
            }
        ?>
    </script>


</body>
</html>