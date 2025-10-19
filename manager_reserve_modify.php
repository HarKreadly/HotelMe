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

    function updateReservationStatus($connect) {
        // Get current date
        $currentDate = new DateTime();
    
        // Query to fetch reservations
        $query = "SELECT Id_Reservation, Arrival_Date, Departure_Date FROM reservation";
        $statement = $connect->prepare($query);
        $statement->execute();
        $reservations = $statement->fetchAll(PDO::FETCH_OBJ);
    
        // Loop through reservations
        foreach ($reservations as $reservation) {
            $arrivalDate = new DateTime($reservation->Arrival_Date);
            $departureDate = new DateTime($reservation->Departure_Date);
    
            // Compare dates
            if ($currentDate < $arrivalDate) {
                $status = "Planning";
            } elseif ($currentDate >= $arrivalDate && $currentDate <= $departureDate) {
                $status = "Ongoing";
            } else {
                $status = "Finished";
            }
    
            // Update status in the database
            $updateQuery = "UPDATE reservation SET Status = :status WHERE Id_Reservation = :id";
            $updateStatement = $connect->prepare($updateQuery);
            $updateStatement->bindValue(':status', $status, PDO::PARAM_STR);
            $updateStatement->bindValue(':id', $reservation->Id_Reservation, PDO::PARAM_INT);
            $updateStatement->execute();
        }
    }
    
    // Call the function to update reservation statuses
    updateReservationStatus($connect);

    // DELETES A RESERVATION
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_reserv'])) {
        $ID = $_POST['card_id'];

        $statement = $connect->prepare("DELETE FROM reservation WHERE Id_Reservation = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);

        if ($statement->execute()) {
            $_SESSION['reserv_message'] = "success";
        } else {
            $_SESSION['reserv_message'] = "error";
        }

        header('Location: manager_reserve_modify.php');
        exit();
    }

    // Selecting the number of res from table.
    $statement = $connect->query('SELECT COUNT(*) FROM reservation');
    $total_items = $statement->fetchColumn();
    
    // Number of items to display per page
    $items_per_page = 9;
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
                    <a href="manager_reserve.php">Reserve</a>
                    <a href="manager_reserve_modify.php" class="items-active">Reservation List</a>
                </div >

                <div class="searchfilter">
                    <input type="search" placeholder="Search Client">
                    <button><i class="bx bx-search-alt"></i></button>
                </div>

                <div id="report">
                    <a href="#"><i class="bx bxs-report"></i>Generate Report</a>
                </div>

            </div>
        </div>


        <div class="list-client">
            <div class="thead">
                <div style='display:none;'>ID</div>
                <div>Reservation Code</div>
                <div>Reservation Date</div>
                <div>Check In</div>
                <div>Check Out</div>
                <div>Days</div>
                <div>Children</div>
                <div>State</div>
                <div>Amount</div>
                <div>Action</div>
            </div>
            
            <?php
                $stat = $connect->prepare("SELECT * FROM reservation LIMIT :limit OFFSET :offset");
                $stat->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                $stat->bindValue(':offset', $offset, PDO::PARAM_INT);
                $stat->execute();
                $users = $stat->fetchAll(PDO::FETCH_OBJ);

                foreach ($users as $user) {
                    echo "<form method='post'>
                        <div class='card' style='border-right:8px solid #904cd6; height:70px;'>
                            <div class='card-content'>
                                <div style='display:none;'>" . htmlspecialchars($user->Id_Reservation) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->Reservation_Code) . "</div>
                                <div>" . htmlspecialchars($user->Reservation_DateTime) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->Arrival_Date) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->Departure_Date) . "</div>
                                <div>" . htmlspecialchars($user->Number_Of_Days) . "</div>
                                <div>" . htmlspecialchars($user->Number_Of_Adults_Children) . "</div>
                                <div>";
                                    if ($user->Status == "Planning") {
                                        echo "<span class='status-orange'>" . htmlspecialchars($user->Status) . "</span>";
                                    } elseif ($user->Status == "Ongoing") {
                                        echo "<span class='status-green'>" . htmlspecialchars($user->Status) . "</span>";
                                    } else {
                                        echo "<span class='status-ashe'>" . htmlspecialchars($user->Status) . "</span>";
                                    }
                                echo "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($user->Total_Amount) . " MAD</div>
                                <div>
                                    <input type='hidden' name='card_id' value='{$user->Id_Reservation}'>
                                    <button class='status-red' name='delete_reserv'><i class='bx bxs-trash-alt'></i> Delete</button>
                                </div>
                            </div>
                        </div>
                    </form>";
                }
             ?>
            
            
            
        </div>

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

    </div>
    
    <div id="box" class="box"></div>



    <script>
        function delete_client(clientid){
            const card = document.getElementById('card-'+ clientid);
            if(card){
                card.remove();
            }
        }

        function box_success() {
            let box = document.querySelector('#box');
            box.classList.add('box-success');
            box.innerHTML = '<p>Action was Successful</p>';
            setTimeout(() => { 
                box.classList.remove('box-success'); 
                box.classList.remove('box-error'); 
                box.innerHTML =''; 
                box.classList.add('box'); 
            }, 3000);
        }

        // Display the message based on the session variable
        <?php
            if (isset($_SESSION['reserv_message'])) {
                if ($_SESSION['reserv_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                // Unset the message to prevent it from displaying again on refresh
                unset($_SESSION['reserv_message']);
            }
        ?>
    </script>
</body>
</html>