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
    
    //REGESTERS A NEW RATE
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_rate"])) {
        $required_fields = ["basic_price_night", "basic_price_stay"];
        $errors = [];
    
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = ucfirst($field) . " is required";
            }
        }
    
        if (count($errors) > 0) {
            $_SESSION['rate_message'] = "error";
            header('Location: manager_rooms_rate.php');
            exit();
        } else {
            $bpnight = isset($_POST['basic_price_night']) ? round(floatval($_POST['basic_price_night']), 2) : null;
            $bpstay = isset($_POST['basic_price_stay']) ? round(floatval($_POST['basic_price_stay']), 2) : null;
            $pnight = isset($_POST['price_night']) ? round(floatval($_POST['price_night']), 2) : null;
            $pstay = isset($_POST['price_stay']) ? round(floatval($_POST['price_stay']), 2) : null;
    
            $statement = $connect->prepare("INSERT INTO room_rate (Base_Price_Per_Night, Base_Price_Per_Stay, Night_Price, Stay_Price)
            VALUES (:b_p_night, :b_p_stay, :p_night, :p_stay)");
            $statement->execute([
                'b_p_night' => $bpnight,
                'b_p_stay' => $bpstay,
                'p_night' => $pnight,
                'p_stay' => $pstay,
            ]);
    
            $_SESSION['rate_message'] = "success";
            header('Location: manager_rooms_rate.php');
            exit();
        }
    }


    // DELETES ROOM TYPE CARD
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_rate'])) {
        $ID = $_POST['card_id'];

        $statement = $connect->prepare("DELETE FROM room_rate WHERE Id_Rate = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);
        
        if ($statement->execute()) {
            $_SESSION['rate_message'] = "success";
        } else {
            $_SESSION['rate_message'] = "error";
        }
        
        // Redirect back to the same page after deletion
        header('Location: manager_rooms_rate.php');
        exit();
    }


    // Modify ROOM TYPE CARDS
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirm"])) {
        $id = $_POST["card_id"];
        $basicnight = trim($_POST['b_p_night']);
        $basicstay = trim(($_POST['b_p_stay']));
        $night = trim($_POST['p_night']);
        $stay = trim($_POST['p_stay']);
    
        $statement = $connect->prepare("UPDATE room_rate SET 
        Base_Price_Per_Night = :b_p_night,
        Base_Price_Per_Stay = :b_p_stay,
        Night_Price = :p_night,
        Stay_Price = :p_stay 
        WHERE Id_Rate = :id");
    
        $statement->bindParam(':b_p_night', $basicnight);
        $statement->bindParam(':b_p_stay', $basicstay);
        $statement->bindParam(':p_night', $night);
        $statement->bindParam(':p_stay', $stay);
        $statement->bindParam(':id', $id);
    
        // Execute the update
        if ($statement->execute()) {
            $_SESSION['rate_message'] = "success";
        } else {
            $_SESSION['rate_message'] = "error";
        }
    
        // Redirect after update
        header('Location: manager_rooms_rate.php');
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
                    <a href="manager_capacity_list.php">Capacity List</a>
                    <a href="manager_rooms_rate.php" class="items-active">Room Rate</a>
                    <a href="manager_rate_list.php">Rate List</a>
                </div >

                <div id="report">
                    <a href="#"><i class="bx bxs-report"></i>Generate Report</a>
                </div>
            </div>
        </div>


        <div class="add-client">
            <form method="post">
                <div class="extend1">
                    <div>
                        <label for="basic_price_night" id="b_price_night">Basic Price Night:</label>
                        <input type="number" name="basic_price_night" id="basic_price_night" step="0.01" min="0" oninput="validateDecimal(this)" placeholder="Basic Price Night">
                    </div>
                    <div>
                        <label for="basic_price_stay" id="b_price_stay">Basic Price Stay:</label>
                        <input type="number" name="basic_price_stay" id="basic_price_stay" step="0.01" min="0" oninput="validateDecimal(this)" placeholder="Basic Price Stay">
                    </div>
                </div>

                <div class="extend1">
                    <div>
                        <label for="price_night" id="p_night">New Price Night:</label>
                        <input type="number" name="price_night" id="price_night" step="0.01" min="0" oninput="validateDecimal(this)" placeholder="New Price Night">
                    </div>
                    <div>
                        <label for="price_stay" id="p_stay">New Price Stay:</label>
                        <input type="number" name="price_stay" id="price_stay" step="0.01" min="0" oninput="validateDecimal(this)" placeholder="New Price Stay">
                    </div>
                </div>

                
                <div class="btns">
                    <button class="btn" type="submit" name="register_rate" id="register_rate" >Create</button><button type="rest">Clear</button>
                </div>
            </form>
        </div>

        <!-- <div class="list-assoc">
            <div class="thead">
                <div>ID</div>
                <div>Basic Price Night</div>
                <div>Basic Price Stay</div>
                <div>Price Night</div>
                <div>Price Stay</div>
                <div>Action</div>
            </div>

            <?php
                //DISPLAY Rates IN CARD.
                $statement = $connect->prepare("SELECT * FROM room_rate");
                $statement->execute();
                $roomrates = $statement->fetchAll(PDO::FETCH_OBJ);
                
                foreach ($roomrates as $roomrate) {
                    echo "<form method='post'>
                        <div class='card' id='card-{$roomrate->Id_Rate}' style='border-right:8px solid #904cd6;'>
                            <div class='card-content'>
                                <div>" . htmlspecialchars($roomrate->Id_Rate) . "</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($roomrate->Base_Price_Per_Night) . " MAD</div>
                                <div style='font-weight:bold;'>" . htmlspecialchars($roomrate->Base_Price_Per_Stay) . " MAD</div>
                                <div>" . htmlspecialchars($roomrate->Night_Price) . " MAD</div>
                                <div>" . htmlspecialchars($roomrate->Stay_Price) . " MAD</div>
                                <div>
                                    <input type='hidden' name='card_id' value='{$roomrate->Id_Rate}'>
                                    <button class='status-blue' type='button' onclick='modify_rate({$roomrate->Id_Rate})'><i class='bx bx-pencil'></i> Edit</button>
                                    <button class='status-red' name='delete_rate'><i class='bx bxs-trash-alt'></i> Delete</button>                                            
                                </div>
                            </div>
                        </div></form>
                    ";
                }
                
            ?>
            
        </div> -->

        <div id="box" class="box"></div>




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

        function delete_rate(clientid){
            const card = document.getElementById('card-'+ clientid);
            if(card){
                card.remove();
            }
        }

        function modify_rate(roomtype_id) {
            const card = document.getElementById('card-' + roomtype_id);
            if (card) {
                // Extract current values from the card
                const id = card.querySelector('div:nth-child(1)').innerText.trim();
                const basicnight = card.querySelector('div:nth-child(2)').innerText.trim();
                const basicstay = card.querySelector('div:nth-child(3)').innerText.trim();
                const night = card.querySelector('div:nth-child(4)').innerText.trim();
                const stay = card.querySelector('div:nth-child(5)').innerText.trim();
                
                // Create form elements for editing
                card.innerHTML = `<form method='post'>
                    <div class='card' id='card-${id}'>
                        <div class='card-content'>
                            <div><input class='modinp' type="hidden" name="card_id" value="${id}" readonly="readonly"></div>
                            <div><input class='modinp' type="number" name="b_p_night" placeholder="Basic Price Per Night" value="${basicnight}"></div>
                            <div><input class='modinp' type="number" name="b_p_stay" placeholder="Basic Price Per Stay" value="${basicstay}"></div>
                            <div><input class='modinp' type="number" name="p_night" placeholder="New Price Per Night" value="${night}"></div>
                            <div><input class='modinp' type="number" name="p_stay" placeholder="New Price Per Stay" value="${stay}"></div>

                            <div><button type="submit" class='status-green' name='confirm'><i class='bx bx-check'></i> Update</button></div>
                        </div>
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
            validateInput(document.getElementById('basic_price_night'), document.getElementById('b_price_night'));
            validateInput(document.getElementById('basic_price_stay'), document.getElementById('b_price_stay'));

            
        });


        <?php
            if (isset($_SESSION['rate_message'])) {
                if ($_SESSION['rate_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['rate_message']);
            }
        ?>
    </script>


</body>
</html>