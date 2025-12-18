<?php
/**
 * Contoh Penggunaan Quantum Simulator
 */

require_once __DIR__ . '/../php-utils-v4/QuantumSimulator.php';
use Toolkit\QuantumSimulator;

echo "=== Quantum Simulator Examples ===\n\n";

// 1. Create Qubit
echo "1. Create Qubit:\n";
$qubit = QuantumSimulator::createQubit();
echo "Qubit State: " . json_encode($qubit['state']) . "\n";
echo "Probability |0⟩: {$qubit['probability_0']}\n";
echo "Probability |1⟩: {$qubit['probability_1']}\n\n";

// 2. Apply Hadamard Gate (Superposition)
echo "2. Apply Hadamard Gate (Superposition):\n";
$superposition = QuantumSimulator::hadamardGate($qubit);
echo "After Hadamard:\n";
echo "State: " . json_encode($superposition['state']) . "\n";
echo "Probability |0⟩: {$superposition['probability_0']}\n";
echo "Probability |1⟩: {$superposition['probability_1']}\n\n";

// 3. Measure Qubit
echo "3. Measure Qubit:\n";
$measurement1 = QuantumSimulator::measureQubit($superposition);
$measurement2 = QuantumSimulator::measureQubit($superposition);
$measurement3 = QuantumSimulator::measureQubit($superposition);
echo "Measurement 1: $measurement1\n";
echo "Measurement 2: $measurement2\n";
echo "Measurement 3: $measurement3\n";
echo "(Note: Results may vary due to quantum randomness)\n\n";

// 4. Create Bell State (Entangled)
echo "4. Create Bell State (Entangled):\n";
$bellState = QuantumSimulator::createBellState();
echo "Qubit 1 State: " . json_encode($bellState['qubit1']['state']) . "\n";
echo "Qubit 2 State: " . json_encode($bellState['qubit2']['state']) . "\n";
echo "Entangled: " . ($bellState['entangled'] ? 'Yes' : 'No') . "\n\n";

// 5. Quantum Circuit
echo "5. Quantum Circuit:\n";
$qubits = [
    QuantumSimulator::createQubit(),
    QuantumSimulator::createQubit()
];

$gates = [
    ['type' => 'H', 'target' => 0],
    ['type' => 'CNOT', 'control' => 0, 'target' => 1]
];

$result = QuantumSimulator::runCircuit($qubits, $gates);
echo "After Circuit:\n";
echo "Qubit 0: " . json_encode($result[0]['state']) . "\n";
echo "Qubit 1: " . json_encode($result[1]['state']) . "\n";

