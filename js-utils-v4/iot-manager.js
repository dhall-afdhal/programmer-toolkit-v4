/**
 * IoT Manager - IoT Device Management & Communication
 * 
 * Tools untuk manajemen perangkat IoT, komunikasi MQTT, dan device control
 * 
 * @version 4.0.0
 */

export class IoTManager {
    constructor() {
        this.devices = {};
        this.sensors = {};
    }

    /**
     * Register Device - Daftarkan device IoT
     * 
     * @param {string} deviceId
     * @param {Object} config
     * @returns {Object}
     */
    registerDevice(deviceId, config) {
        const device = {
            id: deviceId,
            name: config.name || 'Unknown Device',
            type: config.type || 'sensor',
            status: 'offline',
            last_seen: null,
            location: config.location || null,
            capabilities: config.capabilities || [],
            metadata: config.metadata || {},
            registered_at: new Date().toISOString()
        };
        
        this.devices[deviceId] = device;
        return device;
    }

    /**
     * Update Device Status - Update status device
     * 
     * @param {string} deviceId
     * @param {string} status
     * @returns {boolean}
     */
    updateDeviceStatus(deviceId, status) {
        if (!this.devices[deviceId]) {
            return false;
        }
        
        this.devices[deviceId].status = status;
        this.devices[deviceId].last_seen = new Date().toISOString();
        return true;
    }

    /**
     * Read Sensor Data - Baca data dari sensor
     * 
     * @param {string} deviceId
     * @param {string} sensorType
     * @returns {Object|null}
     */
    readSensorData(deviceId, sensorType) {
        if (!this.devices[deviceId]) {
            return null;
        }
        
        const data = {
            device_id: deviceId,
            sensor_type: sensorType,
            value: this.simulateSensorReading(sensorType),
            unit: this.getSensorUnit(sensorType),
            timestamp: new Date().toISOString(),
            quality: 'good'
        };
        
        if (!this.sensors[deviceId]) {
            this.sensors[deviceId] = [];
        }
        
        this.sensors[deviceId].push(data);
        
        if (this.sensors[deviceId].length > 100) {
            this.sensors[deviceId].shift();
        }
        
        return data;
    }

    /**
     * Control Device - Kontrol device
     * 
     * @param {string} deviceId
     * @param {string} action
     * @param {*} value
     * @returns {boolean}
     */
    controlDevice(deviceId, action, value = null) {
        if (!this.devices[deviceId]) {
            return false;
        }
        
        const device = this.devices[deviceId];
        
        switch (action) {
            case 'on':
                this.devices[deviceId].status = 'online';
                return true;
            case 'off':
                this.devices[deviceId].status = 'offline';
                return true;
            case 'set':
                if (device.capabilities.includes('settable')) {
                    this.devices[deviceId].current_value = value;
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
     * @param {string} deviceId
     * @returns {Object|null}
     */
    getDeviceStatus(deviceId) {
        if (!this.devices[deviceId]) {
            return null;
        }
        
        const sensorData = this.sensors[deviceId] || [];
        return {
            device: this.devices[deviceId],
            latest_sensor_data: sensorData.length > 0 ? sensorData[sensorData.length - 1] : null,
            sensor_count: sensorData.length
        };
    }

    /**
     * Analyze Sensor Data - Analisis data sensor
     * 
     * @param {string} deviceId
     * @returns {Object}
     */
    analyzeSensorData(deviceId) {
        if (!this.sensors[deviceId] || this.sensors[deviceId].length === 0) {
            return {};
        }
        
        const values = this.sensors[deviceId].map(d => d.value);
        
        return {
            count: values.length,
            min: Math.min(...values),
            max: Math.max(...values),
            average: values.reduce((a, b) => a + b, 0) / values.length,
            median: this.calculateMedian(values),
            standard_deviation: this.calculateStandardDeviation(values),
            trend: this.detectTrend(values)
        };
    }

    /**
     * Create MQTT Message - Buat pesan MQTT
     * 
     * @param {string} topic
     * @param {Object} payload
     * @returns {Object}
     */
    createMQTTMessage(topic, payload) {
        return {
            topic,
            payload: JSON.stringify(payload),
            qos: 1,
            retain: false,
            timestamp: Date.now()
        };
    }

    // Helper methods
    
    simulateSensorReading(sensorType) {
        const ranges = {
            temperature: [20, 30],
            humidity: [40, 60],
            pressure: [980, 1020],
            light: [0, 1000],
            motion: [0, 1]
        };
        
        const range = ranges[sensorType] || [0, 100];
        return Math.random() * (range[1] - range[0]) + range[0];
    }

    getSensorUnit(sensorType) {
        const units = {
            temperature: '°C',
            humidity: '%',
            pressure: 'hPa',
            light: 'lux',
            motion: 'binary'
        };
        return units[sensorType] || 'unit';
    }

    calculateMedian(values) {
        const sorted = [...values].sort((a, b) => a - b);
        const mid = Math.floor(sorted.length / 2);
        return sorted.length % 2 === 0
            ? (sorted[mid - 1] + sorted[mid]) / 2
            : sorted[mid];
    }

    calculateStandardDeviation(values) {
        const avg = values.reduce((a, b) => a + b, 0) / values.length;
        const squareDiffs = values.map(value => Math.pow(value - avg, 2));
        const avgSquareDiff = squareDiffs.reduce((a, b) => a + b, 0) / values.length;
        return Math.sqrt(avgSquareDiff);
    }

    detectTrend(values) {
        if (values.length < 2) {
            return 'insufficient_data';
        }
        
        const mid = Math.floor(values.length / 2);
        const firstHalf = values.slice(0, mid);
        const secondHalf = values.slice(mid);
        
        const firstAvg = firstHalf.reduce((a, b) => a + b, 0) / firstHalf.length;
        const secondAvg = secondHalf.reduce((a, b) => a + b, 0) / secondHalf.length;
        
        const diff = secondAvg - firstAvg;
        const threshold = Math.abs(firstAvg) * 0.05;
        
        if (diff > threshold) return 'increasing';
        if (diff < -threshold) return 'decreasing';
        return 'stable';
    }
}

