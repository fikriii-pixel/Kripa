<!--   Weekly-News start -->
<div class="weekly-news-area pt-50">
    <div class="container">
        <div class="weekly-wrapper">
            <!-- section Tittle -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-tittle mb-30">
                        <h3>Artikel Terbaru</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="weekly-news-active dot-style d-flex dot-style">
                        <?php
                        $query_limit = "SELECT * FROM tb_artikel LIMIT 4";
                        $result_limit = mysqli_query($koneksi, $query_limit);
                        while ($artikel = mysqli_fetch_array($result_limit)) {
                        ?>
                        <div class="weekly-single">
                            <div class="weekly-img">
                                <img src="image/artikel/<?= $artikel["thumbnail"] ?>" class="img-fluid rounded w-100"
                                    style="max-height: 200px; object-fit: cover;" alt="Thumbnail Berita">
                            </div>
                            <div class="weekly-caption mt-2">
                                <span class="text-primary"><?= $artikel["judul"] ?></span>
                                <h4><a
                                        href="?page=artikel&id=<?= $artikel['id_artikel'] ?>"><?= $artikel["judul"] ?></a>
                                </h4>
                            </div>
                        </div>

                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Whats New Start -->
<div class="youtube-area video-padding">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="video-items-active">
                    <div class="video-items text-center">
                        <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739467606/Poster_Infografis_Waspada_HIVAIDS_Ilustratif_Biru_dan_Oranye_11_x_14_in_uckwlv.jpg"
                            alt="Model Contest Image" class="img-fluid w-100 rounded">
                    </div>
                    <div class="video-items text-center">
                        <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739465357/Poster_Jauhi_Minuman_Keras_Ilustratif_Ungu_dan_Putih_11_x_14_in_t0ytco.jpg"
                            alt="Model Contest Image" class="img-fluid w-100 rounded">
                    </div>
                    <div class="video-items text-center">
                        <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739464537/Kuning_dan_Biru_Ilustrasi_Narkoba_Poster_zsntuv.jpg"
                            alt="Model Contest Image" class="img-fluid w-100 rounded">
                    </div>
                    <div class="video-items text-center">
                        <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739466397/Poster_Ajakan_Membaca_Buku_Ilustratif_Biru_dan_Hijau_11_x_14_in_lheqf9.jpg"
                            alt="Model Contest Image" class="img-fluid w-100 rounded">
                    </div>
                    <div class="video-items text-center">
                        <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739466997/Poster_Infografis_Cyber_Bullying_Ilustratif_Ungu_dan_Krem_dcbidl.jpg"
                            alt="Model Contest Image" class="img-fluid w-100 rounded">
                    </div>
                </div>
            </div>
        </div>
        <div class="video-info">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="video-caption">
                            <div class="top-caption">
                                <span class="color1">#TimeToChange</span>
                            </div>
                            <div class="bottom-caption">
                                <h2>Kripa</h2>
                                <p>Menjadi remaja hebat berarti terus belajar, berkembang, dan berani menghadapi
                                    tantangan.
                                    Dengan ilmu yang tepat, kreativitas tanpa batas, dan semangat pantang menyerah,
                                    setiap
                                    remaja bisa membangun masa depan yang kuat, penuh prestasi, dan penuh makna!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="testmonial-nav text-center row g-3">
                            <div class="col-md-6 col-12">
                                <div class="single-video">
                                    <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739467606/Poster_Infografis_Waspada_HIVAIDS_Ilustratif_Biru_dan_Oranye_11_x_14_in_uckwlv.jpg"
                                        alt="Model Contest Image" class="img-fluid w-100 rounded">
                                    <div class="video-intro">
                                        <h4>Stop Narkoba, Untuk masa depan yang lebih cerah!!</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="single-video">
                                    <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739465357/Poster_Jauhi_Minuman_Keras_Ilustratif_Ungu_dan_Putih_11_x_14_in_t0ytco.jpg"
                                        alt="Model Contest Image" class="img-fluid w-100 rounded">
                                    <div class="video-intro">
                                        <h4>Ayo Membaca Buku, Buka jendela wawasanmu!!</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="single-video">
                                    <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739464537/Kuning_dan_Biru_Ilustrasi_Narkoba_Poster_zsntuv.jpg"
                                        alt="Model Contest Image" class="img-fluid w-100 rounded">
                                    <div class="video-intro">
                                        <h4>Tebarkan kebaikan bukan kebencian</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="single-video">
                                    <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739466397/Poster_Ajakan_Membaca_Buku_Ilustratif_Biru_dan_Hijau_11_x_14_in_lheqf9.jpg"
                                        alt="Model Contest Image" class="img-fluid w-100 rounded">
                                    <div class="video-intro">
                                        <h4>Selamatkan diri dari HIV/AIDS</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="single-video">
                                    <img src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739466997/Poster_Infografis_Cyber_Bullying_Ilustratif_Ungu_dan_Krem_dcbidl.jpg"
                                        alt="Model Contest Image" class="img-fluid w-100 rounded">
                                    <div class="video-intro">
                                        <h4>Stop miras, Orang waras tau Batas!!</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Whats New End -->
<!-- End Weekly-News -->
<!-- Start Youtube -->

<!-- End pagination  -->