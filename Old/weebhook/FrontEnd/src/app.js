import React from "react";
import { Switch, Route, Router } from "react-router";
import { BrowserRouter } from "react-router-dom";

import DashboardIcon from "@material-ui/icons/Dashboard";
import SettingsIcon from "@material-ui/icons/Settings";
import PeopleIcon from "@material-ui/icons/People";
import ListAltIcon from '@material-ui/icons/ListAlt';
import AcUnitIcon from '@material-ui/icons/AcUnit';
import BallotIcon from '@material-ui/icons/Ballot';
import MoneyIcon from '@material-ui/icons/Money';
import HistoryIcon from '@material-ui/icons/History';
import MonetizationOnIcon from '@material-ui/icons/MonetizationOn';
import AccountBalanceIcon from '@material-ui/icons/AccountBalance';
import ModeEditOutlineIcon from '@material-ui/icons/Edit';

import Login from "./login";
import Main from "./main";
import Dashboard from "./views/general/dashboard/dashboard";
import Configuration from "./views/configuration/configuration";
import Parameters from "./views/configuration/parameters/parameters";
import Users from "./views/configuration/users/users";
import Events from "./views/configuration/events/events";
import Cadastros from "./views/cadastros/cadastros";

export default function App(props) {

  const config = props.config;
  const baseName = config.baseName;

  const modules = [
    {
      path: "/visao-geral",
      ui: <Dashboard {...props} title="Visão Geral" />,
      title: "Visão Geral",
      tooltip: "Visão Geral",
      icon: <DashboardIcon />,
      view: "./views/general/dashboard/dashboard",
      drawer: true,
      image: "img/produto.png",
    },
    {
      path: "/configuracoes",
      ui: <Configuration {...props} title="Configurações" />,
      title: "Configurações",
      tooltip: "Configurações",
      icon: <SettingsIcon />,
      view: "./views/configuration/configuration",
      drawer: true,
      image: "img/produto.png",
      permission: 'AD'
    },       
    {
      path: "/parametros",
      ui: <Parameters {...props} title="Parâmetros" />,
      title: "Parâmetros",
      tooltip: "Parâmetros",
      icon: <SettingsIcon />,
      view: "./views/configuration/parameters/parameters",
      drawer: true,
      image: "img/produto.png"
    },  
    {
      path: "/usuarios",
      ui: <Users {...props} title="Usuários" />,
      title: "Usuários",
      tooltip: "Usuários",
      icon: <PeopleIcon />,
      view: "./views/configuration/users/users",
      drawer: true,
      image: "img/produto.png"
    },
    {
      path: "/eventos",
      ui: <Events {...props} title="Eventos" />,
      title: "Eventos",
      tooltip: "Eventos",
      icon: <PeopleIcon />,
      view: "./views/configuration/events/events",
      drawer: true,
      image: "img/produto.png"
    },
    // {
    //   path: "/cadastros",
    //   ui: <Cadastros {...props} title="Cadastros" />,
    //   title: "Cadastros",
    //   tooltip: "Cadastros",
    //   icon: <SettingsIcon />,
    //   view: "./views/cadastros/cadastros",
    //   drawer: true,
    //   image: "img/produto.png",
    //   //permission: 'AD'
    // },  
    // {
    //   path: "/contato",
    //   ui: <Events {...props} title="Contatos" />,
    //   title: "Contatos title",
    //   tooltip: "Contatos tooltip",
    //   icon: <PeopleIcon />,
    //   view: "./views/cadastros/contatos/contatos",
    //   drawer: false,
    //   image: "img/produto.png"
    // },    
    
  ];

  return (
    <BrowserRouter basename={baseName}>
      <Switch>
        <Route key="/" exact path="/" render={() => <Login {...props} />} />
        <Route key="/logoff" exact path="/logoff" render={() => <Login {...props} />} />
        {
          modules.map(
            item => <Route 
              exact 
              key={item.path} 
              path={item.path} 
              render={(props) => <Main 
                {...props} 
                ui={item.ui} 
                modules={modules} 
                view={item.view}
                config={config}
                title={item.title}
            />} />
          )
        }
      </Switch>
    </BrowserRouter>
  );
}
