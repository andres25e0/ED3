<?php
class Miraculous{
    private int $id;
    private string $name;
    private string $kwami;
    private string $power;
    private string $description;

    public function __construct(){
        $this->id=0;
        $this->name="";
        $this->kwami="";
        $this->power="";
        $this->description="";
    }
    public function getId():int{
        return $this->id;
    }
    public function setId(int $value):void{
        $this->id = $value;
    }
    public function getName():string{
        return $this->name;
    }
    public function setName(string $value):void{
        $this->name = $value;
    }
    public function getKwami():string{
        return $this->kwami;
    }
    public function setKwami(string $value):void{
        $this->kwami = $value;
    }
    public function getPower():string{
        return $this->power;
    }
    public function setPower(string $value):void{
        $this->power = $value;
    }
    public function getDescription():string{
        return $this->description;
    }
    public function setDescription(string $value):void{
        $this->description = $value;
    }
    public function toString(){
        return "[{$this->id}] {$this->name}";
    }

}
?>
