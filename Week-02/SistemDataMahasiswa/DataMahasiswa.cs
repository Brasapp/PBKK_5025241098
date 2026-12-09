using System;
using System.Collections.Generic;
using System.Linq;

namespace SistemDataMahasiswa
{
    /// <summary>Penyimpanan data mahasiswa di memori (List) beserta aturan validasinya.</summary>
    public class DataMahasiswa
    {
        private readonly List<Mahasiswa> _data = new List<Mahasiswa>();

        public IReadOnlyList<Mahasiswa> Semua => _data;

        /// <returns>null jika berhasil, atau pesan kesalahan.</returns>
        public string Tambah(Mahasiswa m)
        {
            if (string.IsNullOrWhiteSpace(m.Nim) || string.IsNullOrWhiteSpace(m.Nama) || string.IsNullOrWhiteSpace(m.Jurusan))
                return "NIM, nama, dan jurusan wajib diisi.";
            if (!m.Nim.All(char.IsDigit))
                return "NIM hanya boleh berisi angka.";
            if (m.Ipk < 0 || m.Ipk > 4)
                return "IPK harus di antara 0.00 dan 4.00.";
            if (Cari(m.Nim) != null)
                return $"Mahasiswa dengan NIM {m.Nim} sudah terdaftar.";

            _data.Add(m);
            return null;
        }

        public Mahasiswa Cari(string nim) =>
            _data.FirstOrDefault(m => string.Equals(m.Nim, nim?.Trim(), StringComparison.OrdinalIgnoreCase));

        /// <summary>Cari berdasarkan potongan nama (tidak peka huruf besar/kecil).</summary>
        public List<Mahasiswa> CariNama(string kata) =>
            _data.Where(m => m.Nama.IndexOf(kata ?? "", StringComparison.OrdinalIgnoreCase) >= 0).ToList();

        public bool Hapus(string nim)
        {
            Mahasiswa m = Cari(nim);
            return m != null && _data.Remove(m);
        }
    }
}
