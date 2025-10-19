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


        // Deletes from table client
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_client'])) {
        $ID = $_POST['card_id'];

        $statement = $connect->prepare("SELECT * FROM reservation WHERE Id_Client = ?");
        $statement->execute([$ID]);

        if($statement->rowCount() > 0){
            $_SESSION['client_message'] = "error";
        }else{
            
                    // Delete the client from the database
        $statement = $connect->prepare("DELETE FROM client WHERE Id_Client = :id");
        $statement->bindParam(':id', $ID, PDO::PARAM_INT);
        
        if ($statement->execute()) {
            $_SESSION['client_message'] = "success";
        } else {
            $_SESSION['client_message'] = "error";
        }
        
        // Redirect back to the same page after deletion
        header('Location: manager_clients_modify.php');
        exit();
            
        }
    }

    //UPDATES USERS INFO
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirm"])) {
        $id = $_POST["card_id"];
        $fullName = trim(ucwords(strtolower($_POST['full_name'])));
        $gender = $_POST['gender'];
        $birth = $_POST['birthday'];
        $country = trim(ucwords(strtolower($_POST['country'])));
        $city = trim(ucwords(strtolower($_POST['city'])));
        $address = trim(ucwords(strtolower($_POST['address'])));
        $phone = trim($_POST['phone']);
        $email = trim(strtolower($_POST['email']));
        
        // Calculate age from birth date
        $currentDate = new DateTime();
        $userDate = new DateTime($birth);
        $dateDiff = $currentDate->diff($userDate);
        $age = $dateDiff->y;
        
        // Prepare update statement
        $statement = $connect->prepare("UPDATE client 
            SET Full_Name = :fname, 
                Gender = :gender, 
                Birth_Date = :birth, 
                Age = :age, 
                Country = :country, 
                City = :city, 
                Address = :address, 
                Phone = :phone, 
                Email = :email 
            WHERE Id_Client = :client_id
        ");
        
        // Bind parameters
        $statement->bindParam(':fname', $fullName);
        $statement->bindParam(':gender', $gender);
        $statement->bindParam(':birth', $birth);
        $statement->bindParam(':age', $age);
        $statement->bindParam(':country', $country);
        $statement->bindParam(':city', $city);
        $statement->bindParam(':address', $address);
        $statement->bindParam(':phone', $phone);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':client_id', $id, PDO::PARAM_INT);
        
        // Execute the update
        if ($statement->execute()) {
            $_SESSION['client_message'] = "success";
        } else {
            $_SESSION['client_message'] = "error";
            // Display error message
            echo "Error updating record: " . print_r($statement->errorInfo(), true);
        }
        
        // Redirect after update
        header('Location: manager_clients_modify.php');
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["Client"])){
        $client = $_POST["Client"];    
    }
    
    // Selecting the number of res from table.
    $statement = $connect->query('SELECT COUNT(*) FROM client');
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
                        <a href="manager_clients.php">Add Client</a><a href="manager_clients_modify.php" class="items-active">Modify Client</a>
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
                    <div>Full Name</div>
                    <div>Gender</div>
                    <div>Birthday</div>
                    <div>Age</div>
                    <div>Country</div>
                    <div>City</div>
                    <div>Address</div>
                    <div>Phone number</div>
                    <div>Email</div>
                    <div>Action</div>
                </div>
                
                
                <?php
                
                    //DISPLAY CLIENTS IN CARD.
                        $statement = $connect->prepare("SELECT * FROM client LIMIT :limit OFFSET :offset");
                        $statement->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
                        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
                        $statement->execute();
                        $users = $statement->fetchAll(PDO::FETCH_OBJ);
                        
                        foreach ($users as $user) {
                            echo "<form method='post'>
                                <div class='card' id='card-{$user->Id_Client}' style='border-right:8px solid #904cd6; height:70px;'>
                                    <div class='card-content'>
                                        <div style='display:none;'>" . htmlspecialchars($user->Id_Client) . "</div>
                                        <div style='font-weight:bold;'>" . htmlspecialchars($user->Full_Name) . "</div>
                                        <div>" . htmlspecialchars($user->Gender) . "</div>
                                        <div>" . htmlspecialchars($user->Birth_Date) . "</div>
                                        <div>" . htmlspecialchars($user->Age) . "</div>
                                        <div>" . htmlspecialchars($user->Country) . "</div>
                                        <div>" . htmlspecialchars($user->City) . "</div>
                                        <div>" . htmlspecialchars($user->Address) . "</div>
                                        <div class='phones'><i class='bx bxs-phone-call phone'></i><span> " . htmlspecialchars($user->Phone) . "</span></div>
                                        <div>" . htmlspecialchars($user->Email) . "</div>
                                        <div>
                                            <input type='hidden' name='card_id' value='{$user->Id_Client}'>
                                            <button class='status-blue' type='button' name='modify_client' onclick='modify_user({$user->Id_Client})'><i class='bx bx-pencil'></i> Edit</button>
                                            <button class='status-red' type='submit' name='delete_client'><i class='bx bxs-trash-alt'></i> Delete</button>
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
        
        function box_error() {
            let box = document.querySelector('#box');
            box.classList.add('box-error');
            box.innerHTML = '<p>Something Went Wrong</p>';
            setTimeout(() => { 
                box.classList.remove('box-error'); 
                box.innerHTML =''; 
                box.classList.add('box'); 
            }, 3000);
        }
        
        function modify_user(clientid) {
            const card = document.getElementById('card-' + clientid);
            if (card) {
                // Extracting current values from the card
                const id = clientid;
                const fullName = card.querySelector('div:nth-child(2)').innerText.trim();
                const gender = card.querySelector('div:nth-child(3)').innerText.trim();
                const birthday = card.querySelector('div:nth-child(4)').innerText.trim();
                const age = card.querySelector('div:nth-child(5)').innerText.trim();
                const country = card.querySelector('div:nth-child(6)').innerText.trim();
                const city = card.querySelector('div:nth-child(7)').innerText.trim();
                const address = card.querySelector('div:nth-child(8)').innerText.trim();
                const phone = card.querySelector('div:nth-child(9) span').innerText.trim();
                const email = card.querySelector('div:nth-child(10)').innerText.trim();

                // Creating input fields with current values as placeholders
                card.innerHTML = `<form method='post' action=''>
                    
                        <div class='card-content mod'>
                            <div style='display:none;'><input class='modinp' type="number" name="card_id" value="${id}" readonly="readonly"></div>
                            <div><input class='modinp' type="text" name="full_name" placeholder="Full Name" value="${fullName}"></div>
                            <div><input class='modinp' type="text" name="gender" placeholder="Gender" value="${gender}"></div>
                            <div><input class='modinp' type="date" name="birthday" placeholder="Birthday" value="${birthday}"></div>
                            <div><input class='modinp' type="text" name="age" placeholder="Age" value="${age}" readonly="readonly"></div>
                            <div><input class='modinp' type="text" name="country" placeholder="Country" value="${country}"></div>
                            <div><input class='modinp' type="text" name="city" placeholder="City" value="${city}"></div>
                            <div><input class='modinp' type="text" name="address" placeholder="Address" value="${address}"></div>
                            <div><input class='modinp' type="text" name="phone" placeholder="Phone" value="${phone}"></div>
                            <div><input class='modinp' type="email" name="email" placeholder="Email" value="${email}"></div>
                            <div>
                                <button type="submit" class='status-green' name='confirm'><i class='bx bx-check'></i></button>
                            </div>
                        </div>
                    
                </form>`;
            }
        }


        // Display the message based on the session variable
        <?php
            if (isset($_SESSION['client_message'])) {
                if ($_SESSION['client_message'] == "success") {
                    echo "box_success();";
                } else {
                    echo "box_error();";
                }
                // Unset the message to prevent it from displaying again on refresh
                unset($_SESSION['client_message']);
            }
        ?>
    </script>
           
    </body>
</html>