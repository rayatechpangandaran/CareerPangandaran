<div class="floating-wrapper">
    <button class="floating-btn faq-btn" data-bs-toggle="modal" data-bs-target="#faqModal">
        <i class="bi bi-question-circle"></i>
    </button>

    <button class="back-to-top" id="backToTop">
        <i class="bi bi-arrow-up"></i>
    </button>
</div>

<div class="modal fade" id="faqModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">❓ Pertanyaan Umum (FAQ)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="accordion accordion-flush" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Apa itu website ini?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                Website ini adalah wadah UMKM, CV, PT, Hotel untuk memasang lowongan kerja sekaligus
                                promosi usaha.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apakah gratis untuk pencari kerja?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                Ya, pencari kerja dapat mengakses dan melamar lowongan secara gratis.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Bagaimana cara pasang lowongan?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                Silakan daftar sebagai perusahaan lalu lengkapi data dan pasang lowongan kerja.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- WELCOME MODAL -->
<div class="modal fade" id="welcomeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">

            <div class="modal-body text-center p-4">
                <span class="badge bg-warning text-dark mb-2">Selamat Datang</span>

                <h5 class="fw-bold mt-2">
                    Selamat Datang di Portal Lowongan Kerja
                </h5>

                <p class="text-muted mt-2 mb-4">
                    Temukan lowongan terbaik atau pasang lowongan untuk
                    UMKM, CV, PT, dan Hotel dengan mudah & gratis.
                </p>

                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button class="btn btn-outline-secondary px-4" id="dontShowAgain">
                        Jangan tampilkan lagi
                    </button>

                    <button class="btn btn-warning px-4 fw-semibold" data-bs-dismiss="modal">
                        Mulai Jelajahi
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
