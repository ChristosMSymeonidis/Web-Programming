-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Φιλοξενητής: 127.0.0.1
-- Χρόνος δημιουργίας: 09 Δεκ 2024 στις 11:41:43
-- Έκδοση διακομιστή: 10.4.11-MariaDB
-- Έκδοση PHP: 7.4.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `student_db`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `students_ece`
--

CREATE TABLE `students_ece` (
  `sid` int(11) NOT NULL,
  `sam` int(11) NOT NULL,
  `sname` varchar(15) NOT NULL,
  `ssurname` varchar(20) NOT NULL,
  `sfather` varchar(15) NOT NULL,
  `syear` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Άδειασμα δεδομένων του πίνακα `students_ece`
--

INSERT INTO `students_ece` (`sid`, `sam`, `sname`, `ssurname`, `sfather`, `syear`) VALUES
(1, 1936, 'Christos', 'Symeonidis', 'Manthos', 2021),
(2, 1737, 'Thodoris', 'Taloumtzis', 'X', 2019),
(3, 1707, 'Giorgo', 'Papape', 'Proedros', 2019);

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `students_ece`
--
ALTER TABLE `students_ece`
  ADD PRIMARY KEY (`sid`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `students_ece`
--
ALTER TABLE `students_ece`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
