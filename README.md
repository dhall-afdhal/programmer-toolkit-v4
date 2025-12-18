# 🛠️ Programmer Toolkit v4.0

**Versi Terbaru dengan Fitur Quantum, IoT, AR/VR & Edge Computing!** 🚀

Koleksi lengkap utility functions v4.0 dengan fitur-fitur futuristik seperti quantum computing simulation, IoT device management, AR/VR helpers, dan edge computing!

## 🆕 What's New in v4.0

### ✨ Fitur Baru yang Futuristik

#### ⚛️ Quantum Simulator
- **Qubit Creation** - Buat qubit dalam berbagai state
- **Quantum Gates** - Hadamard, Pauli-X, Pauli-Z, CNOT gates
- **Quantum Measurement** - Ukur qubit (collapse to classical)
- **Bell State** - Buat Bell state (maximally entangled)
- **Quantum Teleportation** - Simulasi quantum teleportation
- **Superposition** - Buat superposition state
- **Quantum Circuit** - Jalankan quantum circuit
- **Entanglement Detection** - Deteksi entanglement

#### 🏠 IoT Manager
- **Device Registration** - Daftarkan device IoT
- **Sensor Reading** - Baca data dari sensor
- **Device Control** - Kontrol device (on/off, set value)
- **MQTT Communication** - Komunikasi MQTT
- **Sensor Analytics** - Analisis data sensor
- **Device Health Check** - Cek kesehatan device
- **Sensor History** - History data sensor
- **Trend Detection** - Deteksi trend data

#### 🥽 AR/VR Helper
- **3D Vector Operations** - Operasi vector 3D
- **Quaternion Rotation** - Rotasi menggunakan quaternion
- **3D Transformations** - Transformasi 3D
- **World to Screen** - Konversi koordinat world ke screen
- **Ray Casting** - Ray casting untuk collision detection
- **AR Anchors** - Buat anchor untuk AR
- **Spatial Mapping** - Mapping spatial untuk AR
- **FOV Calculation** - Hitung field of view

#### 🌐 Edge Computing
- **Edge Node Registration** - Daftarkan edge node
- **Task Distribution** - Distribusikan task ke edge
- **Load Balancing** - Load balancing antar nodes
- **Edge Caching** - Cache data di edge node
- **Data Replication** - Replikasi data ke multiple nodes
- **Network Latency** - Hitung latency network
- **Edge Analytics** - Analisis data di edge
- **Node Health Monitoring** - Monitor kesehatan node

## 📋 Daftar Isi

