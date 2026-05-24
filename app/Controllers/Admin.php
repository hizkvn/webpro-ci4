<?php

namespace App\Controllers;

// Load Models - Semua diletakkan di sini
use App\Models\M_Admin;
use App\Models\M_Buku;
use App\Models\M_Anggota;
use App\Models\M_Kategori;
use App\Models\M_Rak;

class Admin extends BaseController
{   
    // --- BAGIAN LOGIN & AUTHENTICATION ---

    public function login()
    {
        return view('Backend/Login/login');
    }

    public function dashboard()
    {   
        if(session()->get('ses_id')=="" or session()->get('ses_user')=="" or session()->get('ses_level')==""){
            session()->setFlashdata('error','Silakan login terlebih dahulu!');
            ?>
            <script>
                document.location = "<?= base_url('admin/login-admin');?>";
            </script>
            <?php
        }
        else{
            echo view('Backend/Template/header');
            echo view('Backend/Template/sidebar');
            echo view('Backend/Login/dashboard_admin');
            echo view('Backend/Template/footer');
        }
    }   

    public function autentikasi(){
        $modelAdmin = new M_Admin; // proses inisasi model
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $cekUsername = $modelAdmin->getDataAdmin(['username_admin' => $username, 'is_delete_admin' => '0'])->getNumRows();
        if($cekUsername == 0){
            session()->setFlashdata('error', 'Username Tidak Ditemukan!');
            ?>
            <script>
                history.go(-1);
            </script>
            <?php
        }
        else{
            $dataUser = $modelAdmin->getDataAdmin(['username_admin' => $username, 'is_delete_admin' => '0'])->getRowArray();
            $passwordUser = $dataUser['password_admin'];

            $verifikasiPassword = password_verify($password, $passwordUser);
            if(!$verifikasiPassword){
                session()->setFlashdata('error', 'Password Tidak Sesuai!');
                ?>
                <script>
                    history.go(-1);
                </script>
                <?php
            }
            else{
                $dataSession = [
                    'ses_id' => $dataUser['id_admin'],
                    'ses_user' => $dataUser['nama_admin'],
                    'ses_level' => $dataUser['akses_level']
                ];
                session()->set($dataSession);
                session()->setFlashdata('success', 'Login Berhasil!');
                ?>
                <script>
                    document.location = "<?= base_url('admin/dashboard-admin');?>";
                </script>
                <?php
            }
        }
    }

    public function logout(){
        session()->remove(['ses_id', 'ses_user', 'ses_level']);
        session()->setFlashdata('info','Anda telah keluar dari sistem!');
        ?>
        <script>
            document.location = "<?= base_url('admin/login-admin');?>";
        </script>
        <?php
    }

    // --- BAGIAN MASTER DATA ADMIN ---

    public function input_data_admin(){
        if(session()->get('ses_id')==""){
            return redirect()->to(base_url('admin/login-admin'));
        }
        
        echo view('Backend/Template/header');
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterAdmin/input-admin');
        echo view('Backend/Template/footer');
    }

