<?php require '../app/views/partials/header.php'; ?>

<div class="auth-container">
    <h2>Welcome Back</h2>
    <p class="muted">Login to view and manage students.</p>

    <form method="POST" action="<?= BASE_URL ?>?action=loginPost">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="<?= BASE_URL ?>?action=register">Register</a></p>
</div>

<?php require '../app/views/partials/footer.php'; ?>