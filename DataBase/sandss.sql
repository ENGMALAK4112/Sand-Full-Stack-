-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 21 أكتوبر 2024 الساعة 16:48
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sandss`
--

-- --------------------------------------------------------

--
-- بنية الجدول `adminusers`
--

CREATE TABLE `adminusers` (
  `AdminID` int(11) NOT NULL,
  `AdminName` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `adminusers`
--

INSERT INTO `adminusers` (`AdminID`, `AdminName`, `Email`, `Password`, `CreatedAt`) VALUES
(1, 'Malak', 'programmingm4112@gmail.com', '1234', '2024-10-21 14:48:24');

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE `categories` (
  `CategoryID` int(2) NOT NULL,
  `CategoryName` varchar(100) DEFAULT NULL,
  `ParentCategoryID` int(2) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `consultations`
--

CREATE TABLE `consultations` (
  `ConsultationID` int(2) NOT NULL,
  `ConsultationName` varchar(100) DEFAULT NULL,
  `Descriptione` varchar(400) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'ملاك محمد', 'programmingm4112@gmail.com', 'هذا الموقع يقدم ميزات رائعه لخريجي تخصصات هندسة الحاسوب', '2024-10-18 08:33:36');

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `CourseID` int(2) NOT NULL,
  `CourseName` varchar(100) DEFAULT NULL,
  `Descriptions` varchar(400) DEFAULT NULL,
  `IsPaid` bit(1) DEFAULT NULL,
  `Price` int(10) DEFAULT NULL,
  `StartDate` date DEFAULT NULL,
  `EndDate` date DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`CourseID`, `CourseName`, `Descriptions`, `IsPaid`, `Price`, `StartDate`, `EndDate`, `note`) VALUES
(1, 'تعلم لغات البرمجة', ' تعرف على كيفية كتابة الأكواد وتطوير التطبيقات باستخدام لغات برمجة مثل Python وJava.', b'1', 300, NULL, NULL, NULL),
(2, 'تحليل البيانات', 'تعلم كيفية استخدام البيانات لاستخلاص المعلومات القيمة واتخاذ قرارات مبنية على البيانات.', b'0', NULL, NULL, NULL, NULL),
(3, 'الذكاء الاصطناعي', 'اكتشف كيف تعمل الآلات بذكاء وتتعلم من البيانات لاتخاذ قرارات وتقديم حلول ذكية.', b'1', 800, NULL, NULL, NULL),
(4, 'أساسيات تصميم الجرافيك', 'تعلم مهارات التصميم الإبداعي وكيفية إنشاء رسومات وشعارات جذابة.', b'0', NULL, NULL, NULL, NULL),
(5, 'أساسيات الشبكات', ' تعرف على كيفية توصيل الأجهزة ببعضها البعض وتكوين شبكات آمنة وفعالة.', b'0', NULL, NULL, NULL, NULL),
(6, 'مقدمة في JavaScript', 'تعلم كيفية جعل المواقع الإلكترونية تفاعلية باستخدام لغة البرمجة JavaScript.', b'1', 100, NULL, NULL, NULL),
(7, 'هندسة البرمجيات', 'احترف فن بناء البرامج والتطبيقات بشكل منظم وذكي، من التصميم إلى التنفيذ، لضمان الجودة والكفاءة.', b'0', NULL, NULL, NULL, NULL),
(8, 'الأمن السيبراني', ' تعلم كيفية حماية العالم الرقمي من الهجمات الإلكترونية واكتسب مهارات الدفاع عن الأنظمة والمعلومات الحساسة.', b'1', 900, NULL, NULL, NULL),
(9, 'مقدمة في تطوير تطبيقات الهاتف المحمول', 'اكتشف أسرار تطوير تطبيقات الهاتف المحمول بطريقة سهلة وابدأ في إنشاء تطبيقات تذهل المستخدمين على منصتي iOS وAndroid.', b'1', 700, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `design_requests`
--

CREATE TABLE `design_requests` (
  `id` int(11) NOT NULL,
  `design_type` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `design_requests`
--

INSERT INTO `design_requests` (`id`, `design_type`, `details`, `email`, `created_at`) VALUES
(1, 'تصميم جرافيك', 'رسم شخصية انمي المحقق كونان', 'programmingm4112@gmail.com', '2024-10-17 18:12:04'),
(3, 'تصميم جرافيك', '', '', '2024-10-17 19:33:10'),
(4, 'تصميم شعار', 'تصميم شعار مكتبي', 'rrrri332@gmail.com', '2024-10-17 19:33:46');

-- --------------------------------------------------------

--
-- بنية الجدول `jobopportunities`
--

CREATE TABLE `jobopportunities` (
  `JobID` int(2) NOT NULL,
  `JobTitle` varchar(100) DEFAULT NULL,
  `Company` varchar(100) DEFAULT NULL,
  `Descriptions` varchar(200) DEFAULT NULL,
  `SkillsRequired` varchar(200) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(2) NOT NULL,
  `BuyerID` int(2) DEFAULT NULL,
  `ServiceID` int(11) DEFAULT NULL,
  `price` int(10) DEFAULT NULL,
  `state_user` varchar(20) DEFAULT NULL,
  `note` varchar(200) DEFAULT NULL,
  `OrderDate` datetime DEFAULT NULL,
  `Statues` varchar(20) DEFAULT NULL,
  `cost` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`) VALUES
