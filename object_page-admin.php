<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['isAdmin'] != 1) {
    header('Location: index.php');
    exit;
}
include "components/header.php";
if (isset($_GET['id'])) {
    $adId = $_GET['id'];
} else {
    echo "Объявление не найдено.";
    exit;
}


$stmt = $mysqli->prepare("SELECT a.*, s.status FROM announcements a LEFT JOIN statuses s ON a.status_id=s.id WHERE a.id=?");
$stmt->bind_param("i", $adId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Объявление не найдено');
}

$ad = $result->fetch_assoc();        



$serialized_images = $ad['image'];
$images = unserialize($serialized_images);


if ($images === false || !is_array($images)) {
    $images = [];
}



$facilities = [];
$viewWin = [];
$services = [];

if (!empty($ad['facilities'])) {
    $facilities = unserialize($ad['facilities']);
}
if (!empty($ad['viewWin'])) {
    $viewWin = unserialize($ad['viewWin']);
}
if (!empty($ad['services'])) {
    $services = unserialize($ad['services']);
}


$allRealtors = [];

$resultRealtors = $mysqli->query("SELECT id, fullname FROM realtors");
if ($resultRealtors) {
    while ($row = $resultRealtors->fetch_assoc()) {
        $allRealtors[] = $row;
    }
}

?>
<section>
    <div class="container_block-admin">
        <div class="admin_accept-block">
        <form action="update_status.php" method="POST" style="display:inline; margin-left: 15px;
  margin-top: 22px;">
        <input type="hidden" name="ad_id" value="<?= htmlspecialchars($ad['id']) ?>">
        <button class="accept-btn" type="submit" name="action" value="approve">Одобрить<img class="ac-ca-circle" src="img/accept-circle.svg" alt="accept" width="16" height="16"></button>
        </form>

        <form action="update_status.php" method="POST" style="display:inline; margin-left: 15px;
  margin-top: 22px;">
        <input type="hidden" name="ad_id" value="<?= htmlspecialchars($ad['id']) ?>">
        <button class="canceled-btn" type="submit" name="action" value="reject">Отклонить<img class="ac-ca-circle" src="img/cancel-circle.svg" alt="accept" width="16" height="16"></button>
        </form>
                <div class="from-user">
            <p class="from-user-text">От: <?php echo htmlspecialchars($ad['fullname']); ?></p>
            <p class="from-user-text">Номер: <?php echo htmlspecialchars($ad['phoneNumber']); ?></p>
        </div>
        </div>
    </div>
</section>

<main>
    <div class="container_block_object-page">
        <div class="slider_block">
        <div class="slider">
    <div class="slider-slides">
          <?php if (count($images) > 0): ?>
                        <?php foreach ($images as $img): ?>
        <div class="slider-slide">
            <img class="slider_img" src="<?= htmlspecialchars($img) ?>" alt="" width="750px" height="355px" style="height:100%;">
        </div>
        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Нет изображений</p>
                    <?php endif; ?>
    </div>
    <div class="slider-dots"></div>
</div>


        </div>
   
        <aside>
            <div class="aside_block-admin">
                <div class="realtor_block">
                    <div class="realtor-info">
                             <input type="hidden" name="ad_id" value="<?= $ad['id'] ?>">
                <select class="rel-slct-admin" name="realtor_id" id="" required>
                    <option value="" selected="true" disabled>Выберите риелтора</option>
                    <?php foreach ($allRealtors as $r): ?>
      <option value="<?= htmlspecialchars($r['id']) ?>"><?= htmlspecialchars($r['fullname']) ?></option>
    <?php endforeach; ?>
                </select>
                </div>
            </div>
            </div>
        </aside>
        </form>
    </div>
    <div class="container_block">
    <div class="object_param">
        <div class="character_apart">
    <p class="object-character"><?php echo htmlspecialchars($ad['roominess']);?> <?php echo htmlspecialchars($ad['square']); ?>м<sup>2</sup>, <?php echo htmlspecialchars($ad['floor']); ?> этаж</p>
        <p class="object-price"><?php echo htmlspecialchars($ad['price']); ?> &#8381;</p>
        </div>
        <p class="object-street">Омск, ул. <?php echo htmlspecialchars($ad['address']); ?> <?php echo htmlspecialchars($ad['region']); ?> округ  </p>
</div>
    <div class="object_desc">
        <p class="object-desc_title">Описание</p>
        <p class="object-desc_text"><?php echo htmlspecialchars($ad['description']); ?> </p>
    </div>
    <div class="object-settings">
        <p class="object-desc_title">Характеристики</p>
        <div class="basic-block">
        <p class="object-desc_text">Основное</p>
        <p class="basic-block-text">Тип объявления <span class="db_parse"> <?php echo htmlspecialchars($ad['typeAD']); ?> </span></p>
        <p class="basic-block-text">Вид недвижимости <span class="db_parse"> <?php echo htmlspecialchars($ad['view']); ?> </span></p>
        <p class="basic-block-text">Тип недвижимости <span class="db_parse"> <?php echo htmlspecialchars($ad['typeES']); ?> </span></p>
        <p class="basic-block-text">Период сдачи (если аренда) <span class="db_parse"> <?php echo htmlspecialchars($ad['period']); ?> </span></p>
        <p class="basic-block-text">Общая площадь <span class="db_parse"> <?php echo htmlspecialchars($ad['square']); ?> м<sup>2</sup></span></p>
        <p class="basic-block-text">Ремонт <span class="db_parse"> <?php echo htmlspecialchars($ad['repair']); ?> </span></p>
        <p class="basic-block-text">Этаж <span class="db_parse"> <?php echo htmlspecialchars($ad['floor']); ?> </span></p>
        <p class="basic-block-text">Площадь кухни <span class="db_parse"> <?php echo htmlspecialchars($ad['kitchenSquare']); ?>м<sup>2</sup></span></p>
        </div>
        <div class="about_apart">
        <p class="object-desc_text">О квартире</p>
        <p class="basic-block-text">Комнатность <span class="db_parse"> <?php echo htmlspecialchars($ad['roominess']); ?> </span></p>
        <p class="basic-block-text">Санузел <span class="db_parse"> <?php echo htmlspecialchars($ad['bathroom']); ?> </span></p>
        <p class="basic-block-text">Балкон <span class="db_parse"> <?php echo htmlspecialchars($ad['balcony']); ?> </span></p>
        <p class="basic-block-text">Окна <span class="db_parse"> <?php echo htmlspecialchars($ad['windows']); ?> </span></p>
        <p class="basic-block-text">Тип окон <span class="db_parse"> <?php echo htmlspecialchars($ad['typeWin']); ?> </span></p>
        <p class="basic-block-text">Плита <span class="db_parse"> <?php echo htmlspecialchars($ad['plate']); ?></span></p>
        </div>
        <div class="facilities">
        <p class="object-desc_text">Прочее</p>
        <p class="basic-block-text">Удобства <span class="db_parse"> <?php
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
        <p class="basic-block-text">Солнечная сторона <span class="db_parse"> <?php echo htmlspecialchars($ad['sunWin']); ?></span></p>
        <p class="basic-block-text">Вид из окон <span class="db_parse"> <?php
            if ($viewWin !== false && is_array($viewWin) && !empty($viewWin)) {
                echo htmlspecialchars(implode(', ', $viewWin));
            } else {
                echo 'Нет данных';
            }
            ?></span></p>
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
