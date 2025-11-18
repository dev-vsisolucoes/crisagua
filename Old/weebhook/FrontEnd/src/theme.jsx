import { makeStyles } from "@material-ui/core/styles";

const drawerWidth = 260;

const useStyles = makeStyles(theme => ({
  palette: {
    primary: '#0f0f00',
    secondary: '#0f0fff',
  },  
  root: {
    display: "flex",
    //width: '100%'
    primary: '#0f0f00',
    secondary: '#0f0fff',
  },
  logo: {
    padding: theme.spacing(1, 0, 0, 3),
    //paddingTop: theme.spacing(1),
    //marginRight: theme.spacing(1)
    //alignItems: 'center',
    //justifyContent: 'flex-end',
    //justifyContent: 'center',
    width: '160px',
    //alignContent: 'center'
    textAlign: 'center'
  },  
  icon: {
    color: '#ffffff',
  }, 
  drawer: {
    width: drawerWidth,
    flexShrink: 0,
    whiteSpace: 'nowrap',
    //height: 100,
    //backgroundColor: '#005375',
    //backgroundColor: '#1C1C1C',
    backgroundColor: '#000000',
    color: '#ffffff'
  },
  drawerOpen: {
    width: drawerWidth,
    transition: theme.transitions.create('width', {
      easing: theme.transitions.easing.sharp,
      duration: theme.transitions.duration.enteringScreen,
    }),
  },
  drawerClose: {
    transition: theme.transitions.create('width', {
      easing: theme.transitions.easing.sharp,
      duration: theme.transitions.duration.leavingScreen,
    }),
    overflowX: 'hidden',
    width: theme.spacing(7) + 1,
    [theme.breakpoints.up('sm')]: {
      width: theme.spacing(9) + 1,
    },
  },
  container: {
    //maxHeight: 440,
    //paddingTop: theme.spacing(4),
    //paddingBottom: theme.spacing(4),
    paddingLeft: drawerWidth - 100,
    //width: '100%'    
  },  
  content: {
    flexGrow: 1,
    // height: "100vh",
    // overflow: "auto"
    padding: theme.spacing(1, 0, 10, 10),    
  },
  
  toolbar: {
    //height: 40,
    paddingRight: 10 // keep right padding when drawer closed
  },
  toolbarIcon: {
    display: "flex",
    alignItems: "center",
    justifyContent: "flex-end",
    padding: "0 8px",
    ...theme.mixins.toolbar
  },
  appBar: {
    height: 55,
    //zIndex: theme.zIndex.drawer + 1,
    transition: theme.transitions.create(["width", "margin"], {
      easing: theme.transitions.easing.sharp,
      duration: theme.transitions.duration.leavingScreen
    })
  },
  appBarShift: {
    marginLeft: drawerWidth,
    width: `calc(100% - ${drawerWidth}px)`,
    transition: theme.transitions.create(["width", "margin"], {
      easing: theme.transitions.easing.sharp,
      duration: theme.transitions.duration.enteringScreen
    })
  },
  menuButton: {
    marginRight: 36
  },
  menuButtonHidden: {
    display: "none"
  },
  appTitle: {
    flexGrow: 1,
    marginTop: theme.spacing(-1),
    marginLeft: theme.spacing(7)
  },  
  title: {
    //flexGrow: 1,
    marginTop: theme.spacing(-5),
    marginLeft: theme.spacing(-3),
    color: '#000000',
  },
  drawerPaper: {
    //marginTop: 56,
    //height: "92%",
    position: "relative",
    whiteSpace: "nowrap",
    width: drawerWidth,
    transition: theme.transitions.create("width", {
      easing: theme.transitions.easing.sharp,
      duration: theme.transitions.duration.enteringScreen
    })
  },
  drawerPaperClose: {
    overflowX: "hidden",
    transition: theme.transitions.create("width", {
      easing: theme.transitions.easing.sharp,
      duration: theme.transitions.duration.leavingScreen
    }),
    width: theme.spacing(7), //isso aqui esconde o painel lateral
    [theme.breakpoints.up("sm")]: {
      width: theme.spacing(7)
    }
  },
  appBarSpacer: theme.mixins.toolbar,

  paper: {
    marginTop: theme.spacing(2),
    marginLeft: theme.spacing(7),
    padding: theme.spacing(2),
    display: "flex",
    overflow: "auto",
    flexDirection: "column"
  },
  paperInnerPaper: {
    marginTop: theme.spacing(0),
    marginLeft: theme.spacing(0),
    padding: theme.spacing(2),
    display: "flex",
    overflow: "auto",
    flexDirection: "column"
  },  
  fixedHeight: {
    height: 240
  },
  avatar: {
    //alignItems: "center",
    marginTop: theme.spacing(-1),
    marginLeft: theme.spacing(-2),
    //marginBottom: theme.spacing(1)
  },
  addButton: {
    marginRight: theme.spacing(-3)
  },
  submit: {
    margin: theme.spacing(3, 1, 2)
  },
  fab: {
    position: 'absolute',
    bottom: theme.spacing(2),
    right: theme.spacing(2),
  },  
  paperItens: {
    marginTop: theme.spacing(0),
    marginLeft: theme.spacing(0),
    marginBottom: theme.spacing(2),
    padding: theme.spacing(2),
    display: "flex",
    overflow: "auto",
    flexDirection: "column"
  },
  speedDial: {
    position: 'absolute',
    bottom: theme.spacing(2),
    right: theme.spacing(2),
    color: '#000000',    
  }
}));

export default useStyles;
