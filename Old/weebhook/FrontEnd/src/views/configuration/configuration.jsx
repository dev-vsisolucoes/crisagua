import React from "react";

import clsx from "clsx";
import { makeStyles } from "@material-ui/core/styles";
import Table from "@material-ui/core/Table";
import TableBody from "@material-ui/core/TableBody";
import TableCell from "@material-ui/core/TableCell";
import TableHead from "@material-ui/core/TableHead";
import TableRow from "@material-ui/core/TableRow";
import {
  Typography,
  ListItem,
  ListItemIcon,
  ListItemText,
  CssBaseline,
  Toolbar,
  AppBar,
  ListSubheader,
  IconButton,
  Badge,
  Drawer,
  Avatar,
  Divider,
  List,
  Container,
  Tooltip,
  TextField,
  FormControlLabel,
  Checkbox,
  Button,
  Box,
  Card,
  CardContent,
  CardMedia,
  CardActions,
  CardActionArea
} from "@material-ui/core";

import Grid from "@material-ui/core/Grid";
import Paper from "@material-ui/core/Paper";
import ChevronLeftIcon from "@material-ui/icons/ChevronLeft";
import NotificationsIcon from "@material-ui/icons/Notifications";
import ControlPointIcon from "@material-ui/icons/ControlPoint";
import DashboardIcon from "@material-ui/icons/Dashboard";
import ShoppingCartIcon from "@material-ui/icons/ShoppingCart";
import PeopleIcon from "@material-ui/icons/People";
import BarChartIcon from "@material-ui/icons/BarChart";
import LayersIcon from "@material-ui/icons/Layers";
import AssignmentIcon from "@material-ui/icons/Assignment";
import SettingsIcon from "@material-ui/icons/Settings";

import MenuIcon from "@material-ui/icons/Menu";

import { Link } from "react-router-dom";

import useStyles from "../../theme";

export default function Configuration(props) {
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
        <Grid container spacing={2}>
          {props.modules.map(item => (
            !item.drawer && item.view.indexOf("configuration") > -1 && 
            <Grid item xs={4}>
              <Card
                //sx={{ maxWidth: 345 }}
              >
                <CardActionArea>
                  <CardMedia
                        component="img"
                        height="60"
                        //image="/img/logo.fw.png"
                        image={item.image}
                        alt={item.title}
                      />
                  <CardContent>
                    <Typography
                      gutterBottom
                      variant="h5"
                      component="div"
                    >
                      {item.title}
                    </Typography>
                    <Typography
                      variant="body2"
                      color="text.secondary"
                    >
                      {item.tooltip}
                    </Typography>
                  </CardContent>
                </CardActionArea>
                <CardActions>
                  <Button
                    size="small"
                    color="primary"
                    onClick={() => props.history.push(item.path)}
                  >
                    Acessar
                    </Button>
                </CardActions>
              </Card>
            </Grid>
          ))}
        </Grid>
      </Paper>
    </div >
  );
}
