# Week 1 — Latihan Dasar .NET Framework

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

| Path | Keterangan |
|---|---|
| `LatihanDotNet.sln` | Solution Visual Studio |
| `LatihanDotNet/LatihanDotNet.csproj` | Project console yang menargetkan **.NET Framework 4.8** (`net48`) |
| `LatihanDotNet/Program.cs` | Entry point program |

## Deskripsi

Latihan pertama untuk menyiapkan lingkungan pengembangan .NET Framework dan memahami struktur solution/project.
Program console ini:

1. Menampilkan informasi lingkungan: versi CLR, sistem operasi, dan arsitektur proses (64-bit atau tidak).
2. Meminta nama pengguna lalu menampilkan sapaan.
3. Meminta beberapa nilai (dipisah spasi) lalu menghitung jumlah dan rata-ratanya. Input yang bukan angka dilewati dengan pesan.

## Menjalankan

**Visual Studio:** buka `LatihanDotNet.sln`, lalu tekan **F5**.

**CLI:**

```bash
dotnet build LatihanDotNet.sln
LatihanDotNet\bin\Debug\net48\LatihanDotNet.exe
```

Contoh keluaran:

```
=== Latihan Dasar .NET Framework ===
CLR version   : 4.0.30319.42000
...
Masukkan nama Anda: Bram
Halo, Bram! Selamat datang di PBKK.
Masukkan beberapa nilai dipisah spasi (mis. 80 90 75): 80 90 x 75
  'x' bukan angka, dilewati.
Jumlah nilai: 3, rata-rata: 81.67
```

> **Catatan versi framework:** project memakai format SDK-style dengan `<TargetFramework>net48</TargetFramework>`.
> Jika muncul error *reference assemblies for .NETFramework,Version=v4.8 were not found*, pasang
> **.NET Framework 4.8 Developer Pack** (atau workload *.NET desktop development* di Visual Studio Installer).
