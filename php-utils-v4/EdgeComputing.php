<?php

namespace Toolkit;

/**
 * Edge Computing Helper Class - Edge Computing & Distributed Processing
 * 
 * Tools untuk edge computing, distributed processing, dan edge device management
 * 
 * @package Toolkit
 * @version 4.0.0
 */
class EdgeComputing
{
    private static $nodes = [];
    private static $tasks = [];
    private static $cache = [];

    /**
     * Register Edge Node - Daftarkan edge node
     * 
     * @param string $nodeId
     * @param array $config
     * @return array
     */
    public static function registerNode(string $nodeId, array $config): array
    {
        $node = [
            'id' => $nodeId,
            'name' => $config['name'] ?? 'Unknown Node',
            'location' => $config['location'] ?? null,
            'capacity' => $config['capacity'] ?? 100,
            'current_load' => 0,
            'latency' => $config['latency'] ?? 10, // ms
            'bandwidth' => $config['bandwidth'] ?? 1000, // Mbps
            'capabilities' => $config['capabilities'] ?? [],
            'status' => 'online',
            'registered_at' => date('Y-m-d H:i:s')
        ];
        
        self::$nodes[$nodeId] = $node;
        return $node;
    }

    /**
     * Distribute Task - Distribusikan task ke edge node
     * 
     * @param string $taskId
     * @param callable $task
     * @param array $data
     * @param array $requirements
     * @return array
     */
    public static function distributeTask(string $taskId, callable $task, array $data, array $requirements = []): array
    {
        $node = self::selectBestNode($requirements);
        
        if (!$node) {
            return [
                'task_id' => $taskId,
                'status' => 'failed',
                'message' => 'No suitable node available'
            ];
        }
        
        $taskInfo = [
            'id' => $taskId,
            'node_id' => $node['id'],
            'data' => $data,
            'status' => 'queued',
            'created_at' => date('Y-m-d H:i:s'),
            'requirements' => $requirements
        ];
        
        self::$tasks[$taskId] = $taskInfo;
        
        // Simulate task execution
        $result = self::executeTaskOnNode($node, $task, $data);
        
        self::$tasks[$taskId]['status'] = 'completed';
        self::$tasks[$taskId]['result'] = $result;
        self::$tasks[$taskId]['completed_at'] = date('Y-m-d H:i:s');
        
        // Update node load
        self::$nodes[$node['id']]['current_load'] = max(0, self::$nodes[$node['id']]['current_load'] - 1);
        
        return self::$tasks[$taskId];
    }

    /**
     * Select Best Node - Pilih node terbaik berdasarkan requirements
     * 
     * @param array $requirements
     * @return array|null
     */
    public static function selectBestNode(array $requirements = []): ?array
    {
        $availableNodes = array_filter(self::$nodes, function($node) use ($requirements) {
            // Check status
            if ($node['status'] !== 'online') {
                return false;
            }
            
            // Check capacity
            if ($node['current_load'] >= $node['capacity']) {
                return false;
            }
            
            // Check capabilities
            if (isset($requirements['capabilities'])) {
                foreach ($requirements['capabilities'] as $capability) {
                    if (!in_array($capability, $node['capabilities'])) {
                        return false;
                    }
                }
            }
            
            // Check latency requirement
            if (isset($requirements['max_latency']) && $node['latency'] > $requirements['max_latency']) {
                return false;
            }
            
            return true;
        });
        
        if (empty($availableNodes)) {
            return null;
        }
        
        // Select node with lowest load and latency
        usort($availableNodes, function($a, $b) {
            $scoreA = $a['current_load'] + ($a['latency'] / 10);
            $scoreB = $b['current_load'] + ($b['latency'] / 10);
            return $scoreA <=> $scoreB;
        });
        
        $selectedNode = reset($availableNodes);
        self::$nodes[$selectedNode['id']]['current_load']++;
        
        return $selectedNode;
    }

    /**
     * Cache Data at Edge - Cache data di edge node
     * 
     * @param string $nodeId
     * @param string $key
     * @param mixed $data
     * @param int $ttl
     * @return bool
     */
    public static function cacheAtEdge(string $nodeId, string $key, $data, int $ttl = 3600): bool
    {
        if (!isset(self::$nodes[$nodeId])) {
            return false;
        }
        
        if (!isset(self::$cache[$nodeId])) {
            self::$cache[$nodeId] = [];
        }
        
        self::$cache[$nodeId][$key] = [
            'data' => $data,
            'expires_at' => time() + $ttl,
            'created_at' => time()
        ];
        
        return true;
    }

    /**
     * Get Cached Data - Ambil data dari cache edge
     * 
     * @param string $nodeId
     * @param string $key
     * @return mixed|null
     */
    public static function getCachedData(string $nodeId, string $key)
    {
        if (!isset(self::$cache[$nodeId][$key])) {
            return null;
        }
        
        $cached = self::$cache[$nodeId][$key];
        
        if ($cached['expires_at'] < time()) {
            unset(self::$cache[$nodeId][$key]);
            return null;
        }
        
        return $cached['data'];
    }

