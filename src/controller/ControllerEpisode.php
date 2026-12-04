<?php
    class ControllerEpisode extends Controller{

    private static ?ControllerEpisode $instance = null;
    public static function getInstance(): self{
        if(self::$instance === null){
        self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryEpisode();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if($object->getSeasonId() <= 0) throw new Exception("Se debe seleccionar una temporada");
        if($object->getName() === "") throw new Exception("Se debe proporcionar el título del episodio");
        if($object->getEpisodeNumber() < 1) throw new Exception("El número de episodio debe ser mayor a 0");
        if($object->getSynopsis() === "") throw new Exception("Se debe proporcionar una sinopsis");
        $episode = $this->getRepository()->getBySeasonAndNumber($object->getSeasonId(), $object->getEpisodeNumber());
        if($episode != null && $episode->getId() != $object->getId()) throw new Exception("Ya existe un episodio con ese número en la temporada");
        return true;
    }
    private function getSeasons():array{
        return ControllerSeason::getInstance()->getRepository()->getAll();
    }
    public function main():void{
        $listEpisode = array();
        $seasonNames = array();
        $errors = [];
        try{
            $listEpisode = $this->getRepository()->getAll();
            foreach($this->getSeasons() as $season){
                $seasonNames[$season->getId()] = $season->getName();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/episode/mainEpisodeView.php");
        return;
    }
public function new():void{
        $titleDlg = "Agregar episodio";
        $objEpisode = new Episode();
        $listSeason = array();
        $errors = [];

        try{
            $listSeason = $this->getSeasons();
            if(!empty($_POST)){
                $objEpisode->setId($_POST["id"]);
                $objEpisode->setSeasonId((int)$_POST["seasonId"]);
                $objEpisode->setName(trim($_POST["name"]));
                $objEpisode->setEpisodeNumber((int)$_POST["episodeNumber"]);
                $objEpisode->setSynopsis(trim($_POST["synopsis"]));
                $this->save($objEpisode);
                header("Location: ./main");
                exit;
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/episode/dataEpisodeView.php");
    }
public function edit():void{
        $titleDlg = "Editar episodio";
        $objEpisode = new Episode();
        $listSeason = array();
        $errors = [];

        try{
            $listSeason = $this->getSeasons();
            if(!empty($_POST)){
                $objEpisode = $this->getRepository()->getById($_POST["id"]) ?? new Episode();
            }
        }catch(Exception $ex){
            $errors[] = $ex->getMessage();
        }
        require_once("./view/episode/dataEpisodeView.php");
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
