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
            <li class="info_subtitle">После заполнения формы объявление будет опубликовано на главной странице в разделе "Снять квартиру"</li>
            <button class="start_btn" onclick="openblock('first_block'); return false">Начать<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
           </ul>
           <ul class="info_list-right">
            <li><img src="img/mascot.svg" alt="mascot" width="356" height="356"></li>
           </ul>
        </div>
    </div>
</main>

<form action="ann-rent-admin_logic.php" method="POST" enctype="multipart/form-data">
<section id="first_block" class="character_object" style="display: none">
    <div class="container_block">
        <div class="character">
            <div class="character_block">
            <p class="type_deal">Тип арендного жилья</p>
            <p class="type_ad">Мебель<span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="furniture" id="tab-btn-1" value="Есть" checked>
            <label for="tab-btn-1">Есть</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="furniture" id="tab-btn-2" value="Нет">
            <label for="tab-btn-2">Нет</label>
            </div>
            </div>
            <p class="view_prop">Вид недвижимости<span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="view" id="tab-btn-3" value="Вторичная" checked>
            <label for="tab-btn-3">Вторичная</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="view" id="tab-btn-4" value="Загородная">
            <label for="tab-btn-4">Загородная</label>
            </div>
            </div>
            <p class="type_prop">Тип недвижимости<span> *</span></p>
            <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="typeES" id="tab-btn-5" value="Квартира" checked>
            <label for="tab-btn-5">Квартира</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeES" id="tab-btn-6" value="Комната">
            <label for="tab-btn-6">Комната</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeES" id="tab-btn-7" value="Пансионат">
            <label for="tab-btn-7">Пансионат</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="typeES" id="tab-btn-8" value="Общежитие">
            <label for="tab-btn-8">Общежитие</label>
            </div>
            </div>
            <p class="period_rent">Период сдачи</p>
            <div class="radio_btn">
                <input type="hidden" name="period" value="Не указано">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="period" id="tab-btn-9" value="Длительный" checked>
            <label for="tab-btn-9">Длительный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="period" id="tab-btn-10" value="Короткий">
            <label for="tab-btn-10">Короткий</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="period" id="tab-btn-11" value="Посуточный">
            <label for="tab-btn-11">Посуточный</label>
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
            <input class="apart_inpt" type="text" name="apNum" placeholder="№" id="apart_id" maxlength="10" required>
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
            <input type="radio" name="roominess" id="tab-btn-21" value="1-комн.">
            <label for="tab-btn-21">1 комната</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-22" value="2-комн.">
            <label for="tab-btn-22">2 комнаты</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-23" value="3-комн.">
            <label for="tab-btn-23">3 комнаты</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="roominess" id="tab-btn-30" value="4-комн.">
            <label for="tab-btn-30">4+ комнаты</label>
            </div>
                </div>
                <div class="square">
                    <p class="param_text">Площадь <span> *</span></p>
                    <input class="square_inpt" type="text" name="square"  maxlength="7" required>
                </div>
                <div class="repair">
                    <p class="param_text">Ремонт <span> *</span></p>
                    <div class="radio_btn">
            <div class="tab-switch first">
            <input class="radio_inpt" type="radio" name="repair" id="tab-btn-12" value="Косметический" checked>
            <label for="tab-btn-12">Косметический</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="repair" id="tab-btn-13" value="Современный">
            <label for="tab-btn-13">Современный</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="repair" id="tab-btn-14" value="Дизайнерский">
            <label for="tab-btn-14">Дизайнерский</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="repair" id="tab-btn-15" value="Черновой">
            <label for="tab-btn-15">Черновой</label>
            </div>
            <div class="tab-switch second">
            <input type="radio" name="repair" id="tab-btn-16" value="Нужен ремонт">
            <label for="tab-btn-16">Нужен ремонт</label>
            </div>
            </div>
            <div class="kitchen">
                <p class="param_text">Площадь кухни <span> *</span></p>
                <input class="square_kitchen_inpt" name="kitchenSquare" type="text" maxlength="7" required>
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
            <input type="checkbox" name="viewWin[]" value="Стены соседних домов" />
            <span id="word_opts">Стены соседних домов</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin[]" value="Дороги" />
            <span id="word_opts">Дороги</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin[]" value="Во двор" />
            <span id="word_opts">Во двор</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin[]" value="Детская площадка" />
            <span id="word_opts">Детская площадка</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin[]" value="Трассы, автомобильные мосты" />
            <span id="word_opts">Трассы, автомобильные мосты</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin[]" value="Памятники архитектуры,культуры" />
            <span id="word_opts">Памятники архитектуры,культуры</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="viewWin[]" value="Другое" />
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
            <input type="checkbox" name="facilities[]" value="Детская площадка" />
            <span id="word_opts">Детская площадка</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities[]" value="Колясочная" />
            <span id="word_opts">Колясочная</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities[]" value="Кондиционер" />
            <span id="word_opts">Кондиционер</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities[]" value="Консьерж" />
            <span id="word_opts">Консьерж</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities[]" value="Площадка для собак" />
            <span id="word_opts">Площадка для собак</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="facilities[]" value="Велосипедная дорожка" />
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
            <input type="checkbox" name="services[]" value="Телефон" />
            <span id="word_opts">Телефон</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="services[]" value="Интернет" />
            <span id="word_opts">Интернет</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="services[]" value="Кабельное" />
            <span id="word_opts">Кабельное</span>
            </label>
            <label class="checkbox_label">
            <input type="checkbox" name="services[]" value="Ничего нет" />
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
            <p class="param_text">Цена недвижимости в месяц <span> *</span></p>
            <div class="price-prop_block">
            <input class="price_inpt" name="price" type="text" id="sum"  maxlength="12" required>
            <input type="hidden" name="communal" value="Нет">
            <input class="encumbrance" type="checkbox" name="encumbrance" id="encumbrance" value="да" style="display:block;">
            <label class="encumbrance-text" for="encumbrance">Коммунальные услуги включены</label>
            <img  class="question_mark" src="img/question_mark.svg" alt="question" width="16" height="16">
            </div>
            </div>
            <button type="button" class="next_btn-t" onclick="openblock_fo('fo_block'); return false">Далее<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow"  width="16" height="16"></button>
        </div>
    </div>
