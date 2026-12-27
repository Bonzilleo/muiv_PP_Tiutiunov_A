-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Дек 27 2026 г., 21:52
-- Версия сервера: 8.4.8-8-beget-1-2
-- Версия PHP: 8.3.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `v91632ur_praktik`
--

-- --------------------------------------------------------

--
-- Структура таблицы `activities`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 25 2026 г., 16:12
--

DROP TABLE IF EXISTS `activities`;
CREATE TABLE `activities` (
  `activity_id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `points_reward` int UNSIGNED NOT NULL,
  `event_date` date NOT NULL,
  `deadline_date` date DEFAULT NULL,
  `organizer_unit` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `activities`
--

INSERT INTO `activities` (`activity_id`, `category_id`, `title`, `description`, `points_reward`, `event_date`, `deadline_date`, `organizer_unit`, `is_active`, `created_at`) VALUES
(1, 3, 'День открытых дверей', 'Помощь в организации и проведении очных и онлайн-мероприятий университета для абитуриентов.', 150, '2027-01-31', '2027-01-18', 'Приёмная комиссия', 1, '2026-12-25 19:02:07'),
(2, 1, 'XXVII Международный конгресс молодой науки «Виттевские чтения-2027»', 'XXVII Международный конгресс молодой науки «Виттевские чтения – 2027» - научное мероприятие Московского университета имени С.Ю. Витте, направленное на представление результатов самостоятельных исследований молодых авторов, их профессиональное обсуждение и определение перспектив дальнейшей научной и проектной работы.\r\n\r\nВ центре внимания - связь фундаментальных и прикладных исследований, цифровых технологий, образования, права, управления и устойчивого развития».\r\n\r\nВ научной программе предусмотрено участие действующих научно-практических школ Университета, факультетов, филиалов, колледжа, студенческого научного общества и партнёрских исследовательских коллективов', 600, '2027-04-28', '2027-02-07', 'Кафедра Бизнес-информатики МУИВ', 1, '2026-12-25 19:04:48'),
(3, 1, 'VI Международная научно-практическая конференция «Цифровая трансформация социальных и экономических систем - DIGITAL2027»', 'XXVII Международный конгресс молодой науки «Виттевские чтения – 2027» - научное мероприятие Московского университета имени С.Ю. Витте, направленное на представление результатов самостоятельных исследований молодых авторов, их профессиональное обсуждение и определение перспектив дальнейшей научной и проектной работы.\r\n\r\nВ центре внимания - связь фундаментальных и прикладных исследований, цифровых технологий, образования, права, управления и устойчивого развития».\r\n\r\nВ научной программе предусмотрено участие действующих научно-практических школ Университета, факультетов, филиалов, колледжа, студенческого научного общества и партнёрских исследовательских коллективов', 600, '2027-01-29', '2026-11-21', 'Факультет информационных технологий МУИВ', 1, '2026-12-25 19:06:27'),
(4, 1, 'III Межвузовская научно-практическая конференция «Устойчивое развитие - выбор поколения будущего»', '26 ноября 2026 года состоится III Межвузовская научно-практическая конференция «Устойчивое развитие - выбор поколения будущего» для школьников и студентов колледжей с кейс-чемпионатом «Энергия выбора».\r\n\r\nОСНОВНАЯ ЦЕЛЬ КОНФЕРЕНЦИИ - создать для школьников и студентов колледжей единую площадку, на которой исследовательская деятельность непосредственно связана с поиском и обоснованием практических решений в области устойчивого развития, технологий, городской среды и ответственного потребления.', 600, '2026-11-26', '2026-11-15', 'Кафедра Бизнес-информатики МУИВ', 0, '2026-12-25 19:07:36'),
(5, 3, 'Фестиваль талантов', 'Открыт набор участников XII Фестиваля Талантов МУИВ!\r\n\r\nПоёшь? Танцуешь? Читаешь стихи так, что мурашки?\r\nЖонглируешь? Рисуешь? Играешь на редком инструменте?\r\nЗнаешь наизусть диалоги «Звёздных войн»?\r\nИли у тебя есть талант, о котором никто ещё не знает?\r\n\r\nЭто твой шанс выйти на сцену, показать себя и зарядить зал своей энергией!', 400, '2026-12-25', '2026-12-14', 'Студенческий совет МУ им.Витте', 1, '2026-12-25 19:09:48'),
(6, 3, '#МЫВМЕСТЕ - Месяц добрых дел', 'Месяц добрых дел: присоединяйтесь к большой акции #МЫВМЕСТЕ!\r\n\r\n \r\nОна пройдёт с 4 ноября по 4 декабря по всей России и объединит около 2,5 тысячи благотворительных, экологических и просветительских мероприятий. В 2026 году акция посвящена Году единства народов России.\r\n\r\n \r\nПомочь музею, записать историю своей семьи, сдать кровь или организовать встречу поколений — каждый сможет выбрать доброе дело по душе.', 300, '2026-11-04', '2026-10-31', 'Добро.РФ', 1, '2026-12-25 19:12:45');

-- --------------------------------------------------------

--
-- Структура таблицы `activity_categories`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 25 2026 г., 16:00
--

DROP TABLE IF EXISTS `activity_categories`;
CREATE TABLE `activity_categories` (
  `category_id` int UNSIGNED NOT NULL,
  `category_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon_class` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `activity_categories`
--

INSERT INTO `activity_categories` (`category_id`, `category_name`, `short_code`, `description`, `icon_class`, `is_active`) VALUES
(1, 'Научная деятельность', 'SCIENCE', 'Участие в научных конференциях, публикация статей РИНЦ/ВАК, работа в студенческом научном обществе.', NULL, 1),
(2, 'Проектная работа', 'PROJECT', 'Разработка цифровых продуктов, участие в проектных лабораториях и стартап-студии МУИВ.', NULL, 1),
(3, 'Волонтёрство и общественная жизнь', 'CULTURE', 'Помощь в организации дней открытых дверей, форумов, кураторство первокурсников.', NULL, 1),
(4, 'Спорт и здоровый образ жизни', 'SPORT', 'Участие в университетских спартакиадах, турнирах и сдаче нормативов ГТО.', NULL, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `activity_claims`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 15:52
--

DROP TABLE IF EXISTS `activity_claims`;
CREATE TABLE `activity_claims` (
  `claim_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `activity_id` int UNSIGNED NOT NULL,
  `reviewed_by` int UNSIGNED DEFAULT NULL,
  `proof_file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `participant_comment` text COLLATE utf8mb4_unicode_ci,
  `manager_comment` text COLLATE utf8mb4_unicode_ci,
  `awarded_points` int UNSIGNED NOT NULL DEFAULT '0',
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `activity_claims`
--

INSERT INTO `activity_claims` (`claim_id`, `user_id`, `activity_id`, `reviewed_by`, `proof_file_path`, `participant_comment`, `manager_comment`, `awarded_points`, `status`, `created_at`) VALUES
(1, 1, 2, 3, 'uploads/proofs/proof_1_1295952c022548c9.png', '', 'Требуется скан копия сертификата', 0, 'rejected', '2026-12-25 19:37:37'),
(2, 1, 3, 3, 'uploads/proofs/proof_1_e947390231ef9348.png', '', 'Заявка подтверждена. Начислены баллы с учётом коэффициента уровня (x1.00).', 600, 'approved', '2026-12-25 19:37:52'),
(3, 1, 5, 3, 'uploads/proofs/proof_1_b8f52b4cd8738b8d.png', '', 'Требуется фото отчет', 0, 'rejected', '2026-12-25 19:41:18'),
(4, 4, 1, 3, 'uploads/proofs/proof_4_4c773b83bc21828f.png', 'Тест', 'Некорретный файл', 0, 'rejected', '2026-12-27 18:50:03'),
(5, 4, 5, 3, 'uploads/proofs/proof_4_64da78f18ac246c0.png', 'тестовый забег', 'Принято', 400, 'approved', '2026-12-27 18:51:00');

-- --------------------------------------------------------

--
-- Структура таблицы `feedback_messages`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 16:02
--

DROP TABLE IF EXISTS `feedback_messages`;
CREATE TABLE `feedback_messages` (
  `message_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `sender_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','answered') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `reply_text` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `feedback_messages`
--

INSERT INTO `feedback_messages` (`message_id`, `user_id`, `sender_name`, `sender_email`, `subject`, `message_text`, `status`, `reply_text`, `created_at`) VALUES
(1, 1, 'Тютюнов Андрей Павлович', 'tiutiunovap@muiv.ru', 'Начисление баллов за мероприятие', 'Добрый день!\r\n\r\nПодскажите когда зачислят баллы за участие в фестивале талантов?\r\nЯ выслал диплом для подтверждения участия', 'new', NULL, '2026-12-25 19:51:44'),
(2, 1, 'Тютюнов Андрей Павлович', 'tiutiunovap@muiv.ru', 'Обмен баллов и выдача поощрений', 'Добрый день!\r\n\r\nПодскажите, есть ли еще в наличии фирменные футболки МУИВ?', 'answered', 'Добрый день!\r\nФутболки есть в наличии, актуальная информация о награде доступна на витрине наград', '2026-12-25 19:52:58'),
(3, NULL, 'Василий', 'vasily@mail.ru', 'Технический вопрос по работе личного кабинета', 'Добрый день!\r\n\r\nУ меня заблокировали аккаунт, к кому обращаться?', 'new', NULL, '2026-12-27 18:23:13'),
(4, 1, 'Тютюнов Андрей Павлович', 'tiutiunovap@muiv.ru', 'Подтверждение статуса заявки', 'Добрый день!\r\nПодскажите по мероприятию \"День открытых дверей\", как подтвердить участие?', 'answered', 'тест', '2026-12-27 18:25:09'),
(5, NULL, 'Иван Тестович', 'IvanTest@yahoo.com', 'Подтверждение статуса заявки', 'Тестовое сообщение', 'new', NULL, '2026-12-27 18:46:24'),
(6, 4, 'Василий Тестович Иванов', 'ivantest@muiv.ru', 'Начисление баллов за мероприятие', 'Тест №2', 'new', NULL, '2026-12-27 19:02:53');

-- --------------------------------------------------------

--
-- Структура таблицы `loyalty_levels`
--
-- Создание: Дек 25 2026 г., 15:36
--

DROP TABLE IF EXISTS `loyalty_levels`;
CREATE TABLE `loyalty_levels` (
  `level_id` int UNSIGNED NOT NULL,
  `level_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_points` int UNSIGNED NOT NULL DEFAULT '0',
  `accrual_multiplier` decimal(4,2) NOT NULL DEFAULT '1.00',
  `badge_color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#6c757d',
  `privileges_text` text COLLATE utf8mb4_unicode_ci,
  `sort_order` tinyint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `loyalty_levels`
--

INSERT INTO `loyalty_levels` (`level_id`, `level_name`, `min_points`, `accrual_multiplier`, `badge_color`, `privileges_text`, `sort_order`) VALUES
(1, 'Базовый', 0, 1.00, '#64748b', 'Стартовый статус участника. Доступ к базовым позициям витрины наград и участию во всех мероприятиях.', 1),
(2, 'Серебряный', 300, 1.15, '#0284c7', 'Повышенный коэффициент начисления (+15%), доступ к фирменному мерчу МУИВ и расширенному ассортименту наград.', 2),
(3, 'Золотой', 800, 1.30, '#d97706', 'Повышенный коэффициент начисления (+30%) и доступ к премиум-наградам.', 3);

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 25 2026 г., 16:27
--

DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `news_id` int UNSIGNED NOT NULL,
  `author_id` int UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`news_id`, `author_id`, `title`, `summary`, `content`, `image_path`, `published_at`) VALUES
