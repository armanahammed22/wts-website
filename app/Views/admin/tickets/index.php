<?php use App\Core\View; ?>
<h2 class="mb-4">Support Tickets</h2>
<div class="bg-white rounded p-3">
    <table class="table"><thead><tr><th>Ticket</th><th>Customer</th><th>Subject</th><th>Priority</th><th>Status</th><th>Date</th></tr></thead>
    <tbody><?php foreach ($tickets as $t): ?><tr><td><?= View::escape($t['ticket_number']) ?></td><td><?= View::escape($t['user_name']) ?></td><td><?= View::escape($t['subject']) ?></td><td><?= $t['priority'] ?></td><td><span class="badge bg-secondary"><?= $t['status'] ?></span></td><td><?= date('M d, Y', strtotime($t['created_at'])) ?></td></tr><?php endforeach; ?></tbody></table>
</div>
