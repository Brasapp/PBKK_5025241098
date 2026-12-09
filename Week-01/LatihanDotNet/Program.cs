using System;
using System.Globalization;

namespace LatihanDotNet
{
    /// <summary>
    /// Latihan Dasar .NET Framework (Pertemuan 1).
    /// Menampilkan informasi lingkungan .NET lalu menjalankan program sederhana:
    /// sapaan dan kalkulasi nilai rata-rata dari input pengguna.
    /// </summary>
    internal static class Program
    {
        private static void Main()
        {
            Console.WriteLine("=== Latihan Dasar .NET Framework ===");
            Console.WriteLine($"CLR version   : {Environment.Version}");
            Console.WriteLine($"OS            : {Environment.OSVersion}");
            Console.WriteLine($"64-bit proses : {Environment.Is64BitProcess}");
            Console.WriteLine();

            Console.Write("Masukkan nama Anda: ");
            string nama = Console.ReadLine()?.Trim();
            if (string.IsNullOrEmpty(nama)) nama = "Mahasiswa";
            Console.WriteLine($"Halo, {nama}! Selamat datang di PBKK.");

            Console.Write("Masukkan beberapa nilai dipisah spasi (mis. 80 90 75): ");
            string[] bagian = (Console.ReadLine() ?? "").Split(new[] { ' ' }, StringSplitOptions.RemoveEmptyEntries);

            double total = 0;
            int jumlah = 0;
            foreach (string b in bagian)
            {
                if (double.TryParse(b, NumberStyles.Float, CultureInfo.InvariantCulture, out double nilai))
                {
                    total += nilai;
                    jumlah++;
                }
                else
                {
                    Console.WriteLine($"  '{b}' bukan angka, dilewati.");
                }
            }

            Console.WriteLine(jumlah == 0
                ? "Tidak ada nilai valid yang dimasukkan."
                : $"Jumlah nilai: {jumlah}, rata-rata: {(total / jumlah).ToString("0.00", CultureInfo.InvariantCulture)}");
        }
    }
}
