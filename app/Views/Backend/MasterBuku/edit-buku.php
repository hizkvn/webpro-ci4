<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Master Data Buku</li>
            <li class="active">Edit Data Buku</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Edit Buku</h3>
                    <hr />
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger"><?= session()->getFlashdata('error'); ?></div>
                    <?php endif; ?>
                    <form action="<?php echo base_url('admin/update-buku');?>" method="post" enctype="multipart/form-data">
                        <div class="form-group col-md-6">
                            <label>Judul Buku</label>
                            <input type="text" class="form-control" name="judul_buku" placeholder="Masukkan Judul Buku" value="<?php echo $data_buku["judul_buku"];?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Pengarang Buku</label>
                            <input type="text" class="form-control" name="pengarang" placeholder="Masukkan Pengarang Buku" value="<?php echo $data_buku["pengarang_buku"];?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Penerbit Buku</label>
                            <input type="text" class="form-control" name="penerbit" placeholder="Masukkan Penerbit Buku" value="<?php echo $data_buku["penerbit_buku"];?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Tahun Terbit</label>
                            <input type="number" class="form-control" name="tahun" placeholder="Masukkan Tahun Terbit (Contoh: 2023)" value="<?php echo $data_buku["tahun_buku"];?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Jumlah Eksemplar</label>
                            <input type="number" class="form-control" name="jumlah_eksemplar" placeholder="Masukkan Jumlah Eksemplar" value="<?php echo $data_buku["jumlah_buku"];?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Kategori Buku</label>
                            <select class="form-control" name="kategori_buku" required="required">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach($data_kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori'] == $data_buku['id_kategori']) ? 'selected' : ''; ?>><?= $kat['nama_kategori']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Rak Buku</label>
                            <select class="form-control" name="rak" required="required">
                                <option value="">-- Pilih Rak --</option>
                                <?php foreach($data_rak as $rk): ?>
                                    <option value="<?= $rk['id_rak']; ?>" <?= ($rk['id_rak'] == $data_buku['id_rak']) ? 'selected' : ''; ?>><?= $rk['nama_rak']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Keterangan</label>
                            <textarea class="form-control" name="keterangan" placeholder="Masukkan Keterangan Buku" rows="3"><?php echo $data_buku["keterangan_buku"];?></textarea>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Cover Buku</label>
                            <?php if ($data_buku['cover_buku'] != "") : ?>
                                <div style="margin-bottom: 10px;">
                                    <img src="<?= base_url('Assets/CoverBuku/' . $data_buku['cover_buku']); ?>" style="max-width: 100%; max-height: 350px; border-radius: 4px; border: 1px solid #ddd;" alt="Current Cover">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="cover_buku" class="form-control">
                            <p class="help-block">Format file yang diizinkan : jpg, jpeg, png Maksimal ukuran 1 MB</p>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>E-Book</label>
                            <?php if ($data_buku['e_book'] != "") : ?>
                                <div style="margin-bottom: 10px;">
                                    <iframe src="<?= base_url('Assets/E-Book/' . $data_buku['e_book']); ?>" width="100%" height="350px" style="border: 1px solid #ddd; border-radius: 4px;"></iframe>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="e_book" class="form-control">
                            <p class="help-block">Format file yang diizinkan : pdf Maksimal ukuran 10 MB</p>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?php echo base_url('admin/master-buku');?>"><button type="button" class="btn btn-danger">Batal</button></a>
                        </div>
                        <div style="clear:both;"></div>
                    </form>
                </div>
            </div>
        </div>
    </div><!--/.row-->
</div>
