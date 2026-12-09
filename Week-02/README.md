# Week 2 — Pengenalan .NET Framework: Hello World & Sistem Data Mahasiswa

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

| Path | Keterangan |
|---|---|
| `PengenalanDotNet.sln` | Solution berisi dua project |
| `HelloWorld/` | Program console **Hello World** (.NET Framework 4.8) |
| `SistemDataMahasiswa/` | Program console **Sistem Data Mahasiswa** (.NET Framework 4.8) |

## Sistem Data Mahasiswa

Data disimpan di memori (`List<Mahasiswa>`) dan dikelola melalui menu:

| Menu | Fungsi |
|---|---|
| 1. Tambah | Input NIM, nama, jurusan, IPK |
| 2. Tampilkan | Tabel semua mahasiswa beserta total |
| 3. Cari | Berdasarkan NIM (persis) atau potongan nama (tidak peka huruf besar/kecil) |
| 4. Hapus | Berdasarkan NIM |
| 0. Keluar | |

Struktur kode:

- `Mahasiswa.cs`: model data.
- `DataMahasiswa.cs`: penyimpanan dan aturan validasi (terpisah dari tampilan).
- `Program.cs`: menu console.

### Penanganan kasus khusus

- NIM, nama, atau jurusan kosong → ditolak.
- NIM bukan angka → ditolak.
- IPK bukan angka atau di luar 0–4 → ditolak. Koma juga diterima sebagai pemisah desimal (`3,5`).
- NIM sudah terdaftar → ditolak (tidak ada data ganda).
- Menampilkan saat data kosong → muncul pesan *"Belum ada data mahasiswa."*
- Mencari atau menghapus NIM yang tidak ada → muncul pesan *"tidak ditemukan"*.

## Menjalankan

**Visual Studio:** buka `PengenalanDotNet.sln`, klik kanan project → *Set as Startup Project*, lalu tekan **F5**.

**CLI:**

```bash
dotnet build PengenalanDotNet.sln
HelloWorld\bin\Debug\net48\HelloWorld.exe
SistemDataMahasiswa\bin\Debug\net48\SistemDataMahasiswa.exe
```
