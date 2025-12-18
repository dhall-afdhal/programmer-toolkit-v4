<?php

namespace Toolkit;

/**
 * IoT Manager Class - IoT Device Management & Communication
 * 
 * Tools untuk manajemen perangkat IoT, komunikasi MQTT, dan device control
 * 
 * @package Toolkit
 * @version 4.0.0
 */
class IoTManager
{
    private static $devices = [];
    private static $sensors = [];

    /**
     * Register Device - Daftarkan device IoT
     * 
     * @param string $deviceId
     * @param array $config
     * @return array
     */
    public static function registerDevice(string $deviceId, array $config): array
    {
        $device = [
            'id' => $deviceId,
            'name' => $config['name'] ?? 'Unknown Device',
            'type' => $config['type'] ?? 'sensor',
            'status' => 'offline',
            'last_seen' => null,
            'location' => $config['location'] ?? null,
            'capabilities' => $config['capabilities'] ?? [],
            'metadata' => $config['metadata'] ?? [],
            'registered_at' => date('Y-m-d H:i:s')
        ];
        
        self::$devices[$deviceId] = $device;
        return $device;
    }

    /**
     * Update Device Status - Update status device
     * 
     * @param string $deviceId
     * @param string $status
     * @return bool
     */
    public static function updateDeviceStatus(string $deviceId, string $status): bool
    {
        if (!isset(self::$devices[$deviceId])) {
            return false;
        }
        
        self::$devices[$deviceId]['status'] = $status;
        self::$devices[$deviceId]['last_seen'] = date('Y-m-d H:i:s');
        return true;
    }

    /**
     * Read Sensor Data - Baca data dari sensor
     * 
     * @param string $deviceId
     * @param string $sensorType
     * @return array|null
     */
    public static function readSensorData(string $deviceId, string $sensorType): ?array
    {
        if (!isset(self::$devices[$deviceId])) {
            return null;
        }
        
        $device = self::$devices[$deviceId];
        
        // Simulate sensor reading
        $data = [
            'device_id' => $deviceId,
            'sensor_type' => $sensorType,
            'value' => self::simulateSensorReading($sensorType),
            'unit' => self::getSensorUnit($sensorType),
            'timestamp' => date('Y-m-d H:i:s'),
            'quality' => 'good'
        ];
        
        if (!isset(self::$sensors[$deviceId])) {
            self::$sensors[$deviceId] = [];
        }
        
        self::$sensors[$deviceId][] = $data;
        
        // Keep only last 100 readings
        if (count(self::$sensors[$deviceId]) > 100) {
            array_shift(self::$sensors[$deviceId]);
        }
        
        return $data;
    }

    /**
     * Control Device - Kontrol device (on/off, set value, etc)
     * 
     * @param string $deviceId
     * @param string $action
     * @param mixed $value
     * @return bool
     */
    public static function controlDevice(string $deviceId, string $action, $value = null): bool
    {
        if (!isset(self::$devices[$deviceId])) {
            return false;
        }
        
        $device = self::$devices[$deviceId];
        
        switch ($action) {
            case 'on':
                self::$devices[$deviceId]['status'] = 'online';
                return true;
            case 'off':
                self::$devices[$deviceId]['status'] = 'offline';
                return true;
            case 'set':
                if (isset($device['capabilities']['settable'])) {
                    self::$devices[$deviceId]['current_value'] = $value;
                    return true;
                }
                return false;
            default:
                return false;
        }
    }

    /**
     * Get Device Status - Get status device
     * 
     * @param string $deviceId
     * @return array|null
     */
    public static function getDeviceStatus(string $deviceId): ?array
    {
        if (!isset(self::$devices[$deviceId])) {
            return null;
        }
        
        $device = self::$devices[$deviceId];
        $sensorData = self::$sensors[$deviceId] ?? [];
        
        return [
            'device' => $device,
            'latest_sensor_data' => !empty($sensorData) ? end($sensorData) : null,
            'sensor_count' => count($sensorData)
        ];
    }

    /**
     * Get All Devices - Get semua devices
     * 
     * @param array $filters
     * @return array
     */
    public static function getAllDevices(array $filters = []): array
    {
        $devices = self::$devices;
        
        if (isset($filters['status'])) {
            $devices = array_filter($devices, function($device) use ($filters) {
                return $device['status'] === $filters['status'];
            });
        }
        
        if (isset($filters['type'])) {
            $devices = array_filter($devices, function($device) use ($filters) {
                return $device['type'] === $filters['type'];
            });
        }
        
        return array_values($devices);
    }

    /**
     * Get Sensor History - Get history data sensor
     * 
     * @param string $deviceId
     * @param int $limit
     * @return array
     */
    public static function getSensorHistory(string $deviceId, int $limit = 50): array
    {
        if (!isset(self::$sensors[$deviceId])) {
            return [];
        }
        
        return array_slice(self::$sensors[$deviceId], -$limit);
    }

