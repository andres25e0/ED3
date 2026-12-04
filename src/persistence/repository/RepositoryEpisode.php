<?php
class RepositoryEpisode extends Repository{
    public function __construct(){
        $this->table="episode";
    }
    public function getBySeasonAndNumber(int $seasonId, int $episodeNumber):?Episode{
        try{
            $sql = "SELECT * FROM {$this->table} WHERE season_id = :season_id AND episode_number = :episode_number";
            $parameters = ["season_id"=>$seasonId, "episode_number"=>$episodeNumber];
            $resultset = MyConnetion::getInstance()
                ->query($sql,$parameters);
            $object = null;
            foreach($resultset as $row){
                $object = $this->toObject($row);
            }
            return $object;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion getBySeasonAndNumber",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
    protected function toObject($row):Episode{
        $obj = new Episode();
            $obj->setId($row["id"]);
            $obj->setSeasonId($row["season_id"]);
            $obj->setName($row["name"]);
            $obj->setEpisodeNumber($row["episode_number"]);
            $obj->setSynopsis($row["synopsis"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "season_id" => $object->getSeasonId(),
            "name" => $object->getName(),
            "episode_number" => $object->getEpisodeNumber(),
            "synopsis" => $object->getSynopsis()
        ];
    }
}
?>
