<?php

namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected string $table = 'orders';

    public function getItems(int $orderId): array
    {
        return $this->db->fetchAll(
            'SELECT oi.*, p.thumbnail, p.slug FROM order_items oi 
             LEFT JOIN products p ON oi.product_id = p.id 
             WHERE oi.order_id = ?',
            [$orderId]
        );
    }

    public function getByUser(int $userId, int $page = 1, int $perPage = 10): array
    {
        return $this->paginate($page, $perPage, 'user_id = ?', [$userId], 'created_at DESC');
    }

    public function findByNumber(string $orderNumber): ?array
    {
        return $this->findBy('order_number', $orderNumber);
    }

    public function getStats(): array
    {
        return [
            'total_orders' => $this->db->count('orders'),
            'pending_orders' => $this->db->count('orders', "status = 'pending'"),
            'total_revenue' => (float) ($this->db->fetch("SELECT SUM(total) as total FROM orders WHERE payment_status = 'paid'")['total'] ?? 0),
            'today_orders' => $this->db->count('orders', 'DATE(created_at) = CURDATE()'),
        ];
    }
}
