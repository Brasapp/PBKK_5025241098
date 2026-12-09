using System.Collections.ObjectModel;
using System.Windows;
using System.Windows.Controls;
using StudentRegistration.Models;

namespace StudentRegistration;

public partial class MainWindow : Window
{
    private readonly ObservableCollection<Student> _students = new();

    public MainWindow()
    {
        InitializeComponent();
        gridStudents.ItemsSource = _students;
        _students.CollectionChanged += (_, _) => txtCount.Text = _students.Count.ToString();
    }

    private void BtnRegister_Click(object sender, RoutedEventArgs e)
    {
        var student = new Student
        {
            Nim = txtNim.Text.Trim(),
            FullName = txtName.Text.Trim(),
            Email = txtEmail.Text.Trim(),
            Phone = txtPhone.Text.Trim(),
            StudyProgram = (cmbProgram.SelectedItem as ComboBoxItem)?.Content?.ToString() ?? "",
            Gender = rbMale.IsChecked == true ? "L" : rbFemale.IsChecked == true ? "P" : "",
            BirthDate = dpBirthDate.SelectedDate ?? default,
        };

        List<string> errors = StudentValidator.Validate(student, _students);
        if (errors.Count > 0)
        {
            txtErrors.Text = string.Join(Environment.NewLine, errors.Select(m => "• " + m));
            return;
        }

        _students.Add(student);
        MessageBox.Show($"{student.FullName} ({student.Nim}) berhasil didaftarkan.", "Registrasi Berhasil",
            MessageBoxButton.OK, MessageBoxImage.Information);
        ResetForm(); // hanya mengosongkan form; data yang sudah terdaftar tetap
    }

    private void BtnReset_Click(object sender, RoutedEventArgs e) => ResetForm();

    private void BtnDelete_Click(object sender, RoutedEventArgs e)
    {
        if (gridStudents.SelectedItem is not Student selected)
        {
            MessageBox.Show("Pilih data mahasiswa terlebih dahulu.", "Hapus", MessageBoxButton.OK, MessageBoxImage.Warning);
            return;
        }
        if (MessageBox.Show($"Hapus {selected.FullName} ({selected.Nim})?", "Konfirmasi",
                MessageBoxButton.YesNo, MessageBoxImage.Question) == MessageBoxResult.Yes)
            _students.Remove(selected);
    }

    private void ResetForm()
    {
        txtNim.Clear();
        txtName.Clear();
        txtEmail.Clear();
        txtPhone.Clear();
        cmbProgram.SelectedIndex = -1;
        rbMale.IsChecked = rbFemale.IsChecked = false;
        dpBirthDate.SelectedDate = null;
        txtErrors.Text = "";
        txtNim.Focus();
    }
}
