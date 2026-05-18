<?php
include "components/header.php";
?>

<main>
              <section class="new_builds">
            <div class="container">
               <form action="search.php" method="GET" style="display:flex;">
                <div class="filter-up_block">
                <select class="rooms_filter-page" name="propType" id="">
                            <option value="Новостройка">Новостройки</option>
                            <option value="Продажа">Купить</option>
                            <option value="Аренда">Снять</option>
                        </select>
                 <select class="rooms_filter-page" name="roominess" id="">
                            <option value="" selected="true" disabled>Комнатность</option>
                            <option value="Студия">Студия</option>
                            <option value="1-комн.">1-комн.</option>
                            <option value="2-комн.">2-комн.</option>
                            <option value="3-комн.">3-комн.</option>
                            <option value="4-комн.">4-комн.</option>
                        </select>
                        <input class="price_inpt_filter-page" name="price" type="text" placeholder="Цена до, &#8381;" id="sum"  maxlength="12">
                        <select class="district_filter-page" name="region" id="">
                            <option value="" selected="true" disabled>Районы</option>
                            <option value="Кировский">Кировский округ</option>
                            <option value="Ленинский">Ленинский округ</option>
                            <option value="Октябрьский">Октябрьский округ</option>
                            <option value="Советский">Советский округ</option>
                            <option value="Центральный">Центральный округ</option>
                        </select>
                        <input class="address_filter-page" name="address" type="text" placeholder="Адрес, район, улица, ЖК">
                        <button class="filters_btn-page" type="submit">Показать</button>
                </div>
                        </form>
                <p class="sect_title-page">Новостройки (ЖК) от застройщика в Омске</p>
                <div class="product_block-page">
                <?php
        
        $allRents = $mysqli->query("SELECT * FROM `newbuildsad`");
        
        
        if ($allRents->num_rows === 0): ?>
            <p class="obj-non">Объявлений нет</p>
        <?php else: ?>
            <?php foreach ($allRents as $value): 
                
                $images_serialized = $value['image'];
                
                
                $images = unserialize($images_serialized);
                
                
                if (!empty($images)) {
                    $image = $images[0];
                } else {
                   
                    $image = 'uploads/no-photo/default-img.jpg';
                }
                ?>
                
                    <div class="product_content">
                    <a href="object_page-newbuild.php?id=<?= $value['id'] ?>"><img class="img_sect" src="<?= htmlspecialchars($image) ?>" alt="apart" width="310px" height="192px"></a>
                    <p class="price"><?= htmlspecialchars($value['price']) ?> &#8381;</p>
                    <p class="place"><?= htmlspecialchars($value['roominess']) ?> <?= htmlspecialchars($value['square']) ?>м<sup>2</sup></p>
                    <p class="address"><?= htmlspecialchars($value['address']) ?> / <?= htmlspecialchars($value['region']) ?></p>
                </div>
                <?php endforeach; ?>
        <?php endif; ?>
</div>
                </div>
            </div>
        </section>
</main>

<?php
include "components/footer.php";
?>

<style>
    @media (max-width: 480px) {
  .product_content {
    margin-left: -202px;
  }
}
</style>

<script src="js/calc_price.js"></script>
<script src="js/appearance.js"></script>
<script src="js/scroll.js"></script>