-- Device and IP Tracking Module Database Tables
-- Run this SQL file to create the necessary tables

-- Table for tracking devices
CREATE TABLE IF NOT EXISTS `device_tracking` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `device_fingerprint` varchar(255) NOT NULL,
  `device_name` varchar(255) DEFAULT NULL,
  `device_type` varchar(50) DEFAULT NULL,
  `operating_system` varchar(100) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `browser_version` varchar(50) DEFAULT NULL,
  `public_ip` varchar(45) DEFAULT NULL,
  `local_ip` varchar(45) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_trusted` tinyint(1) DEFAULT 0,
  `is_blocked` tinyint(1) DEFAULT 0,
  `first_seen` datetime NOT NULL,
  `last_activity` datetime NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','disconnected') DEFAULT 'active',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `device_fingerprint` (`device_fingerprint`),
  KEY `public_ip` (`public_ip`),
  KEY `session_id` (`session_id`),
  KEY `last_activity` (`last_activity`),
  CONSTRAINT `FK_device_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for login activities
CREATE TABLE IF NOT EXISTS `login_activities` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `device_id` int(11) unsigned DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login_status` enum('success','failed') NOT NULL,
  `failure_reason` varchar(255) DEFAULT NULL,
  `session_duration` int(11) DEFAULT NULL COMMENT 'Duration in seconds',
  `login_time` datetime NOT NULL,
  `logout_time` datetime DEFAULT NULL,
  `user_agent` text,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `device_id` (`device_id`),
  KEY `ip_address` (`ip_address`),
  KEY `login_time` (`login_time`),
  KEY `login_status` (`login_status`),
  CONSTRAINT `FK_login_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_login_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for blocked devices and IPs
CREATE TABLE IF NOT EXISTS `blocked_devices` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` int(11) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `block_type` enum('device','ip','both') NOT NULL,
  `reason` text,
  `blocked_by` int(11) unsigned DEFAULT NULL,
  `blocked_at` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `device_id` (`device_id`),
  KEY `ip_address` (`ip_address`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `FK_blocked_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_blocked_by_user` FOREIGN KEY (`blocked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for device alerts
CREATE TABLE IF NOT EXISTS `device_alerts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `alert_type` enum('unrecognized_device','unrecognized_ip','multiple_failed_logins','suspicious_activity','device_blocked','ip_blocked') NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `device_id` int(11) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `message` text NOT NULL,
  `severity` enum('low','medium','high','critical') DEFAULT 'medium',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `device_id` (`device_id`),
  KEY `alert_type` (`alert_type`),
  KEY `is_read` (`is_read`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `FK_alert_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_alert_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for active sessions
CREATE TABLE IF NOT EXISTS `active_sessions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `device_id` int(11) unsigned DEFAULT NULL,
  `session_id` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `login_time` datetime NOT NULL,
  `last_activity` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_id` (`session_id`),
  KEY `user_id` (`user_id`),
  KEY `device_id` (`device_id`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `FK_session_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_session_device` FOREIGN KEY (`device_id`) REFERENCES `device_tracking` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
