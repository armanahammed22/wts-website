<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class PcBuilderController extends Controller
{
    public function index(): void
    {
        $components = $this->db->fetchAll(
            "SELECT pbc.*, p.name, p.price, p.sale_price, p.thumbnail, p.slug, p.stock, b.name as brand_name 
             FROM pc_builder_components pbc 
             JOIN products p ON pbc.product_id = p.id 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.status = 1 ORDER BY pbc.category, pbc.sort_order"
        );

        $grouped = [];
        foreach ($components as $comp) {
            $grouped[$comp['category']][] = $comp;
        }

        $savedBuild = null;
        if ($this->input('build')) {
            $savedBuild = $this->db->fetch(
                'SELECT * FROM pc_builds WHERE id = ?',
                [(int) $this->input('build')]
            );
        }

        $this->view('pc-builder/index', [
            'title' => 'PC Builder',
            'components' => $grouped,
            'savedBuild' => $savedBuild,
        ]);
    }

    public function save(): void
    {
        $this->requireCsrf();
        $components = json_decode($this->input('components', '[]'), true);
        $totalPrice = (float) $this->input('total_price', 0);
        $wattage = (int) $this->input('wattage', 0);

        $buildId = $this->db->insert('pc_builds', [
            'user_id' => \App\Core\Auth::id(),
            'session_id' => session_id(),
            'name' => $this->input('name', 'My PC Build'),
            'components' => json_encode($components),
            'total_price' => $totalPrice,
            'estimated_wattage' => $wattage,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->json(['success' => true, 'build_id' => $buildId]);
    }
}
