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


    function generateReservationCode($length = 5) {
        $prefix = "#Res-";
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
    
        for ($i = 0; $i < $length; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $code .= $characters[$index];
        }
    
        return $prefix . $code;
    }
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reserve"])) {
        if (!empty($_SESSION["check-in"]) && !empty($_SESSION["check-out"]) && !empty($_SESSION["days"]) && isset($_POST["room"])) {
            $id_client = $_SESSION['reserve_client'];
            $id_room = $_POST["room"];
            $reservation_code = generateReservationCode();
            $reservation_datetime = new DateTime();
            $checkin = $_SESSION["check-in"]->format('Y-m-d');
            $checkout = $_SESSION["check-out"]->format('Y-m-d');
            $days = $_SESSION["days"];
    
            try {
                // Get room details including room rate and number of adults/children
                $statement = $connect->prepare("SELECT Room_Rate.Base_Price_Per_Stay, Room.Number_Of_Adults_Children FROM Room JOIN Room_Rate ON Room.Id_Rate = Room_Rate.Id_Rate WHERE Room.Id_Room = :id_room");
                $statement->execute(['id_room' => $id_room]);
                $room_details = $statement->fetch(PDO::FETCH_OBJ);
                $room_rate = $room_details->Base_Price_Per_Stay;
                $num_of_adults_children = $room_details->Number_Of_Adults_Children;
    
                $total_amount = $room_rate * $days;
                $status = "Booked";
    
                // Insert reservation into database
                $statement = $connect->prepare("INSERT INTO reservation (Reservation_Code, Reservation_DateTime, Arrival_Date, Departure_Date, Number_Of_Days, Number_Of_Adults_Children, Total_Amount, Status, Id_Client, Id_Room)
                                                VALUES (:Reservation_Code, :Reservation_DateTime, :Arrival_Date, :Departure_Date, :Number_Of_Days, :Number_Of_Adults_Children, :Total_Amount, :Status, :Id_Client, :Id_Room)");
    
                $statement->execute([
                    'Reservation_Code' => $reservation_code,
                    'Reservation_DateTime' => $reservation_datetime->format('Y-m-d H:i:s'),
                    'Arrival_Date' => $checkin,
                    'Departure_Date' => $checkout,
                    'Number_Of_Days' => $days,
                    'Number_Of_Adults_Children' => $num_of_adults_children,
                    'Total_Amount' => $total_amount,
                    'Status' => $status,
                    'Id_Client' => $id_client,
                    'Id_Room' => $id_room
                ]);
    
                $_SESSION['reserve_message'] = "success";
                header("Location: manager_reserve.php"); // Redirect to the same page after successful reservation
                exit();
            } catch (Exception $e) {
                $_SESSION['reserve_message'] = "error";
                header("Location: manager_reserve.php"); // Redirect to the same page with error message
                exit();
            }
        } else {
            $_SESSION['reserve_message'] = "error";
            header("Location: manager_reserve.php"); // Redirect to the same page with error message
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
                    <a href="manager_reserve_modify.php">Modify Reservation</a>
                </div >

                <div class="filteritems">
                    <form method="post">
                        <label class="labeldate" for="checkin">Check In: </label>
                        <input class="inpdate" type="date" name="datestart" id="checkin" value="<?= date('Y-m-d'); ?>">

                        <label class="labeldate" for="checkout">Check Out: </label>
                        <input class="inpdate" type="date" name="dateend" id="checkout">

                        <label class="labeldate" for="type" id="labeltype">Type:</label>
                        <select class="inpdate" name="typeroom" id="type">
                            <option value="">--</option>
                                <?php
                                    $statement = $connect->prepare("SELECT * FROM room_type");
                                    $statement->execute();
                                    $roomtypes = $statement->fetchAll(PDO::FETCH_OBJ);
                                    
                                    foreach ($roomtypes as $roomtype) {
                                        echo "<option value='" . htmlspecialchars($roomtype->Id_RoomType) . "'>" . htmlspecialchars($roomtype->Room_Type) . "</option>";
                                    }
                                ?>
                        </select>

                        <button class="btn searchbtn" name="datesearch"><i class="bx bx-search"></i></button>
                    </form>
                </div>



            </div>
        </div>

        <div class="list-client">
            <div class="thead">
                <div style='display:none;'>ID</div>
                <div>Room Number</div>
                <div>Room Type</div>
                <div>Photo</div>
                <div>Number of children</div>
                <div>Room Floor</div>
                <div>Rienforcement</div>
                <div>Number of Beds</div>
                <div>Room Capacity</div>
                <div>Room Rate</div>
                <div>Total Estemated</div>
                <div>Action</div>
            </div>
            <form method="post">

            <?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["datesearch"])) {
    $dateStart = $_POST["datestart"];
    $dateEnd = $_POST["dateend"];
    $type = $_POST["typeroom"];
    $current_date = new DateTime();
    $start_date = new DateTime($dateStart);
    $end_date = new DateTime($dateEnd);
    $max_date = (new DateTime())->modify('+90 days');
    $interval = $start_date->diff($end_date);
    $num_days = $interval->days;
    $_SESSION["check-in"] = $start_date;
    $_SESSION["check-out"] = $end_date;
    $_SESSION["days"] = $num_days;

    if ($start_date < $end_date && $start_date >= $current_date && $end_date <= $max_date) {
        try {
            $query = "SELECT 
                        Room.Id_Room,
                        Room.Room_Number,
                        Room.Number_Of_Adults_Children,
                        Room.Room_Floor,
                        Room.Number_Of_Beds,
                        Room.Room_Reinforcement,
                        Room_Type.Room_Type,
                        Room_Type.Room_Type_Photo,
                        Room_Capacity.Capacity_Title,
                        Room_Capacity.Capacity_Number,
                        Room_Rate.Base_Price_Per_Night,
                        Room_Rate.Base_Price_Per_Stay
                    FROM Room
                    LEFT JOIN Reservation ON Room.Id_Room = Reservation.Id_Room
                        AND Reservation.Arrival_Date <= :dateEnd
                        AND Reservation.Departure_Date >= :dateStart
                    JOIN Room_Type ON Room.Id_RoomType = Room_Type.Id_RoomType
                    JOIN Room_Capacity ON Room.Id_Capacity = Room_Capacity.Id_Capacity
                    JOIN Room_Rate ON Room.Id_Rate = Room_Rate.Id_Rate
                    WHERE Reservation.Id_Reservation IS NULL";

            // Append the room type filter if it is set
            if (!empty($type)) {
                $query .= " AND Room.Id_RoomType = :room_type";
            }

            $statement = $connect->prepare($query);
            $statement->bindParam(':dateStart', $dateStart);
            $statement->bindParam(':dateEnd', $dateEnd);

            if (!empty($type)) {
                $statement->bindParam(':room_type', $type);
            }

            $statement->execute();
            $availableRooms = $statement->fetchAll(PDO::FETCH_OBJ);

            if ($availableRooms) {
                foreach ($availableRooms as $room) {
                    echo "
                        <div class='card' style='border-right:8px solid #904cd6;'>
                            <div class='card-content'>
                                <div><span style='font-weight:bold;'>" . htmlspecialchars($room->Room_Number) . "</span></div>
                                <div><span style='font-weight:bold;'>" . htmlspecialchars($room->Room_Type) . "</span></div>
                                <div><img class='image' src='data:image/jpeg;base64," . base64_encode($room->Room_Type_Photo) . "' alt='Room Image' style='height:80px;'></div>
                                <div>" . htmlspecialchars($room->Number_Of_Adults_Children) . "</div>
                                <div>" . htmlspecialchars($room->Room_Floor) . "</div>
                                <div>" . htmlspecialchars($room->Room_Reinforcement ? 'Yes' : 'No') . "</div>
                                <div>" . htmlspecialchars($room->Number_Of_Beds) . "</div>
                                <div>" . htmlspecialchars($room->Capacity_Number) . "</div>
                                <div>" . htmlspecialchars($room->Base_Price_Per_Night) . " MAD</div>
                                <div><span style='font-weight:bold;'>" . htmlspecialchars(number_format($room->Base_Price_Per_Stay * $num_days, 2)) . " MAD</span></div>
                                <div>
                                    <label class='custom-radio'>
                                        <input type='radio' name='room' id='room-" . htmlspecialchars($room->Id_Room) . "' value='" . htmlspecialchars($room->Id_Room) . "'>
                                        <span class='checkmark'></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    ";
                }
            } else {
                echo "<div class='card'>
                        <div class='card-content'>
                            <div><p style='text-align:center; color:red; font-weight:bold;'>No rooms available for the selected dates.</p></div>
                        </div>
                    </div>";
            }
        } catch (Exception $e) {
            echo "<p>An error occurred: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<div class='card'>
                <div class='card-content'>
                    <div><p style='text-align:center; color:red; font-weight:bold;'>Invalid date range. Please ensure the check-in is before the check-out, and both dates are within the next 3 months.</p></div>
                </div>
            </div>";
    }
}
?>

                

                <button class="res_btn" name="reserve" type="submit"><i class="bx bxs-check-square"></i></button>
            </form>
        </div>

    </div>

    <div id="box" class="box"></div>


<script>
    function box_success(message="Action was Successful") {
        let box = document.querySelector('#box');
        box.classList.add('box-success');
        box.innerHTML = '<p>'message'</p>';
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