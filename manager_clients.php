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
    
    //REGISTERS A NEW CLIENT
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_client"])) {
        $required_fields = ["name", "gender", "birth", "country", "city", "address", "phone", "email", "other"];
        $errors = [];
    
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = ucfirst($field) . " is required";
            }
        }
    
        if (count($errors) > 0) {
            $_SESSION['addclient_message'] = "error";
            echo "<script>validateForm()<script>";
            header('Location: manager_clients.php');
            exit();
        } else {
            $name = trim(ucwords(strtolower($_POST['name'])));
            $gender = $_POST['gender'];
            $birth = $_POST['birth'];
            $country = trim(ucwords(strtolower($_POST['country'])));
            $city = trim(ucwords(strtolower($_POST['city'])));
            $address = trim(ucwords(strtolower($_POST['address'])));
            $phone = trim($_POST['phone']);
            $email = trim(strtolower($_POST['email']));
            $other = trim($_POST['other']);
    
            $currentDate = new DateTime();
            $userDate = new DateTime($birth);
            $date = $currentDate->diff($userDate);
            $age = $date->y;
    
            $statement = $connect->prepare("INSERT INTO client (Full_Name, Gender, Birth_Date, Age, Country, City, Address, Phone, Email, Other_Details)
            VALUES (:fname, :gender, :birth, :age, :country, :city, :address, :phone, :email, :other)");
            $statement->execute([
                'fname' => $name,
                'gender' => $gender,
                'birth' => $birth,
                'age' => $age,
                'country' => $country,
                'city' => $city,
                'address' => $address,
                'phone' => $phone,
                'email' => $email,
                'other' => $other
            ]);
    
            $_SESSION['addclient_message'] = "success";
            header('Location: manager_clients.php');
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
            <li><a href="manager_clients.php" class="side-active"><i class="bx bxs-user-plus"></i><span class="nav-item">+Client</span></a> <span class="tooltip">+Client</span></li>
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


    <div class="main-content">
        <div class="container">
            <main class="nav">
                <h3>Client Managment</h3>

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
                    <a href="manager_clients.php" class="items-active">Add Client</a><a href="manager_clients_modify.php">Modify Client</a>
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

        <div class="add-client">
            <form method="post">
                <h3 class="hello">Add New Client</h3>
                <div class="extend2">
                        <label for="name" id="labelname">Full Name:</label>
                        <input type="text" name="name" id="name" placeholder="Full Name">
                </div>

                <div class="extend2">
                    <label id="labelgender">Gender:</label>
                    <div class="radiogender">
                        <div><input type="radio" name="gender" id="male" value="Male"><label for="male">Male</label></div>
                        <div><input type="radio" name="gender" id="female" value="Female"><label for="female">Female</label></div>
                    </div>
                </div>

                <div class="extend2">
                    <label for="birth" id="labelbirth">Birthday:</label>
                    <input type="date" name="birth" id="birth">
                </div>

                <div class="extend1">
                    <div>
                        <label for="country" id="labelcountry">Country:</label>
                        <input type="text" name="country" id="country" placeholder="Country">
                    </div>
                    <div>
                        <label for="City" id="labelcity">City:</label>
                        <input type="text" name="city" id="city" placeholder="City">
                    </div>
                    <div>
                        <label for="type" id="labeladdress">Address:</label>
                        <input type="text" name="address" id="address" placeholder="Address">
                    </div>
                </div>

                <div class="extend1">

                    <div>
                        <label for="phone" id="labelphone">Phone Number:</label>
                        <input type="text" name="phone" id="phone" placeholder="Phone Number">
                    </div>
                    <div>
                        <label for="email" id="labelemail">E-mail:</label>
                        <input type="email" name="email" id="email" placeholder="E-mail">
                    </div>
                </div>
                <div class="extend2">
                    <label for="other" id="labelother">Other:</label>
                    <textarea name="other" id="other"></textarea>
                </div>


                <div class="btns">
                    <button class="btn" type="submit" name="register_client" id="register">Register Guest</button><button type="rest">Clear</button>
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

        function validateclient(inputElement, labelElement) {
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
            validateclient(document.getElementById('name'), document.getElementById('labelname'));
            validateclient(document.getElementById('male'), document.getElementById('labelgender'));
            validateclient(document.getElementById('female'), document.getElementById('labelgender'));
            validateclient(document.getElementById('birth'), document.getElementById('labelbirth'));
            validateclient(document.getElementById('country'), document.getElementById('labelcountry'));
            validateclient(document.getElementById('city'), document.getElementById('labelcity'));
            validateclient(document.getElementById('address'), document.getElementById('labeladdress'));
            validateclient(document.getElementById('phone'), document.getElementById('labelphone'));
            validateclient(document.getElementById('email'), document.getElementById('labelemail'));
            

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



        <?php
            if (isset($_SESSION['addclient_message'])) {
                if ($_SESSION['addclient_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                unset($_SESSION['addclient_message']);
            }
        ?>
        
    </script>
</body>
</html>