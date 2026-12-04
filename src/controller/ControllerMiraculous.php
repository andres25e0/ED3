<?php
    class ControllerMiraculous extends Controller{

    private static ?ControllerMiraculous $instance = null;
    public static function getInstance(): self{
        if(self::$instance === null){
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryMiraculous();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getKwami() === "") throw new Exception("Se debe proporcionar el kwami");
        if($object->getPower() === "") throw new Exception("Se debe proporcionar el poder");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    public function main():void{
        $listMiraculous = array();
        $errors = [];
        try{
            $listMiraculous = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/miraculous/mainMiraculousView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar Miraculous";
        $objMiraculous = new Miraculous();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objMiraculous->setId($_POST["id"]);
                $objMiraculous->setName(trim($_POST["name"]));
                $objMiraculous->setKwami(trim($_POST["kwami"]));
                $objMiraculous->setPower(trim($_POST["power"]));
                $objMiraculous->setDescription(trim($_POST["description"]));
                $this->save($objMiraculous);
                header("Location: ./main");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/miraculous/dataMiraculousView.php");
    }
public function edit():void{
        $titleDlg = "Editar Miraculous";
        $objMiraculous = new Miraculous();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objMiraculous = $this->getRepository()->getById($_POST["id"]) ?? new Miraculous();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/miraculous/dataMiraculousView.php");
    }
 public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                $this->getInstance()->getRepository()->delete($_POST["id"]);
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        header("Location: ./main");
        exit;
    }
}
?>
