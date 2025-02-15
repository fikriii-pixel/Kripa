<!--================Blog Area =================-->
<section class="blog_area section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-8 col-lg-12 mb-5 mb-lg-0">
                <div class="blog_left_sidebar">
                    <!-- Artikel Blog -->
                    <?php

                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_artikel");
                    while ($blog = mysqli_fetch_array($sql)) {



                    ?>
                    <article class="blog_item">
                        <div class="blog_item_img">
                            <img class="card-img rounded-0" src="image/artikel/<?= $blog["thumbnail"] ?>" alt="">
                            <a href="#" class="blog_item_date">
                                <h3><?= date("d", strtotime($blog["created_at"])) ?></h3>
                                <p><?= date("M Y", strtotime($blog["created_at"])) ?></p>
                            </a>
                        </div>
                        <div class="blog_details">
                            <a class="d-inline-block" href="?page=artikel&id=<?= $blog["id_artikel"] ?>">
                                <h2><?= strtoupper($blog["judul"]) ?></h2>
                            </a>
                            <ul class="blog-info-link">
                                <li><a href="?page=kontak"><i class="fa fa-building"></i>Kripa</a></li>
                            </ul>
                        </div>
                    </article>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!--================Blog Area =================-->

<!-- CSS Tambahan -->
<style>
.blog_item_img img {
    width: 100%;
    height: auto;
    display: block;
}

.blog_item_date {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(0, 0, 0, 0.7);
    color: #fff;
    padding: 10px;
    border-radius: 5px;
    text-align: center;
}

.blog_details h2 {
    font-size: 24px;
    margin-bottom: 15px;
}

.blog_details p {
    font-size: 16px;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .blog_details h2 {
        font-size: 20px;
    }

    .blog_details p {
        font-size: 14px;
    }
}

.blog-pagination .pagination {
    flex-wrap: wrap;
    justify-content: center;
}

.blog-pagination .page-item {
    margin: 5px;
}

.blog-pagination .page-link {
    padding: 10px 15px;
    font-size: 14px;
}
</style>