using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Globalization;
using System.Text.RegularExpressions;
using System.Windows;
using System.Windows.Data;
using System.Windows.Input;
using StudentManagement.Models;

namespace StudentManagement.ViewModels;

public class MainViewModel : ObservableObject
{
    private static readonly Regex NimRegex = new(@"^\d{10}$");
    private static readonly Regex EmailRegex = new(@"^[^@\s]+@[^@\s]+\.[^@\s]+$");

    private string _nim = "", _fullName = "", _email = "", _studyProgram = "", _batch = "", _gpa = "";
    private string _searchText = "", _message = "";
    private bool _isError;
    private Student? _selectedStudent;

    public MainViewModel()
    {
        StudentsView = CollectionViewSource.GetDefaultView(Students);
        StudentsView.Filter = o => Matches((Student)o);
        Students.CollectionChanged += (_, _) => RaiseStatistics();

        AddCommand = new RelayCommand(Add);
        UpdateCommand = new RelayCommand(Update, () => SelectedStudent is not null);
        DeleteCommand = new RelayCommand(Delete, () => SelectedStudent is not null);
        ClearCommand = new RelayCommand(ClearForm);

        // Data contoh agar tampilan tidak kosong saat pertama kali dibuka
        Students.Add(new Student { Nim = "5025241001", FullName = "Andi Pratama", Email = "andi@student.its.ac.id", StudyProgram = "Teknik Informatika", Batch = 2024, Gpa = 3.65m });
        Students.Add(new Student { Nim = "5026241002", FullName = "Siti Rahma", Email = "siti@student.its.ac.id", StudyProgram = "Sistem Informasi", Batch = 2024, Gpa = 3.82m });
    }

    /// <summary>Dialog konfirmasi; bisa diganti saat pengujian.</summary>
    public Func<string, bool> Confirm { get; set; } = text =>
        MessageBox.Show(text, "Konfirmasi", MessageBoxButton.YesNo, MessageBoxImage.Question) == MessageBoxResult.Yes;

    public ObservableCollection<Student> Students { get; } = new();
    public ICollectionView StudentsView { get; }
    public string[] StudyPrograms { get; } = { "Teknik Informatika", "Sistem Informasi", "Teknologi Informasi", "Rekayasa Perangkat Lunak" };

    public ICommand AddCommand { get; }
    public ICommand UpdateCommand { get; }
    public ICommand DeleteCommand { get; }
    public ICommand ClearCommand { get; }

    // ----- Form -----
    public string Nim { get => _nim; set => SetProperty(ref _nim, value); }
    public string FullName { get => _fullName; set => SetProperty(ref _fullName, value); }
    public string Email { get => _email; set => SetProperty(ref _email, value); }
    public string StudyProgram { get => _studyProgram; set => SetProperty(ref _studyProgram, value); }
    public string Batch { get => _batch; set => SetProperty(ref _batch, value); }
    public string Gpa { get => _gpa; set => SetProperty(ref _gpa, value); }

    public string Message { get => _message; private set => SetProperty(ref _message, value); }
    public bool IsError { get => _isError; private set => SetProperty(ref _isError, value); }

    public Student? SelectedStudent
    {
        get => _selectedStudent;
        set
        {
            if (!SetProperty(ref _selectedStudent, value)) return;
            OnPropertyChanged(nameof(IsEditing));
            if (value is null) return;
            Nim = value.Nim;
            FullName = value.FullName;
            Email = value.Email;
            StudyProgram = value.StudyProgram;
            Batch = value.Batch.ToString();
            Gpa = value.Gpa.ToString("0.00", CultureInfo.InvariantCulture);
            Message = "";
        }
    }

    public bool IsEditing => SelectedStudent is not null;

    // ----- Pencarian & statistik -----
    public string SearchText
    {
        get => _searchText;
        set { if (SetProperty(ref _searchText, value)) StudentsView.Refresh(); }
    }

    public int TotalStudents => Students.Count;
    public string AverageGpa => Students.Count == 0 ? "-" : Students.Average(s => s.Gpa).ToString("0.00", CultureInfo.InvariantCulture);
    public int ProgramCount => Students.Select(s => s.StudyProgram).Distinct().Count();

