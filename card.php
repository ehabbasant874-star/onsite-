<?php

function renderCardWithLink($index, $title, $image, $description) {
    $titleEsc = htmlspecialchars($title, ENT_QUOTES);
    $descEsc = htmlspecialchars($description, ENT_QUOTES);
    $imgEsc = htmlspecialchars($image, ENT_QUOTES);

    echo "
    <div class='col-sm-6 col-md-4'>
      <div class='card h-100 shadow-sm'>
        <img src='img/{$imgEsc}' class='card-img-top' alt='{$titleEsc}'>
        <div class='card-body d-flex flex-column'>
          <h5 class='card-title text-center'>{$titleEsc}</h5>
          <p class='card-text text-muted' style='flex:1'>{$descEsc}</p>
          <a href='details.php?id={$index}' class='btn btn-primary mt-2'>Read more</a>
        </div>
      </div>
    </div>";
}
?>
