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
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_capacity'])) {
        $ID = $_POST['card_id'];
        try{
        $statement = $connect->prepare("DELETE FROM room_capacity WHERE Id_Capacity = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);
        
        if ($statement->execute()) {
            $_SESSION['capacity_message'] = "success";
        } else {
            $_SESSION['capacity_message'] = "error";
        }
        
        // Redirect back to the same page after deletion
        header('Location: manager_capacity_list.php');
        exit();
        }catch(PDOException $exception){
            $_SESSION['capacity_message'] = "error";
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
        header('Location: manager_capacity_list.php');
        exit();
    }

    // Selecting the number of res from table.
    $statement = $connect->query('SELECT COUNT(*) FROM room_capacity');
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
                    <a href="manager_type_list.php">Type List</a>
                    <a href="manager_rooms_capacity.php">Room Capacity</a>
                    <a href="manager_capacity_list.php" class="items-active">Capacity List</a>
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
                <div>ID</div>
                <div>Title Capacity</div>
                <div>Capacity Number</div>
                <div>Action</div>
            </div>

            <?php
                //DISPLAY CLIENTS IN CARD.
                $statement = $connect->prepare("SELECT * FROM room_capacity LIMIT :limit OFFSET :offset");
                $statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
                $statement->execute();
                $roomcapacities = $statement->fetchAll(PDO::FETCH_OBJ);
                
                foreach ($roomcapacities as $roomcapacity) {
                    echo "<form method='post'>
                        <div class='card' id='card-{$roomcapacity->Id_Capacity}' style='border-right:8px solid #904cd6;'>
                            <div class='card-content'>
                                <div>" . htmlspecialchars($roomcapacity->Id_Capacity) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($roomcapacity->Capacity_Title) . "</div>
                                <div>" . htmlspecialchars($roomcapacity->Capacity_Number) . "</div>
                                <div>                                            
                                    <input type='hidden' name='card_id' value='{$roomcapacity->Id_Capacity}'>
                                    <button class='status-blue' type='button' onclick='modify_capacity({$roomcapacity->Id_Capacity})'><i class='bx bx-pencil'></i> Edit</button>
                                    <button class='status-red' name='delete_capacity'><i class='bx bxs-trash-alt'></i> Delete</button>                                            
                                </div>
                            </div>
                        </div></form>
                    ";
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

        function delete_capacity(clientid){
            const card = document.getElementById('card-'+ clientid);
            if(card){
                card.remove();
            }
        }

        function modify_capacity(roomtype_id) {
            const card = document.getElementById('card-' + roomtype_id);
            if (card) {
                // Extract current values from the card
                const id = card.querySelector('div:nth-child(1)').innerText.trim();
                const basicnight = card.querySelector('div:nth-child(2)').innerText.trim();
                const basicstay = card.querySelector('div:nth-child(3)').innerText.trim();
                
                // Create form elements for editing
                card.innerHTML = `<form method='post'>
                    
                        <div class='card-content'>
                            <div><input class='modinp' type="hidden" name="card_id" value="${id}" readonly="readonly"></div>
                            <div><input class='modinp' type="text" name="ctitle" placeholder="Basic Price Per Night" value="${basicnight}"></div>
                            <div><input class='modinp' type="number" name="cnum" placeholder="Basic Price Per Stay" value="${basicstay}"></div>

                            <div><button type="submit" class='status-green' name='confirm'><i class='bx bx-check'></i> Update</button></div>
                        </div>
                    
                </form>`;
            }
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
            validateInput(document.getElementById('roomtitle'), document.getElementById('room_title_capacity'));
            validateInput(document.getElementById('capacity'), document.getElementById('room_capacity_num'));
            
        });


        <?php
            if (isset($_SESSION['capacity_message'])) {
                if ($_SESSION['capacity_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['capacity_message']);
            }
        ?>
</script>



</body>
</html>