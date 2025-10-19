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


    // Selecting the number of res from table.
    $statement = $connect->query('SELECT COUNT(*) FROM reservation');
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
            <li><a href="manager_booking.php" class="side-active"><i class="bx bxs-book-bookmark"></i><span class="nav-item">Bookings</span></a> <span class="tooltip">Bookings</span></li>
            <li><a href="manager_reserve.php"><i class="bx bxs-calendar-plus"></i><span class="nav-item">+Reserve</span></a> <span class="tooltip">Reserve</span></li>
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
                    <a href="manager_booking.php" class="items-active">Booking</a>
                </div >

                <div class="filteritems">
                    <form method="post">
                        <label class="labeldate" for="checkin">Check In: </label>
                        <input class="inpdate" type="date" name="checkin" id="checkin">

                        <label class="labeldate" for="checkout">Check Out</label>
                        <input class="inpdate" type="date" name="checkout" id="checkout">

                        <button class="btn searchbtn"><i class="bx bx-search"></i></button>
                    </form>
                </div>
                
                <form class="searchfilter" method="post">
                    <input type="search" name="search_query" placeholder="Search Bookings">
                    <button type="submit"><i class="bx bx-search-alt"></i></button>
                </form>

                <div id="report">
                    <a href="#"><i class="bx bxs-report"></i>Generate Report</a>
                </div>

            </div>
        </div>


        <div class="list-client">
            <div class="thead">
                <div>Photo</div>
                <div>Guest</div>
                <div>Reservation Date</div>
                <div>Check In</div>
                <div>Check Out</div>
                <div>Days</div>
                <div>Room</div>
                <div>Amount</div>
                <div>State</div>
            </div>
            
            <?php
                $statement = $connect->prepare("SELECT
                reservation.Id_Reservation,
                reservation.Reservation_Code,
                client.Full_Name,
                reservation.Reservation_DateTime,
                reservation.Arrival_Date,
                reservation.Departure_Date,
                reservation.Number_Of_Days,
                reservation.Id_Room,
                reservation.Total_Amount,
                reservation.Status,
                room.Room_Number,
                room_type.Room_Type,
                room_type.Room_Type_Photo
                FROM reservation
                INNER JOIN client ON client.Id_Client = reservation.Id_Client
                INNER JOIN room ON room.Id_Room = reservation.Id_Room
                INNER JOIN room_type ON room.Id_RoomType = room_type.Id_RoomType LIMIT :limit OFFSET :offset");
                $statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
                $statement->execute();
                $users = $statement->fetchAll(PDO::FETCH_OBJ);

                foreach ($users as $user) {
                $reservationDateTime = new DateTime($user->Reservation_DateTime);
                $arrivalDate = new DateTime($user->Arrival_Date);
                $departureDate = new DateTime($user->Departure_Date);

                echo "
                <div class='card' style='border-right:8px solid #904cd6;'>
                    <div class='card-content'>
                        <div><img class='image' src='data:image/jpeg;base64," . base64_encode($user->Room_Type_Photo) . "' alt='Room Image' style='height:80px; border-radius:8px;'></div>
                        <div><p style='font-weight:bold; color:#904cd6;'>" . htmlspecialchars($user->Reservation_Code) . "</p><p style='font-weight:bold;'>" . htmlspecialchars($user->Full_Name) . "</p></div>
                        <div><p style='font-weight:bold;'>" . $reservationDateTime->format('l, M jS, Y') . "</p><p style='font-size:14px;font-weight:500;color:grey;'>" . $reservationDateTime->format('h:i A') . "</p></div>
                        <div><p style='font-weight:bold;'>" . $arrivalDate->format('l, M jS, Y') . "</p><p style='font-size:14px;font-weight:500;color:grey;'>" . $arrivalDate->format('h:i A') . "</p></div>
                        <div><p style='font-weight:bold;'>" . $departureDate->format('l, M jS, Y') . "</p><p style='font-size:14px;font-weight:500;color:grey;'>" . $departureDate->format('h:i A') . "</p></div>
                        <div><p class='days'>" . htmlspecialchars($user->Number_Of_Days) . "</p></div>
                        <div><p style='font-weight:bold;'>" . htmlspecialchars($user->Room_Type) . "</p><p style='font-size:14px;font-weight:500;color:grey;'>Room - " . htmlspecialchars($user->Room_Number) . "</p></div>
                        <div><p style='font-weight:bold;'>" . htmlspecialchars($user->Total_Amount) . " MAD</p></div>
                        <div>";
                        if ($user->Status == "Planning") {
                            echo "<span class='status-orange'>" . htmlspecialchars($user->Status) . "</span>";
                        } elseif ($user->Status == "Ongoing") {
                            echo "<span class='status-green'>" . htmlspecialchars($user->Status) . "</span>";
                        } else {
                            echo "<span class='status-ashe'>" . htmlspecialchars($user->Status) . "</span>";
                        }
                        echo "</div>
                    </div>
                </div>";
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

</body>
</html>