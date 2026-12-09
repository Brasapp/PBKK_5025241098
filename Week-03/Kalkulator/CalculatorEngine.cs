using System.Globalization;

namespace Kalkulator;

/// <summary>
/// Logika kalkulator, terpisah dari tampilan (Form1) agar mudah diuji.
/// Memakai tipe decimal supaya 0.1 + 0.2 = 0.3 (tanpa galat pembulatan biner).
/// </summary>
public class CalculatorEngine
{
    private const int MaxDigits = 16;

    private decimal? _stored;          // operand kiri
    private char? _pendingOp;          // + - × ÷ yang menunggu operand kanan
    private bool _startNewEntry = true; // angka berikutnya mengganti layar

    public string Display { get; private set; } = "0";

    /// <summary>Ringkasan ekspresi, mis. "12 ×".</summary>
    public string Expression => _pendingOp is null || _stored is null ? "" : $"{Format(_stored.Value)} {_pendingOp}";

    public void InputDigit(char digit)
    {
        if (!char.IsDigit(digit)) throw new ArgumentException("Bukan digit.", nameof(digit));
        if (_startNewEntry)
        {
            Display = digit.ToString();
            _startNewEntry = false;
            return;
        }
        if (Display.Count(char.IsDigit) >= MaxDigits) return;
        Display = Display == "0" ? digit.ToString() : Display + digit;
    }

    public void InputDecimalPoint()
    {
        if (_startNewEntry)
        {
            Display = "0.";
            _startNewEntry = false;
            return;
        }
        if (!Display.Contains('.')) Display += "."; // cegah "1.2.3"
    }

    /// <summary>Operator berturut-turut (mis. "5 + ×") hanya mengganti operator terakhir.</summary>
    /// <exception cref="DivideByZeroException">Jika operasi tertunda adalah pembagian dengan nol.</exception>
    public void InputOperator(char op)
    {
        if ("+-×÷".IndexOf(op) < 0) throw new ArgumentException("Operator tidak dikenal.", nameof(op));

        if (_pendingOp is not null && _stored is not null && !_startNewEntry)
        {
            decimal result = Compute(_stored.Value, Current, _pendingOp.Value); // rantai: 2 + 3 × → 5 ×
            Display = Format(result);
        }
        _stored = Current;
        _pendingOp = op;
        _startNewEntry = true;
    }

    /// <exception cref="DivideByZeroException">Jika membagi dengan nol.</exception>
    public void Equals()
    {
        if (_pendingOp is null || _stored is null) return; // ekspresi belum lengkap: abaikan
        decimal result = Compute(_stored.Value, Current, _pendingOp.Value);
        Display = Format(result);
        _stored = null;
        _pendingOp = null;
        _startNewEntry = true;
    }

    public void Clear()
    {
        Display = "0";
        _stored = null;
        _pendingOp = null;
        _startNewEntry = true;
    }

    private decimal Current => decimal.Parse(Display.TrimEnd('.'), CultureInfo.InvariantCulture);

    private static decimal Compute(decimal a, decimal b, char op)
    {
        try
        {
            return op switch
            {
                '+' => a + b,
                '-' => a - b,
                '×' => a * b,
                '÷' when b == 0 => throw new DivideByZeroException("Tidak dapat membagi dengan nol."),
                '÷' => a / b,
                _ => throw new InvalidOperationException()
            };
        }
        catch (OverflowException)
        {
            throw new OverflowException("Hasil terlalu besar untuk ditampilkan.");
        }
    }

    private static string Format(decimal value) =>
        Math.Round(value, 10).ToString("0.##########", CultureInfo.InvariantCulture);
}
