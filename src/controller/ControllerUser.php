<?php
    class ControllerUser extends Controller{

    private static ?ControllerUser $instance = null; //varible statica de tipo ControllerUser
                                                    //llamada $instance nulla
    public static function getInstance(): self{ //metodo paa recuperar una instancia de tipo
                                                //ControllerUser
        if(self::$instance === null){//si
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryUser();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getEmail() === "") throw new Exception("Se debe de proporcionar un email");
        if($object->getPhone() === "") throw new Exception("Se debe de proporcionar un número");
        if($object->getPassword() === "") throw new Exception("Se debe de proporcionar una contraseña");
        //el email se usa para iniciar sesión, por eso no se puede repetir
        $userEmail = $this->getRepository()->getByEmail($object->getEmail());
        if($userEmail != null && $userEmail->getId() != $object->getId()) throw new Exception("Ya existe un usuario con ese email");
        return true;
    }
    public function main():void{
        $listUser = array();
        $errors = [];
        try{
            $listUser = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/mainUserView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar información de Usuario";
        $tipoPassword = "password";
        $objUser = new User();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objUser->setId($_POST["id"]);
                $objUser->setName(trim($_POST["name"]));
                $objUser->setPhone(trim($_POST["phone"]));
                $objUser->setEmial(trim($_POST["email"]));
                if($_POST["password"] !== ""){
                    //se cifra la contraseña antes de guardarla
                    $passwordSeguro = password_hash($_POST["password"], PASSWORD_DEFAULT);
                    $objUser->setPassword($passwordSeguro);
                }else if($objUser->getId() != 0){
                    //al editar sin escribir contraseña se conserva la actual (ya cifrada)
                    $objUser->setPassword($this->getRepository()->getById($objUser->getId())?->getPassword() ?? "");
                }
                $this->getInstance()->save($objUser);
                header("Location: ./main");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }
public function edit():void{
        $titleDlg = "Editar información de Usuario";
        $tipoPassword = "password";
        $objUser = new User();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objUser = $this->getRepository()->getById($_POST["id"]) ?? new User();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }
 public function delete():void{
        $errors = [];
        try{
            //no se permite eliminar el usuario con el que se inició sesión
            if(!empty($_POST) && $_POST["id"] != $_SESSION["userId"]){
                $objUser = $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        exit;
    }
public function login():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $email = trim($_POST["email"]);
                $password = $_POST["password"];

                /* Realizar proceso de autenticación */
                /* Validamos la existencia del usuario */
                $user = $this->getRepository()->getByEmail($email);
                if($user == null) throw new Exception("No se ha encontrado el usuario");

                /* Validamos la contraseña */
                if(!password_verify($password, $user->getPassword()))//password_verify no devuelve true
                    //Negamos para que entre la exception
                    throw new Exception("Contraseña incorrecta");

                /* Se ha autenticado el usuario */
                session_regenerate_id(true);//nuevo id de sesión al autenticarse
                $_SESSION["userId"] = $user->getId();
                $_SESSION["userName"] = $user->getName();
                $_SESSION["userEmail"] = $user->getEmail();
                $_SESSION["login"] = 1;
                SimpleLogger::getInstance()->info("Inicio de sesión",["email"=>$user->getEmail()]);
                header("Location: ./");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/loginUserView.php");
    }
public function logout():void{
        /* Se eliminan los datos de la sesión y se destruye */
        session_unset();
        session_destroy();
        header("Location: ./");
        exit;
    }
}
?>
