using System.Configuration;
using Microsoft.Data.SqlClient;
using StudentRegistrationApp.Models;

namespace StudentRegistrationApp.Data;

/// <summary>
/// Akses data dengan ADO.NET murni (SqlConnection/SqlCommand/SqlDataReader).
/// Semua query memakai parameter (@nama) untuk mencegah SQL injection, dan
/// setiap koneksi/command/reader dibungkus "using" agar selalu ditutup.
/// </summary>
public class StudentRepository
{
    private readonly string _connectionString;

    public StudentRepository()
    {
        _connectionString = ConfigurationManager.ConnectionStrings["StudentRegistrationDB"]?.ConnectionString
            ?? throw new ConfigurationErrorsException("Connection string 'StudentRegistrationDB' tidak ada di App.config.");
    }

    private SqlConnection Open()
    {
        var connection = new SqlConnection(_connectionString);
        connection.Open();
        return connection;
    }

    public void TestConnection()
    {
        using SqlConnection _ = Open();
    }

    public List<StudyProgram> GetPrograms()
    {
        const string sql = "SELECT ProgramId, Code, Name FROM dbo.StudyPrograms ORDER BY Name";
        var list = new List<StudyProgram>();
        using SqlConnection conn = Open();
        using var cmd = new SqlCommand(sql, conn);
        using SqlDataReader reader = cmd.ExecuteReader();
        while (reader.Read())
            list.Add(new StudyProgram(reader.GetInt32(0), reader.GetString(1), reader.GetString(2)));
        return list;
    }

    public List<Student> GetStudents(string? keyword = null)
    {
        const string sql = @"
            SELECT s.StudentId, s.Nim, s.FullName, s.Email, s.Gender, s.BirthDate, s.ProgramId, p.Name,
                   (SELECT COUNT(*) FROM dbo.Registrations r WHERE r.StudentId = s.StudentId) AS CourseCount
            FROM dbo.Students s
            JOIN dbo.StudyPrograms p ON p.ProgramId = s.ProgramId
            WHERE @keyword IS NULL OR s.Nim LIKE @pattern OR s.FullName LIKE @pattern
            ORDER BY s.Nim";

        string? kw = string.IsNullOrWhiteSpace(keyword) ? null : keyword.Trim();
        var list = new List<Student>();
        using SqlConnection conn = Open();
        using var cmd = new SqlCommand(sql, conn);
        cmd.Parameters.AddWithValue("@keyword", (object?)kw ?? DBNull.Value);
        cmd.Parameters.AddWithValue("@pattern", kw is null ? DBNull.Value : "%" + EscapeLike(kw) + "%");
        using SqlDataReader r = cmd.ExecuteReader();
        while (r.Read())
        {
            list.Add(new Student
            {
                StudentId = r.GetInt32(0),
                Nim = r.GetString(1),
                FullName = r.GetString(2),
                Email = r.GetString(3),
                Gender = r.GetString(4),
                BirthDate = r.GetDateTime(5),
                ProgramId = r.GetInt32(6),
                ProgramName = r.GetString(7),
                CourseCount = r.GetInt32(8),
            });
        }
        return list;
    }

    public void Insert(Student s)
    {
        const string sql = @"INSERT INTO dbo.Students (Nim, FullName, Email, Gender, BirthDate, ProgramId)
                             VALUES (@nim, @name, @email, @gender, @birth, @program)";
        using SqlConnection conn = Open();
        using var cmd = new SqlCommand(sql, conn);
        AddStudentParameters(cmd, s);
        cmd.ExecuteNonQuery();
    }

    /// <returns>false jika data sudah tidak ada (dihapus pengguna lain).</returns>
    public bool Update(Student s)
    {
        const string sql = @"UPDATE dbo.Students
                             SET Nim = @nim, FullName = @name, Email = @email, Gender = @gender,
                                 BirthDate = @birth, ProgramId = @program
                             WHERE StudentId = @id";
        using SqlConnection conn = Open();
        using var cmd = new SqlCommand(sql, conn);
        AddStudentParameters(cmd, s);
        cmd.Parameters.AddWithValue("@id", s.StudentId);
        return cmd.ExecuteNonQuery() == 1;
    }

    /// <summary>Pendaftaran mata kuliah ikut terhapus (ON DELETE CASCADE).</summary>
    public bool Delete(int studentId)
    {
        using SqlConnection conn = Open();
        using var cmd = new SqlCommand("DELETE FROM dbo.Students WHERE StudentId = @id", conn);
        cmd.Parameters.AddWithValue("@id", studentId);
        return cmd.ExecuteNonQuery() == 1;
    }

    private static void AddStudentParameters(SqlCommand cmd, Student s)
    {
        cmd.Parameters.Add("@nim", System.Data.SqlDbType.Char, 10).Value = s.Nim;
        cmd.Parameters.Add("@name", System.Data.SqlDbType.NVarChar, 100).Value = s.FullName;
        cmd.Parameters.Add("@email", System.Data.SqlDbType.VarChar, 100).Value = s.Email;
        cmd.Parameters.Add("@gender", System.Data.SqlDbType.Char, 1).Value = s.Gender;
        cmd.Parameters.Add("@birth", System.Data.SqlDbType.Date).Value = s.BirthDate.Date;
        cmd.Parameters.Add("@program", System.Data.SqlDbType.Int).Value = s.ProgramId;
    }

    private static string EscapeLike(string text) =>
        text.Replace("[", "[[]").Replace("%", "[%]").Replace("_", "[_]");

    /// <summary>Terjemahkan error SQL Server ke pesan yang ramah pengguna.</summary>
    public static string Describe(SqlException ex) => ex.Number switch
    {
        2627 or 2601 when ex.Message.Contains("Email") => "Email sudah dipakai mahasiswa lain.",
        2627 or 2601 => "NIM sudah terdaftar.",
        547 => "Data melanggar relasi/constraint (mis. program studi tidak valid).",
        -2 or -1 or 2 or 26 or 53 => "Tidak dapat terhubung ke SQL Server. Periksa connection string di App.config dan pastikan service SQL Server berjalan.",
        4060 => "Database StudentRegistrationDB belum ada. Jalankan skrip di folder Database/ terlebih dahulu.",
        _ => $"Kesalahan database ({ex.Number}): {ex.Message}",
    };
}
