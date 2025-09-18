-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Sep 2025 pada 10.33
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `report-tim-quran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `classes`
--

INSERT INTO `classes` (`id`, `name`, `teacher_id`, `created_at`, `updated_at`) VALUES
(2, '7 Ibnu Sina', 1, '2025-09-17 21:08:04', '2025-09-17 21:14:50'),
(3, '7 Ibnu Rusydi', 2, '2025-09-17 21:09:32', '2025-09-17 21:09:32'),
(4, '7 Ibnu Bajah', 3, '2025-09-17 21:15:21', '2025-09-17 21:15:21'),
(5, '7 Ibnu Haitam', 4, '2025-09-17 21:15:39', '2025-09-17 21:15:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `hal` varchar(255) DEFAULT NULL,
  `psts_tahsin` varchar(255) DEFAULT NULL,
  `psts_tahfizh` varchar(255) DEFAULT NULL,
  `psts_hafalan` varchar(255) DEFAULT NULL,
  `psts_tasmi` varchar(255) DEFAULT NULL,
  `psts_matan` varchar(255) DEFAULT NULL,
  `psas_tahsin` varchar(255) DEFAULT NULL,
  `psas_tahfizh` varchar(255) DEFAULT NULL,
  `psas_hafalan` varchar(255) DEFAULT NULL,
  `psas_tasmi` varchar(255) DEFAULT NULL,
  `psas_matan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `hal`, `psts_tahsin`, `psts_tahfizh`, `psts_hafalan`, `psts_tasmi`, `psts_matan`, `psas_tahsin`, `psas_tahfizh`, `psas_hafalan`, `psas_tasmi`, `psas_matan`, `created_at`, `updated_at`) VALUES
