namespace StudentRegistrationApp.Models;

public record StudyProgram(int ProgramId, string Code, string Name)
{
    public override string ToString() => $"{Code} - {Name}";
}
