DROP DATABASE IF EXISTS sistemaMindfulness;
CREATE DATABASE sistemaMindfulness;
USE sistemaMindfulness;

CREATE TABLE `sistemamindfulness`.`student` (
  `matricula` VARCHAR(25) NOT NULL,
  `name` VARCHAR(45) NOT NULL,
  `paternal_last_name` VARCHAR(45) NOT NULL,
  `maternal_last_name` VARCHAR(45) NOT NULL,
  `sex` ENUM('Hombre', 'Mujer') NOT NULL,
  `username` VARCHAR(25) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `status` ENUM('ACTIVO', 'BAJA TEMPORAL', 'BAJA DEFINITIVA') NOT NULL DEFAULT 'ACTIVO',
  `hire_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`matricula`));

CREATE TABLE `sistemamindfulness`.`teaching` (
  `teacher_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(45) NOT NULL,
  `paternal_last_name` VARCHAR(45) NOT NULL,
  `maternal_last_name` VARCHAR(45) NOT NULL,
  `sex` ENUM('Hombre', 'Mujer') NOT NULL,
  `username` VARCHAR(45) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `hire_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`teacher_id`));

CREATE TABLE `sistemamindfulness`.`resource` (
  `resource_id` INT NOT NULL AUTO_INCREMENT,
  `type` ENUM('Audio', 'Video', 'pdf', 'Link', 'Imagen') NOT NULL,
  `title` VARCHAR(45) NOT NULL,
  `url` VARCHAR(100) NOT NULL,
  `uploaded_resources` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`resource_id`));
  
CREATE TABLE `sistemamindfulness`.`mindfulnessactivity` (
  `mindfulness_activity_id` INT NOT NULL AUTO_INCREMENT,
  `activity_name` VARCHAR(45) NOT NULL,
  `description` TEXT NOT NULL,
  `duration` TINYINT NOT NULL,
  `purpose` VARCHAR(45) NOT NULL,
  `difficulty_level` ENUM('Basico', 'Intermedio', 'Avanzado') NOT NULL DEFAULT 'Basico',
  `resource_id` INT NOT NULL,
  `rating` DECIMAL(2,1) NOT NULL,
  `created_date_activity` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_date_activity` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`mindfulness_activity_id`),
  FOREIGN KEY (resource_id) REFERENCES `sistemamindfulness`.`resource`(resource_id));

CREATE TABLE `sistemamindfulness`.`studentactivity` (
  `student_activity_id` INT NOT NULL AUTO_INCREMENT,
  `assignment_date` DATETIME NOT NULL,
  `change_date` DATETIME NOT NULL,
  `status` ENUM('Pendiente', 'En progreso', 'Completada', 'Omitida') NOT NULL DEFAULT 'Pendiente',
  `teacher_rating` DECIMAL(2,1) NOT NULL,
  `student_rating` DECIMAL(2,1) NULL DEFAULT NULL,
  `student_comments` TEXT NULL DEFAULT NULL,
  `comments_teacher` TEXT NULL,
  `matricula` VARCHAR(25) NOT NULL,
  `teacher_id` INT NOT NULL,
  `mindfulness_activity_id` INT NOT NULL,
  PRIMARY KEY (`student_activity_id`),
    FOREIGN KEY (matricula)
    REFERENCES `sistemamindfulness`.`student` (matricula)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
    FOREIGN KEY (teacher_id)
    REFERENCES `sistemamindfulness`.`teaching` (teacher_id)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
    FOREIGN KEY (mindfulness_activity_id)
    REFERENCES `sistemamindfulness`.`mindfulnessactivity` (mindfulness_activity_id)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION);

CREATE TABLE `comments` (
  `comment_id` INT NOT NULL AUTO_INCREMENT,
  `mindfulness_activity_id` INT NOT NULL,
  `matricula` VARCHAR(25) NULL,
  `teacher_id` INT NULL,
  `comment_text` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
	FOREIGN KEY (`mindfulness_activity_id`) REFERENCES `mindfulnessactivity` (`mindfulness_activity_id`) ON DELETE CASCADE,
	FOREIGN KEY (`matricula`)
	REFERENCES `student` (`matricula`)
	ON DELETE CASCADE,
	FOREIGN KEY (`teacher_id`)
	REFERENCES `teaching` (`teacher_id`)
	ON DELETE CASCADE);