(1, 2, 'Новое мероприятие: День открытых дверей', 'Открыт приём заявок на начисление +150 баллов за участие в мероприятии «День открытых дверей».', 'Помощь в организации и проведении очных и онлайн-мероприятий университета для абитуриентов.\n\nДата проведения: 31.01.2027. Начисление за подтверждённое участие: +150 бонусных баллов.', NULL, '2026-12-25 19:02:07'),
(2, 2, 'Новое мероприятие: XXVII Международный конгресс молодой науки «Виттевские чтения-2027»', 'Открыт приём заявок на начисление +600 баллов за участие в мероприятии «XXVII Международный конгресс молодой науки «Виттевские чтения-2027»».', 'XXVII Международный конгресс молодой науки «Виттевские чтения – 2027» - научное мероприятие Московского университета имени С.Ю. Витте, направленное на представление результатов самостоятельных исследований молодых авторов, их профессиональное обсуждение и определение перспектив дальнейшей научной и проектной работы.\r\n\r\nВ центре внимания - связь фундаментальных и прикладных исследований, цифровых технологий, образования, права, управления и устойчивого развития».\r\n\r\nВ научной программе предусмотрено участие действующих научно-практических школ Университета, факультетов, филиалов, колледжа, студенческого научного общества и партнёрских исследовательских коллективов\n\nДата проведения: 28.04.2027. Начисление за подтверждённое участие: +600 бонусных баллов.', NULL, '2026-12-25 19:04:48'),
(3, 2, 'Новое мероприятие: VI Международная научно-практическая конференция «Цифровая трансформация социальных и экономических систем - DIGITAL2027»', 'Открыт приём заявок на начисление +600 баллов за участие в мероприятии «VI Международная научно-практическая конференция «Цифровая трансформация социальных и экономических систем - DIGITAL2027»».', 'XXVII Международный конгресс молодой науки «Виттевские чтения – 2027» - научное мероприятие Московского университета имени С.Ю. Витте, направленное на представление результатов самостоятельных исследований молодых авторов, их профессиональное обсуждение и определение перспектив дальнейшей научной и проектной работы.\r\n\r\nВ центре внимания - связь фундаментальных и прикладных исследований, цифровых технологий, образования, права, управления и устойчивого развития».\r\n\r\nВ научной программе предусмотрено участие действующих научно-практических школ Университета, факультетов, филиалов, колледжа, студенческого научного общества и партнёрских исследовательских коллективов\n\nДата проведения: 29.01.2027. Начисление за подтверждённое участие: +600 бонусных баллов.', NULL, '2026-12-25 19:06:27'),
(4, 2, 'Новое мероприятие: III Межвузовская научно-практическая конференция «Устойчивое развитие - выбор поколения будущего»', 'Открыт приём заявок на начисление +600 баллов за участие в мероприятии «III Межвузовская научно-практическая конференция «Устойчивое развитие - выбор поколения будущего»».', '26 ноября 2026 года состоится III Межвузовская научно-практическая конференция «Устойчивое развитие - выбор поколения будущего» для школьников и студентов колледжей с кейс-чемпионатом «Энергия выбора».\r\n\r\nОСНОВНАЯ ЦЕЛЬ КОНФЕРЕНЦИИ - создать для школьников и студентов колледжей единую площадку, на которой исследовательская деятельность непосредственно связана с поиском и обоснованием практических решений в области устойчивого развития, технологий, городской среды и ответственного потребления.\n\nДата проведения: 26.11.2026. Начисление за подтверждённое участие: +600 бонусных баллов.', NULL, '2026-12-25 19:07:36'),
(5, 2, 'Новое мероприятие: Фестиваль талантов', 'Открыт приём заявок на начисление +400 баллов за участие в мероприятии «Фестиваль талантов».', 'Открыт набор участников XII Фестиваля Талантов МУИВ!\r\n\r\nПоёшь? Танцуешь? Читаешь стихи так, что мурашки?\r\nЖонглируешь? Рисуешь? Играешь на редком инструменте?\r\nЗнаешь наизусть диалоги «Звёздных войн»?\r\nИли у тебя есть талант, о котором никто ещё не знает?\r\n\r\nЭто твой шанс выйти на сцену, показать себя и зарядить зал своей энергией!\n\nДата проведения: 25.12.2026. Начисление за подтверждённое участие: +400 бонусных баллов.', NULL, '2026-12-25 19:09:48'),
(6, 2, 'Новое мероприятие: #МЫВМЕСТЕ - Месяц добрых дел', 'Открыт приём заявок на начисление +300 баллов за участие в мероприятии «#МЫВМЕСТЕ - Месяц добрых дел».', 'Месяц добрых дел: присоединяйтесь к большой акции #МЫВМЕСТЕ!\r\n\r\n \r\nОна пройдёт с 4 ноября по 4 декабря по всей России и объединит около 2,5 тысячи благотворительных, экологических и просветительских мероприятий. В 2026 году акция посвящена Году единства народов России.\r\n\r\n \r\nПомочь музею, записать историю своей семьи, сдать кровь или организовать встречу поколений — каждый сможет выбрать доброе дело по душе.\n\nДата проведения: 04.11.2026. Начисление за подтверждённое участие: +300 бонусных баллов.', NULL, '2026-12-25 19:12:45'),
(7, 2, 'Новое поощрение на витрине: Фирменный блокнот с символикой МУИВ', 'В каталоге поощрений появилась новая позиция «Фирменный блокнот с символикой МУИВ» стоимостью 100 баллов.', 'Качественный ежедневник формата А5 в твёрдой обложке.\n\nКатегория: Сувениры. Стоимость обмена: 100 баллов. Доступно на складе: 200 шт.', NULL, '2026-12-25 19:18:48'),
(8, 2, 'Новое поощрение на витрине: Фирменный термостакан МУИВ', 'В каталоге поощрений появилась новая позиция «Фирменный термостакан МУИВ» стоимостью 150 баллов.', 'Металлический термостакан объёмом 450 мл с двойными стенками и логотипом университета.\n\nКатегория: Сувениры. Стоимость обмена: 150 баллов. Доступно на складе: 100 шт.', NULL, '2026-12-25 19:20:06'),
(9, 2, 'Новое поощрение на витрине: Футболка с логотипом «Московский университет им. С.Ю. Витте»', 'В каталоге поощрений появилась новая позиция «Футболка с логотипом «Московский университет им. С.Ю. Витте»» стоимостью 300 баллов.', 'Категория: Мерч университета. Стоимость обмена: 300 баллов. Доступно на складе: 50 шт.', NULL, '2026-12-25 19:21:41'),
(10, 2, 'Новое поощрение на витрине: Настольный календарь МУИВ на учебный год', 'В каталоге поощрений появилась новая позиция «Настольный календарь МУИВ на учебный год» стоимостью 80 баллов.', 'Перекидной настольный календарь с символикой ЧОУВО «Московский университет имени С.Ю. Витте».\n\nКатегория: Сувениры. Стоимость обмена: 80 баллов. Доступно на складе: 150 шт.', NULL, '2026-12-25 19:23:23'),
(11, 2, 'Новое поощрение на витрине: Фирменный рюкзак МУИВ', 'В каталоге поощрений появилась новая позиция «Фирменный рюкзак МУИВ» стоимостью 800 баллов.', 'Городской рюкзак с защитным отделением для ноутбука. Доступен участникам со статусом «Золотой».\n\nКатегория: Мерч университета. Стоимость обмена: 800 баллов. Доступно на складе: 15 шт.', NULL, '2026-12-25 19:24:18'),
(12, 2, 'Новое поощрение на витрине: Толстовка с логотипом «Московский университет им. С.Ю. Витте»', 'В каталоге поощрений появилась новая позиция «Толстовка с логотипом «Московский университет им. С.Ю. Витте»» стоимостью 450 баллов.', 'Фирменная хлопковая толстовка тёмно-синего цвета с вышитой эмблемой МУИВ (размеры S–XL на выбор при получении).\n\nКатегория: Мерч университета. Стоимость обмена: 450 баллов. Доступно на складе: 30 шт.', NULL, '2026-12-25 19:24:52'),
(13, 2, 'Новое поощрение на витрине: Городской рюкзак МУИВ', 'В каталоге поощрений появилась новая позиция «Городской рюкзак МУИВ» стоимостью 800 баллов.', 'Городской рюкзак с защитным отделением для ноутбука. Доступен участникам со статусом «Золотой».\n\nКатегория: Мерч университета. Стоимость обмена: 800 баллов. Доступно на складе: 10 шт.', 'uploads/rewards/reward_a05455739d63.png', '2026-12-25 19:27:42');

