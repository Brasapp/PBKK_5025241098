# Week 4 — Student Registration App (WPF)

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

| Path | Keterangan |
|---|---|
| `StudentRegistration.sln` | Solution Visual Studio |
| `StudentRegistration/App.xaml`, `App.xaml.cs` | Entry point aplikasi dan style global |
| `StudentRegistration/MainWindow.xaml`, `.xaml.cs` | Layout form + tabel, beserta event handler |
| `StudentRegistration/Models/Student.cs` | Model data mahasiswa |
| `StudentRegistration/Models/StudentValidator.cs` | Aturan validasi form |

## Fitur

- Layout XAML dengan `DockPanel`, `Grid`, `StackPanel` dan `ScrollViewer`: header, form di kiri, daftar di kanan.
- Form registrasi berisi NIM, nama lengkap, email, no. HP, program studi (`ComboBox`), jenis kelamin (`RadioButton`) dan tanggal lahir (`DatePicker`).
- Tombol **Daftar**: data divalidasi, lalu disimpan ke `ObservableCollection<Student>` dan langsung muncul di `DataGrid`.
- Tombol **Reset Form** hanya mengosongkan isian form; data yang sudah terdaftar tetap ada.
- Tombol **Hapus Terpilih** menghapus satu data setelah konfirmasi.
- Jumlah mahasiswa terdaftar ter-update otomatis.

### Validasi

- Field wajib yang kosong atau hanya berisi spasi.
- NIM harus 10 digit angka, dan tidak boleh sama dengan NIM yang sudah terdaftar.
- Nama hanya boleh berisi huruf (minimal 3 karakter).
- Format email harus valid.
- No. HP (opsional) harus berformat Indonesia (`08…` / `+628…`).
- Usia minimal 15 tahun.

Semua pesan kesalahan ditampilkan sekaligus di bawah form.

## Menjalankan

Butuh **.NET 8 SDK** (Windows).

```bash
dotnet run --project StudentRegistration
```
