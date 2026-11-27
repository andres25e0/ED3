<?php
class RepositoryUser extends Repository{
    public function __construct(){
        $this->table="user";
    }
    //buscar un usuario por su email (se usa para el inicio de sesión)
    public function getByEmail(string $email):?User{
        try{
            $sql = "SELECT * FROM {$this->table} WHERE email = :email";
            $parameters = ["email"=>$email];
            $resultset = MyConnetion::getInstance()
                ->query($sql,$parameters);
            $object = null;//si no existe el usuario se regresa null
            foreach($resultset as $row){
                $object = $this->toObject($row);
            }
            return $object;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la
            funcion getByEmail",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
    //convertir un array un objeto
    protected function toObject($row):User{
        $obj = new User();
            $obj->setId($row["id"]);
            $obj->setName($row["name"]);
            $obj->setEmial($row["email"]);
            $obj->setPhone($row["phone"]);
            $obj->setPassword($row["password"]);
        return $obj;
    }
    //convertir un objeto un array la bd entrega esto trabaja con aray
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "email" => $object->getEmail(),
            "phone" => $object->getPhone(),
            "password" => $object->getPassword(),
        ];
    }
}
?>