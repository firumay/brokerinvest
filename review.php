<?php
include "components/header.php";

$reviewsResult = $mysqli->query("SELECT * FROM `reviews`");
$reviews = [];
if ($reviewsResult) {
    while ($row = $reviewsResult->fetch_assoc()) {
        $reviews[] = $row;
    }
}


$reviewsResult = $mysqli->query("SELECT * FROM `reviews` WHERE status_id = 2");
$reviews = [];
if ($reviewsResult) {
    while ($row = $reviewsResult->fetch_assoc()) {
        $reviews[] = $row;
    }
}
?>

<?php if (isset($_SESSION['review-add'])): ?>
<div  id="success-message-review" class="notification-review">
    <div class="message-text-review">
        <?php echo $_SESSION['review-add']; ?>
    </div>
</div>
<?php unset($_SESSION['review-add']); endif; ?>

<?php if (isset($_SESSION['review_del'])): ?>
<div  id="success-message-review-del" class="notification-review-del">
    <div class="message-text-review-del">
        <?php echo $_SESSION['review_del']; ?>
    </div>
</div>
<?php unset($_SESSION['review_del']); endif; ?>

 <section class="new_builds">
            <div class="container">
                <div class="review_inpts">
                    <form action="rev_logic.php" method="POST">
                    <div class="content-inputs">
                    <select class="rel_choose" name="realtor" id="" required>
                        <option value="" selected="true" disabled>Выберите риелтора</option>
                        <?
                $allRealtors = $mysqli->query("SELECT * FROM `realtors`");
                foreach ($allRealtors as $key => $value){
                    ?>
                    <option value="<?= $value['id'] ?>"><?= $value['fullname'] ?></option>
               <? } ?>
                    </select>
                    <? if (!isset($_SESSION['user'])) { ?>
                    <textarea class="rel_area-rej" name="" placeholder="" id="" disabled required></textarea>
                    </div>
                    
                    <a href="login.php"><button class="submit-view-rej" type="button">Войдите чтобы написать отзыв<img class="user_svg" src="img/user.svg" alt="user" width="16" height="16"></button></a>   
                 <? } else { ?>
                    <textarea class="rel_area" name="description" placeholder="Напишите свой отзыв" id="textarea" required></textarea>
                 </div>
                    <button class="submit-view" type="submit">Отправить<img class="arrow_start" src="img/bx-right-arrow-start.svg" alt="arrow" width="16" height="16"></button>
                     <? } ?>
                    </div>
                </form>
            </div>
        </section>

        <section>
            <div class="container_rev">
                <div class="data-rev_blocks">
                    <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="reviews_blocks">
                        <?php
                       
                         $realtorId = (int)$review['realtor_id'];

                         $stmtRealtor = $mysqli->prepare("SELECT fullname, image FROM `realtors` WHERE id = ?");
    if ($stmtRealtor) {
        $stmtRealtor->bind_param("i", $realtorId);
        $stmtRealtor->execute();
        $resRealtor = $stmtRealtor->get_result();

        if ($resRealtor && $resRealtor->num_rows > 0) {
            $realtorData = $resRealtor->fetch_assoc();
            $fullName = htmlspecialchars($realtorData['fullname']);

            
            if (!empty($realtorData['image'])) {
                $photoPath = 'uploads/' . htmlspecialchars($realtorData['image']);
            } else {
                
                $photoPath = 'uploads/no-photo/default-img.jpg';
            }
        } else {
            
            $fullName = "Риелтор не найден";
            $photoPath = "uploads/no-photo/default-img.jpg";
        }
        $stmtRealtor->close();
    } else {
        
        $fullName = "Риелтор не найден";
        $photoPath = "uploads/no-photo/default-img.jpg";
    }

                          
                        if (isset($review['user_id'])) {
                            $userId = (int)$review['user_id'];
                            
                            $stmtUser = $mysqli->prepare("SELECT fullname FROM users WHERE id = ?");
                            if ($stmtUser) {
                                $stmtUser->bind_param("i", $userId);
                                $stmtUser->execute();
                                $resUser = $stmtUser->get_result();

                                if ($resUser && $resUser->num_rows > 0) {
                                    $userData = $resUser->fetch_assoc();
                                    $userName = htmlspecialchars($userData['fullname']);
                                } else {
                                    
                                    $userName = "Пользователь удален";
                                }
                                $stmtUser->close();
                            } else {
                                
                                $userName = "Пользователь удален";
                            }
                        } else {
                            
                            $userName = "Аноним";
                        }
                        ?>
                        <div class="img-realtor-name">
                        <img class="image-face" src="<?= $photoPath ?>" alt="realtor" width="42" height="42">
                        <div class="img-realtor__user">
                        <p class="realtor-data_name"><?= $fullName ?></p>
                        <p class="user-data_name"><?= $userName ?></p>
                        </div>
                        </div>
                    <p class="user-data_rev"><?= htmlspecialchars($review['description']) ?></p>
                    <?                  
                        if(isset($_SESSION['user'])){
                            if($_SESSION['user']['isAdmin'] == '1'){?>
                        <div class="del-rev">
                            <form action="del-rev_logic.php" method="post">
                                <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                        <button type="submit" class="del-rev-btn">Удалить</button>
                        </form>
                    </div>
                     <? }
                        }
                       ?>
                    </div>
                     <?php endforeach; ?>
            <?php else: ?>
                <p class="rev-non">Отзывов пока нет</p>
            <?php endif; ?>
                </div>
            </div>
        </section>


    <?php
    include "components/footer.php";
    ?>

<script>

    window.onload = function() {
    var message = document.getElementById('success-message-review');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none'; 
        }, 3000); 
    }
};

window.onload = function() {
    var message = document.getElementById('success-message-review-del');
    if (message) {
        setTimeout(function() {
            message.style.display = 'none'; 
        }, 3000); 
    }
};

</script>

<script>
    const inputLoc = document.getElementById('textarea');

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