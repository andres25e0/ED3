<?php
class MyConnetion{
    private ?PDO $pdo =null;
    private String $host;
    private String $user;
    private String $password;
    private String $database;
    private int $port;

    private static ?MyConnetion $instance = null;
    public static function getInstance(): self{
       if(self::$instance ===null){
        self::$instance =  new self();
       } 
       return self ::$instance;
    }
    private function __construct(
        string $host = "localhost",
        string $user = "root",
        string $password ="",
        string $database = "miraculous_db",
        int $port = 3306
    ){
        $config = [];
        if(file_exists("./config/database.local.php")){
            $config = require("./config/database.local.php");
        }
        $this->host=$config["host"] ?? $host;
        $this->user=$config["user"] ?? $user;
        $this->password=$config["password"] ?? $password;
        $this->database=$config["database"] ?? $database;
        $this->port=(int)($config["port"] ?? $port);
    }
public function connect(): PDO{
   if($this->pdo === null){
            SimpleLogger::getInstance()->info("Se inicia proceso de creación 
            de conexión",["clase"=>get_class($this)]);
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4";
            try{
                $this->pdo = new PDO($dsn, $this->user, $this->password,[
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,]
                );
                SimpleLogger::getInstance()->info("Se ha generado con exito la conexión a la base de 
                datos",["clase"=>get_class($this)]);
            }catch(PDOException $ex){
                SimpleLogger::getInstance()->error("Se ha generado un error al realizar la conexión 
                con exito",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
                die("Error de conexión: ".$ex->getMessage());
            }
        }
        return $this->pdo;
}
  public function query(string $sql, array $params = []): array{
        try{
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar 
            la funcion query",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
public function execute(string $sql, array $params = []): int{
        try{
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar 
            la funcion execute",["error" => $ex->getMessage(),"clase"=>get_class($this)]);
            throw $ex;
        }
    }
public function close(): void{
        $this->pdo = null;
        SimpleLogger::getInstance()->info("Se ha cerrado la conexión con exito");
    }
}
?>