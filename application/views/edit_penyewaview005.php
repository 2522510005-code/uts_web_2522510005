<!-- Ubah Data Penyewa - INDRA IRIANSA (2522510005) -->
<div class="d-flex justify-content-between align-items-center content-header mb-3">
    <h4 class="mb-0">Ubah Data Penyewa</h4>
    <small><a href="<?= site_url('Penyewa_C005') ?>">Master Penyewa</a> / Ubah Penyewa</small>
</div>

<div class="card">
    <div class="card-header bg-warning py-2">
        <i class="fas fa-user-edit"></i> Form Ubah Data Penyewa
    </div>
    <div class="card-body">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?= form_open_multipart('Penyewa_C005/update/' . rawurlencode($row->user_plg005)) ?>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="username005">Username (User Pelanggan)</label>
                <input type="text" class="form-control form-control-sm" id="username005" name="username005"
                       value="<?= html_escape($row->user_plg005) ?>" readonly>
            </div>
            <div class="form-group col-md-6">
                <label for="password005">Kata Sandi (Password)</label>
                <input type="password" class="form-control form-control-sm" id="password005" name="password005"
                       placeholder="Kosongkan jika tidak ingin mengganti kata sandi">
                <?= form_error('password005') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="nik005">NIK</label>
                <input type="text" class="form-control form-control-sm" id="nik005" name="nik005" maxlength="20"
                       value="<?= set_value('nik005', $row->Nik005) ?>">
                <?= form_error('nik005') ?>
            </div>
            <div class="form-group col-md-4">
                <label for="nama005">Nama Lengkap</label>
                <input type="text" class="form-control form-control-sm" id="nama005" name="nama005" maxlength="100"
                       value="<?= set_value('nama005', $row->nm_lngkp005) ?>">
                <?= form_error('nama005') ?>
            </div>
            <div class="form-group col-md-4">
                <label for="nohp005">No. Handphone</label>
                <input type="text" class="form-control form-control-sm" id="nohp005" name="nohp005" maxlength="20"
                       value="<?= set_value('nohp005', $row->no_hp005) ?>">
                <?= form_error('nohp005') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="alamat005">Alamat Lengkap</label>
            <textarea class="form-control form-control-sm" id="alamat005" name="alamat005" rows="3"
                      maxlength="20"><?= set_value('alamat005', $row->almt_lngkp005) ?></textarea>
            <?= form_error('alamat005') ?>
        </div>

        <hr>
        <h6><i class="fas fa-id-card"></i> Dokumen Identitas</h6>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="ft_ktp005">Foto KTP (ft_ktp)</label><br>
                <?php if ($row->ft_ktp): ?>
                    <img src="<?= base_url('uploads/penyewa/' . $row->ft_ktp) ?>" class="img-thumbnail mb-2" style="max-height:90px">
                <?php endif; ?>
                <input type="file" class="form-control-file" id="ft_ktp005" name="ft_ktp005" accept=".jpg,.jpeg,.png">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto</small>
            </div>
            <div class="form-group col-md-6">
                <label for="ft_sim_a005">Foto SIM A (ft_sim_a)</label><br>
                <?php if ($row->ft_sim_a): ?>
                    <img src="<?= base_url('uploads/penyewa/' . $row->ft_sim_a) ?>" class="img-thumbnail mb-2" style="max-height:90px">
                <?php endif; ?>
                <input type="file" class="form-control-file" id="ft_sim_a005" name="ft_sim_a005" accept=".jpg,.jpeg,.png">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto</small>
            </div>
        </div>

        <button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-save"></i> Simpan Perubahan</button>
        <a href="<?= site_url('Penyewa_C005') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>

        <?= form_close() ?>
    </div>
</div>