(1, 'programmingm4112@gmail.com', 'e5bbc0a6c38a37865c0038468d283e565a3710aaf7f116aff569356eb86cefcadf1604aee702ee4687665ecaf01de6d30139', '2024-10-19 11:47:01'),
(2, 'programmingm4112@gmail.com', 'ee3675198df5c7afa4a53cf473bbdce836b9fe07b9a2f7b55ca8209524acc93f94f546d6149d7f92c5e0888347556fc5cda2', '2024-10-19 11:48:19'),
(3, 'programmingm4112@gmail.com', '265d1d6b30d1e9ed9e4fa69113b8f3641c1ae2672a2b24a9237cce316d19682667ddde26f4b663575a2690d576194af301c9', '2024-10-19 14:00:06');

-- --------------------------------------------------------

--
-- بنية الجدول `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `technologies` varchar(255) NOT NULL,
  `project_file` varchar(255) NOT NULL,
  `project_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `projects`
--

INSERT INTO `projects` (`id`, `name`, `project_name`, `description`, `technologies`, `project_file`, `project_image`, `created_at`) VALUES
(7, 'Bandar Yaseen', 'تطبيق تذكير بمواعيد شرب الادوية', 'عبارة عن تطبيق يركز مهمته على التنبيه بمواعيد شرب الادوية من خلاله يتيح عمل تنبيهات لأوقات مختلفة سواء في اليوم او كل مدة محددة\r\n\r\nويكون التنبيه على هيئة اشعار يصل للهاتف مع نغمة رنين مع اتاحة عملية تأجيل التنبيه', 'c#', '', 'صورة واتساب بتاريخ 1446-04-15 في 21.16.36_3b5a2e5f.jpg', '2024-10-18 09:25:47'),
(8, 'Naif Badr', 'نظام تتبع الباص المدرسي', 'النظام مخصصه لاولياء الأمور وايضا ادارة المدرسة حيث يتم وضع جهاز تحديد المواقع في الباص المدرسي وربط الجهاز بتطبيق هاتف حيث يقوم ولي الامر بالتسجيل في التطبيق ببيانات الدخول المعطى من الاداره واختيار رقم الباص ليظهر بعد ذلك موقع الباص لتجهيز الاولاد او لاستقبال الاولاد بعد انتهاء المدرسة ومن خلال ذلك يتم التخلص من مشكله التاخير في انتظار الباص وايضا انتظار الباص قبل وصوله', 'python & AI', '', 'صورة واتساب بتاريخ 1446-04-15 في 21.16.35_ebb7ca8d.jpg', '2024-10-18 09:28:00'),
(12, 'Malak ِAbreen', 'Faceyes', 'اصبح بإمكان من لا يستطيع استخدام اطرافه العليا ان يستخدم جهاز الحاسوب بشكل بسيط وسهل عن طريق تطبيق Faceyes \r\n\r\nيسمح تطبيق Faceyes  للمعاق بااستخدام جهاز الحاسوب عن طريق تصوير حركات الراس بحيث انه: \r\nيمكن للمعاق التحكم بحركة الماوس عن طريق حركة الراس يمين ويسار وللاعلى وللاسفل واذا اراد ايقاف مؤشر الماوس يمكنه موازنة راسه بشكل مستقيل \r\n-يمكن للمعاق التحكم بعمليات النقر حيث انه: \r\nاذا اراد عمل النقره بيمين الماوس يمكنه إغلاق كلتا عينيه لاكثر من ثانيتين \r\nواذا اراد عمل نقره بيسار الماوس يمكنه إغلاق إحدى عينيه لاكثر من ثانيتين \r\nواذا اراد عمل نقرتين يمكنه فتح فمه لحد معين ', 'python & AI', '', 'face.jpg', '2024-10-18 16:00:31');