-- --------------------------------------------------------

--
-- Структура таблицы `rewards`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 15:53
--

DROP TABLE IF EXISTS `rewards`;
CREATE TABLE `rewards` (
  `reward_id` int UNSIGNED NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reward_type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `cost_points` int UNSIGNED NOT NULL,
  `stock_qty` int UNSIGNED NOT NULL DEFAULT '0',
  `min_level_id` int UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `rewards`
--

INSERT INTO `rewards` (`reward_id`, `title`, `reward_type`, `description`, `cost_points`, `stock_qty`, `min_level_id`, `image_path`, `is_available`, `created_at`) VALUES
(1, 'Фирменный блокнот с символикой МУИВ', 'Сувениры', 'Качественный ежедневник формата А5 в твёрдой обложке.', 100, 200, 1, NULL, 1, '2026-12-25 19:18:48'),
(2, 'Фирменный термостакан МУИВ', 'Сувениры', 'Металлический термостакан объёмом 450 мл с двойными стенками и логотипом университета.', 150, 99, 1, NULL, 1, '2026-12-25 19:20:06'),
(3, 'Футболка с логотипом «Московский университет им. С.Ю. Витте»', 'Мерч университета', '', 300, 50, 2, NULL, 1, '2026-12-25 19:21:41'),
(4, 'Настольный календарь МУИВ на учебный год', 'Сувениры', 'Перекидной настольный календарь с символикой ЧОУВО «Московский университет имени С.Ю. Витте».', 80, 148, 1, NULL, 1, '2026-12-25 19:23:23'),
(5, 'Фирменный рюкзак МУИВ', 'Мерч университета', NULL, 1000, 0, 3, NULL, 0, '2026-12-25 19:24:18'),
(6, 'Толстовка с логотипом «Московский университет им. С.Ю. Витте»', 'Мерч университета', 'Фирменная хлопковая толстовка тёмно-синего цвета с вышитой эмблемой МУИВ (размеры S–XL на выбор при получении).', 450, 30, 2, NULL, 1, '2026-12-25 19:24:52'),
(7, 'Городской рюкзак МУИВ', 'Мерч университета', 'Городской рюкзак с защитным отделением для ноутбука. Доступен участникам со статусом «Золотой».', 800, 10, 3, 'uploads/rewards/reward_a05455739d63.png', 1, '2026-12-25 19:27:42');

-- --------------------------------------------------------

--
-- Структура таблицы `reward_orders`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 15:55
--

DROP TABLE IF EXISTS `reward_orders`;
CREATE TABLE `reward_orders` (
  `order_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `reward_id` int UNSIGNED NOT NULL,
  `points_spent` int UNSIGNED NOT NULL,
  `pickup_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pickup_location` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('new','ready','issued','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `issued_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reward_orders`
--

INSERT INTO `reward_orders` (`order_id`, `user_id`, `reward_id`, `points_spent`, `pickup_code`, `pickup_location`, `status`, `created_at`, `issued_at`) VALUES
(1, 1, 2, 150, 'MUIV-3741', 'Главный корпус, ауд. 314 (Кафедра Бизнес-информатики)', 'new', '2026-12-25 19:50:12', NULL),
(2, 1, 4, 80, 'MUIV-6629', 'Главный корпус, ауд. 314 (Кафедра Бизнес-информатики)', 'new', '2026-12-25 19:50:18', NULL),
(3, 4, 4, 80, 'MUIV-4025', 'Главный корпус, ауд. 314 (Кафедра Бизнес-информатики)', 'issued', '2026-12-27 18:53:24', '2026-12-27 18:55:26');

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--
-- Создание: Дек 25 2026 г., 15:36
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `role_id` int UNSIGNED NOT NULL,
  `role_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `access_level` tinyint UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`role_id`, `role_code`, `role_name`, `description`, `access_level`) VALUES
(1, 'admin', 'Администратор', 'Полный доступ ко всем разделам системы, управление пользователями, ролями, настройками программы и БД', 100),
(2, 'manager', 'Менеджер', 'Модерация заявок на баллы, управление заказами поощрений, ответы на обращения, формирование отчётов', 50),
(3, 'student', 'Участник', 'Доступ к личному кабинету участника программы лояльности, подача заявок, обмен баллов на награды', 10);

-- --------------------------------------------------------

--
-- Структура таблицы `transactions`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 15:53
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
  `transaction_id` int UNSIGNED NOT NULL,
  `wallet_id` int UNSIGNED NOT NULL,
  `manager_id` int UNSIGNED DEFAULT NULL,
  `operation_type` enum('increase','deduction') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int UNSIGNED NOT NULL,
  `balance_after` int NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `wallet_id`, `manager_id`, `operation_type`, `amount`, `balance_after`, `reason`, `reference_code`, `created_at`) VALUES
