<?php
include "components/header.php";


$conditions_ann = ["status_id=2"];
$params_ann = [];
$types_ann = "";


$conditions_buyad = [];
$params_buyad = [];
$types_buyad = "";

$conditions_rentad = [];
$params_rentad = [];
$types_rentad= "";

$conditions_newbuild = [];
$params_newbuild = [];
$types_newbuild= "";


$propType = $_GET["propType"] ?? '';
$roominess = $_GET["roominess"] ?? '';
$region = $_GET["region"] ?? '';
$price = $_GET["price"] ?? '';
$address = $_GET["address"] ?? '';




if ($propType !== '' && $propType !== 'Все') {
    $conditions_ann[] = "typeAD=?";
    $params_ann[] = $propType;
    $types_ann .= "s";
}

if ($roominess !== '' && $roominess !== 'Все') {
    $conditions_ann[] = "roominess LIKE ?";
    $params_ann[] = "%" . trim($roominess) . "%";
    $types_ann .= "s";
}

if ($region !== '' && $region !== 'Все районы') {
    $conditions_ann[] = "region=?";
    $params_ann[] = $region;
    $types_ann .= "s";
}


if ($price !== '' && is_numeric($price)) {
    $conditions_ann[] = "price <= ?";
    $params_ann[] = intval($price);
    $types_ann .= "i";
}


if ($address !== '') {
    $conditions_ann[] = "address LIKE ?";
    $params_ann[] = "%" . trim($address) . "%";
    $types_ann .= "s";
}


$sql_announcements = "SELECT * FROM announcements WHERE " . implode(" AND ", $conditions_ann);




if ($propType !== '' && $propType !== 'Все') {
    $conditions_buyad[] = "typeAD=?";
    $params_buyad[] = $propType;
    $types_buyad .= "s";
}

if ($roominess !== '' && $roominess !== 'Все') {
    $conditions_buyad[] = "roominess LIKE ?";
    $params_buyad[] = "%" . trim($roominess) . "%";
    $types_buyad .= "s";
}

if ($region !== '' && $region !== 'Все районы') {
    $conditions_buyad[] = "region=?";
    $params_buyad[] = $region;
    $types_buyad .= "s";
}


if ($price !== '' && is_numeric($price)) {
    $conditions_buyad[] = "price <= ?";
    $params_buyad[] = intval($price);
    $types_buyad .= "i";
}


if ($address !== '') {
    $conditions_buyad[] = "address LIKE ?";
    $params_buyad[] = "%" . trim($address) . "%";
    $types_buyad .= "s";
}


$sql_buyad_base= "SELECT * FROM buyad";

$sql_buyad_full= !empty($conditions_buyad) ? 
                  "$sql_buyad_base WHERE ".implode(" AND ",$conditions_buyad) : 
                  "$sql_buyad_base";


               

                  


if ($propType !== '' && $propType !== 'Все') {
    $conditions_newbuild[] = "typeAD=?";
    $params_newbuild[] = $propType;
    $types_newbuild .= "s";
}

if ($roominess !== '' && $roominess !== 'Все') {
    $conditions_newbuild[] = "roominess LIKE ?";
    $params_newbuild[] = "%" . trim($roominess) . "%";
    $types_newbuild .= "s";
}

if ($region !== '' && $region !== 'Все районы') {
    $conditions_newbuild[] = "region=?";
    $params_newbuild[] = $region;
    $types_newbuild .= "s";
}


if ($price !== '' && is_numeric($price)) {
    $conditions_newbuild[] = "price <= ?";
    $params_newbuild[] = intval($price);
    $types_newbuild .= "i";
}


if ($address !== '') {
    $conditions_newbuild[] = "address LIKE ?";
    $params_newbuild[] = "%" . trim($address) . "%";
    $types_newbuild .= "s";
}


$sql_newbuild_base= "SELECT * FROM newbuildsad";

$sql_newbuild_full= !empty($conditions_newbuild) ? 
                  "$sql_newbuild_base WHERE ".implode(" AND ",$conditions_newbuild) : 
                  "$sql_newbuild_base";


                


if ($propType !== '' && $propType !== 'Все') {
    $conditions_rentad[] = "typeAD=?";
    $params_rentad[] = $propType;
    $types_rentad .= "s";
}

if ($roominess !== '' && $roominess !== 'Все') {
    $conditions_rentad[] = "roominess LIKE ?";
    $params_rentad[] = "%" . trim($roominess) . "%";
    $types_rentad .= "s";
}