    /**
     * Replicate Data - Replikasi data ke multiple edge nodes
     * 
     * @param string $key
     * @param mixed $data
     * @param int $replicationFactor
     * @return array
     */
    public static function replicateData(string $key, $data, int $replicationFactor = 3): array
    {
        $onlineNodes = array_filter(self::$nodes, function($node) {
            return $node['status'] === 'online';
        });
        
        $nodeIds = array_keys($onlineNodes);
        shuffle($nodeIds);
        $selectedNodes = array_slice($nodeIds, 0, min($replicationFactor, count($nodeIds)));
        
        $replicated = [];
        foreach ($selectedNodes as $nodeId) {
            self::cacheAtEdge($nodeId, $key, $data);
            $replicated[] = $nodeId;
        }
        
        return [
            'key' => $key,
            'replicated_to' => $replicated,
            'replication_factor' => count($replicated)
        ];
    }

    /**
     * Load Balance - Load balancing antar edge nodes
     * 
     * @param array $tasks
     * @return array
     */
    public static function loadBalance(array $tasks): array
    {
        $distribution = [];
        
        foreach ($tasks as $task) {
            $node = self::selectBestNode($task['requirements'] ?? []);
            if ($node) {
                $distribution[] = [
                    'task_id' => $task['id'],
                    'node_id' => $node['id'],
                    'node_name' => $node['name']
                ];
            }
        }
        
        return $distribution;
    }

    /**
     * Get Node Status - Get status node
     * 
     * @param string $nodeId
     * @return array|null
     */
    public static function getNodeStatus(string $nodeId): ?array
    {
        if (!isset(self::$nodes[$nodeId])) {
            return null;
        }
        
        $node = self::$nodes[$nodeId];
        $cachedKeys = isset(self::$cache[$nodeId]) ? count(self::$cache[$nodeId]) : 0;
        
        return [
            'node' => $node,
            'load_percentage' => ($node['current_load'] / $node['capacity']) * 100,
            'cached_items' => $cachedKeys,
            'health' => self::calculateNodeHealth($node)
        ];
    }

    /**
     * Get All Nodes - Get semua nodes
     * 
     * @return array
     */
    public static function getAllNodes(): array
    {
        return array_values(self::$nodes);
    }

    /**
     * Update Node Status - Update status node
     * 
     * @param string $nodeId
     * @param string $status
     * @return bool
     */
    public static function updateNodeStatus(string $nodeId, string $status): bool
    {
        if (!isset(self::$nodes[$nodeId])) {
            return false;
        }
        
        self::$nodes[$nodeId]['status'] = $status;
        return true;
    }

    /**
     * Calculate Network Latency - Hitung latency network
     * 
     * @param string $nodeId1
     * @param string $nodeId2
     * @return float
     */
    public static function calculateNetworkLatency(string $nodeId1, string $nodeId2): float
    {
        if (!isset(self::$nodes[$nodeId1]) || !isset(self::$nodes[$nodeId2])) {
            return INF;
        }
        
        $node1 = self::$nodes[$nodeId1];
        $node2 = self::$nodes[$nodeId2];
        
        // Simplified latency calculation based on distance
        if ($node1['location'] && $node2['location']) {
            $distance = self::calculateDistance($node1['location'], $node2['location']);
            return $distance * 0.1; // 0.1ms per km (simplified)
        }
        
        return ($node1['latency'] + $node2['latency']) / 2;
    }

    /**
     * Edge Analytics - Analisis data di edge
     * 
     * @param string $nodeId
     * @param array $data
     * @param string $analysisType
     * @return array
     */
    public static function edgeAnalytics(string $nodeId, array $data, string $analysisType = 'summary'): array
    {
        switch ($analysisType) {
            case 'summary':
                return [
                    'count' => count($data),
                    'min' => min($data),
                    'max' => max($data),
                    'average' => array_sum($data) / count($data)
                ];
            case 'aggregation':
                return [
                    'sum' => array_sum($data),
                    'count' => count($data),
                    'average' => array_sum($data) / count($data)
                ];
            default:
                return ['error' => 'Unknown analysis type'];
        }
    }

    // Private helper methods
    
    private static function executeTaskOnNode(array $node, callable $task, array $data)
    {
        // Simulate task execution
        usleep($node['latency'] * 1000); // Simulate latency
        return $task($data);
    }

    private static function calculateNodeHealth(array $node): string
    {
        $loadPercentage = ($node['current_load'] / $node['capacity']) * 100;
        
        if ($loadPercentage > 90) {
            return 'critical';
        } elseif ($loadPercentage > 70) {
            return 'warning';
        } else {
            return 'healthy';
        }
    }

    private static function calculateDistance(array $loc1, array $loc2): float
    {
        // Haversine formula for distance calculation
        $lat1 = deg2rad($loc1['lat'] ?? 0);
        $lon1 = deg2rad($loc1['lon'] ?? 0);
        $lat2 = deg2rad($loc2['lat'] ?? 0);
        $lon2 = deg2rad($loc2['lon'] ?? 0);
        
        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;
        
        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return 6371 * $c; // Distance in km
    }
}

