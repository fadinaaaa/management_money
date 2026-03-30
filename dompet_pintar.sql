-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 16 Jan 2025 pada 06.36
-- Versi server: 8.0.30
-- Versi PHP: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dompet_pintar`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `user_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `type`, `user_id`, `created_at`, `updated_at`) VALUES
(22, 'Gaji', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(23, 'Bonus', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(24, 'Investasi', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(25, 'Bisnis', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(26, 'Freelance', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(27, 'Hadiah', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(28, 'Lainnya', 'income', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(29, 'Makanan & Minuman', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(30, 'Transportasi', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(31, 'Belanja', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(32, 'Tagihan & Utilitas', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(33, 'Hiburan', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(34, 'Kesehatan', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(35, 'Pendidikan', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(36, 'Asuransi', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(37, 'Donasi', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(38, 'Cicilan', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(39, 'Rumah Tangga', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(40, 'Perawatan Pribadi', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(41, 'Olahraga', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50'),
(42, 'Lainnya', 'expense', 1, '2025-01-16 00:58:50', '2025-01-16 00:58:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` int NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text,
  `type` enum('income','expense') NOT NULL,
  `transaction_date` date NOT NULL,
  `category_id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `amount`, `description`, `type`, `transaction_date`, `category_id`, `user_id`, `created_at`, `updated_at`) VALUES
(3, 343434.00, 'nfgbfbgfbfg', 'income', '2025-01-22', 22, 1, '2025-01-15 18:15:11', '2025-01-15 18:15:11'),
(4, 54545.00, 'bbgg', 'expense', '2025-01-14', 29, 1, '2025-01-15 18:15:36', '2025-01-15 18:15:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '$2y$10$4GkNedoyvu.3zHS/IFGOQ.WfeblYM5/TeKiKOCd/7eNCcWK9IWEiy', '2025-01-15 17:53:02', '2025-01-15 17:53:02');

--
-- Trigger `users`
--
DELIMITER $$
CREATE TRIGGER `after_user_insert` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    -- Insert kategori pendapatan default
    INSERT INTO categories (name, type, user_id) VALUES
    ('Gaji', 'income', NEW.id),
    ('Bonus', 'income', NEW.id),
    ('Investasi', 'income', NEW.id),
    ('Bisnis', 'income', NEW.id),
    ('Freelance', 'income', NEW.id),
    ('Hadiah', 'income', NEW.id),
    ('Lainnya', 'income', NEW.id);

    -- Insert kategori pengeluaran default
    INSERT INTO categories (name, type, user_id) VALUES
    ('Makanan & Minuman', 'expense', NEW.id),
    ('Transportasi', 'expense', NEW.id),
    ('Belanja', 'expense', NEW.id),
    ('Tagihan & Utilitas', 'expense', NEW.id),
    ('Hiburan', 'expense', NEW.id),
    ('Kesehatan', 'expense', NEW.id),
    ('Pendidikan', 'expense', NEW.id),
    ('Asuransi', 'expense', NEW.id),
    ('Donasi', 'expense', NEW.id),
    ('Cicilan', 'expense', NEW.id),
    ('Rumah Tangga', 'expense', NEW.id),
    ('Perawatan Pribadi', 'expense', NEW.id),
    ('Olahraga', 'expense', NEW.id),
    ('Lainnya', 'expense', NEW.id);
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_type_idx` (`user_id`,`type`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_date_idx` (`user_id`,`transaction_date`),
  ADD KEY `category_idx` (`category_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `email_idx` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
