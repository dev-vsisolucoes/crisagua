<?php

\Slim\Slim::registerAutoloader();

class ApiController extends \Slim\Slim {

    private $pathControllers;

    public function __construct($path) {
        parent::__construct();

        $this->pathControllers = $path;

        parent::get('/', function () {
            $this->buildDoc();
            //header('Content-Type: application/json;charset=utf-8');
            //echo json_encode("ola");
        });

        parent::get('/.*', function () {
            $this->processRequest(\Slim\Slim::getInstance()->request());
        });

        parent::post('/.*', function () {
            $this->processRequest(\Slim\Slim::getInstance()->request());
        });

        parent::put('/.*', function () {
            $this->processRequest(\Slim\Slim::getInstance()->request());
        });

        parent::delete('/.*', function () {
            $this->processRequest(\Slim\Slim::getInstance()->request());
        });
    }

    public function processRequest($request) {
        try {
            $pathInfo = $request->getPathInfo();

            $path = explode("/", $pathInfo);

            $pathNormalized = "";

            foreach ($path as $p) {
                if (trim($p) !== "") {
                    $pathNormalized = $pathNormalized . "/" . $p;
                }
            }

            $httpMethod = $request->getMethod();

            $data = $this->requestParameters($request);

            //$endpoint = ucfirst($path[1]);
            $endpoint = $path[1];

            //$filename = $endpoint . "Controller";
            //$controller = preg_replace('/[^a-zA-Z]/i', '', $filename);
            $controller = null;
            $businessClass = null;

            foreach (glob('controllers/*.php') as $file) {
                $class = basename($file, '.php');

                $reflectionClass = new ReflectionClass($class);

                $annotations = ReflectionUtilities::getAnnotation($reflectionClass);

                for ($x = 0; $x < count($annotations); $x++) {
                    if (strcasecmp($annotations["@Controller"], $endpoint) == 0) {
                        $controller = $reflectionClass->getName();
                    }

                    if ($controller != null) {

                        $businessClass = $annotations["@BusinessClass"];

                        break;
                    }
                }

                if ($controller != null) {

                    $filename = $businessClass;

                    break;
                }
            }

            if ($controller == null || $businessClass == null) {

                $endpoint = ucfirst($path[1]);

                $filename = $endpoint . "Controller";

                $controller = preg_replace('/[^a-zA-Z]/i', '', $filename);

                $reflectionClass = new ReflectionClass($controller);

                $filename = $endpoint . "BO";
            }

            //
            //
            //
            $vob = preg_replace('/[^a-zA-Z]/i', '', $filename);

            //
            //
            //
            $controller = new $controller($data, new $vob());

            $methods = $reflectionClass->getMethods();

            $action = null;

            foreach ($methods as $method) {
                $annotations = ReflectionUtilities::getAnnotation($method);

//                for ($x = 0; $x < count($annotations); $x++) {
//                    if (strcasecmp($annotations["@" . $httpMethod], $pathNormalized) == 0) {
//                        $action = $method->getName();
//                        break;
//                    }
//                }

                foreach ($annotations as $key => $value) {
                    if ($key == "@" . $httpMethod) {

                        if ($value === "/" . $path[count($path) - 1]) {
                            $action = $method->getName();
                            break;
                        } else if ($value === true) {
                            if (strcasecmp($pathNormalized, "/" . $path[count($path) - 1]) == 0) {
                                $action = $method->getName();
                                break;
                            }
                        }
                        //else if ($value === true && count($path) > 2 && ) {
                        //    $action = $method->getName();
                        //    break;
                        //}
                    }
                }

                if ($action != null) {
                    break;
                }
            }

            if ($action == null) {

                foreach ($methods as $method) {
                    $annotations = ReflectionUtilities::getAnnotation($method);

                    for ($x = 0; $x < count($annotations); $x++) {
                        if (strcasecmp($annotations["@" . $httpMethod], $pathNormalized) == 0) {
                            $action = $method->getName();
                            break;
                        }
                    }

                    if ($action != null) {
                        break;
                    }
                }
            }

            if ($action == null) {
                throw new Exception("Endpoint or action not found");
            }

            $controller->{$action}();

            $property = $reflectionClass->getProperty("Response");
            $property->setAccessible(true);
            $response = $property->getValue($controller);
            
        } catch (Exception $exc) {
            $response = new ApiResponse(500, $exc->getMessage());
        }

        header_remove("Content-Type");

        if (is_a($response, ApiResponse::class)) {
            header("HTTP/1.1 $response->Code $response->Message");
            header($response->ContentType);
        }

        echo json_encode($response);
    }

