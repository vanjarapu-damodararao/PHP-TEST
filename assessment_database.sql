-- ============================================================
-- WordPress Assessment Database
-- Dummy data: users, categories, products, orders, settings
-- Based on schema from assesmentDB.sql
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: assessment (use your DB name when importing)
--

-- --------------------------------------------------------
-- Table structure for table `wp_options`
-- --------------------------------------------------------
CREATE TABLE `wp_options` (
  `option_id` bigint(20) UNSIGNED NOT NULL,
  `option_name` varchar(191) NOT NULL DEFAULT '',
  `option_value` longtext NOT NULL,
  `autoload` varchar(20) NOT NULL DEFAULT 'yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_options` (`option_id`, `option_name`, `option_value`, `autoload`) VALUES
(1, 'siteurl', 'http://localhost/assessment', 'on'),
(2, 'home', 'http://localhost/assessment', 'on'),
(3, 'blogname', 'Assessment Shop', 'on'),
(4, 'blogdescription', 'WordPress assessment store with dummy data', 'on'),
(5, 'users_can_register', '1', 'on'),
(6, 'admin_email', 'admin@example.com', 'on'),
(7, 'default_category', '1', 'on'),
(8, 'posts_per_page', '10', 'on'),
(9, 'permalink_structure', '/%postname%/', 'on'),
(10, 'template', 'twentytwentyfive', 'on'),
(11, 'stylesheet', 'twentytwentyfive', 'on'),
(12, 'woocommerce_currency', 'USD', 'on'),
(13, 'woocommerce_store_address', '123 Assessment St', 'on'),
(14, 'woocommerce_store_city', 'New York', 'on'),
(15, 'woocommerce_default_country', 'US:NY', 'on'),
(16, 'woocommerce_price_thousand_sep', ',', 'on'),
(17, 'woocommerce_price_decimal_sep', '.', 'on'),
(18, 'woocommerce_price_num_decimals', '2', 'on'),
(19, 'woocommerce_shop_page_id', '2', 'on'),
(20, 'woocommerce_cart_page_id', '3', 'on'),
(21, 'woocommerce_checkout_page_id', '4', 'on'),
(22, 'woocommerce_myaccount_page_id', '5', 'on');

-- --------------------------------------------------------
-- Table structure for table `wp_users`
-- --------------------------------------------------------
CREATE TABLE `wp_users` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `user_login` varchar(255) DEFAULT NULL,
  `user_pass` varchar(255) DEFAULT NULL,
  `user_nicename` varchar(255) DEFAULT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_url` varchar(255) DEFAULT NULL,
  `user_registered` datetime DEFAULT NULL,
  `user_activation_key` varchar(255) DEFAULT NULL,
  `user_status` varchar(255) DEFAULT NULL,
  `display_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_users` (`ID`, `user_login`, `user_pass`, `user_nicename`, `user_email`, `user_url`, `user_registered`, `user_activation_key`, `user_status`, `display_name`) VALUES
(1, 'admin', '$P$Bxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', 'admin', 'admin@example.com', '', '2025-01-01 00:00:00', '', '0', 'Admin'),
(2, 'john_customer', '$P$Bxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', 'John Doe', 'john@example.com', '', '2025-01-15 10:00:00', '', '0', 'John Doe'),
(3, 'jane_customer', '$P$Bxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', 'Jane Smith', 'jane@example.com', '', '2025-02-01 12:00:00', '', '0', 'Jane Smith'),
(4, 'bob_customer', '$P$Bxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx', 'Bob Wilson', 'bob@example.com', '', '2025-02-10 09:00:00', '', '0', 'Bob Wilson');

-- --------------------------------------------------------
-- Table structure for table `wp_usermeta`
-- --------------------------------------------------------
CREATE TABLE `wp_usermeta` (
  `umeta_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_usermeta` (`umeta_id`, `user_id`, `meta_key`, `meta_value`) VALUES
(1, 1, 'nickname', 'admin'),
(2, 1, 'first_name', 'Site'),
(3, 1, 'last_name', 'Admin'),
(4, 1, 'wp_capabilities', 'a:1:{s:13:\"administrator\";b:1;}'),
(5, 1, 'wp_user_level', '10'),
(6, 2, 'nickname', 'John Doe'),
(7, 2, 'first_name', 'John'),
(8, 2, 'last_name', 'Doe'),
(9, 2, 'wp_capabilities', 'a:1:{s:8:\"customer\";b:1;}'),
(10, 2, 'wp_user_level', '0'),
(11, 3, 'nickname', 'Jane Smith'),
(12, 3, 'first_name', 'Jane'),
(13, 3, 'last_name', 'Smith'),
(14, 3, 'wp_capabilities', 'a:2:{s:8:\"customer\";b:1;s:6:\"silver\";b:1;}'),
(15, 3, 'wp_user_level', '0'),
(16, 4, 'nickname', 'Bob Wilson'),
(17, 4, 'first_name', 'Bob'),
(18, 4, 'last_name', 'Wilson'),
(19, 4, 'wp_capabilities', 'a:2:{s:8:\"customer\";b:1;s:4:\"gold\";b:1;}'),
(20, 4, 'wp_user_level', '0');

-- --------------------------------------------------------
-- Table structure for table `wp_terms`
-- --------------------------------------------------------
CREATE TABLE `wp_terms` (
  `term_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL DEFAULT '',
  `slug` varchar(200) NOT NULL DEFAULT '',
  `term_group` bigint(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_terms` (`term_id`, `name`, `slug`, `term_group`) VALUES
(1, 'Uncategorized', 'uncategorized', 0),
(2, 'simple', 'simple', 0),
(3, 'variable', 'variable', 0),
(4, 'exclude-from-catalog', 'exclude-from-catalog', 0),
(5, 'featured', 'featured', 0),
(6, 'outofstock', 'outofstock', 0),
(7, 'Blazers', 'blazers', 0),
(8, 'T-Shirts', 't-shirts', 0),
(9, 'Jackets', 'jackets', 0),
(10, 'Accessories', 'accessories', 0),
(11, 'Blog', 'blog', 0);

-- --------------------------------------------------------
-- Table structure for table `wp_term_taxonomy`
-- --------------------------------------------------------
CREATE TABLE `wp_term_taxonomy` (
  `term_taxonomy_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `taxonomy` varchar(32) NOT NULL DEFAULT '',
  `description` longtext NOT NULL,
  `parent` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `count` bigint(20) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_term_taxonomy` (`term_taxonomy_id`, `term_id`, `taxonomy`, `description`, `parent`, `count`) VALUES
(1, 1, 'category', 'Default category', 0, 1),
(2, 2, 'product_type', '', 0, 0),
(3, 3, 'product_type', '', 0, 0),
(4, 4, 'product_visibility', '', 0, 0),
(5, 5, 'product_visibility', '', 0, 0),
(6, 6, 'product_visibility', '', 0, 0),
(7, 7, 'product_cat', 'Blazers category', 0, 2),
(8, 8, 'product_cat', 'T-Shirts category', 0, 3),
(9, 9, 'product_cat', 'Jackets category', 0, 1),
(10, 10, 'product_cat', 'Accessories category', 0, 1),
(11, 11, 'category', 'Blog category', 0, 0);

-- --------------------------------------------------------
-- Table structure for table `wp_term_relationships`
-- --------------------------------------------------------
CREATE TABLE `wp_term_relationships` (
  `object_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `term_taxonomy_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `term_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`) VALUES
(1, 1, 0),
(6, 2, 0),
(6, 7, 0),
(7, 2, 0),
(7, 8, 0),
(8, 2, 0),
(8, 9, 0),
(9, 2, 0),
(9, 10, 0),
(10, 2, 0),
(10, 8, 0),
(14, 3, 0),
(14, 8, 0);

-- --------------------------------------------------------
-- Table structure for table `wp_termmeta`
-- --------------------------------------------------------
CREATE TABLE `wp_termmeta` (
  `meta_id` bigint(20) UNSIGNED NOT NULL,
  `term_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_termmeta` (`meta_id`, `term_id`, `meta_key`, `meta_value`) VALUES
(1, 7, 'order', '0'),
(2, 7, 'thumbnail_id', '0'),
(3, 7, 'category_visibility', 'public'),
(4, 8, 'order', '0'),
(5, 8, 'thumbnail_id', '0'),
(6, 8, 'category_visibility', 'protected'),
(7, 9, 'order', '0'),
(8, 9, 'thumbnail_id', '0'),
(9, 9, 'category_visibility', 'public'),
(10, 10, 'order', '0'),
(11, 10, 'thumbnail_id', '0'),
(12, 10, 'category_visibility', 'protected');

-- --------------------------------------------------------
-- Table structure for table `wp_posts`
-- --------------------------------------------------------
CREATE TABLE `wp_posts` (
  `ID` bigint(20) UNSIGNED NOT NULL,
  `post_author` int(11) DEFAULT NULL,
  `post_date` datetime DEFAULT NULL,
  `post_date_gmt` datetime DEFAULT NULL,
  `post_content` text DEFAULT NULL,
  `post_title` varchar(255) DEFAULT NULL,
  `post_excerpt` text DEFAULT NULL,
  `post_status` varchar(255) DEFAULT NULL,
  `comment_status` tinyint(1) DEFAULT NULL,
  `ping_status` varchar(255) DEFAULT 'open',
  `post_name` varchar(255) DEFAULT NULL,
  `to_ping` text DEFAULT NULL,
  `pinged` text DEFAULT NULL,
  `post_modified` datetime DEFAULT NULL,
  `post_modified_gmt` datetime DEFAULT NULL,
  `post_content_filtered` text DEFAULT NULL,
  `post_parent` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `guid` varchar(255) NOT NULL DEFAULT '',
  `menu_order` int(11) NOT NULL DEFAULT 0,
  `post_type` varchar(20) NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) NOT NULL DEFAULT '',
  `comment_count` bigint(20) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_posts` (`ID`, `post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`) VALUES
(1, 1, '2025-01-01 00:00:00', '2025-01-01 00:00:00', 'Welcome to the assessment site.', 'Hello world!', '', 'publish', 0, 'open', 'hello-world', '', '', '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 0, 'http://localhost/assessment/?p=1', 0, 'post', '', 0),
(2, 1, '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 'Shop', '', 'publish', 0, 'closed', 'shop', '', '', '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 0, 'http://localhost/assessment/?page_id=2', 0, 'page', '', 0),
(3, 1, '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 'Cart', '', 'publish', 0, 'closed', 'cart', '', '', '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 0, 'http://localhost/assessment/?page_id=3', 0, 'page', '', 0),
(4, 1, '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 'Checkout', '', 'publish', 0, 'closed', 'checkout', '', '', '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 0, 'http://localhost/assessment/?page_id=4', 0, 'page', '', 0),
(5, 1, '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 'My account', '', 'publish', 0, 'closed', 'my-account', '', '', '2025-01-01 00:00:00', '2025-01-01 00:00:00', '', 0, 'http://localhost/assessment/?page_id=5', 0, 'page', '', 0),
(6, 1, '2025-01-15 10:00:00', '2025-01-15 10:00:00', 'Classic navy blazer for formal wear.', 'Classic Navy Blazer', '', 'publish', 0, 'closed', 'classic-navy-blazer', '', '', '2025-01-15 10:00:00', '2025-01-15 10:00:00', '', 0, 'http://localhost/assessment/?post_type=product&p=6', 0, 'product', '', 0),
(7, 1, '2025-01-16 11:00:00', '2025-01-16 11:00:00', 'Comfortable cotton t-shirt in multiple colors.', 'Cotton Crew T-Shirt', '', 'publish', 0, 'closed', 'cotton-crew-tshirt', '', '', '2025-01-16 11:00:00', '2025-01-16 11:00:00', '', 0, 'http://localhost/assessment/?post_type=product&p=7', 0, 'product', '', 0),
(8, 1, '2025-01-17 12:00:00', '2025-01-17 12:00:00', 'Lightweight denim jacket for casual style.', 'Denim Jacket', '', 'publish', 0, 'closed', 'denim-jacket', '', '', '2025-01-17 12:00:00', '2025-01-17 12:00:00', '', 0, 'http://localhost/assessment/?post_type=product&p=8', 0, 'product', '', 0),
(9, 1, '2025-01-18 13:00:00', '2025-01-18 13:00:00', 'Leather belt with metal buckle.', 'Classic Leather Belt', '', 'publish', 0, 'closed', 'classic-leather-belt', '', '', '2025-01-18 13:00:00', '2025-01-18 13:00:00', '', 0, 'http://localhost/assessment/?post_type=product&p=9', 0, 'product', '', 0),
(10, 1, '2025-01-19 14:00:00', '2025-01-19 14:00:00', 'Basic white tee for everyday wear.', 'Basic White T-Shirt', '', 'publish', 0, 'closed', 'basic-white-tshirt', '', '', '2025-01-19 14:00:00', '2025-01-19 14:00:00', '', 0, 'http://localhost/assessment/?post_type=product&p=10', 0, 'product', '', 0),
(11, 2, '2025-02-01 09:00:00', '2025-02-01 09:00:00', '', 'Order – February 1, 2025 @ 9:00 AM', '', 'wc-completed', 0, 'closed', 'order-feb-1-2025', '', '', '2025-02-01 09:00:00', '2025-02-01 09:00:00', '', 0, 'http://localhost/assessment/?post_type=shop_order&p=11', 0, 'shop_order', '', 0),
(12, 3, '2025-02-05 14:30:00', '2025-02-05 14:30:00', '', 'Order – February 5, 2025 @ 2:30 PM', '', 'wc-processing', 0, 'closed', 'order-feb-5-2025', '', '', '2025-02-05 14:30:00', '2025-02-05 14:30:00', '', 0, 'http://localhost/assessment/?post_type=shop_order&p=12', 0, 'shop_order', '', 0),
(13, 4, '2025-02-10 11:15:00', '2025-02-10 11:15:00', '', 'Order – February 10, 2025 @ 11:15 AM', '', 'wc-pending', 0, 'closed', 'order-feb-10-2025', '', '', '2025-02-10 11:15:00', '2025-02-10 11:15:00', '', 0, 'http://localhost/assessment/?post_type=shop_order&p=13', 0, 'shop_order', '', 0),
(14, 1, '2025-01-20 10:00:00', '2025-01-20 10:00:00', 'Premium polo shirt with size options.', 'Premium Polo Shirt', '', 'publish', 0, 'closed', 'premium-polo-shirt', '', '', '2025-01-20 10:00:00', '2025-01-20 10:00:00', '', 0, 'http://localhost/assessment/?post_type=product&p=14', 0, 'product', '', 0),
(15, 1, '2025-01-20 10:00:00', '2025-01-20 10:00:00', '', 'Premium Polo Shirt - S', 'SIZE: S', 'publish', 0, 'closed', 'premium-polo-shirt-s', '', '', '2025-01-20 10:00:00', '2025-01-20 10:00:00', '', 14, 'http://localhost/assessment/?post_type=product_variation&p=15', 0, 'product_variation', '', 0),
(16, 1, '2025-01-20 10:00:00', '2025-01-20 10:00:00', '', 'Premium Polo Shirt - M', 'SIZE: M', 'publish', 0, 'closed', 'premium-polo-shirt-m', '', '', '2025-01-20 10:00:00', '2025-01-20 10:00:00', '', 14, 'http://localhost/assessment/?post_type=product_variation&p=16', 1, 'product_variation', '', 0);

-- --------------------------------------------------------
-- Table structure for table `wp_postmeta`
-- --------------------------------------------------------
CREATE TABLE `wp_postmeta` (
  `meta_id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;

INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES
(1, 2, '_wp_page_template', 'default'),
(2, 3, '_wp_page_template', 'default'),
(3, 4, '_wp_page_template', 'default'),
(4, 5, '_wp_page_template', 'default'),
(5, 6, '_regular_price', '89.00'),
(6, 6, '_price', '89.00'),
(7, 6, '_customer_price', '89.00'),
(8, 6, '_silver_price', '79.00'),
(9, 6, '_gold_price', '69.00'),
(10, 6, '_stock', '15'),
(11, 6, '_stock_status', 'instock'),
(12, 6, '_manage_stock', 'yes'),
(13, 6, '_tax_status', 'taxable'),
(14, 6, '_sku', 'BLZ-001'),
(15, 7, '_regular_price', '24.99'),
(16, 7, '_price', '24.99'),
(17, 7, '_customer_price', '24.99'),
(18, 7, '_silver_price', '21.99'),
(19, 7, '_gold_price', '19.99'),
(20, 7, '_stock', '50'),
(21, 7, '_stock_status', 'instock'),
(22, 7, '_manage_stock', 'yes'),
(23, 7, '_tax_status', 'taxable'),
(24, 7, '_sku', 'TSH-001'),
(25, 8, '_regular_price', '59.00'),
(26, 8, '_price', '59.00'),
(27, 8, '_customer_price', '59.00'),
(28, 8, '_silver_price', '52.00'),
(29, 8, '_gold_price', '45.00'),
(30, 8, '_stock', '25'),
(31, 8, '_stock_status', 'instock'),
(32, 8, '_manage_stock', 'yes'),
(33, 8, '_tax_status', 'taxable'),
(34, 8, '_sku', 'JKT-001'),
(35, 9, '_regular_price', '35.00'),
(36, 9, '_price', '35.00'),
(37, 9, '_customer_price', '35.00'),
(38, 9, '_silver_price', '31.00'),
(39, 9, '_gold_price', '27.00'),
(40, 9, '_stock', '40'),
(41, 9, '_stock_status', 'instock'),
(42, 9, '_manage_stock', 'yes'),
(43, 9, '_tax_status', 'taxable'),
(44, 9, '_sku', 'ACC-001'),
(45, 10, '_regular_price', '19.99'),
(46, 10, '_price', '19.99'),
(47, 10, '_customer_price', '19.99'),
(48, 10, '_silver_price', '17.99'),
(49, 10, '_gold_price', '15.99'),
(50, 10, '_stock', '60'),
(51, 10, '_stock_status', 'instock'),
(52, 10, '_manage_stock', 'yes'),
(53, 10, '_tax_status', 'taxable'),
(54, 10, '_sku', 'TSH-002'),
(55, 14, '_manage_stock', 'no'),
(56, 14, '_stock_status', 'instock'),
(57, 14, '_tax_status', 'taxable'),
(58, 14, '_sku', 'POLO-001'),
(59, 15, '_regular_price', '34.99'),
(60, 15, '_price', '34.99'),
(61, 15, '_customer_price', '34.99'),
(62, 15, '_silver_price', '31.99'),
(63, 15, '_gold_price', '28.99'),
(64, 15, '_stock', '30'),
(65, 15, '_stock_status', 'instock'),
(66, 16, '_regular_price', '34.99'),
(67, 16, '_price', '34.99'),
(68, 16, '_customer_price', '34.99'),
(69, 16, '_silver_price', '31.99'),
(70, 16, '_gold_price', '28.99'),
(71, 16, '_stock', '30'),
(72, 16, '_stock_status', 'instock'),
(73, 11, '_order_key', 'wc_order_abc123'),
(74, 11, '_customer_user', '2'),
(75, 11, '_billing_first_name', 'John'),
(76, 11, '_billing_last_name', 'Doe'),
(77, 11, '_billing_email', 'john@example.com'),
(78, 11, '_billing_phone', '555-0100'),
(79, 11, '_billing_address_1', '123 Main St'),
(80, 11, '_billing_city', 'New York'),
(81, 11, '_billing_state', 'NY'),
(82, 11, '_billing_postcode', '10001'),
(83, 11, '_billing_country', 'US'),
(84, 11, '_order_total', '113.99'),
(85, 11, '_order_tax', '0'),
(86, 12, '_order_key', 'wc_order_def456'),
(87, 12, '_customer_user', '3'),
(88, 12, '_billing_first_name', 'Jane'),
(89, 12, '_billing_last_name', 'Smith'),
(90, 12, '_billing_email', 'jane@example.com'),
(91, 12, '_billing_phone', '555-0200'),
(92, 12, '_billing_address_1', '456 Oak Ave'),
(93, 12, '_billing_city', 'Los Angeles'),
(94, 12, '_billing_state', 'CA'),
(95, 12, '_billing_postcode', '90001'),
(96, 12, '_billing_country', 'US'),
(97, 12, '_order_total', '83.99'),
(98, 12, '_order_tax', '0'),
(99, 13, '_order_key', 'wc_order_ghi789'),
(100, 13, '_customer_user', '4'),
(101, 13, '_billing_first_name', 'Bob'),
(102, 13, '_billing_last_name', 'Wilson'),
(103, 13, '_billing_email', 'bob@example.com'),
(104, 13, '_billing_phone', '555-0300'),
(105, 13, '_billing_address_1', '789 Pine Rd'),
(106, 13, '_billing_city', 'Chicago'),
(107, 13, '_billing_state', 'IL'),
(108, 13, '_billing_postcode', '60601'),
(109, 13, '_billing_country', 'US'),
(110, 13, '_order_total', '59.00'),
(111, 13, '_order_tax', '0');

-- --------------------------------------------------------
-- Indexes and AUTO_INCREMENT
-- --------------------------------------------------------
ALTER TABLE `wp_options`
  ADD PRIMARY KEY (`option_id`),
  ADD UNIQUE KEY `option_name` (`option_name`),
  ADD KEY `autoload` (`autoload`);

ALTER TABLE `wp_users`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `user_login_key` (`user_login`),
  ADD KEY `user_nicename` (`user_nicename`),
  ADD KEY `user_email` (`user_email`);

ALTER TABLE `wp_usermeta`
  ADD PRIMARY KEY (`umeta_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `meta_key` (`meta_key`(191));

ALTER TABLE `wp_terms`
  ADD PRIMARY KEY (`term_id`),
  ADD KEY `slug` (`slug`(191)),
  ADD KEY `name` (`name`(191));

ALTER TABLE `wp_term_taxonomy`
  ADD PRIMARY KEY (`term_taxonomy_id`),
  ADD UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
  ADD KEY `taxonomy` (`taxonomy`);

ALTER TABLE `wp_term_relationships`
  ADD PRIMARY KEY (`object_id`,`term_taxonomy_id`),
  ADD KEY `term_taxonomy_id` (`term_taxonomy_id`);

ALTER TABLE `wp_termmeta`
  ADD PRIMARY KEY (`meta_id`),
  ADD KEY `term_id` (`term_id`),
  ADD KEY `meta_key` (`meta_key`(191));

ALTER TABLE `wp_posts`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `post_name` (`post_name`(191)),
  ADD KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`ID`),
  ADD KEY `post_parent` (`post_parent`),
  ADD KEY `post_author` (`post_author`);

ALTER TABLE `wp_postmeta`
  ADD PRIMARY KEY (`meta_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `meta_key` (`meta_key`(191));

ALTER TABLE `wp_options` MODIFY `option_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
ALTER TABLE `wp_users` MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
ALTER TABLE `wp_usermeta` MODIFY `umeta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
ALTER TABLE `wp_terms` MODIFY `term_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
ALTER TABLE `wp_term_taxonomy` MODIFY `term_taxonomy_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
ALTER TABLE `wp_termmeta` MODIFY `meta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
ALTER TABLE `wp_posts` MODIFY `ID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
ALTER TABLE `wp_postmeta` MODIFY `meta_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

ALTER TABLE `wp_usermeta`
  ADD CONSTRAINT `wp_usermeta_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `wp_users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
