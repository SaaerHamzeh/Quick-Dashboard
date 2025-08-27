<?php
require 'vendor/autoload.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use FranciscoP\Geometry\Polyline; // استيراد المكتبة

class AmbulanceTrackingServer implements MessageComponentInterface
{
    protected $clients;
    protected $pdo;

    public function __construct($pdo)
    {
        $this->clients = new \SplObjectStorage;
        $this->pdo = $pdo;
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

        if ($data['type'] == 'request_ambulance') {
            echo "Processing ambulance request...\n";
            $userLocation = $data['location'];
            $center = $this->getNearestCenter($userLocation['lat'], $userLocation['lng']);
            $ambulance = $this->getAvailableAmbulance($center['SRC_Center_id']);

            if ($ambulance) {
                echo "Assigning ambulance ID: " . $ambulance['Ambulance_id'] . "\n";
                $this->updateAmbulanceStatus($ambulance['Ambulance_id'], 'unavailable');
                $from->send(json_encode([
                    'type' => 'ambulance_assigned',
                    'ambulance_id' => $ambulance['Ambulance_id'],
                    'ambulance_location' => [
                        'lat' => $ambulance['latitude'],
                        'lng' => $ambulance['longitude']
                    ]
                ]));
                $this->simulateAmbulanceMovement($ambulance['Ambulance_id'], $ambulance['latitude'], $ambulance['longitude'], $userLocation['lat'], $userLocation['lng'], $center['latitude'], $center['longitude']);
            } else {
                echo "No available ambulances.\n";
                $from->send(json_encode(['error' => 'No available ambulances']));
            }
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

    private function getNearestCenter($userLat, $userLng)
    {
        $stmt = $this->pdo->prepare("SELECT SRC_Center_id, SRC_Center_name, latitude, longitude,
                           (3959 * ACOS(COS(RADIANS(:userLat)) * COS(RADIANS(latitude)) *
                           COS(RADIANS(longitude) - RADIANS(:userLng)) + SIN(RADIANS(:userLat)) *
                           SIN(RADIANS(latitude)))) AS distance
                           FROM src_centers
                           ORDER BY distance LIMIT 1");
        $stmt->execute(['userLat' => $userLat, 'userLng' => $userLng]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function getAvailableAmbulance($centerId)
    {
        $stmt = $this->pdo->prepare("SELECT Ambulance_id, latitude, longitude FROM ambulances
                           WHERE src_center_id = :centerId AND Ambulance_status = 'available' LIMIT 1");
        $stmt->execute(['centerId' => $centerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function updateAmbulanceStatus($ambulanceId, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE ambulances SET Ambulance_status = :status WHERE Ambulance_id = :ambulanceId");
        $stmt->execute(['status' => $status, 'ambulanceId' => $ambulanceId]);
    }

    private function getNearestHospital($userLat, $userLng)
    {
        $stmt = $this->pdo->prepare("SELECT Hospital_id, Hospital_name, latitude, longitude,
                           (3959 * ACOS(COS(RADIANS(:userLat)) * COS(RADIANS(latitude)) *
                           COS(RADIANS(longitude) - RADIANS(:userLng)) + SIN(RADIANS(:userLat)) *
                           SIN(RADIANS(latitude)))) AS distance
                           FROM hospitals
                           ORDER BY distance LIMIT 1");
        $stmt->execute(['userLat' => $userLat, 'userLng' => $userLng]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function getOptimalRoute($startLat, $startLng, $endLat, $endLng, $ambulanceSpeed, $delayPerStep)
    {
        $distance = $this->distance($startLat, $startLng, $endLat, $endLng);
        $speed = $ambulanceSpeed / 3.6; // تحويل السرعة من كم/س إلى م/ث
        $distancePerStep = $speed * $delayPerStep; // المسافة التي تقطعها السيارة في كل خطوة
        $steps = max(1, ceil($distance / $distancePerStep)); // حساب عدد الخطوات المطلوبة

        $path = [];
        for ($i = 0; $i <= $steps; $i++) {
            $lat = $startLat + ($endLat - $startLat) * ($i / $steps);
            $lng = $startLng + ($endLng - $startLng) * ($i / $steps);
            $path[] = ['lat' => $lat, 'lng' => $lng];
        }
        return $path;
    }

    private function simulateAmbulanceMovement($ambulanceId, $startLat, $startLng, $endLat, $endLng, $centerLat, $centerLng, $ambulanceSpeed = 1000, $delayPerStep = 1)
    {
        $toUserPath = $this->getOptimalRoute($startLat, $startLng, $endLat, $endLng, $ambulanceSpeed, $delayPerStep);
        $nearestHospital = $this->getNearestHospital($endLat, $endLng);
        $toHospitalPath = $this->getOptimalRoute($endLat, $endLng, $nearestHospital['latitude'], $nearestHospital['longitude'], $ambulanceSpeed, $delayPerStep);

        if (empty($toUserPath) || empty($toHospitalPath)) {
            echo "Error: One of the paths is empty.\n";
            return;
        }

        $fullPath = array_merge($toUserPath, $toHospitalPath);

        if (empty($fullPath)) {
            echo "Error: Path is empty.\n";
            return;
        }

        $totalDistance = $this->calculateTotalDistance($fullPath);

        if ($totalDistance == 0) {
            echo "Error: Total distance is zero.\n";
            return;
        }

        $speed = $ambulanceSpeed / 3.6; // تحويل السرعة من كم/س إلى م/ث

        $index = 0;
        $numPoints = count($fullPath);

        while ($index < $numPoints - 1) {
            $currentPosition = $fullPath[$index];
            $nextPosition = $fullPath[$index + 1];
            $distance = $this->distance($currentPosition['lat'], $currentPosition['lng'], $nextPosition['lat'], $nextPosition['lng']);
            $index++;

            $stmt = $this->pdo->prepare("UPDATE ambulances SET latitude = :lat, longitude = :lng WHERE Ambulance_id = :ambulanceId");
            $stmt->execute(['lat' => $currentPosition['lat'], 'lng' => $currentPosition['lng'], 'ambulanceId' => $ambulanceId]);

            foreach ($this->clients as $client) {
                $client->send(json_encode([
                    'type' => 'ambulance_update',
                    'ambulance_id' => $ambulanceId,
                    'position' => $currentPosition
                ]));
            }

            echo "Step {$index}: Lat {$currentPosition['lat']}, Lng {$currentPosition['lng']}\n";

            usleep($delayPerStep * 1000000); // محاكاة الحركة بتأخير زمني بناءً على الوقت المحسوب لكل خطوة
        }

        $this->updateAmbulanceStatus($ambulanceId, 'available');
    }


    private function calculateTotalDistance($path)
    {
        $totalDistance = 0;
        for ($i = 1; $i < count($path); $i++) {
            $totalDistance += $this->distance(
                $path[$i - 1]['lat'],
                $path[$i - 1]['lng'],
                $path[$i]['lat'],
                $path[$i]['lng']
            );
        }
        return $totalDistance;
    }

    private function distance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}

// إعداد الاتصال بقاعدة البيانات
$dsn = 'mysql:host=localhost;dbname=quick';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$pdo = new PDO($dsn, $username, $password, $options);

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new AmbulanceTrackingServer($pdo)
        )
    ),
    8081
);

$server->run();
