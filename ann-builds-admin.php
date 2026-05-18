<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['isAdmin'] != 1) {
    header('Location: index.php');
    exit;
}
include "components/header.php";
?>

<main>
    <div class="container_block">
        <div class="info_block">
           <ul class="info_list-left">
            <li class="info_title">Добавление рекламного объявления</li>
            <li class="info_subtitle">После заполнения формы объявление будет опубликовано на главной странице в разделе "Новостройки"</li>
            <button class="start_btn" onclick="openblock('first_block'); return false">Начать<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
           </ul>
           <ul class="info_list-right">
            <li><img src="img/mascot.svg" alt="mascot" width="356" height="356"></li>
           </ul>
        </div>
    </div>
</main>

<form action="ann-builds-admin_logic.php" method="POST" enctype="multipart/form-data">
<section id="first_block" class="character_object" style="display: none">
    <div class="container_block">
        <div class="character">
            <div class="character_block">
            <p class="type_deal">Тип Новостройки</p>
            <p class="type_ad">Класс жилья<span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="classProp" id="tab-btn-105" value="Эконом истандарт" checked>
            <label for="tab-btn-105">Эконом и стандарт</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="classProp" id="tab-btn-106" value="Комфорт">
            <label for="tab-btn-106">Комфорт</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="classProp" id="tab-btn-107" value="Комфорт+">
            <label for="tab-btn-107">Комфорт+</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="classProp" id="tab-btn-108" value="Бизнес">
            <label for="tab-btn-108">Бизнес</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="classProp" id="tab-btn-109" value="Элитный">
            <label for="tab-btn-109">Элитный</label>
            </div>
            </div>
            <p class="view_prop">Тип дома<span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="typeHome" id="tab-btn-302" value="Кирпичный" checked>
            <label for="tab-btn-302">Кирпичный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeHome" id="tab-btn-303" value="Монолитный">
            <label for="tab-btn-303">Монолитный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeHome" id="tab-btn-304" value="Панельный">
            <label for="tab-btn-304">Панельный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeHome" id="tab-btn-305" value="Кирпично-монолитный">
            <label for="tab-btn-305">Кирпично-монолитный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeHome" id="tab-btn-306" value="Блочный">
            <label for="tab-btn-306">Блочный</label>
            </div>
            </div>
            <p class="type_prop">Программа<span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="program" id="tab-btn-5" value="Семейная ипотека" checked>
            <label for="tab-btn-5">Семейная ипотека</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="program" id="tab-btn-6" value="Для IT специалистов">
            <label for="tab-btn-6">Для IT специалистов</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="program" id="tab-btn-7" value="Под залог недвижимости">
            <label for="tab-btn-7">Под залог недвижимости</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="program" id="tab-btn-8" value="Стандарная">
            <label for="tab-btn-8">Стандарная</label>
            </div>
            </div>
            <p class="period_rent">Прочее</p>
            <div class="radio_btn">
                <input type="hidden" name="another" value="-">
            <div class="tab-switch second">
            <input type="radio" name="another" id="tab-btn-603" value="Мат.капитал">
            <label for="tab-btn-603">Мат.капитал</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="another" id="tab-btn-604" value="Трейд-ин">
            <label for="tab-btn-604">Трейд-ин</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="another" id="tab-btn-605" value="Старт продаж">
            <label for="tab-btn-605">Старт продаж</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="another" id="tab-btn-606" value="Выдача ключей">
            <label for="tab-btn-606">Выдача ключей</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="another" id="tab-btn-607" value="Последние квартиры">
            <label for="tab-btn-607">Последние квартиры</label>
            </div>
            </div>
            <button type="button" class="next_btn-f" onclick="openblock_s('second_block'); return false">Далее<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
            </div>
        </div>
    </div>
</section>

