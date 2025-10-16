<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📋 Daftar Pelamar</h4>
            <a href="/applicants/create" class="btn btn-light btn-sm">
                <i class="bi bi-person-plus-fill"></i> Tambah Pelamar
            </a>
        </div>

        <div class="card-body">
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 20%">Nama</th>
                            <th style="width: 20%">Lulus Dari</th>
                            <th style="width: 10%">IPK</th>
                            <th>Portfolio</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($applicants)): $no = 1; foreach($applicants as $a): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= esc($a['name']) ?></td>
                                <td><?= esc($a['graduated_from']) ?></td>
                                <td class="text-center"><?= esc($a['gpa']) ?></td>
                                <td><?= esc($a['portfolio']) ?></td>
                                <td class="text-center">
                                    <a href="/applicants/edit/<?= $a['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="/applicants/delete/<?= $a['id'] ?>" 
                                       onclick="return confirm('Yakin ingin menghapus pelamar ini?')" 
                                       class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-exclamation-circle"></i> Belum ada data pelamar.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
