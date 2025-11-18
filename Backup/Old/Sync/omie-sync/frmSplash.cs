using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Windows.Forms;

namespace br.com.vsisolucoes
{
    public partial class frmSplash : Form
    {
        private static frmSplash form;

        public frmSplash()
        {
            InitializeComponent();
        }

        public static Form getInstance()
        {
            if (form == null)
            {
                form = new frmSplash();
            }

            return form;
        }

        private void frmSplash_Load(object sender, EventArgs e)
        {

        }
    }
}
