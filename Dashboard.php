<?php
require 'connections.php';
session_start();
if (!isset($_SESSION["login"])) {
    header("location: login.php");
} else {
    $id = $_SESSION["id"];
    $result = mysqli_query($conn, "SELECT * FROM admin where id=$id");
    $row = mysqli_fetch_assoc($result);
}

$coordinates = array();
$latitudes = array();
$longitudes = array();

// Select all the rows in the markers table
$query = "SELECT  `latitude`, `longitude` FROM `src_centers` ";
$resultt = $conn->query($query) or die('data selection for google map failed: ' . $conn->error);

while ($roww = mysqli_fetch_array($resultt)) {

    $latitudes[] = $roww['latitude'];
    $longitudes[] = $roww['longitude'];
    $coordinates[] = 'new google.maps.LatLng(' . $roww['latitude'] . ',' . $roww['longitude'] . '),';
}

//remove the comaa ',' from last coordinate
$lastcount = count($coordinates) - 1;
$coordinates[$lastcount] = trim($coordinates[$lastcount], ",");
?>
<?php
require "dashboard_selection_tables.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./using fontawesome/fontawesome/css/all.css">
    <link rel="stylesheet" href="dashboard_sidebar.css">
    <link rel="stylesheet" href="dashboard_home.css">
    <link rel="stylesheet" href="./dashboard_forms.css">
    <link rel="stylesheet" href="./table.css">
    <link rel="stylesheet" href="./bootstrap5/css/bootstrap.css">
    <!-- ------------statistcs-------------------- -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- <link rel="stylesheet" href="./statics/test.css"> -->
    <!-- ------------statistcs-------------------- -->
    <script src="./bootstrap5/js/bootstrap.js"></script>
    <!-- ------------leaflet map-------------------- -->
    <!-- <link rel="stylesheet" href="./leaflet/leaflet.css">
    <script src="./leaflet/leaflet.js"></script>
    <script src="./leaflet/leaflet.js.map"></script>
    <script src="./leaflet/leaflet-src.js.map"></script>
    <script src="./leaflet/leaflet-src.esm.js.map"></script>
    <script src="./leaflet/leaflet-src.esm.js"></script>
    <script src="./leaflet/leaflet-src.js"></script> -->
    <!-- ------------------------------------------- -->
    <title>test</title>
    <style>
        body {
            height: 100vh;
            background-color: var(--home);
        }
    </style>
</head>

