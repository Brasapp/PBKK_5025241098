using System.Text.RegularExpressions;

namespace StudentRegistration.Models;

/// <summary>Aturan validasi form registrasi (dipisah dari UI supaya mudah diuji).</summary>
public static class StudentValidator
{
    private static readonly Regex NimRegex = new(@"^\d{10}$");
    private static readonly Regex EmailRegex = new(@"^[^@\s]+@[^@\s]+\.[^@\s]+$");
    private static readonly Regex PhoneRegex = new(@"^(\+62|0)8\d{7,11}$");
    private static readonly Regex NameRegex = new(@"^[\p{L} .'-]{3,100}$");

    /// <returns>Daftar pesan kesalahan; kosong jika data valid.</returns>
    public static List<string> Validate(Student s, IEnumerable<Student> existing)
    {
        var errors = new List<string>();

        if (string.IsNullOrWhiteSpace(s.Nim)) errors.Add("NIM wajib diisi.");
        else if (!NimRegex.IsMatch(s.Nim)) errors.Add("NIM harus 10 digit angka.");
        else if (existing.Any(e => e.Nim == s.Nim)) errors.Add($"NIM {s.Nim} sudah terdaftar.");

        if (string.IsNullOrWhiteSpace(s.FullName)) errors.Add("Nama lengkap wajib diisi.");
        else if (!NameRegex.IsMatch(s.FullName)) errors.Add("Nama hanya boleh berisi huruf (min. 3 karakter).");

        if (string.IsNullOrWhiteSpace(s.Email)) errors.Add("Email wajib diisi.");
        else if (!EmailRegex.IsMatch(s.Email)) errors.Add("Format email tidak valid.");

        if (!string.IsNullOrWhiteSpace(s.Phone) && !PhoneRegex.IsMatch(s.Phone))
            errors.Add("Nomor HP tidak valid (contoh: 081234567890).");

        if (string.IsNullOrWhiteSpace(s.StudyProgram)) errors.Add("Program studi wajib dipilih.");
        if (string.IsNullOrWhiteSpace(s.Gender)) errors.Add("Jenis kelamin wajib dipilih.");

        if (s.BirthDate == default) errors.Add("Tanggal lahir wajib diisi.");
        else if (s.BirthDate > DateTime.Today.AddYears(-15)) errors.Add("Usia minimal 15 tahun.");

        return errors;
    }
}