<section id="second_block" class="character_object" style="display: none">
    <div class="container_block">
        <div class="character_address">
            <div class="character_block">
            <p class="type_deal">Адрес</p>
            <div class="inpts">
            <div class="address-inpt_block">
            <p class="address-text">Укажите адрес<span> *</span></p>
            <input class="address_inpt" type="text" name="address" id="location" placeholder="Населенный пункт, улица, дом, корпус" required>
            </div>
            <div class="region">
                <p class="region-text">Район<span> *</span></p>
                <select class="region_slct" name="region" id="">
                    <option value="" selected="true" disabled>Выберите район</option>
                    <option value="Кировский">Кировский округ</option>
                    <option value="Ленинский">Ленинский округ</option>
                    <option value="Октябрьский">Октябрьский округ</option>
                    <option value="Советский">Советский округ</option>
                    <option value="Центральный">Центральный округ</option>
                </select>
            </div>
            <div class="floor-inpt_block">
            <p class="floor-text">Этаж<span> *</span></p>
            <input class="floor_inpt" type="text" name="floor" placeholder="№" id="floor_id" oninput="this.value = this.value.slice(0, 2)" required>
            </div>
            <div class="apart-inpt_block">
            <p class="apart-text">Квартира<span> *</span></p>
            <input class="apart_inpt" type="text" name="apartNumber" placeholder="№" id="apart_id" maxlength="10" required>
            </div>
            </div>
            <div class="notice">
                <div class="notice_alert">
                <p class="notice_text"><img class="alert_info" src="img/bxs-info-circle.svg" alt="info" width="18" height="18">Мы никому не покажем номер квартиры.</p>
                </div>
            </div>
            <div class="map">
                <iframe class="map-display" src="https://yandex.ru/map-widget/v1/?um=constructor%3Af6892c7f1d7820fac350015c62270db405618fad6232af995487fe57d8f154f1&amp;source=constructor" width="750" height="400" frameborder="0"></iframe>
            </div>
            </div>
            <button type="button" class="next_btn-s" onclick="openblock_t('third_block'); return false">Далее<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
        </div>
    </div>
</section>