(1, 1, 3, 'increase', 600, 600, 'Подтверждение заявки #2: VI Международная научно-практическая конференция «Цифровая трансформация социальных и экономических систем - DIGITAL2027»', 'CLAIM-002', '2026-12-25 19:49:21'),
(2, 1, NULL, 'deduction', 150, 450, 'Обмен баллов: Фирменный термостакан МУИВ', 'MUIV-3741', '2026-12-25 19:50:12'),
(3, 1, NULL, 'deduction', 80, 370, 'Обмен баллов: Настольный календарь МУИВ на учебный год', 'MUIV-6629', '2026-12-25 19:50:18'),
(4, 1, 2, 'increase', 100, 470, 'Ручная корректировка администратором: Тест', 'MANUAL-ADJ', '2026-12-25 20:20:23'),
(5, 1, 2, 'deduction', 100, 370, 'Ручная корректировка администратором: Списывание ошибочной операции', 'MANUAL-ADJ', '2026-12-25 20:20:43'),
(6, 4, 3, 'increase', 400, 400, 'Подтверждение заявки #5: Фестиваль талантов', 'CLAIM-005', '2026-12-27 18:51:48'),
(7, 4, NULL, 'deduction', 80, 320, 'Обмен баллов: Настольный календарь МУИВ на учебный год', 'MUIV-4025', '2026-12-27 18:53:24');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 16:00
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int UNSIGNED NOT NULL,
  `role_id` int UNSIGNED NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `student_card_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faculty` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `study_group` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `email`, `password_hash`, `full_name`, `student_card_number`, `faculty`, `study_group`, `phone`, `avatar_path`, `is_active`, `created_at`) VALUES
