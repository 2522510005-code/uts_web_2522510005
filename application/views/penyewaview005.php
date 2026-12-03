<!-- Daftar Penyewa - INDRA IRIANSA (2522510005) -->
<div class="card">
    <div class="card-header bg-light"><h5 class="mb-0 text-muted">DATA PENYEWA</h5></div>
    <div class="card-body">

        <?php if ($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $this->session->flashdata('sukses') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <a href="<?= site_url('Penyewa_C005/tambah') ?>" class="btn btn-primary btn-sm mb-3">
            <i class="fas fa-user-plus"></i> Tambah Data Penyewa
        </a>

        <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>Username</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>No. HP</th>
                    <th>Alamat Lengkap</th>
                    <th>Foto Identitas<br>(KTP &amp; SIM A)</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($penyewa)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada data penyewa.</td></tr>
            <?php else: foreach ($penyewa as $p): ?>
                <tr>
                    <td><?= html_escape($p->user_plg005) ?></td>
                    <td><?= html_escape($p->Nik005) ?></td>
                    <td><?= html_escape($p->nm_lngkp005) ?></td>
                    <td><?= html_escape($p->no_hp005) ?></td>
                    <td><?= html_escape($p->almt_lngkp005) ?></td>
                    <td>
                        <b>KTP:</b><br>
                        <?php if ($p->ft_ktp): ?>
                            <a href="<?= base_url('uploads/penyewa/' . $p->ft_ktp) ?>" target="_blank">
                                <img class="thumb" src="<?= base_url('uploads/penyewa/' . $p->ft_ktp) ?>" alt="KTP"></a>
                        <?php else: ?>-<?php endif; ?>
                        <br><b>SIM A:</b><br>
                        <?php if ($p->ft_sim_a): ?>
                            <a href="<?= base_url('uploads/penyewa/' . $p->ft_sim_a) ?>" target="_blank">
                                <img class="thumb" src="<?= base_url('uploads/penyewa/' . $p->ft_sim_a) ?>" alt="SIM A"></a>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="<?= site_url('Penyewa_C005/edit/' . rawurlencode($p->user_plg005)) ?>"
                           class="btn btn-warning btn-sm">Edit</a>
                        <?= form_open('Penyewa_C005/hapus/' . rawurlencode($p->user_plg005),
                                array('class' => 'd-inline', 'onsubmit' => "return confirm('Yakin ingin menghapus data penyewa ini?')")) ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        <?= form_close() ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
