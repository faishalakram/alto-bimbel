<?php
/**
 * Potongan form pendaftaran yang dipakai create.php dan edit.php:
 * pilihan kelas/paket/diskon dan pratinjau tagihan.
 */

/** Pegawai yang boleh mencatat pendaftaran (trigger Fase 3: jenis MARKETING) */
function daftar_staf(mysqli $db): array
{
    return query_all($db, "SELECT pegawai_id, nama FROM pegawai WHERE jenis_pegawai = 'MARKETING' ORDER BY nama");
}

/** Validasi field bersama (kelas, paket, diskon, staf, status) */
function cek_field_pendaftaran(array $d, array $kelas_map, array $staf_ids): array
{
    $err = [];
    if (!isset($kelas_map[$d['kelas_id']])) $err[] = 'Kelas wajib dipilih.';
    if (!in_array($d['jenis_paket'], PAKET, true)) $err[] = 'Jenis paket wajib dipilih.';
    if (!in_array((int) $d['persen_diskon'], DISKON, true) || !is_numeric($d['persen_diskon'])) {
        $err[] = 'Diskon hanya boleh 0, 25, 30, atau 50%.';
    }
    if (!in_array((int) $d['staf_id'], $staf_ids, true)) $err[] = 'Staf marketing pencatat wajib dipilih.';
    if (!in_array($d['status'], STATUS_PENDAFTARAN, true)) $err[] = 'Status pendaftaran tidak dikenal.';
    return $err;
}

function field_kelas_paket(array $kelas, array $d, array $staf): void
{
    ?>
      <div class="full">
        <label for="kelas_id">Kelas <span class="req">*</span></label>
        <select id="kelas_id" name="kelas_id" required>
          <option value="">— pilih kelas —</option>
          <?php foreach ($kelas as $k): $penuh = $k['terisi'] >= $k['kapasitas']; ?>
            <option value="<?= $k['kelas_id'] ?>" data-tahunan="<?= (float) $k['harga_tahunan'] ?>"
                    data-semester="<?= (float) $k['harga_semester'] ?>"<?= selected($k['kelas_id'], $d['kelas_id'] ?? '') ?>>
              <?= e($k['nama_kelas']) ?> · <?= e($k['nama_program']) ?> · <?= e($k['tahun_ajaran']) ?>
              (<?= $k['terisi'] ?>/<?= $k['kapasitas'] ?><?= $penuh ? ', penuh' : '' ?>)</option>
          <?php endforeach; ?>
        </select>
        <div class="hint">Angka dalam kurung = kursi terisi / kapasitas. Kelas penuh akan ditolak trigger basis data.</div>
      </div>
      <div>
        <label for="jenis_paket">Paket <span class="req">*</span></label>
        <select id="jenis_paket" name="jenis_paket" required>
          <?php foreach (PAKET as $p): ?><option<?= selected($p, $d['jenis_paket'] ?? 'TAHUNAN') ?>><?= $p ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="persen_diskon">Diskon prestasi <span class="req">*</span></label>
        <select id="persen_diskon" name="persen_diskon" required>
          <?php foreach (DISKON as $x): ?><option value="<?= $x ?>"<?= selected($x, $d['persen_diskon'] ?? 0) ?>><?= $x ?>%</option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="staf_id">Dicatat oleh (staf marketing) <span class="req">*</span></label>
        <select id="staf_id" name="staf_id" required>
          <option value="">— pilih staf —</option>
          <?php foreach ($staf as $s): ?><option value="<?= $s['pegawai_id'] ?>"<?= selected($s['pegawai_id'], $d['staf_id'] ?? '') ?>><?= e($s['nama']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="status">Status <span class="req">*</span></label>
        <select id="status" name="status" required>
          <?php foreach (STATUS_PENDAFTARAN as $s): ?><option<?= selected($s, $d['status'] ?? 'TERDAFTAR') ?>><?= $s ?></option><?php endforeach; ?>
        </select>
      </div>
    <?php
}

/**
 * Pratinjau harga dan tagihan di browser. Nilai yang disimpan tetap dihitung ulang di server.
 * $harga_tetap: bila diisi (halaman edit), harga lama dipakai selama kelas dan paket tidak berubah.
 */
function script_pratinjau(?array $harga_tetap = null): void
{
    ?>
  <script>
    (function () {
      var kelas = document.getElementById('kelas_id'), paket = document.getElementById('jenis_paket'),
          diskon = document.getElementById('persen_diskon'), biaya = document.getElementById('biaya_pendaftaran'),
          outHarga = document.getElementById('pv-harga'), outTagihan = document.getElementById('pv-tagihan');
      var tetap = <?= json_encode($harga_tetap) ?>;
      function rp(n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); }
      function hitung() {
        var opt = kelas.options[kelas.selectedIndex];
        if (!opt || !opt.value) { outHarga.textContent = '–'; outTagihan.textContent = '–'; return; }
        var harga = paket.value === 'TAHUNAN' ? +opt.dataset.tahunan : +opt.dataset.semester;
        if (tetap && opt.value === String(tetap.kelas_id) && paket.value === tetap.paket) harga = +tetap.harga;
        var b = biaya ? +biaya.value || 0 : +document.getElementById('pv-biaya').dataset.v;
        outHarga.textContent = rp(harga);
        outTagihan.textContent = rp(harga * (100 - +diskon.value) / 100 + b);
      }
      [kelas, paket, diskon, biaya].forEach(function (el) { if (el) el.addEventListener('input', hitung); });
      hitung();
      var form = kelas.form;
      form.addEventListener('submit', function (ev) {
        if (!form.checkValidity()) { ev.preventDefault(); form.reportValidity(); }
      });
    })();
  </script>
    <?php
}
