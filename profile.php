<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit; 
}
include "components/header.php";
include "components/core.php";
?>

<?php
if (isset($_SESSION['review_message'])) {
    $message = $_SESSION['review_message'];
    $status = $_SESSION['review_status']; 
    
    
    unset($_SESSION['review_message']);
    unset($_SESSION['review_status']);
}
?>

<?php if (isset($message)): ?>
    <div id="notf-rev" class="notf-profile">
<div class="notification-rev <?php echo htmlspecialchars($status); ?>">
    <div class="success-message-rev">
        <?php echo htmlspecialchars($message); ?>
    </div>
</div>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['realtor_success'])): ?>
<div  id="success-message-realtor" class="notification-realtor">
    <div class="message-text-realt">
        <?php echo $_SESSION['realtor_success']; ?>
    </div>
</div>
<?php unset($_SESSION['realtor_success']); endif; ?>


<?php if (isset($_SESSION['realtor_delet'])): ?>
<div  id="success-message-realtor-del" class="notification-realtor-del">
    <div class="message-text-realt-del">
        <?php echo $_SESSION['realtor_delet']; ?>
    </div>
</div>
<?php unset($_SESSION['realtor_delet']); endif; ?>



<?php if (isset($_SESSION['notification-object'])): ?>
<div id="success-message-object" class="notification-object">
    <div class="message-text-object" style="
        background-color: <?php
            $type = $_SESSION['notification-type'] ?? '';
            echo ($type === 'success') ? '#35ac49' : (($type === 'reject') ? '#f15044' : '#333');
        ?>;">
        <?php echo $_SESSION['notification-object']; ?>
    </div>
</div>
<?php unset($_SESSION['notification-object'], $_SESSION['notification-type']); endif; ?>



<main>
    <div class="container_block">
        <div class="profile_block">
            <div class="left_menu-block">
                <div class="link_menu-left">
                    <div class="user-link">
                        <button class="order_btn" onclick="openblock('myAnnouncement'); return false" type="button"><img class="min-l-menu" id="order"  src="img/bxs-file-find.svg" alt="error" width="18" height="18">Мои объявления</button>
                      
                        <button style="display:none;" class="support_btn" onclick="openblock_supp('mySupport'); return false"  type="button"> <img class="min-l-menu" id="support"  src="img/bx-error-circle.svg" alt="error" width="18" height="18">Сообщить о проблеме</button>
                        <?
                        if(isset($_SESSION['user'])){
                            if($_SESSION['user']['isAdmin'] == '1'){?>
                             <div class="admin_block">
                    <div class="users-orders">
                        <button class="user_orders_btn"  onclick="openblock_orders('userOrders'); return false" type="button"><img class="min-l-menu" id="user_orders" src="img/bxs-user-rectangle.svg" alt="user" width="18" height="18">Объявления пользователей</button>
                    </div>
                    <div class="add_object">
                        <button class="add_object_btn" onclick="openblock_addObject('addObject'); return false"  type="button"><img class="min-l-menu" id="add_object" src="img/bxs-file-plus.svg" alt="file" width="18" height="18">Добавить рекламное объявление</button>
                    </div>
                    <div class="add_realtors">
                        <button class="add_realtors_btn" onclick="openblock_addRealtors('addRealtors'); return false"   type="button"><img class="min-l-menu" id="add_realtors" src="img/bxs-user-plus.svg" alt="user" width="18" height="18">Добавить риелтора</button>
                    </div>
                    <div class="admin_support">
                        <button class="support_admin_btn" onclick="openblock_user_report('user_report'); return false"   type="button"><img class="min-l-menu" id="prof" src="img/bxs-message-rounded-error.svg" alt="message" width="18" height="18">Отзывы пользователей</button>
                    </div>
                    </div>
                    
                           <? }
                        }
                       ?>
                    </div>
                </div>
            </div>
            <div class="right_menu-block">
                <div class="menu_title">
                    <p class="r_menu-title">Профиль</p>
                </div>
                <div class="user_data">
                    <div class="user_db-parse">
                        <div class="fullname-parse">
                            <p class="parse-title">ФИО</p>
                            <p class="parse-subtitle"><?= $_SESSION['user']['fullname'] ?></p>
                        </div>
                        <div class="phone-parse">
                            <p class="parse-title">Номер телефона</p>
                            <p class="parse-subtitle"><?= $_SESSION['user']['phone'] ?></p>
                        </div>
                        <div class="email-parse">
                            <p class="parse-title">Email</p>
                            <p class="parse-subtitle"><?= $_SESSION['user']['email'] ?></p>
                        </div>
                        <div class="password-parse">
                            <p class="parse-title">Пароль</p>
                            <p class="parse-subtitle-pas">user_password</p>
                        </div>
                    </div>
                </div>
                <div class="logout_btn_block">
                    <a class="logout_btn" href="logout.php">Выйти</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
session_start();
$currentUserId = $_SESSION['user_id'];


$stmtRole = $mysqli->prepare("SELECT roleid FROM users WHERE id = ?");
$stmtRole->bind_param("i", $currentUserId);
$stmtRole->execute();
$resultRole = $stmtRole->get_result();

if ($resultRole->num_rows === 0) {
    die("Пользователь не найден");
}

$row = $resultRole->fetch_assoc();
$roleId = (int)$row['roleid'];


if ($roleId === 1) {
    
    $myAdsResult = null;
} else {
    
    $stmtMyAds = $mysqli->prepare("
        SELECT a.*, s.status 
        FROM announcements a
        LEFT JOIN statuses s ON a.status_id = s.id
        WHERE a.user_id = ?
    ");
    $stmtMyAds->bind_param("i", $currentUserId);
    $stmtMyAds->execute();
    $myAdsResult = $stmtMyAds->get_result();
}


if ($roleId === 1) {
    
    $adsResult = $mysqli->query("
        SELECT a.*, s.status 
        FROM announcements a
        LEFT JOIN statuses s ON a.status_id = s.id
        WHERE a.status_id = 1
    ");
} else {
    
    $adsResult = null;
}


$myAds = [];
if ($myAdsResult) {
    while ($adRow = $myAdsResult->fetch_assoc()) {
        $myAds[] = $adRow;
    }
}

$allAds = [];
if ($adsResult) {
    while ($adRow = $adsResult->fetch_assoc()) {
        $allAds[] = $adRow;
    }
}
?>

<section id="myAnnouncement" class="myAnnouncement" style="display: none">
    <div class="container_block">
        <div class="announ_block">
        <p class="sup-text">Мои объявления</p>
            <div class="ann-view">
                <?php if (!empty($myAds)): ?>
                    <?php foreach ($myAds as $ad):
                    $images_serialized = $ad['image'];
                
                
                $images = unserialize($images_serialized);
                
                
                if (!empty($images)) {
                    $image = $images[0];
                } else {
                    
                    $image = 'uploads/no-photo/default-img.jpg';
                }?>
                <div class="ann-block">
                    <a href=""><img class="profile-myobject-img" src="<?= htmlspecialchars($image) ?>" alt="house" width="220px" height="104"></a>
                    <p class="profile-myobject-price"><?php echo htmlspecialchars($ad['price']); ?> &#8381;</p>
                    <p class="profile-myobject-region"><?php echo htmlspecialchars($ad['region']); ?></p>
                    <p class="profile-myobject-address"><?php echo htmlspecialchars($ad['address']); ?></p>
                    <p class="profile-myobject-status"><?php echo htmlspecialchars($ad['status']); ?></p>
                </div>
                 <?php endforeach; ?>
                <?php else: ?>
                    <p class="profile_message">У вас пока нет объявлений</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
$reviews = []; 

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['isAdmin'] == '1') {
        
       $sql = "SELECT 
            reviews.id,
            reviews.realtor_id,
            realtors.fullname AS realtor_name,
            reviews.user_id,
            users.fullname AS user_name,
            reviews.description
        FROM reviews
        LEFT JOIN realtors ON reviews.realtor_id = realtors.id
        LEFT JOIN users ON reviews.user_id = users.id
        WHERE reviews.status_id = 1";
        

        $result = mysqli_query($mysqli, $sql);

        if (!$result) {
            die('Ошибка выполнения запроса: ' . mysqli_error($mysqli));
        }

        while ($row = mysqli_fetch_assoc($result)) {
            $reviews[] = $row;
        }
        ?>
<section id="userOrders" class="userOrders" style="display: none">
     <div class="container_block">
        <div class="announ_block">
            <p class="sup-text">Объявления пользователей</p>
            <div class="ann-view">
                 <?php if (!empty($allAds)): ?>
                    <?php foreach ($allAds as $ad): 
                        
                $images_serialized = $ad['image'];
                
                
                $images = unserialize($images_serialized);
                
                
                if (!empty($images)) {
                    $image = $images[0];
                } else {
                    
                    $image = 'uploads/no-photo/default-img.jpg';
                }?>
                <div class="ann-block">
                    <a href="object_page-admin.php?id=<?php echo $ad['id']; ?>"><img class="profile-myobject-img" src="<?= htmlspecialchars($image) ?>" alt="house" width="220px" height="104"></a> 
                    <p class="profile-myobject-price"><?php echo htmlspecialchars($ad['price']); ?> &#8381;</p>
                    <p class="profile-myobject-region"><?php echo htmlspecialchars($ad['region']); ?></p>
                    <p class="profile-myobject-address"><?php echo htmlspecialchars($ad['address']); ?></p>
                    <div class="view-object">
                    <p class="profile-myobject-from">От: <?php echo htmlspecialchars($ad['fullname']); ?></p>
                    <p class="profile-myobject-stat"><?php echo htmlspecialchars($ad['status']); ?></p>    
                    </div>
                </div>
 <?php endforeach; ?>
                <?php else: ?>
                    <p class="profile_message-obj">Нет объявлений</p>
                <?php endif; ?>
                </div>

        </div>
    </div>
</section>


<section id="addObject" class="addObject" style="display: none">
     <div class="container_block">
        <div class="announ_block">
            <p class="sup-text">Добавить объявление на главную страницу</p>
            <div class="choose_blocks">
                <div class="newbuilds-block">
                <p class="newbuild-add_title">Новостройки</p>
                <p class="newbuild-add_subtitle">По кнопке "Добавить" вы будете перенаправлены на форму добавления рекламного объявления в разделе "Новостройки"</p>
                <a href="ann-builds-admin.php"><button class="newbuild-btn" type="button">Добавить<img class="add_plus" src="img/bx-plus.svg" alt="plus" width="16" height="16"></button></a>
                </div>
                <div class="newbuilds-block">
                <p class="newbuild-add_title">Вторичка</p>
                <p class="newbuild-add_subtitle">По кнопке "Добавить" вы будете перенаправлены на форму добавления рекламного объявления в разделе "Купить квартиру"</p>
                <a href="ann-buy-admin.php"><button class="newbuild-btn" type="button">Добавить<img class="add_plus" src="img/bx-plus.svg" alt="plus" width="16" height="16"></button></a>
                </div>
                <div class="newbuilds-block">
                <p class="newbuild-add_title">Аренда</p>
                <p class="newbuild-add_subtitle">По кнопке "Добавить" вы будете перенаправлены на форму добавления рекламного объявления в разделе "Снять квартиру"</p>
                <a href="ann-rent-admin.php"><button class="newbuild-btn" type="button">Добавить<img class="add_plus" src="img/bx-plus.svg" alt="plus" width="16" height="16"></button></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="addRealtors" class="addRealtors" style="display: none">
     <div class="container_block">
        <div class="announ_block">
            <div class="add-del-realtors">
            <form action="add-realtors_logic.php" method="POST" enctype="multipart/form-data">
            <div class="inputs_block">
            <p class="parse-title">Добавить риелтора</p>
            <input class="fullname-cont" name="fullname" type="text" placeholder="ФИО" required>
            <input class="phone-number-cont" name="phone" type="tel" id="realtor-tel" placeholder="+7(999)999-99-99" required>
            <input class="email-address-cont" type="email" name="email" id="" placeholder="Эл.почта" required>
            <input class="phone-number-cont" name="experience" type="number" placeholder="Стаж работы" required>
            <input class="files_btn" type="file" name="image" accept="image/*" required>
            <button class="add_object_btn" name="addItem" type="submit">Добавить<img class="add_plus" src="img/bx-plus.svg" alt="plus" width="16" height="16"></button>
            </div>
            </form>
            <div class="inputs_block">
            <form action="del-realtors_logic.php" method="POST">
            <div class="inputs_block">
            <p class="parse-title">Удалить риелтора</p>
            <select class="del_slct" name="deltoItem" id="" required>
                <option value="" selected="true" disabled>Выберите риелтора</option>
                <?
                $allRealtors = $mysqli->query("SELECT * FROM `realtors`");
                foreach ($allRealtors as $key => $value){
                    ?>
                    <option value="<?= $value['id'] ?>"><?= $value['fullname'] ?></option>
               <? } ?>
            </select>
            <button class="delet_object_btn" name="delItem" type="submit">Удалить<img class="add_minus" src="img/minus.svg" alt="minus" width="8" height="16"></button>
            </div>
            </form>
            </div>
        </div>
    </div>
</section>

<section id="user_report" class="user_report" style="display: none">
    <div class="container_block">
        <div class="announ_block">
            <p class="sup-text">Отзывы пользователей</p>
            <div class="ann-view">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $review): ?>
                            <div class="ann-block">
                                <p class="profile-myobject-realtor-name"><?= htmlspecialchars($review['realtor_name']) ?></p>
                                <p class="profile-myobject-user"><?= htmlspecialchars($review['user_name']) ?></p>
                                <p class="profile-myobject-text"><?= htmlspecialchars($review['description']) ?></p>
                                <div class="view-object-rep">
                                    <form method="POST" action="update_review.php">
                                        <input type="hidden" name="review_id" value="<?= htmlspecialchars($review['id']) ?>">
                                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($review['user_id']) ?>">
                                        <select name="action" class="profile-myobject-select" required>
                                            <option value="" selected disabled>Выберите действие</option>
                                            <option value="approve">Одобрить</option>
                                            <option value="reject">Отклонить</option>
                                        </select>
                                        <button type="submit" class="btn-link_done">Выполнить</button>    
                                    </form>    
                                </div>
                            </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="review_message">Нет отзывов для отображения</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

                </section>

     <? } 
                        }
                       ?>
<?php
include "components/footer.php";
?>


<script src="js/profile.js"></script>
<script src="js/scroll_profile.js"></script>

<script>
window.onload = function() {
    var message = document.getElementById('success-message-realtor');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none'; 
        }, 3000); 
    }
};

window.onload = function() {
    var message = document.getElementById('success-message-object');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none'; 
        }, 3000); 
    }
};

window.onload = function() {
    var message = document.getElementById('success-message-realtor-del');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none'; 
        }, 3000); 
    }
};

window.onload = function() {
    var message = document.getElementById('notf-rev');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none'; 
        }, 3000); 
    }
};
</script>