-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июн 13 2026 г., 06:10
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `almaz_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contact_requests`
--

CREATE TABLE `contact_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(50) DEFAULT '',
  `message` text NOT NULL,
  `status` enum('new','processed') NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `contact_requests`
--

INSERT INTO `contact_requests` (`id`, `name`, `email`, `phone`, `message`, `status`, `created_at`) VALUES
(2, 'Артём', 'kozzzin.a.v@gmail.com', '+7 (798) 312-41-34', 'Перезвоните, чтобы уточнить условия заказа!', 'new', '2026-06-10 13:25:49');

-- --------------------------------------------------------

--
-- Структура таблицы `materials`
--

CREATE TABLE `materials` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(10) UNSIGNED NOT NULL,
  `unit` varchar(50) NOT NULL DEFAULT 'тонна',
  `description` text DEFAULT NULL,
  `characteristics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`characteristics`)),
  `image` varchar(255) DEFAULT 'default.jpg',
  `popular` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `materials`
--

INSERT INTO `materials` (`id`, `name`, `category`, `price`, `unit`, `description`, `characteristics`, `image`, `popular`) VALUES
(1, 'Песок строительный', 'Песок', 350, 'тонна', 'Песок строительный - универсальный материал, используемый в различных сферах строительства. Добывается открытым способом из карьеров, соответствует требованиям ГОСТ 8736-2014.', '{\"Модуль крупности\":\"1,5-2,0 мм\",\"Класс\":\"I класс\",\"Коэффициент фильтрации\":\"3-5 м\\/сут\",\"Насыпная плотность\":\"1,5-1,65 т\\/м³\",\"Влажность\":\"до 5%\"}', 'material_1_1774787701.webp', 1),
(2, 'Песок речной', 'Песок', 650, 'тонна', 'Речной песок - высококачественный материал, добываемый со дна рек. Отличается чистотой и однородностью фракционного состава. Идеален для кладочных и отделочных работ.', '{\"Модуль крупности\":\"1,8-2,2 мм\",\"Класс\":\"Высший класс\",\"Коэффициент фильтрации\":\"5-7 м\\/сут\",\"Насыпная плотность\":\"1,55-1,7 т\\/м³\",\"Содержание глины\":\"до 0,5%\"}', 'material_2_1774787708.jpg', 1),
(3, 'Щебень гранитный 5-20', 'Щебень', 1200, 'тонна', 'Гранитный щебень фракции 5-20 мм - высокопрочный материал для бетона и асфальтобетона. Соответствует ГОСТ 8267-93. Морозостойкость F300.', '{\"Фракция\":\"5-20 мм\",\"Марка прочности\":\"1200\",\"Морозостойкость\":\"F300\",\"Лещадность\":\"I группа\",\"Радиоактивность\":\"I класс\"}', 'material_3_1774787716.jpg', 1),
(4, 'Щебень гранитный 20-40', 'Щебень', 1100, 'тонна', 'Гранитный щебень фракции 20-40 мм - оптимальный выбор для дорожного строительства и производства бетона. Обеспечивает высокую прочность готовых конструкций.', '{\"Фракция\":\"20-40 мм\",\"Марка прочности\":\"1200\",\"Морозостойкость\":\"F300\",\"Лещадность\":\"I-II группа\",\"Насыпная плотность\":\"1,35 т\\/м³\"}', 'material_4_1774787724.jpg', 1),
(5, 'Щебень гравийный', 'Щебень', 850, 'тонна', 'Гравийный щебень - экономичный и экологически чистый материал. Применяется в дорожном строительстве, производстве бетона и ландшафтном дизайне.', '{\"Фракция\":\"5-20 мм\",\"Марка прочности\":\"800-1000\",\"Морозостойкость\":\"F150\",\"Лещадность\":\"II группа\",\"Насыпная плотность\":\"1,4 т\\/м³\"}', 'material_5_1774787732.jpg', 0),
(6, 'ПГС (Песчано-гравийная смесь)', 'ПГС', 550, 'тонна', 'Песчано-гравийная смесь природного происхождения. Универсальный материал для дорожных работ, устройства оснований и планировочных работ. Соответствует ГОСТ 23735-2014.', '{\"Содержание гравия\":\"20-30%\",\"Модуль крупности песка\":\"1,2-1,8 мм\",\"Коэффициент фильтрации\":\"3-7 м\\/сут\",\"Насыпная плотность\":\"1,65-1,75 т\\/м³\",\"Влажность\":\"3-8%\"}', 'material_6_1774787742.jpg', 1),
(7, 'ПГС обогащенная', 'ПГС', 750, 'тонна', 'Обогащенная песчано-гравийная смесь с повышенным содержанием гравия (до 50%). Применяется для производства бетона высоких марок и дорожных покрытий.', '{\"Содержание гравия\":\"40-50%\",\"Модуль крупности песка\":\"1,5-2,0 мм\",\"Марка прочности гравия\":\"800-1000\",\"Насыпная плотность\":\"1,7-1,85 т\\/м³\",\"Класс\":\"I класс\"}', 'material_7_1774787749.jpg', 0),
(8, 'ЦПС М-150', 'ЦПС', 380, 'тонна', 'Цементно-песчаная смесь М-150 - готовый к использованию материал для кладочных и штукатурных работ. Изготавливается из цемента М-400 и фракционированного песка.', '{\"Марка\":\"М-150\",\"Марка цемента\":\"М-400\",\"Подвижность\":\"Пк2\",\"Водостойкость\":\"W2\",\"Расход воды\":\"0,15-0,18 л\\/кг\"}', 'material_8_1774787757.jpg', 1),
(9, 'ЦПС М-200', 'ЦПС', 450, 'тонна', 'Цементно-песчаная смесь М-200 - универсальный материал для стяжки полов, кладки кирпича и бетонных работ. Обладает повышенной прочностью и морозостойкостью.', '{\"Марка\":\"М-200\",\"Марка цемента\":\"М-500\",\"Подвижность\":\"Пк3\",\"Прочность на сжатие\":\"20 МПа\",\"Морозостойкость\":\"F50\"}', 'material_9_1774787764.jpg', 0),
(10, 'Отсев гранитный', 'Щебень', 550, 'тонна', 'Гранитный отсев - мелкофракционный материал, получаемый при дроблении гранита. Применяется для производства тротуарной плитки, бетона и ландшафтных работ.', '{\"Фракция\":\"0-5 мм\",\"Марка прочности\":\"1200\",\"Морозостойкость\":\"F300\",\"Содержание пыли\":\"до 5%\",\"Насыпная плотность\":\"1,5 т\\/м³\"}', 'material_10_1774787771.jpg', 0),
(11, 'Щебень известняковый', 'Щебень', 680, 'тонна', 'Известняковый щебень - экологически чистый материал осадочного происхождения. Используется в дорожном строительстве, производстве извести и как щебень для фундамента.', '{\"Фракция\":\"20-40 мм\",\"Марка прочности\":\"400-600\",\"Морозостойкость\":\"F50-F100\",\"Лещадность\":\"II-III группа\",\"Насыпная плотность\":\"1,3 т\\/м³\"}', 'material_11_1774787779.jpg', 0),
(12, 'Песок карьерный мытый', 'Песок', 520, 'тонна', 'Карьерный песок, прошедший промывку для удаления глинистых примесей. Применяется для бетонных работ, устройства дренажей и ландшафтного дизайна.', '{\"Модуль крупности\":\"1,8-2,5 мм\",\"Класс\":\"I класс\",\"Содержание глины\":\"до 1%\",\"Коэффициент фильтрации\":\"5-7 м\\/сут\",\"Насыпная плотность\":\"1,6 т\\/м³\"}', 'material_12_1774787784.jpg', 0);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `total` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `delivery_address` varchar(255) DEFAULT '',
  `delivery_distance` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `delivery_cost` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `delivery_address`, `delivery_distance`, `delivery_cost`, `notes`, `created_at`, `completed_at`) VALUES
