<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 56px; left: 0; background: #fff; border-right: 1px solid #ddd; padding-top: 20px; }
        .main-content { margin-left: 250px; margin-top: 56px; padding: 30px; }
        .nav-link { color: #333; font-weight: 500; padding: 12px 20px; cursor: pointer; }
        .nav-link.active { background: #e7f1ff; color: #0d6efd; border-right: 4px solid #0d6efd; }
        .img-table { width: 45px; height: 45px; object-fit: cover; border-radius: 50%; }
        .img-artikel { width: 80px; height: 50px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container-fluid"><span class="navbar-brand h1 mb-0">Sistem Manajemen Blog (CMS)</span></div>
    </nav>

    <aside class="sidebar">
        <div class="px-4 mb-3 text-muted small fw-bold">MENU UTAMA</div>
        <nav class="nav flex-column">
            <a class="nav-link" id="m-penulis" onclick="pindahHalaman('penulis')">👤 Kelola Penulis</a>
            <a class="nav-link" id="m-artikel" onclick="pindahHalaman('artikel')">📄 Kelola Artikel</a>
            <a class="nav-link" id="m-kategori" onclick="pindahHalaman('kategori')">📁 Kategori Artikel</a>
        </nav>
    </aside>

    <main class="main-content" id="app"></main>

    <div class="modal fade" id="modalForm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="isi-modal" style="border-radius:15px;"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalEl = new bootstrap.Modal(document.getElementById('modalForm'));

        // --- CORE NAVIGATION ---
        function pindahHalaman(menu) {
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.getElementById('m-' + menu).classList.add('active');
            
            const app = document.getElementById('app');
            if (menu === 'penulis') {
                app.innerHTML = `
                    <div class="d-flex justify-content-between mb-4"><h4>Data Penulis</h4><button class="btn btn-primary" onclick="modalPenulis()">+ Tambah Penulis</button></div>
                    <div class="card shadow-sm"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-4">Foto</th><th>Nama</th><th>Username</th><th>Aksi</th></tr></thead><tbody id="tabel-penulis"></tbody></table></div>`;
                muatData('ambil_penulis.php', 'tabel-penulis', 'penulis');
            } else if (menu === 'kategori') {
                app.innerHTML = `
                    <div class="d-flex justify-content-between mb-4"><h4>Kategori Artikel</h4><button class="btn btn-primary" onclick="modalKategori()">+ Tambah Kategori</button></div>
                    <div class="card shadow-sm"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-4">Nama Kategori</th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody id="tabel-kategori"></tbody></table></div>`;
                muatData('ambil_kategori.php', 'tabel-kategori', 'kategori');
            } else if (menu === 'artikel') {
                app.innerHTML = `
                    <div class="d-flex justify-content-between mb-4"><h4>Daftar Artikel</h4><button class="btn btn-primary" onclick="modalArtikel()">+ Buat Artikel</button></div>
                    <div class="card shadow-sm"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-4">Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Aksi</th></tr></thead><tbody id="tabel-artikel"></tbody></table></div>`;
                muatData('ambil_artikel.php', 'tabel-artikel', 'artikel');
            }
        }

        // --- READ DATA ---
        async function muatData(url, targetId, tipe) {
            const res = await fetch(url);
            const data = await res.json();
            let html = '';
            data.forEach(d => {
                if (tipe === 'penulis') {
                    html += `<tr><td class="ps-4"><img src="uploads_penulis/${d.foto}" class="img-table"></td><td>${d.nama_depan} ${d.nama_belakang}</td><td>@${d.user_name}</td><td><button class="btn btn-sm btn-outline-primary me-1" onclick="modalPenulis(${d.id})">Edit</button><button class="btn btn-sm btn-outline-danger" onclick="hapusData('hapus_penulis.php?id=${d.id}', 'penulis')">Hapus</button></td></tr>`;
                } else if (tipe === 'kategori') {
                    html += `<tr><td class="ps-4 fw-bold">${d.nama_kategori}</td><td>${d.keterangan}</td><td><button class="btn btn-sm btn-outline-primary me-1" onclick="modalKategori(${d.id})">Edit</button><button class="btn btn-sm btn-outline-danger" onclick="hapusData('hapus_kategori.php?id=${d.id}', 'kategori')">Hapus</button></td></tr>`;
                } else if (tipe === 'artikel') {
                    html += `<tr><td class="ps-4"><img src="uploads_artikel/${d.gambar}" class="img-artikel"></td><td><b>${d.judul}</b><br><small class="text-muted">${d.hari_tanggal}</small></td><td><span class="badge bg-secondary">${d.nama_kategori}</span></td><td>${d.nama_depan}</td><td><button class="btn btn-sm btn-outline-primary me-1" onclick="modalArtikel(${d.id})">Edit</button><button class="btn btn-sm btn-outline-danger" onclick="hapusData('hapus_artikel.php?id=${d.id}', 'artikel')">Hapus</button></td></tr>`;
                }
            });
            document.getElementById(targetId).innerHTML = html || '<tr><td colspan="5" class="text-center p-4">Tidak ada data.</td></tr>';
        }

        // --- MODAL GENERATORS ---
        async function modalPenulis(id = null) {
            let data = { nama_depan:'', nama_belakang:'', user_name:'' };
            if(id) data = await (await fetch('ambil_satu_penulis.php?id='+id)).json();
            document.getElementById('isi-modal').innerHTML = `
                <form onsubmit="eksekusi(event, '${id ? 'update_penulis.php' : 'simpan_penulis.php'}', 'penulis')">
                    <div class="modal-header"><h5>${id ? 'Edit' : 'Tambah'} Penulis</h5></div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="${id||''}">
                        <div class="row g-2 mb-2"><div class="col"><input type="text" name="nama_depan" class="form-control" placeholder="Nama Depan" value="${data.nama_depan}" required></div><div class="col"><input type="text" name="nama_belakang" class="form-control" placeholder="Nama Belakang" value="${data.nama_belakang}" required></div></div>
                        <input type="text" name="username" class="form-control mb-2" placeholder="Username" value="${data.user_name}" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="${id ? 'Kosongkan jika tidak ganti' : 'Password'}" ${id ? '' : 'required'}>
                        <input type="file" name="foto" class="form-control">
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
                </form>`;
            modalEl.show();
        }

        async function modalKategori(id = null) {
            let data = { nama_kategori:'', keterangan:'' };
            if(id) data = await (await fetch('ambil_satu_kategori.php?id='+id)).json();
            document.getElementById('isi-modal').innerHTML = `
                <form onsubmit="eksekusi(event, '${id ? 'update_kategori.php' : 'simpan_kategori.php'}', 'kategori')">
                    <div class="modal-header"><h5>${id ? 'Edit' : 'Tambah'} Kategori</h5></div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="${id||''}">
                        <input type="text" name="nama_kategori" class="form-control mb-2" placeholder="Nama Kategori" value="${data.nama_kategori}" required>
                        <textarea name="keterangan" class="form-control" placeholder="Keterangan">${data.keterangan}</textarea>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
                </form>`;
            modalEl.show();
        }

        async function modalArtikel(id = null) {
            let data = { judul:'', isi:'', id_penulis:'', id_kategori:'' };
            if(id) data = await (await fetch('ambil_satu_artikel.php?id='+id)).json();
            
            const penulises = await (await fetch('ambil_penulis.php')).json();
            const kategories = await (await fetch('ambil_kategori.php')).json();

            document.getElementById('isi-modal').innerHTML = `
                <form onsubmit="eksekusi(event, '${id ? 'update_artikel.php' : 'simpan_artikel.php'}', 'artikel')">
                    <div class="modal-header"><h5>${id ? 'Edit' : 'Tambah'} Artikel</h5></div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="${id||''}">
                        <input type="text" name="judul" class="form-control mb-2" placeholder="Judul Artikel" value="${data.judul}" required>
                        <div class="row g-2 mb-2">
                            <div class="col"><select name="id_penulis" class="form-select" required><option value="">Pilih Penulis</option>${penulises.map(p => `<option value="${p.id}" ${p.id == data.id_penulis ? 'selected' : ''}>${p.nama_depan}</option>`).join('')}</select></div>
                            <div class="col"><select name="id_kategori" class="form-select" required><option value="">Pilih Kategori</option>${kategories.map(k => `<option value="${k.id}" ${k.id == data.id_kategori ? 'selected' : ''}>${k.nama_kategori}</option>`).join('')}</select></div>
                        </div>
                        <textarea name="isi" class="form-control mb-2" rows="5" placeholder="Isi Artikel" required>${data.isi}</textarea>
                        <input type="file" name="gambar" class="form-control">
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Publish Artikel</button></div>
                </form>`;
            modalEl.show();
        }

        // --- EXECUTION HELPERS ---
        async function eksekusi(event, url, tipe) {
            event.preventDefault();
            const res = await fetch(url, { method:'POST', body:new FormData(event.target) });
            const hasil = await res.json();
            if(hasil.status === 'success') { modalEl.hide(); pindahHalaman(tipe); } else { alert(hasil.message); }
        }

        async function hapusData(url, tipe) {
            if(confirm('Yakin ingin menghapus?')) {
                const res = await fetch(url);
                const hasil = await res.json();
                if(hasil.status === 'success') { pindahHalaman(tipe); } else { alert(hasil.message); }
            }
        }

        pindahHalaman('penulis');
    </script>
</body>
</html>