<?php
class Season{
    private int $id;
    private string $name;
    private int $year;
    private string $description;

    public function __construct(){
        $this->id=0;
        $this->name="";
        $this->year=0;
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
    public function getYear():int{
        return $this->year;
    }
    public function setYear(int $value):void{
        $this->year = $value;
    }
    public function getDescription():string{
        return $this->description;
    }
    public function setDescription(string $value):void{
        $this->description = $value;
    }
    //Generar la representacion en forma de cadena de texto de un objeto -- temporada
    public function toString(){
        return "[{$this->id}] {$this->name}";
    }

}
?>