<section id="third_block" class="parameters" style="display: none">
<div class="container_block">
        <div class="character_mass">
            <div class="character_block">
            <p class="type_deal">Параметры</p>
                <div class="rooms-select">
                    <p class="param_text">Комнатность <span> *</span></p>
                    <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="roominess" id="tab-btn-19" value="Студия" checked>
            <label for="tab-btn-19">Студия</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-21" value="1-комн. Квартира,">
            <label for="tab-btn-21">1 комната</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-22" value="2-комн. Квартира,">
            <label for="tab-btn-22">2 комнаты</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-23" value="3-комн. Квартира,">
            <label for="tab-btn-23">3 комнаты</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-30" value="4-комн. Квартира,">
            <label for="tab-btn-30">4+ комнаты</label>
            </div>
                </div>
                <div class="square">
                    <p class="param_text">Площадь <span> *</span></p>
                    <input class="square_inpt" type="text" name="square"  maxlength="7" required>
                </div>
                <div class="repair">
                    <p class="param_text">Отделка <span> *</span></p>
                    <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="finishing" id="tab-btn-12" value="Косметический" checked>
            <label for="tab-btn-12">Косметический</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="finishing" id="tab-btn-13" value="Современный">
            <label for="tab-btn-13">Современный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="finishing" id="tab-btn-14" value="Дизайнерский">
            <label for="tab-btn-14">Дизайнерский</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="finishing" id="tab-btn-15" value="Черновой">
            <label for="tab-btn-15">Черновой</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="finishing" id="tab-btn-16" value="Нужен ремонт">
            <label for="tab-btn-16">Нужен ремонт</label>
            </div>
            </div>
            <div class="kitchen">
                <p class="param_text">Площадь кухни <span> *</span></p>
                <input class="square_kitchen_inpt" name="kitchenSq" type="text" maxlength="7" required>
            </div>
            <p class="param_text">Окна <span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="windows" id="tab-btn-17" value="Пластиковые" checked>
            <label for="tab-btn-17">Пластиковые</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="windows" id="tab-btn-18" value="Деревянные">
            <label for="tab-btn-18">Деревянные</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="windows" id="tab-btn-24" value="Пластиковые/Деревянные">
            <label for="tab-btn-24">Пластиковые/Деревянные</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="windows" id="tab-btn-25" value="Алюминиевые">
            <label for="tab-btn-25">Алюминиевые</label>
            </div>
                </div>
                <p class="param_text">Тип окон <span> *</span></p>
                <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="typeWin" id="tab-btn-26" value="Обычные" checked>
            <label for="tab-btn-26">Обычные</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeWin" id="tab-btn-27" value="Панорамные">
            <label for="tab-btn-27">Панорамные</label>
            </div>
            </div>
            <p class="param_text">Вид из окон <span> *</span></p>
            <div class="checkbox_block">
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Стены соседних домов" />
            <span id="word_opts">Стены соседних домов</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Дороги" />
            <span id="word_opts">Дороги</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Во двор" />
            <span id="word_opts">Во двор</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Детская площадка" />
            <span id="word_opts">Детская площадка</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Трассы, автомобильные мосты" />
            <span id="word_opts">Трассы, автомобильные мосты</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Памятники архитектуры,культуры" />
            <span id="word_opts">Памятники архитектуры,культуры</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin" value="Другое" />
            <span id="word_opts">Другое</span>
            </label>
            </div>
            <p class="param_text">Санузел <span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="bathroom" id="tab-btn-28" value="Раздельный" checked>
            <label for="tab-btn-28">Раздельный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="bathroom" id="tab-btn-29" value="Совмещенный">
            <label for="tab-btn-29">Совмещенный</label>
            </div>
            </div>
            <p class="param_text">Балкон <span> *</span></p>
            <select class="balcony_slct" name="balcony" id="" required>
                <option value="" selected="true" disabled>Не выбрано</option>
                <option value="Нет">Нет</option>
                <option value="Балкон">Балкон</option>
                <option value="Лоджия">Лоджия</option>
                <option value="Эркер">Эркер</option>
                <option value="Терраса">Терраса</option>
                <option value="Балкон и лоджия">Балкон и лоджия</option>
                <option value="Балкон и эркер">Балкон и эркер</option>
                <option value="Балкон и терраса">Балкон и терраса</option>
                <option value="2 балкона и более">2 балкона и более</option>
                <option value="2 лоджии и более">2 лоджии и более</option>
                <option value="2 эркера и более">2 эркера и более</option>
            </select>
            <p class="param_text">Солнечная сторона <span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="sunWin" id="tab-btn-31" value="Ни одного окна" checked>
            <label for="tab-btn-31">Ни одного окна</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="sunWin" id="tab-btn-32" value="Часть окон">
            <label for="tab-btn-32">Часть окон</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="sunWin" id="tab-btn-33" value="Все окна">
            <label for="tab-btn-33">Все окна</label>
            </div>
            </div>
            <p class="param_text">Удобства <span> *</span></p>
            <div class="checkbox_block">
            <label class="checkbox_label">
            <input type="checkbox" name="facilities" value="Детская площадка" />
            <span id="word_opts">Детская площадка</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities" value="Колясочная" />
            <span id="word_opts">Колясочная</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities" value="Кондиционер" />
            <span id="word_opts">Кондиционер</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities" value="Консьерж" />
            <span id="word_opts">Консьерж</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities" value="Площадка для собак" />
            <span id="word_opts">Площадка для собак</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities" value="Велосипедная дорожка" />
            <span id="word_opts">Велосипедная дорожка</span>
            </label>
            </div>
            <p class="param_text">Плита <span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="plate" id="tab-btn-34" value="Электрическая" checked>
            <label for="tab-btn-34">Электрическая</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="plate" id="tab-btn-35" value="Газовая">
            <label for="tab-btn-35">Газовая</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="plate" id="tab-btn-36" value="Конвекционная">
            <label for="tab-btn-36">Конвекционная</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="plate" id="tab-btn-37" value="Нет">
            <label for="tab-btn-37">Нет</label>
            </div>
            </div>
            <p class="param_text">Подключенные сервисы <span> *</span></p>
            <div class="checkbox_block">
            <label class="checkbox_label">
            <input type="checkbox" name="services" value="Телефон" />
            <span id="word_opts">Телефон</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="services" value="Интернет" />
            <span id="word_opts">Интернет</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="services" value="Кабельное" />
            <span id="word_opts">Кабельное</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="services" value="Ничего нет" />
            <span id="word_opts">Ничего нет</span>
            </label>
