import React from "react";

import useStyles from "../../../theme";

import { Box, Grid, IconButton, ButtonGroup, Tooltip, TextField, Paper, Table, TableHead, TableCell, TableBody, TableRow, Button, Select, InputLabel, FormControl, FormLabel, LinearProgress } from "@material-ui/core";
import FormGroup from "@material-ui/core/FormGroup";
import FormControlLabel from "@material-ui/core/FormControlLabel";
import Checkbox from "@material-ui/core/Checkbox";
import EditIcon from '@material-ui/icons/Edit';
import DeleteIcon from '@material-ui/icons/Delete';
import Autocomplete from "@material-ui/lab/Autocomplete";


import { Actions } from "../../../utilities/GeneralUtilities";

export default function UsersDetail(props) {

    //
    // Crio o tema da aplicacao, cores, fontes etc
    //    
    const classes = useStyles();

    const editarButtonItemHandleClick = (event) => {

        props.setActionItens(Actions.UPDATE);

        props.setSelectedItem(event.currentTarget.parentElement.parentElement.parentElement.rowIndex - 1);

        let id = event.currentTarget.value

        let i = props.itens;

        let cells = event.currentTarget.parentElement.parentElement.parentElement.cells;

        props.setInputValuesItens({
            id: cells[0].innerText,
            filial: cells[1].innerText,
            usuarioId: cells[2].innerText,
            projetoId: cells[3].innerText,
            projetoNome: cells[4].innerText
        });

        props.setOpenFlagDialogItem(false);
    }

    const deleteButtonItemHandleClick = (event) => {

        let id = event.currentTarget.value

        let i = props.itens;

        i.splice(id, 1);

        props.setItens(i);

        // let qtdTotal = 0;
        // let total = 0.00;
        // let area = 0;

        // props.itens.map(row => (
        //     area = row.areaTotal,
        //     qtdTotal += parseFloat(area)
        // ));

        // props.setInputValues({
        //     ...props.inputValues,
        //     quantidade: qtdTotal,
        //     vlTotal: qtdTotal * props.inputValues.vlUnitario
        // });

        //
        //Limpar a lista de itens após exclusão
        //
        props.setInputValuesItens({
            id: "",
            filial: 0,
            usuarioId: "",
            projetoId: 0,
            projetoNome: ""
        });
    }

    return (
        <div
            style={{ display: (props.action == Actions.ADD || props.action == Actions.UPDATE || props.action == Actions.DELETE || props.action == Actions.VIEW ? "block" : "none") }}>
            <Grid container spacing={4}>
                <Grid item xs={12} sm={2}>
                    <TextField
                        label="Código"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["code"]: event.target.value }) }}
                        value={props.inputValues.code}
                        variant="standard"
                        fullWidth
                        disabled
                    />
                </Grid>
                <Grid item xs={12} sm={2}>
                    <TextField
                        label="Número"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["number"]: event.target.value }) }}
                        value={props.inputValues.number}
                        variant="standard"
                        fullWidth
                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        InputLabelProps={{
                            shrink: true,
                        }}
                    />
                </Grid>
                <Grid item xs={12} sm={3}>
                    <TextField
                        label="Nome"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["name"]: event.target.value }) }}
                        value={props.inputValues.name}
                        variant="standard"
                        fullWidth
                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        InputLabelProps={{
                            shrink: true,
                        }}
                    />
                </Grid>

                <Grid item xs={12} sm={3}>
                    <TextField
                        label="Usuário"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["username"]: event.target.value }) }}
                        value={props.inputValues.username}
                        variant="standard"
                        fullWidth
                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        InputLabelProps={{
                            shrink: true,
                        }}
                    />
                </Grid>                
                <Grid item xs={12} sm={2}>
                    <TextField
                        label="Senha"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["password"]: event.target.value }) }}
                        value={props.inputValues.password}
                        variant="standard"
                        type="password"
                        fullWidth
                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        InputLabelProps={{
                            shrink: true,
                        }}
                    />
                </Grid>
                <Grid item xs={12} sm={8}>
                    <TextField
                        label="Email"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["email"]: event.target.value }) }}
                        value={props.inputValues.email}
                        variant="standard"
                        fullWidth
                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        InputLabelProps={{
                            shrink: true,
                        }}
                    />
                </Grid>

                <Grid item xs={12} sm={4}>
                    <FormControl
                        variant="standard"
                        className={classes.formControl}
                        fullWidth
                    >
                        <InputLabel htmlFor="standard-age-native-simple">Tipo de acesso</InputLabel>
                        <Select
                            variant="standard"
                            native
                            onChange={(event) => { props.setInputValues({ ...props.inputValues, ["type"]: event.target.value }) }}
                            disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                            value={props.inputValues.type}
                        >
                            <option value="AD">Administrador</option>
                            <option value="US">Usuário</option>
                        </Select>
                    </FormControl>
                </Grid>                

                {/* <Grid item xs={12} sm={12}>
                    <Paper className={classes.paperItens}>
                        <Table size="small">
                            <TableHead>
                                <TableRow>
                                    <TableCell style={{ width: 10, display: 'none' }}>Id</TableCell>
                                    <TableCell style={{ width: 10, display: 'none' }}>Filial</TableCell>
                                    <TableCell style={{ width: 10, display: 'none' }}>Usuario</TableCell>
                                    <TableCell style={{ width: 10, display: 'none' }}>Projeto id</TableCell>
                                    <TableCell>Projetos</TableCell>
                                    <TableCell
                                        align="center"
                                    >
                                        Ações
                                    </TableCell>
                                </TableRow>
                            </TableHead>
                            <TableBody>
                                {props.itens.map((row, index) => (
                                    <TableRow key={index}
                                    >
                                        <TableCell style={{ width: 10, display: 'none' }}>{row.id}</TableCell>
                                        <TableCell style={{ width: 10, display: 'none' }}>{row.filial}</TableCell>
                                        <TableCell style={{ width: 10, display: 'none' }}>{row.usuarioId}</TableCell>
                                        <TableCell style={{ width: 10, display: 'none' }}>{row.projetoId}</TableCell>
                                        <TableCell>{row.projetoNome}</TableCell>

                                        <TableCell align="center" style={{ width: 20 }}>
                                            <ButtonGroup
                                                size="small"
                                            >
                                                <Tooltip title="Editar">
                                                    <IconButton aria-label="editar" value={index} onClick={editarButtonItemHandleClick}
                                                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                                                    >
                                                        <EditIcon />
                                                    </IconButton>
                                                </Tooltip>
                                                <Tooltip title="Delete">
                                                    <IconButton aria-label="delete" value={index} onClick={deleteButtonItemHandleClick}
                                                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}

                                                    >
                                                        <DeleteIcon />
                                                    </IconButton>
                                                </Tooltip>
                                            </ButtonGroup>
                                        </TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>
                    </Paper>
                </Grid> */}

                {/* <Grid>
                    <Grid item>
                        <Button
                            variant="contained"
                            color="primary"
                            className={classes.submit}
                            onClick={props.newButtonDialogItemHandleClick}
                            disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        >Adicionar Projetos
                        </Button>
                    </Grid>
                </Grid>  */}
                <Grid item xs={12} sm={12}>
                    <FormControlLabel
                        control={
                            <Checkbox
                                onChange={(event) => { props.setInputValues({ ...props.inputValues, ["inactive"]: event.target.checked }) }}
                                checked={props.inputValues.inactive}
                                color="primary"
                            />
                        }
                        label="Inativo"
                        disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                    />
                </Grid>

                <Grid container justify="flex-end">
                    <Grid item>
                        <Button
                            variant="contained"
                            color="primary"
                            className={classes.submit}
                            onClick={props.okClick}
                            disabled={!props.disabled ? props.loading : props.action == Actions.DELETE ? props.loading : props.disabled}
                        >
                            OK
                        </Button>
                        <Button
                            variant="contained"
                            color="primary"
                            className={classes.submit}
                            onClick={props.cancelClick}
                            disabled={props.loading}
                        >
                            Cancelar
                        </Button>
                    </Grid>
                </Grid>
            </Grid>
        </div >
    );
}