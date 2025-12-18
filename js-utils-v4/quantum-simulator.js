/**
 * Quantum Simulator - Quantum Computing Simulation Utilities
 * 
 * Tools untuk simulasi quantum computing, qubits, dan quantum gates
 * 
 * @version 4.0.0
 */

export class QuantumSimulator {
    /**
     * Create Qubit - Buat qubit baru dalam state |0⟩
     * 
     * @returns {Object}
     */
    static createQubit() {
        return {
            state: [1.0, 0.0], // |0⟩
            probability_0: 1.0,
            probability_1: 0.0
        };
    }

    /**
     * Apply Hadamard Gate - Terapkan Hadamard gate (superposition)
     * 
     * @param {Object} qubit
     * @returns {Object}
     */
    static hadamardGate(qubit) {
        const state = qubit.state;
        const sqrt2 = 1 / Math.sqrt(2);
        
        const newState = [
            sqrt2 * (state[0] + state[1]),
            sqrt2 * (state[0] - state[1])
        ];
        
        return {
            state: newState,
            probability_0: Math.abs(newState[0]) ** 2,
            probability_1: Math.abs(newState[1]) ** 2
        };
    }

    /**
     * Apply Pauli-X Gate - Terapkan Pauli-X gate (NOT gate)
     * 
     * @param {Object} qubit
     * @returns {Object}
     */
    static pauliXGate(qubit) {
        const state = qubit.state;
        return {
            state: [state[1], state[0]],
            probability_0: Math.abs(state[1]) ** 2,
            probability_1: Math.abs(state[0]) ** 2
        };
    }

    /**
     * Apply Pauli-Z Gate - Terapkan Pauli-Z gate (phase flip)
     * 
     * @param {Object} qubit
     * @returns {Object}
     */
    static pauliZGate(qubit) {
        const state = qubit.state;
        return {
            state: [state[0], -state[1]],
            probability_0: Math.abs(state[0]) ** 2,
            probability_1: Math.abs(state[1]) ** 2
        };
    }

    /**
     * Apply CNOT Gate - Controlled-NOT gate (entanglement)
     * 
     * @param {Object} controlQubit
     * @param {Object} targetQubit
     * @returns {Object}
     */
    static cnotGate(controlQubit, targetQubit) {
        const controlState = controlQubit.state;
        
        let newTarget;
        if (Math.abs(controlState[1]) > 0.5) {
            newTarget = this.pauliXGate(targetQubit);
        } else {
            newTarget = targetQubit;
        }
        
        return {
            control: controlQubit,
            target: newTarget,
            entangled: true
        };
    }

    /**
     * Measure Qubit - Ukur qubit (collapse to classical bit)
     * 
     * @param {Object} qubit
     * @returns {number}
     */
    static measureQubit(qubit) {
        const prob0 = qubit.probability_0 || Math.abs(qubit.state[0]) ** 2;
        const random = Math.random();
        return random < prob0 ? 0 : 1;
    }

    /**
     * Create Bell State - Buat Bell state (maximally entangled)
     * 
     * @returns {Object}
     */
    static createBellState() {
        const qubit1 = this.createQubit();
        const qubit2 = this.createQubit();
        
        const qubit1Hadamard = this.hadamardGate(qubit1);
        const result = this.cnotGate(qubit1Hadamard, qubit2);
        
        return {
            qubit1: result.control,
            qubit2: result.target,
            state: 'bell',
            entangled: true
        };
    }

    /**
     * Create Superposition - Buat superposition state
     * 
     * @param {number} theta
     * @returns {Object}
     */
    static createSuperposition(theta = Math.PI / 4) {
        return {
            state: [Math.cos(theta), Math.sin(theta)],
            probability_0: Math.cos(theta) ** 2,
            probability_1: Math.sin(theta) ** 2,
            theta
        };
    }

    /**
     * Run Quantum Circuit - Jalankan quantum circuit
     * 
     * @param {Array} qubits
     * @param {Array} gates
     * @returns {Array}
     */
    static runCircuit(qubits, gates) {
        let result = [...qubits];
        
        gates.forEach(gate => {
            const type = gate.type || '';
            const target = gate.target || 0;
            
            switch (type) {
                case 'H':
                    result[target] = this.hadamardGate(result[target]);
                    break;
                case 'X':
                    result[target] = this.pauliXGate(result[target]);
                    break;
                case 'Z':
                    result[target] = this.pauliZGate(result[target]);
                    break;
                case 'CNOT':
                    const control = gate.control || 0;
                    const cnotResult = this.cnotGate(result[control], result[target]);
                    result[control] = cnotResult.control;
                    result[target] = cnotResult.target;
                    break;
            }
        });
        
        return result;
    }
}

