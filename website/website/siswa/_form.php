<?php
/**
 * Form siswa + wali, dipakai create.php dan edit.php.
 * Fungsi baca_form_siswa() memvalidasi input; simpan_wali() menyimpan wali baru bila dipilih.
 */
const STATUS_SISWA = ['AKTIF', 'NONAKTIF', 'ALUMNI'];
const HUBUNGAN = ['AYAH', 'IBU', 'WALI'];

/** Validasi POST; mengembalikan [data, errors] */
function baca_form_siswa(mysqli $db): array
{
    $d = [
        'nama' => post('nama'), 'tgl_lahir' => post('tgl_lahir'), 'asal_sekolah' => post('asal_sekolah'),
        'alamat' => post('alamat'), 'no_telp' => post('no_telp'), 'status' => post('status') ?? 'AKTIF',
        'wali_mode' => post('wali_mode') ?? 'lama', 'wali_id' => post('wali_id'),
        'w_nama' => post('w_nama'), 'w_hubungan' => post('w_hubungan'), 'w_no_telp' => post('w_no_telp'),
        'w_alamat' => post('w_alamat'), 'w_pekerjaan' => post('w_pekerjaan'),
    ];
    $err = [];
    if (!$d['nama']) $err[] = 'Nama siswa wajib diisi.';
    elseif (mb_strlen($d['nama']) > 100) $err[] = 'Nama siswa maksimal 100 karakter.';
    if (!$d['tgl_lahir'] || !DateTime::createFromFormat('Y-m-d', $d['tgl_lahir'])) $err[] = 'Tanggal lahir wajib diisi dengan benar.';
    elseif ($d['tgl_lahir'] >= date('Y-m-d')) $err[] = 'Tanggal lahir harus sebelum hari ini.';
    if (!$d['asal_sekolah']) $err[] = 'Asal sekolah wajib diisi.';
    if ($d['no_telp'] && !preg_match('/^0[0-9]{8,14}$/', $d['no_telp'])) $err[] = 'No. HP siswa harus 9–15 digit angka dan diawali 0.';
    if (!in_array($d['status'], STATUS_SISWA, true)) $err[] = 'Status siswa tidak dikenal.';

    if ($d['wali_mode'] === 'baru') {
        if (!$d['w_nama']) $err[] = 'Nama wali wajib diisi.';
        if (!in_array($d['w_hubungan'], HUBUNGAN, true)) $err[] = 'Hubungan wali wajib dipilih.';
        if (!$d['w_no_telp']) $err[] = 'No. HP wali wajib diisi.';
        elseif (!preg_match('/^0[0-9]{8,14}$/', $d['w_no_telp'])) $err[] = 'No. HP wali harus 9–15 digit angka dan diawali 0.';
    } elseif (!$d['wali_id'] || !query_one($db, 'SELECT 1 FROM wali WHERE wali_id = ?', [$d['wali_id']])) {
        $err[] = 'Pilih wali yang sudah terdaftar, atau tambahkan wali baru.';
    }
    return [$d, $err];
}

/** Bila wali baru dipilih, simpan dulu lalu kembalikan wali_id-nya */
function simpan_wali(mysqli $db, array $d): int
{
    if ($d['wali_mode'] !== 'baru') {
        return (int) $d['wali_id'];
    }
    execute($db, 'INSERT INTO wali (nama, hubungan, no_telp, alamat, pekerjaan) VALUES (?, ?, ?, ?, ?)',
        [$d['w_nama'], $d['w_hubungan'], $d['w_no_telp'], $d['w_alamat'], $d['w_pekerjaan']]);
    return $db->insert_id;
}