(1, 3, 'tiutiunovap@muiv.ru', '$2y$12$c0C0/AN7ciEEGIVkiqY9TuCWQTRzZcA7Rky2w0wWy/NVXFw0orqPG', 'Тютюнов Андрей Павлович', '70196969', 'Факультет информационных технологий', 'н.ИВДт 30.1/Б2-22', '+7(916)323-29-97', 'uploads/avatars/avatar_1_6e2a7d1878b3bb51.png', 1, '2026-12-25 18:46:22'),
(2, 1, 'admin_loyalty@muiv.ru', '$2y$12$rBQnbKCYIZFaDC0OYAYZcO1PjMuN5//LHh/gnyNBoTJ7enoUX3QOu', 'Администратор', '-', 'Факультет информационных технологий', '-', '-', NULL, 1, '2026-12-25 18:54:55'),
(3, 2, 'manager1@muiv.ru', '$2y$12$/adymaXr6XPbB0w2yyK5COhqOA6h.JCvigz7mOS.TErbgiGc251K2', 'Федоров Олег Дмитриевич', '-', 'Факультет информационных технологий', '-', '-', NULL, 1, '2026-12-25 18:55:57'),
(4, 3, 'ivantest@muiv.ru', '$2y$12$7TSAMa5HwFi9sqFJ0eErweHEj4jHbqkUVAI5nphFZt4qeUEd5/1da', 'Василий Тестович Иванов', '123512233641', 'Факультет информационных технологий', 'Test010101', '01010101', NULL, 1, '2026-12-27 18:48:09');

