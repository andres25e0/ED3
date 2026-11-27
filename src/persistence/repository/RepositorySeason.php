<?php
class RepositorySeason extends Repository{
    public function __construct(){
        $this->table="season";
    }
    protected function toObject($row):Season{
        $obj = new Season();
            $obj->setId($row["id"]);
            $obj->setName($row["name"]);
            $obj->setYear($row["year"]);
            $obj->setDescription($row["description"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "year" => $object->getYear(),
            "description" => $object->getDescription()
        ];
    }
}
?>
