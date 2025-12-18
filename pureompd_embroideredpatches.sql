-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 18, 2025 at 01:29 AM
-- Server version: 11.4.9-MariaDB-cll-lve-log
-- PHP Version: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pureompd_embroideredpatches`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_levels`
--

CREATE TABLE `academic_levels` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `canonical` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `description` longtext NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_tags`
--

CREATE TABLE `blog_tags` (
  `blog_id` int(10) UNSIGNED NOT NULL,
  `tag_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_tags`
--

INSERT INTO `blog_tags` (`blog_id`, `tag_id`) VALUES
(6, 2),
(6, 3),
(2, 2),
(3, 2),
(4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Embroidery Patches', 'embroidery-patches', NULL, NULL),
(2, 'How To', 'health', NULL, NULL),
(4, 'Stickers and Labels', 'stickers-and-labels', '2025-04-15 20:33:35', '2025-04-15 20:33:35');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `detail` mediumtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `phone`, `detail`, `created_at`, `updated_at`) VALUES
(38, 'mahwish', 'mahwishali.kingdomvision@gmail.com', 'testing', '+12243385225', 'testing', '2025-12-15 12:56:55', '2025-12-15 12:56:55');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `code`, `name`) VALUES
(1, 'AF', 'Afghanistan'),
(2, 'AL', 'Albania'),
(3, 'DZ', 'Algeria'),
(4, 'AS', 'American Samoa'),
(5, 'AD', 'Andorra'),
(6, 'AO', 'Angola'),
(7, 'AI', 'Anguilla'),
(8, 'AQ', 'Antarctica'),
(9, 'AG', 'Antigua and/or Barbuda'),
(10, 'AR', 'Argentina'),
(11, 'AM', 'Armenia'),
(12, 'AW', 'Aruba'),
(13, 'AU', 'Australia'),
(14, 'AT', 'Austria'),
(15, 'AZ', 'Azerbaijan'),
(16, 'BS', 'Bahamas'),
(17, 'BH', 'Bahrain'),
(18, 'BD', 'Bangladesh'),
(19, 'BB', 'Barbados'),
(20, 'BY', 'Belarus'),
(21, 'BE', 'Belgium'),
(22, 'BZ', 'Belize'),
(23, 'BJ', 'Benin'),
(24, 'BM', 'Bermuda'),
(25, 'BT', 'Bhutan'),
(26, 'BO', 'Bolivia'),
(27, 'BA', 'Bosnia and Herzegovina'),
(28, 'BW', 'Botswana'),
(29, 'BV', 'Bouvet Island'),
(30, 'BR', 'Brazil'),
(31, 'IO', 'British lndian Ocean Territory'),
(32, 'BN', 'Brunei Darussalam'),
(33, 'BG', 'Bulgaria'),
(34, 'BF', 'Burkina Faso'),
(35, 'BI', 'Burundi'),
(36, 'CA', 'Canada'),
(37, 'KH', 'Cambodia'),
(38, 'CM', 'Cameroon'),
(39, 'CV', 'Cape Verde'),
(40, 'KY', 'Cayman Islands'),
(41, 'CF', 'Central African Republic'),
(42, 'TD', 'Chad'),
(43, 'CL', 'Chile'),
(44, 'CN', 'China'),
(45, 'CX', 'Christmas Island'),
(46, 'CC', 'Cocos (Keeling) Islands'),
(47, 'CO', 'Colombia'),
(48, 'KM', 'Comoros'),
(49, 'CG', 'Congo'),
(50, 'CK', 'Cook Islands'),
(51, 'CR', 'Costa Rica'),
(52, 'HR', 'Croatia (Hrvatska)'),
(53, 'CU', 'Cuba'),
(54, 'CY', 'Cyprus'),
(55, 'CZ', 'Czech Republic'),
(56, 'CD', 'Democratic Republic of Congo'),
(57, 'DK', 'Denmark'),
(58, 'DJ', 'Djibouti'),
(59, 'DM', 'Dominica'),
(60, 'DO', 'Dominican Republic'),
(61, 'TP', 'East Timor'),
(62, 'EC', 'Ecudaor'),
(63, 'EG', 'Egypt'),
(64, 'SV', 'El Salvador'),
(65, 'GQ', 'Equatorial Guinea'),
(66, 'ER', 'Eritrea'),
(67, 'EE', 'Estonia'),
(68, 'ET', 'Ethiopia'),
(69, 'FK', 'Falkland Islands (Malvinas)'),
(70, 'FO', 'Faroe Islands'),
(71, 'FJ', 'Fiji'),
(72, 'FI', 'Finland'),
(73, 'FR', 'France'),
(74, 'FX', 'France, Metropolitan'),
(75, 'GF', 'French Guiana'),
(76, 'PF', 'French Polynesia'),
(77, 'TF', 'French Southern Territories'),
(78, 'GA', 'Gabon'),
(79, 'GM', 'Gambia'),
(80, 'GE', 'Georgia'),
(81, 'DE', 'Germany'),
(82, 'GH', 'Ghana'),
(83, 'GI', 'Gibraltar'),
(84, 'GR', 'Greece'),
(85, 'GL', 'Greenland'),
(86, 'GD', 'Grenada'),
(87, 'GP', 'Guadeloupe'),
(88, 'GU', 'Guam'),
(89, 'GT', 'Guatemala'),
(90, 'GN', 'Guinea'),
(91, 'GW', 'Guinea-Bissau'),
(92, 'GY', 'Guyana'),
(93, 'HT', 'Haiti'),
(94, 'HM', 'Heard and Mc Donald Islands'),
(95, 'HN', 'Honduras'),
(96, 'HK', 'Hong Kong'),
(97, 'HU', 'Hungary'),
(98, 'IS', 'Iceland'),
(99, 'IN', 'India'),
(100, 'ID', 'Indonesia'),
(101, 'IR', 'Iran (Islamic Republic of)'),
(102, 'IQ', 'Iraq'),
(103, 'IE', 'Ireland'),
(104, 'IL', 'Israel'),
(105, 'IT', 'Italy'),
(106, 'CI', 'Ivory Coast'),
(107, 'JM', 'Jamaica'),
(108, 'JP', 'Japan'),
(109, 'JO', 'Jordan'),
(110, 'KZ', 'Kazakhstan'),
(111, 'KE', 'Kenya'),
(112, 'KI', 'Kiribati'),
(113, 'KP', 'Korea, Democratic People\'s Republic of'),
(114, 'KR', 'Korea, Republic of'),
(115, 'KW', 'Kuwait'),
(116, 'KG', 'Kyrgyzstan'),
(117, 'LA', 'Lao People\'s Democratic Republic'),
(118, 'LV', 'Latvia'),
(119, 'LB', 'Lebanon'),
(120, 'LS', 'Lesotho'),
(121, 'LR', 'Liberia'),
(122, 'LY', 'Libyan Arab Jamahiriya'),
(123, 'LI', 'Liechtenstein'),
(124, 'LT', 'Lithuania'),
(125, 'LU', 'Luxembourg'),
(126, 'MO', 'Macau'),
(127, 'MK', 'Macedonia'),
(128, 'MG', 'Madagascar'),
(129, 'MW', 'Malawi'),
(130, 'MY', 'Malaysia'),
(131, 'MV', 'Maldives'),
(132, 'ML', 'Mali'),
(133, 'MT', 'Malta'),
(134, 'MH', 'Marshall Islands'),
(135, 'MQ', 'Martinique'),
(136, 'MR', 'Mauritania'),
(137, 'MU', 'Mauritius'),
(138, 'TY', 'Mayotte'),
(139, 'MX', 'Mexico'),
(140, 'FM', 'Micronesia, Federated States of'),
(141, 'MD', 'Moldova, Republic of'),
(142, 'MC', 'Monaco'),
(143, 'MN', 'Mongolia'),
(144, 'MS', 'Montserrat'),
(145, 'MA', 'Morocco'),
(146, 'MZ', 'Mozambique'),
(147, 'MM', 'Myanmar'),
(148, 'NA', 'Namibia'),
(149, 'NR', 'Nauru'),
(150, 'NP', 'Nepal'),
(151, 'NL', 'Netherlands'),
(152, 'AN', 'Netherlands Antilles'),
(153, 'NC', 'New Caledonia'),
(154, 'NZ', 'New Zealand'),
(155, 'NI', 'Nicaragua'),
(156, 'NE', 'Niger'),
(157, 'NG', 'Nigeria'),
(158, 'NU', 'Niue'),
(159, 'NF', 'Norfork Island'),
(160, 'MP', 'Northern Mariana Islands'),
(161, 'NO', 'Norway'),
(162, 'OM', 'Oman'),
(163, 'PK', 'Pakistan'),
(164, 'PW', 'Palau'),
(165, 'PA', 'Panama'),
(166, 'PG', 'Papua New Guinea'),
(167, 'PY', 'Paraguay'),
(168, 'PE', 'Peru'),
(169, 'PH', 'Philippines'),
(170, 'PN', 'Pitcairn'),
(171, 'PL', 'Poland'),
(172, 'PT', 'Portugal'),
(173, 'PR', 'Puerto Rico'),
(174, 'QA', 'Qatar'),
(175, 'SS', 'Republic of South Sudan'),
(176, 'RE', 'Reunion'),
(177, 'RO', 'Romania'),
(178, 'RU', 'Russian Federation'),
(179, 'RW', 'Rwanda'),
(180, 'KN', 'Saint Kitts and Nevis'),
(181, 'LC', 'Saint Lucia'),
(182, 'VC', 'Saint Vincent and the Grenadines'),
(183, 'WS', 'Samoa'),
(184, 'SM', 'San Marino'),
(185, 'ST', 'Sao Tome and Principe'),
(186, 'SA', 'Saudi Arabia'),
(187, 'SN', 'Senegal'),
(188, 'RS', 'Serbia'),
(189, 'SC', 'Seychelles'),
(190, 'SL', 'Sierra Leone'),
(191, 'SG', 'Singapore'),
(192, 'SK', 'Slovakia'),
(193, 'SI', 'Slovenia'),
(194, 'SB', 'Solomon Islands'),
(195, 'SO', 'Somalia'),
(196, 'ZA', 'South Africa'),
(197, 'GS', 'South Georgia South Sandwich Islands'),
(198, 'ES', 'Spain'),
(199, 'LK', 'Sri Lanka'),
(200, 'SH', 'St. Helena'),
(201, 'PM', 'St. Pierre and Miquelon'),
(202, 'SD', 'Sudan'),
(203, 'SR', 'Suriname'),
(204, 'SJ', 'Svalbarn and Jan Mayen Islands'),
(205, 'SZ', 'Swaziland'),
(206, 'SE', 'Sweden'),
(207, 'CH', 'Switzerland'),
(208, 'SY', 'Syrian Arab Republic'),
(209, 'TW', 'Taiwan'),
(210, 'TJ', 'Tajikistan'),
(211, 'TZ', 'Tanzania, United Republic of'),
(212, 'TH', 'Thailand'),
(213, 'TG', 'Togo'),
(214, 'TK', 'Tokelau'),
(215, 'TO', 'Tonga'),
(216, 'TT', 'Trinidad and Tobago'),
(217, 'TN', 'Tunisia'),
(218, 'TR', 'Turkey'),
(219, 'TM', 'Turkmenistan'),
(220, 'TC', 'Turks and Caicos Islands'),
(221, 'TV', 'Tuvalu'),
(222, 'UG', 'Uganda'),
(223, 'UA', 'Ukraine'),
(224, 'AE', 'United Arab Emirates'),
(225, 'GB', 'United Kingdom'),
(226, 'US', 'United States'),
(227, 'UM', 'United States minor outlying islands'),
(228, 'UY', 'Uruguay'),
(229, 'UZ', 'Uzbekistan'),
(230, 'VU', 'Vanuatu'),
(231, 'VA', 'Vatican City State'),
(232, 'VE', 'Venezuela'),
(233, 'VN', 'Vietnam'),
(234, 'VG', 'Virgin Islands (British)'),
(235, 'VI', 'Virgin Islands (U.S.)'),
(236, 'WF', 'Wallis and Futuna Islands'),
(237, 'EH', 'Western Sahara'),
(238, 'YE', 'Yemen'),
(239, 'YU', 'Yugoslavia'),
(240, 'ZR', 'Zaire'),
(241, 'ZM', 'Zambia'),
(242, 'ZW', 'Zimbabwe');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deadlines`
--

