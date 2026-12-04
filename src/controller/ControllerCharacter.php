<?php
    class ControllerCharacter extends Controller{

    private static ?ControllerCharacter $instance = null;
    public static function getInstance(): self{
        if(self::$instance === null){
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryCharacter();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getAlias() === "") throw new Exception("Se debe proporcionar la identidad de héroe");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    public function main():void{
        $listCharacter = array();
        $errors = [];
        try{
            $listCharacter = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/character/mainCharacterView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar personaje";
        $objCharacter = new Character();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objCharacter->setId($_POST["id"]);
                $objCharacter->setName(trim($_POST["name"]));
                $objCharacter->setAlias(trim($_POST["alias"]));
                $objCharacter->setDescription(trim($_POST["description"]));
                $this->save($objCharacter);
                header("Location: ./main");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/character/dataCharacterView.php");
    }
public function edit():void{
        $titleDlg = "Editar personaje";
        $objCharacter = new Character();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objCharacter = $this->getRepository()->getById($_POST["id"]) ?? new Character();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/character/dataCharacterView.php");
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