- [Fitur](#-fitur)
- [Instalasi](#-instalasi)
- [Penggunaan](#-penggunaan)
- [Contoh Kode](#-contoh-kode)
- [API Reference](#-api-reference)
- [Kontribusi](#-kontribusi)

## 🚀 Instalasi

### PHP
```bash
# Via Composer
composer require programmer-toolkit/v4

# Atau copy file langsung
cp -r php-utils-v4/ /path/to/your/project/
```

### JavaScript
```bash
# Via npm
npm install programmer-toolkit-v4

# Atau copy file langsung
cp -r js-utils-v4/ /path/to/your/project/
```

## 📖 Penggunaan

### PHP - Quantum Simulator Example
```php
<?php
require_once 'php-utils-v4/QuantumSimulator.php';
use Toolkit\QuantumSimulator;

// Create Qubit
$qubit = QuantumSimulator::createQubit();

// Apply Hadamard Gate (superposition)
$superposition = QuantumSimulator::hadamardGate($qubit);

// Measure Qubit
$result = QuantumSimulator::measureQubit($superposition);
// Returns: 0 or 1

// Create Bell State (entangled)
$bellState = QuantumSimulator::createBellState();
```

### PHP - IoT Manager Example
```php
<?php
require_once 'php-utils-v4/IoTManager.php';
use Toolkit\IoTManager;

// Register Device
$device = IoTManager::registerDevice('sensor-001', [
    'name' => 'Temperature Sensor',
    'type' => 'sensor',
    'location' => ['lat' => -6.2, 'lon' => 106.8],
    'capabilities' => ['temperature', 'humidity']
]);

// Read Sensor Data
$data = IoTManager::readSensorData('sensor-001', 'temperature');
// Returns: ['value' => 25.5, 'unit' => '°C', ...]

// Analyze Sensor Data
$analysis = IoTManager::analyzeSensorData('sensor-001');
// Returns: ['min' => 20, 'max' => 30, 'average' => 25, ...]
```

### PHP - AR/VR Helper Example
```php
<?php
require_once 'php-utils-v4/ARVRHelper.php';
use Toolkit\ARVRHelper;

// Create 3D Vector
$vector = ARVRHelper::createVector(1, 2, 3);

// Calculate Distance
$distance = ARVRHelper::calculateDistance(
    ['x' => 0, 'y' => 0, 'z' => 0],
    ['x' => 1, 'y' => 1, 'z' => 1]
);

// World to Screen Coordinates
$screenPos = ARVRHelper::worldToScreen(
    ['x' => 10, 'y' => 5, 'z' => 20],
    ['x' => 0, 'y' => 0, 'z' => 0],
    ['x' => 0, 'y' => 0, 'z' => 0],
    60, // FOV
    1920, // Screen width
    1080  // Screen height
);
```

### PHP - Edge Computing Example
```php
<?php
require_once 'php-utils-v4/EdgeComputing.php';
use Toolkit\EdgeComputing;

// Register Edge Node
$node = EdgeComputing::registerNode('edge-001', [
    'name' => 'Edge Server 1',
    'location' => ['lat' => -6.2, 'lon' => 106.8],
    'capacity' => 100,
    'latency' => 10
]);

// Distribute Task
$result = EdgeComputing::distributeTask(
    'task-001',
    function($data) {
        return array_sum($data);
    },
    [1, 2, 3, 4, 5]
);

// Cache at Edge
EdgeComputing::cacheAtEdge('edge-001', 'key1', 'value1', 3600);
```

### JavaScript - Quantum Simulator Example
```javascript
import { QuantumSimulator } from './js-utils-v4/quantum-simulator.js';

// Create Qubit
const qubit = QuantumSimulator.createQubit();

// Apply Hadamard Gate
const superposition = QuantumSimulator.hadamardGate(qubit);

// Measure
const result = QuantumSimulator.measureQubit(superposition);
console.log(result); // 0 or 1

// Create Bell State
const bellState = QuantumSimulator.createBellState();
```

### JavaScript - IoT Manager Example
```javascript
import { IoTManager } from './js-utils-v4/iot-manager.js';

const iot = new IoTManager();

// Register Device
const device = iot.registerDevice('sensor-001', {
    name: 'Temperature Sensor',
    type: 'sensor'
});

// Read Sensor
const data = iot.readSensorData('sensor-001', 'temperature');
console.log(data);

// Analyze
const analysis = iot.analyzeSensorData('sensor-001');
console.log(analysis);
```

### JavaScript - AR/VR Helper Example
```javascript
import { ARVRHelper } from './js-utils-v4/arvr-helper.js';

// Create Vector
const vector = ARVRHelper.createVector(1, 2, 3);

// Calculate Distance
const distance = ARVRHelper.calculateDistance(
    { x: 0, y: 0, z: 0 },
    { x: 1, y: 1, z: 1 }
);

// World to Screen
const screenPos = ARVRHelper.worldToScreen(
    { x: 10, y: 5, z: 20 },
    { x: 0, y: 0, z: 0 },
    60, 1920, 1080
);
```

### JavaScript - Edge Computing Example
```javascript
import { EdgeComputing } from './js-utils-v4/edge-computing.js';

const edge = new EdgeComputing();

// Register Node
const node = edge.registerNode('edge-001', {
    name: 'Edge Server 1',
    capacity: 100
});

// Distribute Task
const result = await edge.distributeTask(
    'task-001',
    (data) => data.reduce((a, b) => a + b, 0),
    [1, 2, 3, 4, 5]
);
```

## 📊 Perbandingan Versi

| Fitur | v1.0 | v2.0 | v3.0 | v4.0 |
|-------|------|------|------|------|
| Basic Utilities | ✅ | ✅ | ✅ | ✅ |
| Encryption | ❌ | ✅ | ✅ | ✅ |
| Image Processing | ❌ | ✅ | ✅ | ✅ |
| AI/ML Helpers | ❌ | ❌ | ✅ | ✅ |
| Blockchain | ❌ | ❌ | ✅ | ✅ |
| **Quantum Computing** | ❌ | ❌ | ❌ | ✅ |
| **IoT Management** | ❌ | ❌ | ❌ | ✅ |
| **AR/VR Helpers** | ❌ | ❌ | ❌ | ✅ |
| **Edge Computing** | ❌ | ❌ | ❌ | ✅ |

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository ini
2. Buat branch untuk fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan Anda (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buka Pull Request

---

## 👨‍💻 Developer

**👨‍💻 Developer:** Afdhal

**🏢 Organization:** DHA Production

---

### 💬 Follow & Support

<a href="https://github.com/dhall-afdhal">
  <img src="https://img.shields.io/github/followers/dhall-afdhal?label=Follow&style=social" alt="Follow on GitHub">
</a>

<br><br>

<blockquote>

✨ Jika kamu menyukai proyek ini, jangan lupa untuk memberi ⭐ <b>Star</b> dan <b>Follow</b> <a href="https://github.com/dhall-afdhal">@dhall-afdhal</a> agar tidak ketinggalan update terbaru!

</blockquote>

---

## 🪪 Lisensi & Hak Cipta

<div align="center">

<h2>🪪 Lisensi & Hak Cipta</h2>

<p>

© <b>2020 - 2025</b> <a href="https://github.com/dhall-afdhal"><b>𝘈𝘧𝘥𝘩𝘢𝘭 & 𝘋𝘏𝘈 𝘗𝘳𝘰𝘥𝘶𝘤𝘵𝘪𝘰𝘯</b></a> — All rights reserved.

</p>

<blockquote>

🧠 <i>Diciptakan dengan semangat belajar, keamanan, dan inovasi oleh Afdhal.</i><br>

💻 <i>Powered by <b>Modern Web Technologies</b> — JavaScript ES6+, TypeScript, PHP 8+, Python 3.9+</i>

</blockquote>

</div>

---

<div align="center">

**⭐ Jika proyek ini membantu Anda, jangan lupa berikan Star! ⭐**  

Made with ❤️ by <a href="https://github.com/dhall-afdhal">Afdhal</a> | DHA Production

</div>

---

**Happy Coding! 🚀**

