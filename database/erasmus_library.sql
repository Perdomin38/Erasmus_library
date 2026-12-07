-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-08-2026 a las 21:47:00
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `erasmus_library`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `status` varchar(20) DEFAULT 'available',
  `borrower_id` int(11) DEFAULT NULL,
  `genre` varchar(50) DEFAULT 'General',
  `tag` varchar(20) DEFAULT NULL,
  `cover_url` varchar(500) DEFAULT NULL,
  `stock` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `items`
--

INSERT INTO `items` (`id`, `title`, `status`, `borrower_id`, `genre`, `tag`, `cover_url`, `stock`) VALUES
(1, 'Clean Code: Agile Software Craftsmanship', 'available', 5, 'Technology', 'Bestseller', 'https://m.media-amazon.com/images/I/71T7aD3EOTL._UF1000,1000_QL80_.jpg', 3),
(2, 'The Pragmatic Programmer', 'available', 5, 'Technology', NULL, 'https://m.media-amazon.com/images/I/71f1jieYHNL._AC_UF1000,1000_QL80_.jpg', 3),
(3, 'Survival Czech: Language Basics', 'available', 5, 'Languages', 'Essential', 'https://m.media-amazon.com/images/I/71YGIFPIMcL._UF894,1000_QL80_.jpg', 4),
(4, 'Advanced PHP Web Development', 'available', 5, 'Technology', 'New', 'https://m.media-amazon.com/images/I/71ngJQSmQOL._UF1000,1000_QL80_.jpg', 5),
(5, 'History of Prague', 'available', 5, 'History', NULL, 'https://m.media-amazon.com/images/I/713as4uSAuL._AC_UF1000,1000_QL80_.jpg', 5),
(6, 'The Metamorphosis - Franz Kafka', 'available', NULL, 'Fiction', 'Classic', 'https://img.megabooks.cz/97802415/9780241573730.1.jpg', 5),
(7, '1984 - George Orwell', 'available', NULL, 'Fiction', NULL, 'https://m.media-amazon.com/images/I/71kxa1-0mfL.jpg', 5),
(8, 'European Union Law and Politics', 'available', NULL, 'Science', NULL, 'https://m.media-amazon.com/images/I/61Pu-D9Gc9L._AC_UF1000,1000_QL80_.jpg', 5),
(9, 'Erasmus Guide to Budget Travel', 'available', NULL, 'Lifestyle', 'New', 'https://m.media-amazon.com/images/I/71fq5az6E5L._UF1000,1000_QL80_.jpg', 5),
(10, 'Introduction to Algorithms', 'available', NULL, 'Technology', NULL, 'https://m.media-amazon.com/images/I/71BzulQc01L._AC_UF1000,1000_QL80_.jpg', 5),
(11, 'Design Patterns: Reusable Object-Oriented Software', 'available', NULL, 'Technology', 'Classic', 'https://m.media-amazon.com/images/I/81IGFC6oFmL._AC_UF1000,1000_QL80_.jpg', 5),
(12, 'JavaScript: The Good Parts', 'available', NULL, 'Technology', NULL, 'https://img-cloud.megaknihy.cz/20134441-large/83a141efa159b11eb935e17eaa18b28d/javascript-the-good-parts.jpg', 5),
(13, 'Artificial Intelligence: A Modern Approach', 'available', NULL, 'Technology', 'Essential', 'https://m.media-amazon.com/images/I/61nHC3YWZlL._AC_UF1000,1000_QL80_.jpg', 5),
(14, 'Grokking Algorithms', 'available', NULL, 'Technology', 'New', 'https://m.media-amazon.com/images/I/81HwgKQ39lS.jpg', 5),
(15, 'To Kill a Mockingbird - Harper Lee', 'available', NULL, 'Fiction', 'Classic', 'https://m.media-amazon.com/images/I/81OthjkJBuL.jpg', 5),
(16, 'Brave New World - Aldous Huxley', 'available', NULL, 'Fiction', NULL, 'https://m.media-amazon.com/images/I/81zE42gT3xL.jpg', 5),
(17, 'Fahrenheit 451 - Ray Bradbury', 'available', NULL, 'Fiction', 'Bestseller', 'https://m.media-amazon.com/images/I/61sKsbPb5GL._AC_UF1000,1000_QL80_.jpg', 5),
(18, 'Dune - Frank Herbert', 'available', NULL, 'Fiction', 'Bestseller', 'https://m.media-amazon.com/images/I/81ym3QUd3KL.jpg', 5),
(19, 'Sapiens: A Brief History of Humankind', 'available', NULL, 'History', 'Bestseller', 'https://img-cloud.megaknihy.cz/1082262-large/a9bcc24f5a5b24c5d01de8ccf844226c/sapiens-a-brief-history-of-humankind.jpg', 5),
(20, 'The Silk Roads: A New History of the World', 'available', NULL, 'History', NULL, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdsrM9kUHrte6GWkPRO5rdBjtc_wnusejAow&s', 5),
(21, 'Guns, Germs, and Steel', 'available', NULL, 'History', 'Essential', 'https://www.slovart.cz/buxus/images/image_29271_19_v1.jpeg', 5),
(22, 'A Brief History of Time - Stephen Hawking', 'available', NULL, 'Science', 'Classic', 'https://www.knihydobrovsky.cz/thumbs/book-detail/mod_eshop/produkty/611838/a-brief-history-of-time.jpg', 5),
(23, 'The Selfish Gene - Richard Dawkins', 'available', NULL, 'Science', NULL, 'https://mrtns.eu/tovar/_l/614/l614865.jpg?v=17724292372', 5),
(24, 'Cosmos - Carl Sagan', 'available', NULL, 'Science', 'Essential', 'https://m.media-amazon.com/images/I/91uHpL1ATXL._UF1000,1000_QL80_.jpg', 5),
(25, 'Fluent in 3 Months', 'available', NULL, 'Languages', 'Bestseller', 'https://m.media-amazon.com/images/I/A19A7JP2UYL._AC_UF1000,1000_QL80_.jpg', 5),
(26, 'English Grammar in Use', 'available', NULL, 'Languages', 'Classic', 'https://www.knihydobrovsky.cz/thumbs/book-detail/mod_eshop/produkty/151401562/9781108586627.jpg', 5),
(27, 'Mastering Spanish Vocabulary', 'available', NULL, 'Languages', NULL, 'https://m.media-amazon.com/images/I/71bTWMMYrXL._AC_UF1000,1000_QL80_.jpg', 5),
(28, 'Czech Step by Step', 'available', NULL, 'Languages', 'Essential', 'https://www.knihydobrovsky.cz/thumbs/book-detail/mod_eshop/produkty/c/cesky-krok-za-krokem-1-anglicky-20260214102618-9788074701290.jpg', 5),
(29, 'Clean Architecture', 'available', NULL, 'Technology', 'New', 'https://www.knihydobrovsky.cz/thumbs/book-detail/mod_eshop/produkty/c/clean-architecture-9780134494166_12.jpg', 5),
(30, 'The Lord of the Rings - J.R.R. Tolkien', 'available', NULL, 'Fiction', 'Classic', 'https://www.slovart.cz/buxus/images/image_30379_19_v1.jpeg', 5),
(31, 'The Great Gatsby - F. Scott Fitzgerald', 'available', NULL, 'Fiction', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780743273565-L.jpg', 5),
(32, 'Pride and Prejudice - Jane Austen', 'available', NULL, 'Fiction', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780141439518-L.jpg', 5),
(33, 'The Catcher in the Rye - J.D. Salinger', 'available', NULL, 'Fiction', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780316769488-L.jpg', 5),
(34, 'The Hobbit - J.R.R. Tolkien', 'available', NULL, 'Fiction', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780547928227-L.jpg', 5),
(35, 'Harry Potter and the Sorcerer\'s Stone', 'available', NULL, 'Fiction', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780590353427-L.jpg', 5),
(36, 'The Lord of the Rings - J.R.R. Tolkien', 'available', NULL, 'Fiction', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780544003415-L.jpg', 5),
(37, 'Animal Farm - George Orwell', 'available', NULL, 'Fiction', 'Essential', 'https://covers.openlibrary.org/b/isbn/9780451526342-L.jpg', 5),
(38, 'The Hitchhiker\'s Guide to the Galaxy', 'available', NULL, 'Fiction', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780345391803-L.jpg', 5),
(39, 'You Don\'t Know JS - Kyle Simpson', 'available', NULL, 'Technology', 'Essential', 'https://m.media-amazon.com/images/I/91-PASfiUVL._AC_UF1000,1000_QL80_.jpg', 5),
(40, 'Cracking the Coding Interview', 'available', NULL, 'Technology', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780984782857-L.jpg', 5),
(41, 'Eloquent JavaScript - Marijn Haverbeke', 'available', NULL, 'Technology', 'New', 'https://covers.openlibrary.org/b/isbn/9781593279509-L.jpg', 5),
(42, 'Head First Design Patterns', 'available', NULL, 'Technology', 'Essential', 'https://covers.openlibrary.org/b/isbn/9780596007126-L.jpg', 5),
(43, 'Python Crash Course - Eric Matthes', 'available', NULL, 'Technology', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9781593279288-L.jpg', 5),
(44, 'Refactoring - Martin Fowler', 'available', NULL, 'Technology', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780201485677-L.jpg', 5),
(45, 'Code Complete - Steve McConnell', 'available', NULL, 'Technology', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780735619678-L.jpg', 5),
(46, 'The Mythical Man-Month - Fred Brooks', 'available', NULL, 'Technology', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780201835953-L.jpg', 5),
(47, 'Thinking, Fast and Slow - Daniel Kahneman', 'available', NULL, 'Science', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780374533557-L.jpg', 5),
(48, 'The Origin of Species - Charles Darwin', 'available', NULL, 'Science', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780451529060-L.jpg', 5),
(49, 'Astrophysics for People in a Hurry', 'available', NULL, 'Science', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780393609394-L.jpg', 5),
(50, 'The Elegant Universe - Brian Greene', 'available', NULL, 'Science', 'Essential', 'https://covers.openlibrary.org/b/isbn/9780393338102-L.jpg', 5),
(51, '1776 - David McCullough', 'available', NULL, 'History', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780743226721-L.jpg', 5),
(52, 'The Diary of a Young Girl - Anne Frank', 'available', NULL, 'History', 'Essential', 'https://covers.openlibrary.org/b/isbn/9780553296983-L.jpg', 5),
(53, 'SPQR: A History of Ancient Rome', 'available', NULL, 'History', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780871404237-L.jpg', 5),
(54, 'A People\'s History of the United States', 'available', NULL, 'History', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780060838652-L.jpg', 5),
(55, 'Spanish for Dummies', 'available', NULL, 'Languages', 'Essential', 'https://m.media-amazon.com/images/I/61sUWEl2QIL._AC_UF1000,1000_QL80_.jpg', 5),
(56, 'The Elements of Style - Strunk & White', 'available', NULL, 'Languages', 'Classic', 'https://covers.openlibrary.org/b/isbn/9780205309023-L.jpg', 5),
(57, 'English Vocabulary in Use', 'available', NULL, 'Languages', 'Essential', 'https://covers.openlibrary.org/b/isbn/9781316631539-L.jpg', 5),
(58, 'Czech: An Essential Grammar', 'available', NULL, 'Languages', 'Essential', 'https://covers.openlibrary.org/b/isbn/9780415287852-L.jpg', 5),
(59, 'Atomic Habits - James Clear', 'available', NULL, 'Lifestyle', 'Bestseller', 'https://covers.openlibrary.org/b/isbn/9780735211292-L.jpg', 5),
(60, 'Lonely Planet Europe', 'available', NULL, 'Lifestyle', 'New', 'https://covers.openlibrary.org/b/isbn/9781787016774-L.jpg', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `item_id`, `borrow_date`, `return_date`) VALUES
(1, 5, 5, '2026-04-20', '2026-04-20'),
(2, 5, 1, '2026-04-20', '2026-04-20'),
(3, 5, 1, '2026-04-20', '2026-04-20'),
(4, 5, 3, '2026-04-20', '2026-04-20'),
(5, 5, 2, '2026-04-20', '2026-04-20'),
(6, 5, 59, '2026-04-20', '2026-04-20'),
(7, 5, 4, '2026-04-20', '2026-04-22'),
(8, 5, 1, '2026-04-22', '2026-04-22'),
(9, 5, 1, '2026-04-22', '2026-04-22'),
(10, 5, 1, '2026-04-22', '2026-04-22'),
(11, 5, 1, '2026-04-22', '2026-04-22'),
(12, 5, 1, '2026-04-22', '2026-04-22'),
(13, 5, 2, '2026-04-22', '2026-04-22'),
(14, 5, 3, '2026-04-22', '2026-04-22'),
(15, 5, 4, '2026-04-22', '2026-04-22'),
(16, 5, 5, '2026-04-22', '2026-04-22'),
(17, 5, 6, '2026-04-22', '2026-04-22'),
(18, 5, 1, '2026-04-23', '2026-04-23'),
(19, 5, 2, '2026-04-23', '2026-04-23'),
(20, 5, 1, '2026-04-23', '2026-04-23'),
(21, 5, 3, '2026-04-23', '2026-04-23'),
(22, 6, 1, '2026-04-24', NULL),
(23, 6, 2, '2026-04-24', NULL),
(24, 6, 3, '2026-04-24', NULL),
(25, 5, 1, '2026-05-06', NULL),
(26, 5, 2, '2026-05-06', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pwd` varchar(50) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `email`, `pwd`, `role`) VALUES
(5, 'student@example.com', 'student123', 'user'),
(6, 'admin@example.com', 'admin123', 'admin'),
(7, 'student2@example.com', 'student123', 'user');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrower_id` (`borrower_id`);

--
-- Indices de la tabla `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT de la tabla `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`borrower_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