</div>

            <div class="img-blocks">
                 <p class="param_text">Изображения<span> *</span></p>
                 <input class="files_btn" type="file" name="image[]" accept="image/*" required multiple>
            </div>
            <button type="button" class="next_btn_mass" onclick="openblock_mass('mass_block'); return false">Далее<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
            </div>
        </div>
    </div>
</section>

<section id="fourth_block" class="prop_price" style="display: none">
<div class="container_block">
        <div class="character_price">
            <div class="character_block">
            <p class="type_deal">Цена</p>
            <p class="param_text">Цена недвижимости <span> *</span></p>
            <div class="price-prop_block">
            <input class="price_inpt" name="price" type="text" id="sum"  maxlength="12" required>
            </div>
            </div>
            <button type="button" class="next_btn-t" onclick="openblock_fo('fo_block'); return false">Далее<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
        </div>
    </div>
</section>

<section id="fifth_block" class="prop_desc" style="display: none">
<div class="container_block">
        <div class="character_desc">
            <div class="character_block">
            <p class="type_deal">Описание</p>
            <textarea maxlength="1230" class="description_area" name="description" id="" placeholder="Расскажите о недвижимости,собственниках,соседях, транспортной доступности и инфраструктуре" required></textarea>
            <button type="button" class="next_btn-fo" onclick="openblock_fi('fi_block'); return false">Далее<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
        </div>
    </div>
</section>

<select name="typeAD" id="" style="display: none;">
    <option value="Новостройка" selected="true">Новостройка</option>
</select>

<section id="sixth_block" class="prop_contact" style="display: none">
<div class="container_block">
        <div class="character_price">
            <div class="character_block">
            <p class="type_deal">Информация</p>
            <div class="contact_block">
            <div class="phone_number">
            <p class="param_text">Застройщик<span> *</span></p>
            <input class="phone-number-cont" name="developer" type="text" placeholder="Например: ПИК"  required>
            </div>
            <div class="email_address">
            <p class="param_text">Дата сдачи <span> *</span></p>
            <select class="date-done" name="dateDone" id="" required>
                    <option value="" selected="true" disabled>Выберите дату сдачи</option>
                    <option value="Сдан">Сдан</option>
                    <option value="Строится">Строится</option>
                    <option value="До 2 квартала 2025">До 2 квартала 2025</option>
                    <option value="До 3 квартала 2025">До 3 квартала 2025</option>
                    <option value="До 4 квартала 2025">До 4 квартала 2025</option>
                    <option value="До 1 квартала 2026">До 1 квартала 2026</option>
                    <option value="До 2 квартала 2026">До 2 квартала 2026</option>
                    <option value="До 3 квартала 2026">До 3 квартала 2026</option>
                    <option value="До 4 квартала 2026">До 4 квартала 2026</option>
                </select>
            </div>
            <div class="fullname_block">
            <p class="param_text">Риелтор<span> *</span></p>
            <select class="date-done" name="realtor" id="" required>
                    <option value="" selected="true" disabled>Выберите риелтора</option>
                     <?
                $allRealtors = $mysqli->query("SELECT * FROM `realtors`");
                foreach ($allRealtors as $key => $value){
                    ?>
                    <option value="<?= $value['id'] ?>"><?= $value['fullname'] ?></option>
               <? } ?>
                </select>
            </div>
            </div>
            </div>
            <button type="submit" class="done_btn">Отправить<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
        </div>
    </div>
</section>
</form>

<?php
include "components/footer.php"
?>


<script src="js/calc_price.js"></script>
<script src="js/scroll.js"></script>
<script src="js/appearance.js"></script>
<script src="js/symbols.js"></script>

