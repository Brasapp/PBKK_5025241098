using System;
using System.Globalization;

namespace SistemDataMahasiswa
{
    internal static class Program
    {
        private static readonly DataMahasiswa Data = new DataMahasiswa();

        private static void Main()
        {
            while (true)
            {
                Console.WriteLine();
                Console.WriteLine("===== SISTEM DATA MAHASISWA =====");
                Console.WriteLine("1. Tambah data mahasiswa");
                Console.WriteLine("2. Tampilkan semua data");
                Console.WriteLine("3. Cari mahasiswa (NIM / nama)");
                Console.WriteLine("4. Hapus data mahasiswa");
                Console.WriteLine("0. Keluar");
                Console.Write("Pilih menu: ");

                string pilihan = Console.ReadLine();
                if (pilihan == null) return; // input habis (EOF)

                switch (pilihan.Trim())
                {
                    case "1": Tambah(); break;
                    case "2": Tampil(); break;
                    case "3": Cari(); break;
                    case "4": Hapus(); break;
                    case "0": Console.WriteLine("Terima kasih!"); return;
                    default: Console.WriteLine("Pilihan tidak valid."); break;
                }
            }
        }

        private static string Tanya(string label)
        {
            Console.Write(label);
            return (Console.ReadLine() ?? "").Trim();
        }

        private static void Tambah()
        {
            var m = new Mahasiswa
            {
                Nim = Tanya("NIM     : "),
                Nama = Tanya("Nama    : "),
                Jurusan = Tanya("Jurusan : ")
            };
            string ipkText = Tanya("IPK     : ").Replace(',', '.');
            if (!double.TryParse(ipkText, NumberStyles.Float, CultureInfo.InvariantCulture, out double ipk))
            {
                Console.WriteLine("Gagal: IPK harus berupa angka.");
                return;
            }
            m.Ipk = ipk;

            string error = Data.Tambah(m);
            Console.WriteLine(error == null ? "Data mahasiswa berhasil ditambahkan." : "Gagal: " + error);
        }

        private static void Tampil()
        {
            if (Data.Semua.Count == 0)
            {
                Console.WriteLine("Belum ada data mahasiswa.");
                return;
            }
            Console.WriteLine($"{"NIM",-12} {"Nama",-25} {"Jurusan",-20} {"IPK",4}");
            Console.WriteLine(new string('-', 64));
            foreach (Mahasiswa m in Data.Semua) Console.WriteLine(m);
            Console.WriteLine($"Total: {Data.Semua.Count} mahasiswa");
        }

        private static void Cari()
        {
            string kata = Tanya("Masukkan NIM atau nama: ");
            if (kata.Length == 0) { Console.WriteLine("Kata kunci tidak boleh kosong."); return; }

            Mahasiswa byNim = Data.Cari(kata);
            var hasil = byNim != null ? new System.Collections.Generic.List<Mahasiswa> { byNim } : Data.CariNama(kata);
            if (hasil.Count == 0) { Console.WriteLine($"Mahasiswa '{kata}' tidak ditemukan."); return; }
            foreach (Mahasiswa m in hasil) Console.WriteLine(m);
        }

        private static void Hapus()
        {
            string nim = Tanya("NIM yang akan dihapus: ");
            Console.WriteLine(Data.Hapus(nim)
                ? $"Data dengan NIM {nim} berhasil dihapus."
                : $"Mahasiswa dengan NIM {nim} tidak ditemukan.");
        }
    }
}
