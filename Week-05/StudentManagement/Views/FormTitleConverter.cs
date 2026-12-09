using System.Globalization;
using System.Windows.Data;

namespace StudentManagement.Views;

/// <summary>IsEditing (bool) → judul form.</summary>
public class FormTitleConverter : IValueConverter
{
    public object Convert(object value, Type targetType, object parameter, CultureInfo culture) =>
        value is true ? "Ubah Data Mahasiswa" : "Registrasi Mahasiswa Baru";

    public object ConvertBack(object value, Type targetType, object parameter, CultureInfo culture) =>
        throw new NotSupportedException();
}
