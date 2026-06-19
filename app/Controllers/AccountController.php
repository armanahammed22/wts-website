<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Wishlist;
use App\Models\Order;
use App\Models\User;
use App\Helpers\Helper;

class AccountController extends Controller
{
    public function dashboard(): void
    {
        $orderModel = new Order();
        $recentOrders = $orderModel->getByUser(Auth::id(), 1, 5);

        $this->view('account/dashboard', [
            'title' => 'My Account',
            'recentOrders' => $recentOrders['items'],
            'orderCount' => $orderModel->paginate(1, 1, 'user_id = ?', [Auth::id()])['total'],
        ]);
    }

    public function orders(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $orderModel = new Order();
        $orders = $orderModel->getByUser(Auth::id(), $page);

        $this->view('account/orders', [
            'title' => 'My Orders',
            'orders' => $orders,
        ]);
    }

    public function orderDetail(string $orderNumber): void
    {
        $orderModel = new Order();
        $order = $orderModel->findByNumber($orderNumber);
        if (!$order || $order['user_id'] != Auth::id()) {
            http_response_code(404);
            $this->view('errors/404', [], 'main');
            return;
        }

        $this->view('account/order-detail', [
            'title' => "Order #{$orderNumber}",
            'order' => $order,
            'items' => $orderModel->getItems($order['id']),
        ]);
    }

    public function wishlist(): void
    {
        $this->view('account/wishlist', [
            'title' => 'My Wishlist',
            'products' => Wishlist::items(),
        ]);
    }

    public function addresses(): void
    {
        $userModel = new User();
        $this->view('account/addresses', [
            'title' => 'My Addresses',
            'addresses' => $userModel->getAddresses(Auth::id()),
        ]);
    }

    public function saveAddress(): void
    {
        $this->requireCsrf();
        $data = [
            'user_id' => Auth::id(),
            'label' => Helper::sanitize($this->input('label', 'Home')),
            'name' => Helper::sanitize($this->input('name')),
            'phone' => $this->input('phone'),
            'address_line1' => Helper::sanitize($this->input('address_line1')),
            'address_line2' => Helper::sanitize($this->input('address_line2')),
            'city' => Helper::sanitize($this->input('city')),
            'district' => Helper::sanitize($this->input('district')),
            'postal_code' => $this->input('postal_code'),
            'is_default' => $this->input('is_default') ? 1 : 0,
        ];

        if ($data['is_default']) {
            $this->db->update('user_addresses', ['is_default' => 0], 'user_id = ?', [Auth::id()]);
        }

        $id = $this->input('address_id');
        if ($id) {
            $this->db->update('user_addresses', $data, 'id = ? AND user_id = ?', [$id, Auth::id()]);
        } else {
            $this->db->insert('user_addresses', $data);
        }

        $this->flash('success', 'Address saved.');
        $this->redirect('/account/addresses');
    }

    public function profile(): void
    {
        $this->view('account/profile', [
            'title' => 'Profile Settings',
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(): void
    {
        $this->requireCsrf();
        $this->db->update('users', [
            'name' => Helper::sanitize($this->input('name')),
            'phone' => $this->input('phone'),
        ], 'id = ?', [Auth::id()]);

        if ($this->input('password')) {
            $this->db->update('users', [
                'password' => Auth::hashPassword($this->input('password')),
            ], 'id = ?', [Auth::id()]);
        }

        $this->flash('success', 'Profile updated.');
        $this->redirect('/account/profile');
    }

    public function tickets(): void
    {
        $tickets = $this->db->fetchAll(
            'SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC',
            [Auth::id()]
        );
        $this->view('account/tickets', ['title' => 'Support Tickets', 'tickets' => $tickets]);
    }

    public function createTicket(): void
    {
        $this->requireCsrf();
        $ticketNumber = 'TKT-' . strtoupper(substr(uniqid(), -8));
        $ticketId = $this->db->insert('support_tickets', [
            'ticket_number' => $ticketNumber,
            'user_id' => Auth::id(),
            'subject' => Helper::sanitize($this->input('subject')),
            'priority' => $this->input('priority', 'medium'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->insert('ticket_messages', [
            'ticket_id' => $ticketId,
            'user_id' => Auth::id(),
            'message' => Helper::sanitize($this->input('message')),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->flash('success', 'Ticket created.');
        $this->redirect('/account/tickets');
    }
}
