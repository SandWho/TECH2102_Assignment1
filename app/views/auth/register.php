<?php require '../app/views/partials/header.php'; ?>

<div class="auth-container">
    <h2>Create Account</h2>
    <p class="muted">Register to manage student records.</p>

    <form method="POST" action="<?= BASE_URL ?>?action=registerPost">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="<?= BASE_URL ?>?action=login">Login</a></p>
</div>

<?php require '../app/views/partials/footer.php'; ?>