CREATE TABLE `deadlines` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `duration_in_days` double(4,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deadlines`
--

INSERT INTO `deadlines` (`id`, `name`, `duration_in_days`) VALUES
(1, '10 Days', 10.00),
(2, '7 Days', 7.00),
(3, '6 Days', 6.00),
(4, '5 Days', 5.00),
(5, '4 Days', 4.00),
(6, '3 Days', 3.00),
(7, '48 Hours', 2.00),
(8, '24 Hours', 1.00),
(9, '12 Hours', 0.50),
(10, '6 Hours', 0.25),
(11, '3 Hours', 0.12);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `fares`
--

CREATE TABLE `fares` (
  `id` int(10) UNSIGNED NOT NULL,
  `academic_level_id` int(10) UNSIGNED NOT NULL,
  `deadline_id` int(10) UNSIGNED NOT NULL,
  `per_page_price` double(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fares`
--

INSERT INTO `fares` (`id`, `academic_level_id`, `deadline_id`, `per_page_price`) VALUES
(1, 1, 1, 40.00),
(2, 1, 2, 45.00),
(3, 1, 3, 45.00),
(4, 1, 4, 50.00),
(5, 1, 5, 55.00),
(6, 1, 6, 60.00),
(7, 1, 7, 65.00),
(8, 1, 8, 70.00),
(9, 1, 9, 75.00),
(10, 1, 10, 95.00),
(11, 1, 11, 145.00),
(12, 2, 1, 42.00),
(13, 2, 2, 47.00),
(14, 2, 3, 47.00),
(15, 2, 4, 52.00),
(16, 2, 5, 57.00),
(17, 2, 6, 62.00),
(18, 2, 7, 67.00),
(19, 2, 8, 72.00),
(20, 2, 9, 77.00),
(21, 2, 10, 97.00),
(22, 2, 11, 147.00),
(23, 3, 1, 44.00),
(24, 3, 2, 49.00),
(25, 3, 3, 49.00),
(26, 3, 4, 54.00),
(27, 3, 5, 59.00),
(28, 3, 6, 64.00),
(29, 3, 7, 69.00),
(30, 3, 8, 74.00),
(31, 3, 9, 79.00),
(32, 3, 10, 99.00),
(33, 3, 11, 149.00),
(34, 4, 1, 48.00),
(35, 4, 2, 53.00),
(36, 4, 3, 53.00),
(37, 4, 4, 58.00),
(38, 4, 5, 63.00),
(39, 4, 6, 68.00),
(40, 4, 7, 73.00),
(41, 4, 8, 78.00),
(42, 4, 9, 83.00),
(43, 4, 10, 103.00),
(44, 4, 11, 153.00),
(1, 1, 1, 40.00),
(2, 1, 2, 45.00),
(3, 1, 3, 45.00),
(4, 1, 4, 50.00),
(5, 1, 5, 55.00),
(6, 1, 6, 60.00),
(7, 1, 7, 65.00),
(8, 1, 8, 70.00),
(9, 1, 9, 75.00),
(10, 1, 10, 95.00),
(11, 1, 11, 145.00),
(12, 2, 1, 42.00),
(13, 2, 2, 47.00),
(14, 2, 3, 47.00),
(15, 2, 4, 52.00),
(16, 2, 5, 57.00),
(17, 2, 6, 62.00),
(18, 2, 7, 67.00),
(19, 2, 8, 72.00),
(20, 2, 9, 77.00),
(21, 2, 10, 97.00),
(22, 2, 11, 147.00),
(23, 3, 1, 44.00),
(24, 3, 2, 49.00),
(25, 3, 3, 49.00),
(26, 3, 4, 54.00),
(27, 3, 5, 59.00),
(28, 3, 6, 64.00),
(29, 3, 7, 69.00),
(30, 3, 8, 74.00),
(31, 3, 9, 79.00),
(32, 3, 10, 99.00),
(33, 3, 11, 149.00),
(34, 4, 1, 48.00),
(35, 4, 2, 53.00),
(36, 4, 3, 53.00),
(37, 4, 4, 58.00),
(38, 4, 5, 63.00),
(39, 4, 6, 68.00),
(40, 4, 7, 73.00),
(41, 4, 8, 78.00),
(42, 4, 9, 83.00),
(43, 4, 10, 103.00),
(44, 4, 11, 153.00);

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` int(11) NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `order_id`, `file_path`) VALUES
(1, 5, 'uploads/6699679b080bd_1721329563_AuthServiceProvider.php'),
(2, 6, 'uploads/669a1eeaa56c2_1721376490_twitter-icon.png'),
(3, 6, 'uploads/669a1eeaa912a_1721376490_whatsapp-icon.png'),
(4, 7, 'uploads/669a1f0c26c17_1721376524_twitter-icon.png'),
(5, 7, 'uploads/669a1f0c27e9c_1721376524_whatsapp-icon.png'),
(6, 8, 'uploads/669a3c05c2479_1721383941_5a22b43e909176.0984090415122238065922.png'),
(7, 8, 'uploads/669a3c05c47ba_1721383941_5a355496a61e55.7452819615134445026804.png'),
(8, 9, 'uploads/669a3c385969e_1721383992_5a22b43e909176.0984090415122238065922.png'),
(9, 9, 'uploads/669a3c385ac58_1721383992_5a355496a61e55.7452819615134445026804.png'),
(10, 10, 'uploads/669a3c41d018b_1721384001_5a22b43e909176.0984090415122238065922.png'),
(11, 10, 'uploads/669a3c41d1c3b_1721384001_5a355496a61e55.7452819615134445026804.png'),
(12, 12, 'uploads/669e124454d5b_1721635396_twitter-icon.png'),
(13, 13, 'uploads/669e126fae3cd_1721635439_twitter-icon.png'),
(14, 14, 'uploads/669e133eb47ac_1721635646_5a355496a61e55.7452819615134445026804.png'),
(15, 15, 'uploads/669e134e95857_1721635662_5a355496a61e55.7452819615134445026804.png'),
(16, 16, 'uploads/669e13ffda9fa_1721635839_5a22b43e909176.0984090415122238065922.png'),
(17, 17, 'uploads/669e162897137_1721636392_manara.png'),
(18, 19, 'uploads/669e30827a11a_1721643138_WhatsApp Image 2024-07-20 at 2.39.51 PM.jpeg'),
(19, 20, 'uploads/669e313341de6_1721643315_Fotile 01 - Localwriter.docx'),
(20, 23, 'uploads/66a38a7e32b82_1721993854_pinterest.png'),
(21, 29, 'uploads/66b684843e659_1723237508_UTLLLL_vectorized.png'),
(22, 30, 'uploads/66f7c5f3d2feb_1727514099_171A1483copy (1).webp'),
(23, 31, 'uploads/66fc46e65d498_1727809254_pitkh-aten 2022.png'),
(24, 32, 'uploads/670568cb30dcf_1728407755_IMG_3251.PNG'),
(25, 43, 'uploads/6870e06c6cc71_1752227948_Reviews-4.webp'),
(26, 48, 'uploads/68762832e0edd_1752574002_cover (1).jpg'),
(27, 49, 'uploads/6889dde4ef174_1753865700_cover (2).jpg'),
(28, 86, 'uploads/69143ff248cef_1762934770_3D-die.webp'),
(29, 95, 'uploads/693a6de04f784_1765436896_cta-sec5.webp'),
(30, 102, 'uploads/693fbfede7a8e_1765785581_53835.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `ref_no` varchar(255) NOT NULL,
  `gateway` varchar(255) DEFAULT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'USD ',
  `stripe_id` varchar(255) DEFAULT NULL,
  `amount` double NOT NULL,
  `auto_mail` int(11) NOT NULL DEFAULT 0,
  `status_id` int(10) UNSIGNED NOT NULL DEFAULT 4,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_04_30_222811_create_order_models_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status_id` int(11) DEFAULT 1,
  `patch_type` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `width` varchar(255) DEFAULT NULL,
  `height` varchar(255) DEFAULT NULL,
  `delivery` varchar(255) DEFAULT NULL,
  `coverage` varchar(255) DEFAULT NULL,
  `quantity` varchar(255) DEFAULT NULL,
  `backing` varchar(255) DEFAULT NULL,
  `border_type` varchar(255) DEFAULT NULL,
  `thread_type` varchar(255) DEFAULT NULL,
  `design_name` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `details` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `non_refundable` varchar(255) DEFAULT NULL,
  `t_c` varchar(255) DEFAULT NULL,
  `privacy` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `status_id`, `patch_type`, `unit`, `width`, `height`, `delivery`, `coverage`, `quantity`, `backing`, `border_type`, `thread_type`, `design_name`, `file`, `details`, `name`, `phone`, `email`, `company`, `non_refundable`, `t_c`, `privacy`, `created_at`, `updated_at`) VALUES
