using StudentManagement.ViewModels;

namespace StudentManagement.Models;

public class Student : ObservableObject
{
    private string _nim = "";
    private string _fullName = "";
    private string _email = "";
    private string _studyProgram = "";
    private int _batch;
    private decimal _gpa;

    public string Nim { get => _nim; set => SetProperty(ref _nim, value); }
    public string FullName { get => _fullName; set => SetProperty(ref _fullName, value); }
    public string Email { get => _email; set => SetProperty(ref _email, value); }
    public string StudyProgram { get => _studyProgram; set => SetProperty(ref _studyProgram, value); }
    public int Batch { get => _batch; set => SetProperty(ref _batch, value); }
    public decimal Gpa { get => _gpa; set => SetProperty(ref _gpa, value); }
}
