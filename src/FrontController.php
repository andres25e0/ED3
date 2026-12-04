<?php
class FrontController{
    private $prefix;

    public function __construct(){
        $this->prefix = rtrim(dirname($_SERVER["SCRIPT_NAME"], 2), "/");
    }
    private function checkLogin():void{
        if(!isset($_SESSION["login"])){
            header("Location: {$this->prefix}/login");
            exit;
        }
    }
    public function getRoute(){
        $route = str_replace($this->prefix,"", rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH)));
        switch($route){
            case "/":
                require_once("./view/home.php");
                break;
            case "/login":
                ControllerUser::getInstance()->login();
                break;
            case "/logout":
                ControllerUser::getInstance()->logout();
                break;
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
            case "/personajes/main":
                $this->checkLogin();
                ControllerCharacter::getInstance()->main();
                break;
            case "/personajes/new":
                $this->checkLogin();
                ControllerCharacter::getInstance()->new();
                break;
            case "/personajes/edit":
                $this->checkLogin();
                ControllerCharacter::getInstance()->edit();
                break;
            case "/personajes/delete":
                $this->checkLogin();
                ControllerCharacter::getInstance()->delete();
                break;
            case "/episodios/main":
                $this->checkLogin();
                ControllerEpisode::getInstance()->main();
                break;
            case "/episodios/new":
                $this->checkLogin();
                ControllerEpisode::getInstance()->new();
                break;
            case "/episodios/edit":
                $this->checkLogin();
                ControllerEpisode::getInstance()->edit();
                break;
            case "/episodios/delete":
                $this->checkLogin();
                ControllerEpisode::getInstance()->delete();
                break;
            case "/miraculous/main":
                $this->checkLogin();
                ControllerMiraculous::getInstance()->main();
                break;
            case "/miraculous/new":
                $this->checkLogin();
                ControllerMiraculous::getInstance()->new();
                break;
            case "/miraculous/edit":
                $this->checkLogin();
                ControllerMiraculous::getInstance()->edit();
                break;
            case "/miraculous/delete":
                $this->checkLogin();
                ControllerMiraculous::getInstance()->delete();
                break;
            default:
                header("Location: {$this->prefix}/");
                exit;
        }
    }

}
?>
