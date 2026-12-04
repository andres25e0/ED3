<?php
require_once("./src/FrontController.php");
require_once("./src/utils/SimpleLogger.php");
require_once("./src/persistence/MyConnection.php");

require_once("./src/persistence/entity/Season.php");
require_once("./src/persistence/entity/Review.php");
require_once("./src/persistence/entity/User.php");
require_once("./src/persistence/entity/Character.php");
require_once("./src/persistence/entity/Episode.php");
require_once("./src/persistence/entity/Miraculous.php");

require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositorySeason.php");
require_once("./src/persistence/repository/RepositoryReview.php");
require_once("./src/persistence/repository/RepositoryUser.php");
require_once("./src/persistence/repository/RepositoryCharacter.php");
require_once("./src/persistence/repository/RepositoryEpisode.php");
require_once("./src/persistence/repository/RepositoryMiraculous.php");

require_once("./src/controller/Contoller.php");
require_once("./src/controller/ControllerSeason.php");
require_once("./src/controller/ControllerReview.php");
require_once("./src/controller/ControllerUser.php");
require_once("./src/controller/ControllerCharacter.php");
require_once("./src/controller/ControllerEpisode.php");
require_once("./src/controller/ControllerMiraculous.php");

$frontController = new FrontController();

SimpleLogger::getInstance()->info("Se ha creado el logger con exito",[]);

MyConnetion::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito",[]);

?>