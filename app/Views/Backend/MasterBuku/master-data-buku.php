<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Master Data Buku</li>
        </ol>
    </div><!--/.row-->

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Master Data Buku
                        <a href="<?= base_url('admin/input-buku');?>"><button type="button" class="btn btn-sm btn-primary pull-right">Input Data Buku</button></a>
                    </h3>
                    <hr />
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
                    <?php endif; ?>
                    <table data-toggle="table" data-show-refresh="true" data-show-toggle="true" data-show-columns="true" data-search="true" data-select-item-name="toolbar1" data-pagination="true" data-sort-name="name" data-sort-order="desc">
                        <thead>
                            <tr>
                                <th data-sortable="true">#</th>
                                <th data-sortable="true">Cover</th>
                                <th data-sortable="true">Judul Buku</th>
                                <th data-sortable="true">E-Book</th>
                                <th data-sortable="true">Pengarang</th>
                                <th data-sortable="true">Penerbit</th>
                                <th data-sortable="true">Tahun</th>
                                <th data-sortable="true">Jumlah</th>
                                <th data-sortable="true">Kategori</th>
                                <th data-sortable="true">Rak</th>
                                <th data-sortable="true">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 0;
                            foreach($data_buku as $data){
                            ?>
                            <tr>
                                <td data-sortable="true"><?= $no=$no+1;?></td>
                                <td data-sortable="true" class="text-center">
                                    <?php if ($data['cover_buku'] != "") : ?>
                                        <img src="<?= base_url('Assets/CoverBuku/' . $data['cover_buku']); ?>" width="60px" style="border-radius: 4px; border: 1px solid #ddd;" alt="Cover">
                                    <?php else : ?>
                                        <span class="label label-default">No Cover</span>
                                    <?php endif; ?>
                                </td>
                                <td data-sortable="true"><?= $data['judul_buku'];?></td>
                                <td data-sortable="true" class="text-center">
                                    <?php if ($data['e_book'] != "") : ?>
                                        <a href="<?= base_url('Assets/E-Book/' . $data['e_book']); ?>" target="_blank" class="btn btn-xs btn-danger">
                                            <span class="glyphicon glyphicon-file"></span> PDF
                                        </a>
                                    <?php else : ?>
                                        <span class="label label-default">No PDF</span>
                                    <?php endif; ?>
                                </td>
                                <td data-sortable="true"><?= $data['pengarang_buku'];?></td>
                                <td data-sortable="true"><?= $data['penerbit_buku'];?></td>
                                <td data-sortable="true"><?= $data['tahun_buku'];?></td>
                                <td data-sortable="true"><?= $data['jumlah_buku'];?></td>
                                <td data-sortable="true"><?= $data['nama_kategori'];?></td>
                                <td data-sortable="true"><?= $data['nama_rak'];?></td>
                                <td data-sortable="true">
                                    <a href="<?= base_url('admin/edit-buku/'.sha1($data['id_buku']));?>"><button type="button" class="btn btn-sm btn-success">Edit</button></a>
                                    <a href="#" onclick="doDelete('<?= sha1($data['id_buku']);?>')"><button type="button" class="btn btn-sm btn-danger">Hapus</button></a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div><!--/.row-->
</div><!--/.main-->

<script type="text/javascript">
    function doDelete(idDelete){
        swal({
            title : "Hapus Data Buku?",
            text : "Data ini akan terhapus secara permanen!!",
            icon : "warning",
            buttons : true,
            dangerMode : false,
        })
        .then(ok => {
            if(ok){
                window.location.href = '<?= base_url();?>/admin/hapus-buku/' + idDelete;
            }
            else{
                $(this).removeAttr('disabled')
            }
        })
    }
</script>