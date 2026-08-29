CREATE TABLE `cities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL
);

INSERT INTO `cities` (`id`, `name`) VALUES
  (1, 'Delhi'),
  (2, 'Mumbai'),
  (3, 'Bangalore'),
  (4, 'Hyderabad');

CREATE TABLE `properties` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `city_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `gender` ENUM('male', 'female', 'unisex') NOT NULL DEFAULT 'unisex',
  `rent` INT NOT NULL,
  `rating_clean` DECIMAL(2,1) DEFAULT NULL,
  `rating_food` DECIMAL(2,1) DEFAULT NULL,
  `rating_safety` DECIMAL(2,1) DEFAULT NULL,
  FOREIGN KEY (`city_id`) REFERENCES `cities`(`id`)
);

INSERT INTO
  `properties`
    (`id`, `city_id`, `name`, `address`, `description`, `gender`, `rent`, `rating_clean`, `rating_food`, `rating_safety`)
  VALUES
    (1, 1, 'Saxena\'s Paying Guest', 'H.No. 3958 Kaseru Walan, Pahar Ganj, New Delhi, Delhi 110055', 'Furnished studio apartment - share it with close friends! Located in posh area of Bijwasan in Delhi.', 'male', 5000, 4.3, 3.4, 4.8),
    (2, 1, 'Navrang PG Home', '644-C, Mohalla Baoli 6 Tooti Chowk, Paharganj, New Delhi, Delhi 110055', 'Comfortable PG accommodation in Delhi with essential facilities.', 'unisex', 6000, 2.9, 3.4, 3.8),
    (3, 2, 'Navkar Paying Guest', '44, Juhu Scheme, Juhu, Mumbai, Maharashtra 400058', 'Comfortable accommodation in Mumbai.', 'female', 9500, 3.9, 3.8, 4.9),
    (4, 2, 'PG for Girls Borivali West', 'Plot no.258/D4, Gorai no.2, Borivali West, Mumbai, Maharashtra 400092', 'Comfortable PG accommodation for girls.', 'female', 8000, 4.2, 4.1, 4.5),
    (5, 2, 'Ganpati Paying Guest', 'Police Beat, Sainath Complex, Besides SV Rd, Daulat Nagar, Borivali East, Mumbai - 400066', 'Comfortable PG accommodation with essential facilities.', 'male', 8500, 4.2, 3.9, 4.6);

CREATE TABLE `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `user_name` VARCHAR(100) NOT NULL,
  `content` TEXT,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`)
);

INSERT INTO
  `testimonials`
    (`id`, `property_id`, `user_name`, `content`)
  VALUES
    (1, 1, 'Ashutosh Gowariker', 'You just have to arrive at the place, it is fully furnished and stocked with basic amenities.'),
    (2, 1, 'Karan Johar', 'Comfortable place with good facilities.'),
    (3, 2, 'Zoya Akhtar', 'A nice place to stay with essential amenities.'),
    (4, 2, 'Farhan Akhtar', 'Good accommodation and welcoming environment.'),
    (5, 2, 'Anurag Kashyap', 'The facilities are useful and convenient.'),
    (6, 3, 'Mira Nair', 'Comfortable property with good amenities.'),
    (7, 3, 'Meghna Gulzar', 'A pleasant place for students to stay.'),
    (8, 4, 'Farah Khan', 'Good PG accommodation with essential facilities.'),
    (9, 5, 'Rajkumar Hirani', 'Comfortable rooms and useful services.'),
    (10, 5, 'Sanjay Leela Bhansali', 'A good place with the necessary amenities.');

CREATE TABLE `interested_users_properties` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`)
);

CREATE TABLE `amenities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `type` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(50) NOT NULL
);

INSERT INTO
  `amenities`
    (`id`, `name`, `type`, `icon`)
  VALUES
    (1, 'Wifi', 'Common Area', 'wifi'),
    (2, 'Power Backup', 'Building', 'powerbackup'),
    (3, 'Fire Extinguisher', 'Building', 'fireext'),
    (4, 'TV', 'Common Area', 'tv'),
    (5, 'Bed with Mattress', 'Bedroom', 'bed'),
    (6, 'Parking', 'Building', 'parking'),
    (7, 'Water Purifier', 'Common Area', 'rowater'),
    (8, 'Dining', 'Common Area', 'dining'),
    (9, 'Air Conditioner', 'Bedroom', 'ac'),
    (10, 'Washing Machine', 'Common Area', 'washingmachine'),
    (11, 'Lift', 'Building', 'lift'),
    (12, 'CCTV', 'Building', 'cctv'),
    (13, 'Geyser', 'Washroom', 'geyser');

CREATE TABLE `properties_amenities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `amenity_id` INT NOT NULL,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`),
  FOREIGN KEY (`amenity_id`) REFERENCES `amenities`(`id`)
);

INSERT INTO
  `properties_amenities`
    (`id`, `property_id`, `amenity_id`)
  VALUES
    (1, 1, 1), (2, 1, 2), (3, 1, 4), (4, 1, 5), (5, 1, 7), (6, 1, 8), (7, 1, 9), (8, 1, 10), (9, 1, 11), (10, 1, 13),
    (11, 2, 1), (12, 2, 2), (13, 2, 3), (14, 2, 4), (15, 2, 5), (16, 2, 7), (17, 2, 8), (18, 2, 9), (19, 2, 10), (20, 2, 11), (21, 2, 13),
    (22, 3, 1), (23, 3, 2), (24, 3, 3), (25, 3, 4), (26, 3, 5), (27, 3, 7), (28, 3, 8), (29, 3, 10), (30, 3, 11), (31, 3, 12), (32, 3, 13),
    (33, 4, 1), (34, 4, 3), (35, 4, 4), (36, 4, 5), (37, 4, 7), (38, 4, 8), (39, 4, 10), (40, 4, 11), (41, 4, 12), (42, 4, 13),
    (43, 5, 1), (44, 5, 3), (45, 5, 4), (46, 5, 5), (47, 5, 7), (48, 5, 8), (49, 5, 10), (50, 5, 11), (51, 5, 12), (52, 5, 13);