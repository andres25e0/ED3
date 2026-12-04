<?php
class Character{
    private int $id;
    private string $name;
    private string $alias;
    private string $description;

    public function __construct(){
        $this->id=0;
        $this->name="";
        $this->alias="";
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
    public function getAlias():string{
        return $this->alias;
    }
    public function setAlias(string $value):void{
        $this->alias = $value;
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
