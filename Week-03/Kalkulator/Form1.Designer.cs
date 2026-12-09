namespace Kalkulator;

partial class Form1
{
    private System.ComponentModel.IContainer components = null!;
    private Label lblExpression = null!;
    private Label lblDisplay = null!;
    private TableLayoutPanel gridButtons = null!;

    protected override void Dispose(bool disposing)
    {
        if (disposing) components?.Dispose();
        base.Dispose(disposing);
    }

    private void InitializeComponent()
    {
        components = new System.ComponentModel.Container();
        lblExpression = new Label();
        lblDisplay = new Label();
        gridButtons = new TableLayoutPanel();
        SuspendLayout();

        lblExpression.Dock = DockStyle.Top;
        lblExpression.Height = 28;
        lblExpression.TextAlign = ContentAlignment.BottomRight;
        lblExpression.Font = new Font("Segoe UI", 11F);
        lblExpression.ForeColor = Color.Gray;
        lblExpression.Padding = new Padding(0, 0, 10, 0);

        lblDisplay.Dock = DockStyle.Top;
        lblDisplay.Height = 64;
        lblDisplay.TextAlign = ContentAlignment.MiddleRight;
        lblDisplay.Font = new Font("Segoe UI", 28F, FontStyle.Bold);
        lblDisplay.Padding = new Padding(0, 0, 10, 0);
        lblDisplay.Text = "0";

        gridButtons.Dock = DockStyle.Fill;
        gridButtons.ColumnCount = 4;
        gridButtons.RowCount = 5;
        gridButtons.Padding = new Padding(6);
        for (int i = 0; i < 4; i++) gridButtons.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 25F));
        for (int i = 0; i < 5; i++) gridButtons.RowStyles.Add(new RowStyle(SizeType.Percent, 20F));

        AutoScaleDimensions = new SizeF(7F, 15F);
        AutoScaleMode = AutoScaleMode.Font;
        ClientSize = new Size(340, 460);
        MinimumSize = new Size(300, 420);
        Controls.Add(gridButtons);
        Controls.Add(lblDisplay);
        Controls.Add(lblExpression);
        KeyPreview = true;
        Text = "Kalkulator Sederhana";
        StartPosition = FormStartPosition.CenterScreen;
        ResumeLayout(false);
    }
}
