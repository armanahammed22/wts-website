<?php use App\Core\View; ?>

<div class="auth-container">
    <h2>Forgot Password</h2>
    <form action="/forgot-password" method="POST">
        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-accent w-100">Send Reset Link</button>
    </form>
    <div class="text-center mt-3"><a href="/login">Back to Login</a></div>
</div>