<body>
    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image">
                    <div class="admin_name">
                        <span>
                            <img src="./quick.png" alt="logo">
                        </span>
                    </div>
                </span>

                <div class="text header-text">
                    <span class="name">Quick</span>
                    <span class="profession">Emergency Situations <br>Management</span>
                </div>

                <i class="fa fa-arrow-right tog"></i>
            </div>
        </header>
        <div class="menu-bar">
            <div class="menu">
                <li class="search-box">
                    <i class="fa fa-search icon"></i>
                    <input type="search" placeholder="Search..">
                </li>
                <ul id="tabs" class="menu-links">
                    <li id="tab1" class="active">
                        <a href="#">
                            <i class="fa fa-home icon"></i>
                            <span class="text nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li id="tab2">
                        <a href="#">
                            <i class="fas fa-hospital-symbol icon"></i>
                            <span class="text nav-text">Hospitals</span>
                        </a>
                    </li>
                    <li id="tab3">
                        <a href="#">
                            <i class="fas fa-hospital-alt icon"></i>
                            <span class="text nav-text">SRC Centers</span>
                        </a>
                    </li>
                    <li id="tab4">
                        <a href="#">
                            <i class="fas fa-ambulance icon"></i>
                            <span class="text nav-text">Ambulances</span>
                        </a>
                    </li>
                    <li id="tab5">
                        <a href="#">
                            <i class="fas fa-fire-alt icon"></i>
                            <span class="text nav-text">Fire stations</span>
                        </a>
                    </li>
                    <li id="tab6">
                        <a href="#">
                            <i class="fas fa-bus icon"></i>
                            <span class="text nav-text">Fire trucks</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="bottom-content">
                <li class="">
                    <a href="logout.php">
                        <i class="fa fa-sign-out-alt icon"></i>
                        <span class="text nav-text">logout</span>
                    </a>
                </li>
                <li class="mode">
                    <div class="moon-sun">
                        <i class="fa fa-sun icon moon"></i>
                        <i class=" fa fa-moon icon sun"></i>
                    </div>
                    <span class="mode-text text">Dark Mode</span>

                    <div class="toggle-switch">
                        <span class="switch"></span>
                    </div>
                </li>

            </div>
        </div>
    </nav>
    <!-- ___________________HOME______________________ -->
    <div class="home">
        <!-- _______________pop_up_empty_div____________ -->
        <div id="overlay"></div>
        <!-- _______________pop_up_empty_div____________ -->
        <section class="tab1 show">
            <div class="row home_head">
                <div class="col-4">
                    <ul id="home_tabs" class="menu-links">
                        <div class="ul_home_head_btn">
                            <li id="home_tab1" class="Homeactive switch_home">
                                <a href="#">Ambulance</a>
                            </li>
                        </div>
                        <div class="ul_home_head_btn">
                            <li id="home_tab2" class="switch_home">
                                <a href="#">Firefighting</a>
                            </li>
                        </div>
                    </ul>
                </div>
                <div class="col-8">
                    <h3>Dear <span id="adminwelcome"> (<?php echo strtoupper($row['fullname']); ?>)</span> Welcome to Quick-Admin-Dashborad</h3>
                </div>
            </div>
            <div class="req home_tab1 Homeshow">
                <div class="row statistics">
                    <div class="col-3">
                        <h2>Requests per Medical Center</h2>
                        <canvas id="medicalCenterChart"></canvas>
                    </div>
                    <div class="col-3">
                        <h2>Requests per Month</h2>
                        <canvas id="monthlyChart"></canvas>
                    </div>
                    <div class="col-3">
                        <h2>Requests by Status</h2>
                        <canvas id="statusChart"></canvas>
                    </div>
                    <!-- <div class="col-3">
                        <h2>Requests by Status</h2>
                        <canvas id=""></canvas>
                    </div> -->
                </div>
                <div class="row second">
                    <div class="col-12">
                        <div class="requests_container">
                            <table class="table table2" id="table1">
                                <thead>
                                    <tr>
                                        <th colspan="8" style="text-align: center;">Ambulance Requests</th>
                                    </tr>
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Request Time</th>
                                        <th>Request Status</th>
                                        <th>Current Location</th>
                                        <th>user id</th>
                                        <th>src center id</th>
                                        <th>src shift team id</th>
                                        <th>ambulance id</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($ambulance_requests->num_rows > 0) {
                                        // output data of each row
                                        while ($row = $ambulance_requests->fetch_assoc()) {
                                            echo "<tr>
                                            <td>" . $row["Request_id"] . "</td>
                                            <td>" . $row["Request_time"] . "</td>
                                            <td>" . $row["Request_status"] . "</td>
                                            <td>" . $row["current_location"] . "</td>
                                            <td>" . $row["user_id"] . "</td>
                                            <td>" . $row["src_center_id"] . "</td>
                                            <td>" . $row["ambulance_id"] . "</td>
                                            <td>" . $row["src_shift_team_id"] . "</td>
                                        </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No results found</td></tr>";
                                    }

                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-3" style="background-color:transparent; box-shadow: none; border:none">
                        <div class="requests_container">
                            <table class="table" id="table1">
                                <thead>
                                    <tr>
                                        <th colspan="4" style="text-align: center;">Admins Table</th>
                                    </tr>
                                    <tr>
                                        <th>ID</th>
                                        <th>fullName</th>
                                        <th>Email</th>
                                        <th>password</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        // output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>
                                            <td>" . $row["id"] . "</td>
                                            <td>" . $row["fullname"] . "</td>
                                            <td>" . $row["email"] . "</td>
                                            <td>" . $row["password"] . "</td>
                                        </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No results found</td></tr>";
                                    }

                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-3" style="background-color:transparent; box-shadow:none; border:none;">
                        <div class="requests_container">
                            <table class="table table2" id="table1">
                                <thead>
                                    <tr>
                                        <th colspan="4" style="text-align: center;">Users Table</th>
                                    </tr>
                                    <tr>
                                        <th>User_id</th>
                                        <th>Full name</th>
                                        <th>phone number</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($user_result->num_rows > 0) {
                                        // output data of each row
                                        while ($row = $user_result->fetch_assoc()) {
                                            echo "<tr>
                                            <td>" . $row["id"] . "</td>
                                            <td>" . $row["fullname"] . "</td>
                                            <td>" . $row["phonenumber"] . "</td>
                                            
                                        </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No results found</td></tr>";
                                    }

                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-3" style="background-color:transparent; box-shadow: none; border:none">
                        <div id="map" style="width: 100%; height: 350px;"></div>
                        <script>
                            function initMap() {
                                var mapOptions = {
                                    zoom: 18,
                                    center: {
                                        <?php echo 'lat:' . $latitudes[0] . ', lng:' . $longitudes[0]; ?>
                                    }, //{lat: --- , lng: ....}
                                    mapTypeId: google.maps.MapTypeId.SATELITE
                                };

                                var map = new google.maps.Map(document.getElementById('map'), mapOptions);

                                var RouteCoordinates = [
                                    <?php
                                    $i = 0;
                                    while ($i < count($coordinates)) {
                                        echo $coordinates[$i];
                                        $i++;
                                    }
                                    ?>
                                ];

                                var RoutePath = new google.maps.Polyline({
                                    path: RouteCoordinates,
                                    geodesic: true,
                                    strokeColor: '#1100FF',
                                    strokeOpacity: 1.0,
                                    strokeWeight: 10
                                });

                                mark = 'img/mark.png';
                                flag = 'img/flag.png';

                                startPoint = {
                                    <?php echo 'lat:' . $latitudes[0] . ', lng:' . $longitudes[0]; ?>
                                };
                                endPoint = {
                                    <?php echo 'lat:' . $latitudes[$lastcount] . ', lng:' . $longitudes[$lastcount]; ?>
                                };

                                var marker = new google.maps.Marker({
                                    position: startPoint,
                                    map: map,
                                    icon: mark,
                                    title: "Start point!",
                                    animation: google.maps.Animation.BOUNCE
                                });

                                var marker = new google.maps.Marker({
                                    position: endPoint,
                                    map: map,
                                    icon: flag,
                                    title: "End point!",
                                    animation: google.maps.Animation.DROP
                                });

                                RoutePath.setMap(map);
                            }

                            google.maps.event.addDomListener(window, 'load', initialize);
                        </script>

                        <!--remenber to put your google map key-->
                        <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC5E7R3dYFWnQviWnITt84tn3wAGH6R7Cc&callback=initMap"></script>
                    </div>

                </div>
            </div>
            <div class="req home_tab2">
                <div class="row statistics">
                    <div class="col-3">
                        <h2>Requests per Medical Center</h2>
                        <canvas id="medicalChart"></canvas>
                    </div>
                    <div class="col-3">
                        <h2>Requests per Month</h2>
                        <canvas id="monthChart"></canvas>
                    </div>
                    <div class="col-3">
                        <h2>Requests by Status</h2>
                        <canvas id="status"></canvas>
                    </div>
                    <!-- <div class="col-3">
                        <h2>Requests by Status</h2>
                        <canvas id=""></canvas>
                    </div> -->
                </div>
                <div class="row second">
                    <div class="col-12">
                        <div class="requests_container">
                            <table class="table table2" id="table1">
                                <thead>
                                    <tr>
                                        <th colspan="9" style="text-align: center;">Firefighting Requests</th>
                                    </tr>
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Request Time</th>
                                        <th>Request Status</th>
                                        <th>Current Location</th>
                                        <th>user id</th>
                                        <th>firestation id</th>
                                        <th>firestation shift team id</th>
                                        <th>firetruck id</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($firestation_requests->num_rows > 0) {
                                        // output data of each row
                                        while ($row = $firestation_requests->fetch_assoc()) {
                                            echo "<tr>
                                            <td>" . $row["Request_id"] . "</td>
                                            <td>" . $row["Request_time"] . "</td>
                                            <td>" . $row["Request_status"] . "</td>
                                            <td>" . $row["current_location"] . "</td>
                                            <td>" . $row["user_id"] . "</td>
                                            <td>" . $row["firestation_id"] . "</td>
                                            <td>" . $row["firestation_shift_team_id"] . "</td>
                                            <td>" . $row["firetruck_id"] . "</td>
                                        </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No results found</td></tr>";
                                    }

                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-3" style="background-color:transparent; box-shadow: none; border:none">
                        <div id="map" style="width: 100%; height: 350px;"></div>
                        <script>
                            function initMap() {
                                var mapOptions = {
                                    zoom: 18,
                                    center: {
                                        <?php echo 'lat:' . $latitudes[0] . ', lng:' . $longitudes[0]; ?>
                                    }, //{lat: --- , lng: ....}
                                    mapTypeId: google.maps.MapTypeId.SATELITE
                                };

                                var map = new google.maps.Map(document.getElementById('map'), mapOptions);

                                var RouteCoordinates = [
                                    <?php
                                    $i = 0;
                                    while ($i < count($coordinates)) {
                                        echo $coordinates[$i];
                                        $i++;
                                    }
                                    ?>
                                ];

                                var RoutePath = new google.maps.Polyline({
                                    path: RouteCoordinates,
                                    geodesic: true,
                                    strokeColor: '#1100FF',
                                    strokeOpacity: 1.0,
                                    strokeWeight: 10
                                });

                                mark = 'img/mark.png';
                                flag = 'img/flag.png';

                                startPoint = {
                                    <?php echo 'lat:' . $latitudes[0] . ', lng:' . $longitudes[0]; ?>
                                };
                                endPoint = {
                                    <?php echo 'lat:' . $latitudes[$lastcount] . ', lng:' . $longitudes[$lastcount]; ?>
                                };

                                var marker = new google.maps.Marker({
                                    position: startPoint,
                                    map: map,
                                    icon: mark,
                                    title: "Start point!",
                                    animation: google.maps.Animation.BOUNCE
                                });

                                var marker = new google.maps.Marker({
                                    position: endPoint,
                                    map: map,
                                    icon: flag,
                                    title: "End point!",
                                    animation: google.maps.Animation.DROP
                                });

                                RoutePath.setMap(map);
                            }

                            google.maps.event.addDomListener(window, 'load', initialize);
                        </script>

                        <!--remenber to put your google map key-->
                        <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC5E7R3dYFWnQviWnITt84tn3wAGH6R7Cc&callback=initMap"></script>
                    </div>

                </div>
            </div>
        </section>
        <!-- ______________________________hospitals________________________________ -->
        <section class="tab2">
            <div class="row second">
                <!-- Add Hospital Form -->
                <div class="col-3 popupForm" id="form1-hospital">
                    <form id="addHospitalForm" action="php_data_dealing/Hospital.php" method="post">
                        <h2>Add Hospital</h2>
                        <div class="form-group">
                            <label for="addHospitalName">Hospital Name:</label>
                            <input type="text" id="addHospitalName" name="hospitalName" required>
                        </div>
                        <div class="form-group">
                            <label for="addHospitalSpecialty">Specialty:</label>
                            <input type="text" id="addHospitalSpecialty" name="hospitalSpecialty" required>
                        </div>
                        <div class="form-group">
                            <label for="addHospitalLocation">Location: <i class="fas fa-map-marker-alt icon"></i></label>
                            <input type="text" id="addHospitalLocation" name="hospitalLocation" required>
                        </div>
                        <div class="form-group">
                            <label for="addLatitude">latitude: </label>
                            <input type="text" id="addLatitude" name="latitude" required>
                            <label for="addLongitude">longitude: </label>
                            <input type="text" id="addLongitude" name="longitude" required>
                        </div>
                        <button type="submit" name="hospital_ADD">Add Hospital</button>
                    </form>
                </div>

                <!-- Modify Hospital Form -->
                <div class="col-3 popupForm" id="form2-hospital">
                    <form id="modifyHospitalForm" action="./php_data_dealing/Hospital.php" method="post">
                        <h2>Modify Hospital Details</h2>
                        <div class="form-group">
                            <label for="modifyHospitalId">Select a Hospital:</label>
                            <select id="modifyHospitalId" name="Hospital_id">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }

                                // Query to fetch hospitals
                                $query = "SELECT Hospital_id, Hospital_name FROM hospitals";
                                $result = $connection->query($query);

                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['Hospital_id'] . "'>" . $row['Hospital_name'] . "</option>";
                                }

                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="modifyHospitalName">Hospital Name:</label>
                            <input type="text" id="modifyHospitalName" name="hospitalName" required>
                        </div>
                        <div class="form-group">
                            <label for="modifySpecialty">Specialty:</label>
                            <input type="text" id="modifySpecialty" name="specialty" required>
                        </div>
                        <div class="form-group">
                            <label for="modifyLocation">Location:</label>
                            <input type="text" id="modifyLocation" name="location" required>
                        </div>
                        <div class="form-group">
                            <label for="modifyLatitude">Latitude:</label>
                            <input type="text" id="modifyLatitude" name="latitude" required>
                        </div>
                        <div class="form-group">
                            <label for="modifyLongitude">Longitude:</label>
                            <input type="text" id="modifyLongitude" name="longitude" required>
                        </div>
                        <button type="submit" name="hospital_modify">Update Hospital</button>
                    </form>
                    <script>
                        document.getElementById('modifyHospitalId').addEventListener('change', fetchHospitalDetails);

                        function fetchHospitalDetails() {
                            var hospitalId = document.getElementById('modifyHospitalId').value;
                            console.log("Selected Hospital ID:", hospitalId); // Debugging line

                            var xhr = new XMLHttpRequest();
                            xhr.open("POST", "get_hospital_details.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === 4) {
                                    console.log("AJAX Call Completed");
                                    if (xhr.status === 200) {
                                        console.log("Response:", xhr.responseText);
                                        try {
                                            var response = JSON.parse(xhr.responseText);

                                            if (response) {
                                                if (response.error) {
                                                    console.error("Error:", response.error);
                                                } else {
                                                    document.getElementById('modifyHospitalName').value = response.Hospital_name || '';
                                                    document.getElementById('modifySpecialty').value = response.Hospital_type || '';
                                                    document.getElementById('modifyLocation').value = response.Hospital_location || '';
                                                    document.getElementById('modifyLatitude').value = response.latitude || '';
                                                    document.getElementById('modifyLongitude').value = response.longitude || '';
                                                }
                                            } else {
                                                console.error("Invalid response data");
                                            }
                                        } catch (e) {
                                            console.error("Error parsing JSON:", e);
                                        }
                                    } else {
                                        console.error("AJAX Error:", xhr.statusText);
                                    }
                                }
                            };

                            xhr.send("Hospital_id=" + encodeURIComponent(hospitalId));
                        }
                    </script>
                </div>
                <div class="col-3 popupForm" id="form3-hospital">
                    <form id="deleteHospitalForm" action="./php_data_dealing/Hospital.php" method="post">
                        <h2>Delete Hospital</h2>
                        <div class="form-group">
                            <select id="Hospital_id" name="Hospital_id">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch SRC Centers
                                $query = "SELECT Hospital_id , Hospital_name, hospital_Location FROM hospitals";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['Hospital_id'] . "'>" . $row['Hospital_name'] . ' || ' . $row['hospital_Location'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="hospital_delete">Delete Hospital</button>
                    </form>
                </div>
            </div>
            <div class="row third">
                <div class="col-12">
                    <div class="table_container">
                        <table class="table" id="table2">
                            <thead>
                                <tr>
                                    <th colspan="6" style="text-align: center;" class="headTR">hospitals Table</th>
                                </tr>
                                <tr>
                                    <th>Hospital id</th>
                                    <th>Hospital name</th>
                                    <th>Hospital type</th>
                                    <th>Hospital location</th>
                                    <th>latitude</th>
                                    <th>longitude</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($Hospital_result->num_rows > 0) {
                                    // output data of each row
                                    while ($row = $Hospital_result->fetch_assoc()) {
                                        echo "<tr>
                                            <td>" . $row["Hospital_id"] . "</td>
                                            <td>" . $row["Hospital_name"] . "</td>
                                            <td>" . $row["Hospital_type"] . "</td>
                                            <td>" . $row["Hospital_location"] . "</td>
                                            <td>" . $row["latitude"] . "</td>
                                            <td>" . $row["longitude"] . "</td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No results found</td></tr>";
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="btn">
                        <button class="showFormBtn" data-form="form1-hospital">add hospital</button>
                        <button class="showFormBtn" data-form="form2-hospital">modify hospital</button>
                        <button class="showFormBtn" data-form="form3-hospital">delete hospital</button>
                    </div>
                </div>
            </div>

        </section>
        <!-- ______________________________src_centers_______________________________ -->
        <section class="tab3">
            <div class="row second">
                <!-- Add SRC Center Form -->
                <div class="col-3 popupForm" id="form1-SRC">
                    <form id="addSrcCenterForm" action="SRC.php" method="post">
                        <h2>Add SRC Center</h2>
                        <div class="form-group">
                            <label for="add_SRC_Center_name">SRC Center Name:</label>
                            <input type="text" id="add_SRC_Center_name" name="SRC_Center_name" required>
                        </div>
                        <div class="form-group">
                            <label for="add_SRC_address">Location: <i class="fas fa-map-marker-alt icon"></i></label>
                            <input type="text" id="add_SRC_address" name="SRC_address" required>
                        </div>
                        <div class="form-group">
                            <label for="add_latitude">Latitude:</label>
                            <input type="text" id="add_latitude" name="latitude" required>
                            <label for="add_longitude">Longitude:</label>
                            <input type="text" id="add_longitude" name="longitude" required>
                        </div>
                        <button type="submit" name="SRC_ADD">Add SRC Center</button>
                    </form>
                </div>

                <!-- Modify SRC Center Form -->
                <div class="col-3 popupForm" id="form2-SRC">
                    <form id="modifySrcCenterForm" action="./php_data_dealing/SRC.php" method="post">
                        <h2>Modify SRC Center Details</h2>
                        <div class="form-group">
                            <label for="modify_SRC_Center_id">Select SRC Center:</label>
                            <select id="modify_SRC_Center_id" name="SRC_Center_id">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }

                                // Query to fetch SRC Centers
                                $query = "SELECT SRC_Center_id, SRC_Center_name FROM src_centers";
                                $result = $connection->query($query);

                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['SRC_Center_id'] . "'>" . $row['SRC_Center_name'] . "</option>";
                                }

                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="modify_SRC_Center_name">SRC Center Name:</label>
                            <input type="text" id="modify_SRC_Center_name" name="SRC_Center_name" required>
                        </div>
                        <div class="form-group">
                            <label for="modify_SRC_address">Location:</label>
                            <input type="text" id="modify_SRC_address" name="SRC_address" required>
                        </div>
                        <div class="form-group">
                            <label for="modify_latitude">Latitude:</label>
                            <input type="text" id="modify_latitude" name="latitude" required>
                        </div>
                        <div class="form-group">
                            <label for="modify_longitude">Longitude:</label>
                            <input type="text" id="modify_longitude" name="longitude" required>
                        </div>
                        <button type="submit" name="SRC_modify">Update SRC Center</button>
                    </form>
                    <script>
                        document.getElementById('modify_SRC_Center_id').addEventListener('change', fetchSrcCenterDetails);

                        function fetchSrcCenterDetails() {
                            var srcCenterId = document.getElementById('modify_SRC_Center_id').value;
                            console.log("Selected SRC_Center ID:", srcCenterId); // Debugging line

                            var xhr = new XMLHttpRequest();
                            xhr.open("POST", "get_src_details.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === 4) {
                                    console.log("AJAX Call Completed");
                                    if (xhr.status === 200) {
                                        console.log("Response:", xhr.responseText);
                                        try {
                                            var response = JSON.parse(xhr.responseText);

                                            if (response) {
                                                if (response.error) {
                                                    console.error("Error:", response.error);
                                                } else {
                                                    document.getElementById('modify_SRC_Center_name').value = response.SRC_Center_name || '';
                                                    document.getElementById('modify_SRC_address').value = response.SRC_adress || '';
                                                    document.getElementById('modify_latitude').value = response.latitude || '';
                                                    document.getElementById('modify_longitude').value = response.longitude || '';
                                                }
                                            } else {
                                                console.error("Invalid response data");
                                            }
                                        } catch (e) {
                                            console.error("Error parsing JSON:", e);
                                        }
                                    } else {
                                        console.error("AJAX Error:", xhr.statusText);
                                    }
                                }
                            };

                            xhr.send("SRC_Center_id=" + encodeURIComponent(srcCenterId));
                        }
                    </script>
                </div>
                <div class="col-3 popupForm" id="form3-SRC">

                    <form id="deleteSrcCenterForm" action="./php_data_dealing/SRC.php" method="post">
                        <h2>Delete SRC Center</h2>
                        <div class="form-group">
                            <select id="SRC_Center_id" name="SRC_Center_id">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch SRC Centers
                                $query = "SELECT SRC_Center_id , SRC_Center_name, SRC_adress FROM src_centers";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['SRC_Center_id'] . "'>" . $row['SRC_Center_name'] . ' || ' . $row['SRC_adress'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="SRC_delete">Delete SRC Center</button>
                    </form>
                </div>
            </div>
            <div class="row third">
                <div class="col-12">
                    <div class="table_container">
                        <table class="table" id="table2">
                            <thead class="thead">
                                <tr>
                                    <th colspan="6" class="headTR">SRC_Centers Table</th>
                                </tr>
                                <tr>
                                    <th>SRC Center id</th>
                                    <th>SRC Center name</th>
                                    <th>Number of ambulances</th>
                                    <th>SRC adress</th>
                                    <th>latitude</th>
                                    <th>longitude</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($SRC_result->num_rows > 0) {
                                    // output data of each row
                                    while ($row = $SRC_result->fetch_assoc()) {
                                        echo "<tr>
                                            <td>" . $row["SRC_Center_id"] . "</td>
                                            <td>" . $row["SRC_Center_name"] . "</td>
                                            <td>" . $row["Number_of_ambulances"] . "</td>
                                            <td>" . $row["SRC_adress"] . "</td>
                                            <td>" . $row["latitude"] . "</td>
                                            <td>" . $row["longitude"] . "</td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No results found</td></tr>";
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="btn">
                        <button class="showFormBtn" data-form="form1-SRC">add SRC_center</button>
                        <button class="showFormBtn" data-form="form2-SRC">modify SRC_center</button>
                        <button class="showFormBtn" data-form="form3-SRC">delete SRC_center</button>
                    </div>
                </div>
            </div>
        </section>
        <!-- ______________________________ambulances________________________________ -->
        <section class="tab4">
            <div class="row second">
                <div class="col-3 popupForm" id="form1-ambulance">
                    <form id="addHospitalForm" action="php_data_dealing/amulance.php" method="post">
                        <h2>Add Ambulance</h2>
                        <div class="form-group">
                            <label for="SRCstationAdd">Select SRC Center</label>
                            <select id="SRCstationAdd" name="SRCstation">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                $query = "SELECT SRC_Center_id, SRC_Center_name FROM src_centers";
                                $result = $connection->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['SRC_Center_id'] . "'>" . $row['SRC_Center_id'] . ' : ' . $row['SRC_Center_name'] . "</option>";
                                }
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="AmbulanceNOAdd">Ambulance Number:</label>
                            <input type="number" id="AmbulanceNOAdd" name="AmbulanceNO" required>
                        </div>
                        <div class="form-group">
                            <label for="AmbulancephoneNOAdd">Ambulance Phone Number:</label>
                            <input type="tel" id="AmbulancephoneNOAdd" name="AmbulancephoneNO" required>
                        </div>
                        <div class="form-group">
                            <label for="AmbulanceStatusAdd">Ambulance Status:</label>
                            <input type="radio" value="Available" name="AmbulanceStatus" checked required>Available
                            <input type="radio" value="Unavailable" name="AmbulanceStatus" required>Unavailable
                        </div>
                        <button type="submit" name="ambulance_ADD">Add Ambulance</button>
                    </form>
                </div>
                <div class="col-3 popupForm" id="form2-ambulance">
                    <form id="modifyAmbulanceForm" action="./php_data_dealing/amulance.php" method="post">
                        <h2>Modify Ambulance Details</h2>
                        <div class="form-group">
                            <label for="AmbulanceID">Select Ambulance</label>
                            <select id="AmbulanceID" name="AmbulanceID">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                $query = "SELECT Ambulance_id, Ambulance_serial_number, Ambulance_status FROM ambulances";
                                $result = $connection->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['Ambulance_id'] . "'>" . $row['Ambulance_serial_number'] . " - " . $row['Ambulance_status'] . "</option>";
                                }
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="SRCstationModify">Select SRC Center</label>
                            <select id="SRCstationModify" name="SRCstation">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                $query = "SELECT SRC_Center_id, SRC_Center_name FROM src_centers";
                                $result = $connection->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['SRC_Center_id'] . "'>" . $row['SRC_Center_id'] . " : " . $row['SRC_Center_name'] . "</option>";
                                }
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="AmbulanceNOModify">Ambulance Number:</label>
                            <input type="number" id="AmbulanceNOModify" name="AmbulanceNO" required>
                        </div>
                        <div class="form-group">
                            <label for="AmbulancephoneNOModify">Ambulance Phone Number:</label>
                            <input type="tel" id="AmbulancephoneNOModify" name="AmbulancephoneNO" required>
                        </div>
                        <div class="form-group">
                            <label for="AmbulanceStatusModify">Ambulance Status:</label>
                            <input type="radio" value="Available" name="AmbulanceStatus" required>Available
                            <input type="radio" value="Unavailable" name="AmbulanceStatus" required>Unavailable
                        </div>
                        <button type="submit" name="ambulance_modify">Update Ambulance</button>
                    </form>
                    <script>
                        document.getElementById('AmbulanceID').addEventListener('change', fetchAmbulanceDetails);

                        function fetchAmbulanceDetails() {
                            var ambulanceID = document.getElementById('AmbulanceID').value;
                            console.log("Selected Ambulance ID:", ambulanceID); // Debugging line

                            var xhr = new XMLHttpRequest();
                            xhr.open("POST", "get_ambulance_details.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === 4) {
                                    console.log("AJAX Call Completed");
                                    if (xhr.status === 200) {
                                        console.log("Response:", xhr.responseText);
                                        try {
                                            var response = JSON.parse(xhr.responseText);

                                            if (response) {
                                                if (response.error) {
                                                    console.error("Error:", response.error);
                                                } else {
                                                    document.getElementById('SRCstationModify').value = response.SRC_Center_id || '';
                                                    document.getElementById('AmbulanceNOModify').value = response.Ambulance_serial_number || '';
                                                    document.getElementById('AmbulancephoneNOModify').value = response.Ambulance_phone_number || '';
                                                    var statusRadios = document.getElementsByName('AmbulanceStatus');
                                                    for (var i = 0; i < statusRadios.length; i++) {
                                                        if (statusRadios[i].value === response.Ambulance_status) {
                                                            statusRadios[i].checked = true;
                                                        }
                                                    }
                                                }
                                            } else {
                                                console.error("Invalid response data");
                                            }
                                        } catch (e) {
                                            console.error("Error parsing JSON:", e);
                                        }
                                    } else {
                                        console.error("AJAX Error:", xhr.statusText);
                                    }
                                }
                            };

                            xhr.send("AmbulanceID=" + encodeURIComponent(ambulanceID));
                        }
                    </script>
                </div>
                <div class="col-3 popupForm" id="form3-ambulance">
                    <form id="deleteAmbulanceForm" action="./php_data_dealing/amulance.php" method="post">
                        <h2>Delete Ambulance</h2>
                        <div class="form-group">
                            <label for="AmbulanceID">Select ambulance</label>
                            <select name="AmbulanceID">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch firestation
                                $query = "SELECT Ambulance_id , Ambulance_serial_number , Ambulance_status FROM ambulances";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['Ambulance_id'] . "'>" . $row['Ambulance_serial_number'] . " - " . $row['Ambulance_status'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="ambulance_delete">Delete Ambulance</button>
                    </form>
                </div>
            </div>
            <div class="row third">
                <div class="col-12">
                    <div class="table_container">
                        <table class="table" id="table2">
                            <thead>
                                <tr>
                                    <th colspan="7" class="headTR">Ambulances Table</th>
                                </tr>
                                <tr>
                                    <th>Ambulance id</th>
                                    <th>Ambulance serial number</th>
                                    <th>Ambulance phone number</th>
                                    <th>Ambulance status</th>
                                    <th>src center id</th>
                                    <th>latitude</th>
                                    <th>longitude</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($Ambulance_result->num_rows > 0) {
                                    // output data of each row
                                    while ($row = $Ambulance_result->fetch_assoc()) {
                                        echo "<tr>
                                            <td>" . $row["Ambulance_id"] . "</td>
                                            <td>" . $row["Ambulance_serial_number"] . "</td>
                                            <td>" . $row["Ambulance_phone_number"] . "</td>
                                            <td>" . $row["Ambulance_status"] . "</td>
                                            <td>" . $row["src_center_id"] . "</td>
                                            <td>" . $row["latitude"] . "</td>
                                            <td>" . $row["longitude"] . "</td>

                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7'>No results found</td></tr>";
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="btn">
                        <button class="showFormBtn" data-form="form1-ambulance">add ambulance</button>
                        <button class="showFormBtn" data-form="form2-ambulance">modify ambulance</button>
                        <button class="showFormBtn" data-form="form3-ambulance">delete ambulance</button>
                    </div>
                </div>
            </div>
        </section>
        <!-- ______________________________firestations________________________________ -->
        <section class="tab5">
            <div class="row second">
                <div class="col-3 popupForm" id="form1-firestation">
                    <form id="addfirestationCenterForm" action="./php_data_dealing/firestation.php" method="post">
                        <h2>Add FireStation</h2>
                        <div class="form-group">
                            <label for="firestationName">FireStation Name:</label>
                            <input type="text" id="firestationName" name="firestationName" required>
                        </div>
                        <!-- <div class="form-group">
                            <label for="numberOfFiretrucks">Number of fireTrucks: <i class="fas fa-ambulance icon"></i></label>

                            <input type="number" id="numberOfFiretrucks" name="numberOfFiretrucks" required min="1">
                        </div> -->
                        <div class="form-group">
                            <label for="firestationLocation">Location: <i class="fas fa-map-marker-alt icon"></i></label>
                            <input type="text" id="firestationLocation" name="firestationLocation" required>
                        </div>
                        <div class="form-group">
                            <label for="firestationlatitude">latitude: </label>
                            <input type="text" id="firestationlatitude" name="firestationlatitude" required>
                            <label for="firestationlongitude">longitude: </label>
                            <input type="text" id="firestationlongitude" name="firestationlongitude" required>
                        </div>
                        <button type="submit" name="firestation_ADD">Add FireStation</button>
                    </form>
                </div>
                <div class="col-3 popupForm" id="form2-firestation">
                    <form id="modifyfirestationCenterForm" action="./php_data_dealing/firestation.php" method="post">
                        <h2>Modify FireStation Details</h2>
                        <div class="form-group">
                            <label for="modifyfirestationId">Select firestation</label>
                            <select id="modifyfirestationId" name="firestationId">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch firestation
                                $query = "SELECT FireStation_id , FireStation_name FROM firestations";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['FireStation_id'] . "'>" . $row['FireStation_name'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="modifyfirestationName">FireStation Name:</label>
                            <input type="text" id="modifyfirestationName" name="firestationName" required>
                        </div>
                        <div class="form-group">
                            <label for="modifyfirestationLocation">Location: <i class="fas fa-map-marker-alt icon"></i></label>
                            <input type="text" id="modifyfirestationLocation" name="firestationLocation" required>
                        </div>
                        <div class="form-group">
                            <label for="modifyfirestationlatitude">latitude: </label>
                            <input type="text" id="modifyfirestationlatitude" name="firestationlatitude" required>
                            <label for="modifyfirestationlongitude">longitude: </label>
                            <input type="text" id="modifyfirestationlongitude" name="firestationlongitude" required>
                        </div>

                        <button type="submit" name="firestation_modify">Update FireStation</button>
                    </form>
                    <script>
                        document.getElementById('modifyfirestationId').addEventListener('change', fetchfirestationDetails);

                        function fetchfirestationDetails() {
                            var firestationID = document.getElementById('modifyfirestationId').value;
                            console.log("Selected firestation ID:", firestationID); // Debugging line

                            var xhr = new XMLHttpRequest();
                            xhr.open("POST", "get_firestation_details.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === 4) {
                                    console.log("AJAX Call Completed");
                                    if (xhr.status === 200) {
                                        console.log("Response:", xhr.responseText);
                                        try {
                                            var response = JSON.parse(xhr.responseText);

                                            if (response) {
                                                if (response.error) {
                                                    console.error("Error:", response.error);
                                                } else {
                                                    document.getElementById('modifyfirestationName').value = response.FireStation_name || '';
                                                    document.getElementById('modifyfirestationLocation').value = response.FireStation_address || '';
                                                    document.getElementById('modifyfirestationlatitude').value = response.latitude || '';
                                                    document.getElementById('modifyfirestationlongitude').value = response.longitude || '';
                                                }
                                            } else {
                                                console.error("Invalid response data");
                                            }
                                        } catch (e) {
                                            console.error("Error parsing JSON:", e);
                                        }
                                    } else {
                                        console.error("AJAX Error:", xhr.statusText);
                                    }
                                }
                            };

                            xhr.send("FireStation_id=" + encodeURIComponent(firestationID));
                        }
                    </script>
                </div>
                <div class="col-3 popupForm" id="form3-firestation">
                    <form id="deletefirestationCenterForm" action="./php_data_dealing/firestation.php" method="post">
                        <h2>Delete FireStation</h2>
                        <div class="form-group">
                            <label for="firestationId">Select firestation</label>
                            <select id="firestationId" name="firestationId">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch firestation
                                $query = "SELECT FireStation_id , FireStation_name,FireStation_address FROM firestations";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['FireStation_id'] . "'>" . $row['FireStation_name'] . ' || ' . $row['FireStation_address'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>

                        <button type="submit" name="firestation_delete">Delete FireStation</button>
                    </form>

                </div>

            </div>
            <div class="row third">
                <div class="col-12">
                    <div class="table_container">
                        <table class="table" id="table2">
                            <thead>
                                <tr>
                                    <th colspan="6" class="headTR">FireStations Table</th>
                                </tr>
                                <tr>
                                    <th>FireStation id</th>
                                    <th>FireStation name</th>
                                    <th>Number of firetrucks</th>
                                    <th>FireStation address</th>
                                    <th>latitude</th>
                                    <th>longitude</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($firestation_result->num_rows > 0) {
                                    // output data of each row
                                    while ($row = $firestation_result->fetch_assoc()) {
                                        echo "<tr>
                                            <td>" . $row["FireStation_id"] . "</td>
                                            <td>" . $row["FireStation_name"] . "</td>
                                            <td>" . $row["Number_of_firetrucks"] . "</td>
                                            <td>" . $row["FireStation_address"] . "</td>
                                            <td>" . $row["latitude"] . "</td>
                                            <td>" . $row["longitude"] . "</td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No results found</td></tr>";
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="btn">
                        <button class="showFormBtn" data-form="form1-firestation">add firestation</button>
                        <button class="showFormBtn" data-form="form2-firestation">modify firestation</button>
                        <button class="showFormBtn" data-form="form3-firestation">delete firestation</button>
                    </div>
                </div>
            </div>
        </section>
        <!-- ______________________________firetrucks_______________________________ -->
        <section class="tab6">
            <div class="row second">
                <div class="col-3 popupForm" id="form1-firetruck">
                    <form id="addHospitalForm" action="./php_data_dealing/firetruck.php" method="post">
                        <h2>Add FireTruck</h2>
                        <div class="form-group">
                            <label for="FIREstation">Select firestation</label>
                            <select id="FIREstation" name="FIREstation">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch SRC center
                                $query = "SELECT FireStation_id,FireStation_name  FROM firestations";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['FireStation_id'] . "'>" . $row['FireStation_id'] . ' : ' . $row['FireStation_name'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="firetruckNO">firetruck number:</label>
                            <input type="number" id="firetruckNO" name="firetruckNO" required>
                        </div>
                        <div class="form-group">
                            <label for="firetruckphoneNO">firetruck phone number: <i class=""></i></label>
                            <input type="tel" id="firetruckphoneNO" name="firetruckphoneNO" required>
                        </div>
                        <div class="form-group">
                            <label for="firetruckStatus">firetruck Status:</label>
                            <input type="radio" value="Available" name="firetruckStatus" checked required>Available
                            <input type="radio" value="Unavailable" name="firetruckStatus" required>Unavailable
                        </div>
                        <button type="submit" name="firetruck_ADD">Add FireTrucks</button>
                    </form>
                </div>
                <div class="col-3 popupForm" id="form2-firetruck">
                    <form id="modifyFireTruckForm" action="php_data_dealing/firetruck.php" method="post">
                        <h2>Modify FireTruck Details</h2>
                        <div class="form-group">
                            <label for="firetruckID">Select firetruck</label>
                            <select id="firetruckID" name="firetruckID">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch firetrucks
                                $query = "SELECT FireTruck_id, FireTruck_serial_number, FireTruck_status FROM firetrucks";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['FireTruck_id'] . "'>" . $row['FireTruck_serial_number'] . " - " . $row['FireTruck_status'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="modifyFIREstation">Select firestation</label>
                            <select id="modifyFIREstation" name="FIREstation">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch firestations
                                $query = "SELECT FireStation_id, FireStation_name FROM firestations";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['FireStation_id'] . "'>" . $row['FireStation_id'] . ' : ' . $row['FireStation_name'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="modifyfiretruckNO">Firetruck Number:</label>
                            <input type="number" id="modifyfiretruckNO" name="firetruckNO" required>
                        </div>
                        <div class="form-group">
                            <label for="modifyfiretruckphoneNO">Firetruck Phone Number:</label>
                            <input type="tel" id="modifyfiretruckphoneNO" name="firetruckphoneNO" required>
                        </div>
                        <div class="form-group">
                            <label for="firetruckStatus">Firetruck Status:</label>
                            <input type="radio" value="Available" name="firetruckStatus" checked required>Available
                            <input type="radio" value="Unavailable" name="firetruckStatus" required>Unavailable
                        </div>
                        <button type="submit" name="firetruck_modify">Update FireTruck</button>
                    </form>
                    <script>
                        document.getElementById('firetruckID').addEventListener('change', fetchfiretruckDetails);

                        function fetchfiretruckDetails() {
                            var firetruckID = document.getElementById('firetruckID').value;
                            console.log("Selected Firetruck ID:", firetruckID); // Debugging line

                            var xhr = new XMLHttpRequest();
                            xhr.open("POST", "get_firetruck_details.php", true);
                            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                            xhr.onreadystatechange = function() {
                                if (xhr.readyState === 4) {
                                    console.log("AJAX Call Completed");
                                    if (xhr.status === 200) {
                                        console.log("Response:", xhr.responseText);
                                        try {
                                            var response = JSON.parse(xhr.responseText);

                                            if (response) {
                                                if (response.error) {
                                                    console.error("Error:", response.error);
                                                } else {
                                                    document.getElementById('modifyFIREstation').value = response.FireStation_id || '';
                                                    document.getElementById('modifyfiretruckNO').value = response.FireTruck_serial_number || '';
                                                    document.getElementById('modifyfiretruckphoneNO').value = response.FireTruck_phone_number || '';
                                                    var statusRadios = document.getElementsByName('firetruckStatus');
                                                    for (var i = 0; i < statusRadios.length; i++) {
                                                        if (statusRadios[i].value.toLowerCase() === response.FireTruck_status.toLowerCase()) {
                                                            statusRadios[i].checked = true;
                                                        }
                                                    }
                                                }
                                            } else {
                                                console.error("Invalid response data");
                                            }
                                        } catch (e) {
                                            console.error("Error parsing JSON:", e);
                                        }
                                    } else {
                                        console.error("AJAX Error:", xhr.statusText);
                                    }
                                }
                            };

                            xhr.send("firetruckID=" + encodeURIComponent(firetruckID));
                        }
                    </script>
                </div>

                <div class="col-3 popupForm" id="form3-firetruck">
                    <form id="deleteFireTruckForm" action="./php_data_dealing/firetruck.php" method="post">
                        <h2>Delete FireTruck</h2>
                        <div class="form-group">
                            <label for="firetruckID">Select firetruck</label>
                            <select name="firetruckID">
                                <?php
                                $connection = new mysqli("localhost", "root", "", "quick");

                                // Check connection
                                if ($connection->connect_error) {
                                    die("Connection failed: " . $connection->connect_error);
                                }
                                // Query to fetch firestation
                                $query = "SELECT FireTruck_id , FireTruck_serial_number , FireTruck_status FROM firetrucks";
                                $result = $connection->query($query);
                                // Display options for select dropdown
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='" . $row['FireTruck_id'] . "'>" . $row['FireTruck_serial_number'] . " - " . $row['FireTruck_status'] . "</option>";
                                }
                                // Close connection
                                $connection->close();
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="firetruck_delete">Delete FireTruck</button>
                    </form>
                </div>
            </div>
            <div class="row third">
                <div class="col-12">
                    <div class="table_container">
                        <table class="table" id="table2">
                            <thead>
                                <tr>
                                    <th colspan="7" class="headTR">FireTrucks Table</th>
                                </tr>
                                <tr>
                                    <th>FireTruck id</th>
                                    <th>FireTruck serial number</th>
                                    <th>FireTruck phone number</th>
                                    <th>FireTruck status</th>
                                    <th>FireStation id</th>
                                    <th>latitude</th>
                                    <th>longitude</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($firetruck_result->num_rows > 0) {
                                    // output data of each row
                                    while ($row = $firetruck_result->fetch_assoc()) {
                                        echo "<tr>
                                            <td>" . $row["FireTruck_id"] . "</td>
                                            <td>" . $row["FireTruck_serial_number"] . "</td>
                                            <td>" . $row["FireTruck_phone_number"] . "</td>
                                            <td>" . $row["FireTruck_status"] . "</td>
                                            <td>" . $row["FireStation_id"] . "</td>
                                            <td>" . $row["latitude"] . "</td>
                                            <td>" . $row["longitude"] . "</td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7'>No results found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="btn">
                        <button class="showFormBtn" data-form="form1-firetruck">add firetruck</button>
                        <button class="showFormBtn" data-form="form2-firetruck">modify firetruck</button>
                        <button class="showFormBtn" data-form="form3-firetruck">delete firetruck</button>
                    </div>
                </div>
            </div>
        </section>
        <!-- ______________________________________________________________ -->
    </div>

    <script src="./jquery-3.6.0.js"></script>
    <script src="./dashboard.js"></script>
    <script src="./forms_popup.js"></script>
    <!-- ----------------------statistcs------------------------ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="./statics/test.js"></script>
    <script src="./statics/test2.js"></script>

</body>

</html>