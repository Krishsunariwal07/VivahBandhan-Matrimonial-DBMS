-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 05:22 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `matrimonial_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `interests`
--

CREATE TABLE `interests` (
  `interest_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `status` enum('Pending','Accepted','Rejected') DEFAULT 'Pending',
  `sent_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interests`
--

INSERT INTO `interests` (`interest_id`, `sender_id`, `receiver_id`, `status`, `sent_date`) VALUES
(1, 1, 2, 'Accepted', '2026-12-05'),
(2, 3, 4, 'Pending', '2026-12-05');

--
-- Triggers `interests`
--
DELIMITER $$
CREATE TRIGGER `trg_prevent_self_interest` BEFORE INSERT ON `interests` FOR EACH ROW BEGIN
    IF NEW.sender_id = NEW.receiver_id THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error: Khud ko interest request nahi bhej sakte!';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `interest_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `msg_text` text NOT NULL,
  `sent_time` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `interest_id`, `sender_id`, `msg_text`, `sent_time`) VALUES
(1, 1, 1, 'hi', '2026-12-05 07:23:59'),
(2, 1, 1, 'hi', '2026-12-05 07:24:06'),
(3, 1, 1, 'hi\'', '2026-12-12 07:01:09'),
(4, 1, 1, 'n', '2026-12-12 07:01:19'),
(5, 1, 1, 'jhghxtxtn hx tfujgntussezgbgh0-op', '2026-12-12 07:01:28'),
(6, 1, 1, 'h', '2026-12-12 07:04:37'),
(7, 1, 1, 'HEYYY PRIYAA', '2026-12-17 14:28:34');

-- --------------------------------------------------------

--
-- Table structure for table `preferences`
--

