-- ==========================================================================
-- Base de datos: Miraculous - Reseñas de temporadas (MariaDB)
-- Ejecutar completo en DBeaver (Alt+X) o en la consola de MariaDB.
-- Usuario de prueba: admin@miraculous.com / Ladybug2026
-- ==========================================================================
CREATE DATABASE IF NOT EXISTS miraculous_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE miraculous_db;

DROP TABLE IF EXISTS review;
DROP TABLE IF EXISTS season;
DROP TABLE IF EXISTS user;

-- Usuarios que pueden iniciar sesión (la contraseña se guarda cifrada con password_hash)
CREATE TABLE user(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Temporadas de la serie
CREATE TABLE season(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    description TEXT NOT NULL
);

-- Reseñas de cada temporada (si se elimina la temporada se eliminan sus reseñas)
CREATE TABLE review(
    id INT AUTO_INCREMENT PRIMARY KEY,
    season_id INT NOT NULL,
    author VARCHAR(100) NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT NOT NULL,
    CONSTRAINT fk_review_season FOREIGN KEY (season_id) REFERENCES season(id) ON DELETE CASCADE
);

-- Datos iniciales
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
