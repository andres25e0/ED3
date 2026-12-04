<?php
class Episode{
    private int $id;
    private int $seasonId;
    private string $name;
    private int $episodeNumber;
    private string $synopsis;

    public function __construct(){
        $this->id=0;
        $this->seasonId=0;
        $this->name="";
        $this->episodeNumber=0;
        $this->synopsis="";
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
    public function getName():string{
        return $this->name;
    }
    public function setName(string $value):void{
        $this->name = $value;
    }
    public function getEpisodeNumber():int{
        return $this->episodeNumber;
    }
    public function setEpisodeNumber(int $value):void{
        $this->episodeNumber = $value;
    }
    public function getSynopsis():string{
        return $this->synopsis;
    }
    public function setSynopsis(string $value):void{
        $this->synopsis = $value;
    }
    public function toString(){
        return "[{$this->id}] {$this->episodeNumber}. {$this->name}";
    }

}
?>
