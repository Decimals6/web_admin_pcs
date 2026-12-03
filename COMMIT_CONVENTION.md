# Panduan Standar Pesan Commit (Conventional Commits)

Dokumen ini berisi aturan penulisan pesan commit agar riwayat perubahan kode (Git history) rapi, mudah dilacak, dan konsisten.

---

## 1. Format Dasar

```text
<type>(<scope>): <deskripsi singkat>

[body - opsional]

[footer - opsional]
```

Contoh:
```text
feat(voucher): tambah fitur edit nomor, tanggal dokumentasi, dan item kas
```
```text
fix(kas): perbaiki kalkulasi saldo berantai saat hapus transaksi
```

---

## 2. Jenis-Jenis Commit (`<type>`)

| Type | Fungsi | Contoh Penggunaan |
| :--- | :--- | :--- |
| `feat` | Menambah fitur baru untuk user/sistem | `feat(voucher): tambah halaman edit voucher` |
| `fix` | Memperbaiki bug atau error | `fix(invoice): perbaiki perhitungan ongkir pada pelunasan hutang` |
| `refactor` | Mengubah struktur kode tanpa mengubah perilaku/fitur | `refactor(kas): sederhanakan query filter tanggal di getByDate` |
| `style` | Perubahan tampilan/formatting (spasi, indentasi, CSS/UI tanpa ubah logika) | `style(voucher): rapikan layout tombol aksi di tabel index` |
| `perf` | Meningkatkan performa atau efisiensi query/kode | `perf(laporan): tambahkan eager loading relasi kas pada voucher` |
| `docs` | Perubahan dokumentasi (`README.md`, `AGENT_RULES.md`, komentar kode) | `docs: update catatan technical debt pada AGENT_RULES.md` |
| `chore` | Tugas rutin, konfigurasi, update dependency, atau file non-aplikasi | `chore: update .gitignore dan konfigurasi env example` |
| `test` | Menambah atau memperbaiki unit/feature test | `test(voucher): tambah test validasi update voucher` |
| `build` | Perubahan pada build system atau asset bundler (Vite, Mix, NPM) | `build: update konfigurasi vite untuk aset adminlte` |
| `ci` | Perubahan konfigurasi CI/CD atau workflow otomatis | `ci: tambah workflow pengecekan syntax php otomatis` |
| `revert` | Membatalkan commit sebelumnya | `revert: kembalikan perubahan pada KasController` |

---

## 3. Penulisan Scope (`<scope>`)

`<scope>` bersifat opsional, tetapi sangat disarankan untuk menandai modul yang diubah. Gunakan nama modul atau fitur utama:

- `auth`, `users`, `barang`, `suppliers`, `customers`
- `po`, `so`, `delivery-note`, `invoice`, `payment`, `hutang`, `piutang`
- `kas`, `voucher`, `absensi`, `gudang`, `mutasi`

---

## 4. Aturan Penulisan Deskripsi

1. Gunakan kalimat perintah (imperatif): tulis "tambah...", "perbaiki...", "hapus...", bukan "menambahkan..." atau "sudah diperbaiki...".
2. Huruf kecil di awal deskripsi: setelah titik dua (`:`), mulai dengan huruf kecil (`feat(kas): tambah validasi...`).
3. Tanpa tanda titik di akhir: jangan akhiri baris judul dengan tanda titik (`.`).
4. Singkat dan padat: usahakan baris pertama maksimal 50-72 karakter.
5. Satu commit = satu tujuan: hindari menggabungkan perbaikan bug di modul A dengan penambahan fitur di modul B dalam satu commit yang sama.

---

## 5. Contoh Penggunaan Lengkap (Dengan Body & Footer)

Jika perubahan cukup kompleks dan butuh penjelasan tambahan, tambahkan baris kosong setelah judul lalu tulis penjelasannya di bagian body:

```text
feat(voucher): tambah fitur edit dan ubah tanggal dokumentasi

- Tambah route dan controller editVoucher serta updateVoucher
- Izinkan perubahan created_at untuk menyesuaikan tanggal cetak PDF
- Sinkronisasi ulang relasi voucher_id pada tabel kas dengan DB::transaction
```

Jika ada perubahan besar yang merusak kompatibilitas lama (Breaking Change):

```text
refactor(delivery-note)!: wajibkan relasi order_id pada setiap surat jalan

BREAKING CHANGE: surat jalan tanpa referensi PO/SO tidak lagi diterima oleh sistem.
```