</section>

<select name="typeAD" id="" style="display: none;">
    <option value="Аренда" selected="true">Аренда</option>
</select>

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

<section id="sixth_block" class="prop_contact" style="display: none">
<div class="container_block">
        <div class="character_price">
            <div class="character_block">
            <p class="type_deal">Информация</p>
            <div class="contact_block">
            <div class="phone_number">
            <p class="param_text">Гости<span> *</span></p>
             <select class="date-done" name="guest" id="" required>
                    <option value="" selected="true" disabled>Не выбрано</option>
                    <option value="Можно с детьми">Нельзя с гостями</option>
                    <option value="Нельзя с детьми">1 гость</option>
                    <option value="Можно с животными">2 гостя</option>
                    <option value="Нельзя с животными">3 гостя</option>
                    <option value="Можно с детьми, нельзя с животными">4 гостя</option>
                    <option value="5 и более гостей">5 и более гостей</option>
                </select>
            </div>
            <div class="email_address">
            <p class="param_text">Животные и дети <span> *</span></p>
            <select class="date-done" name="child" id="" required>
                    <option value="" selected="true" disabled>Не выбрано</option>
                    <option value="Можно с детьми">Можно с детьми</option>
                    <option value="Нельзя с детьми">Нельзя с детьми</option>
                    <option value="Можно с животными">Можно с животными</option>
                    <option value="Нельзя с животными">Нельзя с животными</option>
                    <option value="Можно с детьми, нельзя с животными">Можно с детьми, нельзя с животными</option>
                    <option value="Нельзя с детьми, можно с животными">Нельзя с детьми, можно с животными</option>
                    <option value="Можно с детьми, можно с животными">Можно с детьми, можно с животными</option>
                    <option value="Нельзя с детьми, нельзя с животными">Нельзя с детьми, нельзя с животными</option>
                </select>
            </div>
            <div class="fullname_block">
            <p class="param_text">Риелтор<span> *</span></p>
            <input type="hidden" name="realtor_id">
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


