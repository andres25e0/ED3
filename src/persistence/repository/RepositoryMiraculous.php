<?php
class RepositoryMiraculous extends Repository{
    public function __construct(){
        $this->table="miraculous";
    }
    protected function toObject($row):Miraculous{
        $obj = new Miraculous();
            $obj->setId($row["id"]);
            $obj->setName($row["name"]);
            $obj->setKwami($row["kwami"]);
            $obj->setPower($row["power"]);
            $obj->setDescription($row["description"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "kwami" => $object->getKwami(),
            "power" => $object->getPower(),
            "description" => $object->getDescription()
        ];
    }
}
?>
