namespace Kalkulator;

public partial class Form1 : Form
{
    private readonly CalculatorEngine _engine = new();

    // Tata letak tombol (baris demi baris). "C" = clear, "=" = sama dengan.
    private static readonly string[] ButtonKeys =
    {
        "C", "÷", "×", "-",
        "7", "8", "9", "+",
        "4", "5", "6", "=",
        "1", "2", "3", ".",
        "0",
    };

    public Form1()
    {
        InitializeComponent();
        for (int i = 0; i < ButtonKeys.Length; i++)
        {
            var button = new Button
            {
                Text = ButtonKeys[i],
                Dock = DockStyle.Fill,
                Font = new Font("Segoe UI", 16F),
                Margin = new Padding(4),
                BackColor = char.IsDigit(ButtonKeys[i][0]) || ButtonKeys[i] == "." ? Color.White : Color.Gainsboro,
            };
            button.Click += (_, _) => Press(button.Text);
            gridButtons.Controls.Add(button, i % 4, i / 4);
        }
        // tombol 0 dibuat selebar 4 kolom di baris terakhir
        gridButtons.SetColumnSpan(gridButtons.GetControlFromPosition(0, 4)!, 4);
        KeyPress += (_, e) => { if ("0123456789.+-*/=\r".Contains(e.KeyChar)) Press(MapKey(e.KeyChar)); };
        KeyDown += (_, e) => { if (e.KeyCode is Keys.Escape or Keys.Delete) Press("C"); };
    }

    private static string MapKey(char c) => c switch { '*' => "×", '/' => "÷", '\r' => "=", _ => c.ToString() };

    private void Press(string key)
    {
        try
        {
            switch (key)
            {
                case "C": _engine.Clear(); break;
                case "=": _engine.Equals(); break;
                case ".": _engine.InputDecimalPoint(); break;
                case "+" or "-" or "×" or "÷": _engine.InputOperator(key[0]); break;
                default: _engine.InputDigit(key[0]); break;
            }
        }
        catch (Exception ex) when (ex is DivideByZeroException or OverflowException)
        {
            MessageBox.Show(ex.Message, "Kesalahan Perhitungan", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            _engine.Clear(); // keadaan bersih setelah error
        }
        lblDisplay.Text = _engine.Display;
        lblExpression.Text = _engine.Expression;
    }
}
