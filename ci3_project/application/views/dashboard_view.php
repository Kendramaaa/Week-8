<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Agrilink</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style1.css'); ?>">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Halo, <?= $this->session->userdata('username'); ?>!</h2>
            <a href="<?= base_url('auth/logout'); ?>" style="color: red;">Logout</a>
        </div>

        <div class="form-container">
            <h3><?= isset($edit_data) ? 'Form Edit Barang' : 'Form Kelola Barang'; ?></h3>
            
            <?= form_open_multipart('dashboard/aksi_simpan'); ?>
            <input type="hidden" name="id" value="<?= isset($edit_data['id']) ? $edit_data['id'] : ''; ?>">                

            <div class="form-grid">
                    <input type="text" name="nama_barang" placeholder="Nama Produk" value="<?= $edit_data['nama_barang'] ?? ''; ?>" required>
                    
                    <select name="kategori">
                        <option value="Sayuran" <?= (isset($edit_data) && $edit_data['kategori'] == 'Sayuran') ? 'selected' : ''; ?>>Sayuran</option>
                        <option value="Buah" <?= (isset($edit_data) && $edit_data['kategori'] == 'Buah') ? 'selected' : ''; ?>>Buah</option>
                    </select>

                    <input type="number" name="harga" placeholder="Harga" value="<?= $edit_data['harga'] ?? ''; ?>" required>
                    
                    <input type="number" name="stok" placeholder="Stok" value="<?= $edit_data['stok'] ?? ''; ?>" required>
                    
                    <input type="file" name="foto">
                    
                    <textarea name="deskripsi" class="full-width" placeholder="Deskripsi"><?= $edit_data['deskripsi'] ?? ''; ?></textarea>
                </div>

                <button type="submit" class="btn-submit btn-add">
                    <?= isset($edit_data) ? 'Update Data' : 'Simpan Data'; ?>
                </button>

                <?php if(isset($edit_data)): ?>
                    <a href="<?= base_url('dashboard'); ?>" style="margin-left: 10px; color: gray; text-decoration: none;">Batal Edit</a>
                <?php endif; ?>
            <?= form_close(); ?>
        </div>

        <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($produk)): ?>
                    <?php foreach($produk as $item): ?>
                    <tr>
                        <td style="text-align: center;">
                            <?php if(!empty($item['gambar'])): ?>
                                <img src="<?= base_url('uploads/'.$item['gambar']); ?>" width="50" style="border-radius: 5px;">
                            <?php else: ?>
                                <span>No Image</span>
                            <?php endif; ?>
                        </td>
                        
                        <td><?= $item['nama_barang']; ?></td>
                        <td><?= $item['kategori']; ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                        
                        <td style="text-align: center">
                            <a href="<?= base_url('index.php/dashboard?edit='.$item['id']); ?>" style="color: blue;">Edit</a> | 
                            <a href="<?= base_url('index.php/dashboard/hapus_data/'.$item['id']); ?>" style="color: red;">Hapus</a> 
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">Data produk di tabel data_barang masih kosong.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>