    private bool Matches(Student s) =>
        string.IsNullOrWhiteSpace(SearchText)
        || s.Nim.Contains(SearchText.Trim(), StringComparison.OrdinalIgnoreCase)
        || s.FullName.Contains(SearchText.Trim(), StringComparison.OrdinalIgnoreCase)
        || s.StudyProgram.Contains(SearchText.Trim(), StringComparison.OrdinalIgnoreCase);

    // ----- Commands -----
    private void Add()
    {
        if (!TryBuild(null, out Student? student)) return;
        Students.Add(student!);
        Notify($"{student!.FullName} berhasil ditambahkan.");
        ClearForm(keepMessage: true);
    }

    private void Update()
    {
        if (SelectedStudent is null) { Notify("Pilih mahasiswa yang akan diubah.", error: true); return; }
        if (!TryBuild(SelectedStudent, out Student? data)) return;

        SelectedStudent.Nim = data!.Nim;
        SelectedStudent.FullName = data.FullName;
        SelectedStudent.Email = data.Email;
        SelectedStudent.StudyProgram = data.StudyProgram;
        SelectedStudent.Batch = data.Batch;
        SelectedStudent.Gpa = data.Gpa;
        StudentsView.Refresh();
        RaiseStatistics();
        Notify($"Data {data.FullName} berhasil diperbarui.");
    }

    private void Delete()
    {
        if (SelectedStudent is null) { Notify("Pilih mahasiswa yang akan dihapus.", error: true); return; }
        Student target = SelectedStudent;
        if (!Confirm($"Hapus {target.FullName} ({target.Nim})?")) return;
        Students.Remove(target);
        ClearForm(keepMessage: true);
        Notify($"{target.FullName} berhasil dihapus.");
    }

    private void ClearForm() => ClearForm(keepMessage: false);

    private void ClearForm(bool keepMessage)
    {
        SelectedStudent = null;
        Nim = FullName = Email = StudyProgram = Batch = Gpa = "";
        if (!keepMessage) Message = "";
    }

    /// <summary>Validasi isi form; <paramref name="editing"/> dikecualikan dari cek duplikat NIM.</summary>
    private bool TryBuild(Student? editing, out Student? student)
    {
        student = null;
        var errors = new List<string>();
        string nim = Nim.Trim(), name = FullName.Trim(), email = Email.Trim();

        if (!NimRegex.IsMatch(nim)) errors.Add("NIM harus 10 digit angka.");
        else if (Students.Any(s => s.Nim == nim && !ReferenceEquals(s, editing))) errors.Add($"NIM {nim} sudah terdaftar.");
        if (name.Length < 3) errors.Add("Nama minimal 3 karakter.");
        if (!EmailRegex.IsMatch(email)) errors.Add("Format email tidak valid.");
        if (string.IsNullOrWhiteSpace(StudyProgram)) errors.Add("Program studi wajib dipilih.");
        if (!int.TryParse(Batch.Trim(), out int batch) || batch < 2000 || batch > DateTime.Today.Year)
            errors.Add($"Angkatan harus tahun 2000–{DateTime.Today.Year}.");
        if (!decimal.TryParse(Gpa.Trim().Replace(',', '.'), NumberStyles.Number, CultureInfo.InvariantCulture, out decimal gpa) || gpa < 0 || gpa > 4)
            errors.Add("IPK harus angka 0.00–4.00.");

        if (errors.Count > 0)
        {
            Notify(string.Join(Environment.NewLine, errors), error: true);
            return false;
        }
        student = new Student { Nim = nim, FullName = name, Email = email, StudyProgram = StudyProgram, Batch = batch, Gpa = gpa };
        return true;
    }

    private void Notify(string text, bool error = false)
    {
        IsError = error;
        Message = text;
    }

    private void RaiseStatistics()
    {
        OnPropertyChanged(nameof(TotalStudents));
        OnPropertyChanged(nameof(AverageGpa));
        OnPropertyChanged(nameof(ProgramCount));
    }
}
