<?php include './inc/header.php'; ?>
<?php include './components/nav.php'; ?>
<?php include './inc/data.php'; ?>


<div class="text-center py-5" style="background-color:#d8c7ff;">
    <h1 class="fw-bold">welcome to our school library</h1>
    <p class="lead">read • learn • grow</p>
</div>


<div id="carouselExample" class="carousel slide w-75 mx-auto my-4">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./img/1.webp" class="d-block w-100" alt="Library Image 1">
    </div>
    <div class="carousel-item">
      <img src="./img/2.jpeg" class="d-block w-100" alt="Library Image 2">
    </div>
    <div class="carousel-item">
      <img src="./img/3.jpeg" class="d-block w-100" alt="Library Image 3">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>


<div class="container py-5">
    <h2 class="text-center mb-4">our books</h2>
    <div class="row g-4">
        <?php foreach ($books as $index => $book): ?>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="img/<?php echo $book['image']; ?>" class="card-img-top" alt="<?php echo $book['title']; ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $book['title']; ?></h5>
                        <p class="card-text"><?php echo $book['description']; ?></p>
                        <a href="details.php?id=<?php echo $index; ?>" class="btn btn-primary">details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include './inc/footer.php'; ?>


