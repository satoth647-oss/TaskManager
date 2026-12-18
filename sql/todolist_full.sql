SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `category` (
  `id_category` int(11) NOT NULL,
  `category` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `category` (`id_category`, `category`) VALUES
(1, 'house cleaning'),
(2, 'homework'),
(3, 'exam preparation'),
(4, 'playing games'),
(5, 'buy groceries');

CREATE TABLE `difficulty` (
  `id_difficulty` int(11) NOT NULL,
  `difficulty` varchar(20) NOT NULL,
  `Estimated_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `difficulty` (`id_difficulty`, `difficulty`, `Estimated_time`) VALUES
(1, 'easy', '00:02:00'),
(2, 'medium', '00:15:00'),
(3, 'hard', '01:00:00'),
(4, 'very hard', '03:00:00'),
(5, 'extreme', '08:00:00');

CREATE TABLE `priority` (
  `id_priority` int(11) NOT NULL,
  `priority` tinyint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `priority` (`id_priority`, `priority`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

CREATE TABLE `task` (
  `id_task` int(11) NOT NULL,
  `title_` varchar(15) NOT NULL,
  `description` varchar(100) NOT NULL,
  `Status` varchar(15) NOT NULL,
  `Id_User` int(11) DEFAULT NULL,
  `id_priority` int(11) DEFAULT NULL,
  `id_difficulty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `task` (`id_task`, `title_`, `description`, `Status`, `Id_User`, `id_priority`, `id_difficulty`) VALUES
(1, 'clean kitchen', 'clean all surfaces and dishes in the kitchen', 'Completed', 1, 1, 1),
(2, 'math homework', 'complete exercises from chapter 5', 'In progress', 2, 3, 3),
(3, 'buy groceries', 'buy vegetables, bread and milk', 'Not started', 3, 2, 1),
(4, 'study databases', 'prepare for the database exam', 'In progress', 1, 5, 4),
(5, 'cook dinner', 'prepare pasta with tomato sauce', 'Pending', 4, 2, 2),
(6, 'clean bedroom', 'vacuum and dust the bedroom', 'Not started', 5, 1, 1),
(7, 'physics exam', 'study chapters 3 and 4 for physics', 'Almost complete', 2, 4, 5),
(8, 'buy supplies', 'buy pens, notebooks and folders', 'Completed', 3, 1, 1),
(9, 'make lasagna', 'prepare lasagna for family dinner', 'Not started', 4, 3, 3),
(10, 'math exam', 'revise all formulas from semester', 'Pending', 5, 5, 5),
(11, 'clean bathroom', 'scrub tiles and clean toilet', 'In progress', 1, 2, 2),
(12, 'english essay', 'write 500 word essay on climate', 'Almost complete', 2, 3, 3),
(13, 'buy fruits', 'buy seasonal fruits from market', 'Completed', 3, 1, 1),
(14, 'bake a cake', 'bake chocolate cake for birthday', 'Not started', 4, 4, 4),
(15, 'gymnastic prep', 'do push ups and pull ups', 'Pending', 5, 4, 4),
(16, 'vacuum living', 'vacuum the living room and sofa', 'Almost complete', 1, 2, 2),
(17, 'start playing C', 'reach 15000 trophies', 'Not started', 2, 2, 2),
(18, 'beat the boss', 'defeat final boss in RE4', 'In progress', 3, 3, 3),
(19, 'play with frien', 'online gaming session with friends', 'Pending', 4, 1, 1);

CREATE TABLE `task_category` (
  `date_of_task` date NOT NULL,
  `id_task` int(11) NOT NULL,
  `id_category` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `task_category` (`date_of_task`, `id_task`, `id_category`) VALUES
('2023-06-14', 1, 1),
('2024-07-05', 2, 2),
('2025-09-13', 3, 5),
('2026-12-12', 4, 3),
('2021-05-03', 5, 1),
('2020-09-21', 6, 1),
('2024-08-30', 7, 3),
('2025-01-10', 8, 5),
('2025-03-13', 9, 1),
('2025-07-20', 10, 3),
('2026-03-24', 11, 1),
('2026-07-13', 12, 2),
('2024-02-07', 13, 5),
('2023-01-01', 14, 1),
('2023-12-31', 15, 3),
('2021-05-03', 16, 1),
('2021-07-04', 17, 4),
('2022-03-15', 18, 4),
('2022-09-17', 19, 4);

CREATE TABLE `user` (
  `Id_User` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `Birthdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `user` (`Id_User`, `username`, `Birthdate`) VALUES
(1, 'Jojo', '1970-03-02'),
(2, 'William', '2000-12-12'),
(3, 'Kamal', '2001-11-12'),
(4, 'Jamal', '1987-04-25'),
(5, 'Muhammad', '1999-06-16');

ALTER TABLE `category`
  ADD PRIMARY KEY (`id_category`);

ALTER TABLE `difficulty`
  ADD PRIMARY KEY (`id_difficulty`);

ALTER TABLE `priority`
  ADD PRIMARY KEY (`id_priority`);

ALTER TABLE `task`
  ADD PRIMARY KEY (`id_task`),
  ADD KEY `task_ibfk_1` (`Id_User`),
  ADD KEY `task_ibfk_2` (`id_difficulty`),
  ADD KEY `task_ibfk_3` (`id_priority`);

ALTER TABLE `task_category`
  ADD KEY `task_category_ibfk_1` (`id_task`),
  ADD KEY `task_category_ibfk_2` (`id_category`);

ALTER TABLE `user`
  ADD PRIMARY KEY (`Id_User`);

ALTER TABLE `task`
  ADD CONSTRAINT `task_ibfk_1` FOREIGN KEY (`Id_User`) REFERENCES `user` (`Id_User`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_2` FOREIGN KEY (`id_difficulty`) REFERENCES `difficulty` (`id_difficulty`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `task_ibfk_3` FOREIGN KEY (`id_priority`) REFERENCES `priority` (`id_priority`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `task_category`
  ADD CONSTRAINT `task_category_ibfk_1` FOREIGN KEY (`id_task`) REFERENCES `task` (`id_task`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_category_ibfk_2` FOREIGN KEY (`id_category`) REFERENCES `category` (`id_category`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

ALTER TABLE category   MODIFY id_category   INT NOT NULL AUTO_INCREMENT;
ALTER TABLE difficulty MODIFY id_difficulty INT NOT NULL AUTO_INCREMENT;
ALTER TABLE priority   MODIFY id_priority   INT NOT NULL AUTO_INCREMENT;
ALTER TABLE task       MODIFY id_task       INT NOT NULL AUTO_INCREMENT;
ALTER TABLE user       MODIFY Id_User       INT NOT NULL AUTO_INCREMENT;

ALTER TABLE priority ADD COLUMN label VARCHAR(20) NOT NULL DEFAULT '';
UPDATE priority SET label = CASE priority
  WHEN 1 THEN 'Very low' WHEN 2 THEN 'Low' WHEN 3 THEN 'Medium'
  WHEN 4 THEN 'High'     WHEN 5 THEN 'Critical' END;

CREATE TABLE status (
  id_status INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  status    VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO status (status) VALUES ('Pending'), ('In progress'), ('Completed'), ('Cancelled');

ALTER TABLE task ADD COLUMN id_status INT NULL;
UPDATE task t JOIN status s ON s.status = CASE t.Status
    WHEN 'Completed'       THEN 'Completed'
    WHEN 'In progress'     THEN 'In progress'
    WHEN 'Almost complete' THEN 'In progress'
    ELSE 'Pending'
  END
SET t.id_status = s.id_status;

ALTER TABLE task
  MODIFY id_status INT NOT NULL,
  ADD CONSTRAINT task_fk_status FOREIGN KEY (id_status) REFERENCES status (id_status)
      ON UPDATE CASCADE,
  DROP COLUMN Status;

ALTER TABLE task
  MODIFY title_      VARCHAR(100) NOT NULL,
  MODIFY description VARCHAR(255) NULL,
  ADD COLUMN due_date   DATE NULL,
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

UPDATE task t
JOIN (SELECT id_task, MIN(date_of_task) AS d FROM task_category GROUP BY id_task) x
  ON x.id_task = t.id_task
SET t.due_date = x.d;

ALTER TABLE task_category DROP FOREIGN KEY task_category_ibfk_2;
ALTER TABLE task_category
  DROP COLUMN date_of_task,
  MODIFY id_category INT NOT NULL,
  ADD PRIMARY KEY (id_task, id_category),
  ADD CONSTRAINT task_category_ibfk_2 FOREIGN KEY (id_category) REFERENCES category (id_category)
      ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE task
  ADD COLUMN updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

UPDATE task SET title_ = 'play with friends' WHERE title_ = 'play with frien';
