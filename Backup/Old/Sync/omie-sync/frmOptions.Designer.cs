namespace br.com.vsisolucoes
{
    partial class frmOptions
    {
        /// <summary>
        /// Required designer variable.
        /// </summary>
        private System.ComponentModel.IContainer components = null;

        /// <summary>
        /// Clean up any resources being used.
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
        /// Required method for Designer support - do not modify
        /// the contents of this method with the code editor.
        /// </summary>
        private void InitializeComponent()
        {
            System.ComponentModel.ComponentResourceManager resources = new System.ComponentModel.ComponentResourceManager(typeof(frmOptions));
            this.label1 = new System.Windows.Forms.Label();
            this.btnSyncCondPgto = new System.Windows.Forms.Button();
            this.groupBox1 = new System.Windows.Forms.GroupBox();
            this.label7 = new System.Windows.Forms.Label();
            this.btnSyncTabelaPreco = new System.Windows.Forms.Button();
            this.label6 = new System.Windows.Forms.Label();
            this.btnSyncProduto = new System.Windows.Forms.Button();
            this.label5 = new System.Windows.Forms.Label();
            this.btnSyncCliente = new System.Windows.Forms.Button();
            this.label4 = new System.Windows.Forms.Label();
            this.btnSyncTransportadora = new System.Windows.Forms.Button();
            this.label3 = new System.Windows.Forms.Label();
            this.btnSyncVendedor = new System.Windows.Forms.Button();
            this.label2 = new System.Windows.Forms.Label();
            this.btnSyncFormaPgto = new System.Windows.Forms.Button();
            this.lblProgresso = new System.Windows.Forms.Label();
            this.btnLock = new System.Windows.Forms.Button();
            this.label8 = new System.Windows.Forms.Label();
            this.groupBox1.SuspendLayout();
            this.SuspendLayout();
            // 
            // label1
            // 
            this.label1.AutoSize = true;
            this.label1.Location = new System.Drawing.Point(18, 30);
            this.label1.Name = "label1";
            this.label1.Size = new System.Drawing.Size(144, 13);
            this.label1.TabIndex = 0;
            this.label1.Text = "1 - Condições de Pagamento";
            // 
            // btnSyncCondPgto
            // 
            this.btnSyncCondPgto.Location = new System.Drawing.Point(415, 25);
            this.btnSyncCondPgto.Name = "btnSyncCondPgto";
            this.btnSyncCondPgto.Size = new System.Drawing.Size(75, 23);
            this.btnSyncCondPgto.TabIndex = 1;
            this.btnSyncCondPgto.Text = "Sincronizar";
            this.btnSyncCondPgto.UseVisualStyleBackColor = true;
            this.btnSyncCondPgto.Click += new System.EventHandler(this.btnSyncCondPgto_Click);
            // 
            // groupBox1
            // 
            this.groupBox1.Controls.Add(this.label7);
            this.groupBox1.Controls.Add(this.btnSyncTabelaPreco);
            this.groupBox1.Controls.Add(this.label6);
            this.groupBox1.Controls.Add(this.btnSyncProduto);
            this.groupBox1.Controls.Add(this.label5);
            this.groupBox1.Controls.Add(this.btnSyncCliente);
            this.groupBox1.Controls.Add(this.label4);
            this.groupBox1.Controls.Add(this.btnSyncTransportadora);
            this.groupBox1.Controls.Add(this.label3);
            this.groupBox1.Controls.Add(this.btnSyncVendedor);
            this.groupBox1.Controls.Add(this.label2);
            this.groupBox1.Controls.Add(this.btnSyncFormaPgto);
            this.groupBox1.Controls.Add(this.label1);
            this.groupBox1.Controls.Add(this.btnSyncCondPgto);
            this.groupBox1.Location = new System.Drawing.Point(15, 12);
            this.groupBox1.Name = "groupBox1";
            this.groupBox1.Size = new System.Drawing.Size(506, 358);
            this.groupBox1.TabIndex = 0;
            this.groupBox1.TabStop = false;
            this.groupBox1.Text = "Sincronização Manual";
            // 
            // label7
            // 
            this.label7.AutoSize = true;
            this.label7.Location = new System.Drawing.Point(18, 175);
            this.label7.Name = "label7";
            this.label7.Size = new System.Drawing.Size(106, 13);
            this.label7.TabIndex = 10;
            this.label7.Text = "6 - Tabela de Preços";
            // 
            // btnSyncTabelaPreco
            // 
            this.btnSyncTabelaPreco.Location = new System.Drawing.Point(415, 170);
            this.btnSyncTabelaPreco.Name = "btnSyncTabelaPreco";
            this.btnSyncTabelaPreco.Size = new System.Drawing.Size(75, 23);
            this.btnSyncTabelaPreco.TabIndex = 11;
            this.btnSyncTabelaPreco.Text = "Sincronizar";
            this.btnSyncTabelaPreco.UseVisualStyleBackColor = true;
            this.btnSyncTabelaPreco.Click += new System.EventHandler(this.btnSyncTabelaPreco_Click);
            // 
            // label6
            // 
            this.label6.AutoSize = true;
            this.label6.Location = new System.Drawing.Point(18, 204);
            this.label6.Name = "label6";
            this.label6.Size = new System.Drawing.Size(59, 13);
            this.label6.TabIndex = 12;
            this.label6.Text = "7 - Produto";
            // 
            // btnSyncProduto
            // 
            this.btnSyncProduto.Location = new System.Drawing.Point(415, 199);
            this.btnSyncProduto.Name = "btnSyncProduto";
            this.btnSyncProduto.Size = new System.Drawing.Size(75, 23);
            this.btnSyncProduto.TabIndex = 13;
            this.btnSyncProduto.Text = "Sincronizar";
            this.btnSyncProduto.UseVisualStyleBackColor = true;
            this.btnSyncProduto.Click += new System.EventHandler(this.btnSyncProduto_Click);
            // 
            // label5
            // 
            this.label5.AutoSize = true;
            this.label5.Location = new System.Drawing.Point(18, 146);
            this.label5.Name = "label5";
            this.label5.Size = new System.Drawing.Size(66, 13);
            this.label5.TabIndex = 8;
            this.label5.Text = "5 - Parceiros";
            // 
            // btnSyncCliente
            // 
            this.btnSyncCliente.Location = new System.Drawing.Point(415, 141);
            this.btnSyncCliente.Name = "btnSyncCliente";
            this.btnSyncCliente.Size = new System.Drawing.Size(75, 23);
            this.btnSyncCliente.TabIndex = 9;
            this.btnSyncCliente.Text = "Sincronizar";
            this.btnSyncCliente.UseVisualStyleBackColor = true;
            this.btnSyncCliente.Click += new System.EventHandler(this.btnSyncCliente_Click);
            // 
            // label4
            // 
            this.label4.AutoSize = true;
            this.label4.Enabled = false;
            this.label4.Location = new System.Drawing.Point(18, 117);
            this.label4.Name = "label4";
            this.label4.Size = new System.Drawing.Size(94, 13);
            this.label4.TabIndex = 6;
            this.label4.Text = "4 - Transportadora";
            // 
            // btnSyncTransportadora
            // 
            this.btnSyncTransportadora.Enabled = false;
            this.btnSyncTransportadora.Location = new System.Drawing.Point(415, 112);
            this.btnSyncTransportadora.Name = "btnSyncTransportadora";
            this.btnSyncTransportadora.Size = new System.Drawing.Size(75, 23);
            this.btnSyncTransportadora.TabIndex = 7;
            this.btnSyncTransportadora.Text = "Sincronizar";
            this.btnSyncTransportadora.UseVisualStyleBackColor = true;
            this.btnSyncTransportadora.Click += new System.EventHandler(this.btnSyncTransportadora_Click);
            // 
            // label3
            // 
            this.label3.AutoSize = true;
            this.label3.Location = new System.Drawing.Point(18, 88);
            this.label3.Name = "label3";
            this.label3.Size = new System.Drawing.Size(68, 13);
            this.label3.TabIndex = 4;
            this.label3.Text = "3 - Vendedor";
            // 
            // btnSyncVendedor
            // 
            this.btnSyncVendedor.Location = new System.Drawing.Point(415, 83);
            this.btnSyncVendedor.Name = "btnSyncVendedor";
            this.btnSyncVendedor.Size = new System.Drawing.Size(75, 23);
            this.btnSyncVendedor.TabIndex = 5;
            this.btnSyncVendedor.Text = "Sincronizar";
            this.btnSyncVendedor.UseVisualStyleBackColor = true;
            this.btnSyncVendedor.Click += new System.EventHandler(this.btnSyncVendedores_Click);
            // 
            // label2
            // 
            this.label2.AutoSize = true;
            this.label2.Location = new System.Drawing.Point(18, 59);
            this.label2.Name = "label2";
            this.label2.Size = new System.Drawing.Size(123, 13);
            this.label2.TabIndex = 2;
            this.label2.Text = "2 - Forma de Pagamento";
            // 
            // btnSyncFormaPgto
            // 
            this.btnSyncFormaPgto.Location = new System.Drawing.Point(415, 54);
            this.btnSyncFormaPgto.Name = "btnSyncFormaPgto";
            this.btnSyncFormaPgto.Size = new System.Drawing.Size(75, 23);
            this.btnSyncFormaPgto.TabIndex = 3;
            this.btnSyncFormaPgto.Text = "Sincronizar";
            this.btnSyncFormaPgto.UseVisualStyleBackColor = true;
            this.btnSyncFormaPgto.Click += new System.EventHandler(this.btnSyncFormaPgto_Click);
            // 
            // lblProgresso
            // 
            this.lblProgresso.AutoSize = true;
            this.lblProgresso.Location = new System.Drawing.Point(12, 406);
            this.lblProgresso.Name = "lblProgresso";
            this.lblProgresso.Size = new System.Drawing.Size(63, 13);
            this.lblProgresso.TabIndex = 0;
            this.lblProgresso.Text = "Progresso...";
            this.lblProgresso.Visible = false;
            // 
            // btnLock
            // 
            this.btnLock.Location = new System.Drawing.Point(446, 376);
            this.btnLock.Name = "btnLock";
            this.btnLock.Size = new System.Drawing.Size(75, 23);
            this.btnLock.TabIndex = 1;
            this.btnLock.Text = "Bloquear";
            this.btnLock.UseVisualStyleBackColor = true;
            this.btnLock.Click += new System.EventHandler(this.btnLock_Click);
            // 
            // label8
            // 
            this.label8.AutoSize = true;
            this.label8.Location = new System.Drawing.Point(12, 376);
            this.label8.Name = "label8";
            this.label8.Size = new System.Drawing.Size(257, 13);
            this.label8.TabIndex = 2;
            this.label8.Text = "Clique sobre o botão ao lado para bloquear o sistema";
            // 
            // frmOptions
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(6F, 13F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(533, 428);
            this.Controls.Add(this.label8);
            this.Controls.Add(this.btnLock);
            this.Controls.Add(this.lblProgresso);
            this.Controls.Add(this.groupBox1);
            this.FormBorderStyle = System.Windows.Forms.FormBorderStyle.FixedDialog;
            this.Icon = ((System.Drawing.Icon)(resources.GetObject("$this.Icon")));
            this.MaximizeBox = false;
            this.Name = "frmOptions";
            this.StartPosition = System.Windows.Forms.FormStartPosition.CenterScreen;
            this.Text = "Options";
            this.FormClosing += new System.Windows.Forms.FormClosingEventHandler(this.frmOptions_FormClosing);
            this.Load += new System.EventHandler(this.frmOptions_Load);
            this.groupBox1.ResumeLayout(false);
            this.groupBox1.PerformLayout();
            this.ResumeLayout(false);
            this.PerformLayout();

        }

        #endregion

        private System.Windows.Forms.Label label1;
        private System.Windows.Forms.Label label2;
        private System.Windows.Forms.Button btnSyncFormaPgto;
        private System.Windows.Forms.Label label3;
        private System.Windows.Forms.Button btnSyncVendedor;
        private System.Windows.Forms.Label lblProgresso;
        private System.Windows.Forms.Label label4;
        private System.Windows.Forms.Button btnSyncTransportadora;
        private System.Windows.Forms.Label label5;
        private System.Windows.Forms.Button btnSyncCliente;
        private System.Windows.Forms.Label label6;
        private System.Windows.Forms.Button btnSyncProduto;
        private System.Windows.Forms.Label label7;
        private System.Windows.Forms.Button btnSyncTabelaPreco;
        private System.Windows.Forms.Button btnLock;
        private System.Windows.Forms.Label label8;
        private System.Windows.Forms.Button btnSyncCondPgto;
        public System.Windows.Forms.GroupBox groupBox1;
    }
}