if ($region !== '' && $region !== 'Все районы') {
    $conditions_rentad[] = "region=?";
    $params_rentad[] = $region;
    $types_rentad .= "s";
}


if ($price !== '' && is_numeric($price)) {
    $conditions_rentad[] = "price <= ?";
    $params_rentad[] = intval($price);
    $types_rentad .= "i";
}


if ($address !== '') {
    $conditions_rentad[] = "address LIKE ?";
    $params_rentad[] = "%" . trim($address) . "%";
    $types_rentad .= "s";
}


$sql_rentad_base= "SELECT * FROM rentad";

$sql_rentad_full= !empty($conditions_rentad) ? 
                  "$sql_rentad_base WHERE ".implode(" AND ",$conditions_rentad) : 
                  "$sql_rentad_base";




$results=[];

if ($stmt_ann= mysqli_prepare($mysqli, $sql_announcements)) {
    if (!empty($params_ann)) {
        mysqli_stmt_bind_param($stmt_ann, $types_ann, ...$params_ann);
    }
    
    mysqli_stmt_execute($stmt_ann);
    
    if ($res= mysqli_stmt_get_result($stmt_ann)) {
        while ($row= mysqli_fetch_assoc($res)) {
            
            $results[]=['type'=>'announcement', 'data'=>$row];
        }
        mysqli_free_result($res);
    }
    
   mysqli_stmt_close($stmt_ann);
}

// Buy ad
if ($stmt_buy= mysqli_prepare($mysqli, "$sql_buyad_full")) {
    if (!empty($params_buyad)) {
        mysqli_stmt_bind_param($stmt_buy, $types_buyad, ...$params_buyad);
    }
    
    mysqli_stmt_execute($stmt_buy);
    
    if ($res= mysqli_stmt_get_result($stmt_buy)) {
        while ($row= mysqli_fetch_assoc($res)) {
            
            $results[]=['type'=>'buyad', 'data'=>$row];
        }
        mysqli_free_result($res);
    }
   mysqli_stmt_close($stmt_buy);
}

if ($stmt_buy= mysqli_prepare($mysqli, "$sql_newbuild_full")) {
    if (!empty($params_newbuild)) {
        mysqli_stmt_bind_param($stmt_buy, $types_newbuild, ...$params_newbuild);
    }
    
    mysqli_stmt_execute($stmt_buy);
    
    if ($res= mysqli_stmt_get_result($stmt_buy)) {
        while ($row= mysqli_fetch_assoc($res)) {
            
            $results[]=['type'=>'newbuild', 'data'=>$row];
        }
        mysqli_free_result($res);
    }
   mysqli_stmt_close($stmt_buy);
}

if ($stmt_buy= mysqli_prepare($mysqli, "$sql_rentad_full")) {
    if (!empty($params_rentad)) {
        mysqli_stmt_bind_param($stmt_buy, $types_rentad, ...$params_rentad);
    }
    
    mysqli_stmt_execute($stmt_buy);
    
    if ($res= mysqli_stmt_get_result($stmt_buy)) {
        while ($row= mysqli_fetch_assoc($res)) {
            
            $results[]=['type'=>'rentad', 'data'=>$row];
        }
        mysqli_free_result($res);
    }
   mysqli_stmt_close($stmt_buy);
}

?>

<main>
              <section class="new_builds">
            <div class="container">
                <form action="" method="GET" style="display:flex;">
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
                        <input class="address_filter-page" id="location" name="address" type="text" placeholder="Адрес, район, улица, ЖК">
                        <button class="filters_btn-page" type="submit">Показать</button>
                </div>
                        </form>
               
                 
<?php if (!empty($results)): ?>
    <p class="sect_title-page">По вашему запросу найдено: <?= count($results) ?> объявлений</p>
<?php else: ?>
    <p class="sect_title-page">По вашему запросу найдено: 0 объявлений</p>
<?php endif; ?>

<div class="product_block-page">
  <?php
  
  if (!empty($results)): ?>
    <?php foreach ($results as $item): ?>
      <?php if ($item['type'] === 'announcement'): ?>
        <?php 
          $ad = $item['data'];
        ?>
        <div class="product_content">
          <?php
              
              $images_serialized = $ad['image'];
              $images_array = unserialize($images_serialized);
              
              
              if (is_array($images_array) && !empty($images_array)) {
                  
                  $first_image = htmlspecialchars($images_array[0]);
              } else {
                  
                  $first_image = 'img/no-image.png';
              }
              ?>
          <a href="object_page.php?type=announcement&id=<?= $ad['id'] ?>"><img class='img_sect' src='<?= $first_image ?>' alt='apart' width='310px' height='192px'></a>
          <p class='price'><?= htmlspecialchars($ad['price']) ?> &#8381;</p>
          <p class='place'><?= htmlspecialchars($ad['roominess']) ?> <?= htmlspecialchars($ad['square']) ?>м<sup>2</sup></p>
          <p class='address'><?= htmlspecialchars($ad['address']) ?> / <?= htmlspecialchars($ad['region']) ?></p>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php else: ?>

  <?php endif; ?>
