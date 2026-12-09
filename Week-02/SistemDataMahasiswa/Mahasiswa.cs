namespace SistemDataMahasiswa
{
    public class Mahasiswa
    {
        public string Nim { get; set; }
        public string Nama { get; set; }
        public string Jurusan { get; set; }
        public double Ipk { get; set; }

        public override string ToString() => $"{Nim,-12} {Nama,-25} {Jurusan,-20} {Ipk,4:0.00}";
    }
}