    /**
     * Analyze Sensor Data - Analisis data sensor
     * 
     * @param string $deviceId
     * @return array
     */
    public static function analyzeSensorData(string $deviceId): array
    {
        if (!isset(self::$sensors[$deviceId]) || empty(self::$sensors[$deviceId])) {
            return [];
        }
        
        $data = self::$sensors[$deviceId];
        $values = array_column($data, 'value');
        
        return [
            'count' => count($values),
            'min' => min($values),
            'max' => max($values),
            'average' => array_sum($values) / count($values),
            'median' => self::calculateMedian($values),
            'standard_deviation' => self::calculateStandardDeviation($values),
            'trend' => self::detectTrend($values)
        ];
    }

    /**
     * Create MQTT Message - Buat pesan MQTT
     * 
     * @param string $topic
     * @param array $payload
     * @return array
     */
    public static function createMQTTMessage(string $topic, array $payload): array
    {
        return [
            'topic' => $topic,
            'payload' => json_encode($payload),
            'qos' => 1,
            'retain' => false,
            'timestamp' => time()
        ];
    }

    /**
     * Parse MQTT Message - Parse pesan MQTT
     * 
     * @param string $topic
     * @param string $payload
     * @return array
     */
    public static function parseMQTTMessage(string $topic, string $payload): array
    {
        return [
            'topic' => $topic,
            'data' => json_decode($payload, true),
            'device_id' => self::extractDeviceIdFromTopic($topic),
            'timestamp' => time()
        ];
    }

    /**
     * Device Health Check - Cek kesehatan device
     * 
     * @param string $deviceId
     * @return array
     */
    public static function deviceHealthCheck(string $deviceId): array
    {
        if (!isset(self::$devices[$deviceId])) {
            return ['status' => 'not_found'];
        }
        
        $device = self::$devices[$deviceId];
        $lastSeen = strtotime($device['last_seen'] ?? '1970-01-01');
        $timeSinceLastSeen = time() - $lastSeen;
        
        $health = [
            'device_id' => $deviceId,
            'status' => $device['status'],
            'last_seen' => $device['last_seen'],
            'time_since_last_seen' => $timeSinceLastSeen,
            'health' => 'good'
        ];
        
        if ($timeSinceLastSeen > 3600) { // 1 hour
            $health['health'] = 'warning';
            $health['message'] = 'Device has not been seen for more than 1 hour';
        }
        
        if ($timeSinceLastSeen > 86400) { // 24 hours
            $health['health'] = 'critical';
            $health['message'] = 'Device has not been seen for more than 24 hours';
        }
        
        return $health;
    }

    // Private helper methods
    
    private static function simulateSensorReading(string $sensorType): float
    {
        $ranges = [
            'temperature' => [20, 30],
            'humidity' => [40, 60],
            'pressure' => [980, 1020],
            'light' => [0, 1000],
            'motion' => [0, 1]
        ];
        
        $range = $ranges[$sensorType] ?? [0, 100];
        return mt_rand($range[0] * 100, $range[1] * 100) / 100;
    }

    private static function getSensorUnit(string $sensorType): string
    {
        $units = [
            'temperature' => '°C',
            'humidity' => '%',
            'pressure' => 'hPa',
            'light' => 'lux',
            'motion' => 'binary'
        ];
        
        return $units[$sensorType] ?? 'unit';
    }

    private static function calculateMedian(array $values): float
    {
        sort($values);
        $count = count($values);
        $middle = floor(($count - 1) / 2);
        
        if ($count % 2) {
            return $values[$middle];
        } else {
            return ($values[$middle] + $values[$middle + 1]) / 2;
        }
    }

    private static function calculateStandardDeviation(array $values): float
    {
        $mean = array_sum($values) / count($values);
        $variance = 0;
        
        foreach ($values as $value) {
            $variance += pow($value - $mean, 2);
        }
        
        return sqrt($variance / count($values));
    }

    private static function detectTrend(array $values): string
    {
        if (count($values) < 2) {
            return 'insufficient_data';
        }
        
        $firstHalf = array_slice($values, 0, floor(count($values) / 2));
        $secondHalf = array_slice($values, floor(count($values) / 2));
        
        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);
        
        $diff = $secondAvg - $firstAvg;
        $threshold = abs($firstAvg) * 0.05; // 5% threshold
        
        if ($diff > $threshold) {
            return 'increasing';
        } elseif ($diff < -$threshold) {
            return 'decreasing';
        } else {
            return 'stable';
        }
    }

    private static function extractDeviceIdFromTopic(string $topic): ?string
    {
        // Extract device ID from MQTT topic pattern: devices/{deviceId}/...
        if (preg_match('/devices\/([^\/]+)/', $topic, $matches)) {
            return $matches[1];
        }
        return null;
    }
}