(1, 1, '34', '78', '89', '87', '98', '67', '90', '99', '87', '79', '97', '2025-09-18 01:11:41', '2025-09-18 01:32:20'),
(2, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-18 01:11:41', '2025-09-18 01:11:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `groups`
--

CREATE TABLE `groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `groups`
--

INSERT INTO `groups` (`id`, `name`, `teacher_id`, `created_at`, `updated_at`) VALUES
(1, 'A', 5, '2025-09-17 22:53:27', '2025-09-17 22:53:27'),
(2, 'B', 6, '2025-09-17 23:26:54', '2025-09-17 23:26:54'),
(3, 'C', 7, '2025-09-17 23:27:02', '2025-09-17 23:27:02'),
(4, 'D', 8, '2025-09-17 23:27:12', '2025-09-17 23:27:12'),
(5, 'E', 9, '2025-09-17 23:27:20', '2025-09-17 23:27:20'),
(6, 'F', 10, '2025-09-17 23:27:29', '2025-09-17 23:27:29'),
(7, 'G', 11, '2025-09-17 23:27:41', '2025-09-17 23:27:41'),
(8, 'H', 2, '2025-09-17 23:27:51', '2025-09-17 23:27:51'),
(9, 'I', 12, '2025-09-17 23:27:59', '2025-09-17 23:27:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `homerooms`
--

CREATE TABLE `homerooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `homerooms`
--

INSERT INTO `homerooms` (`id`, `class_id`, `teacher_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2025-09-17 21:28:57', '2025-09-17 21:28:57'),
(2, 3, 2, '2025-09-17 21:29:14', '2025-09-17 21:29:14'),
(3, 4, 3, '2025-09-17 21:29:28', '2025-09-17 21:29:28'),
(4, 5, 4, '2025-09-17 21:29:39', '2025-09-17 21:29:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_18_012013_add_role_to_users_table', 2),
(5, '2025_09_18_013052_create_students_table', 3),
(6, '2025_09_18_030214_create_teachers_table', 4),
(7, '2025_09_18_030241_create_homerooms_table', 4),
(8, '2025_09_18_030309_add_teacher_and_homeroom_to_students_table', 4),
(9, '2025_09_18_032057_create_classes_table', 5),
(10, '2025_09_18_032356_create_school_classes_table', 6),
(11, '2025_09_18_035045_rename_homeroom_id_to_teacher_id_in_classes_table', 6),
(12, '2025_09_18_035335_fix_teacher_foreign_in_classes_table', 7),
(13, '2025_09_18_042404_add_class_id_to_homerooms_table', 7),
(15, '2025_09_18_051419_create_groups_table', 8),
(16, '2025_09_18_054437_update_students_table_relations', 9),
(17, '2025_09_18_072842_create_grades_table', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `school_classes`
--

CREATE TABLE `school_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('XdjhEK52vJVLZvSk6pR9ZZRsiaG7tjNJiUHbICky', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYmhJUVNUTXBUaUV4cFBIY0JMQTd3TllhTE8yMWNsWFoxVFB4MkRiTCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ncmFkZXMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1758184341);

-- --------------------------------------------------------

--
-- Struktur dari tabel `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_induk` varchar(255) NOT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat` varchar(255) DEFAULT NULL,
  `wali_kelas` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `teacher_id` bigint(20) UNSIGNED DEFAULT NULL,
  `homeroom_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `group_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `students`
--

INSERT INTO `students` (`id`, `no_induk`, `nama_siswa`, `jenis_kelamin`, `tempat`, `wali_kelas`, `created_at`, `updated_at`, `teacher_id`, `homeroom_id`, `kelas_id`, `group_id`) VALUES
(1, '001', 'A. Zikri Raytama Ribowo', 'L', '-', 'Murni Suciati, S.Sos', '2025-09-17 18:52:11', '2025-09-17 23:35:10', 9, NULL, 2, 5),
(2, '002', 'Adrian Danish Althaffaqih', 'L', '-', 'Murni Suciati, S.Sos', '2025-09-17 23:32:23', '2025-09-17 23:32:23', 7, NULL, 2, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Murni Suciati, S.Sos', NULL, NULL, '2025-09-17 20:17:52', '2025-09-17 20:17:52'),
(2, 'Risma Aprianti, S.Pd', NULL, NULL, '2025-09-17 20:18:24', '2025-09-17 20:18:24'),
(3, 'Poppy Adila Khofifah, S.Pd', NULL, NULL, '2025-09-17 20:18:48', '2025-09-17 20:18:48'),
(4, 'Nuni Yuniartini, S.Pd', NULL, NULL, '2025-09-17 20:19:07', '2025-09-17 20:19:07'),
(5, 'Edi Junaedi, S.Hum.', NULL, NULL, '2025-09-17 22:28:20', '2025-09-17 22:28:20'),
(6, 'Zalfa Fadilatul Aula, S.Hum.', NULL, NULL, '2025-09-17 22:29:13', '2025-09-17 22:29:13'),
(7, 'Ridho Darajat, Lc.', NULL, NULL, '2025-09-17 22:29:32', '2025-09-17 22:29:32'),
(8, 'Jayinah, S.Hum.', NULL, NULL, '2025-09-17 22:30:02', '2025-09-17 22:30:02'),
(9, 'Hamdan Zulfa, S.Hum.', NULL, NULL, '2025-09-17 22:31:07', '2025-09-17 22:31:07'),
(10, 'Utami Wulandari, S.Pd', NULL, NULL, '2025-09-17 22:31:26', '2025-09-17 22:31:26'),
(11, 'Irfan Firdaus, S.Hum.', NULL, NULL, '2025-09-17 22:32:03', '2025-09-17 22:32:03'),
(12, 'Mulki Ahmad Fauzi, S.Pd.', NULL, NULL, '2025-09-17 22:32:44', '2025-09-17 22:32:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'siswa',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Yana', 'yana@yana.com', NULL, '$2y$12$GvcfKO3L2KesV7Nfw/9dyeCooSXB0C0LJzU9fWi24qWmYWtmoQHVW', 'admin', NULL, '2025-09-17 18:16:50', '2025-09-17 18:16:50'),
(2, 'Mumun', 'mumu@mumun.com', NULL, '$2y$12$.rOVOy4ECx/00kTdiKy9pe.Ml9l3jHTf7ML6P/Mr3IKp5xMXlz8ka', 'siswa', NULL, '2025-09-17 18:23:48', '2025-09-17 18:23:48'),
(3, 'Maman', 'maman@maman.com', NULL, '$2y$12$BKBKxIvFD6aLJffjDz50Q./dB.0FGVHxTawY2pGVTnG8uQ3HJ3EhC', 'guru', NULL, '2025-09-17 18:24:44', '2025-09-17 18:24:44');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `classes_teacher_id_foreign` (`teacher_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grades_student_id_foreign` (`student_id`);

--
-- Indeks untuk tabel `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `groups_teacher_id_foreign` (`teacher_id`);

--
-- Indeks untuk tabel `homerooms`
--
ALTER TABLE `homerooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `homerooms_teacher_id_foreign` (`teacher_id`),
  ADD KEY `homerooms_class_id_foreign` (`class_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `school_classes`
--
ALTER TABLE `school_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_no_induk_unique` (`no_induk`),
  ADD KEY `students_homeroom_id_foreign` (`homeroom_id`),
  ADD KEY `students_kelas_id_foreign` (`kelas_id`),
  ADD KEY `students_teacher_id_foreign` (`teacher_id`);

--
-- Indeks untuk tabel `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teachers_email_unique` (`email`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `homerooms`
--
ALTER TABLE `homerooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `school_classes`
--
ALTER TABLE `school_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `homerooms`
--
ALTER TABLE `homerooms`
  ADD CONSTRAINT `homerooms_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `homerooms_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_homeroom_id_foreign` FOREIGN KEY (`homeroom_id`) REFERENCES `homerooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `students_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `classes` (`id`),
  ADD CONSTRAINT `students_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
