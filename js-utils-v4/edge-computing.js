/**
 * Edge Computing Helper - Edge Computing & Distributed Processing
 * 
 * Tools untuk edge computing, distributed processing, dan edge device management
 * 
 * @version 4.0.0
 */

export class EdgeComputing {
    constructor() {
        this.nodes = {};
        this.tasks = {};
        this.cache = {};
    }

    /**
     * Register Edge Node - Daftarkan edge node
     * 
     * @param {string} nodeId
     * @param {Object} config
     * @returns {Object}
     */
    registerNode(nodeId, config) {
        const node = {
            id: nodeId,
            name: config.name || 'Unknown Node',
            location: config.location || null,
            capacity: config.capacity || 100,
            current_load: 0,
            latency: config.latency || 10,
            bandwidth: config.bandwidth || 1000,
            capabilities: config.capabilities || [],
            status: 'online',
            registered_at: new Date().toISOString()
        };
        
        this.nodes[nodeId] = node;
        return node;
    }

    /**
     * Select Best Node - Pilih node terbaik
     * 
     * @param {Object} requirements
     * @returns {Object|null}
     */
    selectBestNode(requirements = {}) {
        const availableNodes = Object.values(this.nodes).filter(node => {
            if (node.status !== 'online') return false;
            if (node.current_load >= node.capacity) return false;
            
            if (requirements.capabilities) {
                for (const capability of requirements.capabilities) {
                    if (!node.capabilities.includes(capability)) {
                        return false;
                    }
                }
            }
            
            if (requirements.max_latency && node.latency > requirements.max_latency) {
                return false;
            }
            
            return true;
        });
        
        if (availableNodes.length === 0) {
            return null;
        }
        
        availableNodes.sort((a, b) => {
            const scoreA = a.current_load + (a.latency / 10);
            const scoreB = b.current_load + (b.latency / 10);
            return scoreA - scoreB;
        });
        
        const selectedNode = availableNodes[0];
        this.nodes[selectedNode.id].current_load++;
        
        return selectedNode;
    }

    /**
     * Distribute Task - Distribusikan task ke edge node
     * 
     * @param {string} taskId
     * @param {Function} task
     * @param {*} data
     * @param {Object} requirements
     * @returns {Promise<Object>}
     */
    async distributeTask(taskId, task, data, requirements = {}) {
        const node = this.selectBestNode(requirements);
        
        if (!node) {
            return {
                task_id: taskId,
                status: 'failed',
                message: 'No suitable node available'
            };
        }
        
        const taskInfo = {
            id: taskId,
            node_id: node.id,
            data,
            status: 'queued',
            created_at: new Date().toISOString(),
            requirements
        };
        
        this.tasks[taskId] = taskInfo;
        
        // Simulate task execution
        await this.sleep(node.latency);
        const result = await task(data);
        
        this.tasks[taskId].status = 'completed';
        this.tasks[taskId].result = result;
        this.tasks[taskId].completed_at = new Date().toISOString();
        
        this.nodes[node.id].current_load = Math.max(0, this.nodes[node.id].current_load - 1);
        
        return this.tasks[taskId];
    }

    /**
     * Cache Data at Edge - Cache data di edge node
     * 
     * @param {string} nodeId
     * @param {string} key
     * @param {*} data
     * @param {number} ttl
     * @returns {boolean}
     */
    cacheAtEdge(nodeId, key, data, ttl = 3600) {
        if (!this.nodes[nodeId]) {
            return false;
        }
        
        if (!this.cache[nodeId]) {
            this.cache[nodeId] = {};
        }
        
        this.cache[nodeId][key] = {
            data,
            expires_at: Date.now() + (ttl * 1000),
            created_at: Date.now()
        };
        
        return true;
    }

    /**
     * Get Cached Data - Ambil data dari cache
     * 
     * @param {string} nodeId
     * @param {string} key
     * @returns {*}
     */
    getCachedData(nodeId, key) {
        if (!this.cache[nodeId] || !this.cache[nodeId][key]) {
            return null;
        }
        
        const cached = this.cache[nodeId][key];
        
        if (cached.expires_at < Date.now()) {
            delete this.cache[nodeId][key];
            return null;
        }
        
        return cached.data;
    }

    /**
     * Get Node Status - Get status node
     * 
     * @param {string} nodeId
     * @returns {Object|null}
     */
    getNodeStatus(nodeId) {
        if (!this.nodes[nodeId]) {
            return null;
        }
        
        const node = this.nodes[nodeId];
        const cachedKeys = this.cache[nodeId] ? Object.keys(this.cache[nodeId]).length : 0;
        
        return {
            node,
            load_percentage: (node.current_load / node.capacity) * 100,
            cached_items: cachedKeys,
            health: this.calculateNodeHealth(node)
        };
    }

    calculateNodeHealth(node) {
        const loadPercentage = (node.current_load / node.capacity) * 100;
        
        if (loadPercentage > 90) return 'critical';
        if (loadPercentage > 70) return 'warning';
        return 'healthy';
    }

    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
}