-- --------------------------------------------------------

--
-- Структура таблицы `user_wallets`
--
-- Создание: Дек 25 2026 г., 15:36
-- Последнее обновление: Дек 27 2026 г., 15:53
--

DROP TABLE IF EXISTS `user_wallets`;
CREATE TABLE `user_wallets` (
  `wallet_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `level_id` int UNSIGNED NOT NULL,
  `account_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_balance` int NOT NULL DEFAULT '0',
  `total_earned` int UNSIGNED NOT NULL DEFAULT '0',
  `total_spent` int UNSIGNED NOT NULL DEFAULT '0',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `user_wallets`
--

INSERT INTO `user_wallets` (`wallet_id`, `user_id`, `level_id`, `account_number`, `current_balance`, `total_earned`, `total_spent`, `updated_at`) VALUES
(1, 1, 2, 'MUIV-2026-0001', 370, 700, 330, '2026-12-25 20:20:43'),
(2, 2, 1, 'MUIV-2026-0002', 0, 0, 0, '2026-12-25 18:54:55'),
(3, 3, 1, 'MUIV-2026-0003', 0, 0, 0, '2026-12-25 18:55:57'),
(4, 4, 2, 'MUIV-2026-0004', 320, 400, 80, '2026-12-27 18:53:24');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `idx_activities_category_id` (`category_id`),
  ADD KEY `idx_activities_event_date` (`event_date`);

--
-- Индексы таблицы `activity_categories`
--
ALTER TABLE `activity_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_activity_categories_code` (`short_code`);

--
-- Индексы таблицы `activity_claims`
--
ALTER TABLE `activity_claims`
  ADD PRIMARY KEY (`claim_id`),
  ADD KEY `idx_activity_claims_user_id` (`user_id`),
  ADD KEY `idx_activity_claims_activity_id` (`activity_id`),
  ADD KEY `idx_activity_claims_reviewed_by` (`reviewed_by`),
  ADD KEY `idx_activity_claims_status` (`status`);

--
-- Индексы таблицы `feedback_messages`
--
ALTER TABLE `feedback_messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `idx_feedback_messages_user_id` (`user_id`),
  ADD KEY `idx_feedback_messages_status` (`status`);

--
-- Индексы таблицы `loyalty_levels`
--
ALTER TABLE `loyalty_levels`
  ADD PRIMARY KEY (`level_id`),
  ADD UNIQUE KEY `uq_loyalty_levels_name` (`level_name`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`),
  ADD KEY `idx_news_author_id` (`author_id`);

--
-- Индексы таблицы `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`reward_id`),
  ADD KEY `idx_rewards_min_level_id` (`min_level_id`),
  ADD KEY `idx_rewards_is_available` (`is_available`);

--
-- Индексы таблицы `reward_orders`
--
ALTER TABLE `reward_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `uq_reward_orders_pickup_code` (`pickup_code`),
  ADD KEY `idx_reward_orders_user_id` (`user_id`),
  ADD KEY `idx_reward_orders_reward_id` (`reward_id`),
  ADD KEY `idx_reward_orders_status` (`status`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `uq_roles_code` (`role_code`);

--
-- Индексы таблицы `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `idx_transactions_wallet_id` (`wallet_id`),
  ADD KEY `idx_transactions_manager_id` (`manager_id`),
  ADD KEY `idx_transactions_created_at` (`created_at`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role_id` (`role_id`);

--
-- Индексы таблицы `user_wallets`
--
ALTER TABLE `user_wallets`
  ADD PRIMARY KEY (`wallet_id`),
  ADD UNIQUE KEY `uq_user_wallets_user_id` (`user_id`),
  ADD UNIQUE KEY `uq_user_wallets_account_number` (`account_number`),
  ADD KEY `idx_user_wallets_level_id` (`level_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `activities`
--
ALTER TABLE `activities`
  MODIFY `activity_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `activity_categories`
--
ALTER TABLE `activity_categories`
  MODIFY `category_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `activity_claims`
--
ALTER TABLE `activity_claims`
  MODIFY `claim_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `feedback_messages`
--
ALTER TABLE `feedback_messages`
  MODIFY `message_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `loyalty_levels`
--
ALTER TABLE `loyalty_levels`
  MODIFY `level_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `rewards`
--
ALTER TABLE `rewards`
  MODIFY `reward_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `reward_orders`
--
ALTER TABLE `reward_orders`
  MODIFY `order_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `user_wallets`
--
ALTER TABLE `user_wallets`
  MODIFY `wallet_id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `fk_activities_category` FOREIGN KEY (`category_id`) REFERENCES `activity_categories` (`category_id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `activity_claims`
--
ALTER TABLE `activity_claims`
  ADD CONSTRAINT `fk_activity_claims_activity` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`activity_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_activity_claims_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_activity_claims_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `feedback_messages`
--
ALTER TABLE `feedback_messages`
  ADD CONSTRAINT `fk_feedback_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `fk_news_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `rewards`
--
ALTER TABLE `rewards`
  ADD CONSTRAINT `fk_rewards_min_level` FOREIGN KEY (`min_level_id`) REFERENCES `loyalty_levels` (`level_id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `reward_orders`
--
ALTER TABLE `reward_orders`
  ADD CONSTRAINT `fk_reward_orders_reward` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`reward_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reward_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_manager` FOREIGN KEY (`manager_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transactions_wallet` FOREIGN KEY (`wallet_id`) REFERENCES `user_wallets` (`wallet_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `user_wallets`
--
ALTER TABLE `user_wallets`
  ADD CONSTRAINT `fk_user_wallets_level` FOREIGN KEY (`level_id`) REFERENCES `loyalty_levels` (`level_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_wallets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
