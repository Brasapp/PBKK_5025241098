# Week 5 — Student Management System dengan WPF & MVVM

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

```
StudentManagement.sln
StudentManagement/
├── App.xaml / App.xaml.cs           entry point + resource global
├── MainWindow.xaml / .xaml.cs       View utama (code-behind kosong)
├── Models/Student.cs                Model (INotifyPropertyChanged)
├── ViewModels/
│   ├── ObservableObject.cs          basis INotifyPropertyChanged
│   ├── RelayCommand.cs              implementasi ICommand
│   └── MainViewModel.cs             state form, daftar, pencarian, statistik, command CRUD
└── Views/
    ├── StudentFormView.xaml         UserControl form registrasi/ubah
    └── FormTitleConverter.cs        IValueConverter judul form
```

## Penerapan MVVM

- **Model:** `Student` memberi notifikasi saat properti berubah, sehingga baris di `DataGrid` ikut ter-update setelah diedit.
- **ViewModel:** `MainViewModel` tidak mengenal kontrol UI. Ia hanya punya properti yang di-*binding* dan `ICommand` (Tambah, Simpan Perubahan, Hapus, Bersihkan).
- **View:** XAML murni dengan `{Binding}`. `MainWindow.xaml.cs` hanya berisi `InitializeComponent()`.
- `ObservableCollection<Student>` dibungkus `ICollectionView`, sehingga daftar, filter pencarian dan statistik (total, rata-rata IPK, jumlah prodi) selalu sinkron.

## Fitur dan validasi

- **CRUD:** tambah mahasiswa; pilih baris untuk mengisi form lalu **Simpan Perubahan**; **Hapus** dengan konfirmasi.
- Tombol **Simpan Perubahan** dan **Hapus** nonaktif (`CanExecute`) jika belum ada baris yang dipilih.
- **Validasi:** NIM 10 digit dan unik (saat edit, NIM milik sendiri tidak dianggap duplikat), nama minimal 3 karakter, format email, prodi wajib dipilih, angkatan 2000–tahun ini, IPK 0–4 (koma atau titik).
- Setelah tambah atau hapus, form dan pilihan baris dikosongkan supaya tetap sinkron dengan koleksi.
- Pencarian *live* berdasarkan NIM, nama atau prodi.

## Menjalankan

Butuh **.NET 8 SDK** (Windows).

```bash
dotnet run --project StudentManagement
```