function tampil_form_siswa(mysqli $db, array $d, string $tombol): void
{
    $wali = query_all($db, 'SELECT wali_id, nama, hubungan, no_telp FROM wali ORDER BY nama');
    ?>
  <form method="post" class="form card" novalidate>
    <?= csrf_field() ?>
    <div class="fields">
      <div class="full">
        <label for="nama">Nama lengkap <span class="req">*</span></label>
        <input id="nama" name="nama" maxlength="100" required value="<?= e($d['nama'] ?? '') ?>">
      </div>
      <div>
        <label for="tgl_lahir">Tanggal lahir <span class="req">*</span></label>
        <input id="tgl_lahir" name="tgl_lahir" type="date" required max="<?= date('Y-m-d') ?>" value="<?= e($d['tgl_lahir'] ?? '') ?>">
      </div>
      <div>
        <label for="asal_sekolah">Asal sekolah <span class="req">*</span></label>
        <input id="asal_sekolah" name="asal_sekolah" maxlength="100" required value="<?= e($d['asal_sekolah'] ?? '') ?>">
      </div>
      <div>
        <label for="no_telp">No. HP siswa</label>
        <input id="no_telp" name="no_telp" inputmode="numeric" pattern="0[0-9]{8,14}" maxlength="15" value="<?= e($d['no_telp'] ?? '') ?>">
        <div class="hint">Opsional; siswa SMP boleh dikosongkan.</div>
      </div>
      <div>
        <label for="status">Status <span class="req">*</span></label>
        <select id="status" name="status">
          <?php foreach (STATUS_SISWA as $s): ?><option<?= selected($s, $d['status'] ?? 'AKTIF') ?>><?= $s ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="full">
        <label for="alamat">Alamat</label>
        <input id="alamat" name="alamat" maxlength="255" value="<?= e($d['alamat'] ?? '') ?>">
      </div>

      <fieldset class="full">
        <legend>Orang tua / wali <span class="req">*</span></legend>
        <div class="radio-row">
          <label><input type="radio" name="wali_mode" value="lama" <?= ($d['wali_mode'] ?? 'lama') !== 'baru' ? 'checked' : '' ?>> Pilih wali terdaftar</label>
          <label><input type="radio" name="wali_mode" value="baru" <?= ($d['wali_mode'] ?? '') === 'baru' ? 'checked' : '' ?>> Tambah wali baru</label>
        </div>
        <div id="wali-lama">
          <select name="wali_id" aria-label="Wali">
            <option value="">— pilih wali —</option>
            <?php foreach ($wali as $w): ?>
              <option value="<?= $w['wali_id'] ?>"<?= selected($w['wali_id'], $d['wali_id'] ?? '') ?>>
                <?= e($w['nama']) ?> (<?= $w['hubungan'] ?>, <?= e($w['no_telp']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <div class="hint">Satu wali dapat mendampingi beberapa siswa (kakak-adik).</div>
        </div>
        <div id="wali-baru" class="fields">
          <div><label for="w_nama">Nama wali <span class="req">*</span></label>
            <input id="w_nama" name="w_nama" maxlength="100" value="<?= e($d['w_nama'] ?? '') ?>"></div>
          <div><label for="w_hubungan">Hubungan <span class="req">*</span></label>
            <select id="w_hubungan" name="w_hubungan"><option value="">— pilih —</option>
              <?php foreach (HUBUNGAN as $h): ?><option<?= selected($h, $d['w_hubungan'] ?? '') ?>><?= $h ?></option><?php endforeach; ?>
            </select></div>
          <div><label for="w_no_telp">No. HP wali <span class="req">*</span></label>
            <input id="w_no_telp" name="w_no_telp" inputmode="numeric" pattern="0[0-9]{8,14}" maxlength="15" value="<?= e($d['w_no_telp'] ?? '') ?>"></div>
          <div><label for="w_pekerjaan">Pekerjaan</label>
            <input id="w_pekerjaan" name="w_pekerjaan" maxlength="50" value="<?= e($d['w_pekerjaan'] ?? '') ?>"></div>
          <div class="full"><label for="w_alamat">Alamat wali</label>
            <input id="w_alamat" name="w_alamat" maxlength="255" value="<?= e($d['w_alamat'] ?? '') ?>"></div>
        </div>
      </fieldset>
    </div>
    <div class="form-actions">
      <button class="btn primary" type="submit"><?= $tombol ?></button>
      <a class="btn" href="<?= url('siswa/') ?>">Batal</a>
    </div>
  </form>
  <script>
    (function () {
      var radios = document.querySelectorAll('input[name=wali_mode]');
      var lama = document.getElementById('wali-lama'), baru = document.getElementById('wali-baru');
      function sync() {
        var isBaru = document.querySelector('input[name=wali_mode]:checked').value === 'baru';
        lama.style.display = isBaru ? 'none' : '';
        baru.style.display = isBaru ? '' : 'none';
        lama.querySelector('select').required = !isBaru;
        ['w_nama', 'w_hubungan', 'w_no_telp'].forEach(function (id) { document.getElementById(id).required = isBaru; });
      }
      radios.forEach(function (r) { r.addEventListener('change', sync); });
      sync();
      // validasi sederhana di sisi klien sebelum dikirim
      document.querySelector('form.form').addEventListener('submit', function (ev) {
        if (!this.checkValidity()) { ev.preventDefault(); this.reportValidity(); }
      });
    })();
  </script>
    <?php
}
