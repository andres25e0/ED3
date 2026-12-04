<?php
class RepositoryCharacter extends Repository{
    public function __construct(){
        $this->table="character_profile";
    }
    protected function toObject($row):Character{
        $obj = new Character();
            $obj->setId($row["id"]);
            $obj->setName($row["name"]);
            $obj->setAlias($row["alias"]);
            $obj->setDescription($row["description"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "alias" => $object->getAlias(),
            "description" => $object->getDescription()
        ];
    }
}
?>
