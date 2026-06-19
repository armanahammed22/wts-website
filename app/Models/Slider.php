<?php

namespace App\Models;

use App\Core\Model;

class Slider extends Model
{
    protected string $table = 'sliders';

    public function getActive(string $position = 'hero'): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM sliders WHERE position = ? AND status = 1 
             AND (starts_at IS NULL OR starts_at <= NOW()) 
             AND (expires_at IS NULL OR expires_at > NOW()) 
             ORDER BY sort_order",
            [$position]
        );
    }
}
