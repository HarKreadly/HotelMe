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
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_room'])) {
        $ID = $_POST['card_id'];

        $statement = $connect->prepare("SELECT * FROM reservation WHERE Id_Room = ?");
        $statement->execute([$ID]);

        if($statement->rowCount() > 0){
            $_SESSION['roomlist_message'] = "error";
        }else{
        // Delete the client from the database
        $statement = $connect->prepare("DELETE FROM room WHERE Id_Room = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);
        
        if ($statement->execute()) {
            $_SESSION['roomlist_message'] = "success";
        } else {
            $_SESSION['roomlist_message'] = "error";
        }
        
        // Redirect back to the same page after deletion
        header('Location: manager_rooms_modify.php');
        exit();
    }
    }

    // Modify ROOM TYPE CARDS
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirm"])) {
            $id = $_POST["card_id"];
            $capacitytitle = trim(strtoupper($_POST['ctitle']));
            $basicstay = trim(($_POST['cnum']));
    
        
            $statement = $connect->prepare("UPDATE room_capacity SET 
            Capacity_Title = :ctitle,
            Capacity_Number = :cnum
            WHERE Id_Capacity = :id");
        
            $statement->bindParam(':ctitle', $capacitytitle);
            $statement->bindParam(':cnum', $basicstay);
            $statement->bindParam(':id', $id);
        
            // Execute the update
            if ($statement->execute()) {
                $_SESSION['capacity_message'] = "success";
            } else {
                $_SESSION['capacity_message'] = "error";
            }
        
            // Redirect after update
            header('Location: manager_rooms_capacity.php');
            exit();
        }

    
    // Selecting the number of res from table.
        $statement = $connect->query('SELECT COUNT(*) FROM room');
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
            <li><a href="manager_rooms.php" class="side-active"><i class="bx bxs-book-add"></i><span class="nav-item">+Room</span></a> <span class="tooltip">+Room</span></li>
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
                <h3>Rooms Managment</h3>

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
                    <a href="manager_rooms.php">Room</a>
                    <a href="manager_rooms_modify.php" class="items-active">Modify Room</a>
                    <a href="manager_rooms_type.php">Room Type</a>
                    <a href="manager_type_list.php">Type List</a>
                    <a href="manager_rooms_capacity.php">Room Capacity</a>
                    <a href="manager_capacity_list.php">Capacity List</a>
                    <a href="manager_rooms_rate.php">Room Rate</a>
                    <a href="manager_rate_list.php">Rate List</a>
                </div >

                <div id="report">
                    <a href="#"><i class="bx bxs-report"></i>Generate Report</a>
                </div>
            </div>
        </div>

        <div class="list-assoc">
            <div class="thead">
                <div style='display:none;'>ID</div>
                <div>Picture</div>
                <div>Room Number</div>
                <div>Number of children</div>
                <div>Room Floor</div>
                <div>Rienforcment</div>
                <div>Number of Beds</div>
                <div>Room Type</div>
                <div>Room Capacity</div>
                <div>Night Price</div>
                <div>Stay Price</div>
                <div>Action</div>
            </div>

            <?php
                //DISPLAY CLIENTS IN CARD.
            
                $statement = $connect->prepare("SELECT r.*, rt.Room_Type, rt.Room_Type_Photo, rr.Base_Price_Per_Night, rr.Base_Price_Per_Stay, c.Capacity_Title, c.Capacity_Number
                FROM Room r
                INNER JOIN Room_Type rt ON r.Id_RoomType = rt.Id_RoomType
                INNER JOIN Room_Rate rr ON r.Id_Rate = rr.Id_Rate
                INNER JOIN Room_Capacity c ON r.Id_Capacity = c.Id_Capacity LIMIT :limit OFFSET :offset");
                $statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
                $statement->execute();
                $rooms = $statement->fetchAll(PDO::FETCH_OBJ);

                foreach ($rooms as $room) {
                    echo "<form method='post'>
                        <div class='card' id='card-{$room->Id_Room}' style='border-right:8px solid #904cd6;'>
                            <div class='card-content'>
                                <div style='display:none;'>" . htmlspecialchars($room->Id_Room) . "</div>
                                <div><img class='image' src='data:image/jpeg;base64," . base64_encode($room->Room_Photo) . "' alt='Room Image' style='height:80px;'></div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($room->Room_Number) . "</div>
                                <div>" . htmlspecialchars($room->Number_Of_Adults_Children) . "</div>
                                <div>" . htmlspecialchars($room->Room_Floor) . "</div>
                                <div>" . htmlspecialchars($room->Room_Reinforcement ? 'Yes' : 'No') . "</div>
                                <div>" . htmlspecialchars($room->Number_Of_Beds) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($room->Room_Type) . "</div> 
                                <div>" . htmlspecialchars($room->Capacity_Number) . " Person</div> 
                                <div style='font-weight:bold;'>" . htmlspecialchars($room->Base_Price_Per_Night) . " MAD</div> 
                                <div style='font-weight:bold;'>" . htmlspecialchars($room->Base_Price_Per_Stay) . " MAD</div> 
                                <div>                                            
                                    <input type='hidden' name='card_id' value='{$room->Id_Room}'>
                                    <button class='status-red' name='delete_room'><i class='bx bxs-trash-alt'></i> Delete</button>                                            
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

        function modify_rate(roomtype_id) {
            const card = document.getElementById('card-' + roomtype_id);
            if (card) {
                // Extract current values from the card
                const id = card.querySelector('div:nth-child(1)').innerText.trim();
                const pic = card.querySelector('div:nth-child(2)').innerText.trim();
                const room_num = card.querySelector('div:nth-child(3)').innerText.trim();
                const kids = card.querySelector('div:nth-child(4)').innerText.trim();
                const floor = card.querySelector('div:nth-child(5)').innerText.trim();
                const bed = card.querySelector('div:nth-child(6)').innerText.trim();
                const rienf = card.querySelector('div:nth-child(7)').innerText.trim();
                const type = card.querySelector('div:nth-child(8)').innerText.trim();
                const capacity = card.querySelector('div:nth-child(9)').innerText.trim();
                const rate = card.querySelector('div:nth-child(10)').innerText.trim();
                
                
                // Create form elements for editing
                card.innerHTML = `<form method='post'>
                    <div class='card' id='card-${id}'>
                        <div class='card-content'>
                            <div><input class='modinp' type="hidden" name="card_id" value="${id}" readonly="readonly"></div>
                            <div><input class='modinp' type="number" name="b_p_night" placeholder="Basic Price Per Night" value="${basicnight}"></div>
                            <div><input class='modinp' type="number" name="b_p_stay" placeholder="Basic Price Per Stay" value="${basicstay}"></div>
                            <div><input class='modinp' type="number" name="p_night" placeholder="Price Per Night" value="${night}"></div>
                            <div><input class='modinp' type="number" name="p_stay" placeholder="Price Per Stay" value="${stay}"></div>

                            <div><button type="submit" class='status-green' name='confirm'><i class='bx bx-check'></i></button></div>
                        </div>
                    </div>
                </form>`;
            }
        }



        <?php
            if (isset($_SESSION['roomlist_message'])) {
                if ($_SESSION['roomlist_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['roomlist_message']);
            }
        ?>
    </script>

</body>
</html>