CREATE TABLE `sistemamindfulness`.`survey` (
  `survey_id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(45) NOT NULL,
  `description` TEXT NOT NULL,
  `type` ENUM('Satisfacción') NOT NULL DEFAULT 'Satisfacción',
  `creation_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  `closing_date` DATETIME NOT NULL,
  `state` ENUM('Activa', 'Cerrada') NOT NULL DEFAULT 'Activa',
  `teacher_id` INT NOT NULL,
  PRIMARY KEY (`survey_id`),
    FOREIGN KEY (`teacher_id`)
    REFERENCES `sistemamindfulness`.`teaching` (`teacher_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION);

CREATE TABLE `sistemamindfulness`.`option_set` (
  `set_id` INT NOT NULL AUTO_INCREMENT,
  `set_name` VARCHAR(100) NOT NULL UNIQUE, -- Ej: "Escala 1-5", "Frecuencia", "Abierta"
  `set_type` ENUM('Escala', 'Opción', 'Abierta') NOT NULL,
  PRIMARY KEY (`set_id`)
);

CREATE TABLE `sistemamindfulness`.`option_choice` (
  `choice_id` INT NOT NULL AUTO_INCREMENT,
  `set_id` INT NOT NULL,
  `choice_text` VARCHAR(255) NOT NULL, -- "1", "2", "Nunca", "Ocasionalmente"
  `choice_value` INT NULL, -- 1, 2, 3... (para 'escala')
  PRIMARY KEY (`choice_id`),
  FOREIGN KEY (`set_id`)
    REFERENCES `sistemamindfulness`.`option_set` (`set_id`)
    ON DELETE CASCADE -- Si se borra el set "Frecuencia", se borran sus opciones
);

CREATE TABLE `sistemamindfulness`.`survey_question` (
  `question_id` INT NOT NULL AUTO_INCREMENT,
  `survey_id` INT NOT NULL,
  `question_text` TEXT NOT NULL,
  `option_set_id` INT NOT NULL,
  PRIMARY KEY (`question_id`),
  FOREIGN KEY (`survey_id`)
    REFERENCES `sistemamindfulness`.`survey` (`survey_id`)
    ON DELETE CASCADE, -- Si se borra la encuesta, se borran sus preguntas
  FOREIGN KEY (`option_set_id`)
    REFERENCES `sistemamindfulness`.`option_set` (`set_id`)
    ON DELETE NO ACTION -- No se puede borrar un set (ej. "Escala 1-5") si una pregunta lo usa
);

CREATE TABLE `sistemamindfulness`.`survey_answer` (
  `answer_id` INT NOT NULL AUTO_INCREMENT,
  `survey_id` INT NOT NULL,
  `question_id` INT NULL, -- Se pone en NULL si se borra la pregunta
  `matricula` VARCHAR(25) NOT NULL,
  `numeric_value` DECIMAL(3,1) NULL, -- para 'escala'
  `text_value` TEXT NULL, -- para 'opcion' o 'abierta'
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`answer_id`),
  FOREIGN KEY (`survey_id`)
    REFERENCES `sistemamindfulness`.`survey` (`survey_id`)
    ON DELETE CASCADE, -- Si se borra la encuesta, se borran sus respuestas
  FOREIGN KEY (`question_id`)
    REFERENCES `sistemamindfulness`.`survey_question` (`question_id`)
    ON DELETE SET NULL, -- Si se borra la pregunta, la respuesta queda (pero nula)
  FOREIGN KEY (`matricula`)
    REFERENCES `sistemamindfulness`.`student` (`matricula`)
    ON DELETE NO ACTION,
  UNIQUE (`survey_id`, `question_id`, `matricula`)
);

-- Insertar los "Sets" (los tipos de respuesta)
INSERT INTO `option_set` (`set_id`, `set_name`, `set_type`) VALUES
(1, 'Escala 1-5 (Desacuerdo/Acuerdo)', 'Escala'),
(2, 'Pregunta abierta (Texto)', 'Abierta'),
(3, 'Frecuencia (Práctica)', 'Opcion'),
(4, 'Momento del día', 'Opcion'),
(5, 'Tipo de actividad preferida', 'Opcion');

-- Insertar las "Opciones" para cada Set
-- Opciones para el Set 1 (Escala 1-5)
INSERT INTO `option_choice` (`set_id`, `choice_text`, `choice_value`) VALUES
(1, '1 (Muy en desacuerdo)', 1),
(1, '2', 2),
(1, '3 (Neutral)', 3),
(1, '4', 4),
(1, '5 (Muy de acuerdo)', 5);

-- El Set 2 (Abierta) no necesita opciones en esta tabla.
-- Opciones para el Set 3 (Frecuencia)
INSERT INTO `option_choice` (`set_id`, `choice_text`) VALUES
(3, 'Nunca'),
(3, 'Ocasionalmente'),
(3, '1 o 2 veces por semana'),
(3, 'Más de 3 veces por semana');

-- Opciones para el Set 4 (Momento del Día)
INSERT INTO `option_choice` (`set_id`, `choice_text`) VALUES
(4, 'Por la mañana'),
(4, 'Durante la tarde'),
(4, 'Por la noche');

-- Opciones para el Set 5 (Tipo de Actividad)
INSERT INTO `option_choice` (`set_id`, `choice_text`) VALUES
(5, 'Respiración guiada'),
(5, 'Meditación corta'),
(5, 'Visualización o relajación'),
(5, 'Atención corporal o sensorial');


-- PARA PODER BORRAR ALUMNOS (Student)
ALTER TABLE `studentactivity` DROP FOREIGN KEY `studentactivity_ibfk_1`; 
ALTER TABLE `survey_answer` DROP FOREIGN KEY `survey_answer_ibfk_3`;

-- Si borro al alumno, borra sus tareas y respuestas
ALTER TABLE `studentactivity`
ADD CONSTRAINT `fk_studentactivity_student_cascade`
FOREIGN KEY (`matricula`) REFERENCES `student` (`matricula`)
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `survey_answer`
ADD CONSTRAINT `fk_survey_answer_student_cascade`
FOREIGN KEY (`matricula`) REFERENCES `student` (`matricula`)
ON DELETE CASCADE ON UPDATE CASCADE;

-- PARA PODER BORRAR ACTIVIDADES (MindfulnessActivity)
ALTER TABLE `studentactivity` DROP FOREIGN KEY `studentactivity_ibfk_3`;

-- Si borro la actividad, borra las asignaciones de los alumnos
ALTER TABLE `studentactivity`
ADD CONSTRAINT `fk_studentactivity_activity_cascade`
FOREIGN KEY (`mindfulness_activity_id`) REFERENCES `mindfulnessactivity` (`mindfulness_activity_id`)
ON DELETE CASCADE ON UPDATE CASCADE;


/*
SELECT * FROM student;
SELECT * FROM teaching;
SELECT * FROM resource;
SELECT * FROM studentActivity;
SELECT * FROM mindfulnessActivity;
SELECT * FROM survey_question;
SELECT * FROM survey;
SELECT * FROM option_set;
SELECT * FROM option_choice;
*/






