-- --------------------------------------------------------

--
-- بنية الجدول `reservices`
--

CREATE TABLE `reservices` (
  `reservices` int(2) NOT NULL,
  `Job_ID` int(2) DEFAULT NULL,
  `ConsultationsID` int(2) DEFAULT NULL,
  `ProjectID` int(2) DEFAULT NULL,
  `WorkshopID` int(2) DEFAULT NULL,
  `CourseID` int(2) DEFAULT NULL,
  `userID` int(2) DEFAULT NULL,
  `price` int(10) DEFAULT NULL,
  `state_user` varchar(20) DEFAULT NULL,
  `note` varchar(200) DEFAULT NULL,
  `nah` varchar(200) DEFAULT NULL,
  `noe` varchar(200) DEFAULT NULL,
  `noke` varchar(200) DEFAULT NULL,
  `ReservDate` datetime DEFAULT NULL,
  `Statuse` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `reviews`
--

CREATE TABLE `reviews` (
  `ReviewID` int(2) NOT NULL,
  `ServiceID` int(2) DEFAULT NULL,
  `UserID` int(2) DEFAULT NULL,
  `Rating` int(11) DEFAULT NULL CHECK (`Rating` between 1 and 10),
  `Commente` varchar(200) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `services`
--

CREATE TABLE `services` (
  `ServiceID` int(2) NOT NULL,
  `Title` varchar(200) DEFAULT NULL,
  `Descriptions` varchar(400) DEFAULT NULL,
  `Price` int(10) DEFAULT NULL,
  `type_serveres` varchar(50) DEFAULT NULL,
  `SellerID` int(2) DEFAULT NULL,
  `CategorID` int(11) DEFAULT NULL,
  `CreatedAt` datetime DEFAULT NULL,
  `Statues` varchar(20) DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `services`
--

INSERT INTO `services` (`ServiceID`, `Title`, `Descriptions`, `Price`, `type_serveres`, `SellerID`, `CategorID`, `CreatedAt`, `Statues`, `note`) VALUES
(1, 'ورش العمل', 'تنظم ورش عمل متخصصه مع خبراء لمساعدتك في تطوير مهاراتك', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'تطوير المواقع', 'نوفر خدمات تطوير المواقع بأحدث التقنيات لتلبية احتياجاتك واصلاح الاعطال الفنية', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'تصميم الجرافيك', 'نقدم تصاميم احترافية تشمل تصميم الشعارات وتصميم الاعلانات الرقمية وتصميم واجهات المستخدم وغيرها', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `UserID` int(4) NOT NULL,
  `Username` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Passwords` varchar(100) DEFAULT NULL,
  `CreatedAt` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Email`, `Passwords`, `CreatedAt`) VALUES
(6, 'MALAK', 'programmingm4112@gmail.com', '1234', '2024-10-19 14:04:28');

-- --------------------------------------------------------

--
-- بنية الجدول `website_requests`
--

CREATE TABLE `website_requests` (
  `id` int(11) NOT NULL,
  `website_type` varchar(50) DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `service_details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `website_requests`
--

INSERT INTO `website_requests` (`id`, `website_type`, `service_type`, `email`, `service_details`) VALUES
(1, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(2, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(3, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(4, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(5, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(6, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(7, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(8, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(9, 'آخر', 'إصلاح عطل فني', 'programmingm4112@gmail.com', 'لاشيء'),
(10, 'متجر إلكتروني', 'تطوير جديد', 'programmingm4112@gmail.com', '');

-- --------------------------------------------------------

--
-- بنية الجدول `workshopregistrations`
--

CREATE TABLE `workshopregistrations` (
  `RegistrationID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Phone` varchar(50) DEFAULT NULL,
  `WorkshopID` int(11) NOT NULL,
  `RegistrationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `workshopregistrations`
--

INSERT INTO `workshopregistrations` (`RegistrationID`, `Name`, `Email`, `Phone`, `WorkshopID`, `RegistrationDate`) VALUES
(1, 'Malak ِAbreen', 'programmingm4112@gmail.com', '', 1, '2024-10-16 09:24:20'),
(2, 'Rowan Ali', 'programkl2@gmail.com', '', 2, '2024-10-16 09:27:29'),
(4, 'Maria Mohammed', 'rayom46028@nabofa.com', '', 1, '2024-10-16 09:29:50'),
(5, 'Manal Ahmed', 'rrrri332@gmail.com', '', 1, '2024-10-16 11:05:01'),
(6, 'Mohammed', 'rrrri332@gmail.com', '', 2, '2024-10-17 18:14:27'),
(7, 'Amon', 'rayom46028@nabofa.com', '', 1, '2024-10-17 18:16:24'),
(8, 'Amal', 'rayom46028@nabofa.com', '', 1, '2024-10-17 19:32:30');

-- --------------------------------------------------------

--
-- بنية الجدول `workshops`
--

CREATE TABLE `workshops` (
  `WorkshopID` int(2) NOT NULL,
  `WorkshopName` varchar(100) DEFAULT NULL,
  `Descriptions` varchar(400) DEFAULT NULL,
  `Datework` date DEFAULT NULL,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `workshops`
--

INSERT INTO `workshops` (`WorkshopID`, `WorkshopName`, `Descriptions`, `Datework`, `note`) VALUES
(1, 'اساسيات الذكاء الإصطناعي', 'ورشة \"أساسيات الذكاء الاصطناعي\" تهدف إلى تعريف المشاركين بالمفاهيم الأساسية والتطبيقات العملية للذكاء الاصطناعي. تتناول الورشة المبادئ النظرية التي يقوم عليها الذكاء الاصطناعي، مثل تعلم الآلة، الشبكات العصبية، والتعلم العميق، بالإضافة إلى الأدوات والبرمجيات المستخدمة في تطوير الحلول الذكية.', '2024-10-25', NULL),
(2, 'برمجة الويب للمبتدئين', 'ورشة \"برمجة الويب للمبتدئين\" هي ورشة تعليمية تهدف إلى تمكين المشاركين من تعلم أساسيات تطوير مواقع الويب من الصفر. في هذه الورشة، سيكتسب المشاركون المهارات الضرورية لبناء مواقع ويب تفاعلية باستخدام تقنيات الويب الأساسية مثل HTML، CSS، وJavaScript.', '2024-12-11', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminusers`
--
ALTER TABLE `adminusers`
  ADD PRIMARY KEY (`AdminID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`ConsultationID`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `design_requests`
--
ALTER TABLE `design_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobopportunities`
--
ALTER TABLE `jobopportunities`
  ADD PRIMARY KEY (`JobID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservices`
--
ALTER TABLE `reservices`
  ADD PRIMARY KEY (`reservices`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`ReviewID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`ServiceID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `website_requests`
--
ALTER TABLE `website_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workshopregistrations`
--
ALTER TABLE `workshopregistrations`
  ADD PRIMARY KEY (`RegistrationID`),
  ADD KEY `WorkshopID` (`WorkshopID`);

--
-- Indexes for table `workshops`
--
ALTER TABLE `workshops`
  ADD PRIMARY KEY (`WorkshopID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminusers`
--
ALTER TABLE `adminusers`
  MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `design_requests`
--
ALTER TABLE `design_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `website_requests`
--
ALTER TABLE `website_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `workshopregistrations`
--
ALTER TABLE `workshopregistrations`
  MODIFY `RegistrationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `workshopregistrations`
--
ALTER TABLE `workshopregistrations`
  ADD CONSTRAINT `workshopregistrations_ibfk_1` FOREIGN KEY (`WorkshopID`) REFERENCES `workshops` (`WorkshopID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
