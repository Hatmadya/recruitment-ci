<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pelamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4 text-success fw-bold">Tambah Data Pelamar</h3>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="/applicants/store" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control form-control-lg" 
                                   placeholder="Masukkan nama pelamar" required>
                        </div>

                        <div class="mb-3">
                            <label for="graduated_from" class="form-label fw-semibold">Lulus Dari</label>
                            <input type="text" name="graduated_from" id="graduated_from" 
                                   class="form-control form-control-lg" placeholder="Asal universitas/sekolah">
                        </div>

                        <div class="mb-3">
                            <label for="gpa" class="form-label fw-semibold">IPK</label>
                            <input type="number" name="gpa" id="gpa" class="form-control form-control-lg" 
                                   step="0.01" placeholder="Contoh: 3.85" min="0" max="4">
                        </div>

                        <div class="mb-3">
                            <label for="portfolio" class="form-label fw-semibold">Portfolio</label>
                            <textarea name="portfolio" id="portfolio" rows="3" class="form-control form-control-lg"
                                      placeholder="Tuliskan link atau deskripsi portfolio"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">💾 Simpan Data</button>
                    </form>

                    <a href="/applicants" class="btn btn-outline-secondary w-100 mt-3">← Kembali ke Daftar Pelamar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
