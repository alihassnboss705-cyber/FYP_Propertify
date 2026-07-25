-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2025 at 06:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dom`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE IF NOT EXISTS `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `photo` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `bullet1` varchar(255) DEFAULT NULL,
  `bullet2` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `photo`, `subject`, `message`, `bullet1`, `bullet2`, `created_at`, `updated_at`) VALUES
(1, 'upload/about/1807099829583809.jfif', 'How did it all start?', 'PropertyBailliffs is a cutting-edge real estate web app designed to streamline every aspect of property management and transactions. Whether you\'re buying, selling, or managing properties, PropertyBailliffs provides a seamless and intuitive platform tailored to your unique needs. With a focus on simplicity and efficiency, our app empowers users to navigate the complexities of real estate with ease, offering the tools and resources you need to succeed in the property market.', 'Effortlessly list and manage your properties with our intuitive tools.', 'Find the perfect property with powerful and customizable search options.', NULL, '2024-08-16 06:24:30');

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE IF NOT EXISTS `amenities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `amenitis_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `amenitis_name`, `created_at`, `updated_at`) VALUES
(6, 'Parking', NULL, '2024-12-04 09:16:42'),
(8, 'Playground', NULL, '2024-12-04 09:17:06'),
(9, '24/7 security', NULL, '2024-12-04 09:17:28'),
(10, 'Swimming Pool', NULL, NULL),
(14, 'Basketball Court', NULL, NULL),
(15, 'Tennis courts', NULL, '2024-12-04 09:18:12'),
(16, 'Gym', NULL, NULL),
(17, 'Floor Level', NULL, NULL),
(18, 'Maintenance Staff', NULL, NULL),
(19, 'First Aid Medical Center', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) NOT NULL,
  `category_slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `category_name`, `category_slug`, `created_at`, `updated_at`) VALUES
(1, 'Real Estate', 'real-estate', NULL, NULL),
(2, 'Home Improvement', 'home-improvement', NULL, NULL),
(4, 'Interior', 'interior', NULL, NULL),
(5, 'Architecture', 'architecture', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `blogcat_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `post_title` varchar(255) DEFAULT NULL,
  `post_slug` varchar(255) DEFAULT NULL,
  `post_image` varchar(255) DEFAULT NULL,
  `short_descp` text DEFAULT NULL,
  `long_descp` text DEFAULT NULL,
  `post_tags` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `blogcat_id`, `user_id`, `post_title`, `post_slug`, `post_image`, `short_descp`, `long_descp`, `post_tags`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '\"Stunning 3-Bedroom Family Home in Prime Location\"', '\"stunning-3-bedroom-family-home-in-prime-location\"', 'upload/post/1806117419393442.jpg', '\"Discover this beautiful 3-bedroom home, perfect for families, located in a desirable neighbourhood.\"', '<p>\"Welcome to this stunning 3-bedroom family home located in one of the most sought-after neighborhoods. This property offers a spacious living area with abundant natural light, a modern kitchen with state-of-the-art appliances, and a cozy dining area. The master bedroom includes an en-suite bathroom and a walk-in closet, while the other two bedrooms are perfect for children or guests. The backyard is an oasis, featuring a well-maintained garden and a patio ideal for entertaining. With excellent schools, shopping centers, and parks nearby, this home is perfect for families looking to settle in a vibrant community.\"</p>', 'Realestate,home,beautiful', '2024-07-31 12:43:15', NULL),
