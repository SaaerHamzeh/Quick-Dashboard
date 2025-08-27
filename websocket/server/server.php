<?php
require 'vendor/autoload.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

class AmbulanceTrackingServer implements MessageComponentInterface
{
    protected $clients; // لتخزين العملاء المتصلين
    protected $pdo; // لتخزين الاتصال بقاعدة البيانات

    // يتم استدعاء هذا المُنشئ عند إنشاء كائن جديد من الخادم
    public function __construct($pdo)
    {
        $this->clients = new \SplObjectStorage;
        $this->pdo = $pdo;
    }

    // يتم استدعاء هذه الدالة عند فتح اتصال جديد
    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        echo "New connection! ({$conn->resourceId})\n";
    }

    // يتم استدعاء هذه الدالة عند استقبال رسالة من أحد العملاء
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
                $this->simulateAmbulanceMovement(
                    $ambulance['Ambulance_id'],
                    $ambulance['latitude'],
                    $ambulance['longitude'],
                    $userLocation['lat'],
                    $userLocation['lng'],
                    $center['latitude'],
                    $center['longitude']
                );
            } else {
                echo "No available ambulances.\n";
                $from->send(json_encode(['error' => 'No available ambulances']));
            }
        }
    }

    // يتم استدعاء هذه الدالة عند إغلاق اتصال
    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    // يتم استدعاء هذه الدالة عند حدوث خطأ في الاتصال
    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

    // دالة للعثور على أقرب مركز إسعاف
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

    // دالة للحصول على سيارة إسعاف متاحة في مركز معين
    private function getAvailableAmbulance($centerId)
    {
        $stmt = $this->pdo->prepare("SELECT Ambulance_id, latitude, longitude FROM ambulances
                       WHERE src_center_id = :centerId AND Ambulance_status = 'available' LIMIT 1");
        $stmt->execute(['centerId' => $centerId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // دالة لتحديث حالة سيارة الإسعاف
    private function updateAmbulanceStatus($ambulanceId, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE ambulances SET Ambulance_status = :status WHERE Ambulance_id = :ambulanceId");
        $stmt->execute(['status' => $status, 'ambulanceId' => $ambulanceId]);
    }

    // دالة لمحاكاة حركة سيارة الإسعاف
    private function simulateAmbulanceMovement($ambulanceId, $startLat, $startLng, $endLat, $endLng, $centerLat, $centerLng, $delayPerStep = 1)
    {
        $toUserPath = $this->getOptimalRoute($startLat, $startLng, $endLat, $endLng);
        $nearestHospital = $this->getNearestHospital($endLat, $endLng);
        $toHospitalPath = $this->getOptimalRoute($endLat, $endLng, $nearestHospital['latitude'], $nearestHospital['longitude']);
        $toCenterPath = $this->getOptimalRoute($nearestHospital['latitude'], $nearestHospital['longitude'], $centerLat, $centerLng);

        if (empty($toUserPath) || empty($toHospitalPath) || empty($toCenterPath)) {
            echo "Error: One of the paths is empty.\n";
            return;
        }

        $fullPath = array_merge($toUserPath, $toHospitalPath, $toCenterPath);

        if (empty($fullPath)) {
            echo "Error: Path is empty.\n";
            return;
        }

        $totalDistance = $this->calculateTotalDistance($fullPath);

        if ($totalDistance == 0) {
            echo "Error: Total distance is zero.\n";
            return;
        }

        $speed = 60 / 3.6; // 60 km/h in m/s

        if (count($fullPath) <= 1) {
            echo "Error: Path has insufficient points for movement.\n";
            return;
        }

        $index = 0;
        $totalTime = 0; // تهيئة متغير لحساب الوقت الكلي

        while ($index < count($fullPath)) {
            $currentPosition = $fullPath[$index];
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

            if ($index < count($fullPath) - 1) {
                $nextPosition = $fullPath[$index];
                $distanceToNextPoint = $this->distance(
                    $currentPosition['lat'],
                    $currentPosition['lng'],
                    $nextPosition['lat'],
                    $nextPosition['lng']
                );
                $timeToNextPoint = $distanceToNextPoint / $speed;

                // إضافة الوقت المستغرق للوصول إلى النقطة التالية إلى الوقت الكلي
                $totalTime += $timeToNextPoint;
            } else {
                $timeToNextPoint = $delayPerStep;
            }

            $startTime = microtime(true);
            usleep($timeToNextPoint * 1000000); // تأخير زمني بالمايكروثانية بناءً على الوقت المحسوب لكل خطوة
            $endTime = microtime(true);
            $actualDelay = $endTime - $startTime;
            echo "Actual delay: {$actualDelay} seconds\n\n";
        }

        // تحديث حالة السيارة إلى متاحة عند العودة إلى المركز
        $this->updateAmbulanceStatus($ambulanceId, 'available');

        // إرجاع الوقت الكلي للرحلة
        return $totalTime;
    }

    // دالة للعثور على أقرب مشفى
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

    // دالة للحصول على المسار الأمثل بين نقطتين باستخدام Google Maps Directions API
    private function getOptimalRoute($startLat, $startLng, $endLat, $endLng)
    {
        $apiKey = 'AIzaSyC5E7R3dYFWnQviWnITt84tn3wAGH6R7Cc'; // استبدل بمفتاح API الخاص بك
        $url = "https://maps.googleapis.com/maps/api/directions/json?origin={$startLat},{$startLng}&destination={$endLat},{$endLng}&key={$apiKey}";

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data['status'] != 'OK') {
            echo "Error fetching route: " . $data['status'] . "\n";
            return [];
        }

        $path = [];
        foreach ($data['routes'][0]['legs'][0]['steps'] as $step) {
            $path[] = [
                'lat' => $step['start_location']['lat'],
                'lng' => $step['start_location']['lng']
            ];
            $path[] = [
                'lat' => $step['end_location']['lat'],
                'lng' => $step['end_location']['lng']
            ];
        }

        return $path;
    }

    // دالة لحساب المسافة الإجمالية للمسار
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
    8080
);

$server->run();
