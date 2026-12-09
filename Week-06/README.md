# Week 6 — Student Registration dengan SQL Server, WPF & ADO.NET

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

| Path | Keterangan |
|---|---|
| `Database/01_CreateDatabase.sql` | Membuat database `StudentRegistrationDB` dan tabel beserta PK, FK, UNIQUE, CHECK |
| `Database/02_SeedData.sql` | Data contoh |
| `Database/03_Queries.sql` | Contoh query T-SQL: JOIN, agregasi, insert/update/delete dalam transaksi |
| `StudentRegistrationApp.sln` | Solution WPF |
| `StudentRegistrationApp/App.config` | **Connection string** SQL Server |
| `StudentRegistrationApp/Data/StudentRepository.cs` | Akses data ADO.NET (`SqlConnection`, `SqlCommand`, `SqlDataReader`) |
| `StudentRegistrationApp/MainWindow.xaml(.cs)` | Tampilan dan event handler CRUD |
| `StudentRegistrationApp/Models/` | `Student`, `StudyProgram` |

## Skema database

```
StudyPrograms (ProgramId PK, Code UNIQUE, Name)
      1 ──< Students (StudentId PK, Nim UNIQUE, FullName, Email UNIQUE, Gender CHECK, BirthDate, ProgramId FK)
                 1 ──< Registrations (RegistrationId PK, StudentId FK ON DELETE CASCADE, CourseId FK, Semester)  >── 1 Courses (CourseId PK, Code UNIQUE, Name, Credits CHECK)
```

## Fitur aplikasi

- Saat dibuka, aplikasi tes koneksi lalu memuat daftar prodi dan mahasiswa (JOIN prodi + jumlah mata kuliah).
- **Create, Read, Update, Delete** data mahasiswa langsung ke SQL Server.
- Pencarian berdasarkan NIM atau nama dilakukan di database (`LIKE` dengan parameter).

### Keamanan dan penanganan error

- **Semua query memakai parameter** (`@nim`, `@name`, ...), sehingga aman dari SQL injection.
- Koneksi, command dan reader selalu dibungkus `using`, jadi tertutup otomatis meskipun terjadi error.
- Input divalidasi sebelum query dijalankan: NIM 10 digit, nama, email, prodi, jenis kelamin, tanggal lahir.
- Error SQL Server diterjemahkan menjadi pesan yang ramah:

| Kode | Pesan |
|---|---|
| 2627 / 2601 | NIM atau email sudah terdaftar |
| 547 | Data melanggar relasi atau constraint |
| 4060 | Database belum dibuat |

  Jika server tidak bisa dihubungi, aplikasi tetap terbuka dengan pesan *"Tidak dapat terhubung ke SQL Server"* dan form dinonaktifkan.

## Menjalankan

1. Buka **SSMS**, hubungkan ke instance SQL Server, lalu jalankan berurutan: `Database/01_CreateDatabase.sql` → `02_SeedData.sql` → `03_Queries.sql` (opsional).
2. Sesuaikan connection string di `StudentRegistrationApp/App.config`. Defaultnya `Server=.\SQLEXPRESS`; untuk LocalDB ganti menjadi `Server=(localdb)\MSSQLLocalDB`.
3. Jalankan aplikasinya (butuh **.NET 8 SDK**):

```bash
dotnet run --project StudentRegistrationApp
```
