<?php
include "components/header.php";


$announcements_sql = "SELECT * FROM announcements WHERE status_id = 2 AND typeAD='Продажа'";
$announcements_result = $mysqli->query($announcements_sql);


$buyad_sql = "SELECT * FROM buyad";
$buyad_result = $mysqli->query($buyad_sql);
?>

<main>
              <section class="new_builds">
            <div class="container">
                <form action="search.php" method="GET" style="display:flex;">
                <div class="filter-up_block">
                <select class="rooms_filter-page" name="propType" id="">
                            <option value="Продажа">Купить</option>
                            <option value="Новостройка">Новостройки</option>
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
                <p class="sect_title-page">Купить квартиру в Омске</p>
                <div class="product_block-page">
                  <?php if ($buyad_result && $buyad_result->num_rows > 0): ?>
                <?php while($row = $buyad_result->fetch_assoc()): ?>
                    
                
                    <div class="product_content">
                        <?php
                
                $images_serialized = $row['image'];
                $images_array = unserialize($images_serialized);
                
                
                if (is_array($images_array) && !empty($images_array)) {
                    
                    $first_image = htmlspecialchars($images_array[0]);
                } else {
                    
                    $first_image = 'img/no-image.png';
                }
                ?>
                    <a href="object_page.php?type=buyad&id=<?= $row['id'] ?>"><img class="img_sect" src="<?= $first_image ?>" alt="apart" width="310px" height="192px"></a>
                    <p class="price"><?php echo htmlspecialchars($row['price']); ?> &#8381;</p>
                    <p class="place"><?php echo htmlspecialchars($row['roominess']); ?> <?php echo htmlspecialchars($row['square']); ?>м<sup>2</sup></p>
                    <p class="address"><?php echo htmlspecialchars($row['address']); ?> / <?php echo htmlspecialchars($row['region']); ?></p>
                </div>
                <?php endwhile; ?>
            <?php endif; ?>
                 <?php if ($announcements_result && $announcements_result->num_rows > 0): ?>
                <?php while($row = $announcements_result->fetch_assoc()): ?>
                <div class="product_block-page">
                    <div class="product_content">
                          <?php
                
                $images_serialized = $row['image'];
                $images_array = unserialize($images_serialized);
                
                
                if (is_array($images_array) && !empty($images_array)) {
                    
                    $first_image = htmlspecialchars($images_array[0]);
                } else {
                    
                    $first_image = 'img/no-image.png';
                }
                ?>
                    <a href="object_page.php?type=announcement&id=<?= $row['id'] ?>"><img class="img_sect" src="<?= $first_image ?>" alt="apart" width="310px" height="192px"></a>
                    <p class="price"><?php echo htmlspecialchars($row['price']); ?> &#8381;</p>
                    <p class="place"><?php echo htmlspecialchars($row['roominess']); ?> <?php echo htmlspecialchars($row['square']); ?>м<sup>2</sup></p>
                    <p class="address"><?php echo htmlspecialchars($row['address']); ?> / <?php echo htmlspecialchars($row['region']); ?></p>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                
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