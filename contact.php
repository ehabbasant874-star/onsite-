<?php include './inc/header.php'; ?>
<?php include './components/nav.php'; ?>

<div class="container py-5">
    <h2 class="text-center fw-bold mb-4">contact us</h2>
    <p class="text-center mb-5">
        feel free to contact us anytime. we are happy to help you!
    </p>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form class="p-4 shadow rounded bg-white">
                <div class="mb-3">
                    <label class="form-label">your name</label>
                    <input type="text" class="form-control" placeholder="enter your name">
                </div>
                <div class="mb-3">
                    <label class="form-label">email address</label>
                    <input type="email" class="form-control" placeholder="enter your email">
                </div>
                <div class="mb-3">
                    <label class="form-label">message</label>
                    <textarea class="form-control" rows="4" placeholder="write your message"></textarea>
                </div>
                <button class="btn btn-primary w-100">send message</button>
            </form>
        </div>
    </div>

    <div class="text-center mt-5">
        <h5>follow us</h5>
        <a href="#" class="me-3">facebook</a>
        <a href="#" class="me-3">instagram</a>
        <a href="#" class="me-3">twitter</a>
        <a href="#">youtube</a>
    </div>
</div>

<?php include './inc/footer.php'; ?>

