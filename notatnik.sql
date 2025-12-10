-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 03:08 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `notatnik`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `title`, `content`, `created`) VALUES
(1, 'to jest tytul pierwszej notatki, ale edytowany', 'to jest treść mojej pierwszej notatki, ale edytowana', '2025-12-09 14:22:01'),
(2, 'to jest tytul pierwszej notatki', '\r\n\r\nLorem ipsum dolor sit amet, consectetur adipiscing elit. In sed enim non urna posuere ultricies. Nunc ut nibh risus. Curabitur ac mauris vel lectus egestas volutpat. Donec a consectetur mi. Praesent porttitor diam eu justo pharetra, at sollicitudin urna fermentum. Suspendisse efficitur ligula est, sed mollis magna fermentum sed. Quisque ac mi in eros sollicitudin pellentesque. Suspendisse risus turpis, semper non egestas nec, cursus ac dui. Etiam ut mi placerat, elementum orci eget, vehicula diam. Ut sit amet diam et sem auctor viverra eget in purus.\r\n\r\nDuis at bibendum tellus, eget accumsan nunc. Proin justo augue, placerat a arcu nec, vehicula semper erat. Suspendisse at lorem neque. Nam luctus id nunc ac laoreet. Aenean aliquam sem sed eros porta facilisis. Sed lectus nisi, sollicitudin eleifend sapien ac, posuere vehicula leo. Integer lorem ante, congue quis dolor a, bibendum tincidunt urna. Suspendisse nec auctor est, et vestibulum purus. Integer ligula augue, finibus suscipit lobortis eget, eleifend eu nibh.\r\n\r\nDonec accumsan eleifend fermentum. Vivamus magna massa, vestibulum ut rhoncus hendrerit, ultricies ut nibh. Maecenas ac sodales metus. Sed quam risus, malesuada at tristique a, tincidunt pellentesque augue. Vestibulum tristique in nibh vitae sodales. In eget turpis arcu. Fusce faucibus dolor ligula, ut condimentum erat viverra eu. Fusce lectus orci, maximus vitae est quis, egestas accumsan odio.\r\n\r\nCras ante orci, dictum vel nunc sed, venenatis sollicitudin dolor. Nam porttitor felis eget sodales efficitur. Suspendisse potenti. Vestibulum mauris augue, semper sed lorem in, dapibus mollis tortor. Proin pulvinar sit amet lacus sed mattis. Fusce imperdiet lacus id eros sodales accumsan. Nullam consectetur ligula elit, nec auctor neque rhoncus eu. Donec eu commodo velit, nec pretium diam.\r\n\r\nProin et elit nec leo eleifend blandit vitae id libero. Cras a congue urna, quis laoreet neque. In eget dui a risus rutrum ultricies. Maecenas nibh purus, consectetur vitae lacinia eget, convallis vel mi. Maecenas quis sodales orci. Donec aliquet a lorem sit amet iaculis. Aenean convallis egestas dignissim. Suspendisse rhoncus sem sed mi iaculis vehicula. Curabitur lacinia blandit tristique. Donec vestibulum nisl ac lorem aliquet, et venenatis eros sodales. Morbi eget nulla eu elit tempor volutpat. ', '2025-12-09 14:23:14'),
(3, 'to jest trzecia notatka', 'lubie placki', '2025-12-09 14:25:57'),
(6, '', '', '2025-12-09 16:54:07');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
