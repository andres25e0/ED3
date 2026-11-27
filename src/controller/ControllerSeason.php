<?php
    class ControllerSeason extends Controller{

    private static ?ControllerSeason $instance = null; //varible statica de tipo ControllerSeason
                                                    //llamada $instance nulla
    public static function getInstance(): self{ //metodo para recuperar una instancia de tipo
                                                //ControllerSeason
        if(self::$instance === null){//si no existe la instancia se crea
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositorySeason();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getYear() < 2015) throw new Exception("Se debe proporcionar un año válido (desde 2015)");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    public function main():void{
        $listSeason = array();
        $errors = [];
        try{
            $listSeason = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/season/mainSeasonView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar temporada";
        $objSeason = new Season();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objSeason->setId($_POST["id"]);
                $objSeason->setName(trim($_POST["name"]));
                $objSeason->setYear((int)$_POST["year"]);
                $objSeason->setDescription(trim($_POST["description"]));
                $this->save($objSeason);//este es metodo save le envio objSeason
                header("Location: ./main");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/season/dataSeasonView.php");
    }
public function edit():void{
        $titleDlg = "Editar temporada";
        $objSeason = new Season();
        $errors = [];

        try{
            if(!empty($_POST)){
                $objSeason = $this->getRepository()->getById($_POST["id"]) ?? new Season();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/season/dataSeasonView.php");
    }
 public function delete():void{
        $errors = [];
        try{
            if(!empty($_POST)){
                //al eliminar la temporada la BD también elimina sus reseñas (ON DELETE CASCADE)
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
