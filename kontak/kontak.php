<section class="contact-section">
    <div class="container">
        <!-- Bagian Peta -->
        <div class="map-container mb-5 pb-4">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1913.6758112483703!2d107.99667118854515!3d-6.8348773482907665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68d381cfb38ad5%3A0xb8f1aabcc4d45602!2sSMK%20Negeri%20Situraja!5e1!3m2!1sid!2sid!4v1739399418388!5m2!1sid!2sid"
                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <!-- Bagian Form dan Kontak Info -->
        <div class="row">
            <div class="col-12">
                <h2 class="contact-title">Berikan Masukan</h2>
            </div>
            <div class="col-lg-8">
                <form class="form-contact contact_form" onsubmit="sendWhatsAppMessage(event)" novalidate="novalidate">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <textarea class="form-control w-100" name="message" id="message" cols="30" rows="9"
                                    onfocus="this.placeholder = ''" onblur="this.placeholder = 'Masukkan pesan..'"
                                    placeholder="Masukkan pesan.." required></textarea>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input class="form-control valid" name="name" id="name" type="text"
                                    onfocus="this.placeholder = ''" onblur="this.placeholder = 'Masukkan nama Anda...'"
                                    placeholder="Masukkan nama Anda..." required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input class="form-control valid" name="email" id="email" type="email"
                                    onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter email address'"
                                    placeholder="Email" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <input class="form-control" name="subject" id="subject" type="text"
                                    onfocus="this.placeholder = ''" onblur="this.placeholder = 'Masukkan Saran anda...'"
                                    placeholder="Masukkan Saran anda..." required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <button type="submit" class="button button-contactForm boxed-btn">Send</button>
                    </div>
                </form>
            </div>
            <div class="col-lg-3 offset-lg-1">
                <div class="media contact-info">
                    <span class="contact-info__icon"><i class="fa fa-building"></i></span>
                    <div class="media-body">
                        <h3>Jawa Barat, Indonesia</h3>
                        <p>Jl. Tanjung Manunggal V, RT 03 / RW 04, Sukatali, Situraja, Jl. Raya Sumedang - Cibeureum
                            No.16, Sukatali, Kec. Situraja, Kabupaten Sumedang, Jawa Barat 45371</p>
                    </div>
                </div>
                <div class="media contact-info">
                    <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                    <div class="media-body">
                        <h3>+62 819-3223-3114</h3>
                        <p>Senin sampai jum'at</p>
                    </div>
                </div>
                <div class="media contact-info">
                    <span class="contact-info__icon"><i class="ti-email"></i></span>
                    <div class="media-body">
                        <h3>kripaa123@gmail.com</h3>
                        <p>Kirimkan pertanyaan Anda kepada kami kapan saja!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS Tambahan -->
<style>
.map-container {
    position: relative;
    overflow: hidden;
    padding-top: 56.25%;
    /* Rasio 16:9 */
}

.map-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
}
</style>
<script>
function sendWhatsAppMessage(event) {
    event.preventDefault(); // Mencegah form submit default

    // Ambil nilai dari form
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value;

    // Format pesan untuk WhatsApp
    const whatsappMessage = `Nama: ${name}%0AEmail: ${email}%0ASubjek: ${subject}%0APesan: ${message}`;

    // Nomor WhatsApp tujuan (ganti dengan nomor Anda)
    const phoneNumber = "6281932233114"; // Contoh: 6281234567890

    // Redirect ke WhatsApp
    window.open(`https://wa.me/${phoneNumber}?text=${whatsappMessage}`, '_blank');

    // Reset form setelah pengiriman
    resetForm();
}

function resetForm() {
    // Kosongkan semua input dan textarea
    document.getElementById('name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('subject').value = '';
    document.getElementById('message').value = '';

    // Reset placeholder (opsional)
    document.getElementById('message').placeholder = 'Enter Message';
    document.getElementById('name').placeholder = 'Enter your name';
    document.getElementById('email').placeholder = 'Enter email address';
    document.getElementById('subject').placeholder = 'Enter Subject';
}
</script>