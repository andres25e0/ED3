<?php
/*
Este archivo tiene como fianalidad realizar la carga de todas las clases necesarias para
Ejecutar el proyecto
*/
/*cargamos controlador de vistas */
require_once("./src/FrontController.php");
/*Cargar utilidades */
require_once("./src/utils/SimpleLogger.php");
/*Cargando persistencia */
require_once("./src/persistence/MyConnection.php");

/*cargando entidades */
require_once("./src/persistence/entity/Season.php");
require_once("./src/persistence/entity/Review.php");
require_once("./src/persistence/entity/User.php");

/* Cargando respositorios */
require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositorySeason.php");
require_once("./src/persistence/repository/RepositoryReview.php");
require_once("./src/persistence/repository/RepositoryUser.php");


/* Cargando Controladores */
require_once("./src/controller/Contoller.php");
require_once("./src/controller/ControllerSeason.php");
require_once("./src/controller/ControllerReview.php");
require_once("./src/controller/ControllerUser.php");

/*
El segundo objetivo de este archivo es crear las Instancias de las clases que vamos a
estar ocupando
*/
$frontController = new FrontController();

/*Cargar instancia de utilerias */
SimpleLogger::getInstance()->info("Se ha creado el logger con exito",[]);

/*cargar  la instacia de presistencia */
MyConnetion::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexión con exito",[]);

?>