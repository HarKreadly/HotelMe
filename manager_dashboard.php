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

    
        $date = new DateTime();
        $date = $date->format('Y-m-d');

        //Todays reservations.
        $statement = $connect->prepare("SELECT COUNT(*) FROM reservation WHERE DATE(Reservation_DateTime) = :currentdate ");
        $statement->bindParam(':currentdate', $date, PDO::PARAM_STR);
        $statement->execute();
        $bookings = $statement->fetchColumn();
        //Total reservations.
        $totalStatement = $connect->prepare("SELECT COUNT(*) FROM reservation");
        $totalStatement->execute();
        $totalBookings = $totalStatement->fetchColumn();
        //Todays Checkings.
        $statement = $connect->prepare("SELECT COUNT(*) FROM reservation WHERE DATE(Arrival_Date) = :currentdate ");
        $statement->bindParam(':currentdate', $date, PDO::PARAM_STR);
        $statement->execute();
        $checkin = $statement->fetchColumn();
        //Todays Checkout.
        $statement = $connect->prepare("SELECT COUNT(*) FROM reservation WHERE DATE(Departure_Date) = :currentdate ");
        $statement->bindParam(':currentdate', $date, PDO::PARAM_STR);
        $statement->execute();
        $checkout = $statement->fetchColumn();
        // Scheduale rooms.
        $statementOngoing = $connect->prepare("SELECT COUNT(*) FROM Reservation WHERE CURDATE() BETWEEN Arrival_Date AND Departure_Date");
        $statementOngoing->execute();
        $ongoingRoomsToday = $statementOngoing->fetchColumn();

        // Count total rooms available
        $statementTotalRooms = $connect->prepare("SELECT COUNT(*) FROM Room");
        $statementTotalRooms->execute();
        $totalRooms = $statementTotalRooms->fetchColumn();

        // Calculate percentage of ongoing rooms today
        if ($totalRooms > 0) {
            $percentageOngoingToday = ceil(($ongoingRoomsToday / $totalRooms) * 100);
        } else {
            $percentageOngoingToday = 0;
        }
        //Calculates New Bookings Percentage
        if ($totalBookings > 0) {
            $percentageTodayBookings = ceil(($bookings / $totalBookings) * 100);
        }else{
            $percentageTodayBookings = 0;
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
            <?php
                if($_SESSION["user"] -> User_Type == "Manager"){
                    echo'<img src="manager1.png" class="user-img">';
                }elseif($_SESSION["user"] -> User_Type == "Receptionist"){
                    echo'<img src="Receptionist.png" class="user-img">';
                }else{
                    echo'<img src="Cashier.png" class="user-img">';
                }
            ?>
            <div>
                <p class="bold"><?= $_SESSION["user"] -> First_Name; ?></p>
                <p><?= $_SESSION["user"] -> User_Type; ?></p>
            </div>
        </div>

        <ul>
            <li class="active"><a href="manager_dashboard.php" class="side-active"><i class="bx bxs-dashboard"></i><span class="nav-item">Dashboard</span></a> <span class="tooltip">Dashboard</span></li>
            <li><a href="manager_booking.php"><i class="bx bxs-book-bookmark"></i><span class="nav-item">Bookings</span></a> <span class="tooltip">Bookings</span></li>
            <li><a href="manager_reserve.php"><i class="bx bxs-calendar-plus"></i><span class="nav-item">+Reserve</span></a> <span class="tooltip">Reserve</span></li>
            <li><a href="manager_clients.php"><i class="bx bxs-user-plus"></i><span class="nav-item">+Client</span></a> <span class="tooltip">+Client</span></li>
            <li><a href="manager_rooms.php"><i class="bx bxs-book-add"></i><span class="nav-item">+Room</span></a> <span class="tooltip">+Room</span></li>
            <li><a href="manager_associates.php"><i class="bx bxs-group"></i><span class="nav-item">Associates</span></a> <span class="tooltip">Associates</span></li>
            <li><a href="#"><i class="bx bxs-cog"></i><span class="nav-item">Settings</span></a> <span class="tooltip">Settings</span></li>

            <li class="bottom"><a id="exit" href="#"><i class="bx bxs-log-out"></i><span class="nav-item">Exit</span></a> <span class="tooltip">Exit</span></li>
        </ul>
    </div>
    


    <script>
        let btn = document.querySelector('#sidebtn');
        let sidebar = document.querySelector('.sidebar');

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
                <h3>Dashboard</h3>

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
                    <a href="#">All Guests</a> <a href="#">Active Guests</a> <a href="#">Inactive Guests</a>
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

        <div class="dash">
            <div class="dash-items">
                <div class="dash-title-violet"><h3>New Bookings</h3><p class="number"><?php echo "$bookings";?></p></div>
                <div class="skill">
                    <div class="circular-progress-1 circular-progress">
                        <span class="progress-value-1 progress-value">0%</span>
                    </div>
                </div>
            </div>

            <div class="dash-items">
                <div class="dash-title-pink"><h3>Schedualed Rooms</h3><p class="number"><?php echo"$ongoingRoomsToday";?></p></div>
                <div class="skill">
                    <div class="circular-progress-2 circular-progress">
                        <span class="progress-value-2 progress-value">0%</span>
                    </div>
                </div>
            </div>

            <div class="dash-items">
                <div class="dash-title-green"><h3>Check In</h3><p class="number"><?php echo "$checkin";?></p></div>
                <div class="skill">
                    <span class="bx bx-log-in-circle dash-icon-green"></span>
                </div>
            </div>

            <div class="dash-items">
                <div class="dash-title-red"><h3>Check Out</h3><p class="number"><?php echo "$checkout";?></p></div>
                <div class="skill">
                    <span class="bx bx-log-out-circle dash-icon-red"></span>
                </div>
            </div>


            <script>
                function dashpie(perc="30", prog, val, color="#7d2ae8"){
                    let circularProgress = document.querySelector(`.circular-progress-${prog}`),
                        progressValue = document.querySelector(`.progress-value-${val}`);

                    let progressStartValue = 0,
                        progressEndValue = perc,
                        speed = 50;
                    let progress = setInterval(()=>{
                        progressStartValue++;
                        if (progressEndValue !== 0){
                            progressValue.textContent = `${progressStartValue}%`;
                            circularProgress.style.background = `conic-gradient(${color} ${progressStartValue * 3.6}deg, #ededed 0deg)`;

                            if(progressStartValue == progressEndValue){
                                clearInterval(progress);
                            }
                        }else{
                            progressValue.textContent = `${0}%`;
                            circularProgress.style.background = `conic-gradient(${color} ${0}deg, #ededed 0deg)`;
                        }
                    }, speed)
                }
                let bookings = <?php echo "$percentageTodayBookings";?>;
                let schrooms = <?php echo "$percentageOngoingToday";?>;
                dashpie(bookings, 1, 1);
                dashpie(schrooms, 2, 2, '#d6407f');
            </script>

        </div>

        <div class="dash">
            <div class="dash-items-second">
                <div class="dash-item">
                    <h4>Available Room Today</h4>
                    <div>
                        <div class="progress-bar"><span data-width="80%"></span></div><h3>200</h3>
                    </div>
                </div>
                <div class="dash-item"><h4>Sold Out Room Today</h4></div>
            </div>

            <div class="calendar">
                <p>$i</p>
            </div>

            <script>
                const spans = document.querySelectorAll('.progress-bar span');
                spans.forEach((span)=>{
                    for($i=0; $i)
                    span.style.width = span.dataset.width;
                    span.innerHTML = span.dataset.width;
                });
            </script>
        </div>


    </div>

</body>
</html>