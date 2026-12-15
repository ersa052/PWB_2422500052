<form method="post">
  <input type="date" class="form-control" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai ?? '') ?>">
  <input type="date" class="form-control" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir ?? '') ?>">
  <button type="submit" class="btn btn-primary">Tampil</button>
  <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
</form>

<table class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Nama</th>
      <th>Total Pesanan</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($list_laporan)) : ?>
      <tr>
        <td colspan="4" class="text-center">Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.</td>
      </tr>
    <?php else : ?>
      <?php $no = 1; $total = 0;
      foreach ($list_laporan as $laporan) :
        $total += (int) ($laporan['total_pesanan'] ?? 0); ?>
        <tr>
          <td><?= $no ?></td>
          <td><?= htmlspecialchars($laporan['tanggal_pesanan']) ?></td>
          <td><?= htmlspecialchars($laporan['nama_pelanggan'] ?? '-') ?></td>
          <td>Rp. <?= number_format($laporan['total_pesanan'] ?? 0) ?></td>
        </tr>
      <?php $no++; endforeach; ?>
      <tr>
        <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
        <td><strong>Rp. <?= number_format($total) ?></strong></td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>