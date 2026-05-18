<?php
include "components/header.php";
include "components/core.php";
?>

<form action="reg_logic.php" method="POST">
<main>
    <div class="container_block">
        <div class="reg_block">
           <ul class="login_list-left">
            <div class="email_inpt">
                <p class="login_inpt-text">Эл. почта </p>
            <li><input class="login_email" type="email" name="email" placeholder="example@mail.ru" required></li>
            </div>
            <div class="fullname_inpt">
                <p class="login_inpt-text">ФИО</p>
            <li><input class="login_fullname" name="fullname" type="text" placeholder="Иванов Иван Иванович" required></li>
            </div>
            <div class="phone_inpt">
                <p class="login_inpt-text">Номер телефона</p>
            <li><input class="login_tel" id="reg_tel" name="phone" type="tel" placeholder="+7(999)999-99-99" required></li>
            </div>
            <div class="pass_inpt">
                <p class="login_inpt-text">Пароль</p>
            <li><input class="login_pass" type="password" name="password" placeholder="Пароль" required></li>
            </div>
            <input type="hidden" name="role_id" value="0">
            <button type="submit" class="start_btn">Зарегистрироваться<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
            <div class="link_text">
                <p class="agree-term">Нажимая зарегистрироваться вы соглашаетесь на обработку персональных данных</p>
            <p class="reg-link_text">Уже есть аккаунт?<a href="login.php"><span class="reg_link">Войдите</span></a></p>
            </div>
        </ul>
           <ul class="login_list-right">
            <li><img src="img/favicon.ico" width="56" height="56"></li>
           </ul>
        </div>
    </div>
</main>
</form>

<?php
include "components/footer.php";
?>