</div>

<div class="product_block-page">
  <?php
  
  if (!empty($results)): ?>
    <?php foreach ($results as $item): ?>
      <?php if ($item['type'] === 'buyad'): ?>
        <?php 
          $ad = $item['data'];
        ?>
        <div class="product_content">
          <?php
              
              $images_serialized = $ad['image'];
              $images_array = unserialize($images_serialized);
              
              
              if (is_array($images_array) && !empty($images_array)) {
                  
                  $first_image = htmlspecialchars($images_array[0]);
              } else {
                  
                  $first_image = 'img/no-image.png';
              }
              ?>
          <a href="object_page.php?type=buyad&id=<?= $ad['id'] ?>"><img class='img_sect' src='<?= $first_image ?>' alt='apart' width='310px' height='192px'></a>
          <p class='price'><?= htmlspecialchars($ad['price']) ?> &#8381;</p>
          <p class='place'><?= htmlspecialchars($ad['roominess']) ?> <?= htmlspecialchars($ad['square']) ?>м<sup>2</sup></p>
          <p class='address'><?= htmlspecialchars($ad['address']) ?> / <?= htmlspecialchars($ad['region']) ?></p>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php else: ?>
  <?php endif; ?>
</div>

<div class="product_block-page">
  <?php
  
  if (!empty($results)): ?>
    <?php foreach ($results as $item): ?>
      <?php if ($item['type'] === 'newbuild'): ?>
        <?php 
          $ad = $item['data'];
        ?>
        <div class="product_content">
          <?php
              
              $images_serialized = $ad['image'];
              $images_array = unserialize($images_serialized);
              
              
              if (is_array($images_array) && !empty($images_array)) {
                  
                  $first_image = htmlspecialchars($images_array[0]);
              } else {
                  
                  $first_image = 'img/no-image.png';
              }
              ?>
          <a href="object_page-newbuild.php?id=<?= htmlspecialchars($ad['id']) ?>"><img class='img_sect' src='<?= $first_image ?>' alt='apart' width='310px' height='192px'></a>
          <p class='price'><?= htmlspecialchars($ad['price']) ?> &#8381;</p>
          <p class='place'><?= htmlspecialchars($ad['roominess']) ?> <?= htmlspecialchars($ad['square']) ?>м<sup>2</sup></p>
          <p class='address'><?= htmlspecialchars($ad['address']) ?> / <?= htmlspecialchars($ad['region']) ?></p>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php else: ?>
  <?php endif; ?>
</div>


<div class="product_block-page">
  <?php
  
  if (!empty($results)): ?>
    <?php foreach ($results as $item): ?>
      <?php if ($item['type'] === 'rentad'): ?>
        <?php 
          $ad = $item['data'];
        ?>
        <div class="product_content">
          <?php
              
              $images_serialized = $ad['image'];
              $images_array = unserialize($images_serialized);
              
              
              if (is_array($images_array) && !empty($images_array)) {
                  // Берем первое изображение
                  $first_image = htmlspecialchars($images_array[0]);
              } else {
                  
                  $first_image = 'img/no-image.png';
              }
              ?>
          <a href="object_page-newbuild.php?id=<?= htmlspecialchars($ad['id']) ?>"><img class='img_sect' src='<?= $first_image ?>' alt='apart' width='310px' height='192px'></a>
          <p class='price'><?= htmlspecialchars($ad['price']) ?> &#8381;</p>
          <p class='place'><?= htmlspecialchars($ad['roominess']) ?> <?= htmlspecialchars($ad['square']) ?>м<sup>2</sup></p>
          <p class='address'><?= htmlspecialchars($ad['address']) ?> / <?= htmlspecialchars($ad['region']) ?></p>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="no-result">Нет результатов по вашему запросу</p>
  <?php endif; ?>
</div>


<?php
include "components/footer.php";
?>

<style>
  @media (max-width: 480px) {
  .product_content {
    margin-left: -193px;
  }
  .footer{
      margin-left: -180px;
  }
}
</style>

<script src="js/calc_price.js"></script>
<script src="js/appearance.js"></script>
<script src="js/scroll.js"></script>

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