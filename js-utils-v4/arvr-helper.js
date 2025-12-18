/**
 * AR/VR Helper - Augmented & Virtual Reality Utilities
 * 
 * Tools untuk AR/VR development, 3D transformations, dan spatial computing
 * 
 * @version 4.0.0
 */

export class ARVRHelper {
    /**
     * Create 3D Vector - Buat 3D vector
     * 
     * @param {number} x
     * @param {number} y
     * @param {number} z
     * @returns {Object}
     */
    static createVector(x, y, z) {
        return {
            x,
            y,
            z,
            magnitude: Math.sqrt(x * x + y * y + z * z)
        };
    }

    /**
     * Vector Addition - Tambah dua vector
     * 
     * @param {Object} v1
     * @param {Object} v2
     * @returns {Object}
     */
    static vectorAdd(v1, v2) {
        return this.createVector(
            v1.x + v2.x,
            v1.y + v2.y,
            v1.z + v2.z
        );
    }

    /**
     * Vector Subtraction - Kurangi dua vector
     * 
     * @param {Object} v1
     * @param {Object} v2
     * @returns {Object}
     */
    static vectorSubtract(v1, v2) {
        return this.createVector(
            v1.x - v2.x,
            v1.y - v2.y,
            v1.z - v2.z
        );
    }

    /**
     * Dot Product - Hitung dot product
     * 
     * @param {Object} v1
     * @param {Object} v2
     * @returns {number}
     */
    static dotProduct(v1, v2) {
        return v1.x * v2.x + v1.y * v2.y + v1.z * v2.z;
    }

    /**
     * Cross Product - Hitung cross product
     * 
     * @param {Object} v1
     * @param {Object} v2
     * @returns {Object}
     */
    static crossProduct(v1, v2) {
        return this.createVector(
            v1.y * v2.z - v1.z * v2.y,
            v1.z * v2.x - v1.x * v2.z,
            v1.x * v2.y - v1.y * v2.x
        );
    }

    /**
     * Normalize Vector - Normalisasi vector
     * 
     * @param {Object} vector
     * @returns {Object}
     */
    static normalizeVector(vector) {
        const magnitude = vector.magnitude || Math.sqrt(vector.x * vector.x + vector.y * vector.y + vector.z * vector.z);
        
        if (magnitude === 0) {
            return vector;
        }
        
        return this.createVector(
            vector.x / magnitude,
            vector.y / magnitude,
            vector.z / magnitude
        );
    }

    /**
     * Calculate Distance - Hitung jarak antara dua titik 3D
     * 
     * @param {Object} point1
     * @param {Object} point2
     * @returns {number}
     */
    static calculateDistance(point1, point2) {
        const dx = point2.x - point1.x;
        const dy = point2.y - point1.y;
        const dz = point2.z - point1.z;
        
        return Math.sqrt(dx * dx + dy * dy + dz * dz);
    }

    /**
     * Calculate FOV - Hitung field of view
     * 
     * @param {number} focalLength
     * @param {number} sensorSize
     * @returns {number}
     */
    static calculateFOV(focalLength, sensorSize) {
        return 2 * Math.atan(sensorSize / (2 * focalLength));
    }

    /**
     * World to Screen Coordinates - Konversi koordinat world ke screen
     * 
     * @param {Object} worldPoint
     * @param {Object} cameraPosition
     * @param {number} fov
     * @param {number} screenWidth
     * @param {number} screenHeight
     * @returns {Object|null}
     */
    static worldToScreen(worldPoint, cameraPosition, fov, screenWidth, screenHeight) {
        const relativePos = this.vectorSubtract(worldPoint, cameraPosition);
        const distance = relativePos.magnitude;
        
        if (distance === 0) {
            return null;
        }
        
        const fovRad = fov * Math.PI / 180;
        const scale = screenHeight / (2 * Math.tan(fovRad / 2));
        
        const screenX = (relativePos.x / distance) * scale + screenWidth / 2;
        const screenY = (relativePos.y / distance) * scale + screenHeight / 2;
        
        return {
            x: screenX,
            y: screenY,
            depth: distance,
            visible: screenX >= 0 && screenX <= screenWidth && screenY >= 0 && screenY <= screenHeight
        };
    }

    /**
     * Ray Casting - Ray casting untuk deteksi collision
     * 
     * @param {Object} origin
     * @param {Object} direction
     * @param {Object} target
     * @param {number} radius
     * @returns {boolean}
     */
    static rayCast(origin, direction, target, radius = 0.1) {
        const normalizedDir = this.normalizeVector(direction);
        const toTarget = this.vectorSubtract(target, origin);
        
        const distance = toTarget.magnitude;
        const projection = this.dotProduct(toTarget, normalizedDir);
        
        if (projection < 0 || projection > distance) {
            return false;
        }
        
        const closestPoint = this.vectorAdd(origin, this.createVector(
            normalizedDir.x * projection,
            normalizedDir.y * projection,
            normalizedDir.z * projection
        ));
        
        const distanceToTarget = this.calculateDistance(closestPoint, target);
        
        return distanceToTarget <= radius;
    }

    /**
     * Create AR Anchor - Buat anchor untuk AR
     * 
     * @param {Object} position
     * @param {Object} rotation
     * @returns {Object}
     */
    static createARAnchor(position, rotation) {
        return {
            id: Array.from(crypto.getRandomValues(new Uint8Array(16)))
                .map(b => b.toString(16).padStart(2, '0'))
                .join(''),
            position,
            rotation,
            created_at: Date.now(),
            tracking_state: 'tracking'
        };
    }
}