    public function simpan_data_admin(){
        $modelAdmin = new M_Admin;
        $nama = $this->request->getPost('nama');
        $username = $this->request->getPost('username');
        $level = $this->request->getPost('level');

        $cekUsername = $modelAdmin->getDataAdmin(['username_admin' => $username])->getNumRows();
        if($cekUsername > 0){
            session()->setFlashdata('error', 'Username sudah digunakan!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        } else {
            $hasil = $modelAdmin->autoNumber()->getRowArray();
            if(!$hasil){ $id = "ADM001"; }
            else {
                $kode = $hasil['id_admin'];
                $noUrut = (int) substr($kode, -3);
                $noUrut++;
                $id = "ADM".sprintf("%03s", $noUrut);
            }

            $dataSimpan = [
                'id_admin' => $id,
                'nama_admin' => $nama,
                'username_admin' => $username,
                'password_admin' => password_hash('pass_admin', PASSWORD_DEFAULT),
                'akses_level' => $level,
                'is_delete_admin' => '0'
            ];
            $modelAdmin->saveDataAdmin($dataSimpan);
            session()->setFlashdata('success', 'Data Admin Berhasil Ditambahkan!!');
            ?>
            <script>document.location = "<?= base_url('admin/master-data-admin');?>";</script>
            <?php
        }
    }

    public function master_data_admin(){
        $modelAdmin = new M_Admin;
        $uri = service('uri');
        $data['pages'] = $uri->getSegment(2);
        $data['data_user'] = $modelAdmin->getDataAdmin(['is_delete_admin' => '0', 'akses_level !=' => '1'])->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterAdmin/master-data-admin', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function edit_data_admin()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);
        $modelAdmin = new M_Admin;
        // Mengambil data admin dari table admin di database berdasarkan parameter yang dikirimkan
        $dataAdmin = $modelAdmin->getDataAdmin(['sha1(id_admin)' => $idEdit])->getRowArray();
        session()->set(['idUpdate' => $dataAdmin['id_admin']]);

        $page = $uri->getSegment(2);

        $data['page'] = $page;
        $data['web_title'] = "Edit Data Admin";
        $data['data_admin'] = $dataAdmin; // mengirim array data admin ke view

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterAdmin/edit-admin', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function update_admin()  
    {
        $modelAdmin = new M_Admin;
        $idUpdate = session()->get('idUpdate');
        $nama = $this->request->getPost('nama');
        $level = $this->request->getPost('level');

        if($nama=="" or $level==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>
                history.go(-1);
            </script>
            <?php
        }
        else{
            $dataUpdate = [
                'nama_admin' => $nama,
                'akses_level' => $level,
                'updated_at' => date("Y-m-d H:i:s")
            ];
            $whereUpdate = ['id_admin' => $idUpdate];

            $modelAdmin->updateDataAdmin($dataUpdate, $whereUpdate);
            session()->remove('idUpdate');
            session()->setFlashdata('success', 'Data Admin Berhasil Diperbaharui!');
            ?>
            <script>
                document.location = "<?= base_url('admin/master-data-admin');?>";
            </script>
            <?php
        }
    }

    public function hapus_data_admin()
    {
        $modelAdmin = new M_Admin;

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataUpdate = [
            'is_delete_admin' => '1',
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $whereUpdate = ['sha1(id_admin)' => $idHapus];
        $modelAdmin->updateDataAdmin($dataUpdate, $whereUpdate);
        session()->setFlashdata('success', 'Data Admin Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-admin');?>";
        </script>
        <?php
    }

    // --- BAGIAN MASTER DATA BUKU (BAB VI) ---

    public function master_buku()
    {
        $modelBuku = new M_Buku();
        $data['data_buku'] = $modelBuku->getDataBukuJoin()->getResultArray();
        $data['page'] = 'master_buku';
        $data['web_title'] = "Master Data Buku";

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterBuku/master-data-buku', $data); // Baris ini harus sesuai nama file
        echo view('Backend/Template/footer', $data);
    }

    public function input_buku()
    {
        $modelKategori = new M_Kategori;
        $modelRak = new M_Rak;
        $uri = service('uri');
        $page = $uri->getSegment(2);

        $data['page'] = $page;
        $data['web_title'] = "Input Data Buku";
        $data['data_kategori'] = $modelKategori->getDataKategori(['is_delete_kategori' => '0'])->getResultArray();
        $data['data_rak'] = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterBuku/input-buku', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function simpan_buku()
    {
        $modelBuku = new M_Buku;

        $judulBuku = $this->request->getPost('judul_buku');
        $pengarang = $this->request->getPost('pengarang');
        $penerbit = $this->request->getPost('penerbit');
        $tahun = $this->request->getPost('tahun');
        $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
        $kategoriBuku = $this->request->getPost('kategori_buku');
        $keterangan = $this->request->getPost('keterangan');
        $rak = $this->request->getPost('rak');

        if(!$this->validate([
            'cover_buku' => 'uploaded[cover_buku]|max_size[cover_buku, 1024]|ext_in[cover_buku,jpg,jpeg,png]',
        ])){
            session()->setFlashdata('error', "Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB");
            return redirect()->to('/admin/input-buku')->withInput();
        }

        if(!$this->validate([
            'e_book' => 'uploaded[e_book]|max_size[e_book, 10240]|ext_in[e_book,pdf]',
        ])){
            session()->setFlashdata('error', "Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB");
            return redirect()->to('/admin/input-buku')->withInput();
        }

        // Handle Cover Upload
        $coverBuku = $this->request->getFile('cover_buku');
        $ext1 = $coverBuku->getClientExtension();
        $namaFile1 = "Cover-Buku-".date("ymdHis").".".$ext1;
        $coverBuku->move('Assets/CoverBuku', $namaFile1);

        // Handle Ebook Upload
        $eBook = $this->request->getFile('e_book');
        $ext2 = $eBook->getClientExtension();
        $namaFile2 = "E-Book-".date("ymdHis").".".$ext2;
        $eBook->move('Assets/E-Book', $namaFile2);

        // Generate ID Buku
        $hasil = $modelBuku->autoNumber()->getRowArray();
        if(!$hasil){ $id = "BKU001"; }
        else {
            $kode = $hasil['id_buku'];
            $noUrut = (int) substr($kode, -3);
            $noUrut++;
            $id = "BKU".sprintf("%03s", $noUrut);
        }

        $dataSimpan = [
            'id_buku' => $id,
            'judul_buku' => $judulBuku,
            'pengarang_buku' => $pengarang,
            'penerbit_buku' => $penerbit,
            'tahun_buku' => $tahun,
            'jumlah_buku' => $jumlahEksemplar,
            'id_kategori' => $kategoriBuku,
            'id_rak' => $rak,
            'keterangan_buku' => $keterangan,
            'cover_buku' => $namaFile1,
            'e_book' => $namaFile2
        ];

        $modelBuku->saveDataBuku($dataSimpan);
        session()->setFlashdata('success', 'Data Buku Berhasil Ditambahkan!!');
        ?>
        <script>document.location = "<?= base_url('admin/master-buku');?>";</script>
        <?php
    }

    public function edit_buku()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);
        $modelBuku = new M_Buku();
        $modelKategori = new M_Kategori();
        $modelRak = new M_Rak();

        $dataBuku = $modelBuku->getDataBukuJoin(['sha1(id_buku)' => $idEdit])->getRowArray();

        if($dataBuku){
            session()->set(['idUpdateBuku' => $dataBuku['id_buku']]);
            $data['page'] = 'master_buku';
            $data['web_title'] = "Edit Data Buku";
            $data['data_buku'] = $dataBuku;
            $data['data_kategori'] = $modelKategori->getDataKategori(['is_delete_kategori' => '0'])->getResultArray();
            $data['data_rak'] = $modelRak->getDataRak(['is_delete_rak' => '0'])->getResultArray();

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterBuku/edit-buku', $data);
            echo view('Backend/Template/footer', $data);
        } else {
            return redirect()->to(base_url('admin/master-buku'));
        }
    }

    public function update_buku()
    {
        $modelBuku = new M_Buku();
        $idUpdate = session()->get('idUpdateBuku');
        
        $judulBuku = $this->request->getPost('judul_buku');
        $pengarang = $this->request->getPost('pengarang');
        $penerbit = $this->request->getPost('penerbit');
        $tahun = $this->request->getPost('tahun');
        $jumlahEksemplar = $this->request->getPost('jumlah_eksemplar');
        $kategoriBuku = $this->request->getPost('kategori_buku');
        $keterangan = $this->request->getPost('keterangan');
        $rak = $this->request->getPost('rak');

        if($judulBuku=="" || $pengarang=="" || $penerbit=="" || $tahun=="" || $jumlahEksemplar=="" || $kategoriBuku=="" || $rak==""){
            session()->setFlashdata('error', 'Isian wajib tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
            return;
        }

        // Get existing data to fetch the old cover name
        $existing = $modelBuku->getDataBuku(['id_buku' => $idUpdate])->getRowArray();
        $coverName = $existing ? $existing['cover_buku'] : "";
        $ebookName = $existing ? $existing['e_book'] : "";

        // Handle Cover Upload if a new one is uploaded
        $fileCover = $this->request->getFile('cover_buku');
        if ($fileCover && $fileCover->isValid() && !$fileCover->hasMoved()) {
            if(!$this->validate([
                'cover_buku' => 'max_size[cover_buku, 1024]|ext_in[cover_buku,jpg,jpeg,png]',
            ])){
                session()->setFlashdata('error', "Format file yang diizinkan : jpg, jpeg, png dengan maksimal ukuran 1 MB");
                return redirect()->to(base_url('admin/edit-buku/' . sha1($idUpdate)))->withInput();
            }
            // Delete old cover if exists
            if ($coverName != "" && file_exists(ROOTPATH . 'public/Assets/CoverBuku/' . $coverName)) {
                @unlink(ROOTPATH . 'public/Assets/CoverBuku/' . $coverName);
            }
            $ext1 = $fileCover->getClientExtension();
            $coverName = "Cover-Buku-".date("ymdHis").".".$ext1;
            $fileCover->move('Assets/CoverBuku', $coverName);
        }

        // Handle Ebook Upload if a new one is uploaded
        $fileEbook = $this->request->getFile('e_book');
        if ($fileEbook && $fileEbook->isValid() && !$fileEbook->hasMoved()) {
            if(!$this->validate([
                'e_book' => 'max_size[e_book, 10240]|ext_in[e_book,pdf]',
            ])){
                session()->setFlashdata('error', "Format file yang diizinkan : pdf dengan maksimal ukuran 10 MB");
                return redirect()->to(base_url('admin/edit-buku/' . sha1($idUpdate)))->withInput();
            }
            // Delete old ebook if exists
            if ($ebookName != "" && file_exists(ROOTPATH . 'public/Assets/E-Book/' . $ebookName)) {
                @unlink(ROOTPATH . 'public/Assets/E-Book/' . $ebookName);
            }
            $ext2 = $fileEbook->getClientExtension();
            $ebookName = "E-Book-".date("ymdHis").".".$ext2;
            $fileEbook->move('Assets/E-Book', $ebookName);
        }

        $dataUpdate = [
            'judul_buku' => $judulBuku,
            'pengarang_buku' => $pengarang,
            'penerbit_buku' => $penerbit,
            'tahun_buku' => $tahun,
            'jumlah_buku' => $jumlahEksemplar,
            'id_kategori' => $kategoriBuku,
            'id_rak' => $rak,
            'keterangan_buku' => $keterangan,
            'cover_buku' => $coverName,
            'e_book' => $ebookName,
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $whereUpdate = ['id_buku' => $idUpdate];
        $modelBuku->updateDataBuku($dataUpdate, $whereUpdate);
        session()->remove('idUpdateBuku');
        session()->setFlashdata('success', 'Data Buku Berhasil Diperbaharui!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-buku');?>";
        </script>
        <?php
    }

    public function hapus_buku()
    {
        $modelBuku = new M_Buku;

        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataHapus = $modelBuku->getDataBuku(['sha1(id_buku)' => $idHapus])->getRowArray();
        if (!$dataHapus) {
            $dataHapus = $modelBuku->getDataBuku(['id_buku' => $idHapus])->getRowArray();
        }

        if ($dataHapus) {
            // hapus file yang lama
            if ($dataHapus['cover_buku'] != "") {
                @unlink('Assets/CoverBuku/' . $dataHapus['cover_buku']);
                @unlink('Assets/Cover_buku/' . $dataHapus['cover_buku']);
            }
            if ($dataHapus['e_book'] != "") {
                @unlink('Assets/E-Book/' . $dataHapus['e_book']);
                @unlink('Assets/E-book/' . $dataHapus['e_book']);
            }
            $modelBuku->hapusDataBuku(['id_buku' => $dataHapus['id_buku']]);
        }

        session()->setFlashdata('success', 'Data Buku Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-buku');?>";
        </script>
        <?php
    }

    // --- BAGIAN MASTER DATA ANGGOTA ---

    public function master_data_anggota()
    {
        $modelAnggota = new M_Anggota;
        $uri = service('uri');
        $data['pages'] = $uri->getSegment(2);
        $data['data_anggota'] = $modelAnggota->getDataAnggota(['is_delete_anggota' => '0'])->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterAnggota/master-data-anggota', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function input_data_anggota()
    {
        if(session()->get('ses_id')==""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        echo view('Backend/Template/header');
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterAnggota/input-anggota');
        echo view('Backend/Template/footer');
    }

    public function simpan_data_anggota()
    {
        $modelAnggota = new M_Anggota;
        $nama = $this->request->getPost('nama');
        $alamat = $this->request->getPost('alamat');
        $no_telp = $this->request->getPost('no_telp');

        if($nama=="" or $alamat=="" or $no_telp==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        } else {
            $hasil = $modelAnggota->autoNumber()->getRowArray();
            if(!$hasil){ $id = "ANG001"; }
            else {
                $kode = $hasil['id_anggota'];
                $noUrut = (int) substr($kode, -3);
                $noUrut++;
                $id = "ANG".sprintf("%03s", $noUrut);
            }

            $dataSimpan = [
                'id_anggota' => $id,
                'nama_anggota' => $nama,
                'alamat_anggota' => $alamat,
                'no_telp_anggota' => $no_telp,
                'is_delete_anggota' => '0'
            ];
            $modelAnggota->saveDataAnggota($dataSimpan);
            session()->setFlashdata('success', 'Data Anggota Berhasil Ditambahkan!!');
            ?>
            <script>document.location = "<?= base_url('admin/master-data-anggota');?>";</script>
            <?php
        }
    }

    public function edit_data_anggota()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);
        $modelAnggota = new M_Anggota;
        $dataAnggota = $modelAnggota->getDataAnggota(['sha1(id_anggota)' => $idEdit])->getRowArray();

        if($dataAnggota){
            session()->set(['idUpdateAnggota' => $dataAnggota['id_anggota']]);
            $data['page'] = $uri->getSegment(2);
            $data['web_title'] = "Edit Data Anggota";
            $data['data_anggota'] = $dataAnggota;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterAnggota/edit-anggota', $data);
            echo view('Backend/Template/footer', $data);
        }
    }

    public function update_anggota()
    {
        $modelAnggota = new M_Anggota;
        $idUpdate = session()->get('idUpdateAnggota');
        $nama = $this->request->getPost('nama');
        $alamat = $this->request->getPost('alamat');
        $no_telp = $this->request->getPost('no_telp');

        if($nama=="" or $alamat=="" or $no_telp==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        }
        else{
            $dataUpdate = [
                'nama_anggota' => $nama,
                'alamat_anggota' => $alamat,
                'no_telp_anggota' => $no_telp,
                'updated_at' => date("Y-m-d H:i:s")
            ];
            $whereUpdate = ['id_anggota' => $idUpdate];

            $modelAnggota->updateDataAnggota($dataUpdate, $whereUpdate);
            session()->remove('idUpdateAnggota');
            session()->setFlashdata('success', 'Data Anggota Berhasil Diperbaharui!');
            ?>
            <script>
                document.location = "<?= base_url('admin/master-data-anggota');?>";
            </script>
            <?php
        }
    }

    public function hapus_data_anggota()
    {
        $modelAnggota = new M_Anggota;
        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $dataUpdate = [
            'is_delete_anggota' => '1',
            'updated_at' => date("Y-m-d H:i:s")
        ];

        $whereUpdate = ['sha1(id_anggota)' => $idHapus];
        $modelAnggota->updateDataAnggota($dataUpdate, $whereUpdate);
        session()->setFlashdata('success', 'Data Anggota Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-anggota');?>";
        </script>
        <?php
    }

    // --- BAGIAN MASTER DATA KATEGORI ---

    public function master_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $uri = service('uri');
        $data['pages'] = $uri->getSegment(2);
        $data['data_kategori'] = $modelKategori->getDataKategori()->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterKategori/master-data-kategori', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function input_data_kategori()
    {
        if(session()->get('ses_id')==""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        echo view('Backend/Template/header');
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterKategori/input-kategori');
        echo view('Backend/Template/footer');
    }

    public function simpan_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $nama = $this->request->getPost('nama');

        if($nama==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        } else {
            $dataSimpan = [
                'nama_kategori' => $nama
            ];
            $modelKategori->saveDataKategori($dataSimpan);
            session()->setFlashdata('success', 'Data Kategori Berhasil Ditambahkan!!');
            ?>
            <script>document.location = "<?= base_url('admin/master-data-kategori');?>";</script>
            <?php
        }
    }

    public function edit_data_kategori()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);
        $modelKategori = new M_Kategori;
        $dataKategori = $modelKategori->getDataKategori(['sha1(id_kategori)' => $idEdit])->getRowArray();

        if($dataKategori){
            session()->set(['idUpdateKategori' => $dataKategori['id_kategori']]);
            $data['page'] = $uri->getSegment(2);
            $data['web_title'] = "Edit Data Kategori";
            $data['data_kategori'] = $dataKategori;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterKategori/edit-kategori', $data);
            echo view('Backend/Template/footer', $data);
        }
    }

    public function update_kategori()
    {
        $modelKategori = new M_Kategori;
        $idUpdate = session()->get('idUpdateKategori');
        $nama = $this->request->getPost('nama');

        if($nama==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        }
        else{
            $dataUpdate = [
                'nama_kategori' => $nama
            ];
            $whereUpdate = ['id_kategori' => $idUpdate];

            $modelKategori->updateDataKategori($dataUpdate, $whereUpdate);
            session()->remove('idUpdateKategori');
            session()->setFlashdata('success', 'Data Kategori Berhasil Diperbaharui!');
            ?>
            <script>
                document.location = "<?= base_url('admin/master-data-kategori');?>";
            </script>
            <?php
        }
    }

    public function hapus_data_kategori()
    {
        $modelKategori = new M_Kategori;
        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $whereUpdate = ['sha1(id_kategori)' => $idHapus];
        $modelKategori->deleteDataKategori($whereUpdate);
        session()->setFlashdata('success', 'Data Kategori Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-kategori');?>";
        </script>
        <?php
    }

    // --- BAGIAN MASTER DATA RAK ---

    public function master_data_rak()
    {
        $modelRak = new M_Rak;
        $uri = service('uri');
        $data['pages'] = $uri->getSegment(2);
        $data['data_rak'] = $modelRak->getDataRak()->getResultArray();

        echo view('Backend/Template/header', $data);
        echo view('Backend/Template/sidebar', $data);
        echo view('Backend/MasterRak/master-data-rak', $data);
        echo view('Backend/Template/footer', $data);
    }

    public function input_data_rak()
    {
        if(session()->get('ses_id')==""){
            return redirect()->to(base_url('admin/login-admin'));
        }

        echo view('Backend/Template/header');
        echo view('Backend/Template/sidebar');
        echo view('Backend/MasterRak/input-rak');
        echo view('Backend/Template/footer');
    }

    public function simpan_data_rak()
    {
        $modelRak = new M_Rak;
        $nama = $this->request->getPost('nama');

        if($nama==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        } else {
            $dataSimpan = [
                'nama_rak' => $nama
            ];
            $modelRak->saveDataRak($dataSimpan);
            session()->setFlashdata('success', 'Data Rak Berhasil Ditambahkan!!');
            ?>
            <script>document.location = "<?= base_url('admin/master-data-rak');?>";</script>
            <?php
        }
    }

    public function edit_data_rak()
    {
        $uri = service('uri');
        $idEdit = $uri->getSegment(3);
        $modelRak = new M_Rak;
        $dataRak = $modelRak->getDataRak(['sha1(id_rak)' => $idEdit])->getRowArray();

        if($dataRak){
            session()->set(['idUpdateRak' => $dataRak['id_rak']]);
            $data['page'] = $uri->getSegment(2);
            $data['web_title'] = "Edit Data Rak";
            $data['data_rak'] = $dataRak;

            echo view('Backend/Template/header', $data);
            echo view('Backend/Template/sidebar', $data);
            echo view('Backend/MasterRak/edit-rak', $data);
            echo view('Backend/Template/footer', $data);
        }
    }

    public function update_rak()
    {
        $modelRak = new M_Rak;
        $idUpdate = session()->get('idUpdateRak');
        $nama = $this->request->getPost('nama');

        if($nama==""){
            session()->setFlashdata('error', 'Isian tidak boleh kosong!!');
            ?>
            <script>history.go(-1);</script>
            <?php
        }
        else{
            $dataUpdate = [
                'nama_rak' => $nama
            ];
            $whereUpdate = ['id_rak' => $idUpdate];

            $modelRak->updateDataRak($dataUpdate, $whereUpdate);
            session()->remove('idUpdateRak');
            session()->setFlashdata('success', 'Data Rak Berhasil Diperbaharui!');
            ?>
            <script>
                document.location = "<?= base_url('admin/master-data-rak');?>";
            </script>
            <?php
        }
    }

    public function hapus_data_rak()
    {
        $modelRak = new M_Rak;
        $uri = service('uri');
        $idHapus = $uri->getSegment(3);

        $whereUpdate = ['sha1(id_rak)' => $idHapus];
        $modelRak->deleteDataRak($whereUpdate);
        session()->setFlashdata('success', 'Data Rak Berhasil Dihapus!');
        ?>
        <script>
            document.location = "<?= base_url('admin/master-data-rak');?>";
        </script>
        <?php
    }
}