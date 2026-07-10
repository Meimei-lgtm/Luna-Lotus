<!-- REGISTER MODAL -->
<div id="registerForm" class="popup">
    <div class="popup-box">
        <div class="popup-header">
            <span class="close" onclick="closeAll()">&times;</span>
            <h2>加入 Luna & Lotus</h2>
            <p>创建您的账号 · Create your account</p>
        </div>
        <div class="popup-body">
            <form action="register.php" method="POST">
                <input type="text" name="first_name" placeholder="名字 · First Name" required>
                <input type="text" name="last_name" placeholder="姓氏 · Last Name" required>
                <input type="email" name="email" placeholder="邮箱 · Email" required>
                <input type="password" name="password" placeholder="密码 · Password" required>
                <button type="submit">注册 · Register</button>
            </form>
            <div class="bottom-text">
                已有账号？Already have an account?
                <a href="#" onclick="showLogin()">登录 · Login</a>
            </div>
        </div>
    </div>
</div>

<!-- LOGIN MODAL -->
<div id="loginForm" class="popup">
    <div class="popup-box">
        <div class="popup-header">
            <span class="close" onclick="closeAll()">&times;</span>
            <h2>欢迎回来 · Welcome Back</h2>
            <p>登录继续探索 · Log in to continue</p>
        </div>
        <div class="popup-body">
            <form action="login.php" method="POST">
                <?php if (isset($_SESSION['login_error'])): ?>
                    <div class="login-error-box">
                        <div class="error-message"><?php echo $_SESSION['login_message']; ?></div>
                        <?php
                        if ($_SESSION['attempt'] < 3) {
                            echo "<div class='attempt-box'>尝试 " . $_SESSION['attempt'] . " / 3</div>";
                        } else {
                            echo "<div class='attempt-box locked'>账户已锁定 · Account Locked</div>";
                        }
                        unset($_SESSION['login_error']);
                        unset($_SESSION['login_message']);
                        unset($_SESSION['attempt']);
                        ?>
                    </div>
                <?php endif; ?>
                <input type="email" name="email" placeholder="邮箱 · Email" required>
                <input type="password" name="password" placeholder="密码 · Password" required>
                <button type="submit">登录 · Login</button>
            </form>
            <div class="bottom-text">
                还没有账号？Don't have an account?
                <a href="#" onclick="showRegister()">注册 · Join Us</a>
            </div>
            <div class="bottom-text">
                <a href="#" onclick="openForgot()">忘记密码？Forgot Password?</a>
            </div>
        </div>
    </div>
</div>

<!-- FORGOT PASSWORD MODAL -->
<div id="forgotModal" class="modal">
    <div class="modal-content">
        <span onclick="closeForgot()" class="close">&times;</span>
        <h3>重置密码 · Reset Password</h3>
        <form method="POST" action="reset_password.php">
            <input type="email" name="email" placeholder="输入邮箱 · Enter email" required>
            <input type="password" name="new_password" placeholder="新密码 · New password" required>
            <button type="submit">重置 · Reset</button>
        </form>
    </div>
</div>

<style>
    .popup {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .popup-box {
        width: 420px;
        max-width: 90%;
        background: #2a2a2a;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        animation: popup 0.3s ease;
        border: 1px solid #444;
    }

    @keyframes popup {
        from {
            opacity: 0;
            transform: translateY(-25px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .popup-header {
        background: #1f1f1f;
        padding: 30px;
        text-align: center;
        border-bottom: 1px solid #333;
        position: relative;
    }

    .popup-header h2 {
        margin: 10px 0 5px;
        color: #e8e8e8;
        font-weight: 300;
    }

    .popup-header p {
        color: #888;
        margin: 0;
    }

    .popup-body {
        padding: 30px;
    }

    .popup-body input {
        width: 100%;
        padding: 14px;
        margin-bottom: 18px;
        border: 1px solid #444;
        border-radius: 12px;
        background: #1f1f1f;
        color: #d0d0d0;
        box-sizing: border-box;
        font-size: 15px;
    }

    .popup-body input:focus {
        outline: none;
        border-color: #888;
        box-shadow: 0 0 10px rgba(136, 136, 136, 0.2);
    }

    .popup-body button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        background: #666;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .popup-body button:hover {
        background: #888;
    }

    .close {
        position: absolute;
        top: 15px;
        right: 25px;
        font-size: 30px;
        cursor: pointer;
        color: #888;
        background: none;
        border: none;
    }

    .close:hover {
        color: #fff;
    }

    .bottom-text {
        text-align: center;
        margin-top: 20px;
        color: #888;
        font-size: 14px;
    }

    .bottom-text a {
        color: #aaa;
        text-decoration: none;
    }

    .bottom-text a:hover {
        color: #fff;
    }

    .modal {
        display: none;
        position: fixed;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 99999;
    }

    .modal-content {
        background: #2a2a2a;
        width: 320px;
        margin: 15% auto;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        border: 1px solid #444;
        position: relative;
    }

    .modal-content h3 {
        color: #e8e8e8;
        font-weight: 300;
        margin-bottom: 15px;
    }

    .modal-content input {
        width: 100%;
        margin: 8px 0;
        padding: 12px;
        border: 1px solid #444;
        border-radius: 10px;
        background: #1f1f1f;
        color: #d0d0d0;
        box-sizing: border-box;
    }

    .modal-content button {
        width: 100%;
        padding: 12px;
        background: #666;
        color: #fff;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        margin-top: 10px;
    }

    .modal-content button:hover {
        background: #888;
    }

    .error-message {
        background: #3a1a1a;
        color: #e8a0a0;
        padding: 12px;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 8px;
        border-left: 4px solid #a04040;
    }

    .attempt-box {
        background: #2a2a1a;
        color: #d0b060;
        text-align: center;
        padding: 8px;
        border-radius: 8px;
        font-weight: bold;
        border: 1px solid #665530;
        margin-bottom: 15px;
    }

    .attempt-box.locked {
        background: #3a1a1a;
        color: #d06060;
        border-color: #884040;
    }
</style>

<script>
    function showRegister() {
        document.getElementById("registerForm").style.display = "flex";
        document.getElementById("loginForm").style.display = "none";
    }

    function showLogin() {
        document.getElementById("loginForm").style.display = "flex";
        document.getElementById("registerForm").style.display = "none";
    }

    function closeAll() {
        document.getElementById("registerForm").style.display = "none";
        document.getElementById("loginForm").style.display = "none";
        document.getElementById("forgotModal").style.display = "none";
    }

    window.onclick = function(e) {
        if (e.target.classList.contains("popup")) {
            closeAll();
        }
        if (e.target.classList.contains("modal")) {
            closeForgot();
        }
    }

    function openForgot() {
        document.getElementById("forgotModal").style.display = "block";
        document.getElementById("loginForm").style.display = "none";
    }

    function closeForgot() {
        document.getElementById("forgotModal").style.display = "none";
    }
</script>