    function requestParameters($request) {

        $parameters = [];

        //
        // Parse Request.getBody()
        //
        $body = $request->getBody();

        $parameters["raw"] = $body;

        if (!StringUtilities::isEmptyOrNull($body)) {

            $idContentType = $request->getContentType();
            if ($idContentType == null) {
                $idContentType = StringUtilities::$EMPTY;
            }

            //if($idContentType === "text/plain") {
            //    $parameters["raw"] = $body;
            //} else {

            $idContentType = substr($idContentType, strpos($idContentType, '=') + 1);

            $bodyContent = explode($idContentType, $body);

            foreach ($bodyContent as $s) {
                if (!StringUtilities::isEmptyOrNull($s)) {

                    $lineContent = explode("Content-Disposition: form-data; name=\"", $s);

                    if (count($lineContent) > 1) {
                        //$field = explode("\n", str_replace("\"\r\n", "", $lineContent[1]));
                        //$field = explode("\n", str_replace("\r\n--", "", $lineContent[1]));
                        $field = explode("\"\r\n\r\n", $lineContent[1]);

                        if (count($field) > 1) {
                            //$fieldName = str_replace("\"", "", trim($field[0]));
                            $fieldName = $field[0];

                            //$fieldValue = $field[2];
                            $fieldValue = str_replace("\r\n--", "", $field[1]);

                            $parameters[$fieldName] = $fieldValue;
                        }
                    } else {
                        $fields = explode("&", $lineContent[0]);
                        foreach ($fields as $f) {
                            $field = explode("=", $f);

                            $parameters[$field[0]] = $field[1];
                        }
                    }
                }
            }
        }
        //}
        //
        // Parse QueryString
        //
        $qs = $request->get();
        //if (!StringUtilities::isEmptyOrNull($qs)) {
        if (count($qs) > 0) {
            //$qs = explode("&", $queryString);
            //foreach ($qs as $s) {
            foreach ($qs as $key => $value) {
                //$p = explode("=", $s);
                //$parameters[$p[0]] = $p[1];
                $parameters[$key] = $value;
            }
        }

        //
        // Parse Post
        //
        $posts = $request->post();
        //if (!StringUtilities::isEmptyOrNull($qs)) {
        if (count($posts) > 0) {
            //$qs = explode("&", $queryString);
            //foreach ($qs as $s) {
            foreach ($posts as $key => $value) {
                //$p = explode("=", $s);
                //$parameters[$p[0]] = $p[1];
                $parameters[$key] = $value;
            }
        }

        //$files = $_FILES['example1'];
        foreach ($_FILES as $key => $value) {
            //echo $key; # It's the key that you need
            $parameters[$key] = $_FILES[$key];
        }

        return $parameters;
    }

    function buildDoc() {

        //$controllerPath = "controllers/";
        $controllerPath = $this->pathControllers . "/";

        $dir = opendir($controllerPath);

        while (false !== ($filename = readdir($dir))) {

            $file = substr($filename, 0, strrpos($filename, '.'));

            if ($file != "" && $file != "." && $file != "..") {

                $reflectionClass = new ReflectionClass($file);

                $annotations = ReflectionUtilities::getAnnotation($reflectionClass);

                if (isset($annotations["@Controller"])) {

                    $annotation = $annotations["@Controller"];

                    $endpoint = $annotation;

                    $content = $content . "<h3>$annotation</h3> ";

                    if (isset($annotations["@Description"])) {
                        $annotation = $annotations["@Description"];

                        $content = $content . "$annotation <br><br>";
                    }

                    $methods = $reflectionClass->getMethods();

                    foreach ($methods as $method) {
                        $annotations = ReflectionUtilities::getAnnotation($method);

                        $action = "";
                        $style = "";
                        $value = "";

                        if (isset($annotations["@GET"])) {
                            $action = "GET";
                            $style = "primary";
                            //$value = $annotations["@GET"];
                            $value = $annotations["@GET"] === true ? $endpoint : $endpoint . $annotations["@GET"];
                        } else if (isset($annotations["@POST"])) {
                            $action = "POST";
                            $style = "success";
                            //$value = $annotations["@POST"];
                            $value = $annotations["@POST"] === true ? $endpoint : $endpoint . $annotations["@POST"];
                        } else if (isset($annotations["@PUT"])) {
                            $action = "PUT";
                            $style = "warning";
                            //$value = $annotations["@PUT"];
                            $value = $annotations["@PUT"] === true ? $endpoint : $endpoint . $annotations["@PUT"];
                        } else if (isset($annotations["@DELETE"])) {
                            $action = "DELETE";
                            $style = "danger";
                            //$value = $annotations["@DELETE"];
                            $value = $annotations["@DELETE"] === true ? $endpoint : $endpoint . $annotations["@DELETE"];
                        }

                        if ($action != null) {
                            $descr = $annotations["@Description"];

                            $content = $content . '<label class="btn btn-' . $style . '" style="width: 100px">' . $action . '</label> <b>' . $value . '</b> ' . $descr . '<br>';
                        }
                    }
                }
            }
        }

        echo('<!doctype html>');
        echo('<html lang="en">');
        echo('<head>');
        echo('<meta charset="utf-8">');
        echo('<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">');
        echo('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">');
        echo('<title>API REST</title>');
        echo('</head>');
        echo('<body>');
        echo('<div class="container-fluid">');
        echo($content);
        echo('</div>');
        echo('<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>');
        echo('<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>');
        echo('<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>');
        echo('</body>');
        echo('</html>');
    }

}
