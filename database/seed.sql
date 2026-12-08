-- Required demo accounts; passwords are bcrypt hashes.
SET NAMES utf8mb4;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2026_12_08_000001_create_classroom_tables', '1');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `phone`, `role`) VALUES ('1', 'Nguyễn Minh Anh', 'teacher1@example.com', NULL, '$2y$12$qKrk6.A6D5Si/AXxX8Uf8Otqlu/r2uNeMlaW58YDCC/K/lelI8A.G', NULL, '2026-12-08 04:51:15', '2026-12-08 04:51:15', 'teacher1', '0901000001', 'teacher');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `phone`, `role`) VALUES ('2', 'Trần Hoàng Nam', 'teacher2@example.com', NULL, '$2y$12$YFkrZ1h4CtyYdQQkzi54FeORjfdxpP.s5KMukCnC4U5XIeJ4Qd.aC', NULL, '2026-12-08 04:51:15', '2026-12-08 04:51:15', 'teacher2', '0901000002', 'teacher');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `phone`, `role`) VALUES ('3', 'Lê Thảo Linh', 'student1@example.com', NULL, '$2y$12$cNrQTgZz7tfm0dkmJGOcmeUscXIaKT5O98Eq8DujAIsTdbSQm2k0.', NULL, '2026-12-08 04:51:15', '2026-12-08 04:51:15', 'student1', '0902000001', 'student');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `phone`, `role`) VALUES ('4', 'Phạm Đức Huy', 'student2@example.com', NULL, '$2y$12$KejL/jJQq7pMHq/iI6D4Je5N4YJbnxWFNIONAX86RaqDJqzzlqJKK', NULL, '2026-12-08 04:51:16', '2026-12-08 04:51:16', 'student2', '0902000002', 'student');
