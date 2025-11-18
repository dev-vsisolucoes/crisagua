import React from "react";

import useStyles from "../../../theme";

import { Grid, TextField, 
    // Paper, Table, TableHead, TableCell, TableBody, TableRow, Box,
    Button, Select, InputLabel, FormControl, 
    // FormLabel, LinearProgress 
} from "@material-ui/core";
// import FormGroup from "@material-ui/core/FormGroup";
// import FormControlLabel from "@material-ui/core/FormControlLabel";
// import Checkbox from "@material-ui/core/Checkbox";

import { Actions } from "../../../utilities/GeneralUtilities";

export default function EventsDetail(props) {

    //
    // Crio o tema da aplicacao, cores, fontes etc
    //    
    const classes = useStyles();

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
                    <FormControl
                        variant="standard"
                        className={classes.formControl}
                        fullWidth
                    >
                        <InputLabel htmlFor="standard-age-native-simple">Tipo</InputLabel>
                        <Select
                            variant="standard"
                            native
                            onChange={(event) => { props.setInputValues({ ...props.inputValues, ["type"]: event.target.value }) }}
                            // disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                            disabled
                            value={props.inputValues.type}
                        >
                            <option value="0">0</option>
                            {/* <option value="1">Outros</option> */}
                        </Select>
                    </FormControl>
                </Grid>              
                <Grid item xs={12} sm={3}>
                    <TextField
                        label="Data"
                        type="datetime"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, [""]: event.target.value }) }}
                        value={props.inputValues.dateTime}
                        variant="standard"
                        fullWidth
                        disabled
                        // disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                    />
                </Grid>

                <Grid item xs={12} sm={2}>
                    <FormControl
                        variant="standard"
                        className={classes.formControl}
                        fullWidth
                    >
                        <InputLabel htmlFor="standard-age-native-simple">Status</InputLabel>
                        <Select
                            variant="standard"
                            native
                            onChange={(event) => { props.setInputValues({ ...props.inputValues, ["status"]: event.target.value }) }}
                            //disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                            disabled
                            value={props.inputValues.status}
                        >
                            <option value="00">Ag.Execução</option>
                            <option value="10">Executado</option>
                            <option value="20">Não Executado</option>
                        </Select>
                    </FormControl>
                </Grid>

                <Grid item xs={12} sm={3}>
                    <TextField
                        label="Motivo Status"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["statusReason"]: event.target.value }) }}
                        value={props.inputValues.statusReason}
                        variant="standard"
                        fullWidth
                        disabled
                        // disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                    />
                </Grid>                
                <Grid item xs={12} sm={12}>
                    <TextField
                        label="Evento"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["event"]: event.target.value }) }}
                        value={props.inputValues.event}
                        variant="standard"
                        fullWidth
                        disabled
                        // disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        multiline
                        rows="8"
                    />
                </Grid>

                <Grid item xs={12} sm={12}>
                    <TextField
                        label="Detalhes do evento"
                        onChange={(event) => { props.setInputValues({ ...props.inputValues, ["statusDetail"]: event.target.value }) }}
                        value={props.inputValues.statusDetail}
                        variant="standard"
                        fullWidth
                        disabled
                        // disabled={props.action == Actions.DELETE ? true : !props.disabled ? props.loading : props.disabled}
                        multiline
                        rows="3"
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