import React, { lazy, Suspense } from 'react';
//import clsx from "clsx";
// import { makeStyles } from "@material-ui/core/styles";
// import Table from "@material-ui/core/Table";
// import TableBody from "@material-ui/core/TableBody";
// import TableCell from "@material-ui/core/TableCell";
// import TableHead from "@material-ui/core/TableHead";
// import TableRow from "@material-ui/core/TableRow";
import {
  Typography,
  ListItem,
  ListItemIcon,
  ListItemText,
  CssBaseline,
  Toolbar,
  AppBar,
  // ListSubheader,
  IconButton,
  // Badge,
  Drawer,
  // Avatar,
  // Divider,
  List,
  Container,
  Tooltip,
  // TextField,
  // FormControlLabel,
  // Checkbox,
  // Button,
  Box,
  Divider
} from "@material-ui/core";

import ExitToAppIcon from "@material-ui/icons/ExitToApp";

//import MenuIcon from "@material-ui/icons/Menu";

import {
  Link,
  //NavLink 
} from "react-router-dom";

//import Title from "./Title";

import useStyles from "./theme";

export default function Main(props) {

  const classes = useStyles();

  const [open, setOpen] = React.useState(false);

  // const handleDrawerOpen = () => {
  //   setOpen(true);
  // };

  // const handleDrawerClose = () => {
  //   setOpen(false);
  // };

  const handleLogOff = () => {
    props.history.push("/");
  };

  //// const fixedHeightPaper = clsx(classes.paper, classes.fixedHeight);

  function View(props) {
    const DynamicComponent = lazy(() => import(`${props.view}`));

    return (
      <Suspense fallback={<div>Loading...</div>}>
        <DynamicComponent {...props} />
      </Suspense>
    );
  }  

  const user = JSON.parse(localStorage.getItem('user'));

  return (

    <div className={classes.root}>
      <CssBaseline />
      <Drawer
        variant="permanent"
        classes={{ paper: classes.drawer }}
      >
        <div>
          <img
            src="img/logo.png"
            className={classes.logo}
            //style={{textAlign:'center'}}
          />
        </div>
        <Divider />
        <List>
          {
            props.modules.map(item => (
              item.drawer && (item.permission == undefined || (item.permission == user.tipo)) &&
              <ListItem key={item.path} button component={Link} to={item.path}>
                <ListItemIcon
                  className={classes.icon}
                >
                  <Tooltip 
                    title={item.tooltip} 
                    placement="right">
                    {item.icon} 
                  </Tooltip>
                </ListItemIcon>
                <ListItemText primary={item.title} />
              </ListItem>)
            )
          }
        </List>
        <Divider />
        <List>
          <ListItem
            key={"/"} button component={Link} to={"/"}
            className={classes.logoff}
          >
            <ListItemIcon
              className={classes.icon}
            >
              <Tooltip 
                title={"LogOff"} 
                placement="right">
                <ExitToAppIcon />
              </Tooltip>
            </ListItemIcon>
            <ListItemText primary={"Encerrar Sessão"} />
          </ListItem>
        </List>
      </Drawer>
      <main
        className={classes.content}
      >
        <Container
          maxWidth="xl"
          className={classes.container}
        >
          <View
            {...props}
          />
          <Box
            pt={4}
          >
            {/* <Copyright /> */}
          </Box>
        </Container>
      </main>
    </div>
  );
}