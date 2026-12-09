namespace KreatorPostaci
{
    partial class Form1
    {
        /// <summary>
        ///  Required designer variable.
        /// </summary>
        private System.ComponentModel.IContainer components = null;

        /// <summary>
        ///  Clean up any resources being used.
        /// </summary>
        /// <param name="disposing">true if managed resources should be disposed; otherwise, false.</param>
        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        #region Windows Form Designer generated code

        /// <summary>
        ///  Required method for Designer support - do not modify
        ///  the contents of this method with the code editor.
        /// </summary>
        private void InitializeComponent()
        {
            lblNick = new Label();
            txtNick = new TextBox();
            lblKlasa = new Label();
            cmbKlasa = new ComboBox();
            lblInfo1 = new Label();
            tbSila = new TrackBar();
            lblMagia = new Label();
            lblSila = new Label();
            tbMagia = new TrackBar();
            lblPozostaloPunktow = new Label();
            groupBox1 = new GroupBox();
            radioBtnTrudny = new RadioButton();
            radioBtnNormalny = new RadioButton();
            radioBtnLatwy = new RadioButton();
            chbRegulamin = new CheckBox();
            btnStworz = new Button();
            ((System.ComponentModel.ISupportInitialize)tbSila).BeginInit();
            ((System.ComponentModel.ISupportInitialize)tbMagia).BeginInit();
            groupBox1.SuspendLayout();
            SuspendLayout();
            // 
            // lblNick
            // 
            lblNick.AutoSize = true;
            lblNick.Location = new Point(20, 19);
            lblNick.Name = "lblNick";
            lblNick.Size = new Size(34, 15);
            lblNick.TabIndex = 0;
            lblNick.Text = "Nick:";
            // 
            // txtNick
            // 
            txtNick.Location = new Point(87, 16);
            txtNick.Name = "txtNick";
            txtNick.Size = new Size(217, 23);
            txtNick.TabIndex = 1;
            // 
            // lblKlasa
            // 
            lblKlasa.AutoSize = true;
            lblKlasa.Location = new Point(20, 62);
            lblKlasa.Name = "lblKlasa";
            lblKlasa.Size = new Size(37, 15);
            lblKlasa.TabIndex = 2;
            lblKlasa.Text = "Klasa:";
            // 
            // cmbKlasa
            // 
            cmbKlasa.DropDownStyle = ComboBoxStyle.DropDownList;
            cmbKlasa.FormattingEnabled = true;
            cmbKlasa.Location = new Point(87, 59);
            cmbKlasa.Name = "cmbKlasa";
            cmbKlasa.Size = new Size(217, 23);
            cmbKlasa.TabIndex = 3;
            // 
            // lblInfo1
            // 
            lblInfo1.AutoSize = true;
            lblInfo1.Location = new Point(20, 97);
            lblInfo1.Name = "lblInfo1";
            lblInfo1.Size = new Size(110, 15);
            lblInfo1.TabIndex = 4;
            lblInfo1.Text = "Rozdaj 10 punktów:";
            // 
            // tbSila
            // 
            tbSila.Location = new Point(87, 127);
            tbSila.Name = "tbSila";
            tbSila.Size = new Size(217, 45);
            tbSila.TabIndex = 5;
            tbSila.TickStyle = TickStyle.None;
            // 
            // lblMagia
            // 
            lblMagia.AutoSize = true;
            lblMagia.Location = new Point(23, 157);
            lblMagia.Name = "lblMagia";
            lblMagia.Size = new Size(43, 15);
            lblMagia.TabIndex = 7;
            lblMagia.Text = "Magia:";
            // 
            // lblSila
            // 
            lblSila.AutoSize = true;
            lblSila.Location = new Point(23, 127);
            lblSila.Name = "lblSila";
            lblSila.Size = new Size(28, 15);
            lblSila.TabIndex = 6;
            lblSila.Text = "Siła:";
            // 
            // tbMagia
            // 
            tbMagia.Location = new Point(87, 157);
            tbMagia.Name = "tbMagia";
            tbMagia.Size = new Size(217, 45);
            tbMagia.TabIndex = 8;
            tbMagia.TickStyle = TickStyle.None;
            tbMagia.ValueChanged += tbMagia_ValueChanged;
            // 
            // lblPozostaloPunktow
            // 
            lblPozostaloPunktow.AutoSize = true;
            lblPozostaloPunktow.Location = new Point(23, 187);
            lblPozostaloPunktow.Name = "lblPozostaloPunktow";
            lblPozostaloPunktow.Size = new Size(126, 15);
            lblPozostaloPunktow.TabIndex = 9;
            lblPozostaloPunktow.Text = "Pozostało punktów: 10";
            // 
            // groupBox1
            // 
            groupBox1.Controls.Add(radioBtnTrudny);
            groupBox1.Controls.Add(radioBtnNormalny);
            groupBox1.Controls.Add(radioBtnLatwy);
            groupBox1.Location = new Point(23, 208);
            groupBox1.Name = "groupBox1";
            groupBox1.Size = new Size(281, 57);
            groupBox1.TabIndex = 10;
            groupBox1.TabStop = false;
            groupBox1.Text = "Trudność";
            // 
            // radioBtnTrudny
            // 
            radioBtnTrudny.AutoSize = true;
            radioBtnTrudny.Location = new Point(213, 25);
            radioBtnTrudny.Name = "radioBtnTrudny";
            radioBtnTrudny.Size = new Size(62, 19);
            radioBtnTrudny.TabIndex = 2;
            radioBtnTrudny.TabStop = true;
            radioBtnTrudny.Text = "Trudny";
            radioBtnTrudny.UseVisualStyleBackColor = true;
            // 
            // radioBtnNormalny
            // 
            radioBtnNormalny.AutoSize = true;
            radioBtnNormalny.Location = new Point(101, 25);
            radioBtnNormalny.Name = "radioBtnNormalny";
            radioBtnNormalny.Size = new Size(78, 19);
            radioBtnNormalny.TabIndex = 1;
            radioBtnNormalny.TabStop = true;
            radioBtnNormalny.Text = "Normalny";
            radioBtnNormalny.UseVisualStyleBackColor = true;
            // 
            // radioBtnLatwy
            // 
            radioBtnLatwy.AutoSize = true;
            radioBtnLatwy.Location = new Point(6, 25);
            radioBtnLatwy.Name = "radioBtnLatwy";
            radioBtnLatwy.Size = new Size(56, 19);
            radioBtnLatwy.TabIndex = 0;
            radioBtnLatwy.TabStop = true;
            radioBtnLatwy.Text = "Łatwy";
            radioBtnLatwy.UseVisualStyleBackColor = true;
            // 
            // chbRegulamin
            // 
            chbRegulamin.AutoSize = true;
            chbRegulamin.Location = new Point(23, 271);
            chbRegulamin.Name = "chbRegulamin";
            chbRegulamin.Size = new Size(137, 19);
            chbRegulamin.TabIndex = 11;
            chbRegulamin.Text = "Akceptuję zasady gry";
            chbRegulamin.UseVisualStyleBackColor = true;
            // 
            // btnStworz
            // 
            btnStworz.Location = new Point(110, 296);
            btnStworz.Name = "btnStworz";
            btnStworz.Size = new Size(107, 43);
            btnStworz.TabIndex = 12;
            btnStworz.Text = "Stwórz postać";
            btnStworz.UseVisualStyleBackColor = true;
            // 
            // Form1
            // 
            AutoScaleDimensions = new SizeF(7F, 15F);
            AutoScaleMode = AutoScaleMode.Font;
            ClientSize = new Size(331, 351);
            Controls.Add(btnStworz);
            Controls.Add(chbRegulamin);
            Controls.Add(groupBox1);
            Controls.Add(lblPozostaloPunktow);
            Controls.Add(tbMagia);
            Controls.Add(lblMagia);
            Controls.Add(lblSila);
            Controls.Add(tbSila);
            Controls.Add(lblInfo1);
            Controls.Add(cmbKlasa);
            Controls.Add(lblKlasa);
            Controls.Add(txtNick);
            Controls.Add(lblNick);
            Name = "Form1";
            Text = "Kreator postaci";
            ((System.ComponentModel.ISupportInitialize)tbSila).EndInit();
            ((System.ComponentModel.ISupportInitialize)tbMagia).EndInit();
            groupBox1.ResumeLayout(false);
            groupBox1.PerformLayout();
            ResumeLayout(false);
            PerformLayout();
        }

        #endregion

        private Label lblNick;
        private TextBox txtNick;
        private Label lblKlasa;
        private ComboBox cmbKlasa;
        private Label lblInfo1;
        private TrackBar tbSila;
        private Label lblMagia;
        private Label lblSila;
        private TrackBar tbMagia;
        private Label lblPozostaloPunktow;
        private GroupBox groupBox1;
        private RadioButton radioBtnTrudny;
        private RadioButton radioBtnNormalny;
        private RadioButton radioBtnLatwy;
        private CheckBox chbRegulamin;
        private Button btnStworz;
    }
}
