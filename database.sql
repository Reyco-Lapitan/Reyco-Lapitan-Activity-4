CREATE DATABASE IF NOT EXISTS pokemon_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pokemon_db;

CREATE TABLE IF NOT EXISTS pokemon (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dex_no INT NOT NULL,
  name VARCHAR(50) NOT NULL,
  type VARCHAR(20) NOT NULL,
  hp TINYINT UNSIGNED NOT NULL DEFAULT 50,
  attack TINYINT UNSIGNED NOT NULL DEFAULT 50,
  defense TINYINT UNSIGNED NOT NULL DEFAULT 50,
  image_url VARCHAR(255) DEFAULT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
-- Ang default admin (admin / admin123) ay awtomatikong nagagawa ng config.php sa unang bukas.

INSERT INTO pokemon (dex_no, name, type, hp, attack, defense, image_url, description) VALUES
(1,'Bulbasaur','Grass',45,49,49,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/1.png','Isang seed ang nakatanim sa likod nito mula pagkapanganak.'),
(4,'Charmander','Fire',39,52,43,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/4.png','Ang apoy sa dulo ng buntot nito ay nagpapakita ng lakas ng buhay niya.'),
(7,'Squirtle','Water',44,48,65,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/7.png','Nagtatago sa shell at nagtatalsik ng tubig kapag lumalaban.'),
(25,'Pikachu','Electric',35,55,40,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png','Nag-iipon ng kuryente sa pisngi at pinapakawalan kapag nagagalit.'),
(94,'Gengar','Ghost',60,65,60,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/94.png','Nagtatago sa dilim at sinusundan ang anino ng tao.'),
(133,'Eevee','Normal',55,55,50,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/133.png','Kayang mag-evolve sa maraming anyo depende sa kapaligiran.'),
(143,'Snorlax','Normal',160,110,65,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/143.png','Kumakain ng daan-daang kilo ng pagkain bago matulog ulit.'),
(149,'Dragonite','Dragon',91,134,95,'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/149.png','Mabait na dragon na kayang lumipad sa buong mundo nang mabilis.');
