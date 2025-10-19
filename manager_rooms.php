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
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_room"])) {
        $required_fields = ["roomnum", "numkids", "roomfloor", "reinforcement", "bednum", "typeroom", "capacity", "rate"];
        $errors = [];
        
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = ucfirst($field) . " is required";
            }
        }

        if (count($errors) > 0) {
            $_SESSION['addroom_message'] = "error";
            header('Location: manager_rooms.php');
            exit();
        } else {
            $roomnum = trim($_POST['roomnum']);
            $numkids = (int)abs(trim($_POST['numkids']));
            $reinforcement = (int)abs(trim($_POST['reinforcement']));
            $roomfloor = (int)abs(trim($_POST['roomfloor']));
            $beds = (int)abs(trim($_POST['bednum']));
            $type = (int)abs(trim($_POST['typeroom']));
            $capacity = (int)abs(trim($_POST['capacity']));
            $rate = (int)abs(trim($_POST['rate']));
            $roompic = file_get_contents($_FILES['roompic']['tmp_name']);

    
            // Insert room details
            $statement = $connect->prepare("INSERT INTO room (Room_Number, Number_Of_Adults_Children, Room_Reinforcement, Room_Floor, Room_Photo, Number_Of_Beds, Id_RoomType, Id_Capacity, Id_Rate)
                VALUES (:roomnum, :numkids, :reinforcement, :roomfloor, :roompic, :bednum, :typeroom, :capacity, :rate)");
            $statement->execute([
                'roomnum' => $roomnum,
                'numkids' => $numkids,
                'reinforcement' => $reinforcement,
                'roomfloor' => $roomfloor,
                'roompic' => $roompic,
                'bednum' => $beds,
                'typeroom' => $type,
                'capacity' => $capacity,
                'rate' => $rate
            ]);
    
            $_SESSION['addroom_message'] = "success";
            header('Location: manager_rooms.php');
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
                    <a href="manager_rooms.php" class="items-active">Room</a>
                    <a href="manager_rooms_modify.php">Modify Room</a>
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

        <div class="add-client">
            <form method="post" enctype="multipart/form-data">
                <h3 class="hello">New Room</h3>

                <div class="extend1">
                    <div>
                        <label for="roomnum" id="labelnum">Room Number:</label>
                        <input type="text" name="roomnum" id="roomnum" placeholder="Room Number">
                    </div>
                    <div>
                        <label for="numkids" id="labelkids">Number of Children:</label>
                        <input type="number" name="numkids" id="numkids" placeholder="Number of Children">
                    </div>
                    <div>
                        <label for="roomfloor" id="labelfloor">Room Floor:</label>
                        <input type="number" name="roomfloor" id="roomfloor" placeholder="Room Floor">
                    </div>
                </div>

                <div class="extend2">
                    <label id="labelreinforce">Reinforcement:</label>
                    <div class="radiogender">
                        <div><input type="radio" id="Tforce"  name="reinforcement" value="1"><label for="Tforce">Yes</label></div>
                        <div><input type="radio" id="Fforce" name="reinforcement" value="0"><label for="Fforce">No</label></div>
                    </div>
                </div>

                <div class="extend2">
                    <label for="beds" id="labelbeds">Number of Beds:</label>
                    <input type="number" name="bednum" id="beds" placeholder="Number of Beds">
                </div>

                <div class="extend1">
                
                    <div class="extend2">
                        <label for="type" id="labeltype">Room Type:</label>
                        <select name="typeroom" id="type">
                            <option value="">--</option>
                                <?php                                
                                    //DISPLAY ROOM Type IN LIST.
                                    $statement = $connect->prepare("SELECT * FROM room_type");
                                    $statement->execute();
                                    $roomtypes = $statement->fetchAll(PDO::FETCH_OBJ);
                                    
                                    foreach ($roomtypes as $roomtype) {
                                        echo "<option value='" . htmlspecialchars($roomtype->Id_RoomType) . "'>" . htmlspecialchars($roomtype->Room_Type) . "</option>";
                                    }
                                ?>
                        </select>
                    </div>
                
                    <div class="extend2">
                        <label for="capacity" id="labelcapacity">Room Capacity:</label>
                        <select name="capacity" id="capacity">
                            <option value="">--</option>
                                <?php
                                    //DISPLAY ROOM CAPACITY IN LIST.
                                    $statement = $connect->prepare("SELECT * FROM room_capacity");
                                    $statement->execute();
                                    $roomcapacities = $statement->fetchAll(PDO::FETCH_OBJ);
                                    
                                    foreach ($roomcapacities as $roomcapacity) {
                                        echo "<option value='" . htmlspecialchars($roomcapacity->Id_Capacity) . "'>" . htmlspecialchars($roomcapacity->Capacity_Title) . "</option>";
                                    }
                                    ?>
                        </select>
                    </div>
                
                    <div class="extend2">
                        <label for="rate" id="labelrate">Room Rate:</label>
                        <select name="rate" id="rate">
                                <option value="">--</option>
                                <?php
                                    //DISPLAY ROOM Rate IN LIST.
                                    $statement = $connect->prepare("SELECT * FROM room_rate");
                                    $statement->execute();
                                    $roomrates = $statement->fetchAll(PDO::FETCH_OBJ);
                                    
                                    foreach ($roomrates as $roomrate) {
                                        echo "<option value='" . htmlspecialchars($roomrate->Id_Rate) . "'> Night: &nbsp;&nbsp;&nbsp;&nbsp;" . htmlspecialchars($roomrate->Base_Price_Per_Night) .  " MAD &nbsp;&nbsp;&nbsp;&nbsp; Stay: &nbsp;&nbsp;&nbsp;&nbsp;" . htmlspecialchars($roomrate->Base_Price_Per_Stay) . " MAD</option>";
                                    }
                                    ?>
                        </select>
                    </div>
                
                </div>
                
                <div class="extend2">
                    <label for="roompic" id="labelpic">Room Picture:</label>
                    <input type="file" name="roompic" id="roompic" accept=".jpg, .jpeg, .png, image/jpeg, image/png"><label class="roompic" for="roompic" id="uploadLabel">Upload Picture</label>
                </div>
                
                <div class="btns">
                    <button class="btn" type="submit" name="register_room" id="register">Create</button>
                    <button type="reset">Clear</button>
                </div>
            </form>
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

        function validateroom(inputElement, labelElement) {
            function checkInput() {
                let errorElement = labelElement.querySelector('.error');
                
                // For radio buttons
                if (inputElement.type === 'radio') {
                    const radioGroup = document.querySelectorAll(`input[name='${inputElement.name}']`);
                    let isChecked = false;
                    radioGroup.forEach(radio => {
                        if (radio.checked) {
                            isChecked = true;
                        }
                    });
                    if (!isChecked) {
                        if (!errorElement) {
                            errorElement = document.createElement('span');
                            errorElement.className = 'error';
                            errorElement.textContent = ' *';
                            labelElement.appendChild(errorElement);
                        }
                        return;
                    }
                }

                // For select dropdowns
                if (inputElement.tagName.toLowerCase() === 'select') {
                    if (inputElement.value.trim() === '') {
                        if (!errorElement) {
                            errorElement = document.createElement('span');
                            errorElement.className = 'error';
                            errorElement.textContent = ' *';
                            labelElement.appendChild(errorElement);
                        }
                        return;
                    }
                }

                // For text inputs and other elements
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
        document.addEventListener('DOMContentLoaded', function() {
            validateroom(document.getElementById('roomnum'), document.getElementById('labelnum'));
            validateroom(document.getElementById('numkids'), document.getElementById('labelkids'));
            validateroom(document.getElementById('roomfloor'), document.getElementById('labelfloor'));
            validateroom(document.getElementById('Tforce'), document.getElementById('labelreinforce'));
            validateroom(document.getElementById('Fforce'), document.getElementById('labelreinforce'));
            validateroom(document.getElementById('beds'), document.getElementById('labelbeds'));
            validateroom(document.getElementById('type'), document.getElementById('labeltype'));
            validateroom(document.getElementById('capacity'), document.getElementById('labelcapacity'));
            validateroom(document.getElementById('rate'), document.getElementById('labelrate'));

            // Additional validation for radio buttons
            const radioGroups = document.querySelectorAll('input[type="radio"]');
            radioGroups.forEach(radio => {

                validateroom(radio, label);
            });

            // Additional validation for select dropdowns
            const selects = document.querySelectorAll('select');
            selects.forEach(select => {
                const label = document.querySelector(`label[for='${select.id}']`);
                validateroom(select, label);
            });
        });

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
            if (isset($_SESSION['addroom_message'])) {
                if ($_SESSION['addroom_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['addroom_message']);
            }
        ?>
        
    </script>
</body>
</html>