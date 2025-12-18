<?php

namespace Toolkit;

/**
 * AR/VR Helper Class - Augmented & Virtual Reality Utilities
 * 
 * Tools untuk AR/VR development, 3D transformations, dan spatial computing
 * 
 * @package Toolkit
 * @version 4.0.0
 */
class ARVRHelper
{
    /**
     * Create 3D Vector - Buat 3D vector
     * 
     * @param float $x
     * @param float $y
     * @param float $z
     * @return array
     */
    public static function createVector(float $x, float $y, float $z): array
    {
        return [
            'x' => $x,
            'y' => $y,
            'z' => $z,
            'magnitude' => sqrt($x * $x + $y * $y + $z * $z)
        ];
    }

    /**
     * Vector Addition - Tambah dua vector
     * 
     * @param array $v1
     * @param array $v2
     * @return array
     */
    public static function vectorAdd(array $v1, array $v2): array
    {
        return self::createVector(
            $v1['x'] + $v2['x'],
            $v1['y'] + $v2['y'],
            $v1['z'] + $v2['z']
        );
    }

    /**
     * Vector Subtraction - Kurangi dua vector
     * 
     * @param array $v1
     * @param array $v2
     * @return array
     */
    public static function vectorSubtract(array $v1, array $v2): array
    {
        return self::createVector(
            $v1['x'] - $v2['x'],
            $v1['y'] - $v2['y'],
            $v1['z'] - $v2['z']
        );
    }

    /**
     * Dot Product - Hitung dot product
     * 
     * @param array $v1
     * @param array $v2
     * @return float
     */
    public static function dotProduct(array $v1, array $v2): float
    {
        return $v1['x'] * $v2['x'] + $v1['y'] * $v2['y'] + $v1['z'] * $v2['z'];
    }

    /**
     * Cross Product - Hitung cross product
     * 
     * @param array $v1
     * @param array $v2
     * @return array
     */
    public static function crossProduct(array $v1, array $v2): array
    {
        return self::createVector(
            $v1['y'] * $v2['z'] - $v1['z'] * $v2['y'],
            $v1['z'] * $v2['x'] - $v1['x'] * $v2['z'],
            $v1['x'] * $v2['y'] - $v1['y'] * $v2['x']
        );
    }

    /**
     * Normalize Vector - Normalisasi vector
     * 
     * @param array $vector
     * @return array
     */
    public static function normalizeVector(array $vector): array
    {
        $magnitude = $vector['magnitude'] ?? sqrt($vector['x'] * $vector['x'] + $vector['y'] * $vector['y'] + $vector['z'] * $vector['z']);
        
        if ($magnitude == 0) {
            return $vector;
        }
        
        return self::createVector(
            $vector['x'] / $magnitude,
            $vector['y'] / $magnitude,
            $vector['z'] / $magnitude
        );
    }

    /**
     * Create Quaternion - Buat quaternion untuk rotasi
     * 
     * @param float $w
     * @param float $x
     * @param float $y
     * @param float $z
     * @return array
     */
    public static function createQuaternion(float $w, float $x, float $y, float $z): array
    {
        return [
            'w' => $w,
            'x' => $x,
            'y' => $y,
            'z' => $z,
            'magnitude' => sqrt($w * $w + $x * $x + $y * $y + $z * $z)
        ];
    }

    /**
     * Quaternion from Euler - Buat quaternion dari Euler angles
     * 
     * @param float $pitch
     * @param float $yaw
     * @param float $roll
     * @return array
     */
    public static function quaternionFromEuler(float $pitch, float $yaw, float $roll): array
    {
        $cy = cos($yaw * 0.5);
        $sy = sin($yaw * 0.5);
        $cp = cos($pitch * 0.5);
        $sp = sin($pitch * 0.5);
        $cr = cos($roll * 0.5);
        $sr = sin($roll * 0.5);
        
        return self::createQuaternion(
            $cr * $cp * $cy + $sr * $sp * $sy,
            $sr * $cp * $cy - $cr * $sp * $sy,
            $cr * $sp * $cy + $sr * $cp * $sy,
            $cr * $cp * $sy - $sr * $sp * $cy
        );
    }

    /**
     * Rotate Vector with Quaternion - Rotasi vector menggunakan quaternion
     * 
     * @param array $vector
     * @param array $quaternion
     * @return array
     */
    public static function rotateVector(array $vector, array $quaternion): array
    {
        // q * v * q^-1
        $q = $quaternion;
        $v = self::createQuaternion(0, $vector['x'], $vector['y'], $vector['z']);
        
        // Simplified rotation
        $qConj = self::createQuaternion($q['w'], -$q['x'], -$q['y'], -$q['z']);
        
        // This is simplified - full implementation would do proper quaternion multiplication
        return $vector; // Placeholder
    }

    /**
     * Calculate Distance - Hitung jarak antara dua titik 3D
     * 
     * @param array $point1
     * @param array $point2
     * @return float
     */
    public static function calculateDistance(array $point1, array $point2): float
    {
        $dx = $point2['x'] - $point1['x'];
        $dy = $point2['y'] - $point1['y'];
        $dz = $point2['z'] - $point1['z'];
        
        return sqrt($dx * $dx + $dy * $dy + $dz * $dz);
    }

