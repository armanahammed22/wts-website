<?php use App\Core\View; ?>

<div class="auth-container">
    <h2>Create Account</h2>
    <form action="/register" method="POST">
        <input type="hidden" name="_csrf" value="<?= View::escape($csrf_token) ?>">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-accent w-100">Register</button>
    </form>
    <div class="text-center mt-3">
        Already have an account? <a href="/login">Login</a>
    </div>
</div>
