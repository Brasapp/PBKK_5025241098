namespace StudentRegistrationApp.Models;

public class Student
{
    public int StudentId { get; set; }
    public string Nim { get; set; } = "";
    public string FullName { get; set; } = "";
    public string Email { get; set; } = "";
    public string Gender { get; set; } = "";
    public DateTime BirthDate { get; set; }
    public int ProgramId { get; set; }
    public string ProgramName { get; set; } = "";
    public int CourseCount { get; set; }
}
