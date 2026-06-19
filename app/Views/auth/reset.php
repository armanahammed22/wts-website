<?php use App\Core\View; ?>

<div class="auth-container">
    <h2>Reset Password</h2>
    <form action="/reset-password" method="POST">
        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
        <input type="hidden" name="token" value="<?= View::escape($token) ?>">
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-accent w-100">Reset Password</button>
    </form>
</div>
