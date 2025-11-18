import React, { useEffect, useState } from "react";

import {
  Typography,
  Toolbar,
  LinearProgress,
} from "@material-ui/core";

import Paper from "@material-ui/core/Paper";

//
// Outros importações
// 
import useStyles from "../../../theme";

import { Actions } from "../../../utilities/GeneralUtilities";
import KSnackBar from "../../../components/ksnackbar";
import ApiUtilities from "../../../utilities/ApiUtilities";

import UsersDetail from "./users-detail";
import UsersList from "./users-list";

export default function Users(props) {

  //
  // Crio o tema da aplicacao, cores, fontes etc
  //
  const classes = useStyles();

  const service = props.config.service + "usuarios"

  //
  //Item username localização
  //
  const [openFlagDialogItem, setOpenFlagDialogItem] = useState(); // para o controle da dialog
  const [actionsItens, setActionItens] = React.useState(Actions.ADD);
  const [selectedItem, setSelectedItem] = React.useState();
  const [itens, setItens] = React.useState([]); // Variavel que mantem a lista de dados
  const [openDialogKey, setOpenDialogKey] = useState(); // para o controle da dialog
  const [selected, setSelected] = React.useState([]);

  //
  // Definição das variaveis usando(react-hook)
  //
  const [action, setAction] = useState(Actions.LIST); // Variavel para controle da acao que ocorre na tela

  const [anchorEl, setAnchorEl] = React.useState(null); // Uso isso para andescricaoar o menu popup do botao editar a um botao EDITAR

  const [snackBarOpen, setSnackBarOpen] = useState({ // variavel para controlar a caixa de mensagem, para quando ocorre algum alerta
    open: false,
    message: ""
  });

  const [inputValues, setInputValues] = useState({ // Rook para controle dos inputs na tela
    id: 0,
    store: 0,
    code: 0,
    number: "",
    name: "",
    username: "",
    password: "",
    email: "",
    inactive: false,
    type: "AD",
  });

  const [data, setData] = React.useState([]); // Variavel que mantem a lista de dados

  const [disabled, setDisabled] = React.useState(false);

  const [loading, setLoading] = useState(false);

  //
  // Controle da paginacao
  //
  const [page, setPage] = React.useState(0);
  const [rowsPerPage, setRowsPerPage] = React.useState(10);
  const [totalRows, setTotalRows] = React.useState(0);

  const [filter, setFilter] = React.useState("");

  //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  // INICIO: EVENTOS DA TELA

  //
  // Chamada para atualizar lista de dados, toda vez que algo muda
  //
  useEffect(() => {
    setFilter([]);
    list(page, rowsPerPage);
  }, [setData]);

  //
  // Evento para novo registro
  //
  const addHandleClick = (event) => {

    setDisabled(false);

    setInputValues({
      id: 0,
      store: 0,
      code: 0,
      number: "",
      name: "",
      username: "",
      password: "",
      email: "",
      type: "AD",
      inactive: false
    });

    setAction(Actions.ADD);

    setDisabled(false);

    setLoading(false);
  }

  //
  // Logica do botao EDITAR
  //
  const editHandleClick = (event) => {

    find(Actions.UPDATE);

    setAnchorEl(null);

    setDisabled(false);
  };

  //
  // Logica do botao EXCLUIR
  //
  const deleteHandleClick = (event) => {
    find(Actions.DELETE);

    setAnchorEl(null);

    setDisabled(true);
  }

  //
  // Logica para VISUALIZAR
  //
  const viewHandleClick = (event) => {
    find(Actions.VIEW);

    setAnchorEl(null);

    setDisabled(true);
  }

  //
  // Evento quando se tenta persistir um registro, quando-se clica no ok da tela
  //
  const okHandleClick = (event) => {
    confirm();
  }

  //
  // Evento para o botao fechar da tela
  // 
  const closeHandleClick = () => {
    
    setItens([]);

    list(page, rowsPerPage);

    setAction(Actions.LIST);
  }

  // FIM: EVENTOS DA TELA
  //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

  //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  // FUNCOES UTILITARIAS

  //
  // Rotina carrega os dados a partir do back-end
  //
  async function confirm() {

    setLoading(true);

    let method = "POST";

    if (action == Actions.UPDATE) {
      method = "PUT";

    } else if (action == Actions.DELETE) {
      method = "DELETE";
    }

    // await ApiUtilities.fetch(service, inputValues, method)
    await ApiUtilities.fetch(service, { ...inputValues, itens: JSON.stringify(itens) }, method)
      .then((res) => {
        res.json().then((res) => {

          //Caso de tudo certo atualizo a lista
          if (res.Code === 200) {

            if (action == Actions.ADD) {

              setInputValues({
                id: 0,
                store: 0,
                code: 0,
                number: "",
                name: "",
                username: "",
                password: "",
                email: "",
                type: "AD",
                inactive: false
              });

              setItens([]);

              setSnackBarOpen({
                open: true,
                message: res.Message
                // message: "Operação executada com sucesso"
              });

            } else {

              list(page, rowsPerPage);

              setAction(Actions.LIST);

              setSnackBarOpen({
                open: true,
                message: res.Message
              });
            }

            //Caso contrario exibo a mensagem de erro
          } else {
            setSnackBarOpen({
              open: true,
              message: res.Message
            });
          }

          setLoading(false);
        })
      }).catch((error) => {
        setSnackBarOpen({
          open: true,
          message: "Erro de comunicação: " + error.message
        });

        setLoading(false);
      });
  }

  async function list(page, rowsPerPage) {

    setLoading(true);

    setDisabled(false);

    setFilter([]);

    await ApiUtilities.fetch(service, { page: page, limit: rowsPerPage, filter: filter }, "GET")
      .then((res) => {
        res.json().then((res) => {

          //Caso de tudo certo atualizo a lista
          if (res.Code === 200) {

            setData(res.Content.rows);

            setTotalRows(res.Content.totalRows);

            setPage(page);

            setRowsPerPage(rowsPerPage);

            //Caso contrario exibo a mensagem de erro
          } else {
            setSnackBarOpen({
              open: true,
              message: res.Message
            });
          }

          setLoading(false);
        })
      }).catch((error) => {
        setSnackBarOpen({
          open: true,
          message: "Erro de comunicação: " + error.message
        });

        setLoading(false);
      });
  };

  async function find(action) {

    setLoading(true);

    let id = anchorEl.parentElement.parentElement.cells[0].innerText;

    ApiUtilities.fetch(service + "/buscar", { id: id }, "GET")
      .then((res) => {
        res.json().then((res) => {

          //Caso de tudo certo atualizo a lista
          if (res.Code === 200) {

            let model = res.Content;

            setInputValues({
              id: model.id || "",
              store: model.store || 0,
              code: model.code || 0,
              number: model.number || "",
              name: model.name || "",
              username: model.username || "",
              email: model.email || "",
              password: model.password || "",
              type: model.type || "AD",
              inactive: model.inactive || false
            });

            // setItens(model.itens);

            setAction(action);

            //Caso contrario exibo a mensagem de erro
          } else {
            setSnackBarOpen({
              open: true,
              message: res.Message
            });
          }

          // setDisabled(false);

          setLoading(false);
        })
      }).catch((error) => {
        setSnackBarOpen({
          open: true,
          message: "Erro de comunicação: " + error.message
        });

        setLoading(false);
      });
  }

  return (
    <div>
      <Paper className={classes.paper}>
        <Toolbar>
          <Typography
            className={classes.title}
            variant="h6"
            id="tableTitle"
            component="div"
            color="primary"
          >
            {props.title}
          </Typography>
        </Toolbar>

        <UsersList
          action={action}
          data={data}
          menuActionAnchorRef={anchorEl}
          menuActionClick={(event) => { setAnchorEl(event.currentTarget) }}
          menuActionClose={(event) => { setAnchorEl(null) }}
          addClick={addHandleClick}
          editClick={editHandleClick}
          deleteClick={deleteHandleClick}
          viewClick={viewHandleClick}
          disabled={disabled}
          loading={loading}
          filterClick={() => { list(page, rowsPerPage); }}
          filterChange={(event) => { setFilter(event.target.value) }}
          page={page}
          totalRows={totalRows}
          rowsPerPage={rowsPerPage}
          changePage={(event, newPage) => { list(newPage, rowsPerPage); }}
          changeRowsPerPage={(event) => { list(0, parseInt(event.target.value)); }}
        />

        <UsersDetail
          action={action}
          inputValues={inputValues}
          setInputValues={setInputValues}
          okClick={okHandleClick}
          cancelClick={closeHandleClick}
          disabled={disabled}
          loading={loading}
        />

        {loading && <div> <br /><LinearProgress /> </div>}

      </Paper>

      <KSnackBar
        options={[snackBarOpen, setSnackBarOpen]}
      />
    </div>
  );
}