# Week 3 — Aplikasi Kalkulator Sederhana (Windows Forms)

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

| Path | Keterangan |
|---|---|
| `Kalkulator.sln` | Solution Visual Studio |
| `Kalkulator/Program.cs` | Entry point WinForms |
| `Kalkulator/Form1.cs`, `Form1.Designer.cs` | Tampilan kalkulator dan event handler tombol |
| `Kalkulator/CalculatorEngine.cs` | Logika perhitungan (terpisah dari UI) |

## Fitur

- Layar hasil, ditambah baris ekspresi kecil (mis. `12 ×`) di atasnya.
- Tombol angka 0–9, titik desimal, operator **+ − × ÷**, **=** dan **C** (clear).
- Dukungan keyboard: angka, `. + - * /`, **Enter** untuk =, **Esc/Delete** untuk clear.
- Perhitungan memakai `decimal`, sehingga `0.1 + 0.2 = 0.3` (tanpa galat pembulatan).
- Operasi berantai: `2 + 3 × 4 =` dihitung `(2 + 3) × 4 = 20`, seperti kalkulator standar.

### Penanganan kasus khusus

| Kasus | Perilaku |
|---|---|
| Pembagian dengan nol | Ditangkap `try-catch`, ditampilkan lewat `MessageBox`, lalu kalkulator di-reset |
| Titik desimal ganda (`1.2.3`) | Titik kedua diabaikan → `1.23` |
| Operator berturut-turut (`5 + ×`) | Operator terakhir yang dipakai |
| `=` tanpa ekspresi lengkap | Diabaikan, tidak error |
| Hasil terlalu besar | Pesan error, lalu reset |

## Menjalankan

Butuh **.NET 8 SDK** (Windows).

```bash
dotnet run --project Kalkulator
```

Atau buka `Kalkulator.sln` di Visual Studio 2022, lalu tekan **F5**.
