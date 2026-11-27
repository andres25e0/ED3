<?php
    class ControllerReview extends Controller{

    private static ?ControllerReview $instance = null;
    public static function getInstance(): self{
        if(self::$instance === null){
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryReview();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getSeasonId() <= 0) throw new Exception("Se debe seleccionar una temporada");
        if($object->getAuthor() === "") throw new Exception("Se debe proporcionar el autor de la reseña");
        if($object->getRating() < 1 || $object->getRating() > 5) throw new Exception("La calificación debe ser de 1 a 5");
        if($object->getComment() === "") throw new Exception("Se debe proporcionar un comentario");
        return true;
    }
    private function getSeasons():array{
        return ControllerSeason::getInstance()->getRepository()->getAll();
    }
    public function main():void{
        $listReview = array();
        $seasonNames = array();
        $errors = [];
        try{
            $listReview = $this->getRepository()->getAll();
            foreach($this->getSeasons() as $season){
                $seasonNames[$season->getId()] = $season->getName();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/review/mainReviewView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar reseña";
        $objReview = new Review();
        $objReview->setAuthor($_SESSION["userName"] ?? "");
        $listSeason = array();
        $errors = [];

        try{
            $listSeason = $this->getSeasons();
            if(!empty($_POST)){
                $objReview->setId($_POST["id"]);
                $objReview->setSeasonId((int)$_POST["seasonId"]);
                $objReview->setAuthor(trim($_POST["author"]));
                $objReview->setRating((int)$_POST["rating"]);
                $objReview->setComment(trim($_POST["comment"]));
                $this->save($objReview);
                header("Location: ./main");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/review/dataReviewView.php");
    }
public function edit():void{
        $titleDlg = "Editar reseña";
        $objReview = new Review();
        $listSeason = array();
        $errors = [];

        try{
            $listSeason = $this->getSeasons();
            if(!empty($_POST)){
                $objReview = $this->getRepository()->getById($_POST["id"]) ?? new Review();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/review/dataReviewView.php");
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
