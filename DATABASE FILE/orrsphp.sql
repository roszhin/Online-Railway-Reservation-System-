-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 10, 2025 at 04:48 AM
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
-- Database: `orrsphp`
--

-- --------------------------------------------------------

--
-- Table structure for table `orrs_admin`
--

CREATE TABLE `orrs_admin` (
  `admin_id` int(20) NOT NULL,
  `admin_fname` varchar(200) NOT NULL,
  `admin_lname` varchar(200) NOT NULL,
  `admin_email` varchar(200) NOT NULL,
  `admin_uname` varchar(200) NOT NULL,
  `admin_pwd` varchar(200) NOT NULL,
  `admin_dpic` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orrs_admin`
--

INSERT INTO `orrs_admin` (`admin_id`, `admin_fname`, `admin_lname`, `admin_email`, `admin_uname`, `admin_pwd`, `admin_dpic`) VALUES
(1, 'System ', 'Admin', 'admin@gmail.com', 'Administrator', 'adcd7048512e64b48da55b027577886ee5a36350', 'admin-icn.png');

-- --------------------------------------------------------

--
-- Table structure for table `orrs_employee`
--

CREATE TABLE `orrs_employee` (
  `emp_id` int(20) NOT NULL,
  `emp_fname` varchar(200) NOT NULL,
  `emp_lname` varchar(200) NOT NULL,
  `emp_nat_idno` varchar(200) NOT NULL,
  `emp_phone` varchar(200) NOT NULL,
  `emp_addr` varchar(200) NOT NULL,
  `emp_uname` varchar(200) NOT NULL,
  `emp_email` varchar(200) NOT NULL,
  `emp_pwd` varchar(200) NOT NULL,
  `emp_dpic` varchar(200) NOT NULL,
  `emp_dept` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orrs_employee`
--

INSERT INTO `orrs_employee` (`emp_id`, `emp_fname`, `emp_lname`, `emp_nat_idno`, `emp_phone`, `emp_addr`, `emp_uname`, `emp_email`, `emp_pwd`, `emp_dpic`, `emp_dept`) VALUES
(1, 'Rajesh', 'Kumar', 'ABCDE1234F', '9876543210', '45 Railway Colony, Chennai Central', 'rajeshk', 'rajesh.kumar@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Station Master'),
(2, 'Priya', 'Sharma', 'FGHIJ5678K', '8765432109', '12 Railway Quarters, Bangalore City', 'priyas', 'priya.sharma@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Ticket Collector'),
(3, 'Arun', 'Menon', 'KLMNO9012P', '7654321098', '78 Railway Staff Colony, Ernakulam', 'arunm', 'arun.menon@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Train Manager'),
(4, 'Lakshmi', 'Iyer', 'PQRST3456U', '6543210987', '33 Railway Colony, Coimbatore Junction', 'lakshmii', 'lakshmi.iyer@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Reservation Clerk'),
(5, 'Vijay', 'Nair', 'UVWXY7890Z', '5432109876', '56 Railway Quarters, Thiruvananthapuram', 'vijayn', 'vijay.nair@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Ticket Inspector'),
(6, 'Meera', 'Krishnan', 'ZABCD1234E', '4321098765', '23 Railway Colony, Madurai Junction', 'meerak', 'meera.krishnan@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Customer Service'),
(7, 'Suresh', 'Pillai', 'EFGHI5678J', '3210987654', '89 Railway Staff Quarters, Palakkad', 'sureshp', 'suresh.pillai@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Train Captain'),
(9, 'Karthik', 'Gopal', 'QRSTU3456V', '1098765432', '67 Railway Quarters, Nagercoil Junction', 'karthikg', 'karthik.gopal@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Station Superintendent'),
(10, 'Divya', 'Rajendran', 'WXYZA7890B', '9988776655', '78 Railway Staff Colony, Tuticorin', 'divyar', 'divya.rajendran@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Ticket Booking Officer'),
(11, 'Mohan', 'Pillai', 'CDEFG1234H', '8877665544', '22 Railway Colony, Kozhikode', 'mohanp', 'mohan.pillai@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Train Operator'),
(12, 'Sarala', 'Devi', 'HIJKL5678M', '7766554433', '11 Railway Quarters, Mysore Junction', 'saralad', 'sarala.devi@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Customer Care Executive'),
(13, 'Gopal', 'Sharma', 'NOPQR9012S', '6655443322', '55 Railway Staff Colony, Chennai Egmore', 'gopals', 'gopal.sharma@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Security Officer'),
(14, 'Radha', 'Krishnan', 'TUVWX3456Y', '5544332211', '66 Railway Colony, Cochin Harbor', 'radhak', 'radha.krishnan@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Ticket Checker'),
(15, 'Sanjay', 'Menon', 'ZABCD7890E', '4433221100', '99 Railway Quarters, Alleppey', 'sanjaym', 'sanjay.menon@indianrailways.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'Train Conductor'),
(16, 'flindo', 'a', '54', '653218900', 'sdat', 'flindo', 'rewy46@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', '', 'toilet cleaner');

-- --------------------------------------------------------

--
-- Table structure for table `orrs_passenger`
--

CREATE TABLE `orrs_passenger` (
  `pass_id` int(20) NOT NULL,
  `pass_fname` varchar(200) NOT NULL,
  `pass_lname` varchar(200) NOT NULL,
  `pass_phone` varchar(200) NOT NULL,
  `pass_addr` varchar(200) NOT NULL,
  `pass_email` varchar(200) NOT NULL,
  `pass_pwd` varchar(200) NOT NULL,
  `pass_dpic` varchar(200) NOT NULL,
  `pass_uname` varchar(200) NOT NULL,
  `pass_bday` varchar(200) NOT NULL,
  `pass_bio` longtext NOT NULL,
  `pass_train_number` varchar(200) NOT NULL,
  `pass_train_name` varchar(200) NOT NULL,
  `pass_dep_station` varchar(200) NOT NULL,
  `pass_dep_time` varchar(200) NOT NULL,
  `pass_arr_station` varchar(200) NOT NULL,
  `pass_train_fare` varchar(200) NOT NULL,
  `pass_fare_payment_code` varchar(200) NOT NULL,
  `pass_seat_quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orrs_passenger`
--

INSERT INTO `orrs_passenger` (`pass_id`, `pass_fname`, `pass_lname`, `pass_phone`, `pass_addr`, `pass_email`, `pass_pwd`, `pass_dpic`, `pass_uname`, `pass_bday`, `pass_bio`, `pass_train_number`, `pass_train_name`, `pass_dep_station`, `pass_dep_time`, `pass_arr_station`, `pass_train_fare`, `pass_fare_payment_code`, `pass_seat_quantity`) VALUES
(1, 'Rajesh', 'Kumar', '9876543210', '45 MG Road, Chennai', 'rajesh.kumar@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'rajeshk', '15-08-1985', 'Software Engineer from Chennai', '', '', '', '', '', '', '', 1),
(2, 'Priya', 'Menon', '8765432109', '12 Brigade Road, Bangalore', 'priya.menon@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'priyam', '22-03-1990', 'Teacher from Bangalore', 'TN-KL-004', 'Kanyakumari Express', 'Bangalore City', '9:00 AM', 'Nagercoil Junction', '380', 'TNKL0012346', 1),
(3, 'Arun', 'Pillai', '7654321098', '78 Marine Drive, Kochi', 'arun.pillai@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'arunp', '10-11-1988', 'Businessman from Kochi', 'TN-KL-008', 'Vanchinad Express', 'Thiruvananthapuram Central', '2:30 PM', 'Ernakulam Junction', '195', 'TNKL0012347', 1),
(4, 'Lakshmi', 'Iyer', '6543210987', '33 T Nagar, Chennai', 'lakshmi.iyer@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'lakshmii', '05-12-1975', 'Homemaker from Chennai', 'TN-KL-003', 'Nilgiri Express', 'Chennai Central', '8:15 AM', 'Coimbatore Junction', '280', 'TNKL0012348', 1),
(5, 'Vijay', 'Nair', '5432109876', '56 MG Road, Coimbatore', 'vijay.nair@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'vijayn', '30-01-1992', 'Student from Coimbatore', 'TN-KL-005', 'Kovai Express', 'Chennai Egmore', '10:30 AM', 'Coimbatore Junction', '265', 'TNKL0012349', 1),
(6, 'Meera', 'Krishnan', '4321098765', '23 Anna Salai, Madurai', 'meera.krishnan@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'meerak', '18-07-1987', 'Doctor from Madurai', 'TN-KL-009', 'Madurai Express', 'Chennai Central', '4:00 PM', 'Madurai Junction', '350', 'TNKL0012350', 1),
(7, 'Suresh', 'Pillai', '3210987654', '89 Broadway, Chennai', 'suresh.pillai@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'sureshp', '25-09-1980', 'Bank Manager from Chennai', 'TN-KL-007', 'Pearl City Express', 'Chennai Egmore', '1:00 PM', 'Tuticorin', '420', 'TNKL0012351', 1),
(8, 'Anjali', 'Subramanian', '2109876543', '34 Gandhipuram, Coimbatore', 'anjali.subramanian@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'anjalis', '12-04-1995', 'Architect from Coimbatore', 'TN-KL-013', 'Coimbatore Shatabdi', 'Chennai Central', '6:30 AM', 'Coimbatore Junction', '550', 'TNKL0012352', 1),
(9, 'Karthik', 'Menon', '1098765432', '67 RS Puram, Coimbatore', 'karthik.menon@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'karthikm', '08-02-1983', 'Engineer from Coimbatore', 'TN-KL-015', 'Mysore Express', 'Coimbatore Junction', '10:00 AM', 'Mysore Junction', '290', 'TNKL0012353', 1),
(10, 'Divya', 'Rajendran', '9988776655', '78 Palakkad Main Road, Palakkad', 'divya.rajendran@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'defaultimg.jpg', 'divyar', '19-10-1991', 'Teacher from Palakkad', 'TN-KL-011', 'Palakkad Express', 'Coimbatore Junction', '7:15 PM', 'Palakkad Junction', '150', 'TNKL0012354', 1),
(21, 'sajin', 'r', '09944700340', '5-8-212/23-3 PERUMKUDI, FATHIMAPURAM, KOLLEMCODE', 'sajin@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', '', 'sajin', '10/08/2004', '', 'TN-KL-001', 'Chennai Mail', 'Chennai Central', '6:00 AM', 'Thiruvananthapuram Central', '450', '1234', 1),
(22, 'rejin', 'g j', '', '', '', '67a74306b06d0c01624fe0d0249a570f4d093747', '', '', '', '', '', '', '', '', '', '', '', 1),
(23, 'rejin', 'g j', '8220092167', 'poovakuzhi veedu', 'rejinrejin216@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', '', 'rejin', '22/12/2005', '', 'TN-KL-001', 'Chennai Mail', 'Chennai Central', '6:00 AM', 'Thiruvananthapuram Central', '450', '1234', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orrs_passwordresets`
--

CREATE TABLE `orrs_passwordresets` (
  `pwd_id` int(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orrs_passwordresets`
--

INSERT INTO `orrs_passwordresets` (`pwd_id`, `email`, `status`) VALUES
(1, 'employee@mail.com', 'Approved'),
(2, 'test21@mail.com', ''),
(3, 'projectmail@gmail.com', 'Pending'),
(4, 'projectmail2906@gmail.com', 'Pending'),
(5, 'projectmail@gmail.com', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `orrs_train`
--

CREATE TABLE `orrs_train` (
  `id` int(20) NOT NULL,
  `name` varchar(200) NOT NULL,
  `route` varchar(200) NOT NULL,
  `current` varchar(200) NOT NULL,
  `destination` varchar(200) NOT NULL,
  `time` varchar(200) NOT NULL,
  `departure_date` date NOT NULL,
  `arrival_date` date NOT NULL,
  `arrival_time` time NOT NULL,
  `passengers` varchar(200) NOT NULL,
  `number` varchar(200) NOT NULL,
  `fare` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orrs_train`
--

INSERT INTO `orrs_train` (`id`, `name`, `route`, `current`, `destination`, `time`, `departure_date`, `arrival_date`, `arrival_time`, `passengers`, `number`, `fare`) VALUES
(1, 'Chennai Mail', 'Chennai - Thiruvananthapuram', 'Chennai Central', 'Thiruvananthapuram Central', '6:00 AM', '2025-10-20', '2025-10-20', '12:00:00', '220', 'TN-KL-001', '450'),
(3, 'Nilgiri Express', 'Chennai - Coimbatore', 'Chennai Central', 'Coimbatore Junction', '8:15 AM', '2025-10-22', '2025-10-22', '12:00:00', '195', 'TN-KL-003', '280'),
(4, 'Kanyakumari Express', 'Bangalore - Nagercoil', 'Bangalore City', 'Nagercoil Junction', '9:00 AM', '2025-10-25', '2025-10-25', '12:00:00', '210', 'TN-KL-004', '380'),
(5, 'Kovai Express', 'Chennai - Coimbatore', 'Chennai Egmore', 'Coimbatore Junction', '10:30 AM', '2025-10-28', '2025-10-28', '12:00:00', '175', 'TN-KL-005', '265'),
(6, 'Malabar Express', 'Thiruvananthapuram - Kozhikode', 'Thiruvananthapuram Central', 'Kozhikode', '11:45 AM', '2025-11-01', '2025-11-01', '12:00:00', '190', 'TN-KL-006', '310'),
(7, 'Pearl City Express', 'Chennai - Tuticorin', 'Chennai Egmore', 'Tuticorin', '1:00 PM', '2025-11-05', '2025-11-05', '12:00:00', '165', 'TN-KL-007', '420'),
(8, 'Vanchinad Express', 'Thiruvananthapuram - Ernakulam', 'Thiruvananthapuram Central', 'Ernakulam Junction', '2:30 PM', '2025-11-08', '2025-11-08', '12:00:00', '205', 'TN-KL-008', '195'),
(9, 'Madurai Express', 'Chennai - Madurai', 'Chennai Central', 'Madurai Junction', '4:00 PM', '2025-11-12', '2025-11-12', '12:00:00', '230', 'TN-KL-009', '350'),
(10, 'Alleppey Express', 'Chennai - Alleppey', 'Chennai Central', 'Alleppey', '5:45 PM', '2025-11-15', '2025-11-15', '12:00:00', '185', 'TN-KL-010', '480'),
(11, 'Palakkad Express', 'Coimbatore - Palakkad', 'Coimbatore Junction', 'Palakkad Junction', '7:15 PM', '2025-11-18', '2025-11-18', '12:00:00', '160', 'TN-KL-011', '150'),
(12, 'Tirunelveli Express', 'Chennai - Tirunelveli', 'Chennai Egmore', 'Tirunelveli Junction', '8:30 PM', '2025-11-22', '2025-11-22', '12:00:00', '195', 'TN-KL-012', '390'),
(13, 'Coimbatore Shatabdi', 'Chennai - Coimbatore', 'Chennai Central', 'Coimbatore Junction', '6:30 AM', '2025-11-25', '2025-11-25', '12:00:00', '180', 'TN-KL-013', '550'),
(14, 'Kerala Sampark Kranti', 'Thiruvananthapuram - Chennai', 'Thiruvananthapuram Central', 'Chennai Central', '9:15 PM', '2025-11-28', '2025-11-28', '12:00:00', '200', 'TN-KL-014', '520'),
(15, 'Mysore Express', 'Coimbatore - Mysore', 'Coimbatore Junction', 'Mysore Junction', '10:00 AM', '2025-12-01', '2025-12-01', '12:00:00', '170', 'TN-KL-015', '290'),
(20, 'hella', 'kalikkavilai - chennai', 'kalikkavilai', 'chennai', '08:00', '2025-10-18', '2025-10-18', '21:00:00', '400', '9999', '350'),
(22, 'yuth', 'kalikkavilai - chennai', 'kalikkavilai', 'parasalla', '20:30', '2025-10-18', '2025-10-18', '09:30:00', '400', '9999', '350');

-- --------------------------------------------------------

--
-- Table structure for table `orrs_train_tickets`
--

CREATE TABLE `orrs_train_tickets` (
  `ticket_id` int(20) NOT NULL,
  `pass_name` varchar(200) NOT NULL,
  `pass_email` varchar(200) NOT NULL,
  `pass_addr` varchar(200) NOT NULL,
  `train_name` varchar(200) NOT NULL,
  `train_no` varchar(200) NOT NULL,
  `train_dep_stat` varchar(200) NOT NULL,
  `train_arr_stat` varchar(200) NOT NULL,
  `train_fare` varchar(200) NOT NULL,
  `total_fare` decimal(10,2) NOT NULL,
  `fare_payment_code` varchar(200) NOT NULL,
  `confirmation` varchar(200) NOT NULL,
  `seat_quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orrs_train_tickets`
--

INSERT INTO `orrs_train_tickets` (`ticket_id`, `pass_name`, `pass_email`, `pass_addr`, `train_name`, `train_no`, `train_dep_stat`, `train_arr_stat`, `train_fare`, `total_fare`, `fare_payment_code`, `confirmation`, `seat_quantity`) VALUES
(1, 'Rajesh Kumar', 'rajesh.kumar@email.com', '45 MG Road, Chennai', 'Chennai Mail', 'TN-KL-001', 'Chennai Central', 'Thiruvananthapuram Central', '450', 450.00, 'TNKL0012345', 'Approved', 1),
(2, 'Priya Menon', 'priya.menon@email.com', '12 Brigade Road, Bangalore', 'Kanyakumari Express', 'TN-KL-004', 'Bangalore City', 'Nagercoil Junction', '380', 380.00, 'TNKL0012346', 'Approved', 1),
(3, 'Arun Pillai', 'arun.pillai@email.com', '78 Marine Drive, Kochi', 'Vanchinad Express', 'TN-KL-008', 'Thiruvananthapuram Central', 'Ernakulam Junction', '195', 195.00, 'TNKL0012347', 'Approved', 1),
(4, 'Lakshmi Iyer', 'lakshmi.iyer@email.com', '33 T Nagar, Chennai', 'Nilgiri Express', 'TN-KL-003', 'Chennai Central', 'Coimbatore Junction', '280', 280.00, 'TNKL0012348', 'Approved', 1),
(5, 'Vijay Nair', 'vijay.nair@email.com', '56 MG Road, Coimbatore', 'Kovai Express', 'TN-KL-005', 'Chennai Egmore', 'Coimbatore Junction', '265', 265.00, 'TNKL0012349', 'Approved', 1),
(6, 'Meera Krishnan', 'meera.krishnan@email.com', '23 Anna Salai, Madurai', 'Madurai Express', 'TN-KL-009', 'Chennai Central', 'Madurai Junction', '350', 350.00, 'TNKL0012350', 'Approved', 1),
(7, 'Suresh Pillai', 'suresh.pillai@email.com', '89 Broadway, Chennai', 'Pearl City Express', 'TN-KL-007', 'Chennai Egmore', 'Tuticorin', '420', 420.00, 'TNKL0012351', 'Approved', 1),
(8, 'Anjali Subramanian', 'anjali.subramanian@email.com', '34 Gandhipuram, Coimbatore', 'Coimbatore Shatabdi', 'TN-KL-013', 'Chennai Central', 'Coimbatore Junction', '550', 550.00, 'TNKL0012352', 'Approved', 1),
(9, 'Karthik Menon', 'karthik.menon@email.com', '67 RS Puram, Coimbatore', 'Mysore Express', 'TN-KL-015', 'Coimbatore Junction', 'Mysore Junction', '290', 290.00, 'TNKL0012353', 'Approved', 1),
(10, 'Divya Rajendran', 'divya.rajendran@email.com', '78 Palakkad Main Road, Palakkad', 'Palakkad Express', 'TN-KL-011', 'Coimbatore Junction', 'Palakkad Junction', '150', 150.00, 'TNKL0012354', 'Approved', 1),
(11, 'sajin r', 'sajin@gmail.com', '5-8-212/23-3 PERUMKUDI, FATHIMAPURAM, KOLLEMCODE', 'Chennai Mail', 'TN-KL-001', 'Chennai Central', 'Thiruvananthapuram Central', '450', 450.00, '1234', 'Approved', 1),
(12, 'rejin g j', 'rejinrejin216@gmail.com', 'poovakuzhi veedu', 'Chennai Mail', 'TN-KL-001', 'Chennai Central', 'Thiruvananthapuram Central', '450', 450.00, '1234', 'Approved', 1),
(13, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL0012345', '', 1),
(14, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL297026', 'Pending', 1),
(15, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL813604', 'Pending', 1),
(16, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL813604', '', 1),
(17, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL569989', 'Pending', 1),
(18, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL569989', '', 1),
(19, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL828449', 'Pending', 1),
(20, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL828449', '', 1),
(21, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'Nilgiri Express', 'TN-KL-003', 'Chennai Central', 'Coimbatore Junction', '280', 280.00, 'TNKL196383', 'Pending', 1),
(22, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'Nilgiri Express', 'TN-KL-003', 'Chennai Central', 'Coimbatore Junction', '280', 280.00, 'TNKL196383', '', 1),
(23, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'Nilgiri Express', 'TN-KL-003', 'Chennai Central', 'Coimbatore Junction', '280', 280.00, 'TNKL196383', '', 1),
(24, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'Nilgiri Express', 'TN-KL-003', 'Chennai Central', 'Coimbatore Junction', '280', 280.00, 'TNKL196383', '', 1),
(25, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'Nilgiri Express', 'TN-KL-003', 'Chennai Central', 'Coimbatore Junction', '280', 280.00, 'TNKL196383', '', 1),
(26, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL109208', 'Pending', 1),
(27, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 350.00, 'TNKL109208', '', 1),
(28, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 2100.00, 'TNKL878375', 'Pending', 6),
(29, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '350', 700.00, 'TNKL672715', 'Pending', 2),
(30, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '?350', 700.00, 'TNKL672715', '', 2),
(31, 'Rajesh Kumar', 'rajesh.kumar@gmail.com', '45 MG Road, Chennai', 'hella', '9999', 'kalikkavilai', 'chennai', '?350', 700.00, 'TNKL672715', '', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orrs_admin`
--
ALTER TABLE `orrs_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orrs_employee`
--
ALTER TABLE `orrs_employee`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `orrs_passenger`
--
ALTER TABLE `orrs_passenger`
  ADD PRIMARY KEY (`pass_id`);

--
-- Indexes for table `orrs_passwordresets`
--
ALTER TABLE `orrs_passwordresets`
  ADD PRIMARY KEY (`pwd_id`);

--
-- Indexes for table `orrs_train`
--
ALTER TABLE `orrs_train`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orrs_train_tickets`
--
ALTER TABLE `orrs_train_tickets`
  ADD PRIMARY KEY (`ticket_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orrs_admin`
--
ALTER TABLE `orrs_admin`
  MODIFY `admin_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orrs_employee`
--
ALTER TABLE `orrs_employee`
  MODIFY `emp_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orrs_passenger`
--
ALTER TABLE `orrs_passenger`
  MODIFY `pass_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orrs_passwordresets`
--
ALTER TABLE `orrs_passwordresets`
  MODIFY `pwd_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orrs_train`
--
ALTER TABLE `orrs_train`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `orrs_train_tickets`
--
ALTER TABLE `orrs_train_tickets`
  MODIFY `ticket_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