    /**
     * Create Transformation Matrix - Buat matrix transformasi 4x4
     * 
     * @param array $translation
     * @param array $rotation
     * @param array $scale
     * @return array
     */
    public static function createTransformationMatrix(array $translation, array $rotation, array $scale): array
    {
        // 4x4 transformation matrix
        return [
            [$scale['x'], 0, 0, $translation['x']],
            [0, $scale['y'], 0, $translation['y']],
            [0, 0, $scale['z'], $translation['z']],
            [0, 0, 0, 1]
        ];
    }

    /**
     * Apply Transformation - Terapkan transformasi ke titik
     * 
     * @param array $point
     * @param array $matrix
     * @return array
     */
    public static function applyTransformation(array $point, array $matrix): array
    {
        $x = $point['x'] * $matrix[0][0] + $point['y'] * $matrix[0][1] + $point['z'] * $matrix[0][2] + $matrix[0][3];
        $y = $point['x'] * $matrix[1][0] + $point['y'] * $matrix[1][1] + $point['z'] * $matrix[1][2] + $matrix[1][3];
        $z = $point['x'] * $matrix[2][0] + $point['y'] * $matrix[2][1] + $point['z'] * $matrix[2][2] + $matrix[2][3];
        
        return self::createVector($x, $y, $z);
    }

    /**
     * Field of View Calculation - Hitung field of view
     * 
     * @param float $focalLength
     * @param float $sensorSize
     * @return float
     */
    public static function calculateFOV(float $focalLength, float $sensorSize): float
    {
        return 2 * atan($sensorSize / (2 * $focalLength));
    }

    /**
     * World to Screen Coordinates - Konversi koordinat world ke screen
     * 
     * @param array $worldPoint
     * @param array $cameraPosition
     * @param array $cameraRotation
     * @param float $fov
     * @param int $screenWidth
     * @param int $screenHeight
     * @return array|null
     */
    public static function worldToScreen(array $worldPoint, array $cameraPosition, array $cameraRotation, float $fov, int $screenWidth, int $screenHeight): ?array
    {
        // Simplified projection
        $relativePos = self::vectorSubtract($worldPoint, $cameraPosition);
        $distance = $relativePos['magnitude'];
        
        if ($distance == 0) {
            return null;
        }
        
        // Simple perspective projection
        $fovRad = $fov * M_PI / 180;
        $scale = $screenHeight / (2 * tan($fovRad / 2));
        
        $screenX = ($relativePos['x'] / $distance) * $scale + $screenWidth / 2;
        $screenY = ($relativePos['y'] / $distance) * $scale + $screenHeight / 2;
        
        return [
            'x' => $screenX,
            'y' => $screenY,
            'depth' => $distance,
            'visible' => $screenX >= 0 && $screenX <= $screenWidth && $screenY >= 0 && $screenY <= $screenHeight
        ];
    }

    /**
     * Ray Casting - Ray casting untuk deteksi collision
     * 
     * @param array $origin
     * @param array $direction
     * @param array $target
     * @param float $radius
     * @return bool
     */
    public static function rayCast(array $origin, array $direction, array $target, float $radius = 0.1): bool
    {
        $normalizedDir = self::normalizeVector($direction);
        $toTarget = self::vectorSubtract($target, $origin);
        
        $distance = $toTarget['magnitude'];
        $projection = self::dotProduct($toTarget, $normalizedDir);
        
        if ($projection < 0 || $projection > $distance) {
            return false;
        }
        
        $closestPoint = self::vectorAdd($origin, self::createVector(
            $normalizedDir['x'] * $projection,
            $normalizedDir['y'] * $projection,
            $normalizedDir['z'] * $projection
        ));
        
        $distanceToTarget = self::calculateDistance($closestPoint, $target);
        
        return $distanceToTarget <= $radius;
    }

    /**
     * Create AR Anchor - Buat anchor untuk AR
     * 
     * @param array $position
     * @param array $rotation
     * @return array
     */
    public static function createARAnchor(array $position, array $rotation): array
    {
        return [
            'id' => bin2hex(random_bytes(16)),
            'position' => $position,
            'rotation' => $rotation,
            'created_at' => time(),
            'tracking_state' => 'tracking'
        ];
    }

    /**
     * Spatial Mapping - Mapping spatial untuk AR
     * 
     * @param array $points
     * @return array
     */
    public static function spatialMapping(array $points): array
    {
        // Simplified spatial mapping
        $bounds = [
            'min' => ['x' => INF, 'y' => INF, 'z' => INF],
            'max' => ['x' => -INF, 'y' => -INF, 'z' => -INF]
        ];
        
        foreach ($points as $point) {
            $bounds['min']['x'] = min($bounds['min']['x'], $point['x']);
            $bounds['min']['y'] = min($bounds['min']['y'], $point['y']);
            $bounds['min']['z'] = min($bounds['min']['z'], $point['z']);
            $bounds['max']['x'] = max($bounds['max']['x'], $point['x']);
            $bounds['max']['y'] = max($bounds['max']['y'], $point['y']);
            $bounds['max']['z'] = max($bounds['max']['z'], $point['z']);
        }
        
        return [
            'bounds' => $bounds,
            'center' => self::createVector(
                ($bounds['min']['x'] + $bounds['max']['x']) / 2,
                ($bounds['min']['y'] + $bounds['max']['y']) / 2,
                ($bounds['min']['z'] + $bounds['max']['z']) / 2
            ),
            'volume' => ($bounds['max']['x'] - $bounds['min']['x']) *
                       ($bounds['max']['y'] - $bounds['min']['y']) *
                       ($bounds['max']['z'] - $bounds['min']['z'])
        ];
    }
}

