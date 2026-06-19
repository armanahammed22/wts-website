<?php use App\Core\View; ?>
<h2 class="mb-4">Settings</h2>
<form action="/admin/settings" method="POST">
    <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
    <?php foreach ($settings as $group => $items): ?>
    <div class="bg-white rounded p-4 mb-4">
        <h5 class="text-capitalize mb-3"><?= View::escape($group) ?></h5>
        <?php foreach ($items as $setting): ?>
        <div class="mb-3">
            <label class="form-label"><?= View::escape(str_replace('_', ' ', $setting['setting_key'])) ?></label>
            <input type="text" name="settings[<?= View::escape($setting['setting_key']) ?>]" class="form-control" value="<?= View::escape($setting['setting_value']) ?>">
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-accent">Save Settings</button>
</form>
