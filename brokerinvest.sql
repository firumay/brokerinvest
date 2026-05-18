-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 22 2025 г., 14:21
-- Версия сервера: 8.0.19
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `brokerinvest`
--

-- --------------------------------------------------------

--
-- Структура таблицы `announcements`
--

CREATE TABLE `announcements` (
  `id` int NOT NULL,
  `typeAD` varchar(255) NOT NULL,
  `view` varchar(255) NOT NULL,
  `typeES` varchar(255) NOT NULL,
  `period` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `floor` varchar(255) NOT NULL,
  `apartNumber` varchar(255) NOT NULL,
  `roominess` varchar(255) NOT NULL,
  `square` varchar(255) NOT NULL,
  `repair` varchar(255) NOT NULL,
  `kitchenSquare` varchar(255) NOT NULL,
  `windows` varchar(255) NOT NULL,
  `typeWin` varchar(255) NOT NULL,
  `viewWin` varchar(255) NOT NULL,
  `bathroom` varchar(255) NOT NULL,
  `balcony` varchar(255) NOT NULL,
  `sunWin` varchar(255) NOT NULL,
  `facilities` varchar(255) NOT NULL,
  `plate` varchar(255) NOT NULL,
  `services` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `encumbrance` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `phoneNumber` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `status_id` int NOT NULL,
  `realtor_id` int NOT NULL,
  `region` varchar(255) NOT NULL,
  `image` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `announcements`
--

INSERT INTO `announcements` (`id`, `typeAD`, `view`, `typeES`, `period`, `address`, `floor`, `apartNumber`, `roominess`, `square`, `repair`, `kitchenSquare`, `windows`, `typeWin`, `viewWin`, `bathroom`, `balcony`, `sunWin`, `facilities`, `plate`, `services`, `price`, `encumbrance`, `description`, `phoneNumber`, `email`, `fullname`, `user_id`, `status_id`, `realtor_id`, `region`, `image`) VALUES
(25, 'Аренда', 'Вторичная', 'Квартира', 'Длительный', 'Пригородная улица, 21к4', '4', '18', '2-комн.', '48', 'Современный', '10', 'Пластиковые', 'Обычные', 'a:1:{i:0;s:12:\"Дороги\";}', 'Совмещенный', 'Балкон', 'Часть окон', '', 'Электрическая', '', '43 000', 'Нет', 'Сдаётся 2-комнатная квартира площадью 48 кв.м. с дизайнерским ремонтом на 4 этаже в 14-этажном доме на срок от 11 месяцев. Из техники есть:\r\n– Телевизор\r\n– Духовой шкаф\r\n– Стиральная машина\r\n– Холодильник\r\n– Кондиционер\r\n– Микроволновка\r\n \r\nДом - кирпичный, окна выходят во двор. В подъезде 1 лифт - 0 грузовых и 1 пассажирский. Во дворе есть парковка за шлагбаумом.\r\n \r\nЖилец оплачивает все коммунальные услуги по квитанции.', '+7(953)-252-73-56', '76uytu@sf', 'Вейнер Анатолий Степанович', 1, 2, 3, 'Советский', 'a:8:{i:0;s:20:\"uploads/buy/3wsh.jpg\";i:1;s:21:\"uploads/buy/4dhfj.jpg\";i:2;s:20:\"uploads/buy/fght.jpg\";i:3;s:21:\"uploads/buy/fhtfj.jpg\";i:4;s:23:\"uploads/buy/ftjyufg.jpg\";i:5;s:25:\"uploads/buy/rdyhdf436.jpg\";i:6;s:22:\"uploads/buy/rdyhdj.jpg\";i:7;s:21:\"uploads/buy/tjfgj.jpg\";}'),
(26, 'Продажа', 'Вторичная', 'Квартира', 'Не указано', 'проспект Мира, 100', '4', '20', '4-комн.', '77,3', 'Косметический', '12', 'Пластиковые', 'Обычные', '', 'Совмещенный', 'Лоджия', 'Ни одного окна', '', 'Газовая', '', '6 600 000', 'Нет', 'Продается четырехкомнатная квартира в Нефтяниках.\r\nЧистый подъезд. Уютный тихий двор с детской площадкой. Дом расположен в уютном  районе. Вблизи находится школа, детский сад, магазины, аптеки.\r\nВ квартире выполнен ремонт в светлых тонах. \r\nВ стоимость квартиры входит: кухонный гарнитур с раковиной,  плита, шкаф, кровать, диван. Санузел раздельный. \r\nЧистая продажа!\r\nПриглашаем на просмотр!', '+7(654)-754-86-87', '76uytu@sf', 'Остапов Игорь Олегович', 2, 2, 3, 'Советский', 'a:9:{i:0;s:20:\"uploads/buy/drgj.jpg\";i:1;s:21:\"uploads/buy/rtytr.jpg\";i:2;s:22:\"uploads/buy/tyjghk.jpg\";i:3;s:25:\"uploads/buy/tyjghkiyt.jpg\";i:4;s:22:\"uploads/buy/tyjytk.jpg\";i:5;s:27:\"uploads/buy/tyujhrtyjty.jpg\";i:6;s:24:\"uploads/buy/tyujytjt.jpg\";i:7;s:23:\"uploads/buy/yjtktyk.jpg\";i:8;s:25:\"uploads/buy/ytjytjuyk.jpg\";}'),
(27, 'Аренда', 'Вторичная', 'Квартира', 'Длительный', ' 9-я Ленинская улица, 3', '7', '165', '2-комн.', '49', 'Современный', '11', 'Пластиковые', 'Панорамные', 'a:1:{i:0;s:13:\"Во двор\";}', 'Совмещенный', 'Лоджия', 'Часть окон', '', 'Электрическая', 'a:1:{i:0;s:16:\"Интернет\";}', '44 000', 'Нет', 'Сдаётся 2-комнатная квартира площадью 49 кв.м. с дизайнерским ремонтом на 7 этаже в 17-этажном доме на срок от 11 месяцев. Из техники есть:\r\n– Телевизор\r\n– Духовой шкаф\r\n– Стиральная машина\r\n– Холодильник\r\n– Микроволновка\r\n– Пылесос\r\n \r\nДом - кирпичный, окна выходят во двор и на улицу. Есть консьерж. В подъезде 2 лифта - 1 грузовой и 1 пассажирский. Во дворе есть парковка за шлагбаумом.\r\n \r\nЖилец оплачивает все коммунальные услуги по квитанции.', '+7(932)-453-25-23', 'gygy@gds', 'Алексей Павлович Попов', 3, 2, 3, 'Октябрьский', 'a:11:{i:0;s:19:\"uploads/buy/5mg.jpg\";i:1;s:19:\"uploads/buy/bmy.jpg\";i:2;s:21:\"uploads/buy/bmyut.jpg\";i:3;s:22:\"uploads/buy/dfgcnv.jpg\";i:4;s:20:\"uploads/buy/drgc.jpg\";i:5;s:20:\"uploads/buy/ghvb.jpg\";i:6;s:20:\"uploads/buy/gmyu.jpg\";i:7;s:22:\"uploads/buy/hgmmvb.jpg\";i:8;s:21:\"uploads/buy/mghmu.jpg\";i:9;s:22:\"uploads/buy/nytjgh.jpg\";i:10;s:20:\"uploads/buy/ytjb.jpg\";}'),
(31, 'Аренда', 'Вторичная', 'Квартира', 'Не указано', '4435вап', '32', '235', 'Студия', '235', 'Косметический', '532', 'Пластиковые', 'Обычные', '', 'Раздельный', 'Балкон и лоджия', 'Ни одного окна', '', 'Электрическая', '', '4 534', 'Нет', 'авпавпвап', '+7(435)-345-34-53', 'fghfgh@mail.ru', 'вп', 6, 3, 3, 'Кировский', 'a:1:{i:0;s:27:\"uploads/buy/fbrwN0zmy8M.jpg\";}');

-- --------------------------------------------------------

--
-- Структура таблицы `buyad`
--

CREATE TABLE `buyad` (
  `id` int NOT NULL,
  `typeAD` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `view` varchar(255) NOT NULL,
  `typeES` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `address` varchar(255) NOT NULL,
  `region` varchar(255) NOT NULL,
  `floor` varchar(255) NOT NULL,
  `apartNumber` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `roominess` varchar(255) NOT NULL,
  `square` varchar(255) NOT NULL,
  `repair` varchar(255) NOT NULL,
  `kitchenSquare` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `windows` varchar(255) NOT NULL,
  `typeWin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `viewWin` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `bathroom` varchar(255) NOT NULL,
  `sunWin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `facilities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `plate` varchar(255) NOT NULL,
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `image` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `price` varchar(255) NOT NULL,
  `encumbrance` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `realtor_id` int NOT NULL,
  `balcony` varchar(255) NOT NULL,
  `typeHouse` varchar(255) NOT NULL,
  `angle` varchar(255) NOT NULL,
  `period` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `buyad`
--

INSERT INTO `buyad` (`id`, `typeAD`, `view`, `typeES`, `address`, `region`, `floor`, `apartNumber`, `roominess`, `square`, `repair`, `kitchenSquare`, `windows`, `typeWin`, `viewWin`, `bathroom`, `sunWin`, `facilities`, `plate`, `services`, `image`, `price`, `encumbrance`, `description`, `realtor_id`, `balcony`, `typeHouse`, `angle`, `period`) VALUES
(2, 'Продажа', 'Вторичная', 'Квартира', '10 лет Октября, 178', 'Центральный', '3', '10', '2-комн.', '42,5', 'Современный', '6', 'Пластиковые', 'Обычные', 'a:1:{i:0;s:12:\"Дороги\";}', 'Совмещенный', 'Часть окон', 'a:1:{i:0;s:31:\"Детская площадка\";}', 'Конвекционная', 'a:1:{i:0;s:16:\"Интернет\";}', 'a:7:{i:0;s:21:\"uploads/buy/56ghj.jpg\";i:1;s:23:\"uploads/buy/56yhtfg.jpg\";i:2;s:21:\"uploads/buy/65fgj.jpg\";i:3;s:19:\"uploads/buy/fj6.jpg\";i:4;s:23:\"uploads/buy/h657u56.jpg\";i:5;s:23:\"uploads/buy/hy65y57.jpg\";i:6;s:22:\"uploads/buy/ryh5y6.jpg\";}', '3 367 000', 'Нет', 'Продается однокомнатная квартира на Красном Пути.\r\nЧистый хороший подъезд, современный лифт. Уютный тихий двор с детской площадкой. Дом расположен в развитом районе, вблизи Парка \"Зеленый остров\" и центра города. Неподалеку находится школа, детский сад, магазины, аптеки.\r\nВ квартире выполнен ремонт в светлых тонах. В стоимость квартиры входит мебель  (частично).\r\nЧистая продажа!\r\nПриглашаем на просмотр!', 4, 'Балкон', 'Монолитный', 'Нет', 'Не указано'),
(3, 'Продажа', 'Вторичная', 'Квартира', 'Транссибирская улица, 6', 'Кировский', '1', '3', '4-комн.', '76', 'Современный', '12', 'Алюминиевые', 'Панорамные', 'a:2:{i:0;s:13:\"Во двор\";i:1;s:31:\"Детская площадка\";}', 'Совмещенный', 'Все окна', 'a:3:{i:0;s:31:\"Детская площадка\";i:1;s:22:\"Кондиционер\";i:2;s:16:\"Консьерж\";}', 'Конвекционная', 'a:1:{i:0;s:16:\"Интернет\";}', 'a:7:{i:0;s:21:\"uploads/buy/6ghjf.jpg\";i:1;s:24:\"uploads/buy/6ufghjgh.jpg\";i:2;s:22:\"uploads/buy/57yghj.jpg\";i:3;s:20:\"uploads/buy/65tu.jpg\";i:4;s:22:\"uploads/buy/567ghj.jpg\";i:5;s:22:\"uploads/buy/657ghj.jpg\";i:6;s:19:\"uploads/buy/hgj.jpg\";}', '12 344 000', 'Нет', 'Эту квapтиру можнo приобрести пo сaмой низкой cтaвке пoд 14,75% тoлькo у наc! \r\n \r\nПpoдaeтся уютная, свeтлая 2х кoмнaтнaя квартиpа, в современном киpпичнoм доме 2006г. пoстрoйки, c балконами и пpоcтoрнoй куxней-студией 30 м. кв и 2 двумя изолированными комнатами. Квapтира отличнoм cоcтoянии с мeбeлью, ремoнт выполнен в пpиятныx светлыx тoнаx. \r\nУдoбное расположение дома в 7 минутах от \"Голубого огонька\". \r\n \r\nОсновные преимущества: \r\n \r\n-Большая кухня с кухонным гарнитуром, обеденной зоной и бытовой техникой. \r\n \r\n-Зал и ванная комната с мебелью. \r\n \r\n-Удобная планировка квартиры \r\n \r\n-Окна выходят во двор и (широкоформатные с качественными стеклопакетами). \r\n \r\n-2 Просторных балкона остеклены. \r\n \r\n-Качественные межкомнатные двери. \r\n \r\n-Есть отдельное помещение под небольшую гардеробную с отдельной дверью. \r\n \r\n-Всегда есть парковочные места у дома. \r\n \r\n-Благоустроенная придомовая территория с детской площадкой и зеленными насаждениями. \r\n \r\n-Чистый, ухоженный подъезд, хорошие соседи \r\n \r\n-Без перепланировок и обременений! \r\n \r\nДо остановки общественного транспорта пешком 2 минуты ходьбы \r\n \r\nЕсть всё для жизни, детский садики, школы, мед.учреждения, продуктовые магазины, Красное и белое, аптеки, парикмахерские, спортивные секции', 3, 'Лоджия', 'Монолитный', 'Нет', 'Не указано'),
(4, 'Продажа', 'Вторичная', 'Квартира', 'Юбилейная улица, 3', 'Октябрьский', '4', '16', '1-комн.', '35', 'Косметический', '6', 'Пластиковые', 'Обычные', 'a:1:{i:0;s:12:\"Дороги\";}', 'Совмещенный', 'Часть окон', '', 'Электрическая', 'a:1:{i:0;s:19:\"Ничего нет\";}', 'a:8:{i:0;s:22:\"uploads/buy/5y4fgh.jpg\";i:1;s:23:\"uploads/buy/54yfghj.jpg\";i:2;s:21:\"uploads/buy/54yfh.jpg\";i:3;s:23:\"uploads/buy/54ytrgf.jpg\";i:4;s:18:\"uploads/buy/fg.jpg\";i:5;s:18:\"uploads/buy/fh.jpg\";i:6;s:23:\"uploads/buy/hj56sag.jpg\";i:7;s:22:\"uploads/buy/sdf235.jpg\";}', '3 810 000', 'Есть', 'Чистая продажа! Просьба агентствам недвижимости не беспокоить, будет реальный покупатель - напишите мне предложение.\r\nПродается ухоженная однокомнатная квартира на втором этаже кирпичного дома!\r\nВ Подарок остается все, что Вы видите на фотографиях! Кухонный гарнитур, бытовая техника и мебель в отличном состоянии! Огромный шкаф - купе в спальне, шкаф - купе в коридоре, большая кровать, кондиционер и т.д.\r\nКвартира - заходи и живи! Застекленная лоджия из кухни!\r\nВ центре левобережья, дом 2012 года постройки, в квартире качественный ремонт. \r\nКвартира не угловая, тихие соседи!\r\nВысота потолков  2,7 м. \r\nДвор огорожен, детская и спортивная площадка. В шаговой доступности магазины, поликлиника, остановка общественного транспорта.\r\nТорг!', 6, 'Балкон', 'Кирпичный', 'Да', 'Не указано'),
(6, 'Продажа', 'Вторичная', 'Квартира', '4-я Любинская улица, 34Б', 'Кировский', '9', '65', '2-комн.', '40', 'Косметический', '9', 'Пластиковые', 'Обычные', 's:19:\"Не указано\";', 'Раздельный', 'Ни одного окна', '', 'Электрическая', '', 'a:8:{i:0;s:20:\"uploads/buy/3sdg.jpg\";i:1;s:20:\"uploads/buy/4erh.jpg\";i:2;s:21:\"uploads/buy/5hdfh.jpg\";i:3;s:24:\"uploads/buy/5hdfhdw3.jpg\";i:4;s:22:\"uploads/buy/5herfh.jpg\";i:5;s:19:\"uploads/buy/dfh.jpg\";i:6;s:22:\"uploads/buy/dsgsdh.jpg\";i:7;s:21:\"uploads/buy/sh4eh.jpg\";}', '5 850 000', 'Нет', 'Евродвушка с приятным бонусом\r\nСрочная продажа!!! Теплая и уютная Евродвушка  с качественным ремонтом и частично мебелью  и техникой!  Отличный район! Планировка: кухня-гостиная + Спальня. Ремонт делали для себя. Большой застекленный балкон с ремонтом, много света, нет шума от дорог. Совмещенный санузел. БОНУС большая чистая собственная кладовка (5 кв м) в тамбуре. В тамбуре три квартиры, огорожен! Хорошие и спокойные соседи. Рядом все для комфортной жизни (сады, школы, магазины,остановка общественного транспорта 2 мин пешком, удобный выезд). 1 взрослый собственник, без обременений. Подходит под ипотеку, маткапитал, сертификаты. Быстрый выход на сделку. Показ в любое время. Готовы обсуждать  разумный ТОРГ!\r\nИдеальный вариант \"заезжай и живи\"!', 3, 'Лоджия', 'Панельный', 'Нет', 'Не указано');

-- --------------------------------------------------------

--
-- Структура таблицы `newbuildsad`
--

CREATE TABLE `newbuildsad` (
  `id` int NOT NULL,
  `classProp` varchar(255) NOT NULL,
  `typeHome` varchar(255) NOT NULL,
  `program` varchar(255) NOT NULL,
  `another` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `region` varchar(255) NOT NULL,
  `floor` varchar(255) NOT NULL,
  `apartNumb` varchar(255) NOT NULL,
  `roominess` varchar(255) NOT NULL,
  `square` varchar(255) NOT NULL,
  `finishing` varchar(255) NOT NULL,
  `kitchenSq` varchar(255) NOT NULL,
  `windows` varchar(255) NOT NULL,
  `typeWin` varchar(255) NOT NULL,
  `viewWin` varchar(255) NOT NULL,
  `bathroom` varchar(255) NOT NULL,
  `balcony` varchar(255) NOT NULL,
  `sunWin` varchar(255) NOT NULL,
  `facilities` varchar(255) NOT NULL,
  `plate` varchar(255) NOT NULL,
  `services` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `developer` varchar(255) NOT NULL,
  `dateDone` varchar(255) NOT NULL,
  `realtor_id` int NOT NULL,
  `image` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `typeAD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `newbuildsad`
--

INSERT INTO `newbuildsad` (`id`, `classProp`, `typeHome`, `program`, `another`, `address`, `region`, `floor`, `apartNumb`, `roominess`, `square`, `finishing`, `kitchenSq`, `windows`, `typeWin`, `viewWin`, `bathroom`, `balcony`, `sunWin`, `facilities`, `plate`, `services`, `price`, `description`, `developer`, `dateDone`, `realtor_id`, `image`, `typeAD`) VALUES
(3, 'Комфорт+', 'Монолитный', 'Стандарная', '-', 'Парадная, 6', 'Советский', '4', '12', '1-комн. Квартира,', '28,1', 'Черновой', '5', 'Пластиковые', 'Панорамные', 'Детская площадка', 'Совмещенный', 'Лоджия', 'Все окна', 'Велосипедная дорожка', 'Электрическая', 'Ничего нет', '6 120 000', 'Новостройка Комфорт+ уровня на ЖК Пушкино ждет своих новых хозяев в 4 квартале 2026 года', 'Холдинг «Партнер»', 'До 4 квартала 2026', 6, 'a:8:{i:0;s:29:\"uploads/new_builds/ftjfgj.jpg\";i:1;s:29:\"uploads/new_builds/ghjhgk.jpg\";i:2;s:29:\"uploads/new_builds/gyjghk.jpg\";i:3;s:30:\"uploads/new_builds/tyujhgk.jpg\";i:4;s:32:\"uploads/new_builds/ygjghkghk.jpg\";i:5;s:29:\"uploads/new_builds/ygkhgk.jpg\";i:6;s:28:\"uploads/new_builds/ykghk.jpg\";i:7;s:28:\"uploads/new_builds/ykhgk.jpg\";}', 'Новостройка'),
(4, 'Элитный', 'Монолитный', 'Стандарная', 'Мат.капитал', 'Светловская, 17', 'Советский', '19', '126', '3-комн. Квартира,', '70,7', 'Черновой', '12,5', 'Пластиковые', 'Панорамные', 'Детская площадка', 'Совмещенный', 'Балкон и лоджия', 'Часть окон', 'Велосипедная дорожка', 'Нет', 'Ничего нет', '16 670 000', 'Продаётся трёхкомнатная квартира в новом жилом комплексе, который находится в Советском округе. Дом будет готов в третьем квартале 2026 года. Квартира расположена на 19-м этаже, её общая площадь составляет 70,7 квадратных метра.', ' ГК «Сибград»', 'До 1 квартала 2026', 4, 'a:9:{i:0;s:33:\"uploads/new_builds/124sdhkjf5.jpg\";i:1;s:29:\"uploads/new_builds/1242hf.jpg\";i:2;s:29:\"uploads/new_builds/234234.jpg\";i:3;s:30:\"uploads/new_builds/3467567.jpg\";i:4;s:26:\"uploads/new_builds/fgh.jpg\";i:5;s:35:\"uploads/new_builds/realty_large.jpg\";i:6;s:26:\"uploads/new_builds/rtj.jpg\";i:7;s:29:\"uploads/new_builds/rtjfgj.jpg\";i:8;s:27:\"uploads/new_builds/rtyr.jpg\";}', 'Новостройка'),
(5, 'Комфорт', 'Блочный', 'Для IT специалистов', 'Трейд-ин', 'Звездова, 54', 'Центральный', '8', '82', '4-комн. Квартира,', '100', 'Черновой', '17,8', 'Пластиковые', 'Обычные', 'Дороги', 'Раздельный', 'Лоджия', 'Ни одного окна', 'Детская площадка', 'Нет', 'Ничего нет', '14 500 000', 'Улучшенная черновая отделка: свободная планировка, стяжка пола, остекление окон ПВХ, лоджия с остеклением в пол. Квартиры обеспечены централизованным отоплением с горизонтальной разводкой, горячим и холодным водоснабжением, канализацией, подведена электроэнергия, установлены индивидуальные приборы учета. \r\nДом оборудован грузопассажирскими лифтами..\r\nЕсли вы хотите купить новую квартиру и у вас есть старая, то мы можем взять вашу недвижимость, в счет оплаты за новую, по системе trade-in. Вам нужна ипотека? Наши партнеры - ведущие банки Омска, поэтому мы оформляем ипотеку по сниженным ставкам сразу в нескольких банках, что значительно экономит ваше время и деньги. \r\nВы можете купить этот объект через ипотеку, а также через любые виды сертификатов. \r\nОрганизуем интересную экскурсию по «ЖК», где подробно расскажем об объекте и всё покажем на месте. Приходите на просмотр, с удовольствием  поможем Вам забронировать, или купить квартиру в этом ЖК.\r\nЗвоните!', 'Магнат', 'Сдан', 5, 'a:8:{i:0;s:28:\"uploads/new_builds/4tdfh.jpg\";i:1;s:28:\"uploads/new_builds/5h65h.jpg\";i:2;s:29:\"uploads/new_builds/45gfhd.jpg\";i:3;s:29:\"uploads/new_builds/45yfgj.jpg\";i:4;s:29:\"uploads/new_builds/65hfgj.jpg\";i:5;s:26:\"uploads/new_builds/h56.jpg\";i:6;s:28:\"uploads/new_builds/jtgj4.jpg\";i:7;s:28:\"uploads/new_builds/large.jpg\";}', 'Новостройка'),
(6, 'Бизнес', 'Кирпичный', 'Для IT специалистов', 'Последние квартиры', 'Крупской, 13', 'Кировский', '6', '12', 'Студия', '26,2', 'Черновой', '6', 'Пластиковые', 'Панорамные', 'Во двор', 'Совмещенный', 'Балкон', 'Часть окон', 'Кондиционер', 'Нет', 'Ничего нет', '6 080 000', 'Старт продаж нового дома. Звоните, наши менеджеры вам все расскажут!\r\n  \r\nПросторная 1-комн. студия с первичной отделкой в Кварталы Драверта на 4 этаже. Общая площадь: 26.15 кв.м., площадь гостиной 14.4 кв.м., из которых 5 кв.м. выделено под кухонную зону. Все окна выходят на одну сторону. В квартире один балкон, один совмещенный санузел. Высота потолков 2.7 м.\r\n  \r\nДом монолитный, многоподъездный, переменной этажности, от 7 до 9 этажей. Квартира находится в 6-й секции высотой 9 этажей в корпусе 2. На этаже 9 квартир. В подъезде 1 грузовой лифт. Окончание строительства - 2 квартал 2026 года. Оформление сделки по договору долевого участия.\r\n  \r\nСтудия в Кварталах Драверта. Особенности планировки: вид во двор, предчистовая отделка, для инвестиций, балкон.\r\nОбъявление от застройщика. Покупка квартиры защищена банком.\r\nСтудия в проекте «Кварталы Драверта» - это квартира с выделенной кухонной зоной, местом для отдыха и сна и отдельной ванной комнатой. Большие окна делают пространство квартиры светлым. Купить квартиру-студию выгодно напрямую от застройщика Брусника. \r\n  \r\nОтделка квартиры в проекте «Кварталы Драверта»\r\nНа сдаче в квартире-студии выполнена отделка под чистовую:\r\n- Стены выровнены и оштукатурены, на полу - цемент ', '«Брусника»', 'Сдан', 5, 'a:8:{i:0;s:32:\"uploads/new_builds/5u6u67ujg.jpg\";i:1;s:27:\"uploads/new_builds/47tj.jpg\";i:2;s:28:\"uploads/new_builds/56u7g.jpg\";i:3;s:28:\"uploads/new_builds/67ugj.jpg\";i:4;s:29:\"uploads/new_builds/67ujgk.jpg\";i:5;s:28:\"uploads/new_builds/76hgk.jpg\";i:6;s:29:\"uploads/new_builds/567ghj.jpg\";i:7;s:30:\"uploads/new_builds/567yghk.jpg\";}', 'Новостройка');

-- --------------------------------------------------------

--
-- Структура таблицы `realtors`
--

CREATE TABLE `realtors` (
  `id` int NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `experience` varchar(255) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `realtors`
--

INSERT INTO `realtors` (`id`, `fullname`, `phone`, `email`, `experience`, `image`) VALUES
(3, 'Идрисов Серик Чохноевич', '+7(950)-334-46-22', 'serik.idris@mail.ru', '5', 'dfd1091a-abe0-41b9-bf72-512fe359d6af.png'),
(4, 'Багаева Евгения Олеговна', '+7(901)-654-84-39', 'bagaeva.08@gmail.com', '7', '12644a1658c796921eaf1143ad7a306f.jpg'),
(5, 'Лейфрид Светлана Юрьевна', '+7(904)-522-11-90', 'Leif.svetlana@mail.ru', '4', '7687260f48560b4620c162ef694c8d28.jpeg'),
(6, 'Зинков Михаил Владимирович', '+7(950)-345-21-42', 'Zinkow@mail.ru', '8', 'istockphoto-512285700-612x612.jpg'),
(7, 'Бертон Тони Валерьевич', '+7(905)-642-14-25', 'BertonRealt@gmail.com', '9', '4fdd4a2260965c1ba24073ca389e0b49(1).jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `rentad`
--

CREATE TABLE `rentad` (
  `id` int NOT NULL,
  `furniture` varchar(255) NOT NULL,
  `view` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `typeES` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `period` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `region` varchar(255) NOT NULL,
  `floor` varchar(255) NOT NULL,
  `apNum` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `roominess` varchar(255) NOT NULL,
  `square` varchar(255) NOT NULL,
  `repair` varchar(255) NOT NULL,
  `kitchenSquare` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `windows` varchar(255) NOT NULL,
  `typeWin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `viewWin` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `bathroom` varchar(255) NOT NULL,
  `balcony` varchar(255) NOT NULL,
  `sunWin` varchar(255) NOT NULL,
  `plate` varchar(255) NOT NULL,
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `price` varchar(255) NOT NULL,
  `encumbrance` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `guest` varchar(255) NOT NULL,
  `child` varchar(255) NOT NULL,
  `image` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `realtor_id` int NOT NULL,
  `facilities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `typeAD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `rentad`
--

INSERT INTO `rentad` (`id`, `furniture`, `view`, `typeES`, `period`, `address`, `region`, `floor`, `apNum`, `roominess`, `square`, `repair`, `kitchenSquare`, `windows`, `typeWin`, `viewWin`, `bathroom`, `balcony`, `sunWin`, `plate`, `services`, `price`, `encumbrance`, `description`, `guest`, `child`, `image`, `realtor_id`, `facilities`, `typeAD`) VALUES
(3, 'Есть', 'Вторичная', 'Квартира', 'Длительный', 'проспект Менделеева, 24А', 'Советский', '3', '12', '3-комн.', '53', 'Современный', '9', 'Пластиковые', 'Обычные', 'a:1:{i:0;s:13:\"Во двор\";}', 'Совмещенный', 'Балкон', 'Часть окон', 'Газовая', 'a:1:{i:0;s:16:\"Интернет\";}', '35 000', 'Нет', 'Сдаётся 2-комнатная квартира площадью 53 кв.м. с евроремонтом на 3 этаже в 5-этажном доме на срок от 11 месяцев. Из техники есть:\r\n– Духовой шкаф\r\n– Стиральная машина\r\n– Холодильник\r\n– Пылесос\r\n \r\nДом - кирпичный, окна выходят во двор. Во дворе есть бесплатная парковка.\r\n \r\nЖилец оплачивает все коммунальные услуги по квитанции.', 'Нельзя с животными', 'Нельзя с детьми, нельзя с животными', 'a:6:{i:0;s:24:\"uploads/rent/la45rge.jpg\";i:1;s:24:\"uploads/rent/la54rge.jpg\";i:2;s:23:\"uploads/rent/lar3ge.jpg\";i:3;s:26:\"uploads/rent/lar4564ge.jpg\";i:4;s:23:\"uploads/rent/larg2e.jpg\";i:5;s:22:\"uploads/rent/large.jpg\";}', 3, 'a:2:{i:0;s:31:\"Детская площадка\";i:1;s:22:\"Кондиционер\";}', 'Аренда'),
(4, 'Есть', 'Вторичная', 'Квартира', 'Короткий', '10 лет Октября, 177', 'Центральный', '5', '18', '1-комн.', '31', 'Косметический', '7', 'Пластиковые', 'Обычные', 'a:1:{i:0;s:31:\"Детская площадка\";}', 'Совмещенный', 'Балкон', 'Все окна', 'Электрическая', 'a:1:{i:0;s:16:\"Интернет\";}', '32 000', 'да', 'Сдаётся уютная 1-комнатная квартира площадью 31 кв.м. на срок до 6 месяцев. Из техники есть:\r\n– Телевизор\r\n– Духовой шкаф\r\n– Стиральная машина\r\n– Холодильник\r\n– Микроволновка\r\n– Пылесос\r\nкоммунальные услуги включены в стоимость ', 'Нельзя с детьми', 'Нельзя с детьми, можно с животными', 'a:6:{i:0;s:23:\"uploads/rent/56yfgh.jpg\";i:1;s:22:\"uploads/rent/56756.jpg\";i:2;s:25:\"uploads/rent/56765gfh.jpg\";i:3;s:23:\"uploads/rent/567567.jpg\";i:4;s:24:\"uploads/rent/fghfghf.jpg\";i:5;s:21:\"uploads/rent/rty6.jpg\";}', 4, 'a:3:{i:0;s:31:\"Детская площадка\";i:1;s:22:\"Кондиционер\";i:2;s:34:\"Площадка для собак\";}', 'Аренда'),
(5, 'Есть', 'Вторичная', 'Квартира', 'Посуточный', '24-я Северная улица, 194', 'Центральный', '1', '2', '2-комн.', '45', 'Косметический', '8', 'Пластиковые', 'Обычные', 'a:2:{i:0;s:12:\"Дороги\";i:1;s:51:\"Трассы, автомобильные мосты\";}', 'Совмещенный', 'Нет', 'Ни одного окна', 'Газовая', 'a:1:{i:0;s:16:\"Интернет\";}', '26 000', 'Нет', 'Сдаётся 2-комнатная квартира площадью 45 кв.м. с косметическим ремонтом на 1 этаже в 9-этажном доме на срок от 11 месяцев. Из техники есть:\r\n– Телевизор\r\n– Духовой шкаф\r\n– Стиральная машина\r\n– Холодильник\r\n– Кондиционер\r\n– Бойлер\r\n– Микроволновка\r\n \r\nДом - кирпичный, окна выходят на улицу. В подъезде 1 лифт - 1 грузовой и 0 пассажирских. Во дворе есть бесплатная парковка.\r\n \r\nЖилец оплачивает все коммунальные услуги по квитанции.', 'Можно с животными', 'Можно с детьми, нельзя с животными', 'a:6:{i:0;s:23:\"uploads/rent/65gfjf.jpg\";i:1;s:22:\"uploads/rent/65gjf.jpg\";i:2;s:22:\"uploads/rent/dfhfd.jpg\";i:3;s:23:\"uploads/rent/fghtfj.jpg\";i:4;s:23:\"uploads/rent/fhtfth.jpg\";i:5;s:22:\"uploads/rent/refdh.jpg\";}', 5, 'a:1:{i:0;s:22:\"Кондиционер\";}', 'Аренда'),
(6, 'Есть', 'Вторичная', 'Квартира', 'Длительный', 'проспект Менделеева, 19/1', 'Советский', '3', '5', '2-комн.', '47', 'Косметический', '9', 'Пластиковые', 'Обычные', '', 'Раздельный', 'Балкон', 'Ни одного окна', 'Электрическая', '', '39 000', 'Нет', 'Сдаётся 2-комнатная квартира площадью 47 кв.м. с дизайнерским ремонтом на 3 этаже в 9-этажном доме на срок от 11 месяцев. Из техники есть:\r\n– Телевизор\r\n– Духовой шкаф\r\n– Стиральная машина\r\n– Холодильник\r\n– Посудомоечная машина\r\n– Кондиционер\r\n– Микроволновка\r\n \r\nДом - панельный, окна выходят во двор. В подъезде 1 лифт - 0 грузовых и 1 пассажирский. Во дворе есть парковка за шлагбаумом.\r\n \r\nЖилец оплачивает все коммунальные услуги по квитанции.', 'Нельзя с детьми', 'Можно с детьми', 'a:9:{i:0;s:22:\"uploads/rent/54y75.jpg\";i:1;s:23:\"uploads/rent/65uhjf.jpg\";i:2;s:22:\"uploads/rent/fjfgj.jpg\";i:3;s:20:\"uploads/rent/rth.jpg\";i:4;s:25:\"uploads/rent/rthrtjyr.jpg\";i:5;s:24:\"uploads/rent/rtjhgfj.jpg\";i:6;s:22:\"uploads/rent/tfhfj.jpg\";i:7;s:23:\"uploads/rent/tryfgh.jpg\";i:8;s:23:\"uploads/rent/tyjgfj.jpg\";}', 4, '', 'Аренда');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `description` varchar(255) NOT NULL,
  `realtor_id` int NOT NULL,
  `user_id` int NOT NULL,
  `status_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `description`, `realtor_id`, `user_id`, `status_id`) VALUES
(6, 'Прекрасный риелтор помогла со всем. Рекомендую!!!!', 4, 3, 2),
(10, 'fgjfgjfgjfgj', 3, 6, 3),
(11, 'ytityi', 4, 6, 3),
(12, 'ytutyu', 6, 6, 3),
(14, 'ftjfgjfgjfj', 7, 6, 3),
(15, 'hfghf', 4, 6, 3),
(16, 'fhfgh ', 7, 6, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `statuses`
--

CREATE TABLE `statuses` (
  `id` int NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `statuses`
--

INSERT INTO `statuses` (`id`, `status`) VALUES
(1, 'На рассмотрении'),
(2, 'Одобрено'),
(3, 'Отклонено');

-- --------------------------------------------------------

--
-- Структура таблицы `support`
--

CREATE TABLE `support` (
  `id` int NOT NULL,
  `reason` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `roleid` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `fullname`, `phone`, `email`, `password`, `roleid`) VALUES
(1, 'admin', '+7(000)-000-00-00', 'admin@admin.com', '0xyW4ghCk', '1'),
(2, 'test', '+7(463)-643-63-46', 'test@user.com', 'test', '0'),
(3, 'Алексей Павлович Попов', '+7(912)-644-53-12', 'alexey.14@gmail.com', 'Alex365gt', '0'),
(4, 'Вейнер Анатолий Степанович', '+7(546)-547-54-75', 'test2@test.com', '73914ab87b2be3c64c811d2541414ffc', '0'),
(5, 'sgksd', '+7(567)-567-56-75', 'test3@test.com', '098f6bcd4621d373cade4e832627b4f6', '0'),
(6, 'admin', '+7(000)-000-00-00', 'admin@mail.com', 'f74b38dc45eb7c83c9f909d0b2be4ff1', '1'),
(10, 'ewrwegvdsg', '+7(325)-235-25-25', 'fherh54@sg', 'a2f7a57d35ff48fc7d095821f53d140f', '0');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_id` (`status_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `realtor_id` (`realtor_id`);

--
-- Индексы таблицы `buyad`
--
ALTER TABLE `buyad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `realtor_id` (`realtor_id`);

--
-- Индексы таблицы `newbuildsad`
--
ALTER TABLE `newbuildsad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `realtor_id` (`realtor_id`);

--
-- Индексы таблицы `realtors`
--
ALTER TABLE `realtors`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `rentad`
--
ALTER TABLE `rentad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `realtor_id` (`realtor_id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `realtor_id` (`realtor_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Индексы таблицы `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `support`
--
ALTER TABLE `support`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT для таблицы `buyad`
--
ALTER TABLE `buyad`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `newbuildsad`
--
ALTER TABLE `newbuildsad`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `realtors`
--
ALTER TABLE `realtors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `rentad`
--
ALTER TABLE `rentad`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `support`
--
ALTER TABLE `support`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `announcements_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `announcements_ibfk_4` FOREIGN KEY (`realtor_id`) REFERENCES `realtors` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `buyad`
--
ALTER TABLE `buyad`
  ADD CONSTRAINT `buyad_ibfk_1` FOREIGN KEY (`realtor_id`) REFERENCES `realtors` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `newbuildsad`
--
ALTER TABLE `newbuildsad`
  ADD CONSTRAINT `newbuildsad_ibfk_1` FOREIGN KEY (`realtor_id`) REFERENCES `realtors` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `rentad`
--
ALTER TABLE `rentad`
  ADD CONSTRAINT `rentad_ibfk_1` FOREIGN KEY (`realtor_id`) REFERENCES `realtors` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`realtor_id`) REFERENCES `realtors` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Ограничения внешнего ключа таблицы `support`
--
ALTER TABLE `support`
  ADD CONSTRAINT `support_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
