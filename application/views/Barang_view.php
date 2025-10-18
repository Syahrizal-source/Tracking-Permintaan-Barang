<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tracking Permintaan Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

  <!-- Header -->
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary">📦 Tracking Permintaan Barang</h2>
    <p class="text-muted">Form permintaan & daftar status barang</p>
  </div>

  <!-- Form Permintaan -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">
      Tambah Permintaan Barang
    </div>
    <div class="card-body">
      <form method="post" action="<?= site_url('barang/tambah'); ?>">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Supplier</label>
            <input type="text" name="supplier" class="form-control" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="Diproses">Diproses</option>
              <option value="Dikirim">Dikirim</option>
              <option value="Diterima">Diterima</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
          </div>
        </div>
        <div class="mt-3 text-end">
          <button type="submit" class="btn btn-success">Tambah</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Daftar Permintaan -->
  <div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
      Daftar Permintaan Barang
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Supplier</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Tanggal Diterima</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($barang)): ?>
            <tr><td colspan="7" class="text-center text-muted">Belum ada data</td></tr>
          <?php else: $no=1; foreach($barang as $b): ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><?= htmlspecialchars($b->nama_barang) ?></td>
              <td><?= $b->jumlah ?></td>
              <td><?= htmlspecialchars($b->supplier) ?></td>
              <td>
                <?php if($b->status == 'Diproses'): ?>
                  <span class="badge bg-warning text-dark"><?= $b->status ?></span>
                <?php elseif($b->status == 'Dikirim'): ?>
                  <span class="badge bg-info text-dark"><?= $b->status ?></span>
                <?php else: ?>
                  <span class="badge bg-success"><?= $b->status ?></span>
                <?php endif; ?>
              </td>
              <td><?= $b->tanggal ?></td>
              <td><?= $b->tanggal_diterima ?? '-' ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Log Status Barang -->
  <div class="mt-4">
    <h5 class="fw-bold">Log Status Barang</h5>
    <ul class="list-group">
      <li class="list-group-item"><strong>Diproses:</strong> Barang sedang diproses oleh tim pengadaan.</li>
      <li class="list-group-item"><strong>Dikirim:</strong> Barang sudah dikirim oleh supplier.</li>
      <li class="list-group-item"><strong>Diterima:</strong> Barang sudah diterima di gudang.</li>
    </ul>
  </div>
</div>
</body>
</html>
