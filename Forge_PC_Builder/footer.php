</main>
<footer class="footer">
    <span>FORGE · PC Build Studio</span>
    <span>Prices shown in EUR</span>
</footer>

<!-- Pop ups (modals) are hidden until a button shows them -->
<div id="backdrop" onclick="closeModals()"></div>

<div id="login_modal" class="modal">
    <span class="close" onclick="closeModals()">&times;</span>

    <!-- Log in form -->
    <div id="login_box">
        <div class="eyebrow">FORGE account</div>
        <h1>Log in</h1>
        <p>Log in to save and revisit builds.</p>
        <form id="login_form" onsubmit="return loginUser()">
            <label for="login">Username or email</label>
            <input id="login" name="login" required>

            <label for="login_password">Password</label>
            <input id="login_password" type="password" name="password" required>

            <button class="primary" type="submit">Log in</button>
        </form>
        <div id="login_response"></div>
        <p>New here? <a href="#" class="link" onclick="showRegister(); return false;">Create an account</a></p>
    </div>

    <!-- Create account form -->
    <div id="register_box">
        <div class="eyebrow">FORGE account</div>
        <h1>Create account</h1>
        <form id="register_form" onsubmit="return createUser()">
            <label for="new_username">Username</label>
            <input id="new_username" name="username" maxlength="50" required>

            <label for="new_email">Email</label>
            <input id="new_email" type="email" name="email" maxlength="255" required>

            <label for="new_password">Password (at least 8 characters)</label>
            <input id="new_password" type="password" name="password" minlength="8" required>

            <button class="primary" type="submit">Create account</button>
        </form>
        <div id="register_response"></div>
        <p>Already have an account? <a href="#" class="link" onclick="showLogin(); return false;">Log in</a></p>
    </div>
</div>

<div id="theme_modal" class="modal">
    <span class="close" onclick="closeModals()">&times;</span>
    <h2>Choose your colour theme</h2>
    <select id="theme_select" onchange="setTheme(this.value)">
        <option value="light" <?php echo $theme == 'light' ? 'selected' : ''; ?>>Light</option>
        <option value="dark" <?php echo $theme == 'dark' ? 'selected' : ''; ?>>Dark</option>
    </select>
</div>

<script src="js/utils.js"></script>
<script src="js/builder.js"></script>
</body>
</html>
