<?php include './inc/header.php'; ?>
<?php include './components/nav.php'; ?>
<?php include './inc/data.php'; ?>

<?php
$id = $_GET['id'];
$book = $books[$id];
?>

<div class="container py-5">
    <div class="row align-items-center">

   
        <div class="col-md-6">
            <img src="img/<?php echo $book['image']; ?>" class="img-fluid rounded shadow" alt="<?php echo $book['title']; ?>">
        </div>

      
        <div class="col-md-6">
            <h2 class="fw-bold"><?php echo $book['title']; ?></h2>
            <p class="mt-3"><?php echo $book['description']; ?></p>

            <a href="index.php" class="btn btn-primary mt-3">back to home</a>
        </div>
    </div>
</div>

<?php include './inc/footer.php'; ?>