(1, 1, 11250, 'in_progress', 'Г. Ленск, ул. Первомайская, д. 30', 112, 22400, '', '2026-05-11 21:02:25', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `material_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `price` int(10) UNSIGNED NOT NULL,
  `total` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `material_id`, `name`, `quantity`, `price`, `total`) VALUES
(5, 1, 1, 'Песок строительный', 25, 450, 11250);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(50) DEFAULT '',
  `company` varchar(190) DEFAULT '',
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `company`, `password`, `role`, `created_at`) VALUES
(1, 'Администратор', 'admin@almaz.ru', '+79996033388', 'ООО «Алмаз»', '$2y$12$srgaFkvpTJFh5.DMCp9GyekPlkateINjKpfRnCisjy2Rbndl4l9U2', 'admin', '2024-01-01 00:00:00'),
(2, 'Иванов Иван Иванович', 'ivanov@example.ru', '+79991234567', 'ООО «СтройСервис»', '$2y$12$Uzwo8V4TI3HHVBcFscwqD.VytZ30ug6995ovWcgB.CkX5LKjYHiNS', 'user', '2024-06-15 00:00:00'),
(3, 'Yolo Whynot', 'lkosta674@gmail.com', '+7 (924) 362-37-80', 'ООО \"Бнал денег\"', '$2y$12$eRiCJeC9TuUN/daeRJ2Uv.zjYpKQhuWWjHRjETCDCtjFRiQ2DZKvS', 'user', '2026-05-11 00:00:00'),
(4, 'Артём', 'kozzzin.a.v@gmail.com', '+7 (798) 312-41-32', 'ООО \"РемКрепСтрой\"', '$2y$10$nzryhwoDgSASQX6.Sw5AgO4AYKurCEHsijBAGQHJ4oEkayB6y1neK', 'user', '2026-06-10 00:00:00');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_requests_status_index` (`status`);

--
-- Индексы таблицы `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `materials_category_index` (`category`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_index` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_index` (`order_id`),
  ADD KEY `order_items_material_id_index` (`material_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
