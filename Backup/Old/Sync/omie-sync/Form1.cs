using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Windows.Forms;
using br.com.vsisolucoes.Omie.PedidoVendaProduto;
using System.ServiceModel;
using System.ServiceModel.Channels;

namespace br.com.vsisolucoes
{
    public partial class Form1 : Form
    {
        public Form1()
        {
            InitializeComponent();
        }

        private void button1_Click(object sender, EventArgs e)
        {
            PedidoVendaProdutoSoapClient pedidoVendaProdutoSoapClient = new PedidoVendaProdutoSoapClient();

            EndpointAddressBuilder builder = new EndpointAddressBuilder(pedidoVendaProdutoSoapClient.Endpoint.Address);
            builder.Headers.Add(AddressHeader.CreateAddressHeader("key", "", "619052047614"));
            builder.Headers.Add(AddressHeader.CreateAddressHeader("secret", "", "7a02f42bf3a76ef12bde18cacc57d71b"));

            pedidoVendaProdutoSoapClient.Endpoint.Address = builder.ToEndpointAddress();

            ((BasicHttpBinding)pedidoVendaProdutoSoapClient.Endpoint.Binding).MaxReceivedMessageSize = Int32.MaxValue;

            try
            {
                pvpConsultarRequest pvpConsultarRequest = new pvpConsultarRequest();
                pvpConsultarRequest.numero_pedido = "493";

                pvpConsultarResponse pvpConsultarResponse = pedidoVendaProdutoSoapClient.ConsultarPedido(pvpConsultarRequest);

            }
            catch (Exception ex)
            {

            }
        }
    }
}