CREATE TABLE `preferences` (
  `pref_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `min_age` int(11) DEFAULT 18,
  `max_age` int(11) DEFAULT 40,
  `pref_religion` varchar(50) DEFAULT NULL,
  `pref_city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `preferences`
--

INSERT INTO `preferences` (`pref_id`, `user_id`, `min_age`, `max_age`, `pref_religion`, `pref_city`) VALUES
(4, 1, 21, 32, 'Hindu', 'Indore');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `profile_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `age` int(11) NOT NULL CHECK (`age` >= 18),
  `height_cm` int(11) DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `bio` varchar(255) DEFAULT 'Looking for a compatible life partner.',
  `marital_status` varchar(30) DEFAULT 'Never Married',
  `mother_tongue` varchar(40) DEFAULT 'Hindi',
  `annual_income` varchar(40) DEFAULT '8 - 12 LPA',
  `family_type` varchar(30) DEFAULT 'Nuclear Family',
  `diet` varchar(25) DEFAULT 'Vegetarian',
  `hobbies` varchar(150) DEFAULT 'Travelling, Music, Reading',
  `photo_locked` tinyint(1) DEFAULT 0,
  `manglik` varchar(20) DEFAULT 'No',
  `gotra` varchar(50) DEFAULT 'Kashyap',
  `rashi` varchar(30) DEFAULT 'Leo (Simha)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`profile_id`, `user_id`, `full_name`, `gender`, `age`, `height_cm`, `religion`, `education`, `occupation`, `city`, `profile_pic`, `bio`, `marital_status`, `mother_tongue`, `annual_income`, `family_type`, `diet`, `hobbies`, `photo_locked`, `manglik`, `gotra`, `rashi`) VALUES
(1, 1, 'Arjun Sharma', 'Male', 26, 178, 'Hindu', 'B.Tech CSE', 'Software Engineer', 'Indore', '1797408084_close-up-shot-handsome-curly-teenager-man-looks-pensively-upwards_176532-8172.avif', 'Tech enthusiast, love travelling and family values.', 'Never Married', 'Hindi', '12 - 15 LPA', 'Nuclear Family', 'Vegetarian', 'Coding, Trekking, Classical Music', 0, 'No', 'Bharadwaj', 'Aries (Mesh)'),
(2, 2, 'Priya Verma', 'Female', 24, 165, 'Hindu', 'MBA', 'HR Manager', 'Indore', 'default.png', 'MBA graduate, passionate about books, music and fitness.', 'Never Married', 'Hindi', '10 - 12 LPA', 'Joint Family', 'Vegetarian', 'Reading, Yoga, Photography', 1, 'No', 'Vashishtha', 'Libra (Tula)'),
(3, 3, 'Rohan Jain', 'Male', 28, 175, 'Jain', 'CA', 'Chartered Accountant', 'Bhopal', 'default.png', 'Chartered Accountant from Bhopal, simple & grounded.', 'Never Married', 'Hindi', '15 - 20 LPA', 'Joint Family', 'Vegetarian', 'Finance, Cricket, Travelling', 0, 'Partial', 'Gautam', 'Taurus (Vrishabh)'),
(4, 4, 'Sneha Patel', 'Female', 25, 162, 'Hindu', 'M.Sc', 'Data Analyst', 'Indore', 'default.png', 'Data Analyst in Indore, love cooking and exploring cafes.', 'Never Married', 'Gujarati', '8 - 10 LPA', 'Nuclear Family', 'Vegetarian', 'Cooking, Painting, Cafe Hopping', 0, 'No', 'Kashyap', 'Leo (Simha)'),
(5, 5, 'Vikram Rathore', 'Male', 27, 180, 'Hindu', 'B.Tech', 'Product Manager', 'Pune', 'default.png', 'Product Manager in Pune, fitness freak and foodie.', 'Never Married', 'Marathi', '18 - 25 LPA', 'Nuclear Family', 'Non-Vegetarian', 'Fitness, Badminton, Tech', 0, 'No', 'Kashyap', 'Leo (Simha)');

--
-- Triggers `profiles`
--
DELIMITER $$
CREATE TRIGGER `trg_profile_update_log` AFTER UPDATE ON `profiles` FOR EACH ROW BEGIN
    INSERT INTO profile_audit_logs (user_id, action_note)
    VALUES (NEW.user_id, CONCAT('Updated profile city to ', NEW.city, ' & occupation to ', NEW.occupation));
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `profile_audit_logs`
--

CREATE TABLE `profile_audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action_note` varchar(255) DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile_audit_logs`
--

INSERT INTO `profile_audit_logs` (`log_id`, `user_id`, `action_note`, `changed_at`) VALUES
(1, 1, 'Updated profile city to Indore & occupation to Software Engineer', '2026-12-12 06:46:28'),
(2, 2, 'Updated profile city to Indore & occupation to HR Manager', '2026-12-12 06:46:28'),
(3, 3, 'Updated profile city to Bhopal & occupation to Chartered Accountant', '2026-12-12 06:46:28'),
(4, 1, 'Updated profile city to Indore & occupation to Software Engineer', '2026-12-16 07:59:48'),
(5, 1, 'Updated profile city to Indore & occupation to Software Engineer', '2026-12-16 07:59:59'),
(6, 1, 'Updated profile city to Indore & occupation to Software Engineer', '2026-12-16 08:00:23'),
(7, 1, 'Updated profile city to Indore & occupation to Software Engineer', '2026-12-16 08:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `profile_views`
--

CREATE TABLE `profile_views` (
  `view_id` int(11) NOT NULL,
  `viewer_id` int(11) NOT NULL,
  `viewed_user_id` int(11) NOT NULL,
  `viewed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile_views`
--

INSERT INTO `profile_views` (`view_id`, `viewer_id`, `viewed_user_id`, `viewed_at`) VALUES
(1, 2, 1, '2026-12-12 07:12:54'),
(2, 4, 1, '2026-12-12 07:12:54'),
(3, 1, 2, '2026-12-12 07:12:54'),
(4, 1, 3, '2026-12-12 07:18:17'),
(5, 1, 2, '2026-12-12 08:01:56'),
(6, 1, 2, '2026-12-16 07:57:33'),
(7, 1, 2, '2026-12-17 14:26:59');

-- --------------------------------------------------------

--
-- Table structure for table `shortlists`
--

CREATE TABLE `shortlists` (
  `shortlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shortlisted_user_id` int(11) NOT NULL,
  `added_on` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('Member','Admin') DEFAULT 'Member',
  `is_verified` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `is_verified`, `created_at`) VALUES
(1, 'arjun@gmail.com', '12345', 'Member', 1, '2026-12-05 06:58:51'),
(2, 'priya@gmail.com', '12345', 'Member', 1, '2026-12-05 06:58:51'),
(3, 'rohan@gmail.com', '12345', 'Member', 1, '2026-12-05 06:58:51'),
(4, 'sneha@gmail.com', '12345', 'Member', 1, '2026-12-05 06:58:51'),
(5, 'vikram@gmail.com', '12345', 'Member', 1, '2026-12-05 06:58:51'),
(6, 'admin@soulmatch.com', 'admin123', 'Admin', 1, '2026-12-05 06:58:51');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_active_matches`
-- (See below for the actual view)
--
CREATE TABLE `v_active_matches` (
`interest_id` int(11)
,`sender_name` varchar(100)
,`receiver_name` varchar(100)
,`sent_date` date
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `interests`
--
ALTER TABLE `interests`
  ADD PRIMARY KEY (`interest_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`),
  ADD KEY `interest_id` (`interest_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- Indexes for table `preferences`
--
ALTER TABLE `preferences`
  ADD PRIMARY KEY (`pref_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`profile_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `profile_audit_logs`
--
ALTER TABLE `profile_audit_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `profile_views`
--
ALTER TABLE `profile_views`
  ADD PRIMARY KEY (`view_id`),
  ADD KEY `viewer_id` (`viewer_id`),
  ADD KEY `viewed_user_id` (`viewed_user_id`);

--
-- Indexes for table `shortlists`
--
ALTER TABLE `shortlists`
  ADD PRIMARY KEY (`shortlist_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `shortlisted_user_id` (`shortlisted_user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `interests`
--
ALTER TABLE `interests`
  MODIFY `interest_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `preferences`
--
ALTER TABLE `preferences`
  MODIFY `pref_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `profile_audit_logs`
--
ALTER TABLE `profile_audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `profile_views`
--
ALTER TABLE `profile_views`
  MODIFY `view_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `shortlists`
--
ALTER TABLE `shortlists`
  MODIFY `shortlist_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Structure for view `v_active_matches`
--
DROP TABLE IF EXISTS `v_active_matches`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_active_matches`  AS SELECT `i`.`interest_id` AS `interest_id`, `p1`.`full_name` AS `sender_name`, `p2`.`full_name` AS `receiver_name`, `i`.`sent_date` AS `sent_date` FROM ((`interests` `i` join `profiles` `p1` on(`i`.`sender_id` = `p1`.`user_id`)) join `profiles` `p2` on(`i`.`receiver_id` = `p2`.`user_id`)) WHERE `i`.`status` = 'Accepted' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `interests`
--
ALTER TABLE `interests`
  ADD CONSTRAINT `interests_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interests_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`interest_id`) REFERENCES `interests` (`interest_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `preferences`
--
ALTER TABLE `preferences`
  ADD CONSTRAINT `preferences_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `profile_views`
--
ALTER TABLE `profile_views`
  ADD CONSTRAINT `profile_views_ibfk_1` FOREIGN KEY (`viewer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `profile_views_ibfk_2` FOREIGN KEY (`viewed_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `shortlists`
--
ALTER TABLE `shortlists`
  ADD CONSTRAINT `shortlists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shortlists_ibfk_2` FOREIGN KEY (`shortlisted_user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
