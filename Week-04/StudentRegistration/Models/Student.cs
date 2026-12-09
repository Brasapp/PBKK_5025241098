namespace StudentRegistration.Models;

public class Student
{
    public string Nim { get; init; } = "";
    public string FullName { get; init; } = "";
    public string Email { get; init; } = "";
    public string Phone { get; init; } = "";
    public string StudyProgram { get; init; } = "";
    public string Gender { get; init; } = "";
    public DateTime BirthDate { get; init; }
    public DateTime RegisteredAt { get; init; } = DateTime.Now;
}
