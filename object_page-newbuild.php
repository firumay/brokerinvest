<?php
include "components/header.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    die("ID не передан");
}

$stmt = $mysqli->prepare("SELECT * FROM newbuildsad WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("Объект не найден");
}


$serialized_images = $row['image'];
$images = unserialize($serialized_images);


if ($images === false || !is_array($images)) {
    $images = [];
}
?>

<main>
    <div class="container_block_object-page">
        <div class="slider_block">
        <div class="slider">
    <div class="slider-slides">
        <?php if (count($images) > 0): ?>
         <?php foreach ($images as $img): ?>
        <div class="slider-slide">
            <img class="slider_img" src="<?= htmlspecialchars($img) ?>" alt="" width="750px" style="height:100%;">
        </div>
        <?php endforeach; ?>
        <?php else: ?>
                        
                    <?php endif; ?>
    </div>
    <div class="slider-dots"></div>
</div>


        </div>
  <?php

$realtor_id = $row['realtor_id'];
$result_realtor = $mysqli->query("
    SELECT `id`, `fullname`, `image`, `phone`
    FROM `realtors`
    WHERE `id` = {$realtor_id}
");
$realtor = null;
if ($result_realtor && $result_realtor->num_rows > 0) {
    $realtor = $result_realtor->fetch_assoc();
}
?>
         <?php if ($realtor): ?>
            <aside>
                <div class="aside_block">
                    <div class="realtor_block">
                        <div class="realtor-info">
                            <img class="realtor-img" src="uploads/<?= htmlspecialchars($realtor['image']) ?>" alt="Риелтор" width="42" height="42">
                            <p class="realtor-name"><?= htmlspecialchars($realtor['fullname']) ?></p>
                        </div>
                        <div class="realtor_tel-block">
                            <img class="tel-ico" src="img/bxs-phone.svg" alt="tel" width="18" height="18">
                            <button type="button" onclick="changeText(this)" data-show="true" data-phone="<?= htmlspecialchars($realtor['phone']) ?>" class="realtor_tel-text" id="realtor-tel">Показать телефон</button>
                        </div>
                    </div>
                </div>
            </aside>
        <?php endif; ?>

    </div>

    <div class="container_block">
    <div class="object_param">
        <div class="character_apart">
    <p class="object-character"><?= htmlspecialchars($row['roominess']) ?> <?= htmlspecialchars($row['square']) ?>м<sup>2</sup>, <?= htmlspecialchars($row['floor']) ?> этаж</p>
        <p class="object-price"><?= htmlspecialchars($row['price']) ?> &#8381;</p>
        </div>
        <p class="object-street">Омск, ул. <?= htmlspecialchars($row['address']) ?> <?= htmlspecialchars($row['region']) ?> округ</p>
</div>
    <div class="object_desc">
        <p class="object-desc_title">Описание</p>
        <p class="object-desc_text"><?= htmlspecialchars($row['description']) ?></p>
    </div>
    <div class="object-settings-newbuild">
        <p class="object-desc_title">Характеристики</p>
        <div class="basic-block">
        <p class="object-desc_text">Основное</p>
        <p class="basic-block-text">Класс жилья <span class="db_parse"> <?= htmlspecialchars($row['classProp']) ?></span></p>
        <p class="basic-block-text">Тип дома <span class="db_parse"> <?= htmlspecialchars($row['typeHome']) ?></span></p>
        <p class="basic-block-text">Застройщик <span class="db_parse"> <?= htmlspecialchars($row['developer']) ?></span></p>
        <p class="basic-block-text">Дата сдачи <span class="db_parse"> <?= htmlspecialchars($row['dateDone']) ?></span></p>
        <p class="basic-block-text">Общая площадь <span class="db_parse"> <?= htmlspecialchars($row['square']) ?>м<sup>2</sup></span></p>
        <p class="basic-block-text">Отделка <span class="db_parse"> <?= htmlspecialchars($row['finishing']) ?></span></p>
        <p class="basic-block-text">Этаж <span class="db_parse"> <?= htmlspecialchars($row['floor']) ?> этаж</span></p>
        <p class="basic-block-text">Площадь кухни <span class="db_parse"> <?= htmlspecialchars($row['kitchenSq']) ?>м<sup>2</sup></span></p>
        </div>
        <div class="about_apart">
        <p class="object-desc_text">О квартире</p>
        <p class="basic-block-text">Комнатность <span class="db_parse"> <?= htmlspecialchars($row['roominess']) ?></span></p>
        <p class="basic-block-text">Санузел <span class="db_parse"> <?= htmlspecialchars($row['bathroom']) ?></span></p>
        <p class="basic-block-text">Балкон <span class="db_parse"> <?= htmlspecialchars($row['balcony']) ?></span></p>
        <p class="basic-block-text">Окна <span class="db_parse"> <?= htmlspecialchars($row['windows']) ?></span></p>
        <p class="basic-block-text">Материал окон <span class="db_parse"> </span></p>
        <p class="basic-block-text">Тип окон <span class="db_parse"> <?= htmlspecialchars($row['typeWin']) ?></span></p>
        <p class="basic-block-text">Плита <span class="db_parse"> <?= htmlspecialchars($row['plate']) ?></span></p>
        </div>
        <div class="facilities">
        <p class="object-desc_text">Прочее</p>
        <p class="basic-block-text">Удобства <span class="db_parse"> <?= htmlspecialchars($row['facilities']) ?></span></p>
        <p class="basic-block-text">Подключенные сервисы <span class="db_parse"> <?= htmlspecialchars($row['services']) ?></span></p>
        <p class="basic-block-text">Программа <span class="db_parse"> <?= htmlspecialchars($row['program']) ?></span></p>
        <p class="basic-block-text">Солнечная сторона <span class="db_parse"> <?= htmlspecialchars($row['sunWin']) ?></span></p>
        <p class="basic-block-text">Вид из окон <span class="db_parse"> <?= htmlspecialchars($row['viewWin']) ?></span></p>
        </div>
    </div>
        <div class="object-page_map-block">
    <iframe class="object-page_map" src="https://yandex.ru/map-widget/v1/?um=constructor%3A941bdd25c8e7495c2f874d9714411c50d4cce8b6124030afcb0ab656332cb0dd&amp;source=constructor" width="756" height="408" frameborder="0"></iframe>
    </div>
    <?
                        if(isset($_SESSION['user'])){
                            if($_SESSION['user']['isAdmin'] == '1'){?>
    <form action="del-ann-new.php" method="POST">
    <div class="del-ann_block">
        <button class="delet_object_btn-adm" type="submit">Удалить объявление</button>
        <input type="hidden" name="delete_id" value="<?= htmlspecialchars($row['id']) ?>">
        <input class="encumbrance" type="checkbox" name="encumbrance" id="encumbrance" style="display:block;" required>
        <label class="encumbrance-text" for="encumbrance">Я уверен что хочу удалить объявление</label>
        </form>
    </div>
    <? }
                        }
                       ?>

                       <div class="mobile-sect">
                        <div class="realtor_block">
                        <div class="realtor-info">
                            <img class="realtor-img" src="uploads/<?= htmlspecialchars($realtor['image']) ?>" alt="Риелтор" width="42" height="42">
                            <p class="realtor-name"><?= htmlspecialchars($realtor['fullname']) ?></p>
                        </div>
                        <div class="realtor_tel-block">
                            <img class="tel-ico" src="img/bxs-phone.svg" alt="tel" width="18" height="18">
                            <button type="button" onclick="changeText(this)" data-show="true" data-phone="<?= htmlspecialchars($realtor['phone']) ?>" class="realtor_tel-text" id="realtor-tel">Показать телефон</button>
                        </div>
                    </div>
                       </div>
    </div>
</main>




<?php
include "components/footer.php";
?>


<script src="js/jquery-3.7.1.min.js"></script>
<script src="js/slider.js"></script>
<script src="js/button_swap.js"></script>
