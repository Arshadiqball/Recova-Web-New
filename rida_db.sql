--
-- PostgreSQL database dump
--

-- Dumped from database version 12.16 (Ubuntu 12.16-1.pgdg20.04+1)
-- Dumped by pg_dump version 15.4 (Ubuntu 15.4-2.pgdg20.04+1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Data for Name: account_type; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: activity_type; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: admin_designation; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: amount_type; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.amount_type VALUES (1, '%');
INSERT INTO public.amount_type VALUES (2, 'Amount');


--
-- Data for Name: app_banners; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.app_banners VALUES (14, '', '169773531365316291c65a8_banner.jpg', 1, 1, 0, '2023-10-19 17:08:33', NULL, 3, 8, 2, 2);
INSERT INTO public.app_banners VALUES (10, '', '16971948936529238d63b63_banner.jpg', 1, 1, 0, '2023-10-20 07:46:18', '2023-10-20 07:46:18', 2, 11, 1, 1);
INSERT INTO public.app_banners VALUES (13, '', '1697195094652924563bf75_banner.jpg', 1, 1, 0, '2023-10-20 07:49:53', '2023-10-20 07:49:53', 3, 8, 3, 2);
INSERT INTO public.app_banners VALUES (11, '', '1697194951652923c777f5b_banner.jpg', 1, 1, 0, '2023-10-20 07:50:00', '2023-10-20 07:50:00', 2, 12, 3, 1);
INSERT INTO public.app_banners VALUES (9, '', '16971879986529089ed9af0_banner.webp', 1, 1, 1, '2023-10-20 07:50:09', '2023-10-20 07:50:09', 3, 8, 3, 2);
INSERT INTO public.app_banners VALUES (8, '', '169718796165290879c1399_banner.webp', 1, 1, 0, '2023-10-20 07:50:18', '2023-10-20 07:50:18', 4, 3, 1, 2);
INSERT INTO public.app_banners VALUES (6, '', '1697187589652907054b6e0_banner.jpg', 1, 1, 0, '2023-10-20 07:50:28', '2023-10-20 07:50:28', 7, 4, 2, 2);
INSERT INTO public.app_banners VALUES (4, '', '1697187502652906aeb2c2b_banner.jpg', 1, 1, 0, '2023-10-20 07:50:43', '2023-10-20 07:50:43', 2, 12, 2, 1);
INSERT INTO public.app_banners VALUES (15, '', '169787329265337d8c48ba4_banner.jpg', 1, 1, 0, '2023-10-21 07:28:12', NULL, 0, 0, 2, 1);
INSERT INTO public.app_banners VALUES (16, '', '169787333565337db73deed_banner.jpg', 1, 1, 0, '2023-10-21 07:28:55', NULL, 2, 11, 3, 1);
INSERT INTO public.app_banners VALUES (2, '', '1697879574653396167d7c6_banner.jpg', 1, 1, 1, '2023-10-21 09:12:54', '2023-10-21 09:12:54', 2, 12, 3, 1);
INSERT INTO public.app_banners VALUES (18, '', '16978891506533bb7eea630_banner.png', 1, 1, 0, '2023-10-21 11:52:30', NULL, 0, 0, 1, 2);
INSERT INTO public.app_banners VALUES (17, '', '16978891006533bb4cae58b_banner.jpg', 1, 1, 0, '2023-10-23 05:29:04', '2023-10-23 05:29:04', 2, 12, 1, 1);


--
-- Data for Name: appointment_times; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: appointment_types; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: articles; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: aspect_of_room; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.aspect_of_room VALUES (1, 'Paint and wall coverings', 1, '2023-10-04 07:03:15', NULL);
INSERT INTO public.aspect_of_room VALUES (2, 'Lighting and electrical', 1, '2023-10-04 07:03:45', NULL);


--
-- Data for Name: attribute_type; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.attribute_type VALUES (1, 'Dropdown', 'dropdown', 1);
INSERT INTO public.attribute_type VALUES (2, 'Button', 'radio', 1);
INSERT INTO public.attribute_type VALUES (3, 'Image Selection', 'radio_image', 1);
INSERT INTO public.attribute_type VALUES (4, 'Color Box', 'radio_button_group', 1);


--
-- Data for Name: attribute_values; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: attributes; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: bad_words; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: bank; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.bank VALUES (1, 'ABCD', '2023-10-20 12:58:41', NULL);


--
-- Data for Name: bank_code_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.bank_code_types VALUES (1, 'IFSC (India)', 0, 0, 0, NULL, NULL);
INSERT INTO public.bank_code_types VALUES (2, 'SORT CODE (UK)', 0, 0, 0, NULL, NULL);
INSERT INTO public.bank_code_types VALUES (3, 'SWIFT CODE', 0, 0, 0, NULL, NULL);


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.users VALUES (92, 'Nasrullah khan', 'nasrulla@gmail.com', '+971', '122118454518', 1, '$2y$10$cR3rqr7cHsF4sdx2n/8LGOlLurK2ygxkHIXVgqAbU1HNihl5RWB3C', '2023-09-21 20:24:05', '2', 'Nasrullah', 'khan', NULL, '', NULL, NULL, '23ea93fa1baf43fc5cbfbf83e6ce6a96f0a81679e95cdfcc71e8d2329a7f3a1d', '-NetPUlwe63DLK2eobog', NULL, '2023-09-21 20:24:05', '2023-09-21 20:24:05', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (1, 'Admin', 'admin@admin.com', '971', '112233445566778899', 0, '$2y$10$ebxVsVoI50ncAjuBWd.xkemjCy.lZIqcUlvb4DAbUHIXvzEnQRhnO', NULL, '1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (89, 'test test', 'test@ymail.com', '971', '0987654', 1, '$2y$10$Lhz5U.hODzjiT9qEXcu05.cn3vFcFEqCM8om1Ga18FD6hq1PzEvV6', '2023-09-21 07:12:51', '2', 'test', 'test', NULL, '', NULL, NULL, 'f8ee60159e98f7760ee7c4e6db8eba31b08ac14d8164441aa007864d68acf844', '-Neq_Obve0XCcTxVI-PX', NULL, '2023-09-21 07:12:51', '2023-09-21 07:12:52', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (90, 'test dev', 'testdev@gmail.com', '971', '123456123', 1, '$2y$10$ilHEZrb24.2FkTE6lB4pf.Z32DVD6GHY0kNvt7A2WFtiskTDYtyCq', '2023-09-21 11:12:10', '2', 'test', 'dev', NULL, '', '1111111', NULL, 'c61ed7209587685351554e261428dbe3202b378a3d72bd93f9407b3024b82d86', '-NerRA3WkJ5444YmEDRO', NULL, '2023-09-21 11:12:10', '2023-09-22 05:55:55', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (94, 'math jo', 'mathewmdy@gmail.com', '971', '565356898989', 1, '$2y$10$zd/9su55tk0PBQu.kicoKO1T4rXZJ95tmnzNy.HuN7To5Hg1pWEX.', '2023-10-06 09:44:39', '2', 'math', 'jo', NULL, '', '1111111', NULL, '6fdeb52453b32a69000be6c23a28fb902f2e63a0848c2abd3f2da30b484de5d2', '-Ng3MzO1aX-R6CkVF1k6', NULL, '2023-10-06 09:44:39', '2023-10-12 02:00:09', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (91, 'test dev', 'test@gmail.com', '+971', '15515158485', 1, '$2y$10$//6zHeVBzEG7SY8K/KarW.mWU4hlf1E.QuDM0Rx6.V.vlr/T.221.', '2023-09-21 20:00:39', '2', 'test', 'dev', NULL, '', '', NULL, '65418d672d17fa39dab348ebd94560b997f5f97d89a407826ed622ce825487d4', '-NetK7ar21OzP28_idLy', NULL, '2023-09-21 20:00:39', '2023-09-21 21:46:08', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (88, 'diya krishna', 'diya@ymail.com', '971', '6546546', 1, '$2y$10$qA.5ab74FuGF6h/VCmzhXexOEI3VcHD9hLrwdX4DF9EL6ecNMkINC', '2023-09-20 07:06:53', '2', 'diya', 'krishna', NULL, '', '1111', NULL, 'f0568172d2af2ed828740a77c49920ae80543b5c6877dcf4b36029fd9aed9dd6', '-NelPRLzQYDmwkHU4AON', NULL, '2023-09-20 07:06:53', '2023-09-21 17:38:05', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (95, 'diya krishna', 'rusvinmerak@gmail.com', '971', '7034526952', 1, '$2y$10$LHq0gEMElN063Uq/LGciu.QCPy2hUwHNvv2xqXpoIy8LNw5LBefI.', '2023-10-06 13:35:37', '2', 'diya', 'krishna', NULL, '', '1234', NULL, '6602d0b1e5ed9000a68a78a74b0d1318d17b813db589e6b687736eb6726a95ea', '-Ng4BqeUyXILZ-Rf9SZ0', NULL, '2023-10-06 13:35:37', '2023-10-23 05:45:10', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, '2bd5b742731ca07a9c58eb838a2c29dd63d86b07dcbc82510c6630a9fc1ca1fb', '2023-10-23 04:27:54', 1111, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (98, 'John Doe', 'a@a.com', '971', '918181812', 1, '$2y$10$WRBJDTHfoTXbJrn5by1YI.0RL1.02f3UhjPqu8zyhcoUcUscOSidG', '2023-10-14 12:28:46', '2', 'John', 'Doe', NULL, '', '', NULL, '370a6bf4e8fc27298bd934aa3ab6aaa6424c4f02b86492f6bb1cd4000930797a', '-Ngi9GQIUoSlzlvAd5NX', NULL, '2023-10-14 12:28:46', '2023-10-16 05:52:34', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (99, 'Jay Sharma', 'jay@gmail.com', '971', '828288228', 1, '$2y$10$obGOuWbCBgFFuzuLdjCCX.bOhFJxoR0XM2RW1Ku/0beIOfwpq90Eq', '2023-10-16 05:53:47', '2', 'Jay', 'Sharma', NULL, '', '', NULL, '77cf940560d48c2140780bca39f93370244a2c77e2939648f491a2010c995533', '-Ngr22B2pPRAB91DHKit', NULL, '2023-10-16 05:53:47', '2023-10-16 08:29:50', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (100, 'Rohit Kumar', 'r@r.com', '91', '827277176', 1, '$2y$10$QlMoyObgF4lxbEx5pCS1C.HRRwim2HSOKmoXAjfubj.9E7l8Y2cRm', '2023-10-16 08:31:28', '2', 'Rohit', 'Kumar', NULL, '', '1111', NULL, 'abc2489b52844c9a1bb3af8d0d51e6a708c081d87d447f4a5671ecb82e3d2540', '-Ngrb7oRGtCGUfbclca6', NULL, '2023-10-16 08:31:28', '2023-10-17 05:26:54', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (97, 'Sam Kumar', 'sam@gmail.com', '971', '9282828717', 1, '$2y$10$CBVnFOMKDNf9Qvw/1BIlzeQeq44IYOScwmQpbt./1QQ3UoLEsh966', '2023-10-13 13:10:18', '2', 'Sam', 'Kumar', NULL, '', '', NULL, '072f01de26f11dbda1d9d1e0a1c81800324d58d27498a85c7729d48456a46d0e', '-Ngd9B9cVwxAUBxt9Vq_', NULL, '2023-10-13 13:10:18', '2023-10-14 11:18:24', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (101, 'Asad Nazir', 'asadnazir289@gmail.com', '971', '3441560319', 1, '$2y$10$J2m2BbIcFId1vHIwuqQ.sO3xq9QDtWFn2qtaVcKAwh6vbTPA1V57i', '2023-10-17 06:50:19', '2', 'Asad', 'Nazir', NULL, '', NULL, NULL, '4c35f4b52b19b097ff6c70ff64bea38e03350c341aafc917d130b391a241ce59', '-NgwOZvI234OOEypl4Ec', NULL, '2023-10-17 06:50:19', '2023-10-17 06:50:19', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (102, 'Sumit Kumar', 'sumit@gmail.com', '971', '7034526951', 1, '$2y$10$oNXvWCXfmaUQmDbViTl/2Orn6Sviih6UPUZxaK0YWWHYHEy5tmTvS', '2023-10-17 13:01:56', '2', 'Sumit', 'Kumar', NULL, '', '1111', NULL, '9001193a6ab28c4ce37ee562faf425afc3f296c2625bb3da5aeabf4711dbe209', '-NgxiNY9_W6Sp0hSlr14', NULL, '2023-10-17 13:00:50', '2023-10-17 13:01:59', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (106, 'Nemai AdOne', 'ad1@mailinator.com', '971', '64747474747', 0, '$2y$10$//GUYzm/GdvQyvUYnwHl0uRmdE/ExYYej5BD2f0NPiYN3BynjTJhO', NULL, '2', NULL, NULL, '169772147865312c867dc5d.png', NULL, NULL, NULL, NULL, NULL, NULL, '2023-10-19 13:17:58', NULL, 0, 0, 0, 0, 1, 0, NULL, NULL, 0, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, 'Nemai AdOne', 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (118, 'rusvin', 'rusvinaroor@gmail.com', '971', '223232323', 1, '$2y$10$7JnOXrBmRwWYCzxkzuXl0O4iX54sHhH2DWxzqhnuSpCwoasemW2HC', NULL, '3', '', '', '/uploads/company/65327a7b0ccd1_1697806971.jpg', NULL, NULL, NULL, NULL, NULL, NULL, '2023-10-20 13:02:51', '2023-10-20 13:30:45', 1, 1, 2, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 1, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (87, 'Builder''s Choice', 'builderschoice@yopmail.com', '971', '01213456789', 1, '$2y$10$5GkvyuuaJXdvl9Tpp4pv5ObWoDdKYvOW3askRGJbX1SEKzQj4x4J2', NULL, '3', '', '', '169114664164ccd9916cc87.png', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-04 10:57:21', '2023-10-20 11:01:14', 1, 1, 1, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 1, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (86, 'Home Builders', 'home@gmail.com', '971', '2323232', 1, '$2y$10$5u.exQ6W.yKZx7s3sX/EAeA6K5TXe7bZPm5Syu6tfQuC/eFyv5uVu', NULL, '3', '', '', '169114199564ccc76b39dd7.png', NULL, NULL, NULL, NULL, NULL, NULL, '2023-08-04 09:39:55', '2023-10-20 14:02:59', 1, 1, 1, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 1, NULL, 0, NULL, 1, NULL, 0, '327e0a40862cebf181a06033132cb462961c22b456c90e8777bc9c9faccccf34', '2023-10-20 05:45:59', NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (103, 'Mohit Kumar', 'mohit@gmail.com', '971', '7034526922', 1, '$2y$10$5VZys8r1PNloJrNg2J6lmu0ItKZdeANIFjC9nRsH8RmbDse3soeVO', '2023-10-17 13:02:21', '2', 'Mohit', 'Kumar', NULL, '', '1111', NULL, 'b1a4e8229829831b7ae2f00a8d5d50c15462adf97cd2af91207dda1712543ac4', '-Ngxiikr1SIEQHCdaekQ', NULL, '2023-10-17 13:02:21', '2023-10-17 13:02:26', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (104, 'Jatin Kumar', 'jatin@gmail.com', '971', '7034526422', 1, '$2y$10$fwzKyDoKQsNAihg8xN2BNuiFla2rQLnAfzZa.G8gupXb25OQ1uKxu', '2023-10-17 13:03:57', '2', 'Jatin', 'Kumar', NULL, '', '1111', NULL, '3bfbb293afc636cdd6244bfb0d3212962689a10879194403196817d602261c3e', '-Ngxj55q1yw93ii-nUBX', NULL, '2023-10-17 13:03:57', '2023-10-17 13:04:06', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (93, 'Rohit Kaushal', 'sunil@gmail.com', '92', '3028066301', 1, '$2y$10$do3u5zg3oX8TRz.US7cQZe.UuBKTyFmONFb4j/i98hMe.Abfa7o4W', '2023-09-22 06:51:47', '2', 'Rohit', 'Kaushal', '1697636869652fe20560973.jpg', NULL, 'do17nM4-Qy6kfYbaIFlR8O:APA91bGaHS2ZLLUzk2rDEZJZd1KXHLMWTc-zPNMOO4WHoPhScYh0ndSqRDJNYC3_9o3o1Zv8AwuW6FHgaf5lYANeiIjuNxHuDKzUgITyPsNPCJfnOjI6W5f23R-QNkxLNwisZZvVAbx1', NULL, '6515be815974c5e9d35a52a18c076c9d14dcb31af9bc8fc234eac4b0d479d12a', '-Neve9gadl1YljTQMVhR', NULL, '2023-09-22 06:51:47', '2023-10-25 05:02:13', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, '440a57a00a7a8f422a02891a356b3e8641f768f484be19586080cf192a350cde', '2023-10-23 09:34:14', 1111, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '92', '3028066301');
INSERT INTO public.users VALUES (105, 'Asad Nazir', 'asad@gmail.com', '971', '3441560315', 1, '$2y$10$Sl8Q44.BZizWspzXzu5gluuYkbOAIrhXZPtjta3.aEmxOv1xihFka', '2023-10-18 08:05:28', '2', 'Asad', 'Nazir', NULL, '', 'android', NULL, 'e9ee1ef99a1dcfc2d19a4255d5dbd02062a0a3529a9be4c2f96ee368bd8254fd', '-Nh0oMUV5OpmfkqnZCZX', NULL, '2023-10-18 08:05:28', '2023-10-23 07:32:33', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (107, 'Nemai AndOne', 'and1@mailinator.com', '91', '9832831811', 1, '$2y$10$oFNxn4b4vf.z1qezx2SlGOU9CRlohkQyYLi02UGmo/O6wjqY4FoPq', '2023-10-19 14:12:54', '2', 'Nemai', 'AndOne', NULL, '', 'fqZo-HsYQmmVOqq4mVvMZL:APA91bFUiL2L87fNs4IzD09H2hnafbXjLGBSoQa6n9Xv8IfuKhtnN7z3MfQ6INUs0qmt4FEEoxtgL5MYZ8CvVfdsK01ZX3sWCg1Ti72gT9A8noswvJ4BeyM8F6k9PvvAIcZULxxAUWP-', NULL, 'd2a841b9fec7c22ab36e098b188b07040149a76947a454d61f2b43171f3e3caf', '-Nh7H2doMTX2OFLVX5ve', NULL, '2023-10-19 14:12:54', '2023-10-23 05:26:19', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (108, 'Hamid Iqbal', 'razahamid34@gmail.com', '92', '3441562554', 1, '$2y$10$dNxkTd2nDdPIqBL8oH67j.CwDoXdDfarQuG0JIHOSprKsDa5QAJVO', '2023-10-20 05:32:44', '2', 'Hamid', 'Iqbal', NULL, '', NULL, NULL, '4b2ebf512594f9ab48c85c1adc3fd0d1f4ca99fd9d1192bb9fd22688f41159b3', '-NhAZ_equf1nsjrA5neW', NULL, '2023-10-20 05:32:44', '2023-10-20 05:32:44', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (109, 'social 1', 'aamir1111@gmail.com', NULL, '0', 0, '$2y$10$HELr5cQ6Bx5FuAlr2Al96OwlgfXE9VAJWT3/wp08geJ.OmeDvxoeS', '2023-10-20 06:02:50', '2', 'social 1', '', NULL, NULL, '1111', 'postman', '223313522f09c54c4acb9b97315f6a5b0776b44563ff92239db37cc8404c5dde', '-NhAfTa4Cm2xH1UOtFs4', NULL, '2023-10-20 06:02:50', '2023-10-20 06:18:53', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (115, 'Nemai Biswas II Software Tester', 'nemai@dxbusinessgroup.com', '91', '9832831812', 1, '$2y$10$Wby1TUEDJwmOQBDwZdWFFurHn8z5PHgMg0T9EAYpZMZLw.82m.yfK', '2023-10-20 07:53:36', '2', 'Nemai Biswas II Software Tester', '', NULL, NULL, '', 'android', '0fe0c8fb6d5bdad9b635b4218f37dcc1739561527e48f571187d90e6589ac04e', '-NhB3p9-9ObW9d3kLhnQ', NULL, '2023-10-20 07:53:36', '2023-10-23 05:10:51', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, '1ff9a09d00754220232142a713eb3bd760e35ebc150e2dc8ef23ce9df4379622', '2023-10-23 05:10:51', 1111, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '91', '9832831812');
INSERT INTO public.users VALUES (110, 'anil navis', 'anilnavis@gmail.com', '971', '546494948', 1, '$2y$10$exbIXb/izXIdJIASirhAmeWYLbFcxYJSAqUqSN.2hh9HRc.oDipLW', '2023-10-20 06:10:07', '2', 'anil', 'navis', NULL, '', '', NULL, 'c12d712e4278bd7c3066eb98df4e869b789e95336f70ca3836a3aace317612a7', '-NhAh8UULc4eobJeGzyF', NULL, '2023-10-20 06:10:07', '2023-10-20 10:29:01', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (96, 'Sameer Kumar', 'sameer@gmail.com', '971', '9282828281', 1, '$2y$10$8oKyWEVD/KkFWa334DnZIu79EwaiICXrD9m1vXktnCR5/kPPXsJ5a', '2023-10-11 11:43:07', '2', 'Sameer', 'Kumar', '1697541093652e6be5b43b6.png', '', '', NULL, '98c47fab46f8c128da0d0eb95160f19c78ee89f2d8434256e0c0bca8bf3aafe4', '-NgTY2W3SGJh1t71vTcn', NULL, '2023-10-11 11:43:07', '2023-10-23 05:26:27', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, '', NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, '', '2023-10-20 10:26:29', 0, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (111, 'Ayush Katyal', 'katyalayush32@gmail.com', NULL, '0', 0, '$2y$10$wz0nYyZ1j8GEfwY2tMR0SuZ72tUaDnQRdv0H3DVyCbBodCfC4YFNC', '2023-10-20 06:36:46', '2', 'Ayush Katyal', '', NULL, NULL, 'dSvI9Y4TRKehPZ-7OmpqVc%3AAPA91bGmHYgaAH0QEjxiAlZu9qmEnX7VJCkjFj9bctvV4KJKrvkf2j82E7c0QZJF5tFLXk7lUQk2aUCZfzM54vsuuXi5uNQnKnoMyQUah7M-I-5ycBYvHKLMO1DqWXrkwxggQfqehcCJ', 'android', 'a2a0c6aa7b294fe575f6e6701c8d053f1a2d8440e9f99dff4a704960beba19b2', '-NhAnEcou8beOK2GV_Ld', NULL, '2023-10-20 06:36:46', '2023-10-20 06:36:46', 0, 0, 0, 0, 0, 1, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (116, 'Ayush Katyal', 'katyalayush32@gmail.com', '971', '5484548044', 1, '$2y$10$/40krwEAPxvxVre2AMl.o.VwdR.ioPrkZKWW8puxPrQwdLTSZs89q', '2023-10-20 08:15:29', '2', 'Ayush Katyal', '', NULL, NULL, 'eumvLoVvTiWKTHdpOgbqLA:APA91bHJur1nERsBRxeU-0C03zUbvDS4f6j_53Kohn9vgDis6Zc6aEzWSeOfjEBtnIEdG1ivKv0QxrvWiNdBYWdx_GGzI8Z6x1mU3Jz95nTcLTXmCDZ6oY39N0osqlgYv2Z2Ce42mP9a', 'android', '7c80bcb6f12918a54634563265f263e95aad63486c77f7b7fdeb9d6c31c85c91', '-NhB8pihm44NpsHy7DpW', NULL, '2023-10-20 08:15:29', '2023-10-20 11:03:40', 0, 0, 0, 0, 0, 1, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '971', '5484548044');
INSERT INTO public.users VALUES (114, 'DX App', 'appdx0911@gmail.com', NULL, '0', 0, '$2y$10$h5OY.rSkAFvCJpGR1BwjpevpMcpgASgiMRV0rwvkHiieC7556IWcG', '2023-10-20 07:51:35', '2', 'DX App', '', NULL, NULL, '', 'android', 'd1d3fca5e2b8b152500370b669a89259368747736f61fc6d83a7a02bf9ee95c7', '-NhB3Mi_UwK5-hRDaRq4', NULL, '2023-10-20 07:51:35', '2023-10-20 07:53:28', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (112, 'Ayush Katyal', 'katyalayush32@gmail.com', NULL, '0', 0, '$2y$10$579CdcKqk34VisWUOv7lZeFCbYM7lFHyaIB.h4Pzj/O.YXYJ9KVu.', '2023-10-20 06:38:47', '2', 'Ayush Katyal', '', NULL, NULL, '', 'android', 'f857666c7880e1cdc8336f97f7f4faf9f89264ae06138c6679e45c540cf7e6f5', '-NhAnh8ppaEOb07LE8xM', NULL, '2023-10-20 06:38:47', '2023-10-20 06:43:35', 0, 0, 0, 0, 0, 1, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (120, 'Ayush Katyal', 'katyalayush32@gmail.com', '971', '94946118180', 1, '$2y$10$QMaIOIoy0s4bgqJobuQ.eurPH2PkUbxxVo..L1mYysSwaWB3WrHNG', '2023-10-23 09:36:47', '2', 'Ayush Katyal', '', NULL, NULL, 'eumvLoVvTiWKTHdpOgbqLA:APA91bHJur1nERsBRxeU-0C03zUbvDS4f6j_53Kohn9vgDis6Zc6aEzWSeOfjEBtnIEdG1ivKv0QxrvWiNdBYWdx_GGzI8Z6x1mU3Jz95nTcLTXmCDZ6oY39N0osqlgYv2Z2Ce42mP9a', 'android', '3bb07d3a70ef0b7cc0bf2493356c382c5916aa7e9ee07f1246e7f523f2a8dd95', '-NhQtCtGLmtYVYI-LsEB', NULL, '2023-10-23 09:36:47', '2023-10-23 11:16:41', 0, 0, 0, 0, 1, 0, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '971', '94946118180');
INSERT INTO public.users VALUES (113, 'Ayush Katyal', 'katyalayush32@gmail.com', NULL, '0', 0, '$2y$10$W48Z..N16ZxCP7MMZ5e4ZOwaek6YqWaOF0xC7H3MjkX7b1G60NUcO', '2023-10-20 06:43:42', '2', 'Ayush Katyal', '', NULL, NULL, '', 'android', '076ef90fd2b93ff71dd57bdc73bb64c06c9d4d05519e0cfc0d03f00dd04b3878', '-NhAopCqy1tGZelMTfrI', NULL, '2023-10-20 06:43:42', '2023-10-20 08:15:23', 0, 0, 0, 0, 0, 1, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '', '');
INSERT INTO public.users VALUES (119, 'Ayush Katyal', 'katyalayush32@gmail.com', '971', '9484818154', 1, '$2y$10$pz1l1mFHcuJR.TCqJRwecuBntFaoe34MfwZGiOPDEisXqUSAxv.cC', '2023-10-23 06:41:27', '2', 'Ayush Katyal', '', NULL, NULL, '', 'android', '52a28141e6d2a47b215dafb0fdd15b733b2704439aaf6622cbfe9570fac7d933', '-NhQG4aRXitlstmoFAae', NULL, '2023-10-23 06:41:27', '2023-10-23 09:36:16', 0, 0, 0, 0, 0, 1, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '971', '9484818154');
INSERT INTO public.users VALUES (117, 'Ayush Katyal', 'katyalayush32@gmail.com', '91', '84019190084', 1, '$2y$10$vm5Y/t6/kBuLzf8.0/5FV.2lmK5N5.HE0ICe0UPX4yG6OlarhfYWa', '2023-10-20 11:04:45', '2', 'Ayush Katyal', '', NULL, NULL, '', 'android', 'b3f888df6bc17d7b1b0a4499b88b6c4a16c787cf949c5c3dbe01569756927c09', '-NhBk_J-jEhAA6fUZgQt', NULL, '2023-10-20 11:04:45', '2023-10-23 06:41:08', 0, 0, 0, 0, 0, 1, NULL, NULL, 1, NULL, NULL, 0, 0, 0, NULL, 0, NULL, 0, NULL, 1, NULL, 0, NULL, NULL, NULL, 999999, 1, 0, NULL, 0, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, 0, NULL, 0, '91', '84019190084');


--
-- Data for Name: bank_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.bank_details VALUES (2, '0', '', 0, '', '', '', NULL, NULL, 0, 87, '2023-08-04 10:57:21', '2023-08-04 10:57:21', NULL);
INSERT INTO public.bank_details VALUES (3, '0', '', 0, '', '', '', NULL, NULL, 0, 118, '2023-10-20 13:02:51', '2023-10-20 13:30:45', NULL);
INSERT INTO public.bank_details VALUES (1, '1', '12113', 0, '33131313', '2113', 'asas', NULL, NULL, 1, 86, '2023-08-04 09:39:55', '2023-10-20 14:01:00', NULL);


--
-- Data for Name: block_users; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: brand; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.brand VALUES (1, 'Flameco', 0, '/uploads/brand/64ccdbaba47f4_1691147179.jpg', 1, '2023-08-04 11:06:19', '2023-08-04 11:06:19', 0);
INSERT INTO public.brand VALUES (2, 'CNL', 0, '/uploads/brand/64ccdbc2b5baf_1691147202.jpg', 1, '2023-08-04 11:06:42', '2023-08-04 11:06:42', 0);
INSERT INTO public.brand VALUES (3, 'Arad', 0, '/uploads/brand/64ccdbd585edd_1691147221.jpg', 1, '2023-08-04 11:07:01', '2023-08-04 11:07:01', 0);
INSERT INTO public.brand VALUES (4, 'Arkan Building Materials Company PJSC', 0, '/uploads/brand/64cce000d1b76_1691148288.jpg', 1, '2023-08-04 11:14:35', '2023-08-04 11:24:48', 0);
INSERT INTO public.brand VALUES (5, 'Teba Cement', 0, '/uploads/brand/64cce02572ea5_1691148325.jpg', 1, '2023-08-04 11:25:25', '2023-08-04 11:25:25', 0);
INSERT INTO public.brand VALUES (6, 'Jotun Paints', 0, '/uploads/brand/64cce1c236a86_1691148738.jpg', 1, '2023-08-04 11:32:18', '2023-08-04 11:32:18', 0);
INSERT INTO public.brand VALUES (7, 'ALAS', 0, '/uploads/brand/64cce39f03cf2_1691149215.jpg', 1, '2023-08-04 11:40:15', '2023-08-04 11:40:15', 0);
INSERT INTO public.brand VALUES (8, 'Arminox Gulf Fzc', 0, NULL, 1, '2023-08-04 11:51:13', '2023-08-04 11:51:13', 0);
INSERT INTO public.brand VALUES (9, 'Dalmia', 0, '/uploads/brand/65322235ce7ee_1697784373.png', 1, '2023-10-20 06:46:13', '2023-10-20 06:46:13', 0);


--
-- Data for Name: breeds; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: cart; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.cart VALUES (41, 13, 19, 1, 108, 0, '926335654f806901', '2023-10-20 06:53:06', '2023-10-20 07:07:14');
INSERT INTO public.cart VALUES (54, 12, 18, 1, 120, 0, 'f95b7915cc34bc56', '2023-10-21 11:38:09', '2023-10-23 11:16:41');
INSERT INTO public.cart VALUES (57, 12, 18, 9, 105, 0, '2636579fb9c3348f', '2023-10-23 18:58:53', '2023-10-23 18:58:59');
INSERT INTO public.cart VALUES (14, 10, 11, 1, 94, 0, '13fde6536645ec11', '2023-10-12 05:05:05', '2023-10-12 05:05:05');


--
-- Data for Name: cart_food; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: category; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.category VALUES (1, 'Builders', NULL, NULL, 0, 0, 1, 1, 1, 1, '2023-08-04 09:40:45', '2023-08-04 11:02:10', 'builders', 0);
INSERT INTO public.category VALUES (2, 'Sofas', '/uploads/category/65213a7f17def_1696676479.jpg', NULL, 0, 1, 0, 1, 1, 1, '2023-08-04 11:01:33', '2023-10-07 11:01:19', 'sofas', 1);
INSERT INTO public.category VALUES (3, 'Steel', '/uploads/category/65213b2f0d2e6_1696676655.jpg', NULL, 0, 1, 0, 2, 1, 1, '2023-08-04 11:01:52', '2023-10-07 11:04:15', 'steel', 2);
INSERT INTO public.category VALUES (6, 'Tiles', '/uploads/category/65213b996cd4c_1696676761.jpg', NULL, 0, 1, 0, 5, 1, 1, '2023-08-04 11:03:01', '2023-10-07 11:06:01', 'tiles', 2);
INSERT INTO public.category VALUES (4, 'Bricks', '/uploads/category/65213bf3e2828_1696676851.jpg', NULL, 0, 1, 0, 3, 1, 1, '2023-08-04 11:02:26', '2023-10-07 11:07:31', 'bricks', 2);
INSERT INTO public.category VALUES (5, 'Blocks', NULL, NULL, 0, 1, 0, 4, 1, 1, '2023-08-04 11:02:46', '2023-10-07 11:21:37', 'blocks', 2);
INSERT INTO public.category VALUES (7, 'Paints', NULL, NULL, 0, 1, 0, 6, 1, 1, '2023-08-04 11:32:34', '2023-10-07 11:21:56', 'paints', 2);
INSERT INTO public.category VALUES (8, 'Beds', '/uploads/category/6521409868898_1696678040.jpg', NULL, 0, 1, 0, 2, 1, 1, '2023-10-07 11:25:05', '2023-10-07 11:27:20', 'beds', 1);
INSERT INTO public.category VALUES (9, 'Cement', '/uploads/category/6532208e9419e_1697783950.png', NULL, 0, 1, 0, 5, 1, 1, '2023-10-20 06:39:10', '2023-10-20 06:39:10', 'cement', 2);
INSERT INTO public.category VALUES (10, 'Aggregates', '/uploads/category/653226ad2c6ed_1697785517.png', NULL, 0, 1, 0, 10, 1, 1, '2023-10-20 07:05:17', '2023-10-20 07:05:17', 'aggregates', 2);


--
-- Data for Name: cities; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.cities VALUES (1, 'JLT', 1, 1, 1, 1, 1, 0, '2023-08-04 09:30:59', '2023-08-04 11:30:15');
INSERT INTO public.cities VALUES (2, 'Garden', 1, 1, 1, 1, NULL, 0, '2023-08-04 11:30:29', '2023-08-04 11:30:29');
INSERT INTO public.cities VALUES (3, 'Marina', 1, 1, 1, 1, NULL, 0, '2023-08-04 11:31:11', '2023-08-04 11:31:11');
INSERT INTO public.cities VALUES (4, 'Jebel Ali', 1, 1, 1, 1, NULL, 0, '2023-08-04 11:32:24', '2023-08-04 11:32:24');
INSERT INTO public.cities VALUES (5, 'Al Baraha', 1, 1, 1, 1, NULL, 0, '2023-08-04 11:33:31', '2023-08-04 11:33:31');
INSERT INTO public.cities VALUES (6, 'Al Buteen', 1, 1, 1, 1, NULL, 0, '2023-08-04 11:35:06', '2023-08-04 11:35:06');


--
-- Data for Name: posts; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_comments; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: comment_likes; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: comment_taged_users; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: contact_us; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: contact_us_settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.contact_us_settings VALUES (1, 'MODA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);


--
-- Data for Name: country; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.country VALUES (1, 'United Arab Emirates', '971', '971', '1', '2023-08-04 09:30:42', NULL, 0);


--
-- Data for Name: coupon; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.coupon VALUES (1, 'TEST', 'TEST', '2023-12-31 00:00:00', 10, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'HUJK100', 1, 0, 1, '2023-10-18 12:15:10', '2023-10-18 12:25:08', 1, '2023-10-17 00:00:00', 10);


--
-- Data for Name: coupon_category; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.coupon_category VALUES (2, 1, 2);


--
-- Data for Name: coupon_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.coupon_histories VALUES (1, 18, 1, 93, 'HUJK100', 66, '2023-10-19 06:13:09', '2023-10-19 06:13:09');


--
-- Data for Name: coupon_products; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: current_project_status; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: db_notifications; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.db_notifications VALUES (1, 'Order', NULL, 1, 'Order', '"{\"related_id\":1,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 09:27:38', '2023-10-11 09:27:38');
INSERT INTO public.db_notifications VALUES (2, 'Order', NULL, 2, 'Order', '"{\"related_id\":2,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 09:28:52', '2023-10-11 09:28:52');
INSERT INTO public.db_notifications VALUES (3, 'Order', NULL, 3, 'Order', '"{\"related_id\":3,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 09:33:52', '2023-10-11 09:33:52');
INSERT INTO public.db_notifications VALUES (4, 'Order', NULL, 4, 'Order', '"{\"related_id\":4,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 10:00:34', '2023-10-11 10:00:34');
INSERT INTO public.db_notifications VALUES (5, 'Order', NULL, 5, 'Order', '"{\"related_id\":5,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 10:06:59', '2023-10-11 10:06:59');
INSERT INTO public.db_notifications VALUES (6, 'Order', NULL, 6, 'Order', '"{\"related_id\":6,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 10:17:26', '2023-10-11 10:17:26');
INSERT INTO public.db_notifications VALUES (7, 'Order', NULL, 7, 'Order', '"{\"related_id\":7,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 11:47:20', '2023-10-11 11:47:20');
INSERT INTO public.db_notifications VALUES (8, 'Order', NULL, 8, 'Order', '"{\"related_id\":8,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 11:49:41', '2023-10-11 11:49:41');
INSERT INTO public.db_notifications VALUES (9, 'Order', NULL, 9, 'Order', '"{\"related_id\":9,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-11 13:51:14', '2023-10-11 13:51:14');
INSERT INTO public.db_notifications VALUES (10, 'Order', NULL, 10, 'Order', '"{\"related_id\":10,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-13 13:27:25', '2023-10-13 13:27:25');
INSERT INTO public.db_notifications VALUES (11, 'Order', NULL, 11, 'Order', '"{\"related_id\":11,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-14 12:38:41', '2023-10-14 12:38:41');
INSERT INTO public.db_notifications VALUES (12, 'Order', NULL, 12, 'Order', '"{\"related_id\":12,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-14 14:41:46', '2023-10-14 14:41:46');
INSERT INTO public.db_notifications VALUES (13, 'Order', NULL, 13, 'Order', '"{\"related_id\":13,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-18 07:38:16', '2023-10-18 07:38:16');
INSERT INTO public.db_notifications VALUES (14, 'Order', NULL, 14, 'Order', '"{\"related_id\":14,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-18 11:23:00', '2023-10-18 11:23:00');
INSERT INTO public.db_notifications VALUES (15, 'Order', NULL, 15, 'Order', '"{\"related_id\":15,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-18 11:40:10', '2023-10-18 11:40:10');
INSERT INTO public.db_notifications VALUES (16, 'Order', NULL, 16, 'Order', '"{\"related_id\":16,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-18 11:46:14', '2023-10-18 11:46:14');
INSERT INTO public.db_notifications VALUES (17, 'Order', NULL, 17, 'Order', '"{\"related_id\":17,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-18 11:50:40', '2023-10-18 11:50:40');
INSERT INTO public.db_notifications VALUES (18, 'Order', NULL, 18, 'Order', '"{\"related_id\":18,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-19 06:13:09', '2023-10-19 06:13:09');
INSERT INTO public.db_notifications VALUES (19, 'Order', NULL, 19, 'Order', '"{\"related_id\":19,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-19 11:55:29', '2023-10-19 11:55:29');
INSERT INTO public.db_notifications VALUES (20, 'Order', NULL, 20, 'Order', '"{\"related_id\":20,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-19 11:57:51', '2023-10-19 11:57:51');
INSERT INTO public.db_notifications VALUES (21, 'Order', NULL, 21, 'Order', '"{\"related_id\":21,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-19 12:06:47', '2023-10-19 12:06:47');
INSERT INTO public.db_notifications VALUES (22, 'Order', NULL, 22, 'Order', '"{\"related_id\":22,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-19 12:14:10', '2023-10-19 12:14:10');
INSERT INTO public.db_notifications VALUES (23, 'Order', NULL, 23, 'Order', '"{\"related_id\":23,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-19 12:16:40', '2023-10-19 12:16:40');
INSERT INTO public.db_notifications VALUES (24, 'Order', NULL, 24, 'Order', '"{\"related_id\":24,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 06:15:20', '2023-10-20 06:15:20');
INSERT INTO public.db_notifications VALUES (25, 'Order', NULL, 25, 'Order', '"{\"related_id\":25,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 07:58:44', '2023-10-20 07:58:44');
INSERT INTO public.db_notifications VALUES (26, 'Order', NULL, 26, 'Order', '"{\"related_id\":26,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 08:08:16', '2023-10-20 08:08:16');
INSERT INTO public.db_notifications VALUES (27, 'Order', NULL, 27, 'Order', '"{\"related_id\":27,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 10:13:21', '2023-10-20 10:13:21');
INSERT INTO public.db_notifications VALUES (28, 'Order', NULL, 28, 'Order', '"{\"related_id\":28,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 10:27:24', '2023-10-20 10:27:24');
INSERT INTO public.db_notifications VALUES (29, 'Order', NULL, 29, 'Order', '"{\"related_id\":29,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 12:05:07', '2023-10-20 12:05:07');
INSERT INTO public.db_notifications VALUES (30, 'Order', NULL, 30, 'Order', '"{\"related_id\":30,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-20 12:07:20', '2023-10-20 12:07:20');
INSERT INTO public.db_notifications VALUES (31, 'Order', NULL, 31, 'Order', '"{\"related_id\":31,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-21 09:01:14', '2023-10-21 09:01:14');
INSERT INTO public.db_notifications VALUES (32, 'Order', NULL, 32, 'Order', '"{\"related_id\":32,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-21 09:03:15', '2023-10-21 09:03:15');
INSERT INTO public.db_notifications VALUES (33, 'Order', NULL, 33, 'Order', '"{\"related_id\":33,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-23 06:10:03', '2023-10-23 06:10:03');
INSERT INTO public.db_notifications VALUES (34, 'Order', NULL, 34, 'Order', '"{\"related_id\":34,\"related_to\":\"Order\",\"title\":\"Order received\",\"message\":\"New Order received\"}"', NULL, '2023-10-23 06:34:45', '2023-10-23 06:34:45');


--
-- Data for Name: deligates; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: designations; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: division; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.division VALUES (1, 'Furniture', '/uploads/category/651fe3e291230_1696588770.jpg', NULL, 0, 1, 0, 1, 1, 1, '2023-10-06 10:39:30', '2023-10-06 10:39:30', 'furniture');
INSERT INTO public.division VALUES (2, 'Building Material', '/uploads/category/651fe4730c3f8_1696588915.jpg', NULL, 0, 1, 0, 2, 1, 1, '2023-10-06 10:41:55', '2023-10-06 10:41:55', 'building-material');


--
-- Data for Name: doctor_calender_temps; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: doctor_calenders; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: doctors; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: doggy_play_time_dates; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: doggy_play_time_temp_bookings; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: enquiry; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.enquiry VALUES (1, 95, 2, 1, '2023-10-09 11:26:08', '2023-10-09 11:26:08');
INSERT INTO public.enquiry VALUES (2, 101, 1, 1, '2023-10-17 15:16:20', '2023-10-17 15:16:20');
INSERT INTO public.enquiry VALUES (3, 105, 3, 1, '2023-10-18 16:03:03', '2023-10-18 16:03:03');
INSERT INTO public.enquiry VALUES (4, 105, 4, 1, '2023-10-18 16:13:31', '2023-10-18 16:13:31');
INSERT INTO public.enquiry VALUES (5, 105, 2, 1, '2023-10-18 16:13:40', '2023-10-18 16:13:40');
INSERT INTO public.enquiry VALUES (6, 105, 3, 1, '2023-10-18 16:19:31', '2023-10-18 16:19:31');
INSERT INTO public.enquiry VALUES (7, 105, 3, 1, '2023-10-18 16:20:25', '2023-10-18 16:20:25');
INSERT INTO public.enquiry VALUES (8, 105, 3, 1, '2023-10-18 19:50:23', '2023-10-18 19:50:23');
INSERT INTO public.enquiry VALUES (9, 105, 3, 1, '2023-10-18 19:51:17', '2023-10-18 19:51:17');
INSERT INTO public.enquiry VALUES (10, 105, 3, 1, '2023-10-18 20:07:56', '2023-10-18 20:07:56');
INSERT INTO public.enquiry VALUES (11, 105, 3, 1, '2023-10-18 20:35:38', '2023-10-18 20:35:38');
INSERT INTO public.enquiry VALUES (12, 105, 1, 1, '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry VALUES (13, 105, 3, 1, '2023-10-19 11:11:28', '2023-10-19 11:11:28');
INSERT INTO public.enquiry VALUES (14, 107, 1, 1, '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry VALUES (15, 110, 1, 1, '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry VALUES (16, 107, 1, 1, '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry VALUES (17, 95, 1, 1, '2023-10-20 11:59:18', '2023-10-20 11:59:18');
INSERT INTO public.enquiry VALUES (18, 95, 1, 1, '2023-10-20 11:59:53', '2023-10-20 11:59:53');


--
-- Data for Name: enquiry_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.enquiry_details VALUES (1, 1, 2, 'Complete home design', '2023-10-09 11:26:08', '2023-10-09 11:26:08');
INSERT INTO public.enquiry_details VALUES (2, 1, 1, 'Project name', '2023-10-09 11:26:08', '2023-10-09 11:26:08');
INSERT INTO public.enquiry_details VALUES (3, 2, 2, 'Complete home design', '2023-10-17 15:16:20', '2023-10-17 15:16:20');
INSERT INTO public.enquiry_details VALUES (4, 2, 1, 'Project name', '2023-10-17 15:16:20', '2023-10-17 15:16:20');
INSERT INTO public.enquiry_details VALUES (5, 3, 29, '2000', '2023-10-18 16:03:03', '2023-10-18 16:03:03');
INSERT INTO public.enquiry_details VALUES (6, 3, 30, '1 - 2 year', '2023-10-18 16:03:03', '2023-10-18 16:03:03');
INSERT INTO public.enquiry_details VALUES (7, 3, 31, 'asad', '2023-10-18 16:03:03', '2023-10-18 16:03:03');
INSERT INTO public.enquiry_details VALUES (8, 3, 32, 'asad@gmail.com', '2023-10-18 16:03:03', '2023-10-18 16:03:03');
INSERT INTO public.enquiry_details VALUES (9, 3, 33, '03441560319', '2023-10-18 16:03:03', '2023-10-18 16:03:03');
INSERT INTO public.enquiry_details VALUES (10, 4, 29, '2000', '2023-10-18 16:13:31', '2023-10-18 16:13:31');
INSERT INTO public.enquiry_details VALUES (11, 4, 30, '1 - 2 year', '2023-10-18 16:13:31', '2023-10-18 16:13:31');
INSERT INTO public.enquiry_details VALUES (12, 4, 31, 'asad', '2023-10-18 16:13:31', '2023-10-18 16:13:31');
INSERT INTO public.enquiry_details VALUES (13, 4, 32, 'asad@gmail.com', '2023-10-18 16:13:31', '2023-10-18 16:13:31');
INSERT INTO public.enquiry_details VALUES (14, 4, 33, '03441560319', '2023-10-18 16:13:31', '2023-10-18 16:13:31');
INSERT INTO public.enquiry_details VALUES (15, 5, 29, '2000', '2023-10-18 16:13:40', '2023-10-18 16:13:40');
INSERT INTO public.enquiry_details VALUES (16, 5, 30, '1 - 2 year', '2023-10-18 16:13:40', '2023-10-18 16:13:40');
INSERT INTO public.enquiry_details VALUES (17, 5, 31, 'asad', '2023-10-18 16:13:40', '2023-10-18 16:13:40');
INSERT INTO public.enquiry_details VALUES (18, 5, 32, 'asad@gmail.com', '2023-10-18 16:13:40', '2023-10-18 16:13:40');
INSERT INTO public.enquiry_details VALUES (19, 5, 33, '03441560319', '2023-10-18 16:13:40', '2023-10-18 16:13:40');
INSERT INTO public.enquiry_details VALUES (20, 6, 29, 'asad', '2023-10-18 16:19:31', '2023-10-18 16:19:31');
INSERT INTO public.enquiry_details VALUES (21, 6, 30, '1 - 2 year', '2023-10-18 16:19:31', '2023-10-18 16:19:31');
INSERT INTO public.enquiry_details VALUES (22, 6, 31, 'asa', '2023-10-18 16:19:31', '2023-10-18 16:19:31');
INSERT INTO public.enquiry_details VALUES (23, 6, 32, 'asad@gmail.com', '2023-10-18 16:19:31', '2023-10-18 16:19:31');
INSERT INTO public.enquiry_details VALUES (24, 6, 33, '3445566778', '2023-10-18 16:19:31', '2023-10-18 16:19:31');
INSERT INTO public.enquiry_details VALUES (25, 7, 29, '3000', '2023-10-18 16:20:25', '2023-10-18 16:20:25');
INSERT INTO public.enquiry_details VALUES (26, 7, 30, 'More than 5 years', '2023-10-18 16:20:25', '2023-10-18 16:20:25');
INSERT INTO public.enquiry_details VALUES (27, 7, 31, 'Asad', '2023-10-18 16:20:25', '2023-10-18 16:20:25');
INSERT INTO public.enquiry_details VALUES (28, 7, 32, 'asad@gmail.com', '2023-10-18 16:20:25', '2023-10-18 16:20:25');
INSERT INTO public.enquiry_details VALUES (29, 7, 33, '3445566778', '2023-10-18 16:20:25', '2023-10-18 16:20:25');
INSERT INTO public.enquiry_details VALUES (30, 8, 29, 'asad', '2023-10-18 19:50:23', '2023-10-18 19:50:23');
INSERT INTO public.enquiry_details VALUES (31, 8, 30, '2 - 3 year', '2023-10-18 19:50:23', '2023-10-18 19:50:23');
INSERT INTO public.enquiry_details VALUES (32, 8, 31, 'asad', '2023-10-18 19:50:23', '2023-10-18 19:50:23');
INSERT INTO public.enquiry_details VALUES (33, 8, 32, 'asad', '2023-10-18 19:50:23', '2023-10-18 19:50:23');
INSERT INTO public.enquiry_details VALUES (34, 8, 33, 'Fgggg', '2023-10-18 19:50:23', '2023-10-18 19:50:23');
INSERT INTO public.enquiry_details VALUES (35, 9, 29, 'asad', '2023-10-18 19:51:17', '2023-10-18 19:51:17');
INSERT INTO public.enquiry_details VALUES (36, 9, 30, '1 - 2 year', '2023-10-18 19:51:17', '2023-10-18 19:51:17');
INSERT INTO public.enquiry_details VALUES (37, 9, 31, 'asad', '2023-10-18 19:51:17', '2023-10-18 19:51:17');
INSERT INTO public.enquiry_details VALUES (38, 9, 32, 'assd', '2023-10-18 19:51:17', '2023-10-18 19:51:17');
INSERT INTO public.enquiry_details VALUES (39, 9, 33, '03441560319', '2023-10-18 19:51:17', '2023-10-18 19:51:17');
INSERT INTO public.enquiry_details VALUES (40, 10, 29, 'asad', '2023-10-18 20:07:56', '2023-10-18 20:07:56');
INSERT INTO public.enquiry_details VALUES (41, 10, 30, '4 - 5 year', '2023-10-18 20:07:56', '2023-10-18 20:07:56');
INSERT INTO public.enquiry_details VALUES (42, 10, 31, 'dt', '2023-10-18 20:07:56', '2023-10-18 20:07:56');
INSERT INTO public.enquiry_details VALUES (43, 10, 32, 'vg', '2023-10-18 20:07:56', '2023-10-18 20:07:56');
INSERT INTO public.enquiry_details VALUES (44, 10, 33, '03441566788', '2023-10-18 20:07:56', '2023-10-18 20:07:56');
INSERT INTO public.enquiry_details VALUES (45, 11, 29, '2000', '2023-10-18 20:35:38', '2023-10-18 20:35:38');
INSERT INTO public.enquiry_details VALUES (46, 11, 30, 'Less than 1 year', '2023-10-18 20:35:38', '2023-10-18 20:35:38');
INSERT INTO public.enquiry_details VALUES (47, 11, 31, 'Asad', '2023-10-18 20:35:38', '2023-10-18 20:35:38');
INSERT INTO public.enquiry_details VALUES (48, 11, 32, 'Pakistan ', '2023-10-18 20:35:38', '2023-10-18 20:35:38');
INSERT INTO public.enquiry_details VALUES (49, 11, 33, '923441560319', '2023-10-18 20:35:38', '2023-10-18 20:35:38');
INSERT INTO public.enquiry_details VALUES (50, 12, 9, '1122', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (51, 12, 2, 'Accommodate disabilities or special needs', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (52, 12, 5, 'Kitchen', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (53, 12, 6, '1,000 - 2,000', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (54, 12, 7, 'Lighting and electrical', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (55, 12, 8, 'Bangalow', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (56, 12, 10, 'Planning and budgeting', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (57, 12, 11, 'Within a month', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (58, 12, 13, 'asaf ssas', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (59, 12, 14, 'Asad', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (60, 12, 15, 'Pakistan ', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (61, 12, 16, 'Dubai ', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (62, 12, 17, '344566990', '2023-10-18 20:36:41', '2023-10-18 20:36:41');
INSERT INTO public.enquiry_details VALUES (63, 13, 29, 'asaf', '2023-10-19 11:11:28', '2023-10-19 11:11:28');
INSERT INTO public.enquiry_details VALUES (64, 13, 30, 'Less than 1 year,1 - 2 year,More than 5 years,3 - 4 year', '2023-10-19 11:11:28', '2023-10-19 11:11:28');
INSERT INTO public.enquiry_details VALUES (65, 13, 31, 'asad', '2023-10-19 11:11:28', '2023-10-19 11:11:28');
INSERT INTO public.enquiry_details VALUES (66, 13, 32, 'asad@gmail.com', '2023-10-19 11:11:28', '2023-10-19 11:11:28');
INSERT INTO public.enquiry_details VALUES (67, 13, 33, '03441560319', '2023-10-19 11:11:28', '2023-10-19 11:11:28');
INSERT INTO public.enquiry_details VALUES (68, 14, 9, '700032', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (69, 14, 2, 'Complete home design', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (70, 14, 5, 'Kitchen,Bathroom', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (71, 14, 6, '1,000 - 2,000', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (72, 14, 7, 'Paint and wall coverings,Lighting and electrical', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (73, 14, 8, 'Terraced house', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (74, 14, 10, 'Planning and budgeting', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (75, 14, 11, 'Timing is flexible', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (76, 14, 13, 'okkkjkkkk to the same ', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (77, 14, 14, 'Nemai', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (78, 14, 15, 'abc@abc.com', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (79, 14, 16, 'Kolkata', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (80, 14, 17, '9865434688', '2023-10-19 18:43:35', '2023-10-19 18:43:35');
INSERT INTO public.enquiry_details VALUES (81, 15, 9, 'ghj', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (82, 15, 2, 'Partial home design', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (83, 15, 5, 'Kitchen,Bathroom', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (84, 15, 6, '1,000 - 2,000', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (85, 15, 7, 'Floors', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (86, 15, 8, 'Condo', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (87, 15, 10, 'Ready to hire', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (88, 15, 11, 'Within a year', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (89, 15, 13, 'eyhjjj', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (90, 15, 14, 'anil', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (91, 15, 15, 'anilnavis@gmail.com', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (92, 15, 16, 'xvhdhh', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (93, 15, 17, '24678899', '2023-10-20 06:17:13', '2023-10-20 06:17:13');
INSERT INTO public.enquiry_details VALUES (94, 16, 9, '700032', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (95, 16, 2, 'Complete home design', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (96, 16, 5, 'Kitchen,Bathroom', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (97, 16, 6, '3,000 - 4,000', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (98, 16, 7, 'Paint and wall coverings,Lighting and electrical', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (99, 16, 8, 'Apartment', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (100, 16, 10, 'Planning and budgeting', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (101, 16, 11, 'Timing is flexible', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (102, 16, 13, 'details description text here....', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (103, 16, 14, 'Nemai Biswas', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (104, 16, 15, 'abc@abc.com', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (105, 16, 16, 'Kolkata', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (106, 16, 17, '9832931811', '2023-10-20 10:20:23', '2023-10-20 10:20:23');
INSERT INTO public.enquiry_details VALUES (107, 17, 2, 'Complete home design', '2023-10-20 11:59:18', '2023-10-20 11:59:18');
INSERT INTO public.enquiry_details VALUES (108, 17, 1, 'Project name', '2023-10-20 11:59:18', '2023-10-20 11:59:18');
INSERT INTO public.enquiry_details VALUES (109, 17, 3, 'Project name', '2023-10-20 11:59:18', '2023-10-20 11:59:18');
INSERT INTO public.enquiry_details VALUES (110, 18, 2, 'Complete home design', '2023-10-20 11:59:53', '2023-10-20 11:59:53');
INSERT INTO public.enquiry_details VALUES (111, 18, 1, 'Project name', '2023-10-20 11:59:53', '2023-10-20 11:59:53');
INSERT INTO public.enquiry_details VALUES (112, 18, 3, 'Project name', '2023-10-20 11:59:53', '2023-10-20 11:59:53');


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: faq; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.faq VALUES (1, 'What is home buiders', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry''s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 1, 1, 1, '2023-08-04 06:43:54', '2023-08-04 06:43:54');


--
-- Data for Name: favourite_moda_items; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: favourite_modas; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: feeding_schedules; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_products; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_category_products; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_headings; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_items; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_menu_products; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_product_combos; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: food_product_combo_items; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: foods; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: groomer_calender_temps; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: groomer_calenders; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: groomers; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: grooming_types; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: hair_colors; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: hash_tags; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: help; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.help VALUES (1, 'What is home buiders', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry''s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 1, 1, 1, '2023-08-04 06:45:17', '2023-08-04 06:45:17');


--
-- Data for Name: hide_posts; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: hide_stories; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: industry_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.industry_types VALUES (1, 'Store', 1, 0, 0, 1, 1, '2023-08-04 09:34:59', '2023-08-04 09:34:59');


--
-- Data for Name: insurance_providers; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: menu_item_types; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: menus; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: menu_items; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: message_privacies; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.migrations VALUES (1, '0000_00_00_000000_create_websockets_statistics_entries_table', 1);
INSERT INTO public.migrations VALUES (2, '2014_10_12_000000_create_users_table', 1);
INSERT INTO public.migrations VALUES (3, '2014_10_12_100000_create_password_resets_table', 1);
INSERT INTO public.migrations VALUES (4, '2019_08_19_000000_create_failed_jobs_table', 1);
INSERT INTO public.migrations VALUES (5, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO public.migrations VALUES (6, '2022_07_22_072324_create_country_models_table', 1);
INSERT INTO public.migrations VALUES (7, '2022_07_28_095424_create_category_table', 1);
INSERT INTO public.migrations VALUES (8, '2022_07_29_113349_create_products_table', 1);
INSERT INTO public.migrations VALUES (9, '2022_07_29_115922_create_product_attributes_table', 1);
INSERT INTO public.migrations VALUES (10, '2022_07_29_121226_create_product_images_table', 1);
INSERT INTO public.migrations VALUES (11, '2022_08_01_044301_add_deleted_to_country_table', 1);
INSERT INTO public.migrations VALUES (12, '2022_08_01_052546_create_industry_types_table', 1);
INSERT INTO public.migrations VALUES (13, '2022_08_01_072954_create_attributes_table', 1);
INSERT INTO public.migrations VALUES (14, '2022_08_01_081612_create_attribute_type_table', 1);
INSERT INTO public.migrations VALUES (15, '2022_08_01_105755_create_attribute_values_table', 1);
INSERT INTO public.migrations VALUES (16, '2022_08_03_162220_create_users_role_table', 1);
INSERT INTO public.migrations VALUES (17, '2022_08_04_085250_create_states_table', 1);
INSERT INTO public.migrations VALUES (18, '2022_08_04_085323_create_cities_table', 1);
INSERT INTO public.migrations VALUES (19, '2022_08_04_102446_create_stores_table', 1);
INSERT INTO public.migrations VALUES (20, '2022_08_04_153341_update_users_table', 1);
INSERT INTO public.migrations VALUES (21, '2022_08_05_041320_create_vendor_details', 1);
INSERT INTO public.migrations VALUES (22, '2022_08_05_044559_create_bank_details', 1);
INSERT INTO public.migrations VALUES (23, '2022_08_05_055145_create_store_images_table', 1);
INSERT INTO public.migrations VALUES (24, '2022_08_05_162828_add_active_to_users', 1);
INSERT INTO public.migrations VALUES (25, '2022_08_05_165055_add_deleted_to_users', 1);
INSERT INTO public.migrations VALUES (26, '2022_08_06_042655_add_industry_type_to_vendor_details', 1);
INSERT INTO public.migrations VALUES (27, '2022_08_06_052804_update_vendor_details_table', 1);
INSERT INTO public.migrations VALUES (28, '2022_08_06_053808_alter_table_vendor_details_change_chamber_of_commerce_doc', 1);
INSERT INTO public.migrations VALUES (29, '2022_08_06_071210_alter_product_attribute_add_extra', 1);
INSERT INTO public.migrations VALUES (30, '2022_08_06_072956_alter_product_images_add_attribute_id', 1);
INSERT INTO public.migrations VALUES (31, '2022_08_06_155049_update_bank_details_table', 1);
INSERT INTO public.migrations VALUES (32, '2022_08_10_034617_alter_table_vendor_details_change_homedelivery', 1);
INSERT INTO public.migrations VALUES (33, '2022_08_10_153155_create_app_banners', 1);
INSERT INTO public.migrations VALUES (34, '2022_08_11_065227_create_articles', 1);
INSERT INTO public.migrations VALUES (35, '2022_08_11_071259_create_faq', 1);
INSERT INTO public.migrations VALUES (36, '2022_08_11_162220_create_bank', 1);
INSERT INTO public.migrations VALUES (37, '2022_08_14_152538_create_contact_us_settings', 1);
INSERT INTO public.migrations VALUES (38, '2022_08_14_154810_create_settings', 1);
INSERT INTO public.migrations VALUES (39, '2022_08_14_160604_create_notifications', 1);
INSERT INTO public.migrations VALUES (40, '2022_08_16_151905_create_product', 1);
INSERT INTO public.migrations VALUES (41, '2022_08_16_160300_add_display_name_to_users', 1);
INSERT INTO public.migrations VALUES (42, '2022_08_16_160422_add_business_name_to_users', 1);
INSERT INTO public.migrations VALUES (43, '2022_08_16_163007_create_product_attribute', 1);
INSERT INTO public.migrations VALUES (44, '2022_08_16_163708_create_product_attribute_values', 1);
INSERT INTO public.migrations VALUES (45, '2022_08_17_105931_create_product_category', 1);
INSERT INTO public.migrations VALUES (46, '2022_08_17_111528_drop_product_attributes', 1);
INSERT INTO public.migrations VALUES (47, '2022_08_17_113326_create_product_selected_attribute_list', 1);
INSERT INTO public.migrations VALUES (48, '2022_08_17_114730_create_product_docs', 1);
INSERT INTO public.migrations VALUES (49, '2022_08_17_143257_create_order_products', 1);
INSERT INTO public.migrations VALUES (50, '2022_08_17_144802_create_product_specifications', 1);
INSERT INTO public.migrations VALUES (51, '2022_08_17_145318_create_product_variations', 1);
INSERT INTO public.migrations VALUES (52, '2022_08_19_041937_create_brand', 1);
INSERT INTO public.migrations VALUES (53, '2022_08_19_042907_add_deleted_to_brand', 1);
INSERT INTO public.migrations VALUES (54, '2022_08_19_103034_alter_table_product_attribute_change_attribute_type', 1);
INSERT INTO public.migrations VALUES (55, '2022_08_19_103645_alter_table_product_attribute_change_is_deleted', 1);
INSERT INTO public.migrations VALUES (56, '2022_08_19_121718_alter_table_product_attribute_values_change_attribute_value_color', 1);
INSERT INTO public.migrations VALUES (57, '2022_08_19_121948_alter_table_product_attribute_values_change_attribute_value_label', 1);
INSERT INTO public.migrations VALUES (58, '2022_08_19_124250_create_product_selected_attributes_table', 1);
INSERT INTO public.migrations VALUES (59, '2022_08_20_050413_add_brand_to_product', 1);
INSERT INTO public.migrations VALUES (60, '2022_08_23_124030_create_bank_code_types', 1);
INSERT INTO public.migrations VALUES (61, '2022_08_24_035518_create_store_managers_types', 1);
INSERT INTO public.migrations VALUES (62, '2022_08_24_081624_add_columns_to_users_table', 1);
INSERT INTO public.migrations VALUES (63, '2022_08_25_093923_create_posts_table', 1);
INSERT INTO public.migrations VALUES (64, '2022_08_25_102809_create_post_users_table', 1);
INSERT INTO public.migrations VALUES (65, '2022_08_26_075605_create_post_likes_table', 1);
INSERT INTO public.migrations VALUES (66, '2022_08_26_083919_create_post_comments_table', 1);
INSERT INTO public.migrations VALUES (67, '2022_08_26_094609_create_comment_taged_users_table', 1);
INSERT INTO public.migrations VALUES (68, '2022_08_26_120123_alter_post_commets_add_extra', 1);
INSERT INTO public.migrations VALUES (69, '2022_08_26_131152_create_comment_likes_table', 1);
INSERT INTO public.migrations VALUES (70, '2022_08_27_182018_add_store_id_to_product', 1);
INSERT INTO public.migrations VALUES (71, '2022_08_29_020455_add_vendor_to_users', 1);
INSERT INTO public.migrations VALUES (72, '2022_08_30_023652_add_commission_to_stores', 1);
INSERT INTO public.migrations VALUES (73, '2022_08_30_035602_create_store_likes_table', 1);
INSERT INTO public.migrations VALUES (74, '2022_08_30_035706_create_product_likes_table', 1);
INSERT INTO public.migrations VALUES (75, '2022_08_30_053123_create_user_follows_table', 1);
INSERT INTO public.migrations VALUES (76, '2022_08_30_083554_add_vendor_id_column_to_store_managers_types', 1);
INSERT INTO public.migrations VALUES (77, '2022_08_30_110300_alter_user_add_about_me', 1);
INSERT INTO public.migrations VALUES (78, '2022_08_30_113554_alter_post_add_post_status', 1);
INSERT INTO public.migrations VALUES (79, '2022_08_31_175858_add_verified_to_users', 1);
INSERT INTO public.migrations VALUES (80, '2022_09_01_093209_create_coupon', 1);
INSERT INTO public.migrations VALUES (81, '2022_09_02_042305_create_amount_type', 1);
INSERT INTO public.migrations VALUES (82, '2022_09_02_062335_add_applied_to_coupon', 1);
INSERT INTO public.migrations VALUES (83, '2022_09_02_070349_create_designation_table', 1);
INSERT INTO public.migrations VALUES (84, '2022_09_02_105714_add_columns_to_user_table', 1);
INSERT INTO public.migrations VALUES (85, '2022_09_02_151343_create_coupon_category', 1);
INSERT INTO public.migrations VALUES (86, '2022_09_02_162532_create_user_privileges_table', 1);
INSERT INTO public.migrations VALUES (87, '2022_09_03_060222_create_product_temp_image', 1);
INSERT INTO public.migrations VALUES (88, '2022_09_03_093842_alter_product_attribute_change_attribute_type', 1);
INSERT INTO public.migrations VALUES (89, '2022_09_04_035948_create_admin_designation', 1);
INSERT INTO public.migrations VALUES (90, '2022_09_04_144626_create_cart_table', 1);
INSERT INTO public.migrations VALUES (91, '2022_09_05_073828_add_tax_percentage_to_settings_table', 1);
INSERT INTO public.migrations VALUES (92, '2022_09_05_094102_remove_unique_phone_from_users_table', 1);
INSERT INTO public.migrations VALUES (93, '2022_09_06_011715_create_orders', 1);
INSERT INTO public.migrations VALUES (94, '2022_09_07_014840_add_start_date_coupon', 1);
INSERT INTO public.migrations VALUES (95, '2022_09_07_015521_add_minimum_amount_coupon', 1);
INSERT INTO public.migrations VALUES (96, '2022_09_08_010349_create_user_adresses_table', 1);
INSERT INTO public.migrations VALUES (97, '2022_09_08_024755_create_temp_order_products_table', 1);
INSERT INTO public.migrations VALUES (98, '2022_09_08_024821_create_temp_orders_table', 1);
INSERT INTO public.migrations VALUES (99, '2022_09_08_035231_alter_order_products', 1);
INSERT INTO public.migrations VALUES (100, '2022_09_08_042318_create_payment_report_table', 1);
INSERT INTO public.migrations VALUES (101, '2022_09_12_124711_drop_amount_type', 1);
INSERT INTO public.migrations VALUES (102, '2022_09_12_124846_amount_type', 1);
INSERT INTO public.migrations VALUES (103, '2022_09_13_043222_create_moda_main_categories_table', 1);
INSERT INTO public.migrations VALUES (104, '2022_09_13_043731_create_moda_sub_categories_table', 1);
INSERT INTO public.migrations VALUES (105, '2022_09_13_063112_create_hair_colors_table', 1);
INSERT INTO public.migrations VALUES (106, '2022_09_13_063148_create_skin_colors_table', 1);
INSERT INTO public.migrations VALUES (107, '2022_09_13_094928_alter_product_add_moda_categories', 1);
INSERT INTO public.migrations VALUES (108, '2022_09_13_100148_alter_users_add_extra', 1);
INSERT INTO public.migrations VALUES (109, '2022_09_14_052904_create_store_type_table', 1);
INSERT INTO public.migrations VALUES (110, '2022_09_14_072323_create_wallet_histories_table', 1);
INSERT INTO public.migrations VALUES (111, '2022_09_14_072738_alter_users_add_wallet_amount', 1);
INSERT INTO public.migrations VALUES (112, '2022_09_14_102301_create_my_moda_table', 1);
INSERT INTO public.migrations VALUES (113, '2022_09_14_104738_create_my_moda_items_table', 1);
INSERT INTO public.migrations VALUES (114, '2022_09_16_045220_create_post_saves_table', 1);
INSERT INTO public.migrations VALUES (115, '2022_09_17_060127_alter_posts_add_visibity', 1);
INSERT INTO public.migrations VALUES (116, '2022_09_19_041614_add_password_reset_code', 1);
INSERT INTO public.migrations VALUES (117, '2022_09_19_132546_create_help_table', 1);
INSERT INTO public.migrations VALUES (118, '2022_09_19_141934_add_land_mark', 1);
INSERT INTO public.migrations VALUES (119, '2022_09_20_094958_add_size_chart', 1);
INSERT INTO public.migrations VALUES (120, '2022_09_20_114010_add_store_type', 1);
INSERT INTO public.migrations VALUES (121, '2022_09_21_044300_alter_table_user_privileges_change_user_privileges', 1);
INSERT INTO public.migrations VALUES (122, '2022_09_21_063311_alter_post_add_extra_image_names', 1);
INSERT INTO public.migrations VALUES (123, '2022_09_22_062135_create_hide_posts_table', 1);
INSERT INTO public.migrations VALUES (124, '2022_09_23_043209_drop_brand_from_product', 1);
INSERT INTO public.migrations VALUES (125, '2022_09_23_043512_add_brand', 1);
INSERT INTO public.migrations VALUES (126, '2022_09_27_010402_alter_user_add_reset_otp', 1);
INSERT INTO public.migrations VALUES (127, '2022_09_29_082451_create_wallet_payment_report_table', 1);
INSERT INTO public.migrations VALUES (128, '2022_09_29_092516_alter_wallet_histories_table_add_pay_method', 1);
INSERT INTO public.migrations VALUES (129, '2022_10_04_014612_add_return_policy_fields_to_store_table', 1);
INSERT INTO public.migrations VALUES (130, '2022_10_04_021553_create_profile_bios_table', 1);
INSERT INTO public.migrations VALUES (131, '2022_10_06_050146_create_favourite_modas_table', 1);
INSERT INTO public.migrations VALUES (132, '2022_10_06_050331_create_favourite_moda_items_table', 1);
INSERT INTO public.migrations VALUES (133, '2022_10_06_051237_add_category_to_favourite_moda_items', 1);
INSERT INTO public.migrations VALUES (134, '2022_10_13_022919_create_coupon_histories_table', 1);
INSERT INTO public.migrations VALUES (135, '2022_10_13_023759_add_coupon_code_to_temp_order', 1);
INSERT INTO public.migrations VALUES (136, '2022_10_13_023815_add_coupon_code_to_order', 1);
INSERT INTO public.migrations VALUES (137, '2022_10_13_041211_alter_user_follows_add_request_status', 1);
INSERT INTO public.migrations VALUES (138, '2022_10_15_085230_create_stories_table', 1);
INSERT INTO public.migrations VALUES (139, '2022_10_15_093357_create_story_mentionsses_table', 1);
INSERT INTO public.migrations VALUES (140, '2022_10_17_092929_create_bad_words_table', 1);
INSERT INTO public.migrations VALUES (141, '2022_10_17_094023_alter_posts_add_is_exist_bad_word_details', 1);
INSERT INTO public.migrations VALUES (142, '2022_10_18_040929_create_hide_stories_table', 1);
INSERT INTO public.migrations VALUES (143, '2022_10_18_044111_create_block_users_table', 1);
INSERT INTO public.migrations VALUES (144, '2022_10_18_090055_create_user_reports_table', 1);
INSERT INTO public.migrations VALUES (145, '2022_10_18_123905_create_message_privacies_table', 1);
INSERT INTO public.migrations VALUES (146, '2022_10_18_124906_alter_user_add_message_privacy_settings', 1);
INSERT INTO public.migrations VALUES (147, '2022_10_21_013915_add_influencer_det_to_cart', 1);
INSERT INTO public.migrations VALUES (148, '2022_10_24_090639_create_story_likes_table', 1);
INSERT INTO public.migrations VALUES (149, '2022_10_24_100922_create_mute_stories_table', 1);
INSERT INTO public.migrations VALUES (150, '2022_10_28_013453_add_commission_to_users', 1);
INSERT INTO public.migrations VALUES (151, '2022_11_03_171934_alter_user_reports_add_problem_id', 1);
INSERT INTO public.migrations VALUES (152, '2022_11_04_125618_alter_stories_add_live_details', 1);
INSERT INTO public.migrations VALUES (153, '2022_11_05_032320_alter_product_add_return_fields', 1);
INSERT INTO public.migrations VALUES (154, '2022_11_07_024859_alter_settings_add_moda_commission', 1);
INSERT INTO public.migrations VALUES (155, '2022_11_08_013231_create_public_business_infos_table', 1);
INSERT INTO public.migrations VALUES (156, '2022_11_08_013303_create_hash_tags_table', 1);
INSERT INTO public.migrations VALUES (157, '2022_11_08_014755_add_public_business_info_to_user', 1);
INSERT INTO public.migrations VALUES (158, '2022_11_15_034933_alter_order_products_add_cols', 1);
INSERT INTO public.migrations VALUES (159, '2022_11_15_052452_alter_order_products_add_cols2', 1);
INSERT INTO public.migrations VALUES (160, '2022_11_15_083639_alter_post_comments_add_bad_words_col', 1);
INSERT INTO public.migrations VALUES (161, '2022_11_17_110723_create_user_locations', 1);
INSERT INTO public.migrations VALUES (162, '2022_11_17_112757_alter_posts_add_disable_comment', 1);
INSERT INTO public.migrations VALUES (163, '2022_11_22_010927_add_social_links_in_user', 1);
INSERT INTO public.migrations VALUES (164, '2022_11_22_012635_add_is_social_to_user', 1);
INSERT INTO public.migrations VALUES (165, '2022_11_22_013629_add_twitter_url_to_user', 1);
INSERT INTO public.migrations VALUES (166, '2022_11_23_162258_add_colors_to_my_moda', 1);
INSERT INTO public.migrations VALUES (167, '2022_11_23_170754_create_post_reports_table', 1);
INSERT INTO public.migrations VALUES (168, '2022_11_24_035925_create_story_views_table', 1);
INSERT INTO public.migrations VALUES (169, '2022_11_29_091420_create_post_files_table', 1);
INSERT INTO public.migrations VALUES (170, '2022_11_29_112711_create_user_favorites_table', 1);
INSERT INTO public.migrations VALUES (171, '2022_12_03_041816_create_nottification_tracks_table', 1);
INSERT INTO public.migrations VALUES (172, '2022_12_03_063824_alter_nottification_track_add_key_id', 1);
INSERT INTO public.migrations VALUES (173, '2022_12_06_010546_add_tiktok_url_to_user', 1);
INSERT INTO public.migrations VALUES (174, '2022_12_08_011010_create_story_reports_table', 1);
INSERT INTO public.migrations VALUES (175, '2022_12_12_033723_add_location_name_to_user_locations', 1);
INSERT INTO public.migrations VALUES (176, '2022_12_13_014746_add_influencer_det_to_temp_order_products', 1);
INSERT INTO public.migrations VALUES (177, '2022_12_13_014815_add_influencer_det_to_order_products', 1);
INSERT INTO public.migrations VALUES (178, '2022_12_13_142001_alter_stores_add_sort_order', 1);
INSERT INTO public.migrations VALUES (179, '2022_12_13_153929_alter_post_files_add_duration', 1);
INSERT INTO public.migrations VALUES (180, '2022_12_16_093416_create_user_profile_view_insights_table', 1);
INSERT INTO public.migrations VALUES (181, '2022_12_16_105646_create_post_view_insights_table', 1);
INSERT INTO public.migrations VALUES (182, '2022_12_27_082326_add_thumb_image_to_posts', 1);
INSERT INTO public.migrations VALUES (183, '2022_12_27_125550_update_user_address_table', 1);
INSERT INTO public.migrations VALUES (184, '2022_12_29_024630_alter_post_files_add_thumb_image', 1);
INSERT INTO public.migrations VALUES (185, '2023_01_03_052708_alter_post_files_add_hls', 1);
INSERT INTO public.migrations VALUES (186, '2023_01_21_074705_create_account_type_table', 1);
INSERT INTO public.migrations VALUES (187, '2023_01_21_075655_add_user_type_id_to_users_table', 1);
INSERT INTO public.migrations VALUES (188, '2023_01_21_094955_add_iban_code_to_bank_details', 1);
INSERT INTO public.migrations VALUES (189, '2023_01_23_075655_add_activity_type_id_to_users_table', 1);
INSERT INTO public.migrations VALUES (190, '2023_01_23_131043_create_activity_type_table', 1);
INSERT INTO public.migrations VALUES (191, '2023_01_24_032855_add_fields_to_user', 1);
INSERT INTO public.migrations VALUES (192, '2023_01_24_040319_add_address_to_users', 1);
INSERT INTO public.migrations VALUES (193, '2023_01_24_045910_create_user_vehicle_table', 1);
INSERT INTO public.migrations VALUES (194, '2023_02_22_075208_add_business_type_id_in_users_table', 1);
INSERT INTO public.migrations VALUES (195, '2023_02_22_190842_create_menus_table', 1);
INSERT INTO public.migrations VALUES (196, '2023_02_22_191206_create_menu_item_types_table', 1);
INSERT INTO public.migrations VALUES (197, '2023_02_22_191212_create_menu_items_table', 1);
INSERT INTO public.migrations VALUES (198, '2023_02_23_095622_create_wholesale_orders_table', 1);
INSERT INTO public.migrations VALUES (199, '2023_02_23_100849_create_wholesale_order_items_table', 1);
INSERT INTO public.migrations VALUES (200, '2023_02_24_053308_create_service_requests_table', 1);
INSERT INTO public.migrations VALUES (201, '2023_02_24_054539_create_service_request_images_table', 1);
INSERT INTO public.migrations VALUES (202, '2023_02_24_073249_create_service_request_status_descriptions_table', 1);
INSERT INTO public.migrations VALUES (203, '2023_02_24_102047_add_activity_id_in_activity_types_table', 1);
INSERT INTO public.migrations VALUES (204, '2023_03_03_013517_create_videos_table', 1);
INSERT INTO public.migrations VALUES (205, '2023_03_03_014631_create_photos_table', 1);
INSERT INTO public.migrations VALUES (206, '2023_03_04_005326_alter_wholesale_orders_add_admin_commission', 1);
INSERT INTO public.migrations VALUES (207, '2023_03_04_005543_alter_users_add_admin_commission_perc', 1);
INSERT INTO public.migrations VALUES (208, '2023_03_04_021943_alter_users_change_res_phone', 1);
INSERT INTO public.migrations VALUES (209, '2023_03_09_124202_add_residence_no', 1);
INSERT INTO public.migrations VALUES (210, '2023_04_05_041742_alter_table_users_add_rating_rated_count', 1);
INSERT INTO public.migrations VALUES (211, '2023_04_05_054716_alter_cart_add_user_id_default_value', 1);
INSERT INTO public.migrations VALUES (212, '2023_04_06_063001_create_coupon_products_table', 1);
INSERT INTO public.migrations VALUES (213, '2023_04_06_093320_alter_table_temp_orders_add_deligate', 1);
INSERT INTO public.migrations VALUES (214, '2023_04_10_064941_alter_orders_add_store_id', 1);
INSERT INTO public.migrations VALUES (215, '2023_04_11_115718_add_account_id_and_activity_id_columns', 1);
INSERT INTO public.migrations VALUES (216, '2023_04_13_055543_create_deligates_table', 1);
INSERT INTO public.migrations VALUES (217, '2023_04_13_074120_create_update_account_types', 1);
INSERT INTO public.migrations VALUES (218, '2023_04_14_090012_alter_order_and_temporder_add_deligate_to_integer', 1);
INSERT INTO public.migrations VALUES (219, '2023_04_17_050655_create_order_status_histroys_table', 1);
INSERT INTO public.migrations VALUES (220, '2023_04_17_115907_alter_payment_report_add_extra', 1);
INSERT INTO public.migrations VALUES (221, '2023_04_18_045607_alter_orders_add_order_otp', 1);
INSERT INTO public.migrations VALUES (222, '2023_04_19_042326_ater_product_likes_add_product_attribute_id', 1);
INSERT INTO public.migrations VALUES (223, '2023_04_19_051420_alter_orders_add_rating_fields', 1);
INSERT INTO public.migrations VALUES (224, '2023_04_20_131036_alter_user_add_banner_image', 1);
INSERT INTO public.migrations VALUES (225, '2023_04_27_061440_create_food_categories_table', 1);
INSERT INTO public.migrations VALUES (226, '2023_04_27_081152_create_food_products_table', 1);
INSERT INTO public.migrations VALUES (227, '2023_04_27_110429_create_food_category_products_table', 1);
INSERT INTO public.migrations VALUES (228, '2023_04_27_110441_create_food_menu_products_table', 1);
INSERT INTO public.migrations VALUES (229, '2023_04_28_055018_create_food_headings_table', 1);
INSERT INTO public.migrations VALUES (230, '2023_04_28_055056_create_food_items_table', 1);
INSERT INTO public.migrations VALUES (231, '2023_04_28_071321_alter_users_add_hide_profile', 1);
INSERT INTO public.migrations VALUES (232, '2023_04_28_111835_create_food_product_combos_table', 1);
INSERT INTO public.migrations VALUES (233, '2023_04_28_111843_create_food_product_combo_items_table', 1);
INSERT INTO public.migrations VALUES (234, '2023_04_29_104338_alter_orders_add_driver_muted', 1);
INSERT INTO public.migrations VALUES (235, '2023_04_29_123035_change_food_product_combo_items_constraint', 1);
INSERT INTO public.migrations VALUES (236, '2023_05_02_123034_alter_deligates_add_shipping_charge', 1);
INSERT INTO public.migrations VALUES (237, '2023_05_03_054833_alter_service_request_add_extra', 1);
INSERT INTO public.migrations VALUES (238, '2023_05_03_062139_add_pieces_to_food_products_table', 1);
INSERT INTO public.migrations VALUES (239, '2023_05_03_072823_create_cart_food_table', 1);
INSERT INTO public.migrations VALUES (240, '2023_05_09_014726_create_breeds_table', 1);
INSERT INTO public.migrations VALUES (241, '2023_05_09_014905_create_insurance_providers_table', 1);
INSERT INTO public.migrations VALUES (242, '2023_05_09_021728_create_my_pets_table', 1);
INSERT INTO public.migrations VALUES (243, '2023_05_10_003833_create_species_table', 1);
INSERT INTO public.migrations VALUES (244, '2023_05_10_003921_change_col_type_in_my_pets', 1);
INSERT INTO public.migrations VALUES (245, '2023_05_10_004104_alter_breeds_add_species', 1);
INSERT INTO public.migrations VALUES (246, '2023_05_10_021005_create_doctors_table', 1);
INSERT INTO public.migrations VALUES (247, '2023_05_10_111007_create_groomers_table', 1);
INSERT INTO public.migrations VALUES (248, '2023_05_10_180728_create_appointment_types_table', 1);
INSERT INTO public.migrations VALUES (249, '2023_05_11_003123_create_feeding_schedules_table', 1);
INSERT INTO public.migrations VALUES (250, '2023_05_11_003958_create_services_table', 1);
INSERT INTO public.migrations VALUES (251, '2023_05_11_011937_create_service_quotes_table', 1);
INSERT INTO public.migrations VALUES (252, '2023_05_11_114159_create_vendor_service_timings_table', 1);
INSERT INTO public.migrations VALUES (253, '2023_05_15_002505_alter_doctors_cols', 1);
INSERT INTO public.migrations VALUES (254, '2023_05_15_010530_alter_groomers_add_col', 1);
INSERT INTO public.migrations VALUES (255, '2023_05_15_011620_create_grooming_types_table', 1);
INSERT INTO public.migrations VALUES (256, '2023_05_15_013030_create_playtime_staffs_table', 1);
INSERT INTO public.migrations VALUES (257, '2023_05_15_023030_create_food_table', 1);
INSERT INTO public.migrations VALUES (258, '2023_05_16_053527_alter_service_quotes_add_cols', 1);
INSERT INTO public.migrations VALUES (259, '2023_05_16_061659_alter_service_quotes_add_cols_1', 1);
INSERT INTO public.migrations VALUES (260, '2023_05_20_025426_alter_cart_del_cols', 1);
INSERT INTO public.migrations VALUES (261, '2023_05_20_044403_alter_app_banners_add_cols', 1);
INSERT INTO public.migrations VALUES (262, '2023_05_22_014622_alter_address_table', 1);
INSERT INTO public.migrations VALUES (263, '2023_05_22_024709_alter_temp_order_products_add_cols', 1);
INSERT INTO public.migrations VALUES (264, '2023_05_22_024741_alter_order_products_add_cols1', 1);
INSERT INTO public.migrations VALUES (265, '2023_05_29_012937_alter_my_pets_add_col', 1);
INSERT INTO public.migrations VALUES (266, '2023_05_31_020328_alter_product_add_col', 1);
INSERT INTO public.migrations VALUES (267, '2023_06_01_020145_alter_notifications_table', 1);
INSERT INTO public.migrations VALUES (268, '2023_06_02_084427_create_doctor_calenders_table', 1);
INSERT INTO public.migrations VALUES (269, '2023_06_02_093337_create_doctor_calender_temps_table', 1);
INSERT INTO public.migrations VALUES (270, '2023_06_06_012222_alter_services_add_col', 1);
INSERT INTO public.migrations VALUES (271, '2023_06_08_021929_alter_my_pets_add_col1', 1);
INSERT INTO public.migrations VALUES (272, '2023_06_09_011908_create_room_types_table', 1);
INSERT INTO public.migrations VALUES (273, '2023_06_09_011956_create_appointment_times_table', 1);
INSERT INTO public.migrations VALUES (274, '2023_06_09_022614_alter_breeds_add_col', 1);
INSERT INTO public.migrations VALUES (275, '2023_06_15_012606_alter_service_quotes_add_col2', 1);
INSERT INTO public.migrations VALUES (276, '2023_06_17_033950_create_service_pets_table', 1);
INSERT INTO public.migrations VALUES (277, '2023_06_19_010946_create_contact_us_table', 1);
INSERT INTO public.migrations VALUES (278, '2023_06_20_005942_alter_service_quotes_add_col3', 1);
INSERT INTO public.migrations VALUES (279, '2023_06_20_010733_create_service_foods_table', 1);
INSERT INTO public.migrations VALUES (280, '2023_06_21_011905_create_groomer_calenders_table', 1);
INSERT INTO public.migrations VALUES (281, '2023_06_21_011930_create_groomer_calender_temps_table', 1);
INSERT INTO public.migrations VALUES (282, '2023_07_20_045159_create_temp_users_table', 1);
INSERT INTO public.migrations VALUES (283, '2023_07_20_140223_add_clug_column_in_category', 1);
INSERT INTO public.migrations VALUES (284, '2023_07_21_043728_add_slug_column_in_services', 1);
INSERT INTO public.migrations VALUES (285, '2023_07_21_103607_add_column_in_service_quotes', 1);
INSERT INTO public.migrations VALUES (286, '2023_07_26_101945_add_room_id_column_in_service_quotes', 1);
INSERT INTO public.migrations VALUES (287, '2023_07_27_052410_create_table_vendor_holiday_dates', 1);
INSERT INTO public.migrations VALUES (288, '2023_07_28_121401_create_doggy_play_time_table', 1);
INSERT INTO public.migrations VALUES (289, '2023_08_01_074201_add_seats_price_column_in_service_quotes', 1);
INSERT INTO public.migrations VALUES (290, '2023_08_01_081258_create_doggy_play_time_temp_bookings', 1);
INSERT INTO public.migrations VALUES (291, '2023_08_03_084950_add_change_mobile_columns_user_table', 1);
INSERT INTO public.migrations VALUES (292, '2023_10_03_061536_db_notifications', 2);
INSERT INTO public.migrations VALUES (293, '2023_10_03_094600_materials', 3);
INSERT INTO public.migrations VALUES (294, '2023_10_03_122513_project_purpose', 3);
INSERT INTO public.migrations VALUES (295, '2023_10_03_124600_room', 3);
INSERT INTO public.migrations VALUES (296, '2023_10_03_125652_square_footage', 3);
INSERT INTO public.migrations VALUES (297, '2023_10_04_065057_aspect_of_room', 3);
INSERT INTO public.migrations VALUES (298, '2023_10_04_070833_type_of_property', 4);
INSERT INTO public.migrations VALUES (299, '2023_10_04_071637_current_project_status', 5);
INSERT INTO public.migrations VALUES (300, '2023_10_04_112506_add_type_to_banners_table', 6);
INSERT INTO public.migrations VALUES (301, '2023_10_04_110658_question', 7);
INSERT INTO public.migrations VALUES (302, '2023_10_05_064516_question_options', 7);
INSERT INTO public.migrations VALUES (303, '2023_10_05_120440_sort_order', 8);
INSERT INTO public.migrations VALUES (304, '2023_10_05_083859_create_division_table', 9);
INSERT INTO public.migrations VALUES (305, '2023_10_05_092108_add_slug_to_division_table', 9);
INSERT INTO public.migrations VALUES (306, '2023_10_05_112337_add_division_to_banners_table', 9);
INSERT INTO public.migrations VALUES (307, '2023_10_06_062757_add_division_to_category_table', 10);
INSERT INTO public.migrations VALUES (308, '2023_10_09_093950_enquiry', 11);
INSERT INTO public.migrations VALUES (309, '2023_10_09_104552_enquiry', 12);
INSERT INTO public.migrations VALUES (310, '2023_10_09_104639_enquiry_details', 12);
INSERT INTO public.migrations VALUES (311, '2023_10_11_053738_ratings', 13);
INSERT INTO public.migrations VALUES (312, '2023_10_12_043742_deliverydays', 14);
INSERT INTO public.migrations VALUES (313, '2023_10_16_070317_fullname', 15);
INSERT INTO public.migrations VALUES (314, '2023_10_19_092411_division', 16);
INSERT INTO public.migrations VALUES (315, '2023_10_20_105059_placeholder', 17);


--
-- Data for Name: moda_main_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.moda_main_categories VALUES (1, 'Head', '2023-08-04 04:57:58', NULL);
INSERT INTO public.moda_main_categories VALUES (2, 'Upper Body', '2023-08-04 04:57:58', NULL);
INSERT INTO public.moda_main_categories VALUES (3, 'Lower Body', '2023-08-04 04:57:58', NULL);
INSERT INTO public.moda_main_categories VALUES (4, 'Footwear', '2023-08-04 04:57:58', NULL);
INSERT INTO public.moda_main_categories VALUES (5, 'Makeup', '2023-08-04 04:57:58', NULL);
INSERT INTO public.moda_main_categories VALUES (6, 'Accessories', '2023-08-04 04:57:58', NULL);


--
-- Data for Name: moda_sub_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: mute_stories; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: my_moda; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: my_moda_items; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: my_pets; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: notifications; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.notifications VALUES (2, 'app', 'TEST', '', '2023-10-20 11:58:00', NULL);


--
-- Data for Name: nottification_tracks; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: product; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product VALUES (8, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, '12mm TMT Bar', 1, 1, 87, NULL, '299691769', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 8, '2023-08-04 11:52:08', '2023-10-19 10:03:22', 87, 0, 0, 8, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (7, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 86, 1, 0, 'Outdoor Paving Tiles', 1, 1, 86, NULL, '475474901', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 7, '2023-08-04 11:46:54', '2023-10-19 10:03:33', 86, 0, 0, 3, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (2, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 86, 1, 0, 'Teba High-Grade Cement', 1, 1, 86, NULL, '163392051', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 2, '2023-08-04 11:28:53', '2023-10-21 07:32:44', 86, 0, 0, 5, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (6, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, 'Construction Blocks', 1, 1, 87, NULL, '951872759', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 6, '2023-08-04 11:41:58', '2023-10-19 10:03:52', 87, 0, 0, 7, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (9, 2, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, 'Cement - Superior Building Material', 1, 1, 87, NULL, '729867449', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 1, 0, 0, '2023-08-04 12:09:05', '2023-08-04 12:18:57', 0, 0, 0, 3, 1, 0, '', 0, 0, 0, 0);
INSERT INTO public.product VALUES (10, 2, NULL, NULL, NULL, NULL, NULL, NULL, 86, 86, 1, 0, 'Sofa', 1, 1, 86, NULL, '172740416', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 1, 0, 11, '2023-10-10 11:45:07', '2023-10-11 05:44:14', 86, 0, 0, 1, 1, 0, '', 0, 0, 0, 0);
INSERT INTO public.product VALUES (5, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 86, 1, 0, 'Construction Bricks', 1, 1, 86, NULL, '172484862', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 5, '2023-08-04 11:37:15', '2023-10-19 10:04:05', 86, 0, 0, 3, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (12, 2, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, 'Sofa set for family', 1, 1, 87, NULL, '537968870', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 15, '2023-10-16 10:29:47', '2023-10-24 05:11:45', 87, 0, 0, 1, 1, 0, '', 0, 0, 0, 1);
INSERT INTO public.product VALUES (4, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, 'Jotun Interior Wall Paint - Premium Emulsion', 1, 1, 87, NULL, '785082600', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 4, '2023-08-04 11:34:48', '2023-10-19 10:04:19', 87, 0, 0, 6, 1, 0, '', 0, 0, 1, 2);
INSERT INTO public.product VALUES (3, 1, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, 'Arkan Cement - High-Grade Portland Cement', 1, 1, 87, NULL, '588485155', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 3, '2023-08-04 11:30:43', '2023-10-19 10:04:37', 87, 0, 0, 4, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 86, 1, 0, 'Structural Steel', 1, 1, 86, NULL, '395201259', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 1, '2023-08-04 11:10:39', '2023-10-19 10:05:01', 86, 0, 0, 1, 1, 0, '', 0, 0, 1, 2);
INSERT INTO public.product VALUES (13, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 0, 1, 0, 'Dalmia Cement', 1, 1, 86, NULL, '883146001', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 19, '2023-10-20 06:48:09', NULL, 86, 0, 0, 9, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (14, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 0, 1, 0, 'Hollow Block Bricks (1080 PCS)', 1, 1, 86, NULL, '387484568', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 20, '2023-10-20 06:52:44', NULL, 86, 0, 0, 9, 1, 0, '', 0, 0, 1, 2);
INSERT INTO public.product VALUES (19, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 0, 1, 0, 'Sulfate Resistance Portland Cement', 1, 1, 86, NULL, '266439295', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 25, '2023-10-20 07:21:01', NULL, 86, 0, 0, 5, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (15, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 86, 1, 0, 'Aggregates 10,000 Tons Per Day', 1, 1, 86, NULL, '98347739', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 21, '2023-10-20 07:07:14', '2023-10-20 08:29:46', 86, 0, 0, 4, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (17, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 86, 1, 0, 'G.I. Steel Board Without Hook', 1, 1, 86, NULL, '465171048', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 23, '2023-10-20 07:14:26', '2023-10-20 09:12:42', 86, 0, 0, 7, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (16, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 86, 1, 0, 'AAC Blocks', 1, 1, 86, NULL, '201791267', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 22, '2023-10-20 07:10:42', '2023-10-20 09:13:21', 86, 0, 0, 4, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (18, 1, NULL, NULL, NULL, NULL, NULL, NULL, 86, 86, 1, 0, 'Fiber Cement Board SCG Thailand', 1, 1, 86, NULL, '200136863', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 24, '2023-10-20 07:17:03', '2023-10-20 09:13:38', 86, 0, 0, 4, 1, 0, '', 0, 0, 0, 2);
INSERT INTO public.product VALUES (11, 2, NULL, NULL, NULL, NULL, NULL, NULL, 87, 87, 1, 0, 'Sofa', 1, 1, 87, NULL, '727992153', 0, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, 0, 0, 0, 0, 0, 0, NULL, NULL, 0, 0, 0, 0, 0, 0, 0, 13, '2023-10-16 10:25:28', '2023-10-24 05:12:12', 87, 0, 0, 1, 1, 0, '', 0, 0, 0, 1);


--
-- Data for Name: order_products; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.order_products VALUES (1, 1, 8, 8, 1, 5, 100, 0, 500, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 500, 0);
INSERT INTO public.order_products VALUES (2, 2, 8, 8, 1, 5, 100, 0, 500, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 500, 0);
INSERT INTO public.order_products VALUES (3, 3, 8, 8, 1, 5, 100, 0, 500, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 500, 0);
INSERT INTO public.order_products VALUES (4, 3, 7, 7, 1, 3, 20, 0, 60, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 60, 0);
INSERT INTO public.order_products VALUES (5, 3, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (6, 4, 7, 7, 1, 3, 20, 0, 60, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 60, 0);
INSERT INTO public.order_products VALUES (7, 4, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (8, 5, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (9, 6, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (10, 7, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (11, 8, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (12, 9, 8, 8, 1, 3, 100, 0, 300, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 300, 0);
INSERT INTO public.order_products VALUES (13, 10, 8, 8, 1, 2, 100, 0, 200, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 200, 0);
INSERT INTO public.order_products VALUES (14, 11, 8, 8, 1, 3, 100, 0, 300, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 300, 0);
INSERT INTO public.order_products VALUES (15, 11, 10, 11, 2, 1, 100, 0, 100, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 100, 0);
INSERT INTO public.order_products VALUES (16, 12, 10, 11, 2, 1, 100, 0, 100, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 100, 0);
INSERT INTO public.order_products VALUES (17, 13, 7, 7, 1, 2, 20, 0, 40, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 40, 0);
INSERT INTO public.order_products VALUES (18, 13, 11, 14, 2, 1, 110, 0, 110, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 110, 0);
INSERT INTO public.order_products VALUES (19, 13, 12, 18, 2, 1, 150, 0, 150, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 150, 0);
INSERT INTO public.order_products VALUES (20, 13, 8, 8, 1, 5, 100, 0, 500, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 500, 0);
INSERT INTO public.order_products VALUES (21, 14, 7, 7, 1, 5, 20, 0, 100, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 100, 0);
INSERT INTO public.order_products VALUES (22, 15, 5, 5, 1, 1, 5, 0, 5, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 5, 0);
INSERT INTO public.order_products VALUES (23, 16, 6, 6, 1, 1, 8, 0, 8, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 8, 0);
INSERT INTO public.order_products VALUES (24, 17, 1, 1, 1, 1, 100, 0, 100, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 100, 0);
INSERT INTO public.order_products VALUES (25, 18, 11, 14, 2, 5, 110, 55, 550, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 495, 0);
INSERT INTO public.order_products VALUES (26, 18, 11, 14, 2, 1, 110, 11, 110, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 99, 0);
INSERT INTO public.order_products VALUES (27, 19, 8, 8, 1, 1, 100, 0, 100, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 100, 0);
INSERT INTO public.order_products VALUES (28, 20, 7, 7, 1, 1, 20, 0, 20, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 20, 0);
INSERT INTO public.order_products VALUES (29, 21, 7, 7, 1, 1, 20, 0, 20, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 20, 0);
INSERT INTO public.order_products VALUES (30, 22, 6, 6, 1, 1, 8, 0, 8, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 8, 0);
INSERT INTO public.order_products VALUES (31, 23, 5, 5, 1, 1, 5, 0, 5, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 5, 0);
INSERT INTO public.order_products VALUES (32, 24, 12, 18, 2, 1, 150, 0, 150, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 150, 0);
INSERT INTO public.order_products VALUES (33, 25, 12, 18, 2, 1, 150, 0, 150, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 150, 0);
INSERT INTO public.order_products VALUES (34, 26, 11, 14, 2, 2, 110, 0, 220, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 220, 0);
INSERT INTO public.order_products VALUES (35, 26, 12, 18, 2, 1, 150, 0, 150, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 150, 0);
INSERT INTO public.order_products VALUES (36, 27, 12, 18, 2, 3, 150, 0, 450, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 450, 0);
INSERT INTO public.order_products VALUES (37, 28, 12, 18, 2, 3, 150, 0, 450, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 450, 0);
INSERT INTO public.order_products VALUES (38, 29, 19, 25, 1, 5, 77, 0, 385, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 385, 0);
INSERT INTO public.order_products VALUES (39, 29, 12, 18, 2, 5, 150, 0, 750, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 750, 0);
INSERT INTO public.order_products VALUES (40, 30, 19, 25, 1, 5, 77, 0, 385, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 385, 0);
INSERT INTO public.order_products VALUES (41, 31, 19, 25, 1, 1, 77, 0, 77, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 77, 0);
INSERT INTO public.order_products VALUES (42, 31, 12, 18, 2, 2, 150, 0, 300, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 300, 0);
INSERT INTO public.order_products VALUES (43, 32, 12, 18, 2, 1, 150, 0, 150, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 150, 0);
INSERT INTO public.order_products VALUES (44, 33, 11, 14, 2, 1, 110, 0, 110, 87, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 110, 0);
INSERT INTO public.order_products VALUES (45, 34, 18, 24, 1, 1, 83.25, 0, 83.25, 86, 1, 0, 0, 0, NULL, 0, 0, NULL, NULL, NULL, 0, 83.25, 0);


--
-- Data for Name: order_status_histroys; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.orders VALUES (18, '936530c8d1dc34b1697695953', 93, 13, 660, 33, 66, 627, 2, 4, '2023-10-19 06:13:09', 2, 6, 0, 0, 0, 0, '2023-10-19 06:13:09', '2023-10-19 12:25:58', 'HUJK100', 1, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (2, '9565266ac5a48c41697016517', 95, 1, 500, 0, 0, 500, 2, 0, '2023-10-11 09:28:52', 1, 5, 0, 0, 0, 0, '2023-10-11 09:28:52', '2023-10-11 09:28:52', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (3, '9365266a55afbf61697016405', 93, 1, 760, 0, 0, 760, 2, 0, '2023-10-11 09:33:51', 3, 10, 0, 0, 0, 0, '2023-10-11 09:33:51', '2023-10-11 09:33:51', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (4, '9365267216522e71697018390', 93, 2, 260, 0, 0, 260, 2, 0, '2023-10-11 10:00:32', 2, 5, 0, 0, 0, 0, '2023-10-11 10:00:32', '2023-10-11 10:00:32', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (5, '93652673a93a6981697018793', 93, 2, 200, 0, 0, 200, 2, 0, '2023-10-11 10:06:58', 1, 2, 0, 0, 0, 0, '2023-10-11 10:06:58', '2023-10-11 10:06:58', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (6, '9365267611d03231697019409', 93, 2, 200, 0, 0, 200, 2, 0, '2023-10-11 10:17:26', 1, 2, 0, 0, 0, 0, '2023-10-11 10:17:26', '2023-10-11 10:17:26', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (7, '9665268b2a71aec1697024810', 96, 1, 200, 0, 0, 200, 2, 0, '2023-10-11 11:47:20', 1, 2, 0, 0, 0, 0, '2023-10-11 11:47:20', '2023-10-11 11:47:20', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (26, '11565323559a266e1697789273', 115, 0, 370, 18.5, 0, 388.5, 2, 1, '2023-10-20 08:08:15', 2, 3, 0, 0, 0, 0, '2023-10-20 08:08:15', '2023-10-20 08:34:14', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (9, '936526a82f36c501697032239', 93, 2, 300, 0, 0, 300, 2, 0, '2023-10-11 13:51:14', 1, 3, 0, 0, 0, 0, '2023-10-11 13:51:14', '2023-10-11 13:51:14', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (10, '976529459a443861697203610', 97, 0, 200, 0, 0, 200, 2, 0, '2023-10-13 13:27:24', 1, 2, 0, 0, 0, 0, '2023-10-13 13:27:24', '2023-10-13 13:27:24', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (11, '98652a8bab321a31697287083', 98, 8, 400, 0, 0, 400, 2, 0, '2023-10-14 12:38:41', 2, 4, 0, 0, 0, 0, '2023-10-14 12:38:41', '2023-10-14 12:38:41', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (12, '98652aa87663b401697294454', 98, 8, 100, 0, 0, 100, 2, 4, '2023-10-14 14:41:46', 1, 1, 0, 0, 0, 0, '2023-10-14 14:41:46', '2023-10-18 08:32:06', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (14, '93652fbff6406931697628150', 93, 13, 100, 5, 0, 105, 2, 4, '2023-10-18 11:23:00', 1, 5, 0, 0, 0, 0, '2023-10-18 11:23:00', '2023-10-18 11:23:30', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (13, '93652f8b3df40a71697614653', 93, 13, 800, 40, 0, 840, 2, 4, '2023-10-18 07:38:15', 4, 9, 0, 0, 0, 0, '2023-10-18 07:38:15', '2023-10-18 08:14:29', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (19, '936531190c6962c1697716492', 93, 13, 100, 5, 0, 105, 2, 0, '2023-10-19 11:55:28', 1, 1, 0, 0, 0, 0, '2023-10-19 11:55:28', '2023-10-19 11:55:28', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (15, '93652fc404a93f11697629188', 93, 13, 5, 0.25, 0, 5.25, 2, 4, '2023-10-18 11:40:09', 1, 1, 0, 0, 0, 0, '2023-10-18 11:40:09', '2023-10-18 11:43:21', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (16, '93652fc56caaff11697629548', 93, 13, 8, 0.4, 0, 8.4, 2, 4, '2023-10-18 11:46:14', 1, 1, 0, 0, 0, 0, '2023-10-18 11:46:14', '2023-10-18 11:46:38', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (17, '93652fc67c16e141697629820', 93, 13, 100, 5, 0, 105, 2, 4, '2023-10-18 11:50:40', 1, 1, 0, 0, 0, 0, '2023-10-18 11:50:40', '2023-10-18 11:50:59', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (20, '93653119a242c971697716642', 93, 13, 20, 1, 0, 21, 2, 2, '2023-10-19 11:57:51', 1, 1, 0, 0, 0, 0, '2023-10-19 11:57:51', '2023-10-19 12:56:36', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (8, '9665268bbc880fb1697024956', 96, 0, 200, 0, 0, 200, 2, 4, '2023-10-11 11:49:41', 1, 2, 0, 0, 0, 0, '2023-10-11 11:49:41', '2023-10-18 12:02:19', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (1, '9565266a0db9a381697016333', 95, 1, 500, 0, 0, 500, 2, 1, '2023-10-11 09:27:38', 1, 5, 0, 0, 0, 0, '2023-10-11 09:27:38', '2023-10-18 12:18:34', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (27, '107653252a8409091697796776', 107, 0, 450, 22.5, 0, 472.5, 2, 4, '2023-10-20 10:13:20', 1, 3, 0, 0, 0, 0, '2023-10-20 10:13:20', '2023-10-20 10:14:19', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (22, '9365311d6ce03971697717612', 93, 13, 8, 0.4, 0, 8.4, 2, 4, '2023-10-19 12:14:09', 1, 1, 0, 0, 0, 0, '2023-10-19 12:14:09', '2023-10-19 12:31:04', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (24, '11065321ac4978361697782468', 110, 19, 150, 7.5, 0, 157.5, 2, 4, '2023-10-20 06:15:19', 1, 1, 0, 0, 0, 0, '2023-10-20 06:15:19', '2023-10-20 06:57:28', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (30, '9565326d70dedb61697803632', 95, 1, 385, 19.25, 0, 404.25, 2, 2, '2023-10-20 12:07:19', 1, 5, 0, 0, 0, 0, '2023-10-20 12:07:19', '2023-10-20 14:00:02', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (21, '9365311bb9e608f1697717177', 93, 13, 20, 1, 0, 21, 2, 4, '2023-10-19 12:06:46', 1, 1, 0, 0, 0, 0, '2023-10-19 12:06:46', '2023-10-19 12:51:06', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (25, '1156532331bb06e81697788699', 115, 0, 150, 7.5, 0, 157.5, 2, 2, '2023-10-20 07:58:44', 1, 1, 0, 0, 0, 0, '2023-10-20 07:58:44', '2023-10-20 08:33:44', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (28, '110653255f4a98b61697797620', 110, 19, 450, 22.5, 0, 472.5, 2, 4, '2023-10-20 10:27:23', 1, 3, 0, 0, 0, 0, '2023-10-20 10:27:23', '2023-10-20 10:28:21', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (29, '9565326cea698af1697803498', 95, 1, 1135, 56.75, 0, 1191.75, 2, 0, '2023-10-20 12:05:06', 2, 10, 0, 0, 0, 0, '2023-10-20 12:05:06', '2023-10-20 12:05:06', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (31, '966533933c8ce611697878844', 96, 18, 377, 18.85, 0, 395.85, 2, 0, '2023-10-21 09:01:13', 2, 3, 0, 0, 0, 0, '2023-10-21 09:01:13', '2023-10-21 09:01:13', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (32, '96653393be522711697878974', 96, 18, 150, 7.5, 0, 157.5, 2, 0, '2023-10-21 09:03:15', 1, 1, 0, 0, 0, 0, '2023-10-21 09:03:15', '2023-10-21 09:03:15', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (23, '9365311e10a9b171697717776', 93, 13, 5, 0.25, 0, 5.25, 2, 4, '2023-10-19 12:16:40', 1, 1, 0, 0, 0, 0, '2023-10-19 12:16:40', '2023-10-23 06:07:58', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (33, '9365360e21b40671698041377', 93, 14, 110, 5.5, 0, 115.5, 2, 4, '2023-10-23 06:10:02', 1, 1, 0, 0, 0, 0, '2023-10-23 06:10:02', '2023-10-23 06:10:14', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);
INSERT INTO public.orders VALUES (34, '93653613f43d0b81698042868', 93, 14, 83.25, 4.16, 0, 87.41, 2, 4, '2023-10-23 06:34:44', 1, 1, 0, 0, 0, 0, '2023-10-23 06:34:44', '2023-10-23 06:35:00', NULL, 0, 0, 0, NULL, 0, 0, NULL, 0, NULL, 0, 0);


--
-- Data for Name: password_resets; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: payment_report; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.payment_report VALUES (1, '956525462ea2f611696941614', 'P', 95, 'pi_3NzfEQBjsMxFtgBe0g8RB2Vp', 1500.00, 1, 0.00, 0.00, '2023-10-10 12:40:15', NULL, NULL);
INSERT INTO public.payment_report VALUES (2, '9565254703cadc81696941827', 'P', 95, 'pi_3NzfHsBjsMxFtgBe0fpV8zA6', 1500.00, 1, 0.00, 0.00, '2023-10-10 12:43:48', NULL, NULL);
INSERT INTO public.payment_report VALUES (3, '95652548d596e131696942293', 'P', 95, 'pi_3NzfPNBjsMxFtgBe1W3Np6Cd', 2000.00, 1, 0.00, 0.00, '2023-10-10 12:51:33', NULL, NULL);
INSERT INTO public.payment_report VALUES (4, '9565266a0db9a381697016333', 'A', 95, 'pi_3NzyfaBjsMxFtgBe04wOMOl6', 500.00, 1, 0.00, 0.00, '2023-10-11 09:25:34', '2023-10-11 09:27:38', NULL);
INSERT INTO public.payment_report VALUES (6, '9565266ac5a48c41697016517', 'A', 95, 'pi_3NzyiXBjsMxFtgBe0t9dO1JH', 500.00, 1, 0.00, 0.00, '2023-10-11 09:28:38', '2023-10-11 09:28:52', NULL);
INSERT INTO public.payment_report VALUES (5, '9365266a55afbf61697016405', 'A', 93, 'pi_3NzygjBjsMxFtgBe1gmHC9ur', 760.00, 1, 0.00, 0.00, '2023-10-11 09:26:46', '2023-10-11 09:33:51', NULL);
INSERT INTO public.payment_report VALUES (7, '9365267216522e71697018390', 'A', 93, 'pi_3NzzCkBjsMxFtgBe1ZzZ7kFl', 260.00, 1, 0.00, 0.00, '2023-10-11 09:59:50', '2023-10-11 10:00:32', NULL);
INSERT INTO public.payment_report VALUES (8, '93652673a93a6981697018793', 'A', 93, 'pi_3NzzJFBjsMxFtgBe0CzIDP95', 200.00, 1, 0.00, 0.00, '2023-10-11 10:06:33', '2023-10-11 10:06:58', NULL);
INSERT INTO public.payment_report VALUES (9, '9365267611d03231697019409', 'A', 93, 'pi_3NzzTCBjsMxFtgBe01F1NGY3', 200.00, 1, 0.00, 0.00, '2023-10-11 10:16:50', '2023-10-11 10:17:26', NULL);
INSERT INTO public.payment_report VALUES (10, '9665268b2a71aec1697024810', 'A', 96, 'pi_3O00sIBjsMxFtgBe1dwkdg8y', 200.00, 1, 0.00, 0.00, '2023-10-11 11:46:50', '2023-10-11 11:47:20', NULL);
INSERT INTO public.payment_report VALUES (11, '9665268bbc880fb1697024956', 'A', 96, 'pi_3O00ueBjsMxFtgBe0d8BprbX', 200.00, 1, 0.00, 0.00, '2023-10-11 11:49:17', '2023-10-11 11:49:41', NULL);
INSERT INTO public.payment_report VALUES (12, '936526a80f5bf301697032207', 'P', 93, 'pi_3O02nbBjsMxFtgBe0Lx4GdGe', 300.00, 1, 0.00, 0.00, '2023-10-11 13:50:07', NULL, NULL);
INSERT INTO public.payment_report VALUES (13, '936526a82f36c501697032239', 'A', 93, 'pi_3O02o7BjsMxFtgBe10IVxesW', 300.00, 1, 0.00, 0.00, '2023-10-11 13:50:39', '2023-10-11 13:51:14', NULL);
INSERT INTO public.payment_report VALUES (14, '976529459a443861697203610', 'A', 97, 'pi_3O0lOABjsMxFtgBe1nw7DAD7', 200.00, 1, 0.00, 0.00, '2023-10-13 13:26:50', '2023-10-13 13:27:24', NULL);
INSERT INTO public.payment_report VALUES (15, '98652a8ba993d3e1697287081', 'P', 98, 'pi_3O176TBjsMxFtgBe0X0kpuOl', 400.00, 1, 0.00, 0.00, '2023-10-14 12:38:02', NULL, NULL);
INSERT INTO public.payment_report VALUES (16, '98652a8bab321a31697287083', 'A', 98, 'pi_3O176VBjsMxFtgBe1nvkYT40', 400.00, 1, 0.00, 0.00, '2023-10-14 12:38:03', '2023-10-14 12:38:41', NULL);
INSERT INTO public.payment_report VALUES (17, '98652aa87663b401697294454', 'A', 98, 'pi_3O191OBjsMxFtgBe0DJtpvYn', 100.00, 1, 0.00, 0.00, '2023-10-14 14:40:54', '2023-10-14 14:41:46', NULL);
INSERT INTO public.payment_report VALUES (18, '93652f8b3df40a71697614653', 'A', 93, 'pi_3O2UJuBjsMxFtgBe0YzPISiP', 840.00, 1, 40.00, 0.00, '2023-10-18 07:37:34', '2023-10-18 07:38:15', NULL);
INSERT INTO public.payment_report VALUES (19, '93652fbff6406931697628150', 'A', 93, 'pi_3O2XpaBjsMxFtgBe0ENuIZxo', 105.00, 1, 5.00, 0.00, '2023-10-18 11:22:30', '2023-10-18 11:23:00', NULL);
INSERT INTO public.payment_report VALUES (20, '93652fc404a93f11697629188', 'A', 93, 'pi_3O2Y6KBjsMxFtgBe0979ZpKG', 5.25, 1, 0.25, 0.00, '2023-10-18 11:39:49', '2023-10-18 11:40:09', NULL);
INSERT INTO public.payment_report VALUES (21, '93652fc56b786d81697629547', 'P', 93, 'pi_3O2YC7BjsMxFtgBe1A0KZ2s2', 8.40, 1, 0.40, 0.00, '2023-10-18 11:45:47', NULL, NULL);
INSERT INTO public.payment_report VALUES (22, '93652fc56caaff11697629548', 'A', 93, 'pi_3O2YC8BjsMxFtgBe0NexVkz8', 8.40, 1, 0.40, 0.00, '2023-10-18 11:45:49', '2023-10-18 11:46:14', NULL);
INSERT INTO public.payment_report VALUES (23, '93652fc67c16e141697629820', 'A', 93, 'pi_3O2YGWBjsMxFtgBe1Lp7XEGa', 105.00, 1, 5.00, 0.00, '2023-10-18 11:50:20', '2023-10-18 11:50:40', NULL);
INSERT INTO public.payment_report VALUES (24, '93652fe831972591697638449', 'P', 93, 'pi_3O2aVhBjsMxFtgBe0j3teqRk', 693.00, 1, 33.00, 0.00, '2023-10-18 14:14:10', NULL, NULL);
INSERT INTO public.payment_report VALUES (25, '956530bcb2c3dfd1697692850', 'P', 95, 'pi_3O2of8BjsMxFtgBe03ldx1zT', 712.50, 1, 37.50, 0.00, '2023-10-19 05:20:51', NULL, NULL);
INSERT INTO public.payment_report VALUES (26, '936530c8d1dc34b1697695953', 'A', 93, 'pi_3O2pTCBjsMxFtgBe1cWBpPRC', 627.00, 1, 33.00, 0.00, '2023-10-19 06:12:34', '2023-10-19 06:13:09', NULL);
INSERT INTO public.payment_report VALUES (27, '936531190c6962c1697716492', 'A', 93, 'pi_3O2uoSBjsMxFtgBe1bXGa7eu', 105.00, 1, 5.00, 0.00, '2023-10-19 11:54:52', '2023-10-19 11:55:28', NULL);
INSERT INTO public.payment_report VALUES (28, '93653119a242c971697716642', 'A', 93, 'pi_3O2uqsBjsMxFtgBe1LvUFGhP', 21.00, 1, 1.00, 0.00, '2023-10-19 11:57:22', '2023-10-19 11:57:51', NULL);
INSERT INTO public.payment_report VALUES (29, '9365311bb9e608f1697717177', 'A', 93, 'pi_3O2uzWBjsMxFtgBe1WNP4JCy', 21.00, 1, 1.00, 0.00, '2023-10-19 12:06:18', '2023-10-19 12:06:46', NULL);
INSERT INTO public.payment_report VALUES (30, '9365311d6ce03971697717612', 'A', 93, 'pi_3O2v6XBjsMxFtgBe0drNwjTf', 8.40, 1, 0.40, 0.00, '2023-10-19 12:13:33', '2023-10-19 12:14:09', NULL);
INSERT INTO public.payment_report VALUES (31, '9365311e10a9b171697717776', 'A', 93, 'pi_3O2v9ABjsMxFtgBe1l5YE7yz', 5.25, 1, 0.25, 0.00, '2023-10-19 12:16:17', '2023-10-19 12:16:40', NULL);
INSERT INTO public.payment_report VALUES (32, '11065321a29719a41697782313', 'P', 110, 'pi_3O3Bw5BjsMxFtgBe1hxcsTyY', 157.50, 1, 7.50, 0.00, '2023-10-20 06:11:53', NULL, NULL);
INSERT INTO public.payment_report VALUES (33, '11065321ac4978361697782468', 'A', 110, 'pi_3O3ByaBjsMxFtgBe0V5ySKOB', 157.50, 1, 7.50, 0.00, '2023-10-20 06:14:29', '2023-10-20 06:15:19', NULL);
INSERT INTO public.payment_report VALUES (34, '1156532331bb06e81697788699', 'A', 115, 'pi_3O3Db5BjsMxFtgBe1n0eKg2n', 157.50, 1, 7.50, 0.00, '2023-10-20 07:58:20', '2023-10-20 07:58:44', NULL);
INSERT INTO public.payment_report VALUES (35, '11565323559a266e1697789273', 'A', 115, 'pi_3O3DkLBjsMxFtgBe07BIaUXq', 388.50, 1, 18.50, 0.00, '2023-10-20 08:07:54', '2023-10-20 08:08:15', NULL);
INSERT INTO public.payment_report VALUES (36, '107653252a8409091697796776', 'A', 107, 'pi_3O3FhMBjsMxFtgBe1ia09wpz', 472.50, 1, 22.50, 0.00, '2023-10-20 10:12:56', '2023-10-20 10:13:20', NULL);
INSERT INTO public.payment_report VALUES (37, '110653255f4a98b61697797620', 'A', 110, 'pi_3O3FuyBjsMxFtgBe13jSKqbo', 472.50, 1, 22.50, 0.00, '2023-10-20 10:27:01', '2023-10-20 10:27:23', NULL);
INSERT INTO public.payment_report VALUES (38, '9565326ce7c36001697803495', 'P', 95, 'pi_3O3HRkBjsMxFtgBe1vDZ7pf0', 1116.75, 1, 56.75, 0.00, '2023-10-20 12:04:56', NULL, NULL);
INSERT INTO public.payment_report VALUES (39, '9565326cea698af1697803498', 'A', 95, 'pi_3O3HRmBjsMxFtgBe0YLw5ZKa', 1191.75, 1, 56.75, 0.00, '2023-10-20 12:04:58', '2023-10-20 12:05:06', NULL);
INSERT INTO public.payment_report VALUES (40, '9565326d70dedb61697803632', 'A', 95, 'pi_3O3HTxBjsMxFtgBe0cpunjvZ', 404.25, 1, 19.25, 0.00, '2023-10-20 12:07:13', '2023-10-20 12:07:20', NULL);
INSERT INTO public.payment_report VALUES (41, '966533933c8ce611697878844', 'A', 96, 'pi_3O3b32BjsMxFtgBe1K9Sjdvy', 395.85, 1, 18.85, 0.00, '2023-10-21 09:00:44', '2023-10-21 09:01:13', NULL);
INSERT INTO public.payment_report VALUES (42, '96653393be522711697878974', 'A', 96, 'pi_3O3b58BjsMxFtgBe1QkiJORA', 157.50, 1, 7.50, 0.00, '2023-10-21 09:02:54', '2023-10-21 09:03:15', NULL);
INSERT INTO public.payment_report VALUES (43, '9365360e21b40671698041377', 'A', 93, 'pi_3O4HKYBjsMxFtgBe0cJaSGNP', 115.50, 1, 5.50, 0.00, '2023-10-23 06:09:38', '2023-10-23 06:10:02', NULL);
INSERT INTO public.payment_report VALUES (44, '93653613f024af41698042864', 'P', 93, 'pi_3O4HiWBjsMxFtgBe18N60hpg', 87.41, 1, 4.16, 0.00, '2023-10-23 06:34:24', NULL, NULL);
INSERT INTO public.payment_report VALUES (45, '93653613f43d0b81698042868', 'A', 93, 'pi_3O4HiaBjsMxFtgBe0DVC54nf', 87.41, 1, 4.16, 0.00, '2023-10-23 06:34:28', '2023-10-23 06:34:44', NULL);


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.personal_access_tokens VALUES (1, 'App\Models\User', 88, 'Personal Access Token', '6e83aad9563ab109e546792af165751473e578bb86cb2abad8255c5a39c64309', '["*"]', NULL, '2023-09-20 07:06:53', '2023-09-20 07:06:53');
INSERT INTO public.personal_access_tokens VALUES (2, 'App\Models\User', 88, 'Personal Access Token', 'e306a660acfa8a844a9a13c19109e5c3e8443d5969886666f59abcbc3cfcf609', '["*"]', NULL, '2023-09-20 07:06:53', '2023-09-20 07:06:53');
INSERT INTO public.personal_access_tokens VALUES (3, 'App\Models\User', 88, 'Personal Access Token', '677633c5e536816c252a7d07da1c709c8df08cd99615c0bf537e30585a007903', '["*"]', NULL, '2023-09-20 07:07:02', '2023-09-20 07:07:02');
INSERT INTO public.personal_access_tokens VALUES (4, 'App\Models\User', 88, 'Personal Access Token', 'ab56416487833f6348fc52aa7ad8a4f3670378b62bca1e7fcdfa007537e77966', '["*"]', NULL, '2023-09-20 07:11:03', '2023-09-20 07:11:03');
INSERT INTO public.personal_access_tokens VALUES (5, 'App\Models\User', 88, 'Personal Access Token', '828ede3eb84dffa3b497a4bfcdd79769edf8aef2bf28c645ce5b95378ff632f9', '["*"]', NULL, '2023-09-20 08:41:39', '2023-09-20 08:41:39');
INSERT INTO public.personal_access_tokens VALUES (6, 'App\Models\User', 88, 'Personal Access Token', 'da45adf449f66fec78f37cfdf91dfef750470975f0ee302fb3684b18cf714653', '["*"]', NULL, '2023-09-20 10:15:15', '2023-09-20 10:15:15');
INSERT INTO public.personal_access_tokens VALUES (7, 'App\Models\User', 88, 'Personal Access Token', '457b6e81fdc8c9f889b24da1e77a680ab6cf8998264caf6649c8d5b5b700f626', '["*"]', NULL, '2023-09-21 07:08:51', '2023-09-21 07:08:51');
INSERT INTO public.personal_access_tokens VALUES (8, 'App\Models\User', 89, 'Personal Access Token', 'a7fe312da62d1350a492c5a83a7b4f1ad02a44d242fa44c8757698cf7520bf9f', '["*"]', NULL, '2023-09-21 07:12:51', '2023-09-21 07:12:51');
INSERT INTO public.personal_access_tokens VALUES (9, 'App\Models\User', 89, 'Personal Access Token', 'f8ee60159e98f7760ee7c4e6db8eba31b08ac14d8164441aa007864d68acf844', '["*"]', NULL, '2023-09-21 07:12:52', '2023-09-21 07:12:52');
INSERT INTO public.personal_access_tokens VALUES (10, 'App\Models\User', 88, 'Personal Access Token', '18959062e5e9954e928563d88db8582cec4ad9acb45cf39dabb5da216ec119cf', '["*"]', NULL, '2023-09-21 08:45:41', '2023-09-21 08:45:41');
INSERT INTO public.personal_access_tokens VALUES (11, 'App\Models\User', 88, 'Personal Access Token', '430e05835b9c307fc16ccdb8ebedf012c5a475d9099b2e9b042bf78ab87257c1', '["*"]', NULL, '2023-09-21 08:58:58', '2023-09-21 08:58:58');
INSERT INTO public.personal_access_tokens VALUES (12, 'App\Models\User', 88, 'Personal Access Token', 'cddb7a7a289109e7b6767b5abf7af0c173105f225f357d6d54aa55ac82f919a2', '["*"]', NULL, '2023-09-21 10:38:58', '2023-09-21 10:38:58');
INSERT INTO public.personal_access_tokens VALUES (13, 'App\Models\User', 90, 'Personal Access Token', '4790db4faa0cda11b885fd26bba2462485a70531d0ad58778106d14874a0d803', '["*"]', NULL, '2023-09-21 11:12:10', '2023-09-21 11:12:10');
INSERT INTO public.personal_access_tokens VALUES (14, 'App\Models\User', 90, 'Personal Access Token', 'f06c25a80ebde493e59be3f99c9d794393dbb1c36f20570fd33740bb72c49a4d', '["*"]', NULL, '2023-09-21 11:12:10', '2023-09-21 11:12:10');
INSERT INTO public.personal_access_tokens VALUES (15, 'App\Models\User', 90, 'Personal Access Token', '6b27da40a330b2580949dc7a98bc9469a61121af232ab118187e665034a23b64', '["*"]', NULL, '2023-09-21 11:13:11', '2023-09-21 11:13:11');
INSERT INTO public.personal_access_tokens VALUES (16, 'App\Models\User', 90, 'Personal Access Token', 'df7fcecbc5daa04489de054fadfb6e1228e441ffb8086b81386b48aecbe5eb6c', '["*"]', NULL, '2023-09-21 12:42:09', '2023-09-21 12:42:09');
INSERT INTO public.personal_access_tokens VALUES (17, 'App\Models\User', 90, 'Personal Access Token', 'fde2d0cb97322a771c223a88358c946eb728f13cbc2756c84570d0218b012a6a', '["*"]', NULL, '2023-09-21 17:02:12', '2023-09-21 17:02:12');
INSERT INTO public.personal_access_tokens VALUES (18, 'App\Models\User', 88, 'Personal Access Token', '8825213c833aebc8d34f97fccfe5f8f5bc8d1cd3d01e42cbd01275438024a4dc', '["*"]', NULL, '2023-09-21 17:07:28', '2023-09-21 17:07:28');
INSERT INTO public.personal_access_tokens VALUES (19, 'App\Models\User', 88, 'Personal Access Token', 'f0568172d2af2ed828740a77c49920ae80543b5c6877dcf4b36029fd9aed9dd6', '["*"]', NULL, '2023-09-21 17:38:05', '2023-09-21 17:38:05');
INSERT INTO public.personal_access_tokens VALUES (20, 'App\Models\User', 90, 'Personal Access Token', '4a50bd88567beab5cca8436463230205861591a8bec0f0e929e3324314b737b3', '["*"]', NULL, '2023-09-21 17:59:03', '2023-09-21 17:59:03');
INSERT INTO public.personal_access_tokens VALUES (21, 'App\Models\User', 90, 'Personal Access Token', 'dca0f8529441f60cecf7d3c186dc86b20d00a99d19bed20e28613d07511d5569', '["*"]', NULL, '2023-09-21 18:17:41', '2023-09-21 18:17:41');
INSERT INTO public.personal_access_tokens VALUES (22, 'App\Models\User', 90, 'Personal Access Token', 'f15e1fbab880ae2b87ac6c3ab0cd34d473adb136c1f8774cd39e792c8de1bff1', '["*"]', NULL, '2023-09-21 19:15:39', '2023-09-21 19:15:39');
INSERT INTO public.personal_access_tokens VALUES (23, 'App\Models\User', 90, 'Personal Access Token', '2c56e140db69670b09a4f2898af67ba0e1d12f5ffba1acb32bde52e5df928be7', '["*"]', NULL, '2023-09-21 19:18:41', '2023-09-21 19:18:41');
INSERT INTO public.personal_access_tokens VALUES (24, 'App\Models\User', 91, 'Personal Access Token', 'ea0e8c45d34d9140d08f538ba723e4a0aeecefd0f5b11a8b273f37d6ff3a2007', '["*"]', NULL, '2023-09-21 20:00:39', '2023-09-21 20:00:39');
INSERT INTO public.personal_access_tokens VALUES (25, 'App\Models\User', 91, 'Personal Access Token', '1a08eddb65b24acab779d4f04505f1b9832aa1966e1dc69192ed11cdb236e663', '["*"]', NULL, '2023-09-21 20:00:39', '2023-09-21 20:00:39');
INSERT INTO public.personal_access_tokens VALUES (26, 'App\Models\User', 91, 'Personal Access Token', '78f9eea9ef6d1eab2f62226e3df3801c8f33b70e718892ff5f511c007ab169ed', '["*"]', NULL, '2023-09-21 20:13:07', '2023-09-21 20:13:07');
INSERT INTO public.personal_access_tokens VALUES (27, 'App\Models\User', 90, 'Personal Access Token', '7f3242cd29c374f25a7a13618c3ff2f0f008ee81da2a94950ad2e0e2a5b6d249', '["*"]', NULL, '2023-09-21 20:14:31', '2023-09-21 20:14:31');
INSERT INTO public.personal_access_tokens VALUES (28, 'App\Models\User', 92, 'Personal Access Token', 'e4037a0f08983ffa5d5d011e280421cdb96c95b6bfc5d762a0c2152b32310c2a', '["*"]', NULL, '2023-09-21 20:24:05', '2023-09-21 20:24:05');
INSERT INTO public.personal_access_tokens VALUES (29, 'App\Models\User', 92, 'Personal Access Token', '23ea93fa1baf43fc5cbfbf83e6ce6a96f0a81679e95cdfcc71e8d2329a7f3a1d', '["*"]', NULL, '2023-09-21 20:24:05', '2023-09-21 20:24:05');
INSERT INTO public.personal_access_tokens VALUES (30, 'App\Models\User', 91, 'Personal Access Token', '6983088aba5b660af52193aef41603e487351b154f2d65d7af87d9eddc18e632', '["*"]', NULL, '2023-09-21 20:42:12', '2023-09-21 20:42:12');
INSERT INTO public.personal_access_tokens VALUES (31, 'App\Models\User', 91, 'Personal Access Token', '65418d672d17fa39dab348ebd94560b997f5f97d89a407826ed622ce825487d4', '["*"]', NULL, '2023-09-21 21:45:53', '2023-09-21 21:45:53');
INSERT INTO public.personal_access_tokens VALUES (32, 'App\Models\User', 90, 'Personal Access Token', '94ddffdebc3cef56c2165a4b1a71fa3dda0634af717ab575596ac23c9ce26df6', '["*"]', NULL, '2023-09-21 21:46:26', '2023-09-21 21:46:26');
INSERT INTO public.personal_access_tokens VALUES (33, 'App\Models\User', 90, 'Personal Access Token', 'd11513e48128632313316c74dfa645b24f8f2a3cf40a3e2eef2a85613d75955b', '["*"]', NULL, '2023-09-21 21:47:04', '2023-09-21 21:47:04');
INSERT INTO public.personal_access_tokens VALUES (34, 'App\Models\User', 90, 'Personal Access Token', 'c61ed7209587685351554e261428dbe3202b378a3d72bd93f9407b3024b82d86', '["*"]', NULL, '2023-09-22 05:55:55', '2023-09-22 05:55:55');
INSERT INTO public.personal_access_tokens VALUES (35, 'App\Models\User', 93, 'Personal Access Token', '2bab22a0aef0202ec4ec5121af96ab3cfda52770c44e6e3aa0fa4fb807aefb9d', '["*"]', NULL, '2023-09-22 06:51:47', '2023-09-22 06:51:47');
INSERT INTO public.personal_access_tokens VALUES (36, 'App\Models\User', 93, 'Personal Access Token', '50a0b4c8caf20ee93b08c093e2d1be274b362f802945334695a5200b78574011', '["*"]', NULL, '2023-09-22 06:51:47', '2023-09-22 06:51:47');
INSERT INTO public.personal_access_tokens VALUES (37, 'App\Models\User', 94, 'Personal Access Token', '0539c30251545ad1fcd993e4629f2657c18da9a77b050cd569862d49adffce2d', '["*"]', NULL, '2023-10-06 09:44:39', '2023-10-06 09:44:39');
INSERT INTO public.personal_access_tokens VALUES (38, 'App\Models\User', 94, 'Personal Access Token', 'bdd1fe9050cbf7b8c69a4c2bbf5e70c31e0f7ed105a4c5f8da2b52fb56b0a333', '["*"]', NULL, '2023-10-06 09:44:39', '2023-10-06 09:44:39');
INSERT INTO public.personal_access_tokens VALUES (39, 'App\Models\User', 95, 'Personal Access Token', '5fa7b717edd6edf3888f552bc881e6d2a711307aecf37654cad4ae5ee396ec66', '["*"]', NULL, '2023-10-06 13:35:37', '2023-10-06 13:35:37');
INSERT INTO public.personal_access_tokens VALUES (40, 'App\Models\User', 95, 'Personal Access Token', '80bc2d349c90c5d0259c01a22e425cb316079edb2c4a9ac67df5e2785bf827e3', '["*"]', NULL, '2023-10-06 13:35:37', '2023-10-06 13:35:37');
INSERT INTO public.personal_access_tokens VALUES (41, 'App\Models\User', 95, 'Personal Access Token', '90d982602b5f8175ae39ffe1ecbc188de7e63fa9016788a165d7f2e7b487b351', '["*"]', NULL, '2023-10-06 13:35:44', '2023-10-06 13:35:44');
INSERT INTO public.personal_access_tokens VALUES (42, 'App\Models\User', 95, 'Personal Access Token', '236f3e94d435a3e699e117131f6ad0647b4a43172402b9085b5009985ff02d91', '["*"]', NULL, '2023-10-10 12:32:21', '2023-10-10 12:32:21');
INSERT INTO public.personal_access_tokens VALUES (43, 'App\Models\User', 95, 'Personal Access Token', '034fb5137565add3af4c6a380399b1cee5788538169b63ebdea4f1148cc29910', '["*"]', NULL, '2023-10-10 12:36:33', '2023-10-10 12:36:33');
INSERT INTO public.personal_access_tokens VALUES (44, 'App\Models\User', 95, 'Personal Access Token', 'cb5e36900e3a8182fa684ef465c84bfd54f64a5355ae581670badf9246bf07bc', '["*"]', NULL, '2023-10-10 12:36:59', '2023-10-10 12:36:59');
INSERT INTO public.personal_access_tokens VALUES (45, 'App\Models\User', 95, 'Personal Access Token', '51b55ac7e34a43293d3409905347c28cd616c321b6f8c28fc1bb6522f45b78b9', '["*"]', NULL, '2023-10-10 12:39:42', '2023-10-10 12:39:42');
INSERT INTO public.personal_access_tokens VALUES (46, 'App\Models\User', 95, 'Personal Access Token', '8ddc147459b3d3c6b50ec73f3812ef7bd90857223e1760d4e94e838d6f28dd73', '["*"]', NULL, '2023-10-10 12:42:59', '2023-10-10 12:42:59');
INSERT INTO public.personal_access_tokens VALUES (47, 'App\Models\User', 95, 'Personal Access Token', '962685152e34d7013806c2612b54fafdd7cad3589ff121cf85458eb7820ef262', '["*"]', NULL, '2023-10-10 12:51:15', '2023-10-10 12:51:15');
INSERT INTO public.personal_access_tokens VALUES (48, 'App\Models\User', 93, 'Personal Access Token', 'b12460bf6c6cb90c64b3ea7fa407f2b582819c05c358647c8170fafd9c841539', '["*"]', NULL, '2023-10-10 14:13:27', '2023-10-10 14:13:27');
INSERT INTO public.personal_access_tokens VALUES (49, 'App\Models\User', 95, 'Personal Access Token', 'af61ee7afb22aaf82ce331839c713de9abb33bbf0ac6d80954e1c0db66a10992', '["*"]', NULL, '2023-10-11 06:54:39', '2023-10-11 06:54:39');
INSERT INTO public.personal_access_tokens VALUES (50, 'App\Models\User', 95, 'Personal Access Token', 'edb38f7e037c8bef7f5f1dd0b477ea9b005907a2b1ef6eaf7447b75333a6c6b6', '["*"]', NULL, '2023-10-11 07:20:57', '2023-10-11 07:20:57');
INSERT INTO public.personal_access_tokens VALUES (51, 'App\Models\User', 95, 'Personal Access Token', '9761f17678770c302872e2d226eecf37684af9c4648136e12410a9b8e95349c3', '["*"]', NULL, '2023-10-11 07:58:49', '2023-10-11 07:58:49');
INSERT INTO public.personal_access_tokens VALUES (52, 'App\Models\User', 93, 'Personal Access Token', 'f4d6177a15d55248fa815458783dbc8f4f9cd23cba43de126dc41b8e9f1dcc7d', '["*"]', NULL, '2023-10-11 08:01:06', '2023-10-11 08:01:06');
INSERT INTO public.personal_access_tokens VALUES (53, 'App\Models\User', 95, 'Personal Access Token', '2c7db179fa6781c1c83aa7d056038feabe591ce71548ddbd09b9eb16d3aa0385', '["*"]', NULL, '2023-10-11 08:47:27', '2023-10-11 08:47:27');
INSERT INTO public.personal_access_tokens VALUES (54, 'App\Models\User', 93, 'Personal Access Token', '0f84495543e47cb073211af855ed472f760dd506331847e40d571973565a3e8b', '["*"]', NULL, '2023-10-11 09:19:40', '2023-10-11 09:19:40');
INSERT INTO public.personal_access_tokens VALUES (55, 'App\Models\User', 95, 'Personal Access Token', 'b996dae0f07a2da4c867a08cdf55cea16d124b0fb98ab5fa6169ed2da8ccceff', '["*"]', NULL, '2023-10-11 09:25:19', '2023-10-11 09:25:19');
INSERT INTO public.personal_access_tokens VALUES (56, 'App\Models\User', 93, 'Personal Access Token', 'f5a1563f810ae553a02e9586345929ce30b8abc5bfc0e45e05edf80685e37467', '["*"]', NULL, '2023-10-11 09:26:41', '2023-10-11 09:26:41');
INSERT INTO public.personal_access_tokens VALUES (57, 'App\Models\User', 93, 'Personal Access Token', '8ba1187c2419cc412897f8d593fcddf1ff2c7f1233c7fb6ae21551ae3538cc3d', '["*"]', NULL, '2023-10-11 09:32:49', '2023-10-11 09:32:49');
INSERT INTO public.personal_access_tokens VALUES (58, 'App\Models\User', 93, 'Personal Access Token', '6cb45c7cad30a0c59df245aee56bdfe09dff2199aad1ac4a2f16d76dd426af68', '["*"]', NULL, '2023-10-11 09:33:47', '2023-10-11 09:33:47');
INSERT INTO public.personal_access_tokens VALUES (59, 'App\Models\User', 93, 'Personal Access Token', 'f76cf31369ff56a0b130a683de36ca2ae88e80a94cbe6b4fe4528eec572783bc', '["*"]', NULL, '2023-10-11 09:57:57', '2023-10-11 09:57:57');
INSERT INTO public.personal_access_tokens VALUES (60, 'App\Models\User', 93, 'Personal Access Token', 'a60e46046f2029714f30030b7dc8a292d7a339cf00abfcd4fa685023ce138ff3', '["*"]', NULL, '2023-10-11 10:07:12', '2023-10-11 10:07:12');
INSERT INTO public.personal_access_tokens VALUES (61, 'App\Models\User', 93, 'Personal Access Token', 'dfbfd64028c6d3da03b22f17362a185690ad0c758dc1390c3f78317c20fe54f1', '["*"]', NULL, '2023-10-11 10:16:40', '2023-10-11 10:16:40');
INSERT INTO public.personal_access_tokens VALUES (62, 'App\Models\User', 93, 'Personal Access Token', '2b2d4c900a6e39a49cab8777c120d718093289d7d015a9a68bee8e06b90241b7', '["*"]', NULL, '2023-10-11 11:17:35', '2023-10-11 11:17:35');
INSERT INTO public.personal_access_tokens VALUES (63, 'App\Models\User', 93, 'Personal Access Token', '97b9f7fa73a54f19f1c90ea1fcf390280b4ffda0e485172460edf6c3412dac53', '["*"]', NULL, '2023-10-11 11:23:06', '2023-10-11 11:23:06');
INSERT INTO public.personal_access_tokens VALUES (64, 'App\Models\User', 96, 'Personal Access Token', 'e74d2c4ec94339671015f70cb5712c3ec6b2c07a941d7788945d3cc8d1f7e325', '["*"]', NULL, '2023-10-11 11:43:07', '2023-10-11 11:43:07');
INSERT INTO public.personal_access_tokens VALUES (65, 'App\Models\User', 96, 'Personal Access Token', '685fe9f0dc78888ed6f3c47e4240e88563b62876307267121af28c7e7674e06e', '["*"]', NULL, '2023-10-11 11:43:07', '2023-10-11 11:43:07');
INSERT INTO public.personal_access_tokens VALUES (66, 'App\Models\User', 93, 'Personal Access Token', '3367a4617df350219d114885da003c055a92d59cf54bb9396741f625c49c5b71', '["*"]', NULL, '2023-10-11 13:00:28', '2023-10-11 13:00:28');
INSERT INTO public.personal_access_tokens VALUES (67, 'App\Models\User', 93, 'Personal Access Token', 'e6233d8460ac4f9ef4db80d776cbd694010fcdf4ff71a6fc5d0806d028fd5607', '["*"]', NULL, '2023-10-11 13:11:40', '2023-10-11 13:11:40');
INSERT INTO public.personal_access_tokens VALUES (68, 'App\Models\User', 93, 'Personal Access Token', 'ae57b0e3190e0d0936ebb4137c161ead2c06070b8e90109809084427d6fb2f97', '["*"]', NULL, '2023-10-11 13:49:48', '2023-10-11 13:49:48');
INSERT INTO public.personal_access_tokens VALUES (69, 'App\Models\User', 93, 'Personal Access Token', '1ec3bcb4bfd2289950e4b673dba24bc607483a5d045a181145ce7b1934de82e6', '["*"]', NULL, '2023-10-11 14:04:31', '2023-10-11 14:04:31');
INSERT INTO public.personal_access_tokens VALUES (70, 'App\Models\User', 94, 'Personal Access Token', '6fdeb52453b32a69000be6c23a28fb902f2e63a0848c2abd3f2da30b484de5d2', '["*"]', NULL, '2023-10-12 02:00:09', '2023-10-12 02:00:09');
INSERT INTO public.personal_access_tokens VALUES (71, 'App\Models\User', 95, 'Personal Access Token', '290fe3803cf7d3972519298071a7f396aaa363f51d035fc7c72f22042c7c139d', '["*"]', NULL, '2023-10-12 13:19:21', '2023-10-12 13:19:21');
INSERT INTO public.personal_access_tokens VALUES (72, 'App\Models\User', 96, 'Personal Access Token', 'a7371a2c083802c74708d7afe3d6b49dae46e726c6512faad26e451babab442a', '["*"]', NULL, '2023-10-13 13:08:06', '2023-10-13 13:08:06');
INSERT INTO public.personal_access_tokens VALUES (73, 'App\Models\User', 97, 'Personal Access Token', '30c6ee74bc40175a130e1cd5c941123ad0218869fd4f63636da504abc3ea09f2', '["*"]', NULL, '2023-10-13 13:10:18', '2023-10-13 13:10:18');
INSERT INTO public.personal_access_tokens VALUES (74, 'App\Models\User', 97, 'Personal Access Token', '072f01de26f11dbda1d9d1e0a1c81800324d58d27498a85c7729d48456a46d0e', '["*"]', NULL, '2023-10-13 13:10:19', '2023-10-13 13:10:19');
INSERT INTO public.personal_access_tokens VALUES (75, 'App\Models\User', 93, 'Personal Access Token', '35a2a0dc1020952cabe1df00a686c13ed99dfa40c7256cb4cb98a9ce8a6b64af', '["*"]', NULL, '2023-10-14 11:18:36', '2023-10-14 11:18:36');
INSERT INTO public.personal_access_tokens VALUES (76, 'App\Models\User', 96, 'Personal Access Token', 'c652269dfae1fb025120e2b9b4b2ec422031a8243eef47f33173d0eb61b80106', '["*"]', NULL, '2023-10-14 11:19:38', '2023-10-14 11:19:38');
INSERT INTO public.personal_access_tokens VALUES (77, 'App\Models\User', 93, 'Personal Access Token', 'c349902990f10cb0d8e7493acdcc44e049a724af91291e9f4ecfe6f2d2801376', '["*"]', NULL, '2023-10-14 11:40:23', '2023-10-14 11:40:23');
INSERT INTO public.personal_access_tokens VALUES (78, 'App\Models\User', 98, 'Personal Access Token', '2277455dfa715858e08e02b30478f511bb6fa7b1388a9c5a05001663330d461d', '["*"]', NULL, '2023-10-14 12:28:46', '2023-10-14 12:28:46');
INSERT INTO public.personal_access_tokens VALUES (79, 'App\Models\User', 98, 'Personal Access Token', '370a6bf4e8fc27298bd934aa3ab6aaa6424c4f02b86492f6bb1cd4000930797a', '["*"]', NULL, '2023-10-14 12:28:46', '2023-10-14 12:28:46');
INSERT INTO public.personal_access_tokens VALUES (80, 'App\Models\User', 99, 'Personal Access Token', 'bc38126a9c2026820363e51c036be2c81d689e6633f44a4b48b00b5228a6291d', '["*"]', NULL, '2023-10-16 05:53:47', '2023-10-16 05:53:47');
INSERT INTO public.personal_access_tokens VALUES (81, 'App\Models\User', 99, 'Personal Access Token', '77cf940560d48c2140780bca39f93370244a2c77e2939648f491a2010c995533', '["*"]', NULL, '2023-10-16 05:53:48', '2023-10-16 05:53:48');
INSERT INTO public.personal_access_tokens VALUES (82, 'App\Models\User', 93, 'Personal Access Token', '75b75323c30e65125bf08968b0b1ecbdd44b556dd37be2f4e4006ac943c51007', '["*"]', NULL, '2023-10-16 05:58:13', '2023-10-16 05:58:13');
INSERT INTO public.personal_access_tokens VALUES (83, 'App\Models\User', 95, 'Personal Access Token', '4f48a680ea5787933e77e5f438340e65a91bb0ff56a5fc958e4143af3c34b107', '["*"]', NULL, '2023-10-16 08:06:12', '2023-10-16 08:06:12');
INSERT INTO public.personal_access_tokens VALUES (84, 'App\Models\User', 100, 'Personal Access Token', 'f84360e43bf75a83a21a7fb707003bae5ade906fad433f7cb4196bb2f6e0cf89', '["*"]', NULL, '2023-10-16 08:31:28', '2023-10-16 08:31:28');
INSERT INTO public.personal_access_tokens VALUES (85, 'App\Models\User', 100, 'Personal Access Token', '5653ae6fc69c8978b827da2723f7d11ada1361fef14f11eac638dd44f33c5ad8', '["*"]', NULL, '2023-10-16 08:31:28', '2023-10-16 08:31:28');
INSERT INTO public.personal_access_tokens VALUES (86, 'App\Models\User', 100, 'Personal Access Token', 'abc2489b52844c9a1bb3af8d0d51e6a708c081d87d447f4a5671ecb82e3d2540', '["*"]', NULL, '2023-10-17 05:26:54', '2023-10-17 05:26:54');
INSERT INTO public.personal_access_tokens VALUES (87, 'App\Models\User', 95, 'Personal Access Token', '9dd785132b45044f80c7b2195cf178f220435edac9457870bb69ef3e3116ab6a', '["*"]', NULL, '2023-10-17 05:27:07', '2023-10-17 05:27:07');
INSERT INTO public.personal_access_tokens VALUES (88, 'App\Models\User', 93, 'Personal Access Token', '46f3a6eea3c9a42887ad0c0c77457f90f2c91b9dd1839741de9e93d6b08abdc0', '["*"]', NULL, '2023-10-17 05:29:51', '2023-10-17 05:29:51');
INSERT INTO public.personal_access_tokens VALUES (89, 'App\Models\User', 96, 'Personal Access Token', 'd876e945c9d03502018498eb2989784d75f884526f930ade232e45ef6f809afe', '["*"]', NULL, '2023-10-17 05:30:04', '2023-10-17 05:30:04');
INSERT INTO public.personal_access_tokens VALUES (90, 'App\Models\User', 93, 'Personal Access Token', '1a8406a07e6113f1ee3f359c6a76c4ef70057d7beb7c4a3539da27fe4f856261', '["*"]', NULL, '2023-10-17 05:30:26', '2023-10-17 05:30:26');
INSERT INTO public.personal_access_tokens VALUES (91, 'App\Models\User', 93, 'Personal Access Token', '759cac65e4d0015d3a19e33ffccfec3f4c5fd5cd3674c718b07ae62a0ba44664', '["*"]', NULL, '2023-10-17 05:31:12', '2023-10-17 05:31:12');
INSERT INTO public.personal_access_tokens VALUES (92, 'App\Models\User', 95, 'Personal Access Token', 'ab1d9f5582556b4c0e51163e29abe81d486a2e7135b7be49f93efdb5af2d3cda', '["*"]', NULL, '2023-10-17 05:40:11', '2023-10-17 05:40:11');
INSERT INTO public.personal_access_tokens VALUES (93, 'App\Models\User', 93, 'Personal Access Token', '186f44197b6c713eafcb5bc44b3f7bf0c863c3e24acd75b437c4438d544a516f', '["*"]', NULL, '2023-10-17 05:53:46', '2023-10-17 05:53:46');
INSERT INTO public.personal_access_tokens VALUES (94, 'App\Models\User', 93, 'Personal Access Token', '915db4fc9995b053efd7923515514652b9dc5eff66033b527626d010628bf454', '["*"]', NULL, '2023-10-17 06:00:34', '2023-10-17 06:00:34');
INSERT INTO public.personal_access_tokens VALUES (95, 'App\Models\User', 93, 'Personal Access Token', '51b53cc431d8a4309311120ea29340f40eacac184c1919ed88b148ca06f2a4dc', '["*"]', NULL, '2023-10-17 06:11:53', '2023-10-17 06:11:53');
INSERT INTO public.personal_access_tokens VALUES (96, 'App\Models\User', 93, 'Personal Access Token', '6aa49c7f33ad92d7629e8770b14a56b0ab2294555a6090d4efd674b5986bc6ab', '["*"]', NULL, '2023-10-17 06:22:58', '2023-10-17 06:22:58');
INSERT INTO public.personal_access_tokens VALUES (97, 'App\Models\User', 93, 'Personal Access Token', 'a9c756a51acd1ccbc516bd250726b436811de2cca57f93fa1dfda96396394cd6', '["*"]', NULL, '2023-10-17 06:33:16', '2023-10-17 06:33:16');
INSERT INTO public.personal_access_tokens VALUES (98, 'App\Models\User', 93, 'Personal Access Token', '1e80e95fac186c44b9932fe68cff226f726a1efddcf2bed451379984a61be825', '["*"]', NULL, '2023-10-17 06:35:18', '2023-10-17 06:35:18');
INSERT INTO public.personal_access_tokens VALUES (99, 'App\Models\User', 93, 'Personal Access Token', 'e9ccbe1b21f06c796d69b7c745ea5787ca6d48afceae7e6ed12cd78714bdb8cb', '["*"]', NULL, '2023-10-17 06:38:19', '2023-10-17 06:38:19');
INSERT INTO public.personal_access_tokens VALUES (100, 'App\Models\User', 101, 'Personal Access Token', '17072b3322d36fdc33241576114a7a85e7f521b35f1e0f21f7903141f38ae32e', '["*"]', NULL, '2023-10-17 06:50:19', '2023-10-17 06:50:19');
INSERT INTO public.personal_access_tokens VALUES (101, 'App\Models\User', 101, 'Personal Access Token', '4c35f4b52b19b097ff6c70ff64bea38e03350c341aafc917d130b391a241ce59', '["*"]', NULL, '2023-10-17 06:50:19', '2023-10-17 06:50:19');
INSERT INTO public.personal_access_tokens VALUES (102, 'App\Models\User', 93, 'Personal Access Token', 'f9181ae2a8f8eadefcd24ec662de1a2507a223cf2fe2613a37db5fb42ec9c22c', '["*"]', NULL, '2023-10-17 07:06:31', '2023-10-17 07:06:31');
INSERT INTO public.personal_access_tokens VALUES (103, 'App\Models\User', 96, 'Personal Access Token', '5ee24981e09fe59e4c282ae11828463c6a0fed399abcc5d653cbc0900307271b', '["*"]', NULL, '2023-10-17 07:18:03', '2023-10-17 07:18:03');
INSERT INTO public.personal_access_tokens VALUES (104, 'App\Models\User', 93, 'Personal Access Token', '6462b5ea904c1e594bd0200809ec5cfc40a1ff529fcdf8bd982aa8528bce762c', '["*"]', NULL, '2023-10-17 07:19:31', '2023-10-17 07:19:31');
INSERT INTO public.personal_access_tokens VALUES (105, 'App\Models\User', 93, 'Personal Access Token', 'd50ee13a91ff03838c31934dd2ec241f2a2a92eac72f27536026c077e1c1eea3', '["*"]', NULL, '2023-10-17 09:39:38', '2023-10-17 09:39:38');
INSERT INTO public.personal_access_tokens VALUES (106, 'App\Models\User', 96, 'Personal Access Token', 'be786977d03f85c18e28ea0e636fc2add86c52c511dc75d325d7e032a351773b', '["*"]', NULL, '2023-10-17 09:40:53', '2023-10-17 09:40:53');
INSERT INTO public.personal_access_tokens VALUES (107, 'App\Models\User', 96, 'Personal Access Token', '6ba742ecae1e79b22835ec3e151332d992e3c1e41e7bdf0127144fb9a3863ea8', '["*"]', NULL, '2023-10-17 09:47:19', '2023-10-17 09:47:19');
INSERT INTO public.personal_access_tokens VALUES (108, 'App\Models\User', 96, 'Personal Access Token', 'e177a237230ca133d1a6fc51133161fd8c55594bb7a3f2b7bed989d75b1f0270', '["*"]', NULL, '2023-10-17 11:08:49', '2023-10-17 11:08:49');
INSERT INTO public.personal_access_tokens VALUES (109, 'App\Models\User', 93, 'Personal Access Token', 'adfc0ebbfbc2e65865d7bc98b4f3f87c108e6b75127b856618d5fe5dc6de48ff', '["*"]', NULL, '2023-10-17 12:58:46', '2023-10-17 12:58:46');
INSERT INTO public.personal_access_tokens VALUES (110, 'App\Models\User', 95, 'Personal Access Token', 'f39c8aab1f991ed646703c6b3a9a69e742c17dde3585ff2e5e0f2f80caf1d417', '["*"]', NULL, '2023-10-17 12:59:09', '2023-10-17 12:59:09');
INSERT INTO public.personal_access_tokens VALUES (111, 'App\Models\User', 102, 'Personal Access Token', 'a693ec62e4351aa051f22ae78b69ce3c6108d1f67e66d1eebc9fdc04f31f1f25', '["*"]', NULL, '2023-10-17 13:00:50', '2023-10-17 13:00:50');
INSERT INTO public.personal_access_tokens VALUES (112, 'App\Models\User', 102, 'Personal Access Token', '359210ceb972aa70d783f258662ab52a404d79b1b740c05d314743ed52004a9c', '["*"]', NULL, '2023-10-17 13:00:51', '2023-10-17 13:00:51');
INSERT INTO public.personal_access_tokens VALUES (113, 'App\Models\User', 102, 'Personal Access Token', '476a4e783e8409358bf3e8f3620b9af70bb953b265f470308136daca1483b4d4', '["*"]', NULL, '2023-10-17 13:01:18', '2023-10-17 13:01:18');
INSERT INTO public.personal_access_tokens VALUES (114, 'App\Models\User', 102, 'Personal Access Token', '23b0f26deedc0ed7725a5a8b2de48b1046d354ca2b87613f35b786413c88a2b5', '["*"]', NULL, '2023-10-17 13:01:56', '2023-10-17 13:01:56');
INSERT INTO public.personal_access_tokens VALUES (115, 'App\Models\User', 102, 'Personal Access Token', '0064a1d1db49c8d13bb34d12c5629d3af74c84df3630c6ef88d3eda35c89b161', '["*"]', NULL, '2023-10-17 13:01:56', '2023-10-17 13:01:56');
INSERT INTO public.personal_access_tokens VALUES (116, 'App\Models\User', 102, 'Personal Access Token', '9001193a6ab28c4ce37ee562faf425afc3f296c2625bb3da5aeabf4711dbe209', '["*"]', NULL, '2023-10-17 13:01:59', '2023-10-17 13:01:59');
INSERT INTO public.personal_access_tokens VALUES (117, 'App\Models\User', 103, 'Personal Access Token', 'c11eb4b6b17ac4995dbf34528804ad5f0df356bd88d098abefabecaea29f406d', '["*"]', NULL, '2023-10-17 13:02:21', '2023-10-17 13:02:21');
INSERT INTO public.personal_access_tokens VALUES (118, 'App\Models\User', 103, 'Personal Access Token', 'ec917968c417908178afbd8dd7c4e0a0b59d821d2249238aa33779515f3a4db6', '["*"]', NULL, '2023-10-17 13:02:22', '2023-10-17 13:02:22');
INSERT INTO public.personal_access_tokens VALUES (119, 'App\Models\User', 103, 'Personal Access Token', 'b1a4e8229829831b7ae2f00a8d5d50c15462adf97cd2af91207dda1712543ac4', '["*"]', NULL, '2023-10-17 13:02:26', '2023-10-17 13:02:26');
INSERT INTO public.personal_access_tokens VALUES (120, 'App\Models\User', 104, 'Personal Access Token', 'bb76beaaba1e6a347e71055de5e4a0820e2b9046ff0d45ef7565c301f6a27836', '["*"]', NULL, '2023-10-17 13:03:57', '2023-10-17 13:03:57');
INSERT INTO public.personal_access_tokens VALUES (121, 'App\Models\User', 104, 'Personal Access Token', '47b9c388bbf42d1c9bf2926dff9f184ef89be8a6cd9f79557511dafdcfbb010f', '["*"]', NULL, '2023-10-17 13:03:57', '2023-10-17 13:03:57');
INSERT INTO public.personal_access_tokens VALUES (122, 'App\Models\User', 104, 'Personal Access Token', '3bfbb293afc636cdd6244bfb0d3212962689a10879194403196817d602261c3e', '["*"]', NULL, '2023-10-17 13:04:06', '2023-10-17 13:04:06');
INSERT INTO public.personal_access_tokens VALUES (123, 'App\Models\User', 93, 'Personal Access Token', 'db977bdb8d1f1dae2d939c7e1a8bcce0dc2aa804443d2f911691ac23547f0ef6', '["*"]', NULL, '2023-10-18 05:51:47', '2023-10-18 05:51:47');
INSERT INTO public.personal_access_tokens VALUES (124, 'App\Models\User', 93, 'Personal Access Token', '23faf02caa80033bfb4ecb2a7c67a36503b8296355ff392cc16e7ab68e823978', '["*"]', NULL, '2023-10-18 06:29:25', '2023-10-18 06:29:25');
INSERT INTO public.personal_access_tokens VALUES (125, 'App\Models\User', 93, 'Personal Access Token', 'f0f263acc140e5f939df8bfd7d78edb9c00d30896fd29d35264993124f141235', '["*"]', NULL, '2023-10-18 07:14:03', '2023-10-18 07:14:03');
INSERT INTO public.personal_access_tokens VALUES (126, 'App\Models\User', 93, 'Personal Access Token', 'a177cf69923be1fd1907dc5e1303f9a0e3a62e6dd307ffb411aeab2ddafb32f2', '["*"]', NULL, '2023-10-18 07:37:22', '2023-10-18 07:37:22');
INSERT INTO public.personal_access_tokens VALUES (127, 'App\Models\User', 105, 'Personal Access Token', '178eea919579d7dc8200f87d19fdff5f030316f6e7de14a403ff0c3087feebf7', '["*"]', NULL, '2023-10-18 08:05:28', '2023-10-18 08:05:28');
INSERT INTO public.personal_access_tokens VALUES (128, 'App\Models\User', 105, 'Personal Access Token', 'f3f6bdce1223aa51b18836d1b2904b0f912219f3d4f35f90107968b6fdf2ccc2', '["*"]', NULL, '2023-10-18 08:05:28', '2023-10-18 08:05:28');
INSERT INTO public.personal_access_tokens VALUES (129, 'App\Models\User', 105, 'Personal Access Token', '120943594b77f729a97260e2641f661504c30f427754fd3ff7cfded0210a69cf', '["*"]', NULL, '2023-10-18 08:06:34', '2023-10-18 08:06:34');
INSERT INTO public.personal_access_tokens VALUES (130, 'App\Models\User', 105, 'Personal Access Token', '3c138ec8edd8932a44aa9e977b2aa1d4faa664fed37d6b9bf8a93d62afd6c8cd', '["*"]', NULL, '2023-10-18 08:25:07', '2023-10-18 08:25:07');
INSERT INTO public.personal_access_tokens VALUES (131, 'App\Models\User', 105, 'Personal Access Token', '9d60462bf9582ceb137647e9174417e02430a3cf8c532891093e715c4f506cca', '["*"]', NULL, '2023-10-18 09:51:45', '2023-10-18 09:51:45');
INSERT INTO public.personal_access_tokens VALUES (132, 'App\Models\User', 95, 'Personal Access Token', '738c11e368a1463c86ada79e86c72b2a30bf47a87e36cbf1a7d77c064cfdd47f', '["*"]', NULL, '2023-10-18 09:58:33', '2023-10-18 09:58:33');
INSERT INTO public.personal_access_tokens VALUES (133, 'App\Models\User', 93, 'Personal Access Token', 'a90b870c6eea30c45e41a878c434aa779f2750e041e19f80595f831f4e828c4e', '["*"]', NULL, '2023-10-18 10:17:06', '2023-10-18 10:17:06');
INSERT INTO public.personal_access_tokens VALUES (134, 'App\Models\User', 93, 'Personal Access Token', 'a7d7d60f8675859767202bf84d0d103b53bb407cb74a0b05e1a1cad71db7b728', '["*"]', NULL, '2023-10-18 10:31:41', '2023-10-18 10:31:41');
INSERT INTO public.personal_access_tokens VALUES (135, 'App\Models\User', 93, 'Personal Access Token', 'e50e5ff7f7179ab8d205b126653c87c7fac1b8a015b5d7ebf6446be7fa452cf5', '["*"]', NULL, '2023-10-18 12:18:02', '2023-10-18 12:18:02');
INSERT INTO public.personal_access_tokens VALUES (136, 'App\Models\User', 93, 'Personal Access Token', 'ccb1e6550f2c878727cc0a51f5b08b02a61c0f5c55170e094a08777e76e0882f', '["*"]', NULL, '2023-10-18 12:29:19', '2023-10-18 12:29:19');
INSERT INTO public.personal_access_tokens VALUES (137, 'App\Models\User', 93, 'Personal Access Token', '3ff8a1b86bbf08e5751eead451b1a54f732e23c391463499db16dab5e59ec0cd', '["*"]', NULL, '2023-10-18 13:01:18', '2023-10-18 13:01:18');
INSERT INTO public.personal_access_tokens VALUES (138, 'App\Models\User', 93, 'Personal Access Token', 'b48d608b53cba496467f545fc2d15f43cacb703c3a30f56e6b076cc927f3f25d', '["*"]', NULL, '2023-10-18 14:12:48', '2023-10-18 14:12:48');
INSERT INTO public.personal_access_tokens VALUES (139, 'App\Models\User', 105, 'Personal Access Token', '94531e595285591dbb6a9744b103ba85a4b6e5fc21459251967de5ac96466565', '["*"]', NULL, '2023-10-18 15:59:05', '2023-10-18 15:59:05');
INSERT INTO public.personal_access_tokens VALUES (140, 'App\Models\User', 93, 'Personal Access Token', '98aceaddbfed49ae3f374c60b673c25a1aa516bdc3f10e421816b3f82f4784e2', '["*"]', NULL, '2023-10-19 05:06:31', '2023-10-19 05:06:31');
INSERT INTO public.personal_access_tokens VALUES (141, 'App\Models\User', 93, 'Personal Access Token', 'f086b643b48ed3a80b73b173e97b48c70b0d28bdee19888679d49fbbddfce045', '["*"]', NULL, '2023-10-19 06:05:46', '2023-10-19 06:05:46');
INSERT INTO public.personal_access_tokens VALUES (142, 'App\Models\User', 93, 'Personal Access Token', '8a1be34fc787bf08f8fde87494b370d92ad3e34894bdb4ea14722069453b2791', '["*"]', NULL, '2023-10-19 07:26:55', '2023-10-19 07:26:55');
INSERT INTO public.personal_access_tokens VALUES (143, 'App\Models\User', 93, 'Personal Access Token', 'bb4464e4f2c68685ff3a591c5aca8c3ff2947c4c2609c064c135fb0d80a883eb', '["*"]', NULL, '2023-10-19 11:24:52', '2023-10-19 11:24:52');
INSERT INTO public.personal_access_tokens VALUES (144, 'App\Models\User', 93, 'Personal Access Token', '8a8afc46f05acc79644197733849d59fb442f77551550d5e3de5174aac9106f8', '["*"]', NULL, '2023-10-19 12:03:30', '2023-10-19 12:03:30');
INSERT INTO public.personal_access_tokens VALUES (145, 'App\Models\User', 93, 'Personal Access Token', '6a6a39a3920feab360648377a3ed118628831e3bcf07c97adc698cd9c1d54464', '["*"]', NULL, '2023-10-19 12:33:32', '2023-10-19 12:33:32');
INSERT INTO public.personal_access_tokens VALUES (146, 'App\Models\User', 93, 'Personal Access Token', '0a4c2b5a7b75faca61d3ba6a0965d3f7b817bdfbbbcea28912b66a64a6982a56', '["*"]', NULL, '2023-10-19 12:42:33', '2023-10-19 12:42:33');
INSERT INTO public.personal_access_tokens VALUES (147, 'App\Models\User', 93, 'Personal Access Token', 'a57065d08e0cef399b7c09b4f7f38e68c0e3e2035a63a059571257787dbe199d', '["*"]', NULL, '2023-10-19 12:45:42', '2023-10-19 12:45:42');
INSERT INTO public.personal_access_tokens VALUES (148, 'App\Models\User', 107, 'Personal Access Token', '3744fff87d56986da52127db83a7f3fff13fd818a14aca1f8fba871ae622c13a', '["*"]', NULL, '2023-10-19 14:12:54', '2023-10-19 14:12:54');
INSERT INTO public.personal_access_tokens VALUES (149, 'App\Models\User', 107, 'Personal Access Token', 'd3f6d1cd01d8b2e14ff4ea354d144e19c480bb3c916644ccad3972ac7efd4c55', '["*"]', NULL, '2023-10-19 14:12:55', '2023-10-19 14:12:55');
INSERT INTO public.personal_access_tokens VALUES (150, 'App\Models\User', 107, 'Personal Access Token', '3a6bc473c7c806e78785893854f50760b0ab60ffefa9e2a6f9fd08501bd858b5', '["*"]', NULL, '2023-10-19 16:23:58', '2023-10-19 16:23:58');
INSERT INTO public.personal_access_tokens VALUES (151, 'App\Models\User', 108, 'Personal Access Token', '542c54e717d7d4ee813dcd093932b9fc4ab2a6b24de1e1c47f728d3c31877e85', '["*"]', NULL, '2023-10-20 05:32:44', '2023-10-20 05:32:44');
INSERT INTO public.personal_access_tokens VALUES (152, 'App\Models\User', 108, 'Personal Access Token', '4b2ebf512594f9ab48c85c1adc3fd0d1f4ca99fd9d1192bb9fd22688f41159b3', '["*"]', NULL, '2023-10-20 05:32:44', '2023-10-20 05:32:44');
INSERT INTO public.personal_access_tokens VALUES (153, 'App\Models\User', 109, 'Personal Access Token', '6236b6b49ff5a19e8f7799e55dbbd2c08ed5ae8ffd241bfdbdd34d51a7fbe5f6', '["*"]', NULL, '2023-10-20 06:02:50', '2023-10-20 06:02:50');
INSERT INTO public.personal_access_tokens VALUES (154, 'App\Models\User', 93, 'Personal Access Token', 'de3f6e944942f113deb3670a6a625ab53de20085211365ec38131cd71073abe7', '["*"]', NULL, '2023-10-20 06:03:00', '2023-10-20 06:03:00');
INSERT INTO public.personal_access_tokens VALUES (155, 'App\Models\User', 110, 'Personal Access Token', 'fc04b9f12d4a0b7a177dcece3ad96a136087bf7ec3da9053225ac230064c8986', '["*"]', NULL, '2023-10-20 06:10:07', '2023-10-20 06:10:07');
INSERT INTO public.personal_access_tokens VALUES (156, 'App\Models\User', 110, 'Personal Access Token', '802e10a169c07556fa02ecc1a1535d6febd52ecf41b5f5ce33c3517136a489f9', '["*"]', NULL, '2023-10-20 06:10:08', '2023-10-20 06:10:08');
INSERT INTO public.personal_access_tokens VALUES (157, 'App\Models\User', 110, 'Personal Access Token', '9ada52594a4c5ef5ba7e4a13d8cd29fb271b9146716292b27d70378ab0b63318', '["*"]', NULL, '2023-10-20 06:11:33', '2023-10-20 06:11:33');
INSERT INTO public.personal_access_tokens VALUES (158, 'App\Models\User', 109, 'Personal Access Token', '223313522f09c54c4acb9b97315f6a5b0776b44563ff92239db37cc8404c5dde', '["*"]', NULL, '2023-10-20 06:18:53', '2023-10-20 06:18:53');
INSERT INTO public.personal_access_tokens VALUES (159, 'App\Models\User', 111, 'Personal Access Token', 'a2a0c6aa7b294fe575f6e6701c8d053f1a2d8440e9f99dff4a704960beba19b2', '["*"]', NULL, '2023-10-20 06:36:46', '2023-10-20 06:36:46');
INSERT INTO public.personal_access_tokens VALUES (160, 'App\Models\User', 112, 'Personal Access Token', 'f857666c7880e1cdc8336f97f7f4faf9f89264ae06138c6679e45c540cf7e6f5', '["*"]', NULL, '2023-10-20 06:38:47', '2023-10-20 06:38:47');
INSERT INTO public.personal_access_tokens VALUES (161, 'App\Models\User', 113, 'Personal Access Token', 'e38564661b9a35b50fa0d4ea4d2b1cc4cea9b6ab1af6b6677fbf05ad32da21af', '["*"]', NULL, '2023-10-20 06:43:42', '2023-10-20 06:43:42');
INSERT INTO public.personal_access_tokens VALUES (162, 'App\Models\User', 93, 'Personal Access Token', '9c2b67e4d90437ec4c38de743454a06cf3cb44d8bb7e8de57cdb5ef2a7c32d0f', '["*"]', NULL, '2023-10-20 07:11:09', '2023-10-20 07:11:09');
INSERT INTO public.personal_access_tokens VALUES (163, 'App\Models\User', 93, 'Personal Access Token', '3aceb61dc650b2b754889ec26cec9ab36ecafcd3270ea283dc09d1786d71cb1b', '["*"]', NULL, '2023-10-20 07:28:03', '2023-10-20 07:28:03');
INSERT INTO public.personal_access_tokens VALUES (164, 'App\Models\User', 114, 'Personal Access Token', 'd1d3fca5e2b8b152500370b669a89259368747736f61fc6d83a7a02bf9ee95c7', '["*"]', NULL, '2023-10-20 07:51:35', '2023-10-20 07:51:35');
INSERT INTO public.personal_access_tokens VALUES (165, 'App\Models\User', 115, 'Personal Access Token', 'fbc92677b6f74dc53c1d8b219398a35a5c8478e9cef843cb968c98a616e93ab2', '["*"]', NULL, '2023-10-20 07:53:36', '2023-10-20 07:53:36');
INSERT INTO public.personal_access_tokens VALUES (166, 'App\Models\User', 113, 'Personal Access Token', 'ea8c8adcc3d336d344a09b4094bfeb5cd2871b6e50118771a5cb35471978f429', '["*"]', NULL, '2023-10-20 08:11:27', '2023-10-20 08:11:27');
INSERT INTO public.personal_access_tokens VALUES (167, 'App\Models\User', 113, 'Personal Access Token', '076ef90fd2b93ff71dd57bdc73bb64c06c9d4d05519e0cfc0d03f00dd04b3878', '["*"]', NULL, '2023-10-20 08:14:27', '2023-10-20 08:14:27');
INSERT INTO public.personal_access_tokens VALUES (168, 'App\Models\User', 116, 'Personal Access Token', '76342bc67f99c5f58c8fc9358d87c346731094113ef2c05d1cc94f7c4a912cd9', '["*"]', NULL, '2023-10-20 08:15:29', '2023-10-20 08:15:29');
INSERT INTO public.personal_access_tokens VALUES (169, 'App\Models\User', 116, 'Personal Access Token', '49cfd9998e527ebf0b1cecb1203899809255754fe4039a5aa64f68a5a6db3aa7', '["*"]', NULL, '2023-10-20 08:15:37', '2023-10-20 08:15:37');
INSERT INTO public.personal_access_tokens VALUES (170, 'App\Models\User', 116, 'Personal Access Token', '698b3f379365476102b26f506002fc4f7b780c787d241cd704ba8e20a478517d', '["*"]', NULL, '2023-10-20 08:17:37', '2023-10-20 08:17:37');
INSERT INTO public.personal_access_tokens VALUES (171, 'App\Models\User', 116, 'Personal Access Token', '00bee845c831dbd140f83bedafd86ec37fe795ca1e9db7be4ea681682aab554e', '["*"]', NULL, '2023-10-20 08:21:48', '2023-10-20 08:21:48');
INSERT INTO public.personal_access_tokens VALUES (172, 'App\Models\User', 116, 'Personal Access Token', 'bb6b37c4869657d41f130b49e8bdbcdbc4b498f0eab8f58159230457e69fb7f0', '["*"]', NULL, '2023-10-20 08:23:01', '2023-10-20 08:23:01');
INSERT INTO public.personal_access_tokens VALUES (173, 'App\Models\User', 116, 'Personal Access Token', '090badc38e9a0026c480c532c1759588cc949d37f8f98a99885cdc8d310f59f0', '["*"]', NULL, '2023-10-20 08:26:29', '2023-10-20 08:26:29');
INSERT INTO public.personal_access_tokens VALUES (174, 'App\Models\User', 116, 'Personal Access Token', 'b0e09093b80c32b719580b2756c6c0dbba7ac6cc44419441f1ec94c29d7da58b', '["*"]', NULL, '2023-10-20 08:29:37', '2023-10-20 08:29:37');
INSERT INTO public.personal_access_tokens VALUES (175, 'App\Models\User', 116, 'Personal Access Token', 'f013a1be020d8fa01a9802b61b199a638ce7b0c8aba0798fe142c824957c2dfc', '["*"]', NULL, '2023-10-20 08:33:05', '2023-10-20 08:33:05');
INSERT INTO public.personal_access_tokens VALUES (176, 'App\Models\User', 93, 'Personal Access Token', '954ecf849be0b19a7b6ab8451e450e746169545d7dd4581ed18ac825a0f8e6f6', '["*"]', NULL, '2023-10-20 08:48:57', '2023-10-20 08:48:57');
INSERT INTO public.personal_access_tokens VALUES (177, 'App\Models\User', 93, 'Personal Access Token', '156b3c2ec79779f035e3e1e4cf0d9e8aa7037b4e560295f67e3b63d01bb45b9c', '["*"]', NULL, '2023-10-20 09:06:00', '2023-10-20 09:06:00');
INSERT INTO public.personal_access_tokens VALUES (178, 'App\Models\User', 110, 'Personal Access Token', '58b15fa077d7973e72c4d2becd4ec5fba692fff5d56db28b085d8e8edbc59fb6', '["*"]', NULL, '2023-10-20 09:57:11', '2023-10-20 09:57:11');
INSERT INTO public.personal_access_tokens VALUES (179, 'App\Models\User', 110, 'Personal Access Token', '6a81e10614722c5908f1c3947eba70127a2e68b7fb58c57e793f91a358080201', '["*"]', NULL, '2023-10-20 09:57:19', '2023-10-20 09:57:19');
INSERT INTO public.personal_access_tokens VALUES (180, 'App\Models\User', 110, 'Personal Access Token', '99eaa4bdebdb980eee9e5148e11c9b8311fa667a895494a1c22002eba236e676', '["*"]', NULL, '2023-10-20 09:57:23', '2023-10-20 09:57:23');
INSERT INTO public.personal_access_tokens VALUES (181, 'App\Models\User', 110, 'Personal Access Token', 'ffdd7f9f05403769446fd8af9a0c45f3bb5a2757be680b3766a31c68b9673fbc', '["*"]', NULL, '2023-10-20 09:57:30', '2023-10-20 09:57:30');
INSERT INTO public.personal_access_tokens VALUES (182, 'App\Models\User', 110, 'Personal Access Token', '1bdc958782544087523d9ad15d3b4dc37518e6a5d9604a77af3b3946100ca922', '["*"]', NULL, '2023-10-20 09:57:33', '2023-10-20 09:57:33');
INSERT INTO public.personal_access_tokens VALUES (183, 'App\Models\User', 110, 'Personal Access Token', '560b1f85045fb63e30bcfaf7537a1cc4c95159c8d01241f46d0bf61266b69c32', '["*"]', NULL, '2023-10-20 10:00:34', '2023-10-20 10:00:34');
INSERT INTO public.personal_access_tokens VALUES (184, 'App\Models\User', 110, 'Personal Access Token', 'a4782f15f65a3f12925498596a1d23c2d6b530ba7e8155d38669d06bc351707c', '["*"]', NULL, '2023-10-20 10:06:04', '2023-10-20 10:06:04');
INSERT INTO public.personal_access_tokens VALUES (185, 'App\Models\User', 107, 'Personal Access Token', '813dd20f5e6bc7f62bad01f330472e0e5d1e1f30266033c66146c1e55440ae19', '["*"]', NULL, '2023-10-20 10:12:06', '2023-10-20 10:12:06');
INSERT INTO public.personal_access_tokens VALUES (186, 'App\Models\User', 107, 'Personal Access Token', '6502e6475200c0e64968674e91bccd4af629fb1166122402ce04672bf26c8b04', '["*"]', NULL, '2023-10-20 10:23:27', '2023-10-20 10:23:27');
INSERT INTO public.personal_access_tokens VALUES (187, 'App\Models\User', 110, 'Personal Access Token', 'c12d712e4278bd7c3066eb98df4e869b789e95336f70ca3836a3aace317612a7', '["*"]', NULL, '2023-10-20 10:26:19', '2023-10-20 10:26:19');
INSERT INTO public.personal_access_tokens VALUES (188, 'App\Models\User', 95, 'Personal Access Token', '09d7b2100de049b1ec933960f2e08d3c64cdb8db71d0c4675ad3b34ededeb680', '["*"]', NULL, '2023-10-20 10:26:35', '2023-10-20 10:26:35');
INSERT INTO public.personal_access_tokens VALUES (189, 'App\Models\User', 96, 'Personal Access Token', 'b0b4f7ed949af2edb1d820682f801db05208820fc82bab52729f26f6ab429b7c', '["*"]', NULL, '2023-10-20 10:27:06', '2023-10-20 10:27:06');
INSERT INTO public.personal_access_tokens VALUES (190, 'App\Models\User', 95, 'Personal Access Token', 'eef5dc24cafab58065659c74ac4e49873c2a55ff863f7edea54bc11f726ee054', '["*"]', NULL, '2023-10-20 10:39:08', '2023-10-20 10:39:08');
INSERT INTO public.personal_access_tokens VALUES (191, 'App\Models\User', 96, 'Personal Access Token', '19106f53eb68f2b0099085c0b4cf043fc1e925561e3205cb3ccf90501da9a0f2', '["*"]', NULL, '2023-10-20 10:39:33', '2023-10-20 10:39:33');
INSERT INTO public.personal_access_tokens VALUES (192, 'App\Models\User', 95, 'Personal Access Token', 'ad6fa8713aee0e5881d1c43ee114bbff6bbe559ed5b595270178457656ade235', '["*"]', NULL, '2023-10-20 10:42:24', '2023-10-20 10:42:24');
INSERT INTO public.personal_access_tokens VALUES (193, 'App\Models\User', 95, 'Personal Access Token', '26fff083084c9a78cc51fa94ae000361e0762dac2d19e76ef113980936511f07', '["*"]', NULL, '2023-10-20 10:44:29', '2023-10-20 10:44:29');
INSERT INTO public.personal_access_tokens VALUES (194, 'App\Models\User', 95, 'Personal Access Token', '6c5685bf1dfad64b3f0e6bb0c6377face32f9ff90f0438b8b2e0b1e16dbc2b7b', '["*"]', NULL, '2023-10-20 10:45:42', '2023-10-20 10:45:42');
INSERT INTO public.personal_access_tokens VALUES (195, 'App\Models\User', 116, 'Personal Access Token', '7c80bcb6f12918a54634563265f263e95aad63486c77f7b7fdeb9d6c31c85c91', '["*"]', NULL, '2023-10-20 11:03:13', '2023-10-20 11:03:13');
INSERT INTO public.personal_access_tokens VALUES (196, 'App\Models\User', 117, 'Personal Access Token', '0e6fbca2ff4d71dd5e902493e76caaee7b13e6bd982367bdf8bcfff9e8a6882e', '["*"]', NULL, '2023-10-20 11:04:45', '2023-10-20 11:04:45');
INSERT INTO public.personal_access_tokens VALUES (197, 'App\Models\User', 95, 'Personal Access Token', '3db94e096371d9feca22101ae3068fc3ada3006aedf608febc49530de42a3d89', '["*"]', NULL, '2023-10-20 11:29:34', '2023-10-20 11:29:34');
INSERT INTO public.personal_access_tokens VALUES (198, 'App\Models\User', 93, 'Personal Access Token', '4a27a91949dd8f23bef0edc4e171989790984bfafd5e140c2883a339af5eeb2f', '["*"]', NULL, '2023-10-20 11:30:51', '2023-10-20 11:30:51');
INSERT INTO public.personal_access_tokens VALUES (199, 'App\Models\User', 93, 'Personal Access Token', '015d285f2ee2433d8161282efc30bb2aa8abc8917c2ad467e90a41f21459cb64', '["*"]', NULL, '2023-10-20 11:31:08', '2023-10-20 11:31:08');
INSERT INTO public.personal_access_tokens VALUES (200, 'App\Models\User', 93, 'Personal Access Token', '6014e1350bc2d7e0b28cf3cb7760406453651d14284f5f8a32d3b8ed6ba64e3b', '["*"]', NULL, '2023-10-20 11:33:25', '2023-10-20 11:33:25');
INSERT INTO public.personal_access_tokens VALUES (201, 'App\Models\User', 95, 'Personal Access Token', 'fe5746bab811e0a0de5439c606574437bba966be6917a866037e317bf2ec18f7', '["*"]', NULL, '2023-10-20 11:59:13', '2023-10-20 11:59:13');
INSERT INTO public.personal_access_tokens VALUES (202, 'App\Models\User', 95, 'Personal Access Token', 'e384851ea444316e5facee307ca61a4fecd88ef29a970eb61b8159b4886a3e2c', '["*"]', NULL, '2023-10-20 19:01:49', '2023-10-20 19:01:49');
INSERT INTO public.personal_access_tokens VALUES (203, 'App\Models\User', 96, 'Personal Access Token', '393a89832740a9ffa90ec72ad05e104580d9c1aad3df868ea3f523d12ab48b49', '["*"]', NULL, '2023-10-21 11:32:57', '2023-10-21 11:32:57');
INSERT INTO public.personal_access_tokens VALUES (204, 'App\Models\User', 96, 'Personal Access Token', '87ea5f799a5af0e17f3d10758a5b9acaf4db1557d961ac5a23bf712889e42359', '["*"]', NULL, '2023-10-21 11:35:02', '2023-10-21 11:35:02');
INSERT INTO public.personal_access_tokens VALUES (205, 'App\Models\User', 96, 'Personal Access Token', '052e99245c89bc9f84338fca9fd19afe274fca7002bf4ae9a6c0f1e9f5bfacac', '["*"]', NULL, '2023-10-21 11:37:19', '2023-10-21 11:37:19');
INSERT INTO public.personal_access_tokens VALUES (206, 'App\Models\User', 96, 'Personal Access Token', '98c47fab46f8c128da0d0eb95160f19c78ee89f2d8434256e0c0bca8bf3aafe4', '["*"]', NULL, '2023-10-21 11:38:16', '2023-10-21 11:38:16');
INSERT INTO public.personal_access_tokens VALUES (207, 'App\Models\User', 115, 'Personal Access Token', '0b2c44a5cfb4f53a7455aa3ff2e0abc8fbe4e93c04104b1d79e6ded05a33266f', '["*"]', NULL, '2023-10-23 05:07:48', '2023-10-23 05:07:48');
INSERT INTO public.personal_access_tokens VALUES (208, 'App\Models\User', 115, 'Personal Access Token', '6d5a38d6c45b0ff4f7f7b9626aef51f0e0816d3f07573a79e74d1491be60a4aa', '["*"]', NULL, '2023-10-23 05:08:04', '2023-10-23 05:08:04');
INSERT INTO public.personal_access_tokens VALUES (209, 'App\Models\User', 115, 'Personal Access Token', '0fe0c8fb6d5bdad9b635b4218f37dcc1739561527e48f571187d90e6589ac04e', '["*"]', NULL, '2023-10-23 05:10:15', '2023-10-23 05:10:15');
INSERT INTO public.personal_access_tokens VALUES (210, 'App\Models\User', 107, 'Personal Access Token', 'd2a841b9fec7c22ab36e098b188b07040149a76947a454d61f2b43171f3e3caf', '["*"]', NULL, '2023-10-23 05:26:19', '2023-10-23 05:26:19');
INSERT INTO public.personal_access_tokens VALUES (211, 'App\Models\User', 95, 'Personal Access Token', '6602d0b1e5ed9000a68a78a74b0d1318d17b813db589e6b687736eb6726a95ea', '["*"]', NULL, '2023-10-23 05:45:10', '2023-10-23 05:45:10');
INSERT INTO public.personal_access_tokens VALUES (212, 'App\Models\User', 93, 'Personal Access Token', '7f5140bebe42bf891066b2ff4b3ef8f6a33b8f718aaa2cbd8c96501ae71eae02', '["*"]', NULL, '2023-10-23 05:50:34', '2023-10-23 05:50:34');
INSERT INTO public.personal_access_tokens VALUES (213, 'App\Models\User', 117, 'Personal Access Token', 'b3f888df6bc17d7b1b0a4499b88b6c4a16c787cf949c5c3dbe01569756927c09', '["*"]', NULL, '2023-10-23 06:41:01', '2023-10-23 06:41:01');
INSERT INTO public.personal_access_tokens VALUES (214, 'App\Models\User', 119, 'Personal Access Token', '7dcdc44e7d5e06d9a86dc763a29f5e29fca42ac5d8bbe8d160363ce4afd2c281', '["*"]', NULL, '2023-10-23 06:41:27', '2023-10-23 06:41:27');
INSERT INTO public.personal_access_tokens VALUES (215, 'App\Models\User', 105, 'Personal Access Token', 'e9ee1ef99a1dcfc2d19a4255d5dbd02062a0a3529a9be4c2f96ee368bd8254fd', '["*"]', NULL, '2023-10-23 07:32:33', '2023-10-23 07:32:33');
INSERT INTO public.personal_access_tokens VALUES (216, 'App\Models\User', 119, 'Personal Access Token', '52a28141e6d2a47b215dafb0fdd15b733b2704439aaf6622cbfe9570fac7d933', '["*"]', NULL, '2023-10-23 09:36:09', '2023-10-23 09:36:09');
INSERT INTO public.personal_access_tokens VALUES (217, 'App\Models\User', 120, 'Personal Access Token', 'e7ff3a325dade9b7756eece8e1762fceb55ba45ba88e6311c4b21dc440e0fe06', '["*"]', NULL, '2023-10-23 09:36:47', '2023-10-23 09:36:47');
INSERT INTO public.personal_access_tokens VALUES (218, 'App\Models\User', 120, 'Personal Access Token', '7bcff78df280b180b19be16bbb9db468b7456eceea74918f4d89dd370df26222', '["*"]', NULL, '2023-10-23 11:13:04', '2023-10-23 11:13:04');
INSERT INTO public.personal_access_tokens VALUES (219, 'App\Models\User', 120, 'Personal Access Token', '3bb07d3a70ef0b7cc0bf2493356c382c5916aa7e9ee07f1246e7f523f2a8dd95', '["*"]', NULL, '2023-10-23 11:16:41', '2023-10-23 11:16:41');
INSERT INTO public.personal_access_tokens VALUES (220, 'App\Models\User', 93, 'Personal Access Token', '6515be815974c5e9d35a52a18c076c9d14dcb31af9bc8fc234eac4b0d479d12a', '["*"]', NULL, '2023-10-25 05:02:13', '2023-10-25 05:02:13');


--
-- Data for Name: photos; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: playtime_staffs; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_files; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_likes; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_reports; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_saves; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_users; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: post_view_insights; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: product_attribute; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_attribute VALUES (1, 'Color', 1, NULL, '', 3, 0);
INSERT INTO public.product_attribute VALUES (2, 'Size', 1, NULL, '', 3, 0);


--
-- Data for Name: product_attribute_values; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_attribute_values VALUES (1, 2, 'Small', '', 1, NULL, NULL, NULL, NULL, 0, 0, '#ffffff');
INSERT INTO public.product_attribute_values VALUES (2, 2, 'Big', '', 1, NULL, NULL, NULL, NULL, 0, 0, '#ffffff');
INSERT INTO public.product_attribute_values VALUES (3, 1, 'red', '', 2, NULL, NULL, NULL, NULL, 0, 0, '#e41111');
INSERT INTO public.product_attribute_values VALUES (4, 1, 'Green', '', 2, NULL, NULL, NULL, NULL, 0, 0, '#93d586');


--
-- Data for Name: product_category; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_category VALUES (10, 9, 2);
INSERT INTO public.product_category VALUES (16, 10, 2);
INSERT INTO public.product_category VALUES (41, 8, 3);
INSERT INTO public.product_category VALUES (42, 7, 6);
INSERT INTO public.product_category VALUES (45, 6, 4);
INSERT INTO public.product_category VALUES (46, 6, 5);
INSERT INTO public.product_category VALUES (47, 5, 4);
INSERT INTO public.product_category VALUES (48, 4, 7);
INSERT INTO public.product_category VALUES (49, 3, 4);
INSERT INTO public.product_category VALUES (51, 1, 4);
INSERT INTO public.product_category VALUES (52, 13, 9);
INSERT INTO public.product_category VALUES (53, 14, 5);
INSERT INTO public.product_category VALUES (60, 19, 9);
INSERT INTO public.product_category VALUES (61, 15, 10);
INSERT INTO public.product_category VALUES (62, 17, 3);
INSERT INTO public.product_category VALUES (63, 16, 5);
INSERT INTO public.product_category VALUES (64, 18, 9);
INSERT INTO public.product_category VALUES (65, 2, 9);
INSERT INTO public.product_category VALUES (66, 12, 2);
INSERT INTO public.product_category VALUES (67, 11, 2);


--
-- Data for Name: product_docs; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: product_images; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: product_likes; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_likes VALUES (1, 13, 93, '2023-10-19 05:09:44', '2023-10-19 05:09:44', 13);
INSERT INTO public.product_likes VALUES (11, 12, 95, '2023-10-19 07:07:13', '2023-10-19 07:07:13', 18);
INSERT INTO public.product_likes VALUES (17, 12, 93, '2023-10-19 11:25:00', '2023-10-19 11:25:00', 18);
INSERT INTO public.product_likes VALUES (18, 7, 93, '2023-10-19 11:57:10', '2023-10-19 11:57:10', 7);
INSERT INTO public.product_likes VALUES (20, 19, 96, '2023-10-21 06:49:45', '2023-10-21 06:49:45', 25);


--
-- Data for Name: product_selected_attribute_list; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_selected_attribute_list VALUES (2, 2, 0, 1000, 0, 0, 0, 50, 0, 0, 0, 0, 10, 12, 0, '64cce0f550b68_1691148533.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '02588', NULL, 'Teba High-Grade Cement is a premium quality cement product that has been engineered to deliver exceptional strength, durability, and reliability. It is a finely ground powder made from a blend of high-quality raw materials, including limestone, clay, and gypsum, processed through advanced technology and quality control measures to ensure consistent performance.', '', 'hijk', 'lmnopq', 'rstu');
INSERT INTO public.product_selected_attribute_list VALUES (4, 4, 0, 10000, 0, 0, 0, 20, 0, 0, 0, 0, 480, 500, 0, '64cce25882b49_1691148888.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '36585', NULL, 'Jotun''s Interior Wall Paint is a premium quality emulsion paint designed to provide a smooth and durable finish for interior walls. It is formulated using advanced technology and high-quality raw materials, ensuring excellent coverage and long-lasting color retention.', '', '[null]', '[null]', '[null]');
INSERT INTO public.product_selected_attribute_list VALUES (9, 9, 0, 10000, 0, 0, 0, 30, 0, 0, 0, 0, 7, 7, 0, '64ccecb142d3e_1691151537.png', NULL, NULL, NULL, 0, NULL, '', NULL, '1234', '', 'Our cement is available in convenient 30 kg bags, suitable for smaller construction projects, repairs, or DIY applications. The smaller bag size ensures ease of handling and is perfect for situations where a lesser quantity of cement is required.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (10, 9, 0, 10000, 0, 0, 0, 50, 0, 0, 0, 0, 10, 10, 0, '64ccecb143b59_1691151537.png', NULL, NULL, NULL, 0, NULL, '', NULL, '3214', '', 'we offer our high-quality cement in 50 kg bags. The bigger bag size provides cost-effectiveness for bulk purchases and is commonly used in professional construction settings where a significant amount of cement is needed.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (19, 13, 0, 100, 0, 0, 0, 50, 0, 0, 0, 0, 11.75, 14, 0, '653222a9c4494_1697784489.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '5', NULL, 'Portland Slag Cement (PSC) is made by grinding high quality Portland cement clinker, high purity gypsum and granulated blast furnace slag (obtained from steel plants). Compared to Ordinary Portland Cement, it offers lower heat of hydration, improved resistance to chemical attacks, reduced tendency to crack and better workability during construction. It is suited for all types of general construction works and mass concreting works. Owing to its better resistance to chemical attacks (sulphates, chlorides and alkali-silica reaction) it is the preferred type of cement for sewage treatment plants, hydraulic structures and all types of construction exposed to marine environment.', NULL, NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (20, 14, 0, 5000, 0, 0, 0, 0, 0, 0, 0, 0, 1728, 1850, 0, '653223bc49505_1697784764.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '5', NULL, 'Description：Our AAC blocks measure 250 mm in height by 600 mm in length and are manufactured in thickness of 70, 100, 120, 150, 200, 250 and 300 mm. A 200x250x600 mm block weighs about 15 Kg, one third the weight of a concrete hollow block with similar dimensions. AAC blocks are laid with thin-bed mortar applied with a toothed trowel.', NULL, NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (1, 1, 0, 10000, 0, 0, 0, 150, 0, 0, 0, 0, 100, 100, 0, '64ccdcafdec12_1691147439.png,64ccdcafdf9b5_1691147439.png,64ccdcafdfb6c_1691147439.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '1500', NULL, 'Our structural steel is a high-quality construction material designed for use in framing, beams, and reinforcement in building projects. It is made from a combination of iron and carbon, with other alloying elements to enhance its properties. The result is a durable and reliable material with excellent strength, ductility, and weldability.', '', '[null]', '[null]', '[null]');
INSERT INTO public.product_selected_attribute_list VALUES (13, 11, 0, 10, 0, 0, 0, 0, 0, 0, 0, 0, 100, 100, 0, '652d0f98de2e2_1697451928.webp,652d2d47ddf1a_1697459527.webp,652d2d47decaf_1697459527.jpg,652d2d47ded9a_1697459527.webp,,,', NULL, NULL, NULL, 0, NULL, '', NULL, '455', '', 'Product Details', '', '', '', '');
INSERT INTO public.product_selected_attribute_list VALUES (7, 7, 0, 15000, 0, 0, 0, 2, 0, 0, 0, 0, 20, 20, 0, '64cce52e8b901_1691149614.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '1548', NULL, 'Our outdoor paving tiles are high-quality, durable tiles specifically designed for hardscaping and outdoor flooring applications. They are available in various sizes, shapes, colors, and materials, offering versatility and aesthetic appeal for different outdoor projects.', '', 'Material', 'Product Details', 'What You Need to Know');
INSERT INTO public.product_selected_attribute_list VALUES (6, 6, 0, 10000, 0, 0, 0, 2, 0, 0, 0, 0, 8, 8, 0, '64cce40632280_1691149318.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '8796', NULL, 'Our construction blocks are high-quality solid units designed for durability and strength. They are available in various sizes and materials, including concrete blocks, clay bricks, and aerated autoclaved blocks. Each type of block has specific properties suited for different construction needs.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (8, 8, 0, 10000, 0, 0, 0, 5, 0, 0, 0, 0, 100, 100, 0, '64cce6688d902_1691149928.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '14889', NULL, ': Our 12mm TMT bar is a premium quality steel reinforcement bar designed for use in construction and civil engineering projects. Thermo-Mechanical Treatment (TMT) is applied to the bar during manufacturing, involving controlled heating and rapid cooling processes, resulting in a superior product with enhanced strength and ductility compared to conventional mild steel bars.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (3, 3, 0, 10000, 0, 0, 0, 50, 0, 0, 0, 0, 10, 10, 0, '64cce16350eab_1691148643.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2489', NULL, 'Arkan Cement''s High-Grade Portland Cement is a superior quality construction material manufactured using advanced technology and stringent quality control measures. It is a finely ground powder made from a precise blend of clinker, gypsum, and other raw materials, ensuring consistent performance and durability.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (5, 5, 0, 10000, 0, 0, 0, 2.5, 0, 0, 0, 0, 5, 5, 0, '64cce2ebb1760_1691149035.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '02588', NULL, 'Our construction bricks are high-quality rectangular blocks made from a blend of clay and other natural materials. They undergo a controlled firing process in kilns, which ensures their durability and strength. Available in various sizes and colors, our construction bricks are a reliable and versatile choice for building projects.', '', 'Material', 'Material', 'Material');
INSERT INTO public.product_selected_attribute_list VALUES (14, 11, 0, 10, 0, 0, 0, 0, 0, 0, 0, 0, 110, 110, 0, '652d0f98deedd_1697451928.webp,,652d2ecf35991_1697459919.jpg,652d2ecf3647e_1697459919.jpg,652d2ecf36571_1697459919.webp,,', NULL, NULL, NULL, 0, NULL, '', NULL, '8787878', '', 'Product Details', '', '', '', '');
INSERT INTO public.product_selected_attribute_list VALUES (25, 19, 0, 100, 0, 0, 0, 0, 0, 0, 0, 0, 77, 80, 0, '65322a5d99afe_1697786461.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '5', NULL, 'Sulfate Resistance Portland Cement This Portland Cement which is Sulfate resistant has similar qualities of Portland Cement including the resistance to sulfate which is present in the water and prevents attack from such sulfate while water crosses the structure.

This is selectively procured from key manufacturers and gives an eminent strength to the structure. Uses of SRPC: This variant of Portland cement is used in places where sulfate resistance is required which is present in water.

Physical Properties: It provides protection from sulfate present in the water and has grey color with no odor. Solubility in Water: It is not soluble in water and strengthens with water. Available in Jumbo Bags, Bags & Bulk', NULL, NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (21, 15, 0, 50, 0, 0, 0, 0, 0, 0, 0, 0, 35, 40, 0, '6532272234079_1697785634.png,65322722353f4_1697785634.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '2', NULL, 'Crushed aggregate is made from crushing the stones derived from the mountains using specific methods and machinery to certain sizes. Crushed Aggregates come in different shapes, colors and sizes depending on the quarries and requirements of the customers.  In UAE most of the mountains are located in the northern emirates of Fujairah and RAK; thus most of the crushing companies are located on the mountain side of these emirates.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (23, 17, 0, 250, 0, 0, 0, 0, 0, 0, 0, 0, 47.8, 60, 0, '653228d208b0a_1697786066.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '10', NULL, 'Reckoned by the industry, we are involved in offering the Galvanized Steel Scaffold Planks to our valuable customers. We manufacture our planks in adherence to set international quality standards. These planks can be used in construction fields in place of wooden platforms. Our offered planks can be used as a staircase for temporary constructions. We offer our Galvanized Steel Scaffold Planks to the clients at market leading prices.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (22, 16, 0, 50, 0, 0, 0, 0, 0, 0, 0, 0, 160, 180, 0, '653227f2ba8da_1697785842.png,653227f2bb818_1697785842.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '1', NULL, 'AAC (Autoclaved Aerated Concrete) is a certified green building material. These precast concrete blocks are extremely lightweight and widely used for internal and external construction. – 80% of the volume of an AAC block is air. The blocks are easy to install, nail, drill and cut for pipes and conduits', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (24, 18, 0, 500, 0, 0, 0, 0, 0, 0, 0, 0, 83.25, 90, 0, '6532296fb53ed_1697786223.png', NULL, NULL, NULL, 0, NULL, NULL, NULL, '19', NULL, 'Fiber Cement Board is a combination of cement and reinforcing fibers formed into 3 by 5 feet (91 by 152 cm) sheets, 1⁄4 to 1⁄2 inch (6.4 to 12.7 mm) thick that are typically used as a tile backing board. ... Cement board adds impact resistance and strength to the wall surface as compared to water resistant gypsum boards.', '', NULL, NULL, NULL);
INSERT INTO public.product_selected_attribute_list VALUES (15, 12, 0, 10, 0, 0, 0, 0, 0, 0, 0, 0, 100, 100, 0, '652d109b60c34_1697452187.webp,,,,,', NULL, NULL, NULL, 0, NULL, '', NULL, '455', '', 'Product Colour may vary slightly due to photographic lighting or your', '', 'Leather and cloth', 'Flat 30% off furniture + Free delivery over AED 999 + 2-year warranty.', 'What You Need to Know');
INSERT INTO public.product_selected_attribute_list VALUES (16, 12, 0, 100, 0, 0, 0, 0, 0, 0, 0, 0, 100, 100, 0, '652d109b6178d_1697452187.webp,,,,,', NULL, NULL, NULL, 0, NULL, '', NULL, '8787878', '', 'Description4', '', 'Material1', 'Product Details2', 'What You Need to Know3');
INSERT INTO public.product_selected_attribute_list VALUES (17, 12, 0, 20, 0, 0, 0, 0, 0, 0, 0, 0, 20, 20, 0, '652d109b61861_1697452187.webp,,,,,', NULL, NULL, NULL, 0, NULL, '', NULL, '21212', '', '', '', '', '', '');
INSERT INTO public.product_selected_attribute_list VALUES (18, 12, 0, 10, 0, 0, 0, 2, 0, 0, 0, 0, 150, 150, 0, '652d109b61969_1697452187.webp,,,,,', NULL, NULL, NULL, 0, NULL, '', NULL, '112', '', '', '', '', '', '');


--
-- Data for Name: product_selected_attributes; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_selected_attributes VALUES (1, 2, 1, 9);
INSERT INTO public.product_selected_attributes VALUES (2, 2, 2, 9);
INSERT INTO public.product_selected_attributes VALUES (3, 1, 3, 10);
INSERT INTO public.product_selected_attributes VALUES (4, 1, 4, 10);
INSERT INTO public.product_selected_attributes VALUES (5, 2, 1, 11);
INSERT INTO public.product_selected_attributes VALUES (6, 2, 2, 11);
INSERT INTO public.product_selected_attributes VALUES (7, 1, 3, 12);
INSERT INTO public.product_selected_attributes VALUES (8, 2, 1, 12);
INSERT INTO public.product_selected_attributes VALUES (9, 1, 3, 12);
INSERT INTO public.product_selected_attributes VALUES (10, 2, 2, 12);
INSERT INTO public.product_selected_attributes VALUES (11, 1, 4, 12);
INSERT INTO public.product_selected_attributes VALUES (12, 2, 1, 12);
INSERT INTO public.product_selected_attributes VALUES (13, 1, 4, 12);
INSERT INTO public.product_selected_attributes VALUES (14, 2, 2, 12);


--
-- Data for Name: product_specifications; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: product_temp_image; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: product_variations; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.product_variations VALUES (1, 2, 1, 9, 9);
INSERT INTO public.product_variations VALUES (2, 2, 2, 10, 9);
INSERT INTO public.product_variations VALUES (5, 2, 1, 13, 11);
INSERT INTO public.product_variations VALUES (6, 2, 2, 14, 11);
INSERT INTO public.product_variations VALUES (7, 1, 3, 15, 12);
INSERT INTO public.product_variations VALUES (8, 2, 1, 15, 12);
INSERT INTO public.product_variations VALUES (9, 1, 3, 16, 12);
INSERT INTO public.product_variations VALUES (10, 2, 2, 16, 12);
INSERT INTO public.product_variations VALUES (11, 1, 4, 17, 12);
INSERT INTO public.product_variations VALUES (12, 2, 1, 17, 12);
INSERT INTO public.product_variations VALUES (13, 1, 4, 18, 12);
INSERT INTO public.product_variations VALUES (14, 2, 2, 18, 12);


--
-- Data for Name: profile_bios; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: project_purpose; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.project_purpose VALUES (1, 'Complete home design', 1, '2023-10-04 07:00:22', NULL);
INSERT INTO public.project_purpose VALUES (2, 'Partial home design', 1, '2023-10-04 07:01:06', NULL);


--
-- Data for Name: public_business_infos; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: question; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.question VALUES (9, 'Please enter your project pin code', 1, 1, 1, '2023-10-16 08:55:16', '2023-10-16 08:55:16', 0, NULL);
INSERT INTO public.question VALUES (29, 'How much money you need to insvest?', 1, 3, 1, '2023-10-16 10:20:59', '2023-10-16 10:20:59', 0, NULL);
INSERT INTO public.question VALUES (30, 'How much experience you’ve on investments?', 1, 3, 4, '2023-10-16 10:21:47', '2023-10-16 10:21:47', 1, NULL);
INSERT INTO public.question VALUES (31, 'What’s your name?', 1, 3, 1, '2023-10-16 10:22:21', '2023-10-16 10:22:21', 2, NULL);
INSERT INTO public.question VALUES (2, 'What is the purpose of this project?', 1, 1, 3, '2023-10-16 08:49:12', '2023-10-16 08:49:12', 1, NULL);
INSERT INTO public.question VALUES (5, 'Which room(s) in your home would you like to design/decorate?', 1, 1, 4, '2023-10-16 08:50:26', '2023-10-16 08:50:26', 2, NULL);
INSERT INTO public.question VALUES (6, 'What is the approximate square footage of the room(s)?', 1, 1, 3, '2023-10-16 08:51:18', '2023-10-16 08:51:18', 3, NULL);
INSERT INTO public.question VALUES (7, 'Which aspect of the room(s) do you need help with?', 1, 1, 4, '2023-10-16 08:52:19', '2023-10-16 08:52:19', 4, NULL);
INSERT INTO public.question VALUES (8, 'What type of property is this?', 1, 1, 3, '2023-10-16 08:53:47', '2023-10-16 08:53:47', 5, NULL);
INSERT INTO public.question VALUES (10, 'What is the current status of this project?', 1, 1, 3, '2023-10-16 08:56:26', '2023-10-16 08:56:26', 6, NULL);
INSERT INTO public.question VALUES (11, 'When do you need to start your project?', 1, 1, 3, '2023-10-16 08:57:19', '2023-10-16 08:57:19', 7, NULL);
INSERT INTO public.question VALUES (13, 'Anything else a professional should know to provide the best service to you?', 1, 1, 2, '2023-10-16 09:00:13', '2023-10-16 09:00:13', 8, NULL);
INSERT INTO public.question VALUES (14, 'What’s your name?', 1, 1, 1, '2023-10-16 09:10:02', '2023-10-16 09:10:02', 9, NULL);
INSERT INTO public.question VALUES (17, 'What’s the best phone number to reach you?', 1, 1, 1, '2023-10-16 09:10:42', '2023-10-16 09:10:42', 12, NULL);
INSERT INTO public.question VALUES (15, 'What’s your email address?', 1, 1, 5, '2023-10-20 10:22:14', '2023-10-20 10:22:14', 10, NULL);
INSERT INTO public.question VALUES (26, 'What’s your email address?', 1, 2, 5, '2023-10-20 10:39:47', '2023-10-20 10:39:47', 9, NULL);
INSERT INTO public.question VALUES (3, 'Please enter your project pin code', 1, 2, 1, '2023-10-16 09:12:44', '2023-10-16 09:12:44', 0, NULL);
INSERT INTO public.question VALUES (18, 'Which areas are you working on?', 1, 2, 4, '2023-10-16 09:52:04', '2023-10-16 09:52:04', 1, NULL);
INSERT INTO public.question VALUES (19, 'What is purpose of this project?', 1, 2, 3, '2023-10-16 10:12:52', '2023-10-16 10:12:52', 2, NULL);
INSERT INTO public.question VALUES (20, 'What is the approximate square of the area(s) that needs work?', 1, 2, 3, '2023-10-16 10:13:56', '2023-10-16 10:13:56', 3, NULL);
INSERT INTO public.question VALUES (21, 'What type of property is this?', 1, 2, 3, '2023-10-16 10:15:00', '2023-10-16 10:15:00', 4, NULL);
INSERT INTO public.question VALUES (22, 'What is the current status of this project?', 1, 2, 3, '2023-10-16 10:15:26', '2023-10-16 10:15:26', 5, NULL);
INSERT INTO public.question VALUES (23, 'When do you need to start your project?', 1, 2, 3, '2023-10-16 10:16:01', '2023-10-16 10:16:01', 6, NULL);
INSERT INTO public.question VALUES (24, 'Anything else a professional should know to provide the best service to you?', 1, 2, 2, '2023-10-16 10:16:11', '2023-10-16 10:16:11', 7, NULL);
INSERT INTO public.question VALUES (25, 'What’s your name?', 1, 2, 1, '2023-10-16 10:16:28', '2023-10-16 10:16:28', 8, NULL);
INSERT INTO public.question VALUES (28, 'What’s the best phone number to reach you?', 1, 2, 6, '2023-10-20 10:42:13', '2023-10-20 10:42:13', 11, NULL);
INSERT INTO public.question VALUES (27, 'What’s your project address?', 1, 2, 7, '2023-10-20 10:42:21', '2023-10-20 10:42:21', 10, NULL);
INSERT INTO public.question VALUES (16, 'What’s your project address?', 1, 1, 7, '2023-10-20 10:45:45', '2023-10-20 10:45:45', 11, NULL);
INSERT INTO public.question VALUES (32, 'What’s your email address?', 1, 3, 5, '2023-10-20 10:45:59', '2023-10-20 10:45:59', 3, NULL);
INSERT INTO public.question VALUES (33, 'What’s the best phone number to reach you?', 1, 3, 6, '2023-10-20 10:46:08', '2023-10-20 10:46:08', 4, NULL);


--
-- Data for Name: question_options; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.question_options VALUES (5, 2, 'Complete home design', '2023-10-16 08:49:12', '2023-10-16 08:49:12');
INSERT INTO public.question_options VALUES (6, 2, 'Partial home design', '2023-10-16 08:49:12', '2023-10-16 08:49:12');
INSERT INTO public.question_options VALUES (7, 2, 'New home construction design', '2023-10-16 08:49:12', '2023-10-16 08:49:12');
INSERT INTO public.question_options VALUES (8, 2, 'Accommodate disabilities or special needs', '2023-10-16 08:49:12', '2023-10-16 08:49:12');
INSERT INTO public.question_options VALUES (9, 5, 'Kitchen', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (10, 5, 'Bathroom', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (11, 5, 'Living room', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (12, 5, 'Dining room', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (13, 5, 'Wardrobe', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (14, 5, 'Basement', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (15, 5, 'Entry', '2023-10-16 08:50:26', '2023-10-16 08:50:26');
INSERT INTO public.question_options VALUES (16, 6, 'Less than 1,000', '2023-10-16 08:51:18', '2023-10-16 08:51:18');
INSERT INTO public.question_options VALUES (17, 6, '1,000 - 2,000', '2023-10-16 08:51:18', '2023-10-16 08:51:18');
INSERT INTO public.question_options VALUES (18, 6, '2,000 - 3,000', '2023-10-16 08:51:18', '2023-10-16 08:51:18');
INSERT INTO public.question_options VALUES (19, 6, '3,000 - 4,000', '2023-10-16 08:51:18', '2023-10-16 08:51:18');
INSERT INTO public.question_options VALUES (20, 6, 'More than 4,000', '2023-10-16 08:51:18', '2023-10-16 08:51:18');
INSERT INTO public.question_options VALUES (21, 6, 'I’m not sure', '2023-10-16 08:51:18', '2023-10-16 08:51:18');
INSERT INTO public.question_options VALUES (22, 7, 'Paint and wall coverings', '2023-10-16 08:52:19', '2023-10-16 08:52:19');
INSERT INTO public.question_options VALUES (23, 7, 'Lighting and electrical', '2023-10-16 08:52:19', '2023-10-16 08:52:19');
INSERT INTO public.question_options VALUES (24, 7, 'Windows and doors', '2023-10-16 08:52:19', '2023-10-16 08:52:19');
INSERT INTO public.question_options VALUES (25, 7, 'Floors', '2023-10-16 08:52:19', '2023-10-16 08:52:19');
INSERT INTO public.question_options VALUES (26, 7, 'Furniture and decor', '2023-10-16 08:52:19', '2023-10-16 08:52:19');
INSERT INTO public.question_options VALUES (27, 7, 'Other', '2023-10-16 08:52:19', '2023-10-16 08:52:19');
INSERT INTO public.question_options VALUES (28, 8, 'Terraced house', '2023-10-16 08:53:47', '2023-10-16 08:53:47');
INSERT INTO public.question_options VALUES (29, 8, 'Bangalow', '2023-10-16 08:53:47', '2023-10-16 08:53:47');
INSERT INTO public.question_options VALUES (30, 8, 'Apartment', '2023-10-16 08:53:47', '2023-10-16 08:53:47');
INSERT INTO public.question_options VALUES (31, 8, 'Villa', '2023-10-16 08:53:47', '2023-10-16 08:53:47');
INSERT INTO public.question_options VALUES (32, 8, 'Condo', '2023-10-16 08:53:47', '2023-10-16 08:53:47');
INSERT INTO public.question_options VALUES (33, 8, 'Other', '2023-10-16 08:53:47', '2023-10-16 08:53:47');
INSERT INTO public.question_options VALUES (34, 10, 'Planning and budgeting', '2023-10-16 08:56:26', '2023-10-16 08:56:26');
INSERT INTO public.question_options VALUES (35, 10, 'Ready to hire', '2023-10-16 08:56:26', '2023-10-16 08:56:26');
INSERT INTO public.question_options VALUES (36, 10, 'Ready to hire', '2023-10-16 08:56:26', '2023-10-16 08:56:26');
INSERT INTO public.question_options VALUES (37, 11, 'Timing is flexible', '2023-10-16 08:57:19', '2023-10-16 08:57:19');
INSERT INTO public.question_options VALUES (38, 11, 'Within a week', '2023-10-16 08:57:19', '2023-10-16 08:57:19');
INSERT INTO public.question_options VALUES (39, 11, 'Within a month', '2023-10-16 08:57:19', '2023-10-16 08:57:19');
INSERT INTO public.question_options VALUES (40, 11, 'Within a year', '2023-10-16 08:57:19', '2023-10-16 08:57:19');
INSERT INTO public.question_options VALUES (41, 12, 'Test1', '2023-10-16 08:59:19', '2023-10-16 08:59:19');
INSERT INTO public.question_options VALUES (42, 12, 'Test2', '2023-10-16 08:59:19', '2023-10-16 08:59:19');
INSERT INTO public.question_options VALUES (43, 12, 'Tesr3', '2023-10-16 08:59:19', '2023-10-16 08:59:19');
INSERT INTO public.question_options VALUES (44, 12, 'Test4', '2023-10-16 08:59:19', '2023-10-16 08:59:19');
INSERT INTO public.question_options VALUES (45, 18, 'Kitchen', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (46, 18, 'Bathroom', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (47, 18, 'Living room', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (48, 18, 'Dining room', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (49, 18, 'Wardrobe', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (50, 18, 'Basement', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (51, 18, 'Entry', '2023-10-16 09:52:04', '2023-10-16 09:52:04');
INSERT INTO public.question_options VALUES (52, 19, 'Minor remodel', '2023-10-16 10:12:52', '2023-10-16 10:12:52');
INSERT INTO public.question_options VALUES (53, 19, 'Major remodel', '2023-10-16 10:12:52', '2023-10-16 10:12:52');
INSERT INTO public.question_options VALUES (54, 19, 'New home construction', '2023-10-16 10:12:52', '2023-10-16 10:12:52');
INSERT INTO public.question_options VALUES (55, 19, 'Addition or extension', '2023-10-16 10:12:52', '2023-10-16 10:12:52');
INSERT INTO public.question_options VALUES (56, 19, 'Other', '2023-10-16 10:12:52', '2023-10-16 10:12:52');
INSERT INTO public.question_options VALUES (57, 20, 'Less than 300 square feet', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (58, 20, '300 - 500 sq ft', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (59, 20, '500 - 1,000 sq ft', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (60, 20, '1,000 - 2,000 sq ft', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (61, 20, '2,000 - 3,000 sq ft', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (62, 20, '3,000 - 4,000 sq ft', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (63, 20, 'More than 4,000 sq ft', '2023-10-16 10:13:56', '2023-10-16 10:13:56');
INSERT INTO public.question_options VALUES (64, 21, 'Terraced house', '2023-10-16 10:15:00', '2023-10-16 10:15:00');
INSERT INTO public.question_options VALUES (65, 21, 'Bangalow', '2023-10-16 10:15:00', '2023-10-16 10:15:00');
INSERT INTO public.question_options VALUES (66, 21, 'Apartment', '2023-10-16 10:15:00', '2023-10-16 10:15:00');
INSERT INTO public.question_options VALUES (67, 21, 'Villa', '2023-10-16 10:15:00', '2023-10-16 10:15:00');
INSERT INTO public.question_options VALUES (68, 21, 'Condo', '2023-10-16 10:15:00', '2023-10-16 10:15:00');
INSERT INTO public.question_options VALUES (69, 21, 'Other', '2023-10-16 10:15:00', '2023-10-16 10:15:00');
INSERT INTO public.question_options VALUES (70, 22, 'Planning and budgeting', '2023-10-16 10:15:26', '2023-10-16 10:15:26');
INSERT INTO public.question_options VALUES (71, 22, 'Ready to hire', '2023-10-16 10:15:26', '2023-10-16 10:15:26');
INSERT INTO public.question_options VALUES (72, 22, 'Project already in progress', '2023-10-16 10:15:26', '2023-10-16 10:15:26');
INSERT INTO public.question_options VALUES (73, 23, 'Timing is flexible', '2023-10-16 10:16:01', '2023-10-16 10:16:01');
INSERT INTO public.question_options VALUES (74, 23, 'Within a week', '2023-10-16 10:16:01', '2023-10-16 10:16:01');
INSERT INTO public.question_options VALUES (75, 23, 'Within a month', '2023-10-16 10:16:01', '2023-10-16 10:16:01');
INSERT INTO public.question_options VALUES (76, 23, 'Within a year', '2023-10-16 10:16:01', '2023-10-16 10:16:01');
INSERT INTO public.question_options VALUES (77, 30, 'Less than 1 year', '2023-10-16 10:21:47', '2023-10-16 10:21:47');
INSERT INTO public.question_options VALUES (78, 30, '1 - 2 year', '2023-10-16 10:21:47', '2023-10-16 10:21:47');
INSERT INTO public.question_options VALUES (79, 30, '2 - 3 year', '2023-10-16 10:21:47', '2023-10-16 10:21:47');
INSERT INTO public.question_options VALUES (80, 30, '3 - 4 year', '2023-10-16 10:21:47', '2023-10-16 10:21:47');
INSERT INTO public.question_options VALUES (81, 30, '4 - 5 year', '2023-10-16 10:21:47', '2023-10-16 10:21:47');
INSERT INTO public.question_options VALUES (82, 30, 'More than 5 years', '2023-10-16 10:21:47', '2023-10-16 10:21:47');


--
-- Data for Name: ratings; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.ratings VALUES (1, 1, 93, 8, 8, 0, 0, 4, 'abcd', 'test', 14, '2023-10-11 14:04:48', '2023-10-11 14:04:48');
INSERT INTO public.ratings VALUES (2, 1, 95, 10, 11, 0, 0, 4, 'abcd', 'test', 12, '2023-10-12 04:49:59', '2023-10-12 04:49:59');
INSERT INTO public.ratings VALUES (3, 1, 96, 12, 18, 0, 0, 4, 'abcd', 'test', 12, '2023-10-17 11:08:54', '2023-10-17 11:08:54');
INSERT INTO public.ratings VALUES (4, 1, 95, 12, 18, 0, 0, 4, 'abcd', 'test', 12, '2023-10-17 12:07:28', '2023-10-17 12:07:28');
INSERT INTO public.ratings VALUES (5, 1, 93, 12, 18, 0, 0, 1, 'Good', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 12, '2023-10-17 12:58:54', '2023-10-17 12:58:54');
INSERT INTO public.ratings VALUES (6, 1, 102, 12, 18, 0, 0, 3, 'Very Good', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 12, '2023-10-17 13:01:26', '2023-10-17 13:01:26');
INSERT INTO public.ratings VALUES (7, 1, 103, 12, 18, 0, 0, 5, 'Nice', 'Reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 12, '2023-10-17 13:03:29', '2023-10-17 13:03:29');
INSERT INTO public.ratings VALUES (8, 1, 104, 12, 18, 0, 0, 2, 'Best', 'Ut enim ad minima veniam, quis nostrum exercitationem ullam.', 12, '2023-10-17 13:04:35', '2023-10-17 13:04:35');
INSERT INTO public.ratings VALUES (9, 1, 93, 11, 14, 0, 0, 2, 'Best', 'Ut enim ad minima veniam, quis nostrum exercitationem ullam.', 12, '2023-10-18 07:14:17', '2023-10-18 07:14:17');
INSERT INTO public.ratings VALUES (10, 1, 93, 7, 7, 0, 0, 3, 'Good', 'Lorem Ipsum set amet', 14, '2023-10-18 11:35:18', '2023-10-18 11:35:18');
INSERT INTO public.ratings VALUES (11, 1, 93, 5, 5, 0, 0, 2, 'Very Nice', 'Lorem ipsum doler set amet', 15, '2023-10-18 11:44:17', '2023-10-18 11:44:17');
INSERT INTO public.ratings VALUES (12, 1, 93, 6, 6, 0, 0, 4, 'Great', 'Lorem jpgum doler', 16, '2023-10-18 11:47:13', '2023-10-18 11:47:13');
INSERT INTO public.ratings VALUES (13, 1, 93, 1, 1, 0, 0, 4, 'Best', 'Loved it!', 17, '2023-10-18 11:51:22', '2023-10-18 11:51:22');
INSERT INTO public.ratings VALUES (14, 1, 110, 12, 18, 0, 0, 1, 'vsbhdjds', 'vsbsns', 24, '2023-10-20 07:01:46', '2023-10-20 07:01:46');
INSERT INTO public.ratings VALUES (15, 1, 107, 12, 18, 0, 0, 4, 'Nice ☺️', 'Great product', 27, '2023-10-20 10:14:45', '2023-10-20 10:14:45');
INSERT INTO public.ratings VALUES (16, 1, 93, 18, 24, 0, 0, 3, 'Best', 'Very nice', 34, '2023-10-23 06:35:20', '2023-10-23 06:35:20');


--
-- Data for Name: room; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.room VALUES (1, 'Kitchen', 1, '2023-10-04 07:01:27', NULL);
INSERT INTO public.room VALUES (2, 'Bathroom', 1, '2023-10-04 07:01:48', NULL);


--
-- Data for Name: room_types; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: service_foods; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: service_pets; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: service_quotes; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: service_request_images; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: service_request_status_descriptions; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: service_requests; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: services; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.settings VALUES (1, 0, 0, NULL, NULL, 5, 0);


--
-- Data for Name: skin_colors; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: species; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: square_footage; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.square_footage VALUES (2, 'Less than 1,000', 1, '2023-10-04 07:02:21', NULL);
INSERT INTO public.square_footage VALUES (3, '1,000 - 2,000', 1, '2023-10-04 07:02:45', NULL);


--
-- Data for Name: states; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.states VALUES (1, 'Dubai', 1, 1, 1, NULL, 0, '2023-08-04 09:30:50', '2023-08-04 09:30:50');


--
-- Data for Name: store_images; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: store_likes; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: store_managers_types; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: store_type; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: stores; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: stories; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: story_likes; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: story_mentions; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: story_reports; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: story_views; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: temp_order_products; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.temp_order_products VALUES (10, 15, 8, 8, 1, 5, 100, 0, 500, 87, 0, 0, 0, 500, 0);
INSERT INTO public.temp_order_products VALUES (11, 16, 8, 8, 1, 5, 100, 0, 500, 87, 0, 0, 0, 500, 0);
INSERT INTO public.temp_order_products VALUES (12, 16, 7, 7, 1, 3, 20, 0, 60, 87, 0, 0, 0, 60, 0);
INSERT INTO public.temp_order_products VALUES (13, 16, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (14, 17, 8, 8, 1, 5, 100, 0, 500, 87, 0, 0, 0, 500, 0);
INSERT INTO public.temp_order_products VALUES (15, 18, 7, 7, 1, 3, 20, 0, 60, 87, 0, 0, 0, 60, 0);
INSERT INTO public.temp_order_products VALUES (16, 18, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (17, 19, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (18, 20, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (19, 21, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (20, 22, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (22, 24, 8, 8, 1, 3, 100, 0, 300, 87, 0, 0, 0, 300, 0);
INSERT INTO public.temp_order_products VALUES (23, 25, 8, 8, 1, 2, 100, 0, 200, 87, 0, 0, 0, 200, 0);
INSERT INTO public.temp_order_products VALUES (26, 27, 8, 8, 1, 3, 100, 0, 300, 87, 0, 0, 0, 300, 0);
INSERT INTO public.temp_order_products VALUES (32, 29, 8, 8, 1, 5, 100, 0, 500, 87, 0, 0, 0, 500, 0);
INSERT INTO public.temp_order_products VALUES (36, 33, 6, 6, 1, 1, 8, 0, 8, 87, 0, 0, 0, 8, 0);
INSERT INTO public.temp_order_products VALUES (43, 38, 8, 8, 1, 1, 100, 0, 100, 87, 0, 0, 0, 100, 0);
INSERT INTO public.temp_order_products VALUES (49, 44, 12, 18, 2, 1, 150, 0, 150, 87, 0, 0, 0, 150, 0);
INSERT INTO public.temp_order_products VALUES (57, 50, 19, 25, 1, 5, 77, 0, 385, 86, 0, 0, 0, 385, 0);
INSERT INTO public.temp_order_products VALUES (58, 50, 12, 18, 2, 5, 150, 0, 750, 87, 0, 0, 0, 750, 0);
INSERT INTO public.temp_order_products VALUES (59, 51, 19, 25, 1, 5, 77, 0, 385, 86, 0, 0, 0, 385, 0);
INSERT INTO public.temp_order_products VALUES (60, 52, 19, 25, 1, 1, 77, 0, 77, 86, 0, 0, 0, 77, 0);
INSERT INTO public.temp_order_products VALUES (61, 52, 12, 18, 2, 2, 150, 0, 300, 87, 0, 0, 0, 300, 0);
INSERT INTO public.temp_order_products VALUES (62, 53, 12, 18, 2, 1, 150, 0, 150, 87, 0, 0, 0, 150, 0);
INSERT INTO public.temp_order_products VALUES (63, 54, 11, 14, 2, 1, 110, 0, 110, 87, 0, 0, 0, 110, 0);
INSERT INTO public.temp_order_products VALUES (65, 56, 18, 24, 1, 1, 83.25, 0, 83.25, 86, 0, 0, 0, 83.25, 0);


--
-- Data for Name: temp_orders; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: temp_users; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.temp_users VALUES (1, 'diya krishna', 'diya@ymail.com', '971', '6546546', 0, 1, 1, '$2y$10$qA.5ab74FuGF6h/VCmzhXexOEI3VcHD9hLrwdX4DF9EL6ecNMkINC', '2023-09-20 07:06:28', '2', 'diya', 'krishna', NULL, '1111', '1111', '45534', 'android', NULL, NULL, NULL, '2023-09-20 07:06:28', '2023-09-20 07:06:28');
INSERT INTO public.temp_users VALUES (2, 'test test', 'test@ymail.com', '971', '0987654', 0, 1, 1, '$2y$10$Lhz5U.hODzjiT9qEXcu05.cn3vFcFEqCM8om1Ga18FD6hq1PzEvV6', '2023-09-21 07:11:22', '2', 'test', 'test', NULL, '1111', '1111', '45534', 'android', NULL, NULL, NULL, '2023-09-21 07:11:22', '2023-09-21 07:11:22');
INSERT INTO public.temp_users VALUES (3, 'test test 2', 'test2@gmail.com', '971', '090078602', 0, 1, 1, '$2y$10$z3VRUOFZsf5n99HfZFymHuEmSlAs6.YMxD.0RskoPVdJNb3zS/t/2', '2023-09-21 10:46:41', '2', 'test', 'test 2', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '507c25ffbc01d8ae', '2023-09-21 10:45:17', '2023-09-21 10:46:41');
INSERT INTO public.temp_users VALUES (4, 'test dev', 'testdev@gmail.com', '971', '123456123', 0, 1, 1, '$2y$10$ilHEZrb24.2FkTE6lB4pf.Z32DVD6GHY0kNvt7A2WFtiskTDYtyCq', '2023-09-21 11:11:52', '2', 'test', 'dev', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '507c25ffbc01d8ae', '2023-09-21 11:11:52', '2023-09-21 11:11:52');
INSERT INTO public.temp_users VALUES (5, 'nasrullah khan', 'nasrullah@gmail.com', '+92', '7705054212', 0, 1, 1, '$2y$10$25MCpmet7oMUQSyz2SQLOOs8Ei818vwmg0rEFdi63f67bVBe5xyxa', '2023-09-21 19:45:12', '2', 'nasrullah', 'khan', NULL, '1111', '1111', 'abdhjef ekef kjwf wedfw', 'iOS', NULL, NULL, NULL, '2023-09-21 19:45:12', '2023-09-21 19:45:12');
INSERT INTO public.temp_users VALUES (6, 'nas test', 'nas@gmail.com', '+971', '545231811', 0, 1, 1, '$2y$10$IJwMe7px.3dznJ6OPkdK8Ozjmbe9D5nhqEiYedDnyksznJZnKnoAa', '2023-09-21 19:49:57', '2', 'nas', 'test', NULL, '1111', '1111', 'abdhjef ekef kjwf wedfw', 'iOS', NULL, NULL, NULL, '2023-09-21 19:49:58', '2023-09-21 19:49:58');
INSERT INTO public.temp_users VALUES (7, 'test dev', 'test@gmail.com', '+971', '15515158485', 0, 1, 1, '$2y$10$//6zHeVBzEG7SY8K/KarW.mWU4hlf1E.QuDM0Rx6.V.vlr/T.221.', '2023-09-21 20:00:36', '2', 'test', 'dev', NULL, '1111', '1111', 'abdhjef ekef kjwf wedfw', 'iOS', NULL, NULL, NULL, '2023-09-21 19:58:37', '2023-09-21 20:00:36');
INSERT INTO public.temp_users VALUES (8, 'Nasrullah khan', 'nasrulla@gmail.com', '+971', '122118454518', 0, 1, 1, '$2y$10$cR3rqr7cHsF4sdx2n/8LGOlLurK2ygxkHIXVgqAbU1HNihl5RWB3C', '2023-09-21 20:23:56', '2', 'Nasrullah', 'khan', NULL, '1111', '1111', 'abdhjef ekef kjwf wedfw', 'iOS', NULL, NULL, NULL, '2023-09-21 20:23:56', '2023-09-21 20:23:56');
INSERT INTO public.temp_users VALUES (9, 'Sunil Kumar', 'sunil@gmail.com', '971', '922882822', 0, 1, 1, '$2y$10$TJ5w91mHRgsCpRpf4n2jb..exxCdFuaDpbyZBTbR//X/.uRQeXXP6', '2023-09-22 06:51:41', '2', 'Sunil', 'Kumar', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '80b1c57550d10af2', '2023-09-22 06:51:41', '2023-09-22 06:51:41');
INSERT INTO public.temp_users VALUES (10, 'math jo', 'mathewmdy@gmail.com', '971', '565356898989', 0, 1, 1, '$2y$10$zd/9su55tk0PBQu.kicoKO1T4rXZJ95tmnzNy.HuN7To5Hg1pWEX.', '2023-10-06 09:44:07', '2', 'math', 'jo', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '13fde6536645ec11', '2023-10-06 09:44:07', '2023-10-06 09:44:07');
INSERT INTO public.temp_users VALUES (11, 'diya krishna', 'rusvinmerak@gmail.com', '971', '7034526952', 0, 1, 1, '$2y$10$DObdbaoAArFJy.O87a18AuCVeU2wbcn05hI6rS53e.vuZmyxL3hWO', '2023-10-06 13:35:26', '2', 'diya', 'krishna', NULL, '1111', '1111', '45534', 'android', NULL, NULL, NULL, '2023-10-06 13:35:27', '2023-10-06 13:35:27');
INSERT INTO public.temp_users VALUES (12, 'Sameer Kumar', 'sameer@gmail.com', '971', '9282828281', 0, 1, 1, '$2y$10$.GjCLmb5p8vjpH4KBPVBkOHKhCw2x0LxV2MbfuoPW0ORYQfkj1N/q', '2023-10-11 11:43:01', '2', 'Sameer', 'Kumar', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '80b1c57550d10af2', '2023-10-11 11:43:01', '2023-10-11 11:43:01');
INSERT INTO public.temp_users VALUES (13, 'Sam Kumar', 'sam@gmail.com', '971', '9282828717', 0, 1, 1, '$2y$10$CBVnFOMKDNf9Qvw/1BIlzeQeq44IYOScwmQpbt./1QQ3UoLEsh966', '2023-10-13 13:10:11', '2', 'Sam', 'Kumar', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '80b1c57550d10af2', '2023-10-13 13:10:11', '2023-10-13 13:10:11');
INSERT INTO public.temp_users VALUES (14, 'John Doe', 'a@a.com', '971', '918181812', 0, 1, 1, '$2y$10$WRBJDTHfoTXbJrn5by1YI.0RL1.02f3UhjPqu8zyhcoUcUscOSidG', '2023-10-14 12:28:39', '2', 'John', 'Doe', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '80b1c57550d10af2', '2023-10-14 12:28:39', '2023-10-14 12:28:39');
INSERT INTO public.temp_users VALUES (15, 'Jay Sharma', 'jay@gmail.com', '971', '828288228', 0, 1, 1, '$2y$10$obGOuWbCBgFFuzuLdjCCX.bOhFJxoR0XM2RW1Ku/0beIOfwpq90Eq', '2023-10-16 05:53:42', '2', 'Jay', 'Sharma', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '80b1c57550d10af2', '2023-10-16 05:53:43', '2023-10-16 05:53:43');
INSERT INTO public.temp_users VALUES (16, 'Rohit Kumar', 'r@r.com', '91', '827277176', 0, 1, 1, '$2y$10$QlMoyObgF4lxbEx5pCS1C.HRRwim2HSOKmoXAjfubj.9E7l8Y2cRm', '2023-10-16 08:31:22', '2', 'Rohit', 'Kumar', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '80b1c57550d10af2', '2023-10-16 08:31:22', '2023-10-16 08:31:22');
INSERT INTO public.temp_users VALUES (17, 'Asad Nazir', 'asadnazir289@gmail.com', '971', '3441560319', 0, 1, 1, '$2y$10$J2m2BbIcFId1vHIwuqQ.sO3xq9QDtWFn2qtaVcKAwh6vbTPA1V57i', '2023-10-17 06:50:07', '2', 'Asad', 'Nazir', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '2636579fb9c3348f', '2023-10-17 06:50:07', '2023-10-17 06:50:07');
INSERT INTO public.temp_users VALUES (18, 'Sumit Kumar', 'sumit@gmail.com', '971', '7034526951', 0, 1, 1, '$2y$10$oNXvWCXfmaUQmDbViTl/2Orn6Sviih6UPUZxaK0YWWHYHEy5tmTvS', '2023-10-17 12:59:55', '2', 'Sumit', 'Kumar', NULL, '1111', '1111', '45534', 'android', NULL, NULL, NULL, '2023-10-17 12:59:55', '2023-10-17 12:59:55');
INSERT INTO public.temp_users VALUES (19, 'Mohit Kumar', 'mohit@gmail.com', '971', '7034526922', 0, 1, 1, '$2y$10$5VZys8r1PNloJrNg2J6lmu0ItKZdeANIFjC9nRsH8RmbDse3soeVO', '2023-10-17 13:02:14', '2', 'Mohit', 'Kumar', NULL, '1111', '1111', '45534', 'android', NULL, NULL, NULL, '2023-10-17 13:02:14', '2023-10-17 13:02:14');
INSERT INTO public.temp_users VALUES (20, 'Jatin Kumar', 'jatin@gmail.com', '971', '7034526422', 0, 1, 1, '$2y$10$fwzKyDoKQsNAihg8xN2BNuiFla2rQLnAfzZa.G8gupXb25OQ1uKxu', '2023-10-17 13:03:50', '2', 'Jatin', 'Kumar', NULL, '1111', '1111', '45534', 'android', NULL, NULL, NULL, '2023-10-17 13:03:50', '2023-10-17 13:03:50');
INSERT INTO public.temp_users VALUES (21, 'Asad Nazir', 'asad@gmail.com', '971', '3441560315', 0, 1, 1, '$2y$10$Sl8Q44.BZizWspzXzu5gluuYkbOAIrhXZPtjta3.aEmxOv1xihFka', '2023-10-18 08:05:20', '2', 'Asad', 'Nazir', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '2636579fb9c3348f', '2023-10-18 08:05:20', '2023-10-18 08:05:20');
INSERT INTO public.temp_users VALUES (22, 'Nemai AndOne', 'and1@mailinator.com', '91', '9832831811', 0, 1, 1, '$2y$10$oFNxn4b4vf.z1qezx2SlGOU9CRlohkQyYLi02UGmo/O6wjqY4FoPq', '2023-10-19 13:55:42', '2', 'Nemai', 'AndOne', NULL, '1111', '1111', 'd-DlIcm0Scu93DWkcs55Tj:APA91bEA7d5kCh0PkkxJhPeE0vtKBhQ6s1IzWfinWjgmidhjRHuOs5O07PtCx837Kmw-je2GULr-lgUDXq9doDkjr0qsOGsIKc3QECQf8kjxyQ1_t_lj-TPKFZG9LI__j_dXSEg1yssE', 'android', NULL, NULL, '2244f31d871ca1ed', '2023-10-19 13:55:20', '2023-10-19 13:55:42');
INSERT INTO public.temp_users VALUES (23, 'Hamid Iqbal', 'razahamid34@gmail.com', '92', '3441562554', 0, 1, 1, '$2y$10$dNxkTd2nDdPIqBL8oH67j.CwDoXdDfarQuG0JIHOSprKsDa5QAJVO', '2023-10-20 05:32:21', '2', 'Hamid', 'Iqbal', NULL, '1111', '1111', '1111111', 'ANDROID', NULL, NULL, '926335654f806901', '2023-10-20 05:31:58', '2023-10-20 05:32:21');
INSERT INTO public.temp_users VALUES (24, 'anil navis', 'anilnavis@gmail.com', '971', '546494948', 0, 1, 1, '$2y$10$exbIXb/izXIdJIASirhAmeWYLbFcxYJSAqUqSN.2hh9HRc.oDipLW', '2023-10-20 06:09:54', '2', 'anil', 'navis', NULL, '1111', '1111', 'duryJU3SSz-KPBrdGwf8y3:APA91bFq2dn2epQ2vlepXuI5CZ_t0jVa_pPF7Bxltfcb2wW7KCvdde43rpM9pJkXFuoKeAKkU8YNeUaJ2Y_xIxAw771Dab03vv5OuUHytC_OdgZYXzuNWp9cg7_AsjdGKqIr4jyPSHwi', 'android', NULL, NULL, '77108e06f49fcc47', '2023-10-20 06:09:54', '2023-10-20 06:09:54');
INSERT INTO public.temp_users VALUES (25, 'a a', 'a@a1.c', '971', '99282882771', 0, 1, 1, '$2y$10$NVGZ/ZZ4JH/hSEiVr8iAJe6i4t4Z25aBtMdAaRO6j3RVNLDuqKrhS', '2023-10-23 09:28:10', '2', 'a', 'a', NULL, '1111', '1111', 'do17nM4-Qy6kfYbaIFlR8O:APA91bGaHS2ZLLUzk2rDEZJZd1KXHLMWTc-zPNMOO4WHoPhScYh0ndSqRDJNYC3_9o3o1Zv8AwuW6FHgaf5lYANeiIjuNxHuDKzUgITyPsNPCJfnOjI6W5f23R-QNkxLNwisZZvVAbx1', 'android', NULL, NULL, '80b1c57550d10af2', '2023-10-23 09:27:55', '2023-10-23 09:28:10');


--
-- Data for Name: type_of_property; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.type_of_property VALUES (1, 'Terraced house', 1, '2023-10-04 07:12:58', NULL);
INSERT INTO public.type_of_property VALUES (2, 'Bangalow', 1, '2023-10-04 07:13:23', NULL);
INSERT INTO public.type_of_property VALUES (3, 'Apartment', 1, '2023-10-04 07:13:41', NULL);
INSERT INTO public.type_of_property VALUES (4, 'Villa', 1, '2023-10-04 07:13:56', NULL);


--
-- Data for Name: user_address; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.user_address VALUES (12, 100, 'new street', '', 0, 1, 4, 'Home', 0, 0, '2023-10-16 14:01:18', '2023-10-16 14:01:29', NULL, '123', '', '', '111', 'Rohit Kumar', '91', '827277176');
INSERT INTO public.user_address VALUES (3, 93, 'S1', 'Calicut Airport', 1, 1, 1, 'Home', 1, 0, '2023-10-14 05:35:46', '2023-10-21 11:22:07', NULL, 'B1', '', '', 'A1', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (2, 93, 'S1', 'Calicut Airport', 1, 1, 1, 'Home', 0, 0, '2023-10-11 08:01:21', '2023-10-21 11:22:07', NULL, 'B1', '', '', 'A1', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (5, 93, 'New street', '', 1, 1, 1, 'Office', 1, 0, '2023-10-14 11:47:19', '2023-10-21 11:22:07', NULL, 'First Building', '', '', '1234', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (4, 93, 'Long Street', '', 1, 1, 1, 'Home', 1, 0, '2023-10-14 11:41:50', '2023-10-21 11:22:07', NULL, 'New Building', '', '', '123/2', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (6, 93, 'New Street', '', 1, 1, 1, 'Office', 0, 0, '2023-10-14 11:54:11', '2023-10-21 11:22:07', NULL, 'New Building', '', '', '1233', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (7, 98, 'New Street', '', 1, 1, 1, 'Office', 1, 0, '2023-10-14 12:34:45', '2023-10-14 12:36:38', NULL, 'New Building', '', '', '123', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (8, 98, 'Street', '', 1, 1, 1, 'Home', 1, 1, '2023-10-14 12:36:38', '2023-10-14 12:36:38', 'Near Temple', 'New', '', '', '122', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (13, 93, 'New street 2', 'Sector 7 Kurukshetra Ambala Division India', 0, 1, 2, 'Office', 0, 0, '2023-10-17 05:31:00', '2023-10-21 11:22:07', 'near temple', '221', '29.9675313', '76.8731987', '11221', 'Sunil Kumar', '213', '9228828221');
INSERT INTO public.user_address VALUES (14, 93, 'S1', 'Calicut Airport', 1, 1, 1, 'Home', 1, 1, '2023-10-17 06:38:38', '2023-10-21 11:22:07', NULL, 'B1', '', '', 'A1', 'rusvin', '971', '7034526952');
INSERT INTO public.user_address VALUES (15, 96, 'Main St', '', 0, 1, 6, 'Office', 0, 0, '2023-10-17 07:26:54', '2023-10-17 09:49:58', NULL, '2/3', '', '', '1122', 'Sameer Kumar', '971', '9282828281');
INSERT INTO public.user_address VALUES (16, 96, 'Main St', '', 0, 1, 6, 'Home', 1, 0, '2023-10-17 07:30:21', '2023-10-17 09:49:58', 'near temple', 'Main building', '', '', '1122', 'Sameer Kumar', '971', '9282828281');
INSERT INTO public.user_address VALUES (17, 96, 'st', 'Rohini New Delhi Delhi Division India', 0, 1, 2, 'Home', 1, 0, '2023-10-17 09:35:46', '2023-10-17 09:49:58', NULL, '123', '28.704059203840494', '77.10249032825232', 'new', 'Sameer Kumar', '971', '9282828281');
INSERT INTO public.user_address VALUES (18, 96, 'ahah', 'Mountain View Santa Clara County United States', 0, 1, 5, 'Home', 1, 1, '2023-10-17 09:49:58', '2023-10-17 09:49:58', NULL, '123', '37.42267105057819', '-122.08498723804952', 'ssf', 'Sameer Kumar', '971', '9282828281');
INSERT INTO public.user_address VALUES (19, 110, 'fgs', 'الخليج التجاري دبي United Arab Emirates', 0, 1, 6, 'Home', 1, 1, '2023-10-20 06:12:43', '2023-10-20 06:12:43', NULL, 'hshs', '25.185277334355135', '55.26200629770756', 'vshs', 'anil navis', '971', '546494948');
INSERT INTO public.user_address VALUES (9, 99, 'New Street', '', 1, 1, 1, 'Home', 0, 0, '2023-10-16 06:40:05', '2023-10-16 08:01:22', NULL, '123', '', '', '1111', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (1, 95, 'S1', 'Calicut Airport', 1, 1, 1, 'Home', 1, 0, '2023-10-10 12:32:38', '2023-10-16 08:06:40', NULL, 'B1', '', '', 'A1', NULL, NULL, NULL);
INSERT INTO public.user_address VALUES (10, 95, 'S14', 'Calicut Airport', 1, 1, 1, 'Work', 1, 1, '2023-10-16 07:18:13', '2023-10-16 08:06:40', 'Calicut Airport Junction', 'B13', '', '', 'A12', 'rusvin k', '91', '70345268');
INSERT INTO public.user_address VALUES (11, 95, 'S1', 'Calicut Airport', 0, 1, 1, 'Home', 1, 0, '2023-10-16 08:16:14', '2023-10-16 08:16:14', NULL, 'B1', '', '', 'A1', 'rusvin', '971', '7034526952');


--
-- Data for Name: user_favorites; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: user_follows; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: user_locations; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: user_privileges; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: user_profile_view_insights; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: user_reports; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: user_vehicle; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: users_role; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.users_role VALUES (1, 'admin', '2023-08-04 04:57:57', '2023-08-04 04:57:57');
INSERT INTO public.users_role VALUES (2, 'users', '2023-08-04 04:57:57', '2023-08-04 04:57:57');
INSERT INTO public.users_role VALUES (3, 'vendors', '2023-08-04 04:57:57', '2023-08-04 04:57:57');


--
-- Data for Name: vendor_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.vendor_details VALUES (2, 1, '/uploads/company/64ccd9916ebf4_1691146641.png', 0, 0, 'Builder''s Choice', 'Builder''s Choice', NULL, '2023-08-01 00:00:00', '123456789', '2026-08-01 00:00:00', '02574548548', '2026-08-01 00:00:00', 'P.O Box 33774', 'Dubai', 'P.O Box 33774', 1, 1, 0, '33774', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 1, NULL, 1, NULL, '2023-08-04 10:57:21', '2023-10-20 11:01:14', 1, 87, 0, 5);
INSERT INTO public.vendor_details VALUES (3, 1, '/uploads/company/65327a7b0dcec_1697806971.jpg', 0, 0, 'ABCD LLP', 'ABCD', NULL, '2023-11-30 00:00:00', '12122', '2023-11-25 00:00:00', '222323', '2023-11-30 00:00:00', '22212', '12121212', '1212121', 1, 2, 0, '121122', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 1, NULL, 1, NULL, '2023-10-20 13:02:51', '2023-10-20 13:30:45', 1, 118, 0, 10);
INSERT INTO public.vendor_details VALUES (1, 1, '/uploads/company/64ccc76b3bd6a_1691141995.jpg', 0, 1, 'Home Builders', 'Home Builders', NULL, '2024-08-29 00:00:00', '212112', '2024-08-15 00:00:00', '23232', '2024-08-29 00:00:00', '12121', '233', '232323', 1, 1, 0, '343434', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, NULL, 1, NULL, 1, NULL, '2023-08-04 09:39:55', '2023-10-20 14:02:59', 1, 86, 0, 10);


--
-- Data for Name: vendor_holiday_dates; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: vendor_service_timings; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: videos; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: wallet_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: wallet_payment_report; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: websockets_statistics_entries; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: wholesale_order_items; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Data for Name: wholesale_orders; Type: TABLE DATA; Schema: public; Owner: postgres
--



--
-- Name: account_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.account_type_id_seq', 1, false);


--
-- Name: activity_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.activity_type_id_seq', 1, false);


--
-- Name: admin_designation_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.admin_designation_id_seq', 1, false);


--
-- Name: amount_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.amount_type_id_seq', 2, true);


--
-- Name: app_banners_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.app_banners_id_seq', 18, true);


--
-- Name: appointment_times_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.appointment_times_id_seq', 1, false);


--
-- Name: appointment_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.appointment_types_id_seq', 1, false);


--
-- Name: articles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.articles_id_seq', 1, false);


--
-- Name: aspect_of_room_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.aspect_of_room_id_seq', 2, true);


--
-- Name: attribute_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.attribute_type_id_seq', 4, true);


--
-- Name: attribute_values_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.attribute_values_id_seq', 1, false);


--
-- Name: attributes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.attributes_id_seq', 1, false);


--
-- Name: bad_words_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.bad_words_id_seq', 1, false);


--
-- Name: bank_code_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.bank_code_types_id_seq', 3, true);


--
-- Name: bank_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.bank_details_id_seq', 3, true);


--
-- Name: bank_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.bank_id_seq', 1, true);


--
-- Name: block_users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.block_users_id_seq', 1, false);


--
-- Name: brand_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.brand_id_seq', 9, true);


--
-- Name: breeds_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.breeds_id_seq', 1, false);


--
-- Name: cart_food_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.cart_food_id_seq', 1, false);


--
-- Name: cart_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.cart_id_seq', 57, true);


--
-- Name: category_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.category_id_seq', 10, true);


--
-- Name: cities_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.cities_id_seq', 6, true);


--
-- Name: comment_likes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.comment_likes_id_seq', 1, false);


--
-- Name: comment_taged_users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.comment_taged_users_id_seq', 1, false);


--
-- Name: contact_us_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.contact_us_id_seq', 1, false);


--
-- Name: contact_us_settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.contact_us_settings_id_seq', 1, true);


--
-- Name: country_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.country_id_seq', 1, true);


--
-- Name: coupon_category_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.coupon_category_id_seq', 2, true);


--
-- Name: coupon_coupon_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.coupon_coupon_id_seq', 1, true);


--
-- Name: coupon_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.coupon_histories_id_seq', 1, true);


--
-- Name: coupon_products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.coupon_products_id_seq', 1, false);


--
-- Name: current_project_status_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.current_project_status_id_seq', 1, false);


--
-- Name: db_notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.db_notifications_id_seq', 34, true);


--
-- Name: deligates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.deligates_id_seq', 1, false);


--
-- Name: designations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.designations_id_seq', 1, false);


--
-- Name: division_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.division_id_seq', 2, true);


--
-- Name: doctor_calender_temps_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.doctor_calender_temps_id_seq', 1, false);


--
-- Name: doctor_calenders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.doctor_calenders_id_seq', 1, false);


--
-- Name: doctors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.doctors_id_seq', 1, false);


--
-- Name: doggy_play_time_dates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.doggy_play_time_dates_id_seq', 1, false);


--
-- Name: doggy_play_time_temp_bookings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.doggy_play_time_temp_bookings_id_seq', 1, false);


--
-- Name: enquiry_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.enquiry_details_id_seq', 112, true);


--
-- Name: enquiry_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.enquiry_id_seq', 18, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: faq_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.faq_id_seq', 1, true);


--
-- Name: favourite_moda_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.favourite_moda_items_id_seq', 1, false);


--
-- Name: favourite_modas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.favourite_modas_id_seq', 1, false);


--
-- Name: feeding_schedules_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.feeding_schedules_id_seq', 1, false);


--
-- Name: food_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_categories_id_seq', 1, false);


--
-- Name: food_category_products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_category_products_id_seq', 1, false);


--
-- Name: food_headings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_headings_id_seq', 1, false);


--
-- Name: food_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_items_id_seq', 1, false);


--
-- Name: food_menu_products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_menu_products_id_seq', 1, false);


--
-- Name: food_product_combo_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_product_combo_items_id_seq', 1, false);


--
-- Name: food_product_combos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_product_combos_id_seq', 1, false);


--
-- Name: food_products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_products_id_seq', 1, false);


--
-- Name: foods_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.foods_id_seq', 1, false);


--
-- Name: groomer_calender_temps_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.groomer_calender_temps_id_seq', 1, false);


--
-- Name: groomer_calenders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.groomer_calenders_id_seq', 1, false);


--
-- Name: groomers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.groomers_id_seq', 1, false);


--
-- Name: grooming_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.grooming_types_id_seq', 1, false);


--
-- Name: hair_colors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.hair_colors_id_seq', 1, false);


--
-- Name: hash_tags_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.hash_tags_id_seq', 1, false);


--
-- Name: help_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.help_id_seq', 1, true);


--
-- Name: hide_posts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.hide_posts_id_seq', 1, false);


--
-- Name: hide_stories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.hide_stories_id_seq', 1, false);


--
-- Name: industry_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.industry_types_id_seq', 1, true);


--
-- Name: insurance_providers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.insurance_providers_id_seq', 1, false);


--
-- Name: menu_item_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.menu_item_types_id_seq', 1, false);


--
-- Name: menu_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.menu_items_id_seq', 1, false);


--
-- Name: menus_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.menus_id_seq', 1, false);


--
-- Name: message_privacies_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.message_privacies_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 315, true);


--
-- Name: moda_main_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.moda_main_categories_id_seq', 6, true);


--
-- Name: moda_sub_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.moda_sub_categories_id_seq', 1, false);


--
-- Name: mute_stories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.mute_stories_id_seq', 1, false);


--
-- Name: my_moda_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.my_moda_id_seq', 1, false);


--
-- Name: my_moda_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.my_moda_items_id_seq', 1, false);


--
-- Name: my_pets_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.my_pets_id_seq', 1, false);


--
-- Name: notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.notifications_id_seq', 2, true);


--
-- Name: nottification_tracks_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.nottification_tracks_id_seq', 1, false);


--
-- Name: order_products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.order_products_id_seq', 45, true);


--
-- Name: order_status_histroys_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.order_status_histroys_id_seq', 1, false);


--
-- Name: orders_order_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.orders_order_id_seq', 34, true);


--
-- Name: payment_report_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.payment_report_id_seq', 45, true);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 220, true);


--
-- Name: photos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.photos_id_seq', 1, false);


--
-- Name: playtime_staffs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.playtime_staffs_id_seq', 1, false);


--
-- Name: post_comments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_comments_id_seq', 1, false);


--
-- Name: post_files_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_files_id_seq', 1, false);


--
-- Name: post_likes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_likes_id_seq', 1, false);


--
-- Name: post_reports_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_reports_id_seq', 1, false);


--
-- Name: post_saves_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_saves_id_seq', 1, false);


--
-- Name: post_users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_users_id_seq', 1, false);


--
-- Name: post_view_insights_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.post_view_insights_id_seq', 1, false);


--
-- Name: posts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.posts_id_seq', 1, false);


--
-- Name: product_attribute_attribute_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_attribute_attribute_id_seq', 2, true);


--
-- Name: product_attribute_values_attribute_values_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_attribute_values_attribute_values_id_seq', 4, true);


--
-- Name: product_category_product_category_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_category_product_category_id_seq', 67, true);


--
-- Name: product_docs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_docs_id_seq', 1, false);


--
-- Name: product_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_id_seq', 19, true);


--
-- Name: product_images_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_images_id_seq', 1, false);


--
-- Name: product_likes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_likes_id_seq', 21, true);


--
-- Name: product_selected_attribute_list_product_attribute_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_selected_attribute_list_product_attribute_id_seq', 25, true);


--
-- Name: product_selected_attributes_product_selected_attributes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_selected_attributes_product_selected_attributes_id_seq', 14, true);


--
-- Name: product_specifications_prod_spec_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_specifications_prod_spec_id_seq', 1, false);


--
-- Name: product_temp_image_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_temp_image_id_seq', 1, false);


--
-- Name: product_variations_product_variations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.product_variations_product_variations_id_seq', 14, true);


--
-- Name: products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.products_id_seq', 1, false);


--
-- Name: profile_bios_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.profile_bios_id_seq', 1, false);


--
-- Name: project_purpose_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.project_purpose_id_seq', 2, true);


--
-- Name: public_business_infos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.public_business_infos_id_seq', 1, false);


--
-- Name: question_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.question_id_seq', 33, true);


--
-- Name: question_options_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.question_options_id_seq', 82, true);


--
-- Name: ratings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.ratings_id_seq', 16, true);


--
-- Name: room_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.room_id_seq', 2, true);


--
-- Name: room_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.room_types_id_seq', 1, false);


--
-- Name: service_foods_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.service_foods_id_seq', 1, false);


--
-- Name: service_pets_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.service_pets_id_seq', 1, false);


--
-- Name: service_quotes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.service_quotes_id_seq', 1, false);


--
-- Name: service_request_images_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.service_request_images_id_seq', 1, false);


--
-- Name: service_request_status_descriptions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.service_request_status_descriptions_id_seq', 1, false);


--
-- Name: service_requests_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.service_requests_id_seq', 1, false);


--
-- Name: services_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.services_id_seq', 1, false);


--
-- Name: settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.settings_id_seq', 1, true);


--
-- Name: skin_colors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.skin_colors_id_seq', 1, false);


--
-- Name: species_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.species_id_seq', 1, false);


--
-- Name: square_footage_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.square_footage_id_seq', 3, true);


--
-- Name: states_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.states_id_seq', 1, true);


--
-- Name: store_images_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.store_images_id_seq', 1, false);


--
-- Name: store_likes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.store_likes_id_seq', 1, false);


--
-- Name: store_managers_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.store_managers_types_id_seq', 1, false);


--
-- Name: store_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.store_type_id_seq', 1, false);


--
-- Name: stores_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.stores_id_seq', 1, false);


--
-- Name: stories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.stories_id_seq', 1, false);


--
-- Name: story_likes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.story_likes_id_seq', 1, false);


--
-- Name: story_mentions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.story_mentions_id_seq', 1, false);


--
-- Name: story_reports_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.story_reports_id_seq', 1, false);


--
-- Name: story_views_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.story_views_id_seq', 1, false);


--
-- Name: temp_order_products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_order_products_id_seq', 65, true);


--
-- Name: temp_orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_orders_id_seq', 56, true);


--
-- Name: temp_users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_users_id_seq', 25, true);


--
-- Name: type_of_property_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.type_of_property_id_seq', 4, true);


--
-- Name: user_address_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_address_id_seq', 19, true);


--
-- Name: user_favorites_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_favorites_id_seq', 1, false);


--
-- Name: user_follows_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_follows_id_seq', 1, false);


--
-- Name: user_locations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_locations_id_seq', 1, false);


--
-- Name: user_privileges_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_privileges_id_seq', 1, false);


--
-- Name: user_profile_view_insights_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_profile_view_insights_id_seq', 1, false);


--
-- Name: user_reports_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_reports_id_seq', 1, false);


--
-- Name: user_vehicle_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_vehicle_id_seq', 1, false);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 120, true);


--
-- Name: users_role_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_role_id_seq', 3, true);


--
-- Name: vendor_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_details_id_seq', 3, true);


--
-- Name: vendor_holiday_dates_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_holiday_dates_id_seq', 1, false);


--
-- Name: vendor_service_timings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_service_timings_id_seq', 1, false);


--
-- Name: videos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.videos_id_seq', 1, false);


--
-- Name: wallet_histories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.wallet_histories_id_seq', 1, false);


--
-- Name: wallet_payment_report_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.wallet_payment_report_id_seq', 1, false);


--
-- Name: websockets_statistics_entries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.websockets_statistics_entries_id_seq', 1, false);


--
-- Name: wholesale_order_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.wholesale_order_items_id_seq', 1, false);


--
-- Name: wholesale_orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.wholesale_orders_id_seq', 1, false);


--
-- PostgreSQL database dump complete
--

