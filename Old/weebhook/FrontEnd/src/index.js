import React from "react";
import ReactDOM from "react-dom";

import App from "./app";

let baseName = "/clientes/crisagua-webhook";
let service = "https://www.vsisolucoes.com.br/clientes/crisagua-webhook/api/";
let pathRpt = "/clientes/crisagua-webhook";

if (window.location.href.indexOf("localhost") > 0) {
  baseName = "";
  service = "http://localhost/crisagua-webhook/api/";
  pathRpt = "http://localhost/crisagua-webhook";
}

const config = {
  baseName: baseName,
  service: service,
  pathRpt: pathRpt
};

document.title = "Colibri Imóveis";

ReactDOM.render(<App config={config} />, document.getElementById("root"));

    