(101, 144, 1, 'Sublimation Print', 'CM', '2', '2', 'Standard', '50% Coverage', '25', 'Heat Seal', 'Merrow', 'Normal', 'Jerry', NULL, NULL, 'Ayesha testing', '+923492080390', 'ayeshakhalil058@gmail.com', 'Jerry', 'Non Refundable', 'I agree to the Terms & Conditions', 'I agree to the Cookies & Privacy Policies', '2025-12-15 03:33:04', '2025-12-15 03:33:04'),
(102, 13, 1, 'Sublimation Print', 'CM', '87', '50', 'Standard', '50% Coverage', '25', 'Heat Seal', 'Satin', 'Metallic', 'testing', NULL, 'Totam quasi consequa', 'Willa Finley', '+12243385225', 'mahwishali.kingdomvision@gmail.com', 'Kramer and Guy LLC', 'Non Refundable', 'I agree to the Terms & Conditions', 'I agree to the Cookies & Privacy Policies', '2025-12-15 12:59:41', '2025-12-15 12:59:41'),
(103, 142, 1, 'Jacket Patches', 'Inch', '80', '21', 'Standard', '75% Coverage', '50', 'Heat Seal', 'Satin', 'Metallic', 'Avye Bruce', NULL, 'Quia excepteur nisi', 'Kato Duran', '+12243385225', 'ayeshaaa.6000@gmail.com', 'Park Kane LLC', 'Non Refundable', 'I agree to the Terms & Conditions', 'I agree to the Cookies & Privacy Policies', '2025-12-16 16:18:14', '2025-12-16 16:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `orders_sample`
--

CREATE TABLE `orders_sample` (
  `id` int(11) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `status_id` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL,
  `paper_type` varchar(255) NOT NULL,
  `paper_topic` varchar(255) DEFAULT NULL,
  `language` varchar(255) DEFAULT NULL,
  `reference` int(11) NOT NULL,
  `subject_area` varchar(255) DEFAULT NULL,
  `reference_style` varchar(255) NOT NULL,
  `academic_level` varchar(255) NOT NULL,
  `number_of_pages` int(11) NOT NULL,
  `deadline` varchar(255) NOT NULL,
  `cost_per_page` double(8,2) NOT NULL,
  `total_price` double(8,2) NOT NULL,
  `detail` mediumtext DEFAULT NULL,
  `is_complete` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders_sample`
--

INSERT INTO `orders_sample` (`id`, `user_id`, `status_id`, `name`, `email`, `phone`, `country`, `paper_type`, `paper_topic`, `language`, `reference`, `subject_area`, `reference_style`, `academic_level`, `number_of_pages`, `deadline`, `cost_per_page`, `total_price`, `detail`, `is_complete`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:29:22', '2022-09-08 03:29:22'),
(2, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:33:54', '2022-09-08 03:33:54'),
(3, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:35:56', '2022-09-08 03:35:56'),
(4, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:37:05', '2022-09-08 03:37:05'),
(5, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:38:39', '2022-09-08 03:38:39'),
(6, NULL, 1, 'Nissim Palmer', 'dc.bushra199@gmail.com', '+16948941257', 'Trinidad and Tobago', '5', 'Ut voluptate consect', NULL, 4, NULL, 'Vancouver', 'Undergraduate', 120, '48 Hours', 67.00, 8040.00, 'Nobis quidem expedit', 0, '2022-09-08 04:02:00', '2022-09-08 04:02:00'),
(7, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:29:22', '2022-09-08 03:29:22'),
(8, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:33:54', '2022-09-08 03:33:54'),
(9, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:35:56', '2022-09-08 03:35:56'),
(10, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:37:05', '2022-09-08 03:37:05'),
(11, NULL, 1, 'Abdul Henry', 'gygi@mailinator.com', '+19247456732', 'Svalbarn and Jan Mayen Islands', '5', 'Sit animi est veri', NULL, 20, NULL, 'Other', 'High School', 80, '48 Hours', 65.00, 5200.00, 'Ex dolorum sunt quo', 0, '2022-09-08 03:38:39', '2022-09-08 03:38:39'),
(12, NULL, 1, 'Nissim Palmer', 'dc.bushra199@gmail.com', '+16948941257', 'Trinidad and Tobago', '5', 'Ut voluptate consect', NULL, 4, NULL, 'Vancouver', 'Undergraduate', 120, '48 Hours', 67.00, 8040.00, 'Nobis quidem expedit', 0, '2022-09-08 04:02:00', '2022-09-08 04:02:00'),
(13, NULL, 1, 'Shafira Coffey', 'dc.bushra199@gmail.com', '+15163387578', 'Paraguay', '8', 'Et optio excepturi', NULL, 2, NULL, 'CBE', 'Undergraduate', 90, '6 Days', 47.00, 4230.00, 'Aut rerum elit earu', 0, '2022-09-09 14:19:11', '2022-09-09 14:19:11'),
(14, NULL, 1, 'Liberty Wilcox', 'dc.bushra199@gmail.com', '+13073639684', 'Bhutan', '2', 'Neque explicabo Nes', NULL, 9, NULL, 'Turabian', 'High School', 63, '7 Days', 45.00, 2835.00, 'Voluptas excepteur v', 0, '2022-09-17 12:36:19', '2022-09-17 12:36:19'),
(15, NULL, 1, 'Hanae Gill', 'dc.bushra199@gmail.com', '+13947122583', 'French Guiana', '8', 'Laborum Excepteur l', NULL, 10, NULL, 'MLA', 'Undergraduate', 61, '7 Days', 47.00, 2867.00, 'Et aliquid aliqua S', 0, '2022-09-17 12:38:55', '2022-09-17 12:38:55'),
(16, NULL, 1, 'Sopoline Spencer', 'dc.bushra199@gmail.com', '+11364477043', 'Nicaragua', 'Research Paper', 'Odit autem mollit cu', NULL, 8, NULL, 'Vancouver', 'Master', 6, '24 Hours', 74.00, 444.00, 'Perspiciatis deseru', 0, '2022-09-17 12:43:17', '2022-09-17 12:43:17'),
(17, NULL, 1, 'Sopoline Spencer', 'dc.bushra199@gmail.com', '+11364477043', 'Nicaragua', 'Research Paper', 'Odit autem mollit cu', NULL, 8, NULL, 'Vancouver', 'Master', 6, '24 Hours', 74.00, 444.00, 'Perspiciatis deseru', 0, '2022-09-17 12:46:27', '2022-09-17 12:46:27'),
(18, NULL, 1, 'Eric Kemp', 'dc.bushra199@gmail.com', '+13157873889', 'Gibraltar', 'Dissertation Proposal', 'Cumque aliquam sed l', NULL, 7, NULL, 'Turabian', 'High School', 151, '6 Days', 45.00, 6795.00, 'Voluptatem ex qui no', 0, '2022-09-17 15:41:15', '2022-09-17 15:41:15'),
(19, NULL, 1, 'Britanni Cantu', 'dc.bushra199@gmail.com', '+18678695067', 'Namibia', 'Dissertation', 'Numquam veniam sint', NULL, 2, NULL, 'Vancouver', 'Undergraduate', 154, '24 Hours', 72.00, 11088.00, 'Proident ducimus d', 0, '2022-09-20 16:05:07', '2022-09-20 16:05:07'),
(20, NULL, 1, 'April Horne', 'suxybecyf@mailinator.com', '+12183958417', 'St. Pierre and Miquelon', 'Research Proposal', 'Rem consequatur tem', NULL, 5, NULL, 'Oxford', 'High School', 117, '10 Days', 40.00, 4680.00, 'Non sed sunt ad dign', 0, '2022-09-20 17:45:52', '2022-09-20 17:45:52'),
(21, NULL, 1, 'April Horne', 'suxybecyf@mailinator.com', '+12183958417', 'St. Pierre and Miquelon', 'Research Proposal', 'Rem consequatur tem', NULL, 5, NULL, 'Oxford', 'High School', 117, '10 Days', 40.00, 4680.00, 'Non sed sunt ad dign', 0, '2022-09-20 18:34:09', '2022-09-20 18:34:09'),
(22, NULL, 1, 'Kimberly Lewis', 'dc.bushra199@gmail.com', '+13038859855', 'Norfork Island', 'Assignment', 'Ut minima est provid', NULL, 23, NULL, 'Chicago', 'Master', 179, '3 Days', 64.00, 11456.00, 'In cupidatat aut lab', 0, '2022-09-20 18:37:59', '2022-09-20 18:37:59'),
(23, NULL, 1, 'April Horne', 'suxybecyf@mailinator.com', '+12183958417', 'St. Pierre and Miquelon', 'Research Proposal', 'Rem consequatur tem', NULL, 5, NULL, 'Oxford', 'High School', 117, '10 Days', 40.00, 4680.00, 'Non sed sunt ad dign', 0, '2022-09-20 18:39:22', '2022-09-20 18:39:22'),
(24, NULL, 1, 'Alfonso Watkins', 'dc.bushra199@gmail.com', '+16791486851', 'Chad', 'Research Proposal', 'Aut dicta officiis v', NULL, 74, NULL, 'Chicago', 'High School', 4, '5 Days', 50.00, 200.00, 'Quam impedit volupt', 0, '2022-09-20 18:39:51', '2022-09-20 18:39:51'),
(25, NULL, 1, 'Kadeem Massey', 'nyvu@mailinator.com', '+19381735626', 'Philippines', 'Dissertation Proposal', 'Reprehenderit libero', NULL, 41, NULL, 'Chicago', 'Undergraduate', 194, '6 Days', 47.00, 9118.00, 'Aut laborum commodo', 0, '2022-09-20 19:20:30', '2022-09-20 19:20:30'),
(26, NULL, 1, 'Hilda Garza', 'dc.bushra199@gmail.com', '+18435146384', 'Guadeloupe', 'Thesis', 'Cumque consectetur', NULL, 53, NULL, 'Chicago', 'Phd', 41, '6 Days', 53.00, 2173.00, 'Elit aut incidunt', 0, '2022-09-21 13:18:08', '2022-09-21 13:18:08'),
(28, NULL, 1, 'Ivan Peck', 'goropexo@mailinator.com', '+19292689021', 'Ivory Coast', 'other', 'Nemo facere sit pos', NULL, 6, NULL, 'Turabian', 'High School', 106, '6 Days', 45.00, 4770.00, 'Voluptatem ut quo ex', 0, '2022-09-21 17:48:20', '2022-09-21 17:48:20'),
(29, NULL, 1, 'Brooke Horn', 'gakyxywuka@mailinator.com', '+13825738278', 'Saint Kitts and Nevis', 'Thesis', 'Officia tempor dolor', NULL, 9, NULL, 'APA', 'High School', 161, '24 Hours', 70.00, 11270.00, 'Aliquid aute laborio', 0, '2022-09-21 17:48:33', '2022-09-21 17:48:33'),
(30, NULL, 1, 'Brooke Horn', 'gakyxywuka@mailinator.com', '+13825738278', 'Saint Kitts and Nevis', 'Thesis', 'Officia tempor dolor', NULL, 9, NULL, 'APA', 'High School', 161, '24 Hours', 70.00, 11270.00, 'Aliquid aute laborio', 0, '2022-09-21 17:49:56', '2022-09-21 17:49:56'),
(31, NULL, 1, 'Echo Solis', 'juryw@mailinator.com', '+12911216036', 'Cook Islands', 'Assignment', 'Quaerat ad cupiditat', NULL, 47, NULL, 'CBE', 'Master', 35, '4 Days', 59.00, 2065.00, 'Sint eiusmod asperi', 0, '2022-09-21 17:50:09', '2022-09-21 17:50:09'),
(35, NULL, 1, 'Andrew Small', 'wawafo@mailinator.com', '+12274668117', 'Saint Kitts and Nevis', 'Research Proposal', 'Nostrum quod fugiat', NULL, 26, NULL, 'Other', 'Phd', 112, '3 Days', 68.00, 7616.00, 'Et ullamco in optio', 0, '2022-09-21 17:58:21', '2022-09-21 17:58:21'),
(36, NULL, 1, 'Lucius Sexton', 'motiga@mailinator.com', '+11217762075', 'Algeria', 'Dissertation', 'Pariatur Et incidun', NULL, 3, NULL, 'Turabian', 'Undergraduate', 58, '10 Days', 42.00, 2436.00, 'Cumque in cum cumque', 0, '2022-09-21 18:02:46', '2022-09-21 18:02:46'),
(37, NULL, 1, 'Ariana Benton', 'meromi@mailinator.com', '+18725055839', 'Korea, Democratic People\'s Republic of', 'Research Paper', 'Incididunt laborum', NULL, 71, NULL, 'Chicago', 'Phd', 172, '48 Hours', 73.00, 12556.00, 'Et quam sint sed eiu', 0, '2022-09-21 18:05:06', '2022-09-21 18:05:06'),
(38, NULL, 1, 'hamza', 'hamzakarim786@gmail.com', '+9663413096652', 'Belarus', 'Term paper', 'test', NULL, 15, NULL, 'APA', 'High School', 21, '10 Days', 40.00, 840.00, 'test', 0, '2022-09-21 18:12:40', '2022-09-21 18:12:40'),
(39, NULL, 1, 'Orlando Hanson', 'jecog@mailinator.com', '+15659547477', 'Oman', 'Thesis Proposal', 'Magni pariatur Repu', NULL, 43, NULL, 'Other', 'Master', 150, '12 Hours', 79.00, 11850.00, 'Aut hic animi ipsa', 0, '2022-09-21 18:15:40', '2022-09-21 18:15:40'),
(40, NULL, 1, 'Orlando Hanson', 'jecog@mailinator.com', '+15659547477', 'Oman', 'Thesis Proposal', 'Magni pariatur Repu', NULL, 43, NULL, 'Other', 'Master', 150, '12 Hours', 79.00, 11850.00, 'Aut hic animi ipsa', 0, '2022-09-21 18:15:45', '2022-09-21 18:15:45'),
(41, NULL, 1, 'Orlando Hanson', 'jecog@mailinator.com', '+15659547477', 'Oman', 'Thesis Proposal', 'Magni pariatur Repu', NULL, 43, NULL, 'Other', 'Master', 150, '12 Hours', 79.00, 11850.00, 'Aut hic animi ipsa', 0, '2022-09-21 18:15:59', '2022-09-21 18:15:59'),
(42, NULL, 1, 'Cyrus Carver', 'nygajetoka@mailinator.com', '+13568342508', 'Uganda', 'Course Work', 'Nostrud totam volupt', NULL, 80, NULL, 'CBE', 'Master', 87, '5 Days', 54.00, 4698.00, 'Non est dolor deleni', 0, '2022-09-21 18:16:16', '2022-09-21 18:16:16'),
(43, NULL, 1, 'Buffy Hogan', 'dc.bushra199@gmail.com', '+19713851526', 'Sao Tome and Principe', 'other', 'Sapiente laborum Te', NULL, 17, NULL, 'MLA', 'Master', 168, '48 Hours', 69.00, 11592.00, 'Unde exercitation du', 0, '2022-09-21 18:18:03', '2022-09-21 18:18:03'),
(44, NULL, 1, 'Buffy Hogan', 'dc.bushra199@gmail.com', '+19713851526', 'Sao Tome and Principe', 'other', 'Sapiente laborum Te', NULL, 17, NULL, 'MLA', 'Master', 168, '48 Hours', 69.00, 11592.00, 'Unde exercitation du', 0, '2022-09-21 18:22:30', '2022-09-21 18:22:30'),
(45, NULL, 1, 'Daquan Schultz', 'dc.bushra199@gmail.com', '+14638016209', 'Malaysia', 'other', 'Ullam quia expedita', NULL, 50, 'Management', 'Other', 'Master', 24, '4 Days', 59.00, 1416.00, 'Aperiam reprehenderi', 0, '2022-09-21 19:02:27', '2022-09-21 19:02:27'),
(46, NULL, 1, 'Hedda Slater', 'dc.bushra199@gmail.com', '+14657065901', 'Falkland Islands (Malvinas)', 'Dissertation', 'Qui pariatur Eum di', NULL, 69, 'Art', 'MLA', 'Master', 33, '7 Days', 49.00, 1617.00, 'Voluptatem dolor min', 0, '2022-09-21 19:04:21', '2022-09-21 19:04:21'),
(47, NULL, 1, 'Hedda Slater', 'dc.bushra199@gmail.com', '+14657065901', 'Falkland Islands (Malvinas)', 'Dissertation', 'Qui pariatur Eum di', NULL, 69, 'Art', 'MLA', 'Master', 33, '7 Days', 49.00, 1617.00, 'Voluptatem dolor min', 0, '2022-09-21 19:05:38', '2022-09-21 19:05:38'),
(48, NULL, 1, 'Hamza', 'hamzakarim786@gmail.com', '+9663413096652', 'Pakistan', 'Book Report', 'Hamz', NULL, 4, 'Economics', 'Chicago', 'High School', 1, '10 Days', 40.00, 40.00, 'rest', 0, '2022-09-22 14:38:50', '2022-09-22 14:38:50'),
(49, NULL, 1, 'Acton Golden', 'hukuwaqoqi@mailinator.com', '+9669357857996', 'Colombia', 'Thesis Proposal', 'Aliquam eaque unde q', NULL, 79, 'Education Theories', 'MLA', 'Master', 86, '7 Days', 49.00, 4214.00, 'Animi vitae esse vo', 0, '2022-10-14 19:44:13', '2022-10-14 19:44:13'),
(50, NULL, 1, 'Hamza', 'hamzakarim786@gmail.com', '+9663413096652', 'Pakistan', 'Research Paper', 'test', NULL, 16, 'Biology', 'Oxford', 'High School', 1, '10 Days', 40.00, 40.00, 'test', 0, '2022-10-20 16:16:18', '2022-10-20 16:16:18'),
(51, NULL, 1, 'Fatima Mohammed', 'fatima.almohannadi2001@gmail.com', '+97430344700', 'Qatar', 'Research Paper', 'Representation of Bidoon in Kuwaiti Media', NULL, 4, 'Political Science', 'MLA', 'Undergraduate', 12, '48 Hours', 67.00, 804.00, 'My research question is regarding how the stateless people in Kuwait and how the Kuwaiti Media views them including how the stateless people response to the way they′ve been portrayed by the media. \r\n\r\nThe Sources I′d like to be used in the research paper. \r\n\r\n\r\nhttps://eprints.qut.edu.au/115757/\r\n\r\nhttps://www.ingentaconnect.com/content/sbp/sbp/2008/00000036/00000001/art00006\r\n\r\nhttps://www.boell.de/en/2021/06/02/bidoon-geburt-einer-literatur-und-eines-politischen-anliegens\r\n\r\nhttps://lithub.com/mapping-exile-a-writers-story-of-growing-up-stateless-in-post-gulf-war-kuwait/\r\n\r\nhttps://al-fanarmedia.org/2020/09/a-stateless-poet-finds-her-home-and-identity-in-literature/\r\n\r\nhttps://manaramagazine.org/2020/08/disenfranchised-bidoon-and-the-framework-of-kuwaits-national-identity/\r\n\r\nhttps://go.gale.com/ps/i.do?p＝AONE&u＝googlescholar&id＝GALE|A240488195&v＝2.1&it＝r&sid＝AONE&asid＝137d9f00\r\n\r\n\r\n\r\nPLEASE FOLLOW THE ATTACHED RUBRIC', 0, '2022-11-07 12:30:34', '2022-11-07 12:30:34'),
(52, NULL, 1, 'Fatima Mohammed', 'fatima.almohannadi2001@gmail.com', '+97430344700', 'Qatar', 'Research Paper', 'Representation of Bidoon in Kuwaiti Media', NULL, 4, 'Political Science', 'MLA', 'Undergraduate', 12, '48 Hours', 67.00, 804.00, 'My research question is regarding how the stateless people in Kuwait and how the Kuwaiti Media views them including how the stateless people response to the way they′ve been portrayed by the media. \r\n\r\nThe Sources I′d like to be used in the research paper. \r\n\r\n\r\nhttps://eprints.qut.edu.au/115757/\r\n\r\nhttps://www.ingentaconnect.com/content/sbp/sbp/2008/00000036/00000001/art00006\r\n\r\nhttps://www.boell.de/en/2021/06/02/bidoon-geburt-einer-literatur-und-eines-politischen-anliegens\r\n\r\nhttps://lithub.com/mapping-exile-a-writers-story-of-growing-up-stateless-in-post-gulf-war-kuwait/\r\n\r\nhttps://al-fanarmedia.org/2020/09/a-stateless-poet-finds-her-home-and-identity-in-literature/\r\n\r\nhttps://manaramagazine.org/2020/08/disenfranchised-bidoon-and-the-framework-of-kuwaits-national-identity/\r\n\r\nhttps://go.gale.com/ps/i.do?p＝AONE&u＝googlescholar&id＝GALE|A240488195&v＝2.1&it＝r&sid＝AONE&asid＝137d9f00\r\n\r\n\r\n\r\nPLEASE FOLLOW THE ATTACHED RUBRIC', 0, '2022-11-07 12:32:08', '2022-11-07 12:32:08'),
(53, NULL, 1, 'Ignacia Mclean', 'zugyj@mailinator.com', '+16333119056', 'Comoros', 'Assignment', 'Iure voluptate dolor', NULL, 35, 'Healthcare', 'Harvard', 'High School', 103, '12 Hours', 75.00, 7725.00, 'Molestias eu est sun', 0, '2023-02-02 12:43:16', '2023-02-02 12:43:16'),
(54, NULL, 1, 'Hamza', 'hamzakarim786@gmail.com', '+966413096652', 'Pakistan', 'Term paper', 'test', NULL, 17, 'Economics', 'Vancouver', 'Undergraduate', 17, '7 Days', 47.00, 799.00, 'test', 0, '2023-05-12 15:43:22', '2023-05-12 15:43:22'),
(55, NULL, 1, 'Rehab Ali', 'ralmaqboul.17@gmail.com', '+966558818938', 'Saudi Arabia', 'Dissertation Proposal', 'The impact of social, cultural and linguistic factors on teachers’ code-switching practices in Saudi primary EFL classroom', NULL, 10, 'Linguistics', 'Harvard', 'Phd', 3, '3 Days', 68.00, 204.00, 'I have already decided the RQs:\r\n1. What are the teachers’ view on code-switching practices in Saudi primary EFL classrooms?\r\n2. Are there any significant differences in the way  code-switching is practiced depending on gender,  age, qualification, and level of English (or others)?\r\n3. What are the teachers’ view of their students with diverse backgrounds in primary English classroom?\r\nPlease for the references I need them all up to date,', 0, '2023-07-27 00:15:49', '2023-07-27 00:15:49'),
(56, NULL, 1, 'Rehab Ali', 'ralmaqboul.17@gmail.com', '+966558818938', 'Saudi Arabia', 'Research Proposal', 'EMI lecturers\' and learners\' perceptions and practices regarding translanguaging at Saudi university level', NULL, 10, 'Linguistics', 'Harvard', 'Phd', 5, '10 Days', 48.00, 240.00, 'EMI lecturers\' and learners\' perceptions and practices regarding translanguaging at Saudi university level\r\n\r\n\r\nEMI lecturers\' and learners\' perceptions and practices regarding translanguaging at Saudi university level', 0, '2024-02-05 23:25:36', '2024-02-05 23:25:36'),
(57, NULL, 1, 'Fritz Weiss', 'zyqiz@mailinator.com', '+17814847502', 'Netherlands Antilles', 'Thesis Proposal', 'Quia ipsam impedit', NULL, 74, 'Medicine and Health', 'Other', 'Undergraduate', 129, '6 Days', 47.00, 6063.00, 'Dolore quia ut error', 0, '2024-02-06 17:42:54', '2024-02-06 17:42:54'),
(58, NULL, 1, 'Fritz Weiss', 'zyqiz@mailinator.com', '+17814847502', 'Netherlands Antilles', 'Thesis Proposal', 'Quia ipsam impedit', NULL, 74, 'Medicine and Health', 'Other', 'Undergraduate', 129, '6 Days', 47.00, 6063.00, 'Dolore quia ut error', 0, '2024-02-06 17:52:22', '2024-02-06 17:52:22'),
(59, NULL, 1, 'Fritz Weiss', 'zyqiz@mailinator.com', '+17814847502', 'Netherlands Antilles', 'Thesis Proposal', 'Quia ipsam impedit', NULL, 74, 'Medicine and Health', 'Other', 'Undergraduate', 129, '6 Days', 47.00, 6063.00, 'Dolore quia ut error', 0, '2024-02-06 17:54:30', '2024-02-06 17:54:30'),
(60, NULL, 1, 'Fritz Weiss', 'zyqiz@mailinator.com', '+17814847502', 'Netherlands Antilles', 'Thesis Proposal', 'Quia ipsam impedit', NULL, 74, 'Medicine and Health', 'Other', 'Undergraduate', 129, '6 Days', 47.00, 6063.00, 'Dolore quia ut error', 0, '2024-02-06 17:55:22', '2024-02-06 17:55:22'),
(61, NULL, 1, 'Fritz Weiss', 'zyqiz@mailinator.com', '+17814847502', 'Netherlands Antilles', 'Thesis Proposal', 'Quia ipsam impedit', NULL, 74, 'Medicine and Health', 'Other', 'Undergraduate', 129, '6 Days', 47.00, 6063.00, 'Dolore quia ut error', 0, '2024-02-06 18:00:09', '2024-02-06 18:00:09'),
(66, NULL, 1, 'Kareem Bradshaw', 'dony@mailinator.com', '+15634914613', 'Tanzania, United Republic of', 'Research Proposal', 'Aliqua Rerum sunt', NULL, 4, 'Management', 'Other', 'Master', 121, '7 Days', 49.00, 5929.00, 'Ullam deserunt ex do', 0, '2024-02-06 19:58:02', '2024-02-06 19:58:02'),
(67, NULL, 1, 'Kareem Bradshaw', 'dony@mailinator.com', '+15634914613', 'Tanzania, United Republic of', 'Research Proposal', 'Aliqua Rerum sunt', NULL, 4, 'Management', 'Other', 'Master', 121, '7 Days', 49.00, 5929.00, 'Ullam deserunt ex do', 0, '2024-02-06 20:00:29', '2024-02-06 20:00:29'),
(68, NULL, 1, 'Karina Clemons', 'dabora@mailinator.com', '+19975924051', 'Ethiopia', 'Course Work', 'Laboriosam officiis', NULL, 3, 'Application Essay', 'Chicago', 'Undergraduate', 14, '10 Days', 42.00, 588.00, 'Quia occaecat irure', 0, '2024-02-07 13:12:51', '2024-02-07 13:12:51'),
(69, NULL, 1, 'Rogan Mack', 'lakydocago@mailinator.com', '+19779081324', 'Bahrain', 'Book Report', 'Omnis nemo commodo a', NULL, 76, 'Music', 'Other', 'Master', 38, '3 Days', 64.00, 2432.00, 'Amet quibusdam amet', 0, '2024-02-07 13:13:50', '2024-02-07 13:13:50'),
(70, NULL, 1, 'Ivana Riggs', 'hubejo@mailinator.com', '+17475554121', 'Latvia', 'Course Work', 'Qui ipsum blanditii', NULL, 57, 'Web Design', 'Turabian', 'Phd', 120, '3 Days', 68.00, 8160.00, 'Debitis ducimus cum', 0, '2024-02-07 17:18:23', '2024-02-07 17:18:23'),
(71, NULL, 1, 'Mia Serrano', 'jadizogo@mailinator.com', '+12952544842', 'Italy', 'Book Report', 'Dolorem pariatur Sa', NULL, 66, 'Sport', 'Turabian', 'High School', 63, '3 Days', 60.00, 3780.00, 'Exercitation consequ', 0, '2024-02-07 17:26:00', '2024-02-07 17:26:00'),
(72, NULL, 1, 'Driscoll Greene', 'fopidix@mailinator.com', '+16771117961', 'Iran (Islamic Republic of)', 'Essay', 'Ullam quo quis error', NULL, 68, 'Aviation', 'APA', 'Master', 198, '48 Hours', 69.00, 13662.00, 'Eligendi voluptas li', 0, '2024-02-07 17:41:51', '2024-02-07 17:41:51'),
(91, NULL, 1, 'Tobias Houston', 'baretadu@mailinator.com', '+13376229417', 'Italy', 'Essay', 'Nisi illo doloremque', NULL, 19, 'Economics', 'MLA', 'Undergraduate', 49, '7 Days', 47.00, 2303.00, 'Magnam quis maxime p', 0, '2024-02-07 18:32:40', '2024-02-07 18:32:40'),
(92, NULL, 1, 'Tatyana Branch', 'gosequ@mailinator.com', '+12519615275', 'France', 'Thesis Proposal', 'Repellendus Nisi na', NULL, 16, 'Economics', 'Oxford', 'High School', 7, '7 Days', 45.00, 315.00, 'Commodi necessitatib', 0, '2024-02-07 18:33:28', '2024-02-07 18:33:28'),
(93, NULL, 1, 'Amaya Tran', 'mahwishali.kingdomvision@gmail.com', '+19452534981', 'Burkina Faso', 'Dissertation', 'Sunt numquam molliti', NULL, 76, 'West European Studies', 'MLA', 'Undergraduate', 180, '10 Days', 42.00, 7560.00, 'Aute laboris neque a', 0, '2024-02-07 18:37:39', '2024-02-07 18:37:39'),
(94, NULL, 1, 'Byron Smith', 'fakomexyk@mailinator.com', '+15721336195', 'Bolivia', 'Term paper', 'Dolorum consectetur', NULL, 76, 'Application Essay', 'Chicago', 'Undergraduate', 178, '5 Days', 52.00, 9256.00, 'Eiusmod enim ut quid', 0, '2024-02-07 19:03:22', '2024-02-07 19:03:22'),
(95, NULL, 1, 'Derek Kramer', 'xoza@mailinator.com', '+15185228407', 'Vatican City State', 'Thesis', 'Natus in voluptatem', NULL, 76, 'Creative Writing', 'Chicago', 'Phd', 70, '3 Hours', 153.00, 10710.00, 'Occaecat eos repreh', 0, '2024-02-07 19:09:29', '2024-02-07 19:09:29'),
(96, NULL, 1, 'Margaret Carey', 'jorahiho@mailinator.com', '+12177816464', 'Albania', 'Term paper', 'Exercitation dolores', NULL, 26, 'Education Theories', 'Chicago', 'High School', 57, '6 Hours', 95.00, 5415.00, 'Sed earum sequi veli', 0, '2024-02-12 13:04:43', '2024-02-12 13:04:43'),
(97, NULL, 1, 'Andrew Lowe', 'zukuv@mailinator.com', '+11432165943', 'Turkey', 'Course Work', 'Commodi repudiandae', NULL, 35, 'Aviation', 'APA', 'Master', 21, '10 Days', 44.00, 924.00, 'Animi quia sed dele', 0, '2024-02-12 13:30:42', '2024-02-12 13:30:42'),
(103, 47, 1, 'Pamela Chaney', 'piqehecuje@mailinator.com', '+11889975787', 'Russian Federation', 'Dissertation', 'Est unde exercitati', NULL, 42, 'Pedogogy', 'Chicago', 'Phd', 169, '4 Days', 63.00, 10647.00, 'Incididunt commodo t', 0, '2024-02-12 15:07:13', '2024-02-12 15:07:13'),
(104, 48, 1, 'Wanda Sims', 'pacefyd@mailinator.com', '+17845219872', 'Albania', 'Thesis', 'Eveniet in dolor ve', NULL, 6, 'Teacher\'s Career', 'Oxford', 'Phd', 153, '24 Hours', 78.00, 11934.00, 'Vel eum quia dolor n', 0, '2024-02-13 01:10:47', '2024-02-13 01:10:47'),
(105, 49, 1, 'Daquan Puckett', 'suferyxa@mailinator.com', '+16069486098', 'South Africa', 'Research Paper', 'Quia consequuntur in', NULL, 16, 'Economics', 'APA', 'High School', 5, '3 Hours', 145.00, 725.00, 'Omnis ut dicta conse', 0, '2024-02-13 03:27:53', '2024-02-13 03:27:53'),
(106, 50, 1, 'Bruno Camacho', 'wozevebo@mailinator.com', '+14262072821', 'Guadeloupe', 'Thesis Proposal', 'Sed quia enim in atq', NULL, 23, 'Logistics', 'APA', 'Phd', 18, '48 Hours', 73.00, 1314.00, 'In aut cum iste corp', 0, '2024-02-13 04:37:31', '2024-02-13 04:37:31'),
(107, 51, 1, 'Colette Leach', 'sapo@mailinator.com', '+12843272334', 'St. Helena', 'Course Work', 'Velit velit corporis', NULL, 69, 'Nurtition', 'Other', 'High School', 179, '10 Days', 40.00, 7160.00, 'Corrupti nostrud am', 0, '2024-02-13 05:50:24', '2024-02-13 05:50:24'),
(108, 52, 1, 'Cecilia Ryan', 'furugyzuj@mailinator.com', '+18325884499', 'New Caledonia', 'Term paper', 'Harum rerum dicta su', NULL, 31, 'Biology', 'MLA', 'High School', 196, '24 Hours', 70.00, 13720.00, 'Aliquip nostrud veli', 0, '2024-02-13 07:21:31', '2024-02-13 07:21:31'),
(109, 53, 1, 'Fulton Mckenzie', 'maxefe@mailinator.com', '+15359829513', 'Martinique', 'Essay', 'Totam veniam quo ut', NULL, 15, 'Web Design', 'Harvard', 'High School', 2, '6 Hours', 95.00, 190.00, 'Error architecto ape', 0, '2024-02-14 00:36:13', '2024-02-14 00:36:13'),
(110, 37, 1, 'Ebony Shields', 'mahwishali.kingdomvision@gmail.com', '+15242125784', 'Micronesia, Federated States of', 'Thesis', 'Dolor elit sed nost', NULL, 73, 'Trade', 'Chicago', 'Undergraduate', 186, '48 Hours', 67.00, 12462.00, 'Aliquip mollit nostr', 0, '2024-02-14 04:53:29', '2024-02-14 04:53:29'),
(111, 55, 1, 'Caryn Church', 'mipuce@mailinator.com', '+16077194585', 'Sri Lanka', 'Assignment', 'Autem reiciendis sin', NULL, 23, 'Shakespeare Studies', 'CBE', 'Phd', 104, '3 Days', 68.00, 7072.00, 'Aut aliquip nihil do', 0, '2024-02-17 01:35:06', '2024-02-17 01:35:06'),
(112, 56, 1, 'Cynthia Hill', 'jejot@mailinator.com', '+17797929762', 'Trinidad and Tobago', 'Book Report', 'Accusamus quo laudan', NULL, 56, 'Literature', 'Turabian', 'Undergraduate', 4, '3 Days', 62.00, 248.00, 'Qui consequat Porro', 0, '2024-02-19 07:28:42', '2024-02-19 07:28:42');

-- --------------------------------------------------------

--
-- Table structure for table `order_queries`
--

CREATE TABLE `order_queries` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `paper_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paper_types`
--

CREATE TABLE `paper_types` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paper_types`
--

INSERT INTO `paper_types` (`id`, `name`, `active`) VALUES
(1, 'Essay', 1),
(2, 'Book Report', 1),
(3, 'Research Paper', 1),
(4, 'Term paper', 1),
(5, 'Thesis', 1),
(6, 'Dissertation', 1),
(7, 'Course Work', 1),
(8, 'Thesis Proposal', 1),
(9, 'Research Proposal', 1),
(10, 'Dissertation Proposal', 1),
(11, 'Assignment', 1),
(12, 'other', 1),
(1, 'Essay', 1),
(2, 'Book Report', 1),
(3, 'Research Paper', 1),
(4, 'Term paper', 1),
(5, 'Thesis', 1),
(6, 'Dissertation', 1),
(7, 'Course Work', 1),
(8, 'Thesis Proposal', 1),
(9, 'Research Proposal', 1),
(10, 'Dissertation Proposal', 1),
(11, 'Assignment', 1),
(12, 'other', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('mahwish@gmail.com', '$2y$10$bUk2LEsNblmcPqVZxGcMv.IY559v7cFPqrxsK.RZy9PYA6S7KBrqe', '2024-02-15 01:57:54');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('mahwish11ali@gmail.com', '$2y$10$pfUALmWiEtTiFcQUI4VudeTcfqbmXpO7w5xe.84IPMVoyUA./FRKO', '2024-07-15 09:14:19');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `invoice_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reference_styles`
--

CREATE TABLE `reference_styles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reference_styles`
--

INSERT INTO `reference_styles` (`id`, `name`, `active`) VALUES
(1, 'APA', 1),
(2, 'MLA', 1),
(3, 'Chicago', 1),
(4, 'Turabian', 1),
(5, 'Harvard', 1),
(6, 'Oxford', 1),
(7, 'Vancouver', 1),
(8, 'CBE', 1),
(9, 'Other', 1),
(1, 'APA', 1),
(2, 'MLA', 1),
(3, 'Chicago', 1),
(4, 'Turabian', 1),
(5, 'Harvard', 1),
(6, 'Oxford', 1),
(7, 'Vancouver', 1),
(8, 'CBE', 1),
(9, 'Other', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `title`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', NULL, NULL, NULL),
(2, 'Customer', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`user_id`, `role_id`) VALUES
(1, 1),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 2),
(52, 2),
(53, 2),
(54, 2),
(55, 2),
(56, 2),
(104, 2),
(105, 2),
(106, 2),
(107, 2),
(108, 2),
(109, 2),
(110, 2),
(111, 2),
(112, 2),
(113, 2),
(114, 2),
(115, 2),
(116, 2),
(117, 2),
(118, 2),
(119, 2),
(120, 2),
(121, 2),
(122, 2),
(123, 2),
(124, 2),
(125, 2),
(126, 2),
(127, 2),
(128, 2),
(129, 2),
(130, 2),
(131, 2),
(132, 2),
(133, 2),
(134, 2),
(135, 2),
(136, 2),
(137, 2),
(138, 2),
(139, 2),
(140, 2),
(141, 2),
(142, 2),
(143, 2),
(144, 2);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `width` varchar(255) NOT NULL,
  `height` varchar(255) NOT NULL,
  `service` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `deadline` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `details` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `for` varchar(255) NOT NULL,
  `css_class` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`id`, `name`, `slug`, `for`, `css_class`) VALUES
(1, 'Pending', 'pending', 'order', 'badge-warning'),
(2, 'In Progress', 'in-progress', 'order', 'badge-info'),
(3, 'Completed', 'completed', 'order', 'badge-success'),
(4, 'Unpaid', 'unpaid', 'invoice', 'badge-warning'),
(5, 'Paid', 'paid', 'invoice', 'badge-success');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `active`) VALUES
(1, 'Art', 1),
(2, 'Architecture', 1),
(3, 'Dance', 1),
(4, 'Design Analysis', 1),
(5, 'Drama', 1),
(6, 'Movies', 1),
(7, 'Music', 1),
(8, 'Paintings', 1),
(9, 'Theatre', 1),
(10, 'Biology', 1),
(11, 'Chemistry', 1),
(12, 'Communication and Media', 1),
(13, 'Advertising', 1),
(14, 'Communication Strategies', 1),
(15, 'Journalism', 1),
(16, 'Public Relations', 1),
(17, 'Creative Writing', 1),
(18, 'Economics', 1),
(19, 'Accounting', 1),
(20, 'Case Study', 1),
(21, 'Company Analysis', 1),
(22, 'E-Commerce', 1),
(23, 'Finance', 1),
(24, 'Logistics', 1),
(25, 'Trade', 1),
(26, 'Education', 1),
(27, 'Application Essay', 1),
(28, 'Education Theories', 1),
(29, 'Pedogogy', 1),
(30, 'Teacher\'s Career', 1),
(31, 'Engineering', 1),
(32, 'English', 1),
(33, 'Ethics', 1),
(34, 'History', 1),
(35, 'African-American Studies', 1),
(36, 'American History', 1),
(37, 'Asian Studis', 1),
(38, 'Canadian Studies', 1),
(39, 'East European Studies', 1),
(40, 'Holocaust', 1),
(41, 'Latin-American Studies', 1),
(42, 'Native-American Studies', 1),
(43, 'West European Studies', 1),
(44, 'Law', 1),
(45, 'Criminology', 1),
(46, 'Legal Issues', 1),
(47, 'Linguistics', 1),
(48, 'Literature', 1),
(49, 'American Literature', 1),
(50, 'Antique Literature', 1),
(51, 'Asian Literature', 1),
(52, 'English Literature', 1),
(53, 'Shakespeare Studies', 1),
(54, 'Management', 1),
(55, 'Marketing', 1),
(56, 'Mathematics', 1),
(57, 'Medicine and Health', 1),
(58, 'Alternative Medicine', 1),
(59, 'Healthcare', 1),
(60, 'Nursing', 1),
(61, 'Nurtition', 1),
(62, 'Pharmacology', 1),
(63, 'Sport', 1),
(64, 'Nature', 1),
(65, 'Agricultural Studies', 1),
(66, 'Anthropology', 1),
(67, 'Astronomy', 1),
(68, 'Environmental Issues', 1),
(69, 'Geography', 1),
(70, 'Geology', 1),
(71, 'Philosophy', 1),
(72, 'Physics', 1),
(73, 'Political Science', 1),
(74, 'Psychology', 1),
(75, 'Religion and Theology', 1),
(76, 'Sociology', 1),
(77, 'Technology', 1),
(78, 'Aeronautics', 1),
(79, 'Aviation', 1),
(80, 'Computer Science', 1),
(81, 'Internet', 1),
(82, 'IT Management', 1),
(83, 'Web Design', 1),
(84, 'Toursim', 1),
(85, 'Other', 1),
(1, 'Art', 1),
(2, 'Architecture', 1),
(3, 'Dance', 1),
(4, 'Design Analysis', 1),
(5, 'Drama', 1),
(6, 'Movies', 1),
(7, 'Music', 1),
(8, 'Paintings', 1),
(9, 'Theatre', 1),
(10, 'Biology', 1),
(11, 'Chemistry', 1),
(12, 'Communication and Media', 1),
(13, 'Advertising', 1),
(14, 'Communication Strategies', 1),
(15, 'Journalism', 1),
(16, 'Public Relations', 1),
(17, 'Creative Writing', 1),
(18, 'Economics', 1),
(19, 'Accounting', 1),
(20, 'Case Study', 1),
(21, 'Company Analysis', 1),
(22, 'E-Commerce', 1),
(23, 'Finance', 1),
(24, 'Logistics', 1),
(25, 'Trade', 1),
(26, 'Education', 1),
(27, 'Application Essay', 1),
(28, 'Education Theories', 1),
(29, 'Pedogogy', 1),
(30, 'Teacher\'s Career', 1),
(31, 'Engineering', 1),
(32, 'English', 1),
(33, 'Ethics', 1),
(34, 'History', 1),
(35, 'African-American Studies', 1),
(36, 'American History', 1),
(37, 'Asian Studis', 1),
(38, 'Canadian Studies', 1),
(39, 'East European Studies', 1),
(40, 'Holocaust', 1),
(41, 'Latin-American Studies', 1),
(42, 'Native-American Studies', 1),
(43, 'West European Studies', 1),
(44, 'Law', 1),
(45, 'Criminology', 1),
(46, 'Legal Issues', 1),
(47, 'Linguistics', 1),
(48, 'Literature', 1),
(49, 'American Literature', 1),
(50, 'Antique Literature', 1),
(51, 'Asian Literature', 1),
(52, 'English Literature', 1),
(53, 'Shakespeare Studies', 1),
(54, 'Management', 1),
(55, 'Marketing', 1),
(56, 'Mathematics', 1),
(57, 'Medicine and Health', 1),
(58, 'Alternative Medicine', 1),
(59, 'Healthcare', 1),
(60, 'Nursing', 1),
(61, 'Nurtition', 1),
(62, 'Pharmacology', 1),
(63, 'Sport', 1),
(64, 'Nature', 1),
(65, 'Agricultural Studies', 1),
(66, 'Anthropology', 1),
(67, 'Astronomy', 1),
(68, 'Environmental Issues', 1),
(69, 'Geography', 1),
(70, 'Geology', 1),
(71, 'Philosophy', 1),
(72, 'Physics', 1),
(73, 'Political Science', 1),
(74, 'Psychology', 1),
(75, 'Religion and Theology', 1),
(76, 'Sociology', 1),
(77, 'Technology', 1),
(78, 'Aeronautics', 1),
(79, 'Aviation', 1),
(80, 'Computer Science', 1),
(81, 'Internet', 1),
(82, 'IT Management', 1),
(83, 'Web Design', 1),
(84, 'Toursim', 1),
(85, 'Other', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Assignment', NULL, NULL),
(2, 'Thesis', NULL, NULL),
(3, 'Writing', NULL, NULL),
(4, 'Essay', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'info@embroideredpatchesmaker.com', '2022-09-08 09:18:17', '$2y$10$mV/mEskXBxNRA8wfZp/xEOmnXZGT1IPwRscNrd/2FGqqoKcFOXRRO', 'ZVy7mQfvOfU14cBKnyV4q4BbsB1jhO1Q013QM94jZklP987lzUr0QfUS6WYj', '2022-09-08 09:18:17', '2022-09-08 09:18:17'),
(2, 'Customer', 'mahwish@gmail.com', '2022-09-08 09:18:17', '$2y$10$mV/mEskXBxNRA8wfZp/xEOmnXZGT1IPwRscNrd/2FGqqoKcFOXRRO', 'OPFUuetThUSamar0UNF2CXhgUYuCZx01Nkaaz1KWEfbI5YEeRIviv3KUvwwt', '2022-09-08 09:18:17', '2022-09-08 09:18:17'),
(3, 'Customer', 'mahwishali.kingdomvision@gmail.com', '2022-09-08 09:18:17', '$2y$10$mV/mEskXBxNRA8wfZp/xEOmnXZGT1IPwRscNrd/2FGqqoKcFOXRRO', 'OPFUuetThUSamar0UNF2CXhgUYuCZx01Nkaaz1KWEfbI5YEeRIviv3KUvwwt', '2022-09-08 09:18:17', '2022-09-08 09:18:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `state`, `zip_code`, `city`, `country`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', 'info@embroideredpatchesmaker.com', NULL, NULL, NULL, NULL, NULL, NULL, '2022-10-12 06:26:16', '$2y$10$jKp/vpJf.Yqsjg/KdBXh9eSBssgXzR9Nz1K6Adl4MCuO4Yqcm4p72', 'uAD5VYT0S5ZatQ3Ce6kOHwDJEOZimxLcqwJnGrDBsq0szt9kuoUF3gObqgkt', '2022-12-10 01:26:16', '2022-12-10 01:26:16', NULL),
(13, 'Alma Castaneda', 'mahwishali.kingdomvision@gmail.com', '+971551623817', NULL, NULL, NULL, NULL, 'AE', NULL, '$2y$10$T.YsXedbw4ZUacWgqdmfP.mh4zBt4PNSTzGBuwC7JuZEadds6GvNe', 'l8WsqQ0qKv3yq0slidzGDa5yRsEjS7dhHCWshN5SDOOkMggqBAOYa6DDnjj3', '2022-12-20 16:00:47', '2024-07-22 11:59:31', NULL),
(104, 'Zahir Middleton', 'kewykijug@mailinator.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$0yNSR6GS4PhqD6YbvJh/q.rTwapmMVo461oaP9LXUAGzplzctUuzG', NULL, '2024-07-10 10:16:42', '2024-07-10 10:16:42', NULL),
(105, 'Delilah Gonzalez', 'quhy@mailinator.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$DS3DICQsou8RdqaxEwqWOee6hhOmvsngxzH7iBPx0l1zJ3JDSecp6', NULL, '2024-07-10 11:24:38', '2024-07-10 11:24:38', NULL),
(106, 'Kimberly Whitfield', 'duci@mailinator.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$Kl8dbC2sLrAOEySA.q.l4eGffXm7Sxi/ZytqlEKzMDZyyCJvvC7Nq', NULL, '2024-07-10 12:33:27', '2024-07-10 12:33:27', NULL),
(107, 'James Collier', 'xyza02831@gmail.com', '+18971084521', 'Corrupti non aperia', 'Porro voluptas archi', '98381', 'Iste est sunt quisqu', 'SI', NULL, '$2y$10$mpWO99SF6n9/YBwXPJRLCuC1eclk2mh7dJs9Akl1ZpYwcoxHgjucW', NULL, '2024-07-11 11:29:06', '2024-07-11 12:26:25', NULL),
(108, 'Hamza', 'hamzakarim86@gmail.com', '3413096652', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$jKp/vpJf.Yqsjg/KdBXh9eSBssgXzR9Nz1K6Adl4MCuO4Yqcm4p72', '76l5xbyjyhZcpKxdnZ2BTfLazxgHdqq6oE0CAHMzLwXbwUJ2jQtAh1njJIQI', '2024-07-13 09:53:29', '2024-07-22 10:21:20', NULL),
(110, 'Kimberly Leblanc', 'faba@mailinator.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$XYZoC3ImLOq/cuIbA.znr.J1L1VXPfd5DHkL3ZWdDmV00E.ZCtaHG', NULL, '2024-07-15 08:29:11', '2024-07-15 08:29:11', NULL),
(111, 'Eagan Larsen', 'wiquqi@mailinator.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$1LY/yJtLKTN3YaJ2Sbbid.B3FpzREeZUoExhRhefUPCs8/n/aSbpu', NULL, '2024-07-15 08:32:15', '2024-07-15 08:32:15', NULL),
(112, 'Ivan Tillman', 'neqoruvi@mailinator.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$Y.QnVou1w5gIKDyO2ux1oudrF04BjsyV6c1xtcbqMdGkhtKYQz2Xy', NULL, '2024-07-15 08:34:03', '2024-07-15 08:34:03', NULL),
(114, 'Idona Rogers', 'qafal@mailinator.com', '26', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$h2PagBfOg69ouGoA8Simuuj3a9pJYqwihZIGWrLJc52mEiWCaIx4q', NULL, '2024-07-18 12:25:12', '2024-07-18 12:25:12', NULL),
(115, 'Dacey Thornton', 'buqe@mailinator.com', '57', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$o1bO.hBj96VdMjvn34YgKO1AUYHg7ye6Bh3ezqkatT1X9hO0kcnPy', NULL, '2024-07-18 19:05:01', '2024-07-18 19:05:01', NULL),
(116, 'Melissa Wolf', 'huvifuxet@mailinator.com', '+15677890599', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$1zh5DvklmiOBJQxE/aMCV.c9FnvkRk1h0eu9iWiek8.CqXbzbcmMO', NULL, '2024-07-19 10:12:21', '2024-07-19 10:12:21', NULL),
(118, 'Hamza', 'hamzakarim786@gmail.com', '+19543637378', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$jKp/vpJf.Yqsjg/KdBXh9eSBssgXzR9Nz1K6Adl4MCuO4Yqcm4p72', NULL, '2024-07-22 08:07:26', '2024-07-22 08:07:26', NULL),
(119, 'Rogan Kim', 'mahwish11ali@gmail.com', '+12245678980', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$963CMOMoXDZBAr0o/xm8Cu7NCbcIJeCs65rAy.6MMUvd1dD.mY22y', NULL, '2024-07-22 08:10:39', '2024-07-22 08:10:39', NULL),
(120, 'Isadora Contreras', 'umehanihammad@gmail.com', '+15675498747', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$YH051u.CvmltkcS6WGSHFO7TcrXNlDdU9ZWHbtkTwoCuSH6TBA2eq', NULL, '2024-07-22 10:02:24', '2024-07-22 10:02:24', NULL),
(121, 'hamza', 'fbhmtechnologies@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$5ltA1DP1bNtvTW14cKKmz.H5LK9Yxro7Dwv7uxGMF3Td9J/ZwjqSS', NULL, '2024-07-22 10:19:43', '2024-07-22 10:19:43', NULL),
(122, 'Keith Nixon', 'mywuhejype@mailinator.com', '+12265780908', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$MadZGw5TKed.MvAB/5tk7ut9q0iKly2ouqcyoUxPlcJSBX2fVN6k.', NULL, '2024-07-24 11:43:37', '2024-07-24 11:43:37', NULL),
(123, 'Amir Hopper', 'rixy@mailinator.com', '+12267909807', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$jHWizz/Vvghsp683RWv6PeNvqEJbwvKTlXEAymtGNHgnwQj36PUu6', NULL, '2024-07-31 09:49:49', '2024-07-31 09:49:49', NULL),
(124, 'Xena Donaldson', 'qenamy@mailinator.com', '+12287983648', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$PUJm0kvsGH3cYJOYHTw8/uixTjVSAsTNUSn2/5xJMcqZOvbNrCoMi', NULL, '2024-07-31 10:19:37', '2024-07-31 10:19:37', NULL),
(125, 'Alfreda Martinez', 'cinuxuq@mailinator.com', '+12252359870', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$buoz9sCdr5OKOddIa73aIubqTzMwhq5FIrpxzu/f6MHpICTECGg1O', NULL, '2024-07-31 11:08:43', '2024-07-31 11:08:43', NULL),
(126, 'Keith Ayala', 'puwycijot@mailinator.com', '+15027309750', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$KZUmunxrTp5ckQijZ/6wN.fVH2IfkNCj4BGou8u5sRnJDL0O0ojHe', NULL, '2024-07-31 11:26:20', '2024-07-31 11:26:20', NULL),
(127, 'michael iwan', 'michaeliwan51@gmail.com', '+17783026633', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$CsLLb0L0zpVS00Eu0f2VhOaktIsrO6Wml88EWiW5CXUhZ9uWMLKhq', NULL, '2024-08-09 21:05:08', '2024-08-09 21:05:08', NULL),
(128, 'Kate Tremblay', 'kate.tremblay@outlook.com', '+14168736429', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$DqeDD96UAPYIwLBJ1ZuhPOoNfShEcqc5tw5Dxqwb6Ehivhq2XrU1O', NULL, '2024-10-01 19:00:54', '2024-10-01 19:00:54', NULL),
(129, 'Gillian Nicole Gordon', 'gillian.n.gordon@live.ca', '+12507938608', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$mdFGiKHPkJFALfhJ6MZrL.VjsljMcpXN5LTJYeOYi5Kgwdfmn6MF6', NULL, '2024-10-08 17:15:55', '2024-10-08 17:15:55', NULL),
(130, 'THOMAS RUIZ', 'thomasruiz@nlh.nl.ca', '+17097374929', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$zMyiOdBCV52iSF/4xLURZuYqyAj1crUUC5EGjz0esfPc3/d9juj6W', NULL, '2024-10-09 13:47:20', '2024-10-09 13:47:20', NULL),
(133, 'warisha', 'maliayesha288@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$H/0DMm/GFpSJco6aCtN2d.aVSb9ozmf3Fm0W0PCgbFa8y3J9/1br.', '2Ix0hDpf49q5pMlOAqMduxMB24DM1DfIpjWCVOFifW97YijFvgqcOK1MW7CM', '2025-07-12 05:17:54', '2025-07-12 05:20:40', NULL),
(134, 'Georgia Phelps', 'bafycu@mailinator.com', '+971522505702', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$qLcVf67LdgFtiyJjfgDOtOeTum8pZrN2emxMZA136vNqz2ZOzDkOC', NULL, '2025-07-31 08:34:58', '2025-07-31 08:34:58', NULL),
(135, 'Colton Hunt', 'qexyt@mailinator.com', '522505702', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$0BBG4ouyb47LK5mIOykPu.G/hEnoDuJMZUHNYON3nfNJXvQ2uX.wu', NULL, '2025-07-31 08:42:00', '2025-07-31 08:42:00', NULL),
(136, 'Brian Rios', 'ryxih@mailinator.com', '+971522505702', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$/ecsvhR49iMiu5Ro8bHOh.1HlMG0zf7u1fsjrJ7knVVcNCOG83R8i', NULL, '2025-08-05 14:13:05', '2025-08-05 14:13:05', NULL),
(137, 'Charity Wilson', 'sijyveneqa@mailinator.com', '+971522505702', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$HxRc5fsVGjh89KeEIKuzx.fa7cspjlgD.skh2zDSBJVoOuflCH/my', NULL, '2025-08-05 14:15:19', '2025-08-05 14:15:19', NULL),
(138, 'May Camacho', 'tevec@mailinator.com', '+19147174975', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$DxHBPku1u.UinpYuQzhAT.Gefpi.nLJTS0pSQZwtiCjMqTooVT4QC', NULL, '2025-08-05 14:16:17', '2025-08-05 14:16:17', NULL),
(139, 'Riffat', 'mahik6061@gmail.com', '+971522505702', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$7aY3LIst/AqimLm/NZb35ON78Fp7J/SaA2ZJKOI4t6RAgnJZUXuZa', NULL, '2025-08-25 11:15:58', '2025-08-25 11:15:58', NULL),
(140, 'Testing', 'dckiran97@gmail.com', '+971522505702', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$ry7CT3V9iHuqKwXIcQMtm.eij0QqJy9hRQnfbDo/Qqu5gBV2KoYEe', NULL, '2025-09-01 06:31:38', '2025-09-01 06:31:38', NULL),
(141, 'Alice Berg', 'digitcreator@outlook.com', '+16199116184', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$0Ufon3dXn1Twq9ZRmtL/we2ED.xsnyYue0ilgZFB0KoFfKkFAcXDu', NULL, '2025-09-02 12:06:54', '2025-09-02 12:06:54', NULL),
(142, 'Deborah Potter', 'ayeshaaa.6000@gmail.com', '+13315097088', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$EzWR45g1BK8y/3CHl4Cw2Ob4gUk4pFyDk3dQlRv.uDMuoQcSsyCb.', 'HcktCayYKRo2JEH0aKE34L5BKbI0zwHpRIWAdRPegYl8LoqPkRRlGp5b1hHl', '2025-11-12 12:32:23', '2025-11-12 13:16:35', NULL),
(143, 'Ayesha testing', 'Ayesga@gmail.com', '+923492080390', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$Q.gICprg2X1qCXxTvKSiI.4JD2OSiskmhp7BWFweEqrCxlYuqkwfK', NULL, '2025-11-17 03:29:24', '2025-11-17 03:29:24', NULL),
(144, 'Ayesha testing', 'ayeshakhalil058@gmail.com', '+923492080390', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$xHJZsoGsAmrLrH60gZ4YZ.Jkn18Qr.IuIc67B27Z87fmcizgf2XD6', NULL, '2025-11-24 03:55:13', '2025-11-24 03:55:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `web_settings`
--

CREATE TABLE `web_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `whatsapp_no` varchar(255) DEFAULT NULL,
  `is_blogs_offers` tinyint(1) NOT NULL DEFAULT 0,
  `is_services_offers` tinyint(1) NOT NULL DEFAULT 0,
  `is_index` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `web_settings`
--

INSERT INTO `web_settings` (`id`, `name`, `email`, `contact`, `address`, `facebook_link`, `instagram_link`, `linkedin_link`, `whatsapp_no`, `is_blogs_offers`, `is_services_offers`, `is_index`) VALUES
(1, 'Custom Patches Canada', 'info@custompatchescanada.ca', '97123123123', NULL, 'https://www.facebook.com/', 'null', 'null', 'null', 0, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`) USING BTREE,
  ADD KEY `orders_status_id_foreign` (`status_id`) USING BTREE;

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_settings`
--
ALTER TABLE `web_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=243;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deadlines`
--
ALTER TABLE `deadlines`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `web_settings`
--
ALTER TABLE `web_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
