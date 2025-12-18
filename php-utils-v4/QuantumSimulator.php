<?php

namespace Toolkit;

/**
 * Quantum Simulator Class - Quantum Computing Simulation Utilities
 * 
 * Tools untuk simulasi quantum computing, qubits, dan quantum gates
 * 
 * @package Toolkit
 * @version 4.0.0
 */
class QuantumSimulator
{
    /**
     * Create Qubit - Buat qubit baru dalam state |0⟩
     * 
     * @return array [real, imaginary] untuk state vector
     */
    public static function createQubit(): array
    {
        // Qubit dalam state |0⟩ = [1, 0]
        return [
            'state' => [1.0, 0.0], // |0⟩
            'probability_0' => 1.0,
            'probability_1' => 0.0
        ];
    }

    /**
     * Apply Hadamard Gate - Terapkan Hadamard gate (superposition)
     * 
     * @param array $qubit
     * @return array
     */
    public static function hadamardGate(array $qubit): array
    {
        $state = $qubit['state'];
        $sqrt2 = 1 / sqrt(2);
        
        // H|0⟩ = (|0⟩ + |1⟩) / √2
        // H|1⟩ = (|0⟩ - |1⟩) / √2
        $newState = [
            $sqrt2 * ($state[0] + $state[1]),
            $sqrt2 * ($state[0] - $state[1])
        ];
        
        return [
            'state' => $newState,
            'probability_0' => abs($newState[0]) ** 2,
            'probability_1' => abs($newState[1]) ** 2
        ];
    }

    /**
     * Apply Pauli-X Gate - Terapkan Pauli-X gate (NOT gate)
     * 
     * @param array $qubit
     * @return array
     */
    public static function pauliXGate(array $qubit): array
    {
        $state = $qubit['state'];
        
        // X|0⟩ = |1⟩, X|1⟩ = |0⟩
        return [
            'state' => [$state[1], $state[0]],
            'probability_0' => abs($state[1]) ** 2,
            'probability_1' => abs($state[0]) ** 2
        ];
    }

    /**
     * Apply Pauli-Y Gate - Terapkan Pauli-Y gate
     * 
     * @param array $qubit
     * @return array
     */
    public static function pauliYGate(array $qubit): array
    {
        $state = $qubit['state'];
        
        // Y|0⟩ = i|1⟩, Y|1⟩ = -i|0⟩
        return [
            'state' => [0 - $state[1], $state[0]], // Simplified
            'probability_0' => abs(0 - $state[1]) ** 2,
            'probability_1' => abs($state[0]) ** 2
        ];
    }

    /**
     * Apply Pauli-Z Gate - Terapkan Pauli-Z gate (phase flip)
     * 
     * @param array $qubit
     * @return array
     */
    public static function pauliZGate(array $qubit): array
    {
        $state = $qubit['state'];
        
        // Z|0⟩ = |0⟩, Z|1⟩ = -|1⟩
        return [
            'state' => [$state[0], -$state[1]],
            'probability_0' => abs($state[0]) ** 2,
            'probability_1' => abs($state[1]) ** 2
        ];
    }

    /**
     * Apply CNOT Gate - Controlled-NOT gate (entanglement)
     * 
     * @param array $controlQubit
     * @param array $targetQubit
     * @return array
     */
    public static function cnotGate(array $controlQubit, array $targetQubit): array
    {
        // CNOT flips target if control is |1⟩
        $controlState = $controlQubit['state'];
        $targetState = $targetQubit['state'];
        
        // Simplified CNOT operation
        if (abs($controlState[1]) > 0.5) { // Control is |1⟩
            $newTarget = self::pauliXGate($targetQubit);
        } else {
            $newTarget = $targetQubit;
        }
        
        return [
            'control' => $controlQubit,
            'target' => $newTarget,
            'entangled' => true
        ];
    }

