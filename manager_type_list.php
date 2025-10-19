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


    // Modify ROOM TYPE CARDS
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirm"])) {
        $id = $_POST["card_id"];
        $roomtype = trim(strtoupper($_POST['roomtype']));
        $description = trim(ucwords(strtolower($_POST['description'])));
    
        // Check if a new file was uploaded
        if (isset($_FILES['roompic'])) {
            $roompic = file_get_contents($_FILES['roompic']['tmp_name']);
        } else {
            // Fetch the current photo from the database if no new photo was uploaded
            $statement = $connect->prepare("SELECT Room_Type_Photo FROM room_type WHERE Id_RoomType = :id");
            $statement->execute(['id' => $id]);
            $roompic = $statement->fetchColumn();
        }
    
        // Prepare update statement
        $statement = $connect->prepare("
            UPDATE room_type 
            SET Room_Type = :rtype, 
                Room_Type_Photo = :roompic, 
                Description = :desc
            WHERE Id_RoomType = :id
        ");
    
        // Bind parameters
        $statement->bindParam(':rtype', $roomtype);
        $statement->bindParam(':roompic', $roompic, PDO::PARAM_LOB); // Use PDO::PARAM_LOB for binary data
        $statement->bindParam(':desc', $description);
        $statement->bindParam(':id', $id);
    
        // Execute the update
        if ($statement->execute()) {
            $_SESSION['roomtype_message'] = "success";
        } else {
            $_SESSION['roomtype_message'] = "error";
        }
    
        // Redirect after update
        header('Location: manager_type_list.php');
        exit();
    }


    // DELETES ROOM TYPE CARD
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_roomtype'])) {
        $ID = $_POST['card_id'];


        $statement = $connect->prepare("SELECT * FROM room INNER JOIN room_type ON room.Id_RoomType = room_type.Id_RoomType WHERE Id_Room = ?");
        $statement->execute([$ID]);

        if($statement->rowCount() > 0){
            $_SESSION['roomtype_message'] = "error";
        }else{
        // Delete the client from the database
        $statement = $connect->prepare("DELETE FROM room_type WHERE Id_RoomType = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);
        
        if ($statement->execute()) {
            $_SESSION['roomtype_message'] = "success";
        } else {
            $_SESSION['roomtype_message'] = "error";
        }
        
        // Redirect back to the same page after deletion
        header('Location: manager_type_list.php');
        exit();
    }
    }

        // Selecting the number of res from table.
        $statement = $connect->query('SELECT COUNT(*) FROM room_type');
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
                    <a href="manager_rooms_modify.php">Modify Room</a>
                    <a href="manager_rooms_type.php">Room Type</a>
                    <a href="manager_type_list.php" class="items-active">Type List</a>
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



        <!-- <div class="add-client">
            <form method="post" enctype="multipart/form-data">
                <div class="extend1">
                    <div>
                        <label for="roomtype" id="labeltype">Room Type:</label>
                        <input type="text" name="roomtype" id="roomtype" placeholder="Room Type">
                    </div>
                    <div>
                        <label for="roompic" id="labelpic">Room Picture:</label>
                        <input type="file" name="roompic" id="roompic" accept=".jpg, .jpeg, .png, image/jpeg, image/png"><label class="roompic" for="roompic" id="uploadLabel">Upload Picture</label>
                    </div>
                </div>

                <div class="extend2">
                    <label for="description" id="labeldesc">Description:</label>
                    <textarea name="description" id="description" placeholder="Description" style="height:100px;"></textarea>
                </div>

                
                <div class="btns">
                    <button class="btn" type="submit" name="register_room_type">Create</button><button type="rest">Clear</button>
                </div>
            </form>
        </div> -->

        <div class="list-assoc">
            <div class="thead">
                <div style='display:none;'>ID</div>
                <div>Room Type</div>
                <div>Description</div>
                <div>Photo</div>
                <div>Action</div>
            </div>
        
            <?php
                //DISPLAY CLIENTS IN CARD.
            
                $statement = $connect->prepare("SELECT * FROM room_type LIMIT :limit OFFSET :offset");
                $statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
                $statement->execute();
                $roomtypes = $statement->fetchAll(PDO::FETCH_OBJ);
                
                foreach ($roomtypes as $roomtype) {
                    echo "<form method='post'>
                        <div class='card' id='card-{$roomtype->Id_RoomType}' style='border-right:8px solid #904cd6;'>
                            <div class='card-content'>
                                <div style='display:none;'>" . htmlspecialchars($roomtype->Id_RoomType) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($roomtype->Room_Type) . "</div>
                                <div>" . htmlspecialchars($roomtype->Description) . "</div>
                                <div><img class='image' src='data:image/jpeg;base64," . base64_encode($roomtype->Room_Type_Photo) . "' alt='Room Image' style='height:80px;'></div>
                                <div>
                                    <input type='hidden' name='card_id' value='{$roomtype->Id_RoomType}'>
                                    <button class='status-blue' type='button' onclick='modify_roomtype({$roomtype->Id_RoomType})'><i class='bx bx-pencil'></i> Edit</button>
                                    <button class='status-red' name='delete_roomtype'><i class='bx bxs-trash-alt'></i> Delete</button>                                            
                                </div>
                            </div>
                        </div></form>
                    ";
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
            validateInput(document.getElementById('roomtype'), document.getElementById('labeltype'));
            validateInput(document.getElementById('description'), document.getElementById('labeldesc'));
            
        });

        function modify_roomtype(roomtype_id) {
            const card = document.getElementById('card-' + roomtype_id);
            if (card) {
                // Extract current values from the card
                const id = roomtype_id;
                const roomtype = card.querySelector('div:nth-child(2)').innerText.trim();
                const description = card.querySelector('div:nth-child(3)').innerText.trim();
                
                // Create form elements for editing
                card.innerHTML = `<form method='post' enctype='multipart/form-data'>
                    
                        <div class='card-content'>
                            <div><input class='modinp' type="hidden" name="card_id" value="${id}" readonly="readonly"></div>
                            <div><input class='modinp' type="text" name="roomtype" placeholder="Room Type" value="${roomtype}"></div>
                            <div><textarea class='modinp' name="description" placeholder="Description">${description}</textarea></div>
                            <div><input class='modinp' type="file" name="roompic" id="roompic" ><label class="roompic" for="roompic">Upload Picture</label></div>
                            
                            <div><button type="submit" class='status-green' name='confirm'><i class='bx bx-check'></i> Update</button></div>
                        </div>
                    
                </form>`;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('roompic');
            const uploadLabel = document.getElementById('uploadLabel');

            fileInput.addEventListener('change', function() {
                if (fileInput.files.length > 0) {
                    uploadLabel.innerHTML = `<i class="bx bx-check"></i><span> Uploaded Successfully!</span>`;
                    uploadLabel.classList.add('green');
                }
            });
        });

        <?php
            if (isset($_SESSION['roomtype_message'])) {
                if ($_SESSION['roomtype_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['roomtype_message']);
            }
        ?>
    </script>


</body>
</html>