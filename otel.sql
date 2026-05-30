-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Anamakine: localhost
-- Üretim Zamanı: 14 May 2025, 11:30:33
-- Sunucu sürümü: 5.6.13
-- PHP Sürümü: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Veritabanı: `otel`
--
CREATE DATABASE IF NOT EXISTS `otel` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `otel`;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE IF NOT EXISTS `kullanicilar` (
  `id` int(11) NOT NULL,
  `kullanici` varchar(50) CHARACTER SET latin1 NOT NULL,
  `sifre` varchar(50) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_turkish_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `kullanici`, `sifre`) VALUES
(1, 'admin', '1234');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `odalar`
--

CREATE TABLE IF NOT EXISTS `odalar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `odano` int(11) NOT NULL,
  `yatak_sayi` int(11) NOT NULL,
  `isim` varchar(255) CHARACTER SET utf8 COLLATE utf8_turkish_ci NOT NULL,
  `tarih` datetime DEFAULT CURRENT_TIMESTAMP,
  `son_tarih` date NOT NULL,
  `resim` varchar(255) CHARACTER SET utf8 COLLATE utf8_turkish_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf16 COLLATE=utf16_turkish_ci AUTO_INCREMENT=19 ;

--
-- Tablo döküm verisi `odalar`
--

INSERT INTO `odalar` (`id`, `odano`, `yatak_sayi`, `isim`, `tarih`, `son_tarih`, `resim`) VALUES
(16, 213, 1, 'Zeyd Havvas', '2025-05-14 13:18:29', '2025-05-10', 'resimler/images.jpg'),
(17, 32, 2, 'Muhammed Celik', '2025-05-14 13:18:53', '2025-06-07', 'resimler/Japanese_youth_hostel_room.jpg'),
(18, 433, 1, 'Ahmed Demir', '2025-05-14 13:19:16', '2025-05-02', 'resimler/kucuk-oda-dekorasyonu-nasil-yapilir-2.jpg');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
