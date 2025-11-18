import React, { useEffect, useState } from "react";

import Table from "@material-ui/core/Table";
import TableBody from "@material-ui/core/TableBody";
import TableCell from "@material-ui/core/TableCell";
import TableHead from "@material-ui/core/TableHead";
import TableRow from "@material-ui/core/TableRow";
import {
  Typography,
  Toolbar,
  TableContainer,
  TablePagination,
  LinearProgress,
  Chip
} from "@material-ui/core";
import Paper from "@material-ui/core/Paper";
import useStyles from "../../../theme";
import NumberUtilities from "../../../utilities/NumberUtilities";
import DateUtilities from "../../../utilities/DateUtilities";
import ApiUtilities from "../../../utilities/ApiUtilities";

export default function Dashboard(props) {

  const classes = useStyles();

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
      </Paper>
    </div>
  );
}
