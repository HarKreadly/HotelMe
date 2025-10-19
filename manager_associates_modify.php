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

    // DELETES ROOM TYPE CARD
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_assoc'])) {
        $ID = $_POST['card_id'];

        $statement = $connect->prepare("DELETE FROM users_app WHERE User_Id = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);
        
        if ($statement->execute()) {
            $_SESSION['assocmod_message'] = "success";
        } else {
            $_SESSION['assocmod_message'] = "error";
        }
        
        // Redirect back to the same page after deletion
        header('Location: manager_associates_modify.php');
        exit();
    }

    //UPDATES USERS INFO
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirm"])) {
                $id = $_POST["card_id"];
                $firstName = trim(ucwords(strtolower($_POST['full_name'])));
                $secondname = trim(strtoupper($_POST['sname']));
                $username = trim($_POST['birthday']);
                $password = trim($_POST['age']);
                $type = trim(ucwords($_POST['type']));
                $status = trim(ucwords(($_POST['status'])));

                
                // Prepare update statement
                $statement = $connect->prepare("UPDATE users_app 
                    SET First_Name = ?, 
                        Last_Name = ?, 
                        Username = ?, 
                        Password = ?, 
                        User_type = ?,
                        Status = ? 
                    WHERE User_Id = ?
                ");
                
                // Execute the update
                if ($statement->execute([$firstName, $secondname, $username, $password, $type, $status,$id])) {
                    $_SESSION['client_message'] = "success";
                } else {
                    $_SESSION['client_message'] = "error";
                    // Display error message
                    echo "Error updating record: " . print_r($statement->errorInfo(), true);
                }
                
                // Redirect after update
                // header('Refresh:0');
                // exit();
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
                    <a href="manager_associates.php">Add Associate</a> <a href="manager_associates_list.php">Associates List</a> <a href="manager_associates_modify.php" class="items-active">Delete Associates</a>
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



        <div class="modify-assoc">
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
                                    <button class='status-blue' type='button' name='modify_client' onclick='modify_user({$user->User_Id})'><i class='bx bx-pencil'></i> Edit</button>
                                    <button class='status-red' name='delete_assoc'><i class='bx bxs-trash-alt'></i> Delete</button>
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

        function modify_user(userid) {
            const card = document.getElementById('card-' + userid);
            if (card) {
                // Extracting current values from the card
                const id = userid;
                const firstName = card.querySelector('div:nth-child(2)').innerText.trim();
                const secondName = card.querySelector('div:nth-child(3)').innerText.trim();
                const username = card.querySelector('div:nth-child(4)').innerText.trim();
                const password = card.querySelector('div:nth-child(5)').innerText.trim();
                const type = card.querySelector('div:nth-child(6)').innerText.trim();
                const status = card.querySelector('div:nth-child(7)').innerText.trim();

                // Creating input fields with current values as placeholders
                card.innerHTML = `<form method='post' action=''>
                        <div class='card-content mod'>
                            <div ><input class='modinp' type="number" name="card_id" value="${id}" readonly="readonly"></div>
                            <div><input class='modinp' type="text" name="full_name" placeholder="Full Name" value="${firstName}"></div>
                            <div><input class='modinp' type="text" name="sname" placeholder="Second Name" value="${secondName}"></div>
                            <div><input class='modinp' type="text" name="birthday" placeholder="Username" value="${username}"></div>
                            <div><input class='modinp' type="password" name="age" placeholder="Password" value="${password}"></div>
                            <div>
                                <select class='modinp' name="type" id="type">
                                    <option value="">--</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Receptionist">Receptionist</option>
                                    <option value="Cashier">Cashier</option>
                                </select>
                            </div>
                            <div>
                                <select class='modinp' name="status" id="status">
                                    <option value="">--</option>
                                    <option value="Active">Active</option>
                                    <option value="Blocked">Blocked</option>
                                </select>
                            </div>

                            <div>
                                <button type="submit" class='status-green' name='confirm'><i class='bx bx-check'></i></button>
                            </div>
                        </div>
                </form>`;
                let types = document.querySelectorAll('#type option');
                    for(let t of types){
                        if(t.value==type){
                            t.selected=true;
                        }
                }
                let statu = document.querySelectorAll('#status option');
                    for(let s of statu){
                        if(s.value==status){
                            s.selected=true;
                        }
                }
            }
        }

        <?php
            if (isset($_SESSION['assocmod_message'])) {
                if ($_SESSION['assocmod_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['assocmod_message']);
            }
        ?>
    </script>

</body>
</html>