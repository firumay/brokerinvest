<?php
include "components/header.php";
?>

<form action="login_logic.php" method="POST">
<main>
    <div class="container_block">
        <div class="login_block">
           <ul class="login_list-left">
            <div class="email_inpt">
                <p class="login_inpt-text">Эл. почта </p>
            <li><input class="login_email" name="email" type="email" placeholder="example@mail.ru" required></li>
            </div>
            <div class="pass_inpt">
                <p class="login_inpt-text">Пароль</p>
            <li><input class="login_pass" name="password" type="password" placeholder="Пароль" required></li>
            </div>
            <button class="start_btn">Войти<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
            <div class="link_text">
            <p class="reg-link_text">Еще нет аккаунта?<a href="reg.php"><span class="reg_link">Зарегистрируйтесь</span></a></p>
            </div>
        </ul>
           <ul class="login_list-right">
            <li><img src="img/favicon.ico" width="56" height="56"></li>
           </ul>
        </div>
    </div>
</main>
</form>

<?php if (isset($_SESSION['register_success'])): ?>
<div  id="success-message" class="notification-log">
    <div class="message-text">
        <?php echo $_SESSION['register_success']; ?>
    </div>
</div>
<?php unset($_SESSION['register_success']); endif; ?>

<?php if (isset($_SESSION['error_message-log'])): ?>
<div  id="error-message-log" class="notification-log">
    <div class="message-text-error">
        <?php echo $_SESSION['error_message-log']; ?>
    </div>
</div>
<?php unset($_SESSION['error_message-log']); endif; ?>

<?php
include "components/footer.php";
?>

<script>
window.onload = function() {
    var message = document.getElementById('success-message');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none';
        }, 3000); 
    }
};

window.onload = function() {
    var message = document.getElementById('error-message-log');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none';
        }, 3000); 
    }
};error-message-log
</script>