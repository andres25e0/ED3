<?php
abstract class Repository{

protected string $table;
    public function getAll():array{
        try{
            $sql = "SELECT * FROM {$this->table} ORDER BY id";
            $parameters = [];
            $resultset = MyConnetion::getInstance()
                ->query($sql,$parameters);
            $array = [];
            foreach($resultset as $row){
                $array[] = $this->toObject($row);
            }
            return $array;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al 
            procesar la funcion getAll",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
public function getById(int $id):?object{
        try{
            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $parameters = ["id"=>$id];
            $resultset = MyConnetion::getInstance()
                ->query($sql,$parameters);
            $object = null;
            foreach($resultset as $row){
                $object = $this->toObject($row);
            }
            
            return $object;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la 
            funcion getById",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
public function save($object){
        try{
            $array = $this->toArray($object);
            if($array["id"] === 0) $array["id"] = null;
            $keys = array_keys($array);

            $keysNames = "";
            $keysValues = "";
            $keysUpdate = "";
            foreach($keys as $key){
                $keysNames .= $key.",";
                $keysValues .= ":".$key.",";
                $keysUpdate .= $key."=VALUES(".$key."),";
            }
            $keysNames = str_replace(",)","",$keysNames.=")");
            $keysValues = str_replace(",)","",$keysValues.=")");
            $keysUpdate = str_replace(",)","",$keysUpdate.=")");
            $sql = "INSERT INTO {$this->table}({$keysNames}) VALUES ($keysValues) ON DUPLICATE KEY UPDATE {$keysUpdate}";
            $response = MyConnetion::getInstance()
                ->execute($sql,$array);
            return $response > 0;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la 
            funcion Save",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
public function delete(int $id):bool{
        try{
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $parameters = ["id"=>$id];
            $response = MyConnetion::getInstance()
                ->execute($sql,$parameters);
            return $response > 0;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar 
            la funcion delete",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
    abstract protected function toObject($row):object;
    abstract protected function toArray($object):array;

}
?>