(2, 2, 1, '5 Budget-Friendly Home Improvement Ideas\"', '5-budget-friendly-home-improvement-ideas\"', 'upload/post/1806117812582266.jfif', '\"Transform your home on a budget with these five easy and affordable home improvement ideas.\"', '<p>\"Home improvement doesn\'t have to break the bank. Whether you\'re looking to update a single room or give your entire house a makeover, these five budget-friendly home improvement ideas will help you achieve your goals without overspending. From painting and DIY projects to smart upgrades in your kitchen and bathroom, discover creative ways to enhance your home\'s aesthetic and functionality. Start your home improvement journey with confidence and make your living space more beautiful and comfortable.\"</p>', 'Realestate', '2024-07-31 13:28:49', '2024-07-31 13:28:49'),
(3, 4, 1, '\"Modern Interior Design Trends for 2024\"', '\"modern-interior-design-trends-for-2024\"', 'upload/post/1806117974785447.jfif', '\"Stay ahead of the curve with the latest interior design trends for 2024, and transform your living space into a modern masterpiece.\"', '<p><span style=\"color: rgb(0, 0, 0);\">\"As we step into 2024, interior design trends are evolving to reflect our changing lifestyles and preferences. From sustainable materials and bold color palettes to minimalist aesthetics and smart home technology, discover the top trends that are set to dominate the interior design world this year. Whether you\'re planning a complete home makeover or just looking to update a few elements, these trends will help you create a stylish and contemporary living space. Learn how to incorporate these design elements into your home to achieve a modern, cohesive look.\"</span></p>', 'Realestate,house,interior', '2024-07-31 13:28:36', '2024-07-31 13:28:36'),
(4, 5, 1, '\"Exploring Sustainable Architecture: For Future\"', '\"exploring-sustainable-architecture:-for-future\"', 'upload/post/1806118109700107.jfif', '\"Learn about the principles of sustainable architecture and how it is shaping the future of building design.\"', '<p><span style=\"color: rgb(0, 0, 0);\">&nbsp;\"Sustainable architecture is more than a trend; it\'s a movement towards creating environmentally responsible and resource-efficient buildings. This comprehensive guide explores the principles of sustainable architecture, including energy efficiency, use of sustainable materials, and innovative design techniques that reduce environmental impact. Discover how architects are designing buildings that not only meet the needs of today but also preserve the planet for future generations. Whether you\'re a homeowner, builder, or architecture enthusiast, this article provides valuable insights into the future of sustainable building design.\"</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">These examples should give you a clear idea of how to craft titles and descriptions for posts in these categories.</span></p>', 'Realestate,architecture', '2024-07-31 13:28:19', '2024-07-31 13:28:19');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE IF NOT EXISTS `chat_messages` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'user_id',
  `receiver_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'agent_id',
  `msg` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `sender_id`, `receiver_id`, `msg`, `created_at`, `updated_at`) VALUES
(6, 3, 2, 'hi', '2024-08-14 13:53:29', '2024-08-14 13:53:29'),
(7, 3, 2, 'hello', '2024-08-15 03:43:57', '2024-08-15 03:43:57'),
(8, 3, 2, 'í', '2024-08-15 04:23:08', '2024-08-15 04:23:08'),
(9, 2, 3, 'hio', '2024-08-15 04:39:55', '2024-08-15 04:39:55'),
(10, 2, 3, 'ji', '2024-08-15 04:45:27', '2024-08-15 04:45:27'),
(11, 3, 2, 'hlo', '2024-09-01 19:46:11', '2024-09-01 19:46:11'),
(12, 1, 2, 'hello', '2024-09-05 13:57:23', '2024-09-05 13:57:23'),
(13, 3, 2, 'hi', '2024-12-04 01:20:46', '2024-12-04 01:20:46'),
(14, 3, 4, 'hi', '2024-12-04 12:21:54', '2024-12-04 12:21:54');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE IF NOT EXISTS `comments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `post_id`, `parent_id`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 3, 1, NULL, 'This is nice Post', 'This 3-bedroom family home is an absolute gem! The location is unbeatable, offering easy access to local amenities, top-rated schools, and public transportation. The interior is beautifully designed with modern finishes, spacious rooms, and plenty of natural light. The open-concept living area is perfect for family gatherings, and the backyard provides a great space for kids to play or for entertaining guests. With all these fantastic features, this home is a perfect blend of comfort, style, and convenience. Definitely a must-see!', '2024-08-01 04:00:38', NULL),
(2, 3, 1, 1, 'Thanks for Wow', 'I will contact you', '2024-08-01 04:20:17', NULL),
(4, 1, 3, NULL, 'hi', 'good', '2024-08-19 09:28:12', NULL),
(5, 1, 3, 4, 'new property', 'it is', '2024-08-21 05:39:29', NULL),
(6, 1, 3, 4, 'Modern Interior Design Trends for 2024', 'thanks', '2024-11-28 11:30:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `compares`
--

CREATE TABLE IF NOT EXISTS `compares` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `compares`
--

INSERT INTO `compares` (`id`, `user_id`, `property_id`, `created_at`, `updated_at`) VALUES
(3, 1, 6, '2024-08-06 13:28:22', NULL),
(4, 2, 5, '2024-08-30 13:57:16', NULL),
(5, 3, 22, '2024-11-29 11:58:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `username`, `email`, `phone`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Zain', 'zainrock41@gmail.com', '03166715015', 'new property', 'new property', NULL, NULL),
(2, 'Zain', 'apple@gmail.com', '0302 1212343', 'Thanks for Wow', 'abyyta', NULL, NULL),
(3, 'Zain', 'client@gmail.com', '03166715015', 'Thanks for Wow', 'jjjji', NULL, NULL),
(4, 'Zain', 'zainrock41@gmail.com', '03166715015', 'hi', 'good', NULL, NULL),
(5, 'Denis Berger', 'denisberger.web@gmail.com', '2132620124', 'Re: Improve your website traffic and SEO', '\"Hello,\r\n\r\nI found your details on Google.com and I have looked at your website and realized your website has nice design but your website ranking is not good on major search engines Google, AOL, Yahoo and Bing.\r\n\r\nOur main focus will be to help generate more conversations & online Views.\r\n\r\nWe can place your website on Google\'s 1st page. We will improve your website’s position on Google and getting more Views.\r\n\r\nIf interested, kindly provide me your cell number, and email.\r\n\r\nYour sincerely,\r\nDenis Berger\"', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE IF NOT EXISTS `facilities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `facility_name` varchar(255) DEFAULT NULL,
  `distance` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `property_id`, `facility_name`, `distance`, `created_at`, `updated_at`) VALUES
(1, 1, 'Airport', '10', '2024-07-13 14:57:08', '2024-07-13 14:57:08'),
(2, 1, 'Pharmacy', '1', '2024-07-13 15:02:24', '2024-07-13 15:02:24'),
(4, 1, 'SuperMarket', '2', '2024-07-13 15:02:24', '2024-07-13 15:02:24'),
(5, 3, 'Railways', '10', '2024-07-14 04:10:12', '2024-07-14 04:10:12'),
(6, 4, 'Entertainment', '10', '2024-07-14 04:12:27', '2024-07-14 04:12:27'),
(10, 6, 'Bus Stop', '10', '2024-07-14 04:39:25', '2024-07-14 04:39:25'),
(12, 8, 'Railways', '10', '2024-07-14 06:19:59', '2024-07-14 06:19:59'),
(30, 12, 'Mall', '1', '2024-07-20 14:56:59', '2024-07-20 14:56:59'),
(32, 14, 'Bus Stop', '10', '2024-07-20 15:22:02', '2024-07-20 15:22:02'),
(33, 15, 'Pharmacy', '1', '2024-07-21 05:55:29', '2024-07-21 05:55:29'),
(36, 18, 'Mall', '1', '2024-07-23 05:26:59', '2024-07-23 05:26:59'),
(37, 16, 'Airport', '1', '2024-07-23 06:14:57', '2024-07-23 06:14:57'),
(38, 16, 'Entertainment', '1', '2024-07-23 06:14:57', '2024-07-23 06:14:57'),
(39, 16, 'Hospital', '10', '2024-07-23 06:14:57', '2024-07-23 06:14:57'),
(45, 24, NULL, NULL, '2024-09-17 18:35:02', '2024-09-17 18:35:02'),
(46, 25, NULL, NULL, '2024-09-17 18:35:54', '2024-09-17 18:35:54'),
(47, 26, NULL, NULL, '2024-09-17 18:40:03', '2024-09-17 18:40:03'),
(48, 27, NULL, NULL, '2024-09-17 18:40:23', '2024-09-17 18:40:23'),
(49, 28, NULL, NULL, '2024-09-18 02:54:04', '2024-09-18 02:54:04'),
(65, 10, 'Mall', '10', '2024-12-04 14:17:42', '2024-12-04 14:17:42'),
(66, 10, 'Entertainment', '1', '2024-12-04 14:17:42', '2024-12-04 14:17:42'),
(68, 38, NULL, NULL, '2024-12-05 17:23:56', '2024-12-05 17:23:56'),
(69, 39, NULL, NULL, '2024-12-05 17:28:52', '2024-12-05 17:28:52'),
(70, 40, NULL, NULL, '2024-12-05 17:33:17', '2024-12-05 17:33:17'),
(71, 41, NULL, NULL, '2024-12-05 17:39:14', '2024-12-05 17:39:14'),
(72, 42, NULL, NULL, '2024-12-05 17:46:23', '2024-12-05 17:46:23'),
(73, 43, NULL, NULL, '2024-12-05 17:55:04', '2024-12-05 17:55:04'),
(74, 44, NULL, NULL, '2024-12-05 18:03:49', '2024-12-05 18:03:49'),
(75, 45, NULL, NULL, '2024-12-05 18:09:10', '2024-12-05 18:09:10'),
(76, 46, NULL, NULL, '2024-12-05 18:18:32', '2024-12-05 18:18:32'),
(77, 47, NULL, NULL, '2024-12-05 20:37:58', '2024-12-05 20:37:58'),
(78, 48, NULL, NULL, '2024-12-06 05:49:23', '2024-12-06 05:49:23'),
(79, 49, NULL, NULL, '2024-12-06 05:53:38', '2024-12-06 05:53:38'),
(80, 50, NULL, NULL, '2024-12-06 05:59:07', '2024-12-06 05:59:07'),
(81, 51, 'SuperMarket', '1', '2024-12-28 08:43:44', '2024-12-28 08:43:44'),
(82, 52, NULL, NULL, '2024-12-29 01:22:18', '2024-12-29 01:22:18');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_07_09_114439_create_property_types_table', 2),
(6, '2024_07_10_083811_create_amenities_table', 3),
(7, '2024_07_11_063551_create_properties_table', 4),
(8, '2024_07_11_065353_create_multi_images_table', 4),
(9, '2024_07_11_065836_create_facilities_table', 4),
(10, '2024_07_20_102546_create_package_plans_table', 5),
(11, '2024_07_23_164127_create_wishlists_table', 6),
(12, '2024_07_25_102425_create_compares_table', 7),
(13, '2024_07_25_112303_create_property_messages_table', 8),
(14, '2024_07_28_084459_create_states_table', 9),
(15, '2024_07_30_084533_create_testimonials_table', 10),
(16, '2024_07_31_154744_create_blog_categories_table', 11),
(17, '2024_07_31_170412_create_blog_posts_table', 12),
(18, '2024_08_01_083906_create_comments_table', 13),
(19, '2024_08_02_094907_create_schedules_table', 14),
(20, '2024_08_03_154057_create_site_settings_table', 15),
(21, '2024_08_03_161403_create_site_settings_table', 16),
(22, '2024_08_03_161703_create_site_settings_table', 17),
(23, '2024_08_03_162238_create_site_settings_table', 18),
(24, '2024_08_03_162542_create_site_settings_table', 19),
(25, '2024_08_04_102729_create_permission_tables', 20),
(26, '2024_08_10_173016_create_subscribers_table', 21),
(27, '2024_08_10_180748_create_contacts_table', 22),
(28, '2024_08_11_094610_create_abouts_table', 23),
(29, '2024_08_14_095611_create_chat_messages_table', 24),
(30, '2024_09_14_083446_create_smtp_settings_table', 25),
(31, '2024_11_23_091529_create_property_views_table', 26),
(32, '2024_11_23_095059_create_property_views_table', 27),
(33, '2024_11_29_074440_create_property_views_table', 28),
(34, '2024_11_29_085213_create_propertysearches_table', 29);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(8, 'App\\Models\\User', 21),
(10, 'App\\Models\\User', 5);

-- --------------------------------------------------------

--
-- Table structure for table `multi_images`
--

CREATE TABLE IF NOT EXISTS `multi_images` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `photo_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=127 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `multi_images`
--

INSERT INTO `multi_images` (`id`, `property_id`, `photo_name`, `created_at`, `updated_at`) VALUES
(1, 1, 'upload/property/multi-image/1804495085712315.jpg', '2024-07-13 14:57:01', NULL),
(2, 1, 'upload/property/multi-image/1804495089760862.jpg', '2024-07-13 14:57:03', NULL),
(3, 1, 'upload/property/multi-image/1804495091961718.jpg', '2024-07-13 14:57:08', NULL),
(9, 3, 'upload/property/multi-image/1804544992069529.jpg', '2024-07-14 04:10:12', NULL),
(10, 4, 'upload/property/multi-image/1804545132010048.jpg', '2024-07-14 04:12:27', NULL),
(17, 6, 'upload/property/multi-image/1804637889666201.jpg', '2024-07-14 04:39:24', '2024-07-15 04:46:52'),
(21, 8, 'upload/property/multi-image/1804553156701680.png', '2024-07-14 06:19:58', NULL),
(22, 8, 'upload/property/multi-image/1804553157035613.jpg', '2024-07-14 06:19:59', NULL),
(29, 10, 'upload/property/multi-image/1805002193771893.jpg', '2024-07-19 05:17:13', NULL),
(30, 10, 'upload/property/multi-image/1805002194289515.jpg', '2024-07-19 05:17:14', NULL),
(34, 12, 'upload/property/multi-image/1805129264628526.jpg', '2024-07-20 14:56:57', NULL),
(35, 12, 'upload/property/multi-image/1805129264827618.jpg', '2024-07-20 14:56:59', NULL),
(37, 14, 'upload/property/multi-image/1805130837318771.jpg', '2024-07-20 15:22:02', NULL),
(38, 15, 'upload/property/multi-image/1805185795239681.jpg', '2024-07-21 05:55:29', NULL),
(39, 16, 'upload/property/multi-image/1805185951658557.jpg', '2024-07-21 05:58:03', NULL),
(41, 18, 'upload/property/multi-image/1805365196555311.jfif', '2024-07-23 05:26:59', NULL),
(42, 18, 'upload/property/multi-image/1805365196636181.jfif', '2024-07-23 05:26:59', NULL),
(48, 24, 'upload/property/multi-image/1810442907301651.jpg', '2024-09-17 18:35:02', NULL),
(49, 25, 'upload/property/multi-image/1810442962436039.jpg', '2024-09-17 18:35:54', NULL),
(50, 26, 'upload/property/multi-image/1810443223084891.jpg', '2024-09-17 18:40:03', NULL),
(51, 27, 'upload/property/multi-image/1810443243888041.jpg', '2024-09-17 18:40:23', NULL),
(52, 28, 'upload/property/multi-image/1810474304603296.jpg', '2024-09-18 02:54:04', NULL),
(63, 38, 'upload/property/multi-image/1817622018401491.webp', '2024-12-05 17:23:56', NULL),
(64, 38, 'upload/property/multi-image/1817622018611563.jpg', '2024-12-05 17:23:56', NULL),
(65, 38, 'upload/property/multi-image/1817622018651252.jpg', '2024-12-05 17:23:56', NULL),
(66, 38, 'upload/property/multi-image/1817622018690107.jpg', '2024-12-05 17:23:56', NULL),
(67, 38, 'upload/property/multi-image/1817622018724914.jpg', '2024-12-05 17:23:56', NULL),
(68, 39, 'upload/property/multi-image/1817622329120803.jpg', '2024-12-05 17:28:52', NULL),
(69, 39, 'upload/property/multi-image/1817622329158644.jpg', '2024-12-05 17:28:52', NULL),
(70, 39, 'upload/property/multi-image/1817622329198808.jpg', '2024-12-05 17:28:52', NULL),
(71, 39, 'upload/property/multi-image/1817622329233705.jpg', '2024-12-05 17:28:52', NULL),
(72, 40, 'upload/property/multi-image/1817622607168933.jpg', '2024-12-05 17:33:17', NULL),
(73, 40, 'upload/property/multi-image/1817622607195620.jpg', '2024-12-05 17:33:17', NULL),
(74, 40, 'upload/property/multi-image/1817622607225250.jpg', '2024-12-05 17:33:17', NULL),
(75, 40, 'upload/property/multi-image/1817622607254734.jpg', '2024-12-05 17:33:17', NULL),
(76, 41, 'upload/property/multi-image/1817622980992173.jpg', '2024-12-05 17:39:13', NULL),
(77, 41, 'upload/property/multi-image/1817622981024078.jpg', '2024-12-05 17:39:13', NULL),
(78, 41, 'upload/property/multi-image/1817622981055225.jpg', '2024-12-05 17:39:14', NULL),
(79, 41, 'upload/property/multi-image/1817622981135321.jpg', '2024-12-05 17:39:14', NULL),
(80, 42, 'upload/property/multi-image/1817623431025789.jpg', '2024-12-05 17:46:23', NULL),
(81, 42, 'upload/property/multi-image/1817623431058645.jpg', '2024-12-05 17:46:23', NULL),
(82, 42, 'upload/property/multi-image/1817623431084385.jpg', '2024-12-05 17:46:23', NULL),
(83, 42, 'upload/property/multi-image/1817623431111478.jpg', '2024-12-05 17:46:23', NULL),
(84, 43, 'upload/property/multi-image/1817623977572227.jpg', '2024-12-05 17:55:04', NULL),
(85, 43, 'upload/property/multi-image/1817623977613485.jpg', '2024-12-05 17:55:04', NULL),
(86, 43, 'upload/property/multi-image/1817623977644547.jpg', '2024-12-05 17:55:04', NULL),
(87, 43, 'upload/property/multi-image/1817623977672267.jpg', '2024-12-05 17:55:04', NULL),
(88, 43, 'upload/property/multi-image/1817623977704570.jpg', '2024-12-05 17:55:04', NULL),
(89, 43, 'upload/property/multi-image/1817623977742684.jpg', '2024-12-05 17:55:04', NULL),
(90, 43, 'upload/property/multi-image/1817623977785169.jpg', '2024-12-05 17:55:04', NULL),
(91, 43, 'upload/property/multi-image/1817623977817254.jpg', '2024-12-05 17:55:04', NULL),
(92, 44, 'upload/property/multi-image/1817624527681310.jpg', '2024-12-05 18:03:49', NULL),
(93, 44, 'upload/property/multi-image/1817624527767499.jpg', '2024-12-05 18:03:49', NULL),
(94, 44, 'upload/property/multi-image/1817624527804123.jpg', '2024-12-05 18:03:49', NULL),
(95, 44, 'upload/property/multi-image/1817624527836625.jpg', '2024-12-05 18:03:49', NULL),
(96, 44, 'upload/property/multi-image/1817624527862745.jpg', '2024-12-05 18:03:49', NULL),
(97, 45, 'upload/property/multi-image/1817624865129583.jpg', '2024-12-05 18:09:10', NULL),
(98, 45, 'upload/property/multi-image/1817624865164121.jpg', '2024-12-05 18:09:10', NULL),
(99, 45, 'upload/property/multi-image/1817624865199802.jpg', '2024-12-05 18:09:10', NULL),
(100, 45, 'upload/property/multi-image/1817624865237319.jpg', '2024-12-05 18:09:10', NULL),
(101, 46, 'upload/property/multi-image/1817625453490235.jpg', '2024-12-05 18:18:31', NULL),
(102, 46, 'upload/property/multi-image/1817625453522903.jpg', '2024-12-05 18:18:31', NULL),
(103, 46, 'upload/property/multi-image/1817625453556510.jpg', '2024-12-05 18:18:31', NULL),
(104, 46, 'upload/property/multi-image/1817625453585948.jpg', '2024-12-05 18:18:32', NULL),
(105, 46, 'upload/property/multi-image/1817625453669055.jpg', '2024-12-05 18:18:32', NULL),
(106, 47, 'upload/property/multi-image/1817634226906240.jpg', '2024-12-05 20:37:58', NULL),
(107, 47, 'upload/property/multi-image/1817634226946337.jpg', '2024-12-05 20:37:58', NULL),
(108, 47, 'upload/property/multi-image/1817634226981548.jpg', '2024-12-05 20:37:58', NULL),
(109, 47, 'upload/property/multi-image/1817634227007803.jpg', '2024-12-05 20:37:58', NULL),
(110, 48, 'upload/property/multi-image/1817668918877918.jpg', '2024-12-06 05:49:23', NULL),
(111, 48, 'upload/property/multi-image/1817668918920262.jpg', '2024-12-06 05:49:23', NULL),
(112, 48, 'upload/property/multi-image/1817668918958545.jpg', '2024-12-06 05:49:23', NULL),
(113, 48, 'upload/property/multi-image/1817668919000019.jpg', '2024-12-06 05:49:23', NULL),
(114, 49, 'upload/property/multi-image/1817669185495671.jpg', '2024-12-06 05:53:38', NULL),
(115, 49, 'upload/property/multi-image/1817669185583783.jpg', '2024-12-06 05:53:38', NULL),
(116, 49, 'upload/property/multi-image/1817669185609314.jpg', '2024-12-06 05:53:38', NULL),
(117, 49, 'upload/property/multi-image/1817669185638741.jpg', '2024-12-06 05:53:38', NULL),
(118, 49, 'upload/property/multi-image/1817669185663469.jpg', '2024-12-06 05:53:38', NULL),
(119, 50, 'upload/property/multi-image/1817669531230541.jpg', '2024-12-06 05:59:07', NULL),
(120, 50, 'upload/property/multi-image/1817669531263851.jpg', '2024-12-06 05:59:07', NULL),
(121, 50, 'upload/property/multi-image/1817669531301125.jpg', '2024-12-06 05:59:07', NULL),
(122, 50, 'upload/property/multi-image/1817669531339714.jpg', '2024-12-06 05:59:07', NULL),
(123, 50, 'upload/property/multi-image/1817669531378957.jpg', '2024-12-06 05:59:07', NULL),
(124, 51, 'upload/property/multi-image/1819691895338917.jpg', '2024-12-28 08:43:44', NULL),
(125, 51, 'upload/property/multi-image/1819691895452546.jpg', '2024-12-28 08:43:44', NULL),
(126, 52, 'upload/property/multi-image/1819754719393691.jpg', '2024-12-29 01:22:18', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `package_plans`
--

CREATE TABLE IF NOT EXISTS `package_plans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `package_name` varchar(255) DEFAULT NULL,
  `package_credits` varchar(255) DEFAULT NULL,
  `invoice` varchar(255) DEFAULT NULL,
  `package_amount` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `package_plans`
--

INSERT INTO `package_plans` (`id`, `user_id`, `package_name`, `package_credits`, `invoice`, `package_amount`, `created_at`, `updated_at`) VALUES
(1, 2, 'Professional', '10', 'ERS53429397', '5000', '2024-07-20 11:32:22', NULL),
(2, 2, 'Business', '3', 'ERS34907260', '1000', '2024-07-20 11:45:41', NULL),
(3, 2, 'Business', '3', 'ERS42859040', '1000', '2024-07-20 11:46:14', NULL),
(4, 2, 'Professional', '10', 'ERS39564916', '5000', '2024-07-20 15:25:11', NULL),
(5, 2, 'Business', '3', 'ERS96706324', '1000', '2024-07-20 15:28:26', NULL),
(6, 2, 'Business', '3', 'ERS63571203', '1000', '2024-07-21 05:59:30', NULL),
(7, 2, 'Business', '3', 'ERS66467917', '1000', '2024-07-21 06:50:13', NULL),
(8, 2, 'Professional', '10', 'ERS93625807', '5000', '2024-07-21 06:50:39', NULL),
(9, 2, 'Business', '3', 'ERS18135876', '1000', '2024-08-30 02:55:10', NULL),
(10, 2, 'Professional', '10', 'ERS30748047', '5000', '2024-08-30 03:03:19', NULL),
(11, 2, 'Business', '3', 'ERS80180967', '1000', '2024-08-31 21:13:41', NULL),
(12, 2, 'Professional', '10', 'ERS91882325', '5000', '2024-08-31 21:15:00', NULL),
(13, 2, 'Business', '3', 'ERS58251850', '1000', '2024-09-01 19:51:17', NULL),
(14, 2, 'Business', '3', 'ERS93815531', '1000', '2024-12-04 23:59:40', NULL),
(15, 2, 'Business', '3', 'ERS65243470', '1000', '2024-12-05 11:00:36', NULL),
(16, 2, 'Business', '3', 'ERS85477164', '1000', '2024-12-29 07:55:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=387 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_name`, `created_at`, `updated_at`) VALUES
(259, 'type.menu', 'web', 'type', '2024-08-08 11:25:14', '2024-08-08 11:25:14'),
(316, 'all.type', 'web', 'type', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(317, 'add.type', 'web', 'type', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(318, 'edit.type', 'web', 'type', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(319, 'delete.type', 'web', 'type', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(320, 'state.menu', 'web', 'state', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(321, 'all.state', 'web', 'state', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(322, 'add.state', 'web', 'state', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(323, 'edit.state', 'web', 'state', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(324, 'delete.state', 'web', 'state', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(325, 'amenitie.menu', 'web', 'amenities', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(326, 'add.amenitie', 'web', 'amenities', '2024-08-08 11:28:44', '2024-08-08 11:28:44'),
(327, 'all.amenitie', 'web', 'amenities', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(328, 'edit.amenitie', 'web', 'amenities', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(329, 'delete.amenitie', 'web', 'amenities', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(330, 'property.menu', 'web', 'property', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(331, 'all.property', 'web', 'property', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(332, 'add.property', 'web', 'property', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(333, 'edit.property', 'web', 'property', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(334, 'delete.property', 'web', 'property', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(335, 'package.menu', 'web', 'history', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(336, 'package.history', 'web', 'history', '2024-08-08 11:28:45', '2024-08-08 12:05:58'),
(337, 'package.invoice', 'web', 'history', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(338, 'message.menu', 'web', 'message', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(339, 'admin.property.message', 'web', 'message', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(340, 'testimonials.menu', 'web', 'testimonials', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(341, 'all.testimonials', 'web', 'testimonials', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(342, 'add.testimonials', 'web', 'testimonials', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(343, 'edit.testimonials', 'web', 'testimonials', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(344, 'delete.testimonials', 'web', 'testimonials', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(345, 'agent.menu', 'web', 'agent', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(346, 'add.agent', 'web', 'agent', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(347, 'all.agent', 'web', 'agent', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(348, 'edit.agent', 'web', 'agent', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(349, 'delete.agent', 'web', 'agent', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(350, 'category.menu', 'web', 'category', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(355, 'post.menu', 'web', 'post', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(360, 'comment.menu', 'web', 'comment', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(362, 'site.menu', 'web', 'site', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(363, 'roles.menu', 'web', 'role', '2024-08-08 11:28:45', '2024-08-08 11:28:45'),
(372, 'admin.menu', 'web', 'role', '2024-08-08 12:34:36', '2024-08-08 12:34:36'),
(373, 'about.menu', 'web', 'site', '2024-08-11 09:00:56', '2024-08-11 09:00:56'),
(382, 'á', 'web', 'state', '2024-08-21 14:26:50', '2024-08-21 14:26:50');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE IF NOT EXISTS `properties` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ptype_id` varchar(255) NOT NULL,
  `amenities_id` varchar(255) NOT NULL,
  `property_name` varchar(255) NOT NULL,
  `property_slug` varchar(255) NOT NULL,
  `property_code` varchar(255) NOT NULL,
  `property_status` varchar(255) NOT NULL,
  `lowest_price` varchar(255) DEFAULT NULL,
  `max_price` varchar(255) DEFAULT NULL,
  `property_thambnail` varchar(255) NOT NULL,
  `short_descp` varchar(255) DEFAULT NULL,
  `long_descp` text DEFAULT NULL,
  `bedrooms` varchar(255) DEFAULT NULL,
  `bathrooms` varchar(255) DEFAULT NULL,
  `garage` varchar(255) DEFAULT NULL,
  `garage_size` varchar(255) DEFAULT NULL,
  `property_size` varchar(255) DEFAULT NULL,
  `property_video` varchar(1000) DEFAULT NULL,
  `video_file` varchar(5000) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `neighborhood` varchar(255) DEFAULT NULL,
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `featured` varchar(255) DEFAULT NULL,
  `hot` varchar(255) DEFAULT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `ptype_id`, `amenities_id`, `property_name`, `property_slug`, `property_code`, `property_status`, `lowest_price`, `max_price`, `property_thambnail`, `short_descp`, `long_descp`, `bedrooms`, `bathrooms`, `garage`, `garage_size`, `property_size`, `property_video`, `video_file`, `address`, `city`, `state`, `postal_code`, `neighborhood`, `latitude`, `longitude`, `featured`, `hot`, `agent_id`, `status`, `created_at`, `updated_at`) VALUES
(6, '1', 'Dishwasher,Hardwood Flows,Swimming Pool', 'Cool_Apartment', 'cool_apartment', 'PC002', 'rent', '500000', '600000', 'upload/property/thambnail/1804546825700642.jpg', 'good place', '<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !!    -->', '5', '5', '1', '1 marla', '5', NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '1', '5700', 'hussain shopping mall', '30.659857810457385', '73.13734275355729', '1', NULL, 4, '1', '2024-07-14 04:39:22', '2024-07-28 04:37:54'),
(10, '2', 'Cleaning Service,Dishwasher,Hardwood Flows,Swimming Pool', 'Office', 'office', 'PC004', 'rent', '500000', '600000', 'upload/property/thambnail/1805002188644107.jpg', 'good office', '<!-- html code will not display by !! <!-- html code will not display by !! <p>good office</p>   -->\r\n<p>good office</p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>good office</p>   -->\r\n<p>good office</p>', '5', '5', '1', '1 marla', '3', 'https://www.youtube.com/embed/QLldfvqwd5Y?si=IR9vykeC1h-JtVoN', NULL, 'nae abadi jhal road', 'Sahiwal', '1', '5700', 'hussain shopping mall', '30.66331794005353', '73.11631364606241', '1', NULL, 2, '1', '2024-07-19 05:17:13', '2024-07-28 04:37:37'),
(12, '2', 'Hardwood Flows', 'Office', 'office', 'PC006', 'buy', '500000', '6000000', 'upload/property/thambnail/1805129258540609.jpg', 'aaa', '<!-- html code will not display by !! <p>aaa</p>   -->\r\n<p>aaa</p>', '5', '5', '1', '1 marla', '6', NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '4', '5700', 'hussain shopping mall', NULL, NULL, '1', NULL, 2, '1', '2024-07-20 14:56:57', '2024-07-28 04:37:18'),
(14, '1', 'Dishwasher', 'Cool_apartmentk', 'cool_apartmentk', 'PC008', 'buy', '500000', '6000000', 'upload/property/thambnail/1805130833942864.jpg', 'good', '<!-- html code will not display by !! <p>good</p>   -->\r\n<p>good</p>', '5', '5', '1', '1 marla', NULL, NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '3', '5700', 'hussain shopping mall', '30.663195659800436', '73.11624887485056', NULL, '1', 2, '1', '2024-07-20 15:21:57', '2024-07-28 04:36:56'),
(15, '7', 'Air Conditioning,Cleaning Service,Swimming Pool', 'arfa tower', 'arfa-tower', 'PC009', 'buy', '5000000', '6000000', 'upload/property/thambnail/1805185794838126.png', 'Good', '<!-- html code will not display by !! <p>Good</p>   -->\r\n<p>Good</p>', '5', '5', '1', '1 marla', '2', NULL, NULL, 'kalma chowk', 'lahore', '5', '5700', 'hussain shopping mall', NULL, NULL, '1', NULL, 2, '1', '2024-07-21 05:55:29', '2024-07-28 04:36:40'),
(16, '2', 'Hardwood Flows', 'Office', 'office', 'PC010', 'rent', '500000', '600000', 'upload/property/thambnail/1805185949799687.jpg', 'nice', '<!-- html code will not display by !! <p>nice</p>   -->\r\n<p>nice</p>', '5', NULL, NULL, NULL, NULL, NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '6', '5700', NULL, NULL, NULL, '1', NULL, 2, '0', '2024-07-21 05:57:58', '2024-12-05 04:02:26'),
(18, '7', '24/7 security', 'Nice Villa', 'nice-villa', 'PC011', 'rent', '5000000', '6000000', 'upload/property/thambnail/1805365196177735.jfif', 'good', '<!-- html code will not display by !! <!-- html code will not display by !! <p>good</p>   -->\r\n<p>good</p>\r\n<p>&nbsp;</p>', '5', '5', '1', '1 marla', '200', NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '1', '5700', 'hussain shopping mall', '30.663086', '73.115976', NULL, '1', 4, '1', '2024-07-23 05:26:59', '2024-12-05 04:02:13'),
(24, '1', 'Dishwasher', 'Officeiii', 'officeiii', 'PC014', 'rent', '150000', '600000', 'upload/property/thambnail/1810442907176019.jpg', 'jio', '<p>jio</p>', NULL, NULL, NULL, NULL, '200', NULL, 'upload/property/videos/1810442907294177.mp4', 'nae abadi jhal road', 'Sahiwal', '1', '5700', 'hussain shopping mall', '30.663086', '73.115976', NULL, NULL, NULL, '1', '2024-09-17 18:35:02', NULL),
(25, '1', 'Dishwasher', 'Officeiii', 'officeiii', 'PC015', 'rent', '500000', '600000', 'upload/property/thambnail/1810442962368032.jpg', 'jio', '<p>jio</p>', NULL, NULL, NULL, NULL, '200', NULL, 'upload/property/videos/1810442962431925.mp4', 'nae abadi jhal road', 'Sahiwal', '1', '5700', 'hussain shopping mall', '30.663086', '73.115976', NULL, NULL, NULL, '1', '2024-09-17 18:35:54', NULL),
(26, '1', 'Dishwasher', 'Office', 'office', 'PC016', 'rent', '500000', '600000', 'upload/property/thambnail/1810443223001308.jpg', NULL, NULL, '5', '5', NULL, NULL, '200', NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '1', '5700', NULL, '30.663086', '73.115976', NULL, NULL, NULL, '1', '2024-09-17 18:40:03', NULL),
(27, '1', 'Dishwasher', 'Office', 'office', 'PC017', 'rent', '500000', '600000', 'upload/property/thambnail/1810443243765794.jpg', NULL, NULL, '5', '5', NULL, NULL, '200', NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '1', '5700', NULL, '30.663086', '73.115976', NULL, NULL, NULL, '1', '2024-09-17 18:40:23', NULL),
(28, '1', 'Playground', 'hfd', 'hfd', 'PC018', 'rent', '500000', '600000', 'upload/property/thambnail/1817577058660559.jpg', NULL, '<!-- html code will not display by !! <!-- html code will not display by !!    -->\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !!    -->', NULL, NULL, NULL, NULL, '200', NULL, NULL, 'nae abadi jhal road', 'Sahiwal', '1', '5700', NULL, '30.663086', '73.115976', NULL, NULL, NULL, '1', '2024-09-18 02:54:04', '2024-12-05 00:29:39'),
(38, '1', 'Swimming Pool', 'Clifton Heights Apartment', 'clifton-heights-apartment', 'PC019', 'rent', '10000', '70000000', 'upload/property/thambnail/1817622018358728.jpg', 'Modern 2-bedroom apartment with a stunning sea view.', '<!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</p>   -->\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;a</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</span></p>\r\n<p>--&gt;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;a</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This stylish apartment in the heart of Clifton offers 2 spacious bedrooms, a contemporary kitchen, and a balcony overlooking the sea. Ideal for families or professionals looking for luxury living close to all amenities.</span></p>', '3', '4', '1', '1 marla', '4', NULL, NULL, '123 Sea View Road, Clifton, Karachi, Sindh', 'Karachi', '6', NULL, NULL, '24.8017', '67.0257', NULL, NULL, 10, '1', '2024-12-05 17:23:55', '2024-12-06 05:41:43'),
(39, '1', '24/7 security,Basketball Court', 'Hyderabad Serenity Villa', 'hyderabad-serenity-villa', 'PC020', 'rent', '1990', '90000', 'upload/property/thambnail/1817622329105492.jpg', 'Spacious 4-bedroom villa with a private garden.', '<!-- html code will not display by !! <!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   -->\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p>--&gt;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   -->\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p>--&gt;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">A beautifully designed villa in the serene neighborhood of Qasimabad, featuring 4 bedrooms, a large living area, a private garden, and ample parking space. Perfect for families seeking comfort and privacy.</span></p>', '3', '5', '1', '100', '2', NULL, NULL, '45 Riverside Lane, Qasimabad, Hyderabad, Sindh', 'Hyderabad', '6', NULL, NULL, '25.39689', '68.37718', NULL, NULL, 10, '1', '2024-12-05 17:28:52', '2024-12-06 05:40:45'),
(40, '1', 'Swimming Pool,Gym', 'Sukkur Business Suites', 'sukkur-business-suites', 'PC021', 'buy', '10000', '111000', 'upload/property/thambnail/1817622607154627.jpg', 'Fully furnished office space in Sukkur’s prime business district.', '<!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</p>   -->\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</span></p>\r\n<p>--&gt;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">--&gt;</span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <p>This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</p>   --></span></p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">This professional office suite offers a ready-to-move-in solution with modern furnishings, high-speed internet, and meeting room facilities. Ideal for startups and established businesses.</span></p>', '3', '4', '1', '2', '5', NULL, NULL, '67 Mall Road, Sukkur Cantt, Sindh', 'Sukkur Cantt', '6', NULL, NULL, '27.7032', '68.8589', NULL, NULL, 10, '1', '2024-12-05 17:33:17', '2024-12-06 05:39:27'),
(41, '8', 'Parking,Playground,24/7 security,Swimming Pool', 'Larkana Central Bungalow', 'larkana-central-bungalow', 'PC022', 'buy', '20980', '340000', 'upload/property/thambnail/1817622980970730.jpg', 'Classic 3-bedroom bungalow with a spacious lawn.', '<!-- html code will not display by !! <!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>Situated in the heart of Larkana, this bungalow combines traditional charm with modern comforts. It features 3 bedrooms, a large dining area, a spacious lawn, and easy access to local markets and schools.</p>   -->\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">Situated in the heart of Larkana, this bungalow combines traditional charm with modern comforts. It features 3 bedrooms, a large dining area, a spacious lawn, and easy access to local markets and schools.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\"><!-- html code will not display by !! <!-- html code will not display by !! <p>Situated in the heart of Larkana, this bungalow combines traditional charm with modern comforts. It features 3 bedrooms, a large dining area, a spacious lawn, and easy access to local markets and schools.</p>   -->\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: rgb(255, 255, 255);\">Situated in the heart of Larkana, this bungalow combines traditional charm with modern comforts. It features 3 bedrooms, a large dining area, a spacious lawn, and easy access to local markets and schools.</span></p>', '6', '5', '1', '100', '200', NULL, NULL, '89 Civic Center, Larkana City, Sindh', 'Larkana', '6', NULL, NULL, '27.55898', '68.21204', NULL, NULL, 10, '1', '2024-12-05 17:39:13', '2024-12-06 05:35:53'),
(42, '1', '24/7 security,Swimming Pool,Gym,Floor Level', 'Mirpurkhas Pearl Apartment', 'mirpurkhas-pearl-apartment', 'PC023', 'rent', '10000', '70000000', 'upload/property/thambnail/1817623431004954.jpg', 'Cozy 2-bedroom apartment in a peaceful neighborhood', '<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">This 2-bedroom apartment is located in the tranquil area of Satellite Town. It offers a modern kitchen, bright interiors, and is perfect for small families or couples. Proximity to parks and shops adds to its appeal.</span></p>', '7', '7', '2', '100', '2', NULL, NULL, '12 Jasmine Avenue, Satellite Town, Mirpurkhas, Sindh', 'Mirpurkhas', '6', NULL, NULL, '25.5110', '69.0179', NULL, NULL, 4, '1', '2024-12-05 17:46:23', '2024-12-06 05:36:34'),
(43, '4', 'Playground,24/7 security,Maintenance Staff', 'Badin Modern Duplex', 'badin-modern-duplex', 'PC024', 'rent', '30000', '3000000000000000', 'upload/property/thambnail/1817623977551347.jpg', 'Contemporary 3-bedroom duplex with private parking.', '<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It’s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>   -->\r\n<p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It&rsquo;s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It’s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>   -->\r\n<p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It&rsquo;s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It’s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>   -->\r\n<p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It&rsquo;s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It’s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>   -->\r\n<p><span style=\"color: rgb(0, 0, 0); background-color: rgb(0, 0, 0);\">This duplex offers a modern layout with 3 spacious bedrooms, a well-equipped kitchen, and a private parking area. It&rsquo;s located in a quiet residential area, perfect for families seeking peace and comfort.</span></p>', '3', '2', NULL, NULL, NULL, NULL, NULL, '78 Sunset Street, Badin Town, Sindh', 'Karachi', '6', NULL, NULL, '24.6605', '68.7155', NULL, NULL, 4, '1', '2024-12-05 17:55:04', '2024-12-06 05:37:59'),
(44, '7', 'Swimming Pool,Maintenance Staff', 'Lahore Elite Residency', 'lahore-elite-residency', 'PC025', 'rent', '30000', '70000000', 'upload/property/thambnail/1817624527661597.jpg', 'Luxurious 3-bedroom apartment in the heart of Lahore.', '<!-- html code will not display by !! <!-- html code will not display by !! <p>This premium apartment offers 3 spacious bedrooms, a state-of-the-art kitchen, and modern amenities in Gulberg. Ideal for professionals or families looking for convenience and a high-end lifestyle.</p>   -->\r\n<p>This premium apartment offers 3 spacious bedrooms, a state-of-the-art kitchen, and modern amenities in Gulberg. Ideal for professionals or families looking for convenience and a high-end lifestyle.</p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This premium apartment offers 3 spacious bedrooms, a state-of-the-art kitchen, and modern amenities in Gulberg. Ideal for professionals or families looking for convenience and a high-end lifestyle.</p>   -->\r\n<p>This premium apartment offers 3 spacious bedrooms, a state-of-the-art kitchen, and modern amenities in Gulberg. Ideal for professionals or families looking for convenience and a high-end lifestyle.</p>', '5', '5', '1', '3', '3', NULL, NULL, '101 Gulberg Avenue, Lahore, Punjab', 'Lahore', '1', NULL, NULL, '31.5174', '74.3444', NULL, NULL, 4, '1', '2024-12-05 18:03:48', '2024-12-06 05:32:24'),
(45, '8', 'Swimming Pool,Gym,Floor Level', 'Lahore Royal Enclave', 'lahore-royal-enclave', 'PC026', 'buy', '40000', '400000', 'upload/property/thambnail/1817624865114256.jpg', 'Premium 5-bedroom villa in the heart of Lahore', '<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>   -->\r\n<p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>   -->\r\n<p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>   -->\r\n<p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>   -->\r\n<p>This luxurious villa boasts 5 bedrooms, a state-of-the-art kitchen, a private swimming pool, and a lush garden. Located in Gulberg, it offers unparalleled comfort and proximity to elite amenities. Ideal for those seeking elegance and exclusivity.</p>', '4', '4', '1', NULL, '2', NULL, NULL, '25 Mall Road, Gulberg, Lahore, Punjab', 'Lahore', '1', NULL, NULL, '31.5272', '74.3399', NULL, NULL, 4, '1', '2024-12-05 18:09:10', '2024-12-06 05:30:09'),
(46, '8', '24/7 security,Swimming Pool', 'Jhelum Urban Apartment', 'jhelum-urban-apartment', 'PC027', 'rent', '90000', '900000', 'upload/property/thambnail/1817625453474879.jpg', 'Compact 1-bedroom apartment in a central location.', '<!-- html code will not display by !! <!-- html code will not display by !! <!-- html code will not display by !! <p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>   -->\r\n<p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>\r\n<!-- html code will not display by !! <p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>   -->\r\n<p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>\r\n<p>--&gt;</p>\r\n<!-- html code will not display by !! <!-- html code will not display by !! <p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>   -->\r\n<p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>\r\n<!-- html code will not display by !! <p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>   -->\r\n<p>Perfect for professionals or students, this apartment offers a cozy bedroom, a modern kitchenette, and easy access to public transport and shopping areas.</p>', '5', '5', '1', NULL, NULL, NULL, NULL, '33 City Center Road, Jhelum, Punjab', 'Jhelum', '1', NULL, NULL, '32.93448', '73.73102', NULL, NULL, 4, '1', '2024-12-05 18:18:31', '2024-12-06 05:26:12'),
(47, '7', 'Swimming Pool', 'Rosewood Residency', 'rosewood-residency', 'PC028', 'rent', '50000', '5000000', 'upload/property/thambnail/1817634226878981.jpg', 'Great and Perfect', '<p><span style=\"color: rgb(255, 255, 255);\">Great and Perfect </span></p>', '3', '3', NULL, NULL, '2', NULL, NULL, '45 Ferozepur Road, Lahore', 'Lahore', '1', NULL, NULL, '31.582045', '74.329376', NULL, NULL, 4, '1', '2024-12-05 20:37:58', NULL),
(48, '8', '24/7 security,Swimming Pool', 'Sapphire Villas', 'sapphire-villas', 'PC029', 'buy', '20000', '200000', 'upload/property/thambnail/1817668918840379.jpg', 'feel spacious and functional', '<p><span style=\"color: rgb(255, 255, 255);\">feel spacious and functional.</span></p>', '2', '3', '1', NULL, '3', NULL, NULL, 'Buy	18 Model Town, Lahore', 'Lahore', '1', NULL, NULL, '31.6347', '74.3520', NULL, NULL, 6, '1', '2024-12-06 05:49:23', NULL),
(49, '1', '24/7 security,Swimming Pool', 'Pearl Gardens', 'pearl-gardens', 'PC030', 'rent', '30000', '3000000', 'upload/property/thambnail/1817669185485586.jpg', 'Great', '<p><span style=\"color: rgb(255, 255, 255);\">Great</span></p>', '5', '5', '2', NULL, NULL, NULL, NULL, 'Jinnah Colony, Faisalabad', 'Faisalabad', '1', NULL, NULL, '31.4187', '73.0791', NULL, NULL, 6, '1', '2024-12-06 05:53:37', NULL),
(50, '7', 'Playground,24/7 security,Swimming Pool', 'Oakwood Heights', 'oakwood-heights', 'PC031', 'buy', '30000', '4000000', 'upload/property/thambnail/1817669531216227.jpg', 'Great', '<!-- html code will not display by !! <p><span style=\"color: rgb(255, 255, 255);\">Great</span></p>   -->\r\n<p><span style=\"color: rgb(255, 255, 255);\">Great</span></p>', '3', '3', '1', NULL, '3', NULL, NULL, 'Buy	Cantt Area, Sialkot', 'Sialkot', '1', NULL, NULL, '32.4945', '74.5217', NULL, NULL, 6, '1', '2024-12-06 05:59:07', '2024-12-06 05:59:33'),
(51, '3', 'Playground', 'villa', 'villa', 'PC032', 'buy', '100000000', '101000000', 'upload/property/thambnail/1819691894561404.jpg', 'good', '<p>good</p>', '5', '5', NULL, NULL, NULL, NULL, NULL, 'kalma chowk lahore', 'lahore', '1', NULL, NULL, '30.663086', '73.115976', '1', NULL, 38, '0', '2024-12-28 08:43:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `propertysearches`
--

CREATE TABLE IF NOT EXISTS `propertysearches` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `property_id` varchar(255) DEFAULT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `property_status` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `ptype_id` varchar(255) DEFAULT NULL,
  `lowest_price` varchar(255) DEFAULT NULL,
  `max_price` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `bedrooms` int(11) DEFAULT NULL,
  `bathrooms` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=205 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `propertysearches`
--

INSERT INTO `propertysearches` (`id`, `property_id`, `user_id`, `ip_address`, `city`, `property_status`, `address`, `ptype_id`, `lowest_price`, `max_price`, `state`, `bedrooms`, `bathrooms`, `created_at`, `updated_at`) VALUES
(1, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:10:11', '2024-11-29 04:10:11'),
(2, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:13:25', '2024-11-29 04:13:25'),
(3, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:13:43', '2024-11-29 04:13:43'),
(4, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:13:54', '2024-11-29 04:13:54'),
(5, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:14:03', '2024-11-29 04:14:03'),
(6, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:14:50', '2024-11-29 04:14:50'),
(7, NULL, '3', '127.0.0.1', 'lahore', NULL, NULL, '2', NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:15:01', '2024-11-29 04:15:01'),
(8, NULL, NULL, '127.0.0.1', 'Sahiwal', NULL, NULL, '1', NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:26:35', '2024-11-29 04:26:35'),
(9, NULL, NULL, '127.0.0.1', 'Sahiwal', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-11-29 04:27:53', '2024-11-29 04:27:53'),
(163, NULL, NULL, '127.0.0.1', 'Sahiwal', 'rent', NULL, '1', '500000', NULL, NULL, NULL, NULL, '2024-12-29 01:40:44', '2024-12-29 01:40:44'),
(164, NULL, NULL, '127.0.0.1', 'faisalabad', 'buy', NULL, '1', NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:42:20', '2024-12-29 01:42:20'),
(165, NULL, NULL, '127.0.0.1', 'faisalabad', 'rent', NULL, '1', NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:43:44', '2024-12-29 01:43:44'),
(166, NULL, NULL, '127.0.0.1', NULL, NULL, 'nae abadi jhal road', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:45:11', '2024-12-29 01:45:11'),
(167, NULL, NULL, '127.0.0.1', 'lahore', NULL, 'DHA Phase 6 - Block', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:47:28', '2024-12-29 01:47:28'),
(168, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:47:44', '2024-12-29 01:47:44'),
(169, NULL, NULL, '127.0.0.1', 'lahore', NULL, 'DHA Phase 6 - Block', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:47:57', '2024-12-29 01:47:57'),
(170, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:48:27', '2024-12-29 01:48:27'),
(171, NULL, NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K, Lahore', '3', NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:48:51', '2024-12-29 01:48:51'),
(172, NULL, NULL, '127.0.0.1', 'lahore', 'buy', NULL, '3', NULL, NULL, '1', NULL, NULL, '2024-12-29 01:49:33', '2024-12-29 01:49:33'),
(173, NULL, NULL, '127.0.0.1', NULL, NULL, 'kalma chowk', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:53:40', '2024-12-29 01:53:40'),
(174, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:53:58', '2024-12-29 01:53:58'),
(175, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:55:59', '2024-12-29 01:55:59'),
(176, NULL, NULL, '127.0.0.1', NULL, 'buy', 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:56:15', '2024-12-29 01:56:15'),
(177, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:59:20', '2024-12-29 01:59:20'),
(178, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 01:59:29', '2024-12-29 01:59:29'),
(179, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:00:02', '2024-12-29 02:00:02'),
(180, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:00:40', '2024-12-29 02:00:40'),
(181, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:01:02', '2024-12-29 02:01:02'),
(182, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:01:10', '2024-12-29 02:01:10'),
(183, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:01:38', '2024-12-29 02:01:38'),
(184, NULL, NULL, '127.0.0.1', 'lahore', NULL, 'royal', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:02:19', '2024-12-29 02:02:19'),
(185, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 02:04:25', '2024-12-29 02:04:25'),
(186, NULL, NULL, '127.0.0.1', NULL, 'rent', NULL, '1', NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:39:26', '2024-12-29 03:39:26'),
(187, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6 - Block K, Lahore', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:45:42', '2024-12-29 03:45:42'),
(188, NULL, NULL, '127.0.0.1', NULL, NULL, 'DHA Phase 6', NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:45:50', '2024-12-29 03:45:50'),
(189, NULL, NULL, '127.0.0.1', 'lahore', 'rent', 'DHA Phase 6', '3', NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:46:29', '2024-12-29 03:46:29'),
(190, NULL, NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6', '3', NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:46:55', '2024-12-29 03:46:55'),
(191, NULL, NULL, '127.0.0.1', 'Hyderabad', 'buy', NULL, '1', NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:56:04', '2024-12-29 03:56:04'),
(192, NULL, NULL, '127.0.0.1', 'Hyderabad', 'rent', NULL, '1', NULL, NULL, NULL, NULL, NULL, '2024-12-29 03:56:21', '2024-12-29 03:56:21'),
(193, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 04:26:33', '2024-12-29 04:26:33'),
(194, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 04:26:47', '2024-12-29 04:26:47'),
(195, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 04:26:52', '2024-12-29 04:26:52'),
(196, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 04:27:01', '2024-12-29 04:27:01'),
(197, NULL, NULL, '127.0.0.1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2024-12-29 04:27:07', '2024-12-29 04:27:07'),
(198, NULL, NULL, '127.0.0.1', 'Sahiwal', 'buy', NULL, '1', NULL, NULL, '1', NULL, NULL, '2025-01-14 12:07:22', '2025-01-14 12:07:22'),
(199, NULL, NULL, '127.0.0.1', 'Sahiwal', 'buy', NULL, '1', NULL, NULL, '1', NULL, NULL, '2025-01-14 12:07:42', '2025-01-14 12:07:42'),
(200, NULL, NULL, '127.0.0.1', 'Sahiwal', 'rent', NULL, '1', NULL, NULL, NULL, NULL, NULL, '2025-01-14 12:07:57', '2025-01-14 12:07:57'),
(201, NULL, NULL, '127.0.0.1', 'lahore', 'buy', NULL, '1', NULL, NULL, '1', NULL, NULL, '2025-01-14 12:08:16', '2025-01-14 12:08:16'),
(202, NULL, NULL, '127.0.0.1', NULL, 'buy', NULL, NULL, NULL, NULL, '1', NULL, NULL, '2025-01-14 12:08:28', '2025-01-14 12:08:28'),
(203, NULL, '3', '127.0.0.1', 'l', 'buy', NULL, NULL, NULL, NULL, '1', NULL, NULL, '2025-01-15 11:55:21', '2025-01-15 11:55:21'),
(204, NULL, '3', '127.0.0.1', NULL, NULL, 'kalma chowk', NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-15 11:55:39', '2025-01-15 11:55:39');

-- --------------------------------------------------------

--
-- Table structure for table `property_messages`
--

CREATE TABLE IF NOT EXISTS `property_messages` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `agent_id` varchar(255) DEFAULT NULL,
  `property_id` int(11) DEFAULT NULL,
  `msg_name` varchar(255) DEFAULT NULL,
  `msg_email` varchar(255) DEFAULT NULL,
  `msg_phone` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_messages`
--

INSERT INTO `property_messages` (`id`, `user_id`, `agent_id`, `property_id`, `msg_name`, `msg_email`, `msg_phone`, `message`, `created_at`, `updated_at`) VALUES
(2, 3, '2', 10, 'User', 'user@gmail.com', '03166715015', 'Nice property', '2024-07-25 06:43:34', NULL),
(3, 9, '2', 10, 'hamza', 'hamza@gmail.com', NULL, 'i want to buy this property', '2024-07-26 04:56:17', NULL),
(4, 2, NULL, 5, 'Agent', 'agent@gmail.com', '03166715015', 'óó', '2024-08-21 12:11:38', NULL),
(5, 2, '2', 10, 'Agent', 'agent@gmail.com', '03166715015', 'hi', '2024-11-24 16:17:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `property_types`
--

CREATE TABLE IF NOT EXISTS `property_types` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type_name` varchar(255) NOT NULL,
  `type_icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_types`
--

INSERT INTO `property_types` (`id`, `type_name`, `type_icon`, `created_at`, `updated_at`) VALUES
(1, 'Apartment', 'icon-1', NULL, NULL),
(2, 'Office', 'icon-2', NULL, '2024-07-14 03:36:05'),
(3, 'Floor', 'icon-3', NULL, '2024-07-14 03:35:59'),
(4, 'Duplex', 'icon-4', NULL, '2024-07-14 03:35:50'),
(7, 'Building', 'icon-5', NULL, NULL),
(8, 'Warehouse', 'icon-6', NULL, '2024-07-14 03:35:38');

-- --------------------------------------------------------

--
-- Table structure for table `property_views`
--

CREATE TABLE IF NOT EXISTS `property_views` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `property_id` varchar(255) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `property_status` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `ptype_id` varchar(255) NOT NULL,
  `lowest_price` varchar(255) DEFAULT NULL,
  `max_price` varchar(255) DEFAULT NULL,
  `state` varchar(255) NOT NULL,
  `bedrooms` int(11) DEFAULT NULL,
  `bathrooms` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=513 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_views`
--

INSERT INTO `property_views` (`id`, `property_id`, `user_id`, `ip_address`, `city`, `property_status`, `address`, `ptype_id`, `lowest_price`, `max_price`, `state`, `bedrooms`, `bathrooms`, `created_at`, `updated_at`) VALUES
(1, '14', NULL, '127.0.0.1', 'Sahiwal', 'buy', NULL, '1', '500000', '6000000', '3', 5, 5, '2024-11-29 03:03:34', '2024-11-29 03:03:34'),
(2, '14', '3', '127.0.0.1', 'Sahiwal', 'buy', NULL, '1', '500000', '6000000', '3', 5, 5, '2024-11-29 03:04:33', '2024-11-29 03:04:33'),
(4, '12', '3', '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '2', '500000', '6000000', '4', 5, 5, '2024-11-29 03:50:34', '2024-11-29 03:50:34'),
(5, '15', '3', '127.0.0.1', 'lahore', 'buy', 'kalma chowk', '7', '5000000', '6000000', '5', 5, 5, '2024-11-29 04:20:16', '2024-11-29 04:20:16'),
(6, '24', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '150000', '600000', '1', NULL, NULL, '2024-11-29 05:21:57', '2024-11-29 05:21:57'),
(7, '5', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-11-29 09:22:45', '2024-11-29 09:22:45'),
(8, '16', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '2', '500000', '600000', '6', 5, NULL, '2024-11-29 09:24:02', '2024-11-29 09:24:02'),
(9, '5', '3', '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-11-29 09:59:08', '2024-11-29 09:59:08'),
(471, '6', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 01:39:38', '2024-12-29 01:39:38'),
(472, '28', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', NULL, NULL, '2024-12-29 01:40:56', '2024-12-29 01:40:56'),
(473, '49', NULL, '127.0.0.1', 'Faisalabad', 'rent', 'Jinnah Colony, Faisalabad', '1', '30000', '3000000', '1', 5, 5, '2024-12-29 01:41:39', '2024-12-29 01:41:39'),
(474, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K, Lahore', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 01:45:33', '2024-12-29 01:45:33'),
(475, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K, Lahore', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 01:46:26', '2024-12-29 01:46:26'),
(476, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 02:08:35', '2024-12-29 02:08:35'),
(477, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 02:08:36', '2024-12-29 02:08:36'),
(478, '5', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 02:40:47', '2024-12-29 02:40:47'),
(479, '42', NULL, '127.0.0.1', 'Mirpurkhas', 'rent', '12 Jasmine Avenue, Satellite Town, Mirpurkhas, Sindh', '1', '10000', '70000000', '6', 7, 7, '2024-12-29 02:40:56', '2024-12-29 02:40:56'),
(480, '39', NULL, '127.0.0.1', 'Hyderabad', 'rent', '45 Riverside Lane, Qasimabad, Hyderabad, Sindh', '1', '1990', '90000', '6', 3, 5, '2024-12-29 02:41:04', '2024-12-29 02:41:04'),
(481, '6', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 03:39:00', '2024-12-29 03:39:00'),
(482, '6', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 03:39:32', '2024-12-29 03:39:32'),
(483, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 03:47:00', '2024-12-29 03:47:00'),
(484, '39', NULL, '127.0.0.1', 'Hyderabad', 'rent', '45 Riverside Lane, Qasimabad, Hyderabad, Sindh', '1', '1990', '90000', '6', 3, 5, '2024-12-29 03:55:04', '2024-12-29 03:55:04'),
(485, '39', NULL, '127.0.0.1', 'Hyderabad', 'rent', '45 Riverside Lane, Qasimabad, Hyderabad, Sindh', '1', '1990', '90000', '6', 3, 5, '2024-12-29 03:56:26', '2024-12-29 03:56:26'),
(486, '49', NULL, '127.0.0.1', 'Faisalabad', 'rent', 'Jinnah Colony, Faisalabad', '1', '30000', '3000000', '1', 5, 5, '2024-12-29 04:01:07', '2024-12-29 04:01:07'),
(487, '5', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:01:33', '2024-12-29 04:01:33'),
(488, '5', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:01:49', '2024-12-29 04:01:49'),
(489, '47', NULL, '127.0.0.1', 'Lahore', 'rent', '45 Ferozepur Road, Lahore', '7', '50000', '5000000', '1', 3, 3, '2024-12-29 04:05:16', '2024-12-29 04:05:16'),
(490, '46', NULL, '127.0.0.1', 'Jhelum', 'rent', '33 City Center Road, Jhelum, Punjab', '8', '90000', '900000', '1', 5, 5, '2024-12-29 04:05:33', '2024-12-29 04:05:33'),
(491, '6', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:08:23', '2024-12-29 04:08:23'),
(492, '6', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:08:58', '2024-12-29 04:08:58'),
(493, '40', NULL, '127.0.0.1', 'Sukkur Cantt', 'buy', '67 Mall Road, Sukkur Cantt, Sindh', '1', '10000', '111000', '6', 3, 4, '2024-12-29 04:09:09', '2024-12-29 04:09:09'),
(494, '6', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:09:48', '2024-12-29 04:09:48'),
(495, '10', NULL, '127.0.0.1', 'Sahiwal', 'rent', 'nae abadi jhal road', '2', '500000', '600000', '1', 5, 5, '2024-12-29 04:11:01', '2024-12-29 04:11:01'),
(496, '50', NULL, '127.0.0.1', 'Sialkot', 'buy', 'Buy	Cantt Area, Sialkot', '7', '30000', '4000000', '1', 3, 3, '2024-12-29 04:13:14', '2024-12-29 04:13:14'),
(497, '5', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:13:49', '2024-12-29 04:13:49'),
(498, '14', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '6000000', '3', 5, 5, '2024-12-29 04:19:06', '2024-12-29 04:19:06'),
(499, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 04:19:51', '2024-12-29 04:19:51'),
(500, '5', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '1', '500000', '600000', '1', 5, 5, '2024-12-29 04:20:24', '2024-12-29 04:20:24'),
(501, '41', NULL, '127.0.0.1', 'Larkana', 'buy', '89 Civic Center, Larkana City, Sindh', '8', '20980', '340000', '6', 6, 5, '2024-12-29 04:27:12', '2024-12-29 04:27:12'),
(502, '51', '3', '127.0.0.1', 'lahore', 'buy', 'kalma chowk lahore', '3', '100000000', '101000000', '1', 5, 5, '2024-12-29 05:00:26', '2024-12-29 05:00:26'),
(503, '22', '3', '127.0.0.1', 'lahore', 'rent', 'kalma chowk', '2', '10000', '60000', '2', 5, 5, '2024-12-29 05:24:28', '2024-12-29 05:24:28'),
(504, '50', '39', '127.0.0.1', 'Sialkot', 'buy', 'Buy	Cantt Area, Sialkot', '7', '30000', '4000000', '1', 3, 3, '2024-12-29 09:50:41', '2024-12-29 09:50:41'),
(505, '52', '39', '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2024-12-29 09:51:25', '2024-12-29 09:51:25'),
(506, '50', NULL, '127.0.0.1', 'Sialkot', 'buy', 'Buy	Cantt Area, Sialkot', '7', '30000', '4000000', '1', 3, 3, '2024-12-29 12:30:58', '2024-12-29 12:30:58'),
(507, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2025-01-14 11:52:32', '2025-01-14 11:52:32'),
(508, '52', NULL, '127.0.0.1', 'lahore', 'buy', 'DHA Phase 6 - Block K', '3', '15600000', '15660000', '1', 3, 3, '2025-01-14 11:52:33', '2025-01-14 11:52:33'),
(509, '51', NULL, '127.0.0.1', 'lahore', 'buy', 'kalma chowk lahore', '3', '100000000', '101000000', '1', 5, 5, '2025-01-14 11:52:33', '2025-01-14 11:52:33'),
(510, '50', NULL, '127.0.0.1', 'Sialkot', 'buy', 'Buy	Cantt Area, Sialkot', '7', '30000', '4000000', '1', 3, 3, '2025-01-14 11:58:23', '2025-01-14 11:58:23'),
(511, '12', NULL, '127.0.0.1', 'Sahiwal', 'buy', 'nae abadi jhal road', '2', '500000', '6000000', '4', 5, 5, '2025-01-14 12:01:59', '2025-01-14 12:01:59'),
(512, '46', '3', '127.0.0.1', 'Jhelum', 'rent', '33 City Center Road, Jhelum, Punjab', '8', '90000', '900000', '1', 5, 5, '2025-01-15 11:56:00', '2025-01-15 11:56:00');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'SuperAdmin', 'web', '2024-08-06 04:27:27', '2024-08-06 04:27:27'),
(8, 'Admin', 'web', '2024-08-06 08:13:45', '2024-08-06 08:13:45'),
(10, 'Manager', 'web', '2024-08-08 12:38:34', '2024-08-08 12:38:34');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(259, 1),
(259, 10),
(316, 1),
(316, 10),
(317, 1),
(318, 1),
(319, 1),
(320, 1),
(321, 1),
(322, 1),
(323, 1),
(324, 1),
(325, 1),
(325, 10),
(326, 1),
(326, 10),
(327, 1),
(327, 10),
(328, 1),
(328, 10),
(329, 1),
(329, 10),
(330, 1),
(330, 10),
(331, 1),
(331, 10),
(332, 1),
(332, 10),
(333, 1),
(333, 10),
(334, 1),
(334, 10),
(335, 1),
(336, 1),
(337, 1),
(338, 1),
(338, 10),
(339, 1),
(339, 10),
(340, 1),
(340, 10),
(341, 1),
(341, 10),
(342, 1),
(342, 10),
(343, 1),
(343, 10),
(344, 1),
(344, 10),
(345, 1),
(345, 8),
(345, 10),
(346, 1),
(346, 10),
(347, 1),
(347, 10),
(348, 1),
(348, 10),
(349, 1),
(349, 10),
(350, 1),
(355, 1),
(355, 10),
(360, 1),
(360, 10),
(362, 1),
(363, 1),
(372, 1),
(373, 1);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE IF NOT EXISTS `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `property_id` int(11) DEFAULT NULL,
  `agent_id` varchar(255) DEFAULT NULL,
  `tour_date` varchar(255) DEFAULT NULL,
  `tour_time` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `user_id`, `property_id`, `agent_id`, `tour_date`, `tour_time`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 6, '4', '08/03/2024', '12 am', 'i will tour inshallah', '0', '2024-08-02 05:00:48', NULL),
(3, 3, 5, NULL, '08/03/2024', '12 pm', 'í', '0', '2024-08-02 14:32:49', NULL),
(6, 34, 5, NULL, '09/21/2024', '9pm', 'Hllo', '0', '2024-12-05 11:17:03', NULL),
(8, 3, 12, '2', '12/09/2024', '9pm', 'Heelo', '1', '2024-12-06 04:20:14', '2024-12-06 04:20:48'),
(9, 34, 10, '2', '12/29/2024', '9pm', 'h3llo', '1', '2024-12-06 04:22:32', '2024-12-06 04:22:40');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `logo` varchar(255) DEFAULT NULL,
  `support_phone` varchar(255) DEFAULT NULL,
  `company_address` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `copyright` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `logo`, `support_phone`, `company_address`, `email`, `facebook`, `twitter`, `copyright`, `banner`, `created_at`, `updated_at`) VALUES
(1, 'upload/logo/1817448664515530.png', '0316 6715015', 'Nae Abadi Jhal Road, Sahiwal', 'zainrock41@gmail.com', NULL, NULL, 'All right reserved  by PropertyBailiffs', 'upload/banner/1817301721027555.jpg', NULL, '2024-12-03 14:28:33');

-- --------------------------------------------------------

--
-- Table structure for table `smtp_settings`
--

CREATE TABLE IF NOT EXISTS `smtp_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `mailer` varchar(255) DEFAULT NULL,
  `host` varchar(255) DEFAULT NULL,
  `post` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `encryption` varchar(255) DEFAULT NULL,
  `from_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `smtp_settings`
--

INSERT INTO `smtp_settings` (`id`, `mailer`, `host`, `post`, `username`, `password`, `encryption`, `from_address`, `created_at`, `updated_at`) VALUES
(1, 'smtp', 'live.smtp.mailtrap.io', '587', 'api', 'da77394653611bea917ae8fccc4b5cae', 'STARTTLS', 'info@propertybailiffs.store', NULL, '2024-11-27 01:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE IF NOT EXISTS `states` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `state_name` varchar(255) NOT NULL,
  `state_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `state_name`, `state_image`, `created_at`, `updated_at`) VALUES
(1, 'Punjab', 'upload/state/1805814006674061.jfif', NULL, NULL),
(2, 'Gilgit–Baltistan', 'upload/state/1805813873807348.jfif', NULL, NULL),
(3, 'Balochistan', 'upload/state/1805813943681347.jfif', NULL, NULL),
(4, 'Kashmir', 'upload/state/1805814421950690.jfif', NULL, NULL),
(5, 'Khyber Pakhtunkhwa', 'upload/state/1806119002135625.jpg', NULL, NULL),
(6, 'Sindh', 'upload/state/1805813989075742.jfif', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE IF NOT EXISTS `subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `count` int(200) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `count`, `created_at`, `updated_at`) VALUES
(1, 'babag123@gmail.com', 1, '2024-08-10 13:04:38', '2024-08-10 13:04:38'),
(2, 'zainrock41@gmail.com', 2, '2024-08-10 13:05:14', '2024-08-10 13:05:14'),
(3, 'apple@gmail.com', 3, '2024-08-12 09:44:19', '2024-08-12 09:44:19');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `position`, `image`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Muhammad Zain', 'CEO', 'upload/testimonial/1805995138363348.jpeg', 'Our goal each day is to ensure that our residents’ needs are not only met but exceeded. To make that happen we are committed to providing an environment in which residents can enjoy.', NULL, NULL),
(2, 'Hamza malik', 'Manager', 'upload/testimonial/1805995475791227.jpg', 'Our goal each day is to ensure that our residents’ needs are not only met but exceeded. To make that happen we are committed to providing an environment in which residents can enjoy.', NULL, '2024-07-30 04:25:01'),
(4, 'Asad Naeem', 'Supervisor', 'upload/testimonial/1805995553852648.jpg', 'Our goal each day is to ensure that our residents’ needs are not only met but exceeded. To make that happen we are committed to providing an environment in which residents can enjoy.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','agent','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `credit` varchar(255) DEFAULT '0',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `photo`, `phone`, `address`, `role`, `status`, `credit`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'admin@gmail.com', NULL, '$2y$10$lq47/e3LZAwS1mX3IYUhk.JNosaGrFuv4O1Tocp4hEdVNHlrPs4j2', '202407011943mypic.jpeg', '017722', 'nae abadi jhal road', 'admin', 'active', '0', NULL, NULL, '2024-07-05 12:34:50'),
(2, 'Agent', 'agent', 'agent@gmail.com', NULL, '$2y$10$g0BT3bi2HWdqxuv/oGDcy.C6IFY7ke4BFJK9LVGJ1qMiiE828BaYW', '202407181623hero.jpg', '03166715015', NULL, 'agent', 'active', '45', NULL, NULL, '2024-12-29 07:55:42'),
(3, 'User', 'user', 'user@gmail.com', NULL, '$2y$10$clqyIis1ZGAhagzXdAg1K.nxdO56KJGcgt2tVVOUnaSme0ND5HwZq', '202407081811hero.jpg', '03166715015', 'nae abadi jhal road, sahiwal', 'user', 'active', '0', NULL, NULL, '2024-11-21 17:59:45'),
(4, 'Heidi O\'Conner', NULL, 'baumbach.josefina@example.org', '2024-06-30 13:33:24', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '202407181623agent1.webp', '(414) 280-8609', '84907 Juanita Lake\nHilbertland, NV 61173-3869', 'agent', 'active', '0', 'ua9sTQcMtL', '2024-06-30 13:33:25', '2024-07-22 04:49:55'),
(5, 'Hamza Malik', 'hamza123', 'hamza123@gmail.com', '2024-06-30 13:33:24', '$2y$10$g0BT3bi2HWdqxuv/oGDcy.C6IFY7ke4BFJK9LVGJ1qMiiE828BaYW', NULL, '1-361-870-2855', 'chichawatni', 'admin', 'active', '0', 'x5ppcGefZdjsW0md4TUneorKC0wi2iwmi4oAUnQ47ASNs4YItBwQI3GgRoo7', '2024-06-30 13:33:25', '2024-08-08 12:39:44'),
(6, 'Mr. Cruz Kuhic PhD', NULL, 'naomie94@example.com', '2024-06-30 13:33:24', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '202407181623agent3.webp', '1-539-293-5589', '52001 Robyn Ports\nRogelioland, IN 27106', 'agent', 'active', '0', 'yshJNh00gf', '2024-06-30 13:33:25', '2024-07-19 04:35:53'),
(7, 'Darwin Prosacco', NULL, 'dicki.cornell@example.org', '2024-06-30 13:33:24', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '202407181623agent4.webp', '1-765-835-0717', '255 Tabitha Ford Apt. 048\nJakobtown, TN 41765', 'agent', 'active', '0', 'd0qvmOczUK', '2024-06-30 13:33:25', '2024-07-22 04:56:16'),
(8, 'Ocie Walter', NULL, 'kunde.kayden@example.org', '2024-06-30 13:33:24', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '202407181623agent5.webp', '(661) 330-9541', '192 Francesca Forest\nFeilfort, CT 71956-8252', 'user', 'active', '0', 'KVjgitBYk4', '2024-06-30 13:33:25', '2024-06-30 13:33:25'),
(9, 'hamza', NULL, 'hamza@gmail.com', NULL, '$2y$10$clqyIis1ZGAhagzXdAg1K.nxdO56KJGcgt2tVVOUnaSme0ND5HwZq', NULL, NULL, NULL, 'user', 'active', '0', NULL, '2024-07-08 05:31:20', '2024-07-08 05:31:20'),
(10, 'Easystate', NULL, 'Easystate@gmail.com', NULL, '$2y$10$FHFbyMtqCZr03PEXMc7Yhu.xwV8ohEvL6pcJHCbB2nDNjH76Ho9.S', '202407181623agent2.webp', '0302 12123432', NULL, 'agent', 'active', '0', NULL, '2024-07-18 05:37:30', '2024-08-11 06:07:14'),
(11, 'all_haram', NULL, 'all_haram@gmail.com', NULL, '$2y$10$x0SS9tBp36.CPhpQ3aw/AOtXcbRRq0OJhu7XcsTgraosKI0xRcMQK', NULL, '03166715015', 'kalma chowk lahore', 'agent', '', '0', NULL, NULL, '2024-07-22 04:52:58'),
(21, 'Asad Naeem', 'asad123', 'Asad@gmail.com', NULL, '$2y$10$lq47/e3LZAwS1mX3IYUhk.JNosaGrFuv4O1Tocp4hEdVNHlrPs4j2', NULL, '03166715015', 'nae abadi jhal road', 'admin', 'active', '0', NULL, '2024-08-08 04:27:52', '2024-08-08 04:27:52'),
(27, 'Zain Rock', NULL, 'test10@gmail.com', NULL, '$2y$10$RVl0dYq706ko51cghzkfdOM6i..DwSlkDqdPl2fPJErvBfB7R4mSi', NULL, NULL, NULL, 'user', 'active', '0', NULL, '2024-11-30 14:00:34', '2024-11-30 14:00:34'),
(33, 'hamz1a', NULL, 'hamz1a@gmail.com', NULL, '$2y$10$YjJ43kpavsUuPXPE9n5Y8e3U6MhmavS2urFntO4IrvUHx8y3iyTDm', NULL, NULL, NULL, 'agent', '', '0', NULL, '2024-12-04 03:59:50', '2024-12-04 13:01:48'),
(34, 'arslanaziz', NULL, 'arslanaziz213@gmail.com', NULL, '$2y$10$u8jcQ3lTz.aHjZaCY4tSpOWSzNFAKt/4JWaeMutya.NJKhsDL0HyG', NULL, NULL, NULL, 'user', 'active', '0', NULL, '2024-12-05 11:07:43', '2024-12-05 11:07:43'),
(35, 'Ali', NULL, 'ali@gmail.com', NULL, '$2y$10$vWm3t/egqY2TZ9K1S0xg7.9Oq8/wf.0QvAgG8XeTZAPGabdqTq8Ty', NULL, NULL, NULL, 'user', 'active', '0', NULL, '2024-12-05 11:30:36', '2024-12-05 11:31:14'),
(36, 'Hamza Javed', 'Hamza Malik', 'hamzaccw02@gmail.com', NULL, '$2y$10$AZMRzW84G2sfbFjFKaqDGudKJypwlh.9f91pskf67MnegMqLaUNkG', NULL, '03154434499', 'Chichawatni', 'user', 'active', '0', NULL, '2024-12-05 12:48:36', '2024-12-05 13:55:55'),
(37, 'abc', NULL, 'abc@abc.com', NULL, '$2y$10$IHWqMB/riATJqhlFq20mAecYoBPdf9JrMeG3jiJwv.fLsWbMuJGSC', NULL, NULL, NULL, 'agent', 'active', '0', NULL, '2024-12-06 09:02:08', '2024-12-06 09:17:38'),
(38, 'opo', NULL, 'opo@gmail.com', NULL, '$2y$10$Z3hw6IIzWfT2NtivB9fDjOkq738LodgPnfH.iqQDv9kVXzT30sxS2', NULL, NULL, NULL, 'agent', 'active', '0', NULL, '2024-12-28 08:38:59', '2024-12-28 08:43:44');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE IF NOT EXISTS `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `property_id`, `created_at`, `updated_at`) VALUES
(3, 3, 22, '2024-11-29 11:58:17', NULL),
(4, 36, 28, '2024-12-05 13:57:13', NULL),
(5, 36, 27, '2024-12-05 13:57:15', NULL),
(6, 36, 26, '2024-12-05 13:57:17', NULL),
(7, 36, 25, '2024-12-05 13:57:18', NULL);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
