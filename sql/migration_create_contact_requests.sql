-- Migration: Create contact_requests table for contact form messages
-- Run this SQL in phpMyAdmin or MySQL CLI on webimmo DB

-- Drop table if exists (for dev)
DROP TABLE IF EXISTS `contact_requests`;

-- Create new table matching contact form
CREATE TABLE `contact_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NULL DEFAULT NULL,
  `agent_id` int(10) UNSIGNED NULL DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('new','read','replied') DEFAULT 'new',
  PRIMARY KEY (`id`),
  KEY `idx_agent` (`agent_id`),
  KEY `idx_property` (`property_id`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `fk_contact_requests_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_contact_requests_agent` FOREIGN KEY (`agent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data for testing (optional)
-- INSERT INTO `contact_requests` (`property_id`, `agent_id`, `lastname`, `firstname`, `email`, `phone`, `message`) VALUES (1, 1, 'Dupont', 'Jean', 'jean@example.com', '0123456789', 'Intérêt pour la propriété.');
