  <footer>
      <!-- Footer Start-->
      <div class="footer-area footer-padding fix">
          <div class="container">
              <div class="row d-flex justify-content-between">
                  <div class="col-xl-5 col-lg-5 col-md-7 col-sm-12">
                      <div class="single-footer-caption">
                          <div class="single-footer-caption">
                              <!-- logo -->
                              <div class="footer-logo">
                                  <a href="index.html"><img
                                          src="https://res.cloudinary.com/dhpyqf9tz/image/upload/v1739595774/kripa_footer_putih_ljawm6.png"
                                          alt=""></a>
                              </div>
                              <div class="footer-tittle">
                                  <div class="footer-pera">
                                      <p>Menjadi remaja hebat berarti terus belajar, berkembang, dan berani menghadapi
                                          tantangan. Dengan ilmu yang tepat, kreativitas tanpa batas, dan semangat
                                          pantang menyerah, setiap remaja bisa membangun masa depan yang kuat, penuh
                                          prestasi, dan penuh makna!</p>
                                  </div>
                              </div>
                              <!-- social -->
                              <div class="footer-social">
                                  <a href="#"><i class="fab fa-twitter"></i></a>
                                  <a href="#"><i class="fab fa-instagram"></i></a>
                                  <a href="#"><i class="fab fa-pinterest-p"></i></a>
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="col-xl-3 col-lg-3 col-md-4  col-sm-6">
                      <div class="single-footer-caption mt-60">
                          <div class="footer-tittle">
                              <h4>Kritik & Saran</h4>
                              <p>Berikan kami Kritik & saran</p>
                              <!-- Form -->
                              <div class="footer-form">
                                  <div id="mc_embed_signup">
                                      <form target="_blank"
                                          action="https://spondonit.us12.list-manage.com/subscribe/post?u=1462626880ade1ac87bd9c93a&amp;id=92a4423d01"
                                          method="get" class="subscribe_form relative mail_part">
                                          <input type="email" name="email" id="newsletter-form-email"
                                              placeholder="Alamat email" class="placeholder hide-on-focus"
                                              onfocus="this.placeholder = ''"
                                              onblur="this.placeholder = ' Email Address '">
                                          <div class="form-icon">
                                              <button type="submit" name="submit" id="newsletter-submit"
                                                  class="email_icon newsletter-submit button-contactForm"><img
                                                      src="assets/img/logo/form-iocn.png" alt=""></button>
                                          </div>
                                          <div class="mt-10 info"></div>
                                      </form>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6">
                      <div class="single-footer-caption mb-50 mt-60">
                          <div class="footer-tittle">
                              <h4>Instagram Feed</h4>
                          </div>
                          <div class="instagram-gellay">
                              <ul class="insta-feed">
                                  <?php
                                    $query = mysqli_query($koneksi, "SELECT * FROM tb_artikel LIMIT 6");
                                    while ($data = mysqli_fetch_array($query)) {
                                    ?>
                                  <li>
                                      <a href="#">
                                          <img src="image/artikel/<?= $data['thumbnail'] ?>" alt=""
                                              class="img-fluid rounded">
                                      </a>
                                  </li>

                                  <?php } ?>
                              </ul>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- footer-bottom aera -->
      <div class="footer-bottom-area">
          <div class="container">
              <div class="footer-border">
                  <div class="row d-flex align-items-center justify-content-between">
                      <div class="col-lg-6">
                          <div class="footer-copy-right">
                              <p>
                                  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                  <script>
                                  document.write(new Date().getFullYear());
                                  </script>-Website ini dibuat oleh <i class="ti-heart" aria-hidden="true"></i>
                                  <om href="#">Kelompok 4</om>
                                  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                              </p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <!-- Footer End-->
  </footer>