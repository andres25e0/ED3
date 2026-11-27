<?php
class FrontController{
    private $prefix;

    public function __construct(){
        //carpeta donde está el proyecto (ej. /proyectoPHP_04) se calcula para no depender del nombre
        $this->prefix = rtrim(dirname($_SERVER["SCRIPT_NAME"], 2), "/");
    }
    //verifica que el usuario haya iniciado sesión, si no lo envía al login
    private function checkLogin():void{
        if(!isset($_SESSION["login"])){
            header("Location: {$this->prefix}/login");
            exit;
        }
    }
    //funcion para obtener la ruta y rutear a la vista que corresponda
    public function getRoute(){
         //captura la url actual xe /temporadas/main, /login etc (sin parámetros ?x=)
        $route = str_replace($this->prefix,"", rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH)));
        switch($route){
            case "/":
                require_once("./view/home.php");
                break;
            //rutas de autenticación
            case "/login":
                ControllerUser::getInstance()->login();
                break;
            case "/logout":
                ControllerUser::getInstance()->logout();
                break;
            //rutas de temporadas (consulta pública, administración con sesión)
            case "/temporadas/main":
                ControllerSeason::getInstance()->main();
                break;
            case "/temporadas/new":
                $this->checkLogin();
                ControllerSeason::getInstance()->new();
                break;
            case "/temporadas/edit":
                $this->checkLogin();
                ControllerSeason::getInstance()->edit();
                break;
            case "/temporadas/delete":
                $this->checkLogin();
                ControllerSeason::getInstance()->delete();
                break;
            //rutas de reseñas (solo con sesión)
            case "/resenas/main":
                $this->checkLogin();
                ControllerReview::getInstance()->main();
                break;
            case "/resenas/new":
                $this->checkLogin();
                ControllerReview::getInstance()->new();
                break;
            case "/resenas/edit":
                $this->checkLogin();
                ControllerReview::getInstance()->edit();
                break;
            case "/resenas/delete":
                $this->checkLogin();
                ControllerReview::getInstance()->delete();
                break;
            //rutas de usuarios (solo con sesión)
            case "/usuarios/main":
                $this->checkLogin();
                ControllerUser::getInstance()->main();
                break;
            case "/usuarios/new":
                $this->checkLogin();
                ControllerUser::getInstance()->new();
                break;
            case "/usuarios/edit":
                $this->checkLogin();
                ControllerUser::getInstance()->edit();
                break;
            case "/usuarios/delete":
                $this->checkLogin();
                ControllerUser::getInstance()->delete();
                break;
            default:
                //ruta desconocida: regresa al inicio
                header("Location: {$this->prefix}/");
                exit;
        }
    }

}
?>
