<?php

require __DIR__ . '/vendor/autoload.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use React\EventLoop\LoopInterface;
use React\EventLoop\Factory as LoopFactory;
use React\EventLoop\TimerInterface;

class WebSocketServer implements MessageComponentInterface
{
    protected $clients;
    protected $loop;
    /** @var TimerInterface|null */
    protected $timer;
    protected $pdo;

    public function __construct(LoopInterface $loop)
    {
        $this->clients = new \SplObjectStorage;
        $this->loop = $loop;
        $this->timer = null;
        $this->pdo = new PDO('mysql:host=localhost;dbname=quick', 'root', '');
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        echo "Message received: $msg\n";

        $data = json_decode($msg, true);

        if (isset($data['action'])) {
            $latitude = $data['latitude'];
            $longitude = $data['longitude'];

            if ($data['action'] === 'request_ambulance') {
                echo "Processing ambulance request...\n";
                $srcCenter = $this->findNearestSrcCenterWithAvailableAmbulance($latitude, $longitude);
                $hospital = $this->findNearestHospital($latitude, $longitude);

                if ($srcCenter && $hospital) {
                    $ambulance = $this->getAvailableAmbulanceFromCenter($srcCenter['SRC_Center_id']);
                    if ($ambulance) {
                        $team = $this->getAvailableSRCTeam($srcCenter['SRC_Center_id']);
                        if ($team) {
                            $response = [
                                'src_center' => $srcCenter,
                                'hospital' => $hospital,
                                'ambulance' => $ambulance,
                                'team' => $team
                            ];
                            $from->send(json_encode($response));
                            echo "Sent nearest src_center, hospital, ambulance, and team to client\n";

                            // تحديث حالة سيارة الإسعاف والفريق إلى غير متاح
                            $this->updateAmbulanceStatus($ambulance['Ambulance_id'], 'unavailable');
                            $this->updateTeamStatus($team['team_id'], 'unavailable');

                            // حساب إجمالي وقت السفر
                            $travelTime = $this->calculateTotalTravelTime($srcCenter, $latitude, $longitude, $hospital);
                            echo "Total travel time: $travelTime seconds(" . $travelTime / 60 . " minutes) \n";

                            // بدء تتبع سيارة الإسعاف
                            $this->startTrackingAmbulance($from, $srcCenter, $latitude, $longitude, $hospital, $travelTime, $ambulance['Ambulance_id'], $team['team_id']);

                            // إدراج البيانات في جدول ambulance_requests والحصول على user_id
                            $user_id = $this->insertAmbulanceFormData($data);
                            if ($user_id) {
                                // إدراج البيانات في جدول ambulance_request_details باستخدام user_id الذي تم الحصول عليه
                                $this->insertAmbulanceRequestDetails($data, $srcCenter, $ambulance, $team, $user_id);
                            } else {
                                echo "Error: Could not retrieve user_id\n";
                            }
                        } else {
                            $from->send(json_encode(['error' => 'No available team found']));
                        }
                    } else {
                        $from->send(json_encode(['error' => 'No available ambulance found']));
                    }
                } else {
                    $from->send(json_encode(['error' => 'No available src_center or hospital found']));
                }
            } elseif ($data['action'] === 'request_firetruck') {
                echo "Processing firetruck request...\n";
                $fireStation = $this->findNearestFireStationWithAvailableFiretruck($latitude, $longitude);
                if ($fireStation) {
                    $firetruck = $this->getAvailableFiretruckFromStation($fireStation['FireStation_id']);
                    if ($firetruck) {
                        $team = $this->getAvailablefirestationTeam($fireStation['FireStation_id']);
                        if ($team) {
                            $response = [
                                'fireStation' => $fireStation,
                                'firetruck' => $firetruck,
                                'team' => $team
                            ];
                            $from->send(json_encode($response));
                            echo "Sent nearest fireStation, firetruck, and team to client\n";

                            // Update firetruck and team status to unavailable
                            $this->updateFiretruckStatus($firetruck['FireTruck_id'], 'unavailable');
                            $this->updateTeamStatus($team['team_id'], 'unavailable');

                            // Calculate total travel time
                            $travelTime = $this->calculateTotalTravelTimeFire($fireStation, $latitude, $longitude);
                            echo "Total travel time: $travelTime seconds (" . $travelTime / 60 . " minutes)  \n";

                            // Insert firefighting form data and get user_id
                            $user_id = $this->insertFirefightingFormData($data);
                            if ($user_id) {
                                // Insert firefighting request details using the retrieved user_id
                                $this->insertFirefightingRequestDetails($data, $fireStation, $firetruck, $team, $user_id);
                            } else {
                                echo "Error: Could not retrieve user_id\n";
                            }

                            // Start tracking firetruck
                            $this->startTrackingFiretruck($from, $fireStation, $latitude, $longitude, $travelTime, $firetruck['FireTruck_id'], $team['team_id']);
                        } else {
                            $from->send(json_encode(['error' => 'No available team found']));
                        }
                    } else {
                        $from->send(json_encode(['error' => 'No available firetruck found']));
                    }
                } else {
                    $from->send(json_encode(['error' => 'No available fire_station found']));
                }
            }
        }
    }

