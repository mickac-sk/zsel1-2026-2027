namespace KreatorPostaci
{
    public partial class Form1 : Form
    {
        private string[] klasy = { "Wojownik", "Mag", "Łotrzyk" };
        private int pktDoWydania = 10;
        private bool tbMagiaCzyKlikniete = false;
        public Form1()
        {
            InitializeComponent();
            foreach (string klasa in klasy)
            {
                cmbKlasa.Items.Add(klasa);
            }
            cmbKlasa.SelectedIndex = 0;
        }

        private void tbMagia_ValueChanged(object sender, EventArgs e)
        {
            pktDoWydania = pktDoWydania - tbMagia.Value;
            lblPozostaloPunktow.Text = $"Pozostało punktów: {pktDoWydania}";
        }
    }
}
