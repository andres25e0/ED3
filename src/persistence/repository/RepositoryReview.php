<?php
class RepositoryReview extends Repository{
    public function __construct(){
        $this->table="review";
    }
    //convertir un array un objeto
    protected function toObject($row):Review{
        $obj = new Review();
            $obj->setId($row["id"]);
            $obj->setSeasonId($row["season_id"]);
            $obj->setAuthor($row["author"]);
            $obj->setRating($row["rating"]);
            $obj->setComment($row["comment"]);
        return $obj;
    }
    //convertir un objeto un array la bd entrega esto trabaja con aray
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "season_id" => $object->getSeasonId(),
            "author" => $object->getAuthor(),
            "rating" => $object->getRating(),
            "comment" => $object->getComment()
        ];
    }
}
?>
