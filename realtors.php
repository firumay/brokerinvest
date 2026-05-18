<?php
include "components/header.php";
?>

 <section class="new_builds">
            <div class="container_block-realt">
                        <a href="review.php"><button type="button" class="sent-rev">Отзывы</button></a>
               <p class="sect_title-page">Наши риелторы</p>
                               <div class="realt_block">
                <?
        $allRealtors = $mysqli->query("SELECT * FROM `realtors`");
        foreach ($allRealtors  as $key => $value) { ?>
                    <div class="product_content">
                    <img class="img_sect-realtors" src="uploads/<?= $value['image'] ?>" alt="realtor" width="328" height="328">
                    <p class="price"><?= $value['fullname'] ?></p>
                    <p class="place">Номер телефона: <?= $value['phone'] ?></p>
                    <p class="address">Опыт работы: <?= $value['experience'] ?> лет</p>
                    <p class="address">Эл.почта: <?= $value['email'] ?></p>
                </div>
               <? } ?>   
            </div>
        </section>


<?php
include "components/footer.php";
?>

<style>
    @media (max-width: 480px) {
  .product_content {
    margin-left: -149px;
  }
}
</style>
