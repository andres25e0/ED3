CREATE DATABASE IF NOT EXISTS miraculous_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE miraculous_db;

DROP TABLE IF EXISTS episode;
DROP TABLE IF EXISTS review;
DROP TABLE IF EXISTS season;
DROP TABLE IF EXISTS character_profile;
DROP TABLE IF EXISTS miraculous;
DROP TABLE IF EXISTS user;

CREATE TABLE user(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE season(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE review(
    id INT AUTO_INCREMENT PRIMARY KEY,
    season_id INT NOT NULL,
    author VARCHAR(100) NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT NOT NULL,
    CONSTRAINT fk_review_season FOREIGN KEY (season_id) REFERENCES season(id) ON DELETE CASCADE
);

CREATE TABLE character_profile(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    alias VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE episode(
    id INT AUTO_INCREMENT PRIMARY KEY,
    season_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    episode_number INT NOT NULL,
    synopsis TEXT NOT NULL,
    CONSTRAINT fk_episode_season FOREIGN KEY (season_id) REFERENCES season(id) ON DELETE CASCADE,
    UNIQUE (season_id, episode_number)
);

CREATE TABLE miraculous(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    kwami VARCHAR(100) NOT NULL,
    power VARCHAR(200) NOT NULL,
    description TEXT NOT NULL
);

INSERT INTO user(name, phone, email, password) VALUES
('Administrador', '7771234567', 'admin@miraculous.com', '$2y$10$xB4YO7Tq//.1tbPi6qNHKOxLTm2rRAigVyi/bN.XgzjJBU9S1Xlte');

INSERT INTO season(name, year, description) VALUES
('Temporada 1', 2015, 'Marinette y Adrien reciben los Miraculous de la mariquita y del gato negro. Como Ladybug y Cat Noir protegen París de los villanos akumatizados por Hawk Moth sin conocer la identidad del otro.'),
('Temporada 2', 2017, 'Nuevos héroes reciben un Miraculous para apoyar a Ladybug y Cat Noir, mientras los ataques de Hawk Moth se vuelven más ingeniosos.'),
('Temporada 3', 2019, 'Ladybug asume más responsabilidades como líder del equipo de héroes y la amistad entre Marinette y sus compañeros se pone a prueba.'),
('Temporada 4', 2021, 'Marinette debe guardar sola el secreto de los Miraculous mientras enfrenta a un enemigo más poderoso que nunca.'),
('Temporada 5', 2022, 'La batalla contra el portador del Miraculous de la mariposa llega a su punto más alto y cambia la vida de Ladybug y Cat Noir.');

INSERT INTO review(season_id, author, rating, comment) VALUES
(1, 'Karla', 5, 'El inicio perfecto: presenta muy bien a los personajes y cada villano es diferente.'),
(2, 'José', 4, 'Me gustó que aparecieran más héroes, aunque algunos capítulos se sienten repetitivos.'),
(3, 'Andrés', 5, 'Las peleas en equipo hacen que sea de las mejores temporadas.'),
(4, 'Karla', 4, 'La historia se vuelve más seria y el secreto de Marinette genera mucho drama.'),
(5, 'José', 5, 'Un cierre épico, con muchas sorpresas para los fans.');

INSERT INTO character_profile(name, alias, description) VALUES
('Marinette Dupain-Cheng', 'Ladybug', 'Heroína de París y portadora del Miraculous de la mariquita.'),
('Adrien Agreste', 'Cat Noir', 'Compañero de Ladybug y portador del Miraculous del gato.');

INSERT INTO episode(season_id, name, episode_number, synopsis) VALUES
(1, 'Orígenes: Ladybug y Cat Noir', 1, 'Marinette y Adrien comienzan su aventura como héroes.');

INSERT INTO miraculous(name, kwami, power, description) VALUES
('Miraculous de la mariquita', 'Tikki', 'Creación', 'Pendientes utilizados por Ladybug.'),
('Miraculous del gato', 'Plagg', 'Destrucción', 'Anillo utilizado por Cat Noir.');
