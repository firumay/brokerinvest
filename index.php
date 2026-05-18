<?php

include "components/header.php";

?>
<?php if (isset($_SESSION['del_success'])): ?>
<div  id="success-message-del" class="notification-del">
    <div class="message-text-del">
        <?php echo $_SESSION['del_success']; ?>
    </div>
</div>
<?php unset($_SESSION['del_success']); endif; ?>

<?php if (isset($_SESSION['del-new_success'])): ?>
<div  id="success-message-del" class="notification-del">
    <div class="message-text-del">
        <?php echo $_SESSION['del-new_success']; ?>
    </div>
</div>
<?php unset($_SESSION['del_success']); endif; ?>

<?php if (isset($_SESSION['del-buy_success'])): ?>
<div  id="success-message-del" class="notification-del">
    <div class="message-text-del">
        <?php echo $_SESSION['del-buy_success']; ?>
    </div>
</div>
<?php unset($_SESSION['del-buy_success']); endif; ?>

        <main>
            <div class="container">
                <div class="main_block">
                    <div class="main_content">
                    <p class="main_title">Недвижимость в Омске</p>
                    <form class="filter_form" action="search.php" method="GET">
                        <div class="filters_block">
                        <select class="propType" name="propType" id="">
                            <option value="Новостройка">Новостройки</option>
                            <option value="Продажа">Купить</option>
                            <option value="Аренда">Снять</option>
                        </select>
                        <select class="rooms_filter" name="roominess" id="">
                            <option value="" selected="true" disabled>Комнатность</option>
                            <option value="Студия">Студия</option>
                            <option value="1-комн.">1-комн.</option>
                            <option value="2-комн.">2-комн.</option>
                            <option value="3-комн.">3-комн.</option>
                            <option value="4-комн.">4-комн.</option>
                        </select>
                        <input class="price_inpt_filter" name="price" type="text" placeholder="Цена до, &#8381;" id="sum"  maxlength="12">
                        <select class="district_filter" name="region" id="">
                            <option value="" selected="true" disabled>Районы</option>
                            <option value="">Все районы</option> 
                            <option value="Кировский">Кировский округ</option>
                            <option value="Ленинский">Ленинский округ</option>
                            <option value="Октябрьский">Октябрьский округ</option>
                            <option value="Советский">Советский округ</option>
                            <option value="Центральный">Центральный округ</option>
                        </select>
                        <input class="address_filter" id="location" name="address" type="text" placeholder="Адрес, район, улица, ЖК">
                        <button class="filters_btn" type="submit">Показать</button>
                        </div>
                    </form>
                    <a href="new_builds.php"><div class="fast_link-block">
                        <div class="fast_link-img">
                        <img src="img/new_build.png" alt="new_build">
                        <div class="fast-text_block">
                        <p class="fast_link-text">Новостройки </p>
                        <img class="link-arrow" src="img/bxs-right-arrow.svg" alt="arrow" width="30" height="18">
                        </div>
                        </div></a>
                        <a href="buy.php"><div class="fast_link-img-sec">
                        <img src="img/buy.png" alt="buy">
                        <div class="fast-text_block">
                        <p class="fast_link-text">Купить </p>
                        <img class="link-arrow" src="img/bxs-right-arrow.svg" alt="arrow" width="30" height="18">
                        </div>
                        </div></a>
                        <a href="rent.php"><div class="fast_link-img-third">
                        <img src="img/rent.png" alt="rent">
                        <div class="fast-text_block">
                        <p class="fast_link-text">Снять </p>
                        <img class="link-arrow" src="img/bxs-right-arrow.svg" alt="arrow" width="30" height="18">
                        </div>
                        </div></a>
                    </div>
                    </div>
                </div>
            </div>
        </main>

      <section class="new_builds">
    <div class="container">
        <a href="new_builds.php"><p class="sect_title-build">Новостройки<img class="arrow" src="img/arrow_right.svg" alt="arrow"></p></a>
        
        <?php
        $allBuilds = $mysqli->query("SELECT * FROM `newbuildsad`");
        if ($allBuilds->num_rows === 0): ?>
            <p class="obj-non">Объявлений нет</p>
        <?php else: ?>
            
            <div class="builds-slider">
                <?php foreach ($allBuilds as $value):
                    $images_serialized = $value['image'];
                    $images = unserialize($images_serialized);
                    if (!empty($images)) {
                        $image = $images[0];
                    } else {
                        $image = 'uploads/no-photo/default-img.jpg';
                    }
                    ?>
                    <div class="product_block">
                        <div class="product_content">
                            <a href="object_page-newbuild.php?id=<?= htmlspecialchars($value['id']) ?>">
                                <img class="img_sect" src="<?= htmlspecialchars($image) ?>" alt="" width="310px" height="192px">
                            </a>
                            <p class="price"><?= htmlspecialchars($value['price']) ?> &#8381;</p>
                            <p class="place"><?= htmlspecialchars($value['roominess']) ?> <?= htmlspecialchars($value['square']) ?>м<sup>2</sup></p>
                            <p class="address"><?= htmlspecialchars($value['address']) ?> / <?= htmlspecialchars($value['region']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

  <section class="buy">
    <div class="container">
        <a href="buy.php"><p class="sect_title">Купить квартиру<img class="arrow" src="img/arrow_right.svg" alt="arrow"></p></a>
        
        <?php
        $allBuy = $mysqli->query("SELECT * FROM `buyad`");
        if ($allBuy->num_rows === 0): ?>
            <p class="obj-non">Объявлений нет</p>
        <?php else: ?>
            
            <div class="buy-slider">
                <?php foreach ($allBuy as $value):
                    
                    $images_serialized = $value['image'];
                    
                    $images = unserialize($images_serialized);
                    
                    if (!empty($images)) {
                        $image = $images[0];
                    } else {
                        
                        $image = 'uploads/no-photo/default-img.jpg';
                    }
                    ?>
                    <div class="product_block">
                        <div class="product_content">
                            <a href="object_page.php?type=buyad&id=<?= $value['id'] ?>">
                                <img class="img_sect" src="<?= htmlspecialchars($image) ?>" alt="apart" width="310px" height="192px">
                            </a>
                            <p class="price"><?= htmlspecialchars($value['price']) ?> &#8381;</p>
                            <p class="place"><?= htmlspecialchars($value['roominess']) ?> <?= htmlspecialchars($value['square']) ?>м<sup>2</sup></p>
                            <p class="address"><?= htmlspecialchars($value['address']) ?> / <?= htmlspecialchars($value['region']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div> 
        <?php endif; ?>
    </div>
</section>

      <section class="rent">
    <div class="container">
        <a href="rent.php"><p class="sect_title">Снять квартиру<img class="arrow" src="img/arrow_right.svg" alt="arrow"></p></a>
        
        <?php
        
        $allRents = $mysqli->query("SELECT * FROM `rentad`");
        
        
        if ($allRents->num_rows === 0): ?>
            <p class="obj-non">Объявлений нет</p>
        <?php else: ?>
            
            <div class="rent-slider">
                <?php foreach ($allRents as $value): 
                    
                    $images_serialized = $value['image'];
                    
                    
                    $images = unserialize($images_serialized);
                    
                    
                    if (!empty($images)) {
                        $image = $images[0];
                    } else {
                        
                        $image = 'uploads/no-photo/default-img.jpg';
                    }
                    ?>
                    <div class="product_block">
                        <div class="product_content">
                            <a href="object_page-rent.php?type=rentad&id=<?= $value['id'] ?>"><img class="img_sect" src="<?= htmlspecialchars($image) ?>" alt="rent" width="310px" height="192px"></a>
                            <p class="price"><?= htmlspecialchars($value['price']) ?> &#8381;</p>
                            <p class="place"><?= htmlspecialchars($value['roominess']) ?> <?= htmlspecialchars($value['square']) ?>м<sup>2</sup></p>
                            <p class="address"><?= htmlspecialchars($value['address']) ?> / <?= htmlspecialchars($value['region']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div> 
        <?php endif; ?>
    </div>
</section>
<?php

include "components/footer.php";

?>

<script src="js/calc_price.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="js/object_slider.js"></script>

<script>
    const inputLoc = document.getElementById('location');

if (inputLoc) {
  inputLoc.addEventListener('input', function() {
    
    this.value = this.value.replace(/(--|\/\*|['";\*])/g, '');

    
    const dangerousKeywords = [
      'SELECT', 'INSERT', 'UPDATE', 'DELETE', 'DROP', 'UNION', 'WHERE', 'OR', 'AND'
    ];

    
    dangerousKeywords.forEach(function(keyword) {
      const regex = new RegExp('\\b' + keyword + '\\b', 'gi');
      this.value = this.value.replace(regex, '');
    }.bind(this));
  });
}
</script>
