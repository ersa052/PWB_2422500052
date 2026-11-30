<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Ongkir</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Ubah Ongkir</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Ubah Ongkir</h5>
                            <p class="card-text">
                                <form method="post">
                                    <div class="mb-3">
                                        <label for="nama_ekspedisi052" class="form-label">Nama Ekspedisi</label>
                                        <input type="text" class="form-control" name="nama_ekspedisi052" id="nama_ekspedisi052" maxlength="11" value="<?= $ongkir['nama_ekspedisi052'] ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="jenis_layanan052" class="form-label">Jenis Layanan</label>
                                        <input type="text" class="form-control" name="jenis_layanan052" id="jenis_layanan052" maxlength="30" value="<?= $ongkir['jenis_layanan052'] ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="tarif_per_kg052" class="form-label">Tarif per Kg</label>
                                        <input type="text" class="form-control" name="tarif_per_kg052" id="tarif_per_kg052" maxlength="10" value="<?= $ongkir['tarif_per_kg052'] ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="status052" class="form-label">Status</label>
                                        <select name="status052" id="status052" class="form-control">
                                            <option value="Aktif" <?= $ongkir['status052'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                            <option value="Tidak Aktif" <?= $ongkir['status052'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Ubah</button>
                                    <a href="<?= base_url('admin/ongkir') ?>" class="btn btn-danger">Kembali</a>
                                </form>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>