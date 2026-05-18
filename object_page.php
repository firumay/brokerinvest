<?php
include "components/header.php";
session_start();

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    die("Недостаточно параметров");
}


$type = $_GET['type'];
$id = intval($_GET['id']);


switch ($type) {
    case 'announcement':
        $stmt = $mysqli->prepare("SELECT * FROM announcements WHERE id = ?");
        break;
    case 'buyad':
        $stmt = $mysqli->prepare("SELECT * FROM buyad WHERE id = ?");
        break;
    default:
        die('Некорректный тип объявления');
}

if (!$stmt) {
    die("Ошибка подготовки запроса: " . $mysqli->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Объявление не найдено");
}

$data = $result->fetch_assoc();
$stmt->close();


$images = [];
if (!empty($data['image'])) {
    $images_unserialized = unserialize($data['image']);
    if (is_array($images_unserialized)) {
        $images = $images_unserialized;
    }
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
        
        if (isset($data['realtor_id'])) {
            $realtor_id = intval($data['realtor_id']);
            $stmt_realtor = $mysqli->prepare("SELECT `id`, `fullname`, `image`, `phone` FROM `realtors` WHERE `id` = ?");
            if ($stmt_realtor) {
                $stmt_realtor->bind_param("i", $realtor_id);
                $stmt_realtor->execute();
                $result_realtor = $stmt_realtor->get_result();
                $realtor = ($result_realtor && $result_realtor->num_rows > 0) ? $result_realtor->fetch_assoc() : null;
                $stmt_realtor->close();
            }
        } else {
            $realtor = null;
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
    <p class="object-character"><?= htmlspecialchars($data['roominess']) ?> <?= htmlspecialchars($data['square']) ?>м<sup>2</sup>, <?= htmlspecialchars($data['floor']) ?> этаж</p>
        <p class="object-price"><?= htmlspecialchars($data['price']) ?> &#8381;</p>
        </div>
        <p class="object-street">Омск, ул. <?= htmlspecialchars($data['address']) ?> <?= htmlspecialchars($data['region']) ?> округ</p>
</div>
    <div class="object_desc">
        <p class="object-desc_title">Описание</p>
        <p class="object-desc_text"><?= htmlspecialchars($data['description']) ?></p>
    </div>
    <div class="object-settings">
        <p class="object-desc_title">Характеристики</p>
        <div class="basic-block">
        <p class="object-desc_text">Основное</p>
        <p class="basic-block-text">Тип объявления <span class="db_parse"> <?= htmlspecialchars($data['typeAD']) ?></span></p>
        <p class="basic-block-text">Вид недвижимости <span class="db_parse"> <?= htmlspecialchars($data['view']) ?></span></p>
        <p class="basic-block-text">Тип недвижимости <span class="db_parse"> <?= htmlspecialchars($data['typeES']) ?></span></p>
        <p class="basic-block-text">Обременения<span class="db_parse"> <?= htmlspecialchars($data['encumbrance']) ?></span></p>
        <p class="basic-block-text">Общая площадь <span class="db_parse"> <?= htmlspecialchars($data['square']) ?>м<sup>2</sup></span></p>
        <p class="basic-block-text">Ремонт <span class="db_parse"> <?= htmlspecialchars($data['repair']) ?></span></p>
        <p class="basic-block-text">Этаж <span class="db_parse"> <?= htmlspecialchars($data['floor']) ?> этаж</span></p>
        <p class="basic-block-text">Площадь кухни <span class="db_parse"> <?= htmlspecialchars($data['kitchenSquare']) ?>м<sup>2</sup></span></p>
        </div>
        <div class="about_apart">
        <p class="object-desc_text">О квартире</p>
        <p class="basic-block-text">Комнатность <span class="db_parse"> <?= htmlspecialchars($data['roominess']) ?></span></p>
        <p class="basic-block-text">Санузел <span class="db_parse"> <?= htmlspecialchars($data['bathroom']) ?></span></p>
        <p class="basic-block-text">Балкон <span class="db_parse"> <?= htmlspecialchars($data['balcony']) ?></span></p>
        <p class="basic-block-text">Окна <span class="db_parse"> <?= htmlspecialchars($data['windows']) ?></span></p>
        <p class="basic-block-text">Тип окон <span class="db_parse"> <?= htmlspecialchars($data['typeWin']) ?></span></p>
        <p class="basic-block-text">Плита <span class="db_parse"> <?= htmlspecialchars($data['plate']) ?></span></p>
        </div>

        <?php

$facilities_serialized = $data['facilities'];
$viewWin_serialized = $data['viewWin'];
$services_serialized = $data['services'];


$facilities = unserialize($facilities_serialized);
$viewWin = unserialize($viewWin_serialized);
$services = unserialize($services_serialized);
?>
        <div class="facilities">
        <p class="object-desc_text">Прочее</p>
        <p class="basic-block-text">Удобства <span class="db_parse">  <?php
            if ($facilities !== false && is_array($facilities) && !empty($facilities)) {
                echo htmlspecialchars(implode(', ', $facilities));
            } else {
                echo 'Нет данных';
            }
            ?></span></p>
        <p class="basic-block-text">Подключенные сервисы <span class="db_parse"> <?php
            if ($services !== false && is_array($services) && !empty($services)) {
                echo htmlspecialchars(implode(', ', $services));
            } else {
                echo 'Нет данных';
            }
            ?></span></p>
        <p class="basic-block-text">Солнечная сторона <span class="db_parse"> <?= htmlspecialchars($data['sunWin']) ?></span></p>
        <p class="basic-block-text">Вид из окон <span class="db_parse"> <?php
            if ($viewWin !== false && is_array($viewWin) && !empty($viewWin)) {
                echo htmlspecialchars(implode(', ', $viewWin));
            } else {
                echo 'Нет данных';
            }
            ?></span></p>
        </div>
    </div>
        <div class="object-page_map-block">
    <iframe class="object-page_map" src="https://yandex.ru/map-widget/v1/?um=constructor%3A941bdd25c8e7495c2f874d9714411c50d4cce8b6124030afcb0ab656332cb0dd&amp;source=constructor" width="756" height="408" frameborder="0"></iframe>
    </div>

    <?
                        if(isset($_SESSION['user'])){
                            if($_SESSION['user']['isAdmin'] == '1'){?>
    <form action="del-ann-buy.php" method="POST">
    <div class="del-ann_block">
        <button class="delet_object_btn-adm" type="submit">Удалить объявление</button>
        <input type="hidden" name="delete_id" value="<?= htmlspecialchars($data['id']) ?>">
        <input type="hidden" name="type" value="<?= htmlspecialchars($_GET['type']) ?>">
        <input class="encumbrance" type="checkbox" name="encumbrance" id="encumbrance" style="display:block;" required>
        <label class="encumbrance-text" for="encumbrance">Я уверен что хочу удалить объявление</label>
    </div>
     </form>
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
