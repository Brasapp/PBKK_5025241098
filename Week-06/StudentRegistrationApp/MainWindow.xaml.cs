using System.Configuration;
using System.Text.RegularExpressions;
using System.Windows;
using System.Windows.Controls;
using Microsoft.Data.SqlClient;
using StudentRegistrationApp.Data;
using StudentRegistrationApp.Models;

namespace StudentRegistrationApp;

public partial class MainWindow : Window
{
    private static readonly Regex NimRegex = new(@"^\d{10}$");
    private static readonly Regex EmailRegex = new(@"^[^@\s]+@[^@\s]+\.[^@\s]+$");

    private StudentRepository? _repo;
    private Student? _editing; // null = mode tambah

    public MainWindow() => InitializeComponent();

    private void Window_Loaded(object sender, RoutedEventArgs e)
    {
        try
        {
            _repo = new StudentRepository();
            _repo.TestConnection();
            cmbProgram.ItemsSource = _repo.GetPrograms();
            LoadStudents();
            txtStatus.Text = "Terhubung ke database StudentRegistrationDB";
        }
        catch (Exception ex) when (ex is SqlException or ConfigurationErrorsException)
        {
            string message = ex is SqlException sql ? StudentRepository.Describe(sql) : ex.Message;
            txtStatus.Text = "Tidak terhubung — " + message;
            panelForm.IsEnabled = false;
            MessageBox.Show(message, "Koneksi Database Gagal", MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    private void LoadStudents()
    {
        if (_repo is null) return;
        List<Student> students = _repo.GetStudents(txtSearch.Text);
        gridStudents.ItemsSource = students;
        txtCount.Text = $"{students.Count} mahasiswa ditampilkan";
    }

    /// <summary>Jalankan aksi database; tampilkan pesan ramah jika SQL Server menolak.</summary>
    private bool TryDb(Action action)
    {
        try
        {
            action();
            return true;
        }
        catch (SqlException ex)
        {
            MessageBox.Show(StudentRepository.Describe(ex), "Kesalahan Database", MessageBoxButton.OK, MessageBoxImage.Error);
            return false;
        }
    }

    private void BtnSave_Click(object sender, RoutedEventArgs e)
    {
        if (_repo is null) return;
        Student? student = ReadForm();
        if (student is null) return;

        bool saved = TryDb(() =>
        {
            if (_editing is null)
            {
                _repo.Insert(student);
            }
            else
            {
                student.StudentId = _editing.StudentId;
                if (!_repo.Update(student))
                    MessageBox.Show("Data tidak ditemukan (mungkin sudah dihapus).", "Ubah", MessageBoxButton.OK, MessageBoxImage.Warning);
            }
        });
        if (!saved) return;

        MessageBox.Show(_editing is null ? "Mahasiswa berhasil ditambahkan." : "Data mahasiswa berhasil diperbarui.",
            "Berhasil", MessageBoxButton.OK, MessageBoxImage.Information);
        ClearForm();
        TryDb(LoadStudents);
    }

    private void BtnDelete_Click(object sender, RoutedEventArgs e)
    {
        if (_repo is null || _editing is null) return;
        if (MessageBox.Show($"Hapus {_editing.FullName} ({_editing.Nim}) beserta data pendaftaran mata kuliahnya?",
                "Konfirmasi Hapus", MessageBoxButton.YesNo, MessageBoxImage.Question) != MessageBoxResult.Yes)
            return;

        int id = _editing.StudentId;
        if (TryDb(() => _repo.Delete(id)))
        {
            ClearForm();
            TryDb(LoadStudents);
        }
    }

    private void BtnClear_Click(object sender, RoutedEventArgs e) => ClearForm();

    private void BtnRefresh_Click(object sender, RoutedEventArgs e) => TryDb(LoadStudents);

    private void TxtSearch_TextChanged(object sender, TextChangedEventArgs e) => TryDb(LoadStudents);

    private void GridStudents_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        if (gridStudents.SelectedItem is not Student s) return;
        _editing = s;
        txtNim.Text = s.Nim;
        txtName.Text = s.FullName;
        txtEmail.Text = s.Email;
        cmbProgram.SelectedItem = (cmbProgram.ItemsSource as IEnumerable<StudyProgram>)?.FirstOrDefault(p => p.ProgramId == s.ProgramId);
        rbMale.IsChecked = s.Gender == "L";
        rbFemale.IsChecked = s.Gender == "P";
        dpBirthDate.SelectedDate = s.BirthDate;
        txtFormTitle.Text = "Ubah Mahasiswa";
        btnDelete.IsEnabled = true;
        txtErrors.Text = "";
    }

    /// <summary>Validasi input sebelum dikirim ke database; null jika tidak valid.</summary>
    private Student? ReadForm()
    {
        var errors = new List<string>();
        string nim = txtNim.Text.Trim(), name = txtName.Text.Trim(), email = txtEmail.Text.Trim();

        if (!NimRegex.IsMatch(nim)) errors.Add("NIM harus 10 digit angka.");
        if (name.Length < 3) errors.Add("Nama minimal 3 karakter.");
        if (!EmailRegex.IsMatch(email)) errors.Add("Format email tidak valid.");
        if (cmbProgram.SelectedItem is not StudyProgram program) { errors.Add("Program studi wajib dipilih."); program = null!; }
        string gender = rbMale.IsChecked == true ? "L" : rbFemale.IsChecked == true ? "P" : "";
        if (gender == "") errors.Add("Jenis kelamin wajib dipilih.");
        DateTime? birth = dpBirthDate.SelectedDate;
        if (birth is null) errors.Add("Tanggal lahir wajib diisi.");
        else if (birth > DateTime.Today.AddYears(-15)) errors.Add("Usia minimal 15 tahun.");

        txtErrors.Text = string.Join(Environment.NewLine, errors.Select(m => "• " + m));
        if (errors.Count > 0) return null;

        return new Student
        {
            Nim = nim, FullName = name, Email = email, Gender = gender,
            BirthDate = birth!.Value, ProgramId = program.ProgramId,
        };
    }

    private void ClearForm()
    {
        _editing = null;
        gridStudents.SelectedItem = null;
        txtNim.Clear();
        txtName.Clear();
        txtEmail.Clear();
        cmbProgram.SelectedIndex = -1;
        rbMale.IsChecked = rbFemale.IsChecked = false;
        dpBirthDate.SelectedDate = null;
        txtFormTitle.Text = "Tambah Mahasiswa";
        btnDelete.IsEnabled = false;
        txtErrors.Text = "";
    }
}
