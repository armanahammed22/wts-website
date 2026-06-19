<?php use App\Core\View; ?>

<div class="auth-container">
    <h2>Login</h2>
    <form action="/login" method="POST">
        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-accent w-100">Login</button>
    </form>
    <div class="text-center mt-3">
        <a href="/forgot-password">Forgot Password?</a> | <a href="/register">Create Account</a>
    </div>
</div>
