<?php
class Review{
    private int $id;
    private int $seasonId;
    private string $author;
    private int $rating;
    private string $comment;

    public function __construct(){
        $this->id=0;
        $this->seasonId=0;
        $this->author="";
        $this->rating=0;
        $this->comment="";
    }
    public function getId():int{
        return $this->id;
    }
    public function setId(int $value):void{
        $this->id = $value;
    }
    public function getSeasonId():int{
        return $this->seasonId;
    }
    public function setSeasonId(int $value):void{
        $this->seasonId = $value;
    }
    public function getAuthor():string{
        return $this->author;
    }
    public function setAuthor(string $value):void{
        $this->author = $value;
    }
    public function getRating():int{
        return $this->rating;
    }
    public function setRating(int $value):void{
        $this->rating = $value;
    }
    public function getComment():string{
        return $this->comment;
    }
    public function setComment(string $value):void{
        $this->comment = $value;
    }
    //Generar la representacion en forma de cadena de texto de un objeto -- reseña
    public function toString(){
        return "[{$this->id}] {$this->author} ({$this->rating})";
    }

}
?>