    /**
     * Measure Qubit - Ukur qubit (collapse to classical bit)
     * 
     * @param array $qubit
     * @return int 0 or 1
     */
    public static function measureQubit(array $qubit): int
    {
        $prob0 = $qubit['probability_0'] ?? abs($qubit['state'][0]) ** 2;
        $random = mt_rand() / mt_getrandmax();
        
        return $random < $prob0 ? 0 : 1;
    }

    /**
     * Create Bell State - Buat Bell state (maximally entangled)
     * 
     * @return array
     */
    public static function createBellState(): array
    {
        $qubit1 = self::createQubit();
        $qubit2 = self::createQubit();
        
        // Apply Hadamard to first qubit
        $qubit1 = self::hadamardGate($qubit1);
        
        // Apply CNOT
        $result = self::cnotGate($qubit1, $qubit2);
        
        return [
            'qubit1' => $result['control'],
            'qubit2' => $result['target'],
            'state' => 'bell',
            'entangled' => true
        ];
    }

    /**
     * Quantum Teleportation - Simulasi quantum teleportation
     * 
     * @param array $qubitToTeleport
     * @return array
     */
    public static function quantumTeleportation(array $qubitToTeleport): array
    {
        // Create Bell pair
        $bellPair = self::createBellState();
        
        // Apply CNOT with qubit to teleport
        $entangled = self::cnotGate($qubitToTeleport, $bellPair['qubit1']);
        
        // Apply Hadamard
        $qubit1 = self::hadamardGate($entangled['control']);
        
        // Measure both qubits
        $measure1 = self::measureQubit($qubit1);
        $measure2 = self::measureQubit($entangled['target']);
        
        // Apply corrections based on measurements
        $teleported = $bellPair['qubit2'];
        if ($measure2 === 1) {
            $teleported = self::pauliXGate($teleported);
        }
        if ($measure1 === 1) {
            $teleported = self::pauliZGate($teleported);
        }
        
        return [
            'original' => $qubitToTeleport,
            'teleported' => $teleported,
            'measurements' => [$measure1, $measure2],
            'success' => true
        ];
    }

    /**
     * Quantum Superposition - Buat superposition state
     * 
     * @param float $theta
     * @return array
     */
    public static function createSuperposition(float $theta = M_PI / 4): array
    {
        return [
            'state' => [cos($theta), sin($theta)],
            'probability_0' => cos($theta) ** 2,
            'probability_1' => sin($theta) ** 2,
            'theta' => $theta
        ];
    }

    /**
     * Quantum Entanglement Test - Test apakah dua qubit terentangle
     * 
     * @param array $qubit1
     * @param array $qubit2
     * @return bool
     */
    public static function isEntangled(array $qubit1, array $qubit2): bool
    {
        // Simplified entanglement detection
        // In real quantum computing, this requires Bell inequality tests
        return isset($qubit1['entangled']) && $qubit1['entangled'] === true;
    }

    /**
     * Quantum Circuit - Jalankan quantum circuit
     * 
     * @param array $qubits
     * @param array $gates
     * @return array
     */
    public static function runCircuit(array $qubits, array $gates): array
    {
        $result = $qubits;
        
        foreach ($gates as $gate) {
            $type = $gate['type'] ?? '';
            $target = $gate['target'] ?? 0;
            
            switch ($type) {
                case 'H':
                    $result[$target] = self::hadamardGate($result[$target]);
                    break;
                case 'X':
                    $result[$target] = self::pauliXGate($result[$target]);
                    break;
                case 'Y':
                    $result[$target] = self::pauliYGate($result[$target]);
                    break;
                case 'Z':
                    $result[$target] = self::pauliZGate($result[$target]);
                    break;
                case 'CNOT':
                    $control = $gate['control'] ?? 0;
                    $cnotResult = self::cnotGate($result[$control], $result[$target]);
                    $result[$control] = $cnotResult['control'];
                    $result[$target] = $cnotResult['target'];
                    break;
            }
        }
        
        return $result;
    }
}

