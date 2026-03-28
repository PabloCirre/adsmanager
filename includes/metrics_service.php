<?php
/**
 * Metrics Service for AdsManager.cloud
 * Provides mock and real data for campaign performance.
 */

class MetricsService {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    /**
     * Get summary metrics for a user
     */
    public function getSummary($userId) {
        // Mocking aggregate data
        return [
            'total_spend' => 4560.20,
            'conversions' => 918,
            'avg_cpa' => 4.96,
            'roas' => 5.82,
            'roi_trend' => '+12.4%'
        ];
    }

    /**
     * Get list of campaigns with detailed metrics
     */
    public function getUserCampaigns($userId) {
        // In a real scenario, this would JOIN with a metrics table
        // For now, we return enriched mock data
        return [
            [
                'id' => 1,
                'name' => 'Google Search - Europe Alpha',
                'status' => 'active',
                'spend' => 1450.50,
                'clicks' => 1240,
                'impressions' => 15000,
                'conversions' => 85,
                'roi' => '4.5x',
                'trend' => [20, 35, 25, 40, 60, 55, 70] // Sparkline data
            ],
            [
                'id' => 2,
                'name' => 'Sitemap Scan: /blog/tech',
                'status' => 'processing',
                'spend' => 0.00,
                'clicks' => 0,
                'impressions' => 0,
                'conversions' => 0,
                'roi' => '--',
                'trend' => [0, 0, 0, 0, 0, 0, 0]
            ],
            [
                'id' => 3,
                'name' => 'AI Creatives: Summer 2026',
                'status' => 'active',
                'spend' => 2100.00,
                'clicks' => 3100,
                'impressions' => 45000,
                'conversions' => 142,
                'roi' => '5.8x',
                'trend' => [50, 45, 60, 55, 80, 75, 90]
            ],
            [
                'id' => 4,
                'name' => 'Retargeting - Cart Abandonment',
                'status' => 'paused',
                'spend' => 840.20,
                'clicks' => 450,
                'impressions' => 8000,
                'conversions' => 32,
                'roi' => '3.2x',
                'trend' => [15, 12, 18, 10, 5, 0, 0]
            ]
        ];
    }
}