    /*------------------------------------------firetruck-insertion-----------------------------------------*/

    private function insertFirefightingFormData($data)
    {
        try {
            $stmt = $this->pdo->prepare("
        INSERT INTO firefighting_form_info (user_name, phone_number, type_of_place)
        VALUES (:user_name, :phone_number, :type_of_place)
    ");

            $stmt->execute([
                'user_name' => $data['user_name'],
                'phone_number' => $data['phone_number'],
                'type_of_place' => $data['type_of_place']
            ]);

            $lastInsertId = $this->pdo->lastInsertId();
            if ($lastInsertId) {
                echo "Data inserted successfully. Last insert ID: " . $lastInsertId . "\n";
            } else {
                echo "Data insertion failed. Last insert ID is null.\n";
            }

            return $lastInsertId;
        } catch (Exception $e) {
            echo "An error has occurred(insertFirefightingFormData): " . $e->getMessage() . "\n";
            return null; // Return null to indicate failure
        }
    }

    private function insertFirefightingRequestDetails($data, $fireStation, $firetruck, $team, $user_id)
    {
        $request_time = date('Y-m-d H:i:s');
        $request_status = 'pending';
        $current_location = $data['latitude'] . ',' . $data['longitude'];
        $firestation_id = $fireStation['FireStation_id'];
        $firetruck_id = $firetruck['FireTruck_id'];
        $firestation_shift_team_id = $team['team_id'];

        $sql = "INSERT INTO firefighting_requests 
        (Request_time, Request_status, current_location, user_id, firestation_id, firetruck_id, firestation_shift_team_id) 
        VALUES 
        (:Request_time, :Request_status, :current_location,  :user_id, :firestation_id, :firetruck_id, :firestation_shift_team_id)";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':Request_time', $request_time);
            $stmt->bindParam(':Request_status', $request_status);
            $stmt->bindParam(':current_location', $current_location);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':firestation_id', $firestation_id);
            $stmt->bindParam(':firetruck_id', $firetruck_id);
            $stmt->bindParam(':firestation_shift_team_id', $firestation_shift_team_id);
            $stmt->execute();
            echo "Firefighting request details inserted successfully\n";
        } catch (Exception $e) {
            echo "An error has occurred(insertFirefightingRequestDetails): " . $e->getMessage() . "\n";
        }
    }

    /*-----------------------------------------------------------------------------------------------------*/
    private function insertAmbulanceFormData($data)
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO ambulance_form_info (user_name, Name_of_case_owner, phone_number, age, wight, Status_type, chronicDisesses, relative_relation)
        VALUES (:user_name, :Name_of_case_owner, :phone_number, :age, :wight, :Status_type, :chronicDisesses, :relative_relation)
    ");
        $stmt->execute([
            'user_name' => $data['user_name'],
            'Name_of_case_owner' => $data['patient_name'],
            'phone_number' => $data['phone_number'],
            'age' => $data['age'],
            'wight' => $data['weight'],
            'Status_type' => $data['patient_condition'],
            'chronicDisesses' => $data['chronic_diseases'],
            'relative_relation' => $data['relationship']
        ]);

        return $this->pdo->lastInsertId();
    }
    private function insertAmbulanceRequestDetails($data, $srcCenter, $ambulance, $team, $user_id)
    {
        $request_time = date('Y-m-d H:i:s');
        $request_status = 'pending';
        $current_location = $data['latitude'] . ',' . $data['longitude'];
        $src_center_id = $srcCenter['SRC_Center_id'];
        $ambulance_id = $ambulance['Ambulance_id'];
        $src_shift_team_id = $team['team_id'];

        $sql = "INSERT INTO ambulance_requests 
            (Request_time, Request_status, current_location, user_id, src_center_id, ambulance_id, src_shift_team_id) 
            VALUES 
            (:Request_time, :Request_status, :current_location, :user_id, :src_center_id, :ambulance_id, :src_shift_team_id)";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':Request_time', $request_time);
            $stmt->bindParam(':Request_status', $request_status);
            $stmt->bindParam(':current_location', $current_location);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':src_center_id', $src_center_id);
            $stmt->bindParam(':ambulance_id', $ambulance_id);
            $stmt->bindParam(':src_shift_team_id', $src_shift_team_id);
            $stmt->execute();
            echo "Ambulance request details inserted successfully\n";
        } catch (PDOException $e) {
            echo "An error has occurred: " . $e->getMessage() . "\n";
        }
    }

    private function getAvailableAmbulanceFromCenter($srcCenterId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM ambulances WHERE src_center_id = :src_center_id AND Ambulance_status = 'available' LIMIT 1");
        $stmt->execute(['src_center_id' => $srcCenterId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function getAvailableFiretruckFromStation($fireStationId)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM firetrucks WHERE FireStation_id = :fire_station_id AND FireTruck_status = 'available' LIMIT 1");
            $stmt->execute(['fire_station_id' => $fireStationId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "An error has occurred(getAvailableFiretruckFromStation): " . $e->getMessage() . "\n";
        }
    }

    private function getAvailableSRCTeam($srcCenterId)
    {
        $currentTime = date('H:i:s');
        echo "Current Time: " . $currentTime . "\n";

        $sql = "SELECT t.*
                FROM src_teams t
                JOIN src_shift_teams st ON t.team_id = st.team_id
                JOIN src_shifts s ON st.shift_id = s.shift_id
                WHERE s.src_center_id = :src_center_id
                AND (
                    (s.start_time <= :current_time AND s.end_time > :current_time)
                    OR (s.start_time > s.end_time AND (s.start_time <= :current_time OR s.end_time > :current_time))
                )
                AND t.team_status = 'available'
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['src_center_id' => $srcCenterId, 'current_time' => $currentTime]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            echo "No available team found\n";
        } else {
            echo "Available team found: " . json_encode($result) . "\n";
        }

        return $result;
    }
    private function getAvailablefirestationTeam($fireStationId)
    {
        try {
            $currentTime = date('H:i:s');
            echo "Current Time: " . $currentTime . "\n";

            $sql = "SELECT t.*
                FROM firestations_teams t
                JOIN firestations_shift_teams st ON t.team_id = st.team_id
                JOIN firestations_shifts s ON st.shift_id = s.shift_id
                WHERE s.FireStation_id  = :FireStation_id 
                AND (
                    (s.start_time <= :current_time AND s.end_time > :current_time)
                    OR (s.start_time > s.end_time AND (s.start_time <= :current_time OR s.end_time > :current_time))
                )
                AND t.team_status = 'available'
                LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['FireStation_id' => $fireStationId, 'current_time' => $currentTime]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$result) {
                echo "No available team found\n";
            } else {
                echo "Available team found: " . json_encode($result) . "\n";
            }

            return $result;
        } catch (Exception $e) {
            echo "An error has occurred(getAvailablefirestationTeam): " . $e->getMessage() . "\n";
        }
    }

    private function updateAmbulanceStatus($ambulanceId, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE ambulances SET Ambulance_status = :status WHERE Ambulance_id = :ambulance_id");
        $stmt->execute(['status' => $status, 'ambulance_id' => $ambulanceId]);
    }
    private function updateFiretruckLocation($firetruckId, $latitude, $longitude)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE firetrucks SET latitude = :latitude, longitude = :longitude WHERE FireTruck_id = :firetruck_id");
            $stmt->execute(['latitude' => $latitude, 'longitude' => $longitude, 'firetruck_id' => $firetruckId]);
        } catch (Exception $e) {
            echo "An error has occurred(updateFiretruckLocation): " . $e->getMessage() . "\n";
        }
    }

    private function updateTeamStatus($teamId, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE src_teams SET team_status = :status WHERE team_id = :team_id");
        $stmt->execute(['status' => $status, 'team_id' => $teamId]);
    }
    private function updatefirestationTeamStatus($teamId, $status)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE firestations_teams SET team_status = :status WHERE team_id = :team_id");
            $stmt->execute(['status' => $status, 'team_id' => $teamId]);
        } catch (Exception $e) {
            echo "An error has occurred(updatefirestationTeamStatus): " . $e->getMessage() . "\n";
        }
    }
    private function updateAmbulanceLocation($ambulanceId, $latitude, $longitude)
    {
        $stmt = $this->pdo->prepare("UPDATE ambulances SET latitude = :latitude, longitude = :longitude WHERE Ambulance_id = :ambulance_id");
        $stmt->execute(['latitude' => $latitude, 'longitude' => $longitude, 'ambulance_id' => $ambulanceId]);
    }

    private function updateFiretruckStatus($firetruckId, $status)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE firetrucks SET FireTruck_status = :status WHERE FireTruck_id = :firetruck_id");
            $stmt->execute(['status' => $status, 'firetruck_id' => $firetruckId]);
        } catch (Exception $e) {
            echo "An error has occurred(updateFiretruckStatus) : " . $e->getMessage() . "\n";
        }
    }

    private function calculateTotalTravelTime($srcCenter, $requestLatitude, $requestLongitude, $hospital)
    {
        $speed = 600; // km/h
        $locations = [
            ['lat' => $srcCenter['latitude'], 'lng' => $srcCenter['longitude']],
            ['lat' => $requestLatitude, 'lng' => $requestLongitude],
            ['lat' => $hospital['latitude'], 'lng' => $hospital['longitude']],
            ['lat' => $srcCenter['latitude'], 'lng' => $srcCenter['longitude']]
        ];

        $totalDistance = 0;
        for ($i = 0; $i < count($locations) - 1; $i++) {
            $totalDistance += $this->calculateDistance($locations[$i]['lat'], $locations[$i]['lng'], $locations[$i + 1]['lat'], $locations[$i + 1]['lng']);
        }

        $totalTime = ($totalDistance / $speed) * 3600; // seconds
        return $totalTime;
    }
    private function calculateTotalTravelTimeFire($fireStation, $requestLatitude, $requestLongitude)
    {
        $speed = 400; // km/h
        $locations = [
            ['lat' => $fireStation['latitude'], 'lng' => $fireStation['longitude']],
            ['lat' => $requestLatitude, 'lng' => $requestLongitude],
            ['lat' => $fireStation['latitude'], 'lng' => $fireStation['longitude']]
        ];

        $totalDistance = 0;
        for ($i = 0; $i < count($locations) - 1; $i++) {
            $totalDistance += $this->calculateDistance($locations[$i]['lat'], $locations[$i]['lng'], $locations[$i + 1]['lat'], $locations[$i + 1]['lng']);
        }

        $totalTime = ($totalDistance / $speed) * 3600; // seconds
        return $totalTime;
    }

    private function startTrackingAmbulance($from, $srcCenter, $requestLatitude, $requestLongitude, $hospital, $totalTime, $ambulanceId, $teamId)
    {
        $locations = [
            ['lat' => $srcCenter['latitude'], 'lng' => $srcCenter['longitude']],
            ['lat' => $requestLatitude, 'lng' => $requestLongitude],
            ['lat' => $hospital['latitude'], 'lng' => $hospital['longitude']],
            ['lat' => $srcCenter['latitude'], 'lng' => $srcCenter['longitude']]
        ];

        $totalSteps = floor($totalTime / 5); // assuming we update every 5 seconds
        $step = 0;

        $timer = $this->loop->addPeriodicTimer(5, function () use ($from, $locations, &$step, $totalSteps, $ambulanceId, $teamId, &$timer) {
            if ($step < $totalSteps) {
                $progress = ($step / $totalSteps);
                $currentLocation = $this->calculateIntermediateLocation($locations, $progress);

                $this->updateAmbulanceLocation($ambulanceId, $currentLocation['lat'], $currentLocation['lng']);

                $response = [
                    'action' => 'update_location',
                    'latitude' => $currentLocation['lat'],
                    'longitude' => $currentLocation['lng']
                ];

                $from->send(json_encode($response));

                $step++;
            } else {
                $this->loop->cancelTimer($timer);
                $this->updateAmbulanceStatus($ambulanceId, 'available');
                $this->updateTeamStatus($teamId, 'available');
                $response = [
                    'action' => 'update_location',
                    'message' => 'Ambulance has reached the destination and the hospital.'
                ];
                $from->send(json_encode($response));
                echo "Ambulance and team are now available again\n";
            }
        });
    }

    private function startTrackingFiretruck($from, $fireStation, $requestLatitude, $requestLongitude, $totalTime, $firetruckId, $teamId)
    {
        try {
            $locations = [
                ['lat' => $fireStation['latitude'], 'lng' => $fireStation['longitude']],
                ['lat' => $requestLatitude, 'lng' => $requestLongitude],
                ['lat' => $fireStation['latitude'], 'lng' => $fireStation['longitude']]
            ];

            $totalSteps = floor($totalTime / 5); // assuming we update every 5 seconds
            $step = 0;

            $timer = $this->loop->addPeriodicTimer(5, function () use ($from, $locations, &$step, $totalSteps, $firetruckId, $teamId, &$timer) {
                if ($step < $totalSteps) {
                    $progress = ($step / $totalSteps);
                    $currentLocation = $this->calculateIntermediateLocation($locations, $progress);

                    $this->updateFiretruckLocation($firetruckId, $currentLocation['lat'], $currentLocation['lng']);

                    $response = [
                        'action' => 'update_location',
                        'latitude' => $currentLocation['lat'],
                        'longitude' => $currentLocation['lng']
                    ];

                    $from->send(json_encode($response));

                    $step++;
                } else {
                    $this->loop->cancelTimer($timer);
                    $this->updateFiretruckStatus($firetruckId, 'available');
                    $this->updatefirestationTeamStatus($teamId, 'available');
                    $response = [
                        'action' => 'update_location',
                        'message' => 'Firetruck has reached the destination.'
                    ];
                    $from->send(json_encode($response));
                    echo "Firetruck is now available again\n";
                }
            });
        } catch (Exception $e) {
            echo "An error has occurred(startTrackingFiretruck) : " . $e->getMessage() . "\n";
        }
    }

    private function calculateIntermediateLocation($locations, $progress)
    {
        $totalDistance = 0;
        for ($i = 0; $i < count($locations) - 1; $i++) {
            $totalDistance += $this->calculateDistance($locations[$i]['lat'], $locations[$i]['lng'], $locations[$i + 1]['lat'], $locations[$i + 1]['lng']);
        }

        $distanceTravelled = $progress * $totalDistance;

        $accumulatedDistance = 0;
        for ($i = 0; $i < count($locations) - 1; $i++) {
            $segmentDistance = $this->calculateDistance($locations[$i]['lat'], $locations[$i]['lng'], $locations[$i + 1]['lat'], $locations[$i + 1]['lng']);
            if ($accumulatedDistance + $segmentDistance >= $distanceTravelled) {
                $remainingDistance = $distanceTravelled - $accumulatedDistance;
                $ratio = $remainingDistance / $segmentDistance;

                $lat = $locations[$i]['lat'] + $ratio * ($locations[$i + 1]['lat'] - $locations[$i]['lat']);
                $lng = $locations[$i]['lng'] + $ratio * ($locations[$i + 1]['lng'] - $locations[$i]['lng']);

                return ['lat' => $lat, 'lng' => $lng];
            } else {
                $accumulatedDistance += $segmentDistance;
            }
        }

        return end($locations);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return $distance;
    }

    private function findNearestSrcCenterWithAvailableAmbulance($latitude, $longitude)
    {
        $stmt = $this->pdo->query("SELECT * FROM src_centers");
        $centers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $nearestCenter = null;
        $minDistance = PHP_INT_MAX;

        foreach ($centers as $center) {
            $distance = $this->calculateDistance($latitude, $longitude, $center['latitude'], $center['longitude']);
            if ($distance < $minDistance) {
                $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM ambulances WHERE src_center_id = :src_center_id AND Ambulance_status = 'available'");
                $stmt->execute(['src_center_id' => $center['SRC_Center_id']]);
                $availableAmbulances = $stmt->fetchColumn();

                if ($availableAmbulances > 0) {
                    $minDistance = $distance;
                    $nearestCenter = $center;
                }
            }
        }

        return $nearestCenter;
    }

    private function findNearestHospital($latitude, $longitude)
    {
        $stmt = $this->pdo->query("SELECT * FROM hospitals");
        $hospitals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $nearestHospital = null;
        $minDistance = PHP_INT_MAX;

        foreach ($hospitals as $hospital) {
            $distance = $this->calculateDistance($latitude, $longitude, $hospital['latitude'], $hospital['longitude']);
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestHospital = $hospital;
            }
        }

        return $nearestHospital;
    }

    private function findNearestFireStationWithAvailableFiretruck($latitude, $longitude)
    {
        try {
            $stmt = $this->pdo->query("SELECT * FROM firestations");
            $stations = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $nearestStation = null;
            $minDistance = PHP_INT_MAX;

            foreach ($stations as $station) {
                $distance = $this->calculateDistance($latitude, $longitude, $station['latitude'], $station['longitude']);
                if ($distance < $minDistance) {
                    $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM firetrucks WHERE FireStation_id = :fire_station_id AND FireTruck_status = 'available'");
                    $stmt->execute(['fire_station_id' => $station['FireStation_id']]);
                    $availableFiretrucks = $stmt->fetchColumn();

                    if ($availableFiretrucks > 0) {
                        $minDistance = $distance;
                        $nearestStation = $station;
                    }
                }
            }

            return $nearestStation;
        } catch (Exception $e) {
            echo "An error has occurred(findNearestFireStationWithAvailableFiretruck): " . $e->getMessage() . "\n";
        }
    }


    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "An error has occurred -_-   : {$e->getMessage()}\n";
        $conn->close();
    }
}

$loop = LoopFactory::create();
$webSocket = new WebSocketServer($loop);
$socket = new React\Socket\Server('0.0.0.0:8080', $loop);
$server = new Ratchet\Server\IoServer(
    new Ratchet\Http\HttpServer(
        new Ratchet\WebSocket\WsServer(
            $webSocket
        )
    ),
    $socket,
    $loop
);

echo "WebSocket server started on port 8080\n";
$loop->run();
