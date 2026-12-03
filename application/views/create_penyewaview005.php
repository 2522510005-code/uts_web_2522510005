<!-- Entri Data Penyewa - INDRA IRIANSA (2522510005) -->
<div class="d-flex justify-content-between align-items-center content-header mb-3">
    <h4 class="mb-0">Entri Data Penyewa</h4>
    <small><a href="<?= site_url('Penyewa_C005') ?>">Master Penyewa</a> / Entri Penyewa</small>
</div>

<div class="card">
    <div class="card-header bg-primary text-white py-2">
        <i class="fas fa-user-plus"></i> Form Entri Data Penyewa
    </div>
    <div class="card-body">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?= form_open_multipart('Penyewa_C005/simpan') ?>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="username005">Username (User Pelanggan)</label>
                <input type="text" class="form-control form-control-sm" id="username005" name="username005"
                       maxlength="50" placeholder="Contoh: Budi123"
                       value="<?= set_value('username005', isset($kode) ? $kode : '') ?>">
                <?= form_error('username005') ?>
            </div>
            <div class="form-group col-md-6">
                <label for="password005">Kata Sandi (Password)</label>
                <input type="password" class="form-control form-control-sm" id="password005" name="password005"
                       placeholder="Masukkan kata sandi">
                <?= form_error('password005') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="nik005">NIK</label>
                <input type="text" class="form-control form-control-sm" id="nik005" name="nik005"
                       maxlength="20" placeholder="Nomor Induk Kependudukan" value="<?= set_value('nik005') ?>">
                <?= form_error('nik005') ?>
            </div>
            <div class="form-group col-md-4">
                <label for="nama005">Nama Lengkap</label>
                <input type="text" class="form-control form-control-sm" id="nama005" name="nama005"
                       maxlength="100" placeholder="Contoh: Budi Santoso" value="<?= set_value('nama005') ?>">
                <?= form_error('nama005') ?>
            </div>
            <div class="form-group col-md-4">
                <label for="nohp005">No. Handphone</label>
                <input type="text" class="form-control form-control-sm" id="nohp005" name="nohp005"
                       maxlength="20" placeholder="Contoh: 081234567890" value="<?= set_value('nohp005') ?>">
                <?= form_error('nohp005') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="alamat005">Alamat Lengkap</label>
            <textarea class="form-control form-control-sm" id="alamat005" name="alamat005" rows="3"
                      maxlength="20" placeholder="Masukkan alamat lengkap penyewa"><?= set_value('alamat005') ?></textarea>
            <?= form_error('alamat005') ?>
        </div>

        <hr>
        <h6><i class="fas fa-id-card"></i> Dokumen Identitas</h6>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="ft_ktp005">Foto KTP (ft_ktp)</label>
                <input type="file" class="form-control-file" id="ft_ktp005" name="ft_ktp005" accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format JPG, JPEG atau PNG (maks. 2 MB)</small>
            </div>
            <div class="form-group col-md-6">
                <label for="ft_sim_a005">Foto SIM A (ft_sim_a)</label>
                <input type="file" class="form-control-file" id="ft_sim_a005" name="ft_sim_a005" accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format JPG, JPEG atau PNG (maks. 2 MB)</small>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Simpan</button>
        <a href="<?= site_url('Penyewa_C005') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>

        <?= form_close() ?>
    </div>
</div>
