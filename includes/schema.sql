-- Projects table
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `technologies` varchar(255) NOT NULL,
  `status` enum('completed','in-progress','planned') NOT NULL DEFAULT 'completed',
  `demo_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `projects` (`title`, `slug`, `excerpt`, `description`, `image`, `technologies`, `status`, `demo_url`, `github_url`, `featured`, `created_at`) VALUES
('Neon Grid CMS', 'neon-grid-cms', 'A futuristic content management system with cyberpunk styling', 'Full description of the Neon Grid CMS project including features like dark mode, neon themes, and AI integration.', 'neon-cms.jpg', 'PHP,MySQL,TailwindCSS,JavaScript', 'completed', 'https://demo.neongridcms.com', 'https://github.com/cyberdev/neon-grid-cms', 1, '2023-05-15 10:00:00'),
('CyberPunk E-Commerce', 'cyberpunk-ecommerce', 'Online store with augmented reality product previews', 'E-commerce platform with cyberpunk aesthetics and AR features for product visualization.', 'cyber-store.jpg', 'React,Node.js,Three.js,WebGL', 'completed', 'https://shop.cyberpunk.dev', 'https://github.com/cyberdev/cyberpunk-ecommerce', 1, '2023-03-22 14:30:00'),
('Glitch Social Network', 'glitch-social', 'Decentralized social media with glitch art features', 'A social network that embraces the glitch aesthetic with blockchain-based identity.', 'glitch-social.jpg', 'Laravel,Vue.js,Solidity,IPFS', 'in-progress', NULL, 'https://github.com/cyberdev/glitch-social', 1, '2023-07-10 09:15:00'),
('Neon City Dashboard', 'neon-city-dashboard', 'Data visualization dashboard for urban metrics', 'Interactive dashboard displaying city metrics with cyberpunk-inspired data visualization.', 'city-dashboard.jpg', 'D3.js,Python,Flask,TailwindCSS', 'completed', 'https://dashboard.neoncity.dev', 'https://github.com/cyberdev/neon-city-dashboard', 0, '2023-01-18 16:45:00'),
('Cyber Deck Terminal', 'cyber-deck-terminal', 'Browser-based terminal emulator with cyberpunk theme', 'A web-based terminal with hacking/minigames and cyberpunk styling.', 'cyber-terminal.jpg', 'JavaScript,HTML5,CSS3', 'completed', 'https://terminal.cyberpunk.dev', 'https://github.com/cyberdev/cyber-deck-terminal', 0, '2022-11-30 11:20:00'),
('Augmented Reality HUD', 'ar-hud', 'Wearable tech interface concept for augmented reality', 'Prototype for an AR heads-up display with cyberpunk visual design.', 'ar-hud.jpg', 'Unity,C#,ARKit,Android SDK', 'in-progress', NULL, 'https://github.com/cyberdev/ar-hud', 0, '2023-08-05 13:10:00'),
('Neon Noir Detective Game', 'neon-noir-game', 'Interactive fiction game set in a cyberpunk world', 'Text-based adventure game with RPG elements in a dystopian future setting.', 'noir-game.jpg', 'Twine,JavaScript,CSS', 'completed', 'https://game.neonnoir.dev', 'https://github.com/cyberdev/neon-noir-game', 0, '2023-02-14 15:30:00'),
('Crypto Visualizer', 'crypto-visualizer', 'Real-time cryptocurrency data with cyberpunk visuals', 'Track cryptocurrency markets with futuristic data visualization techniques.', 'crypto-viz.jpg', 'React,WebSockets,D3.js,Node.js', 'completed', 'https://crypto.cyberpunk.dev', 'https://github.com/cyberdev/crypto-visualizer', 0, '2022-12-08 10:50:00'),
('AI Art Generator', 'ai-art-generator', 'Generate cyberpunk artwork with machine learning', 'Web interface for generating cyberpunk-style art using Stable Diffusion.', 'ai-art.jpg', 'Python,Flask,React,TensorFlow', 'planned', NULL, NULL, 0, '2023-06-20 14:00:00'),
('Neon Light Controller', 'neon-light-controller', 'IoT system for smart neon lighting', 'Control RGB neon lights via web interface with preset cyberpunk themes.', 'neon-lights.jpg', 'ESP32,JavaScript,MQTT,WebSocket', 'in-progress', NULL, 'https://github.com/cyberdev/neon-light-controller', 0, '2023-04-17 12:25:00');

-- Testimonials table
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(255) NOT NULL,
  `client_title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `avatar` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `testimonials` (`client_name`, `client_title`, `content`, `rating`, `avatar`, `date`, `featured`, `created_at`) VALUES
('Morgan Stryker', 'CEO at NeonGrid', 'The CMS system developed was exactly what we needed for our cyber-themed content platform. The attention to detail in the UI is exceptional.', 5, 'morgan.jpg', '2023-06-15', 1, '2023-06-16 09:30:00'),
('Jade Nakamura', 'CTO at CyberCore', 'Working with this developer on our e-commerce platform was a game-changer. The AR features have increased our conversion rates by 40%.', 5, 'jade.jpg', '2023-04-22', 1, '2023-04-23 11:15:00'),
('Rex Colt', 'Lead Developer at Glitch Labs', 'The social network prototype exceeded our expectations. The glitch effects implementation is particularly impressive.', 4, 'rex.jpg', '2023-08-10', 1, '2023-08-11 14:20:00'),
('Lena Volkov', 'Product Manager at Urban Data', 'The city dashboard provides exactly the futuristic interface we wanted for our municipal data. Users love the neon aesthetic.', 5, 'lena.jpg', '2023-02-18', 0, '2023-02-19 10:45:00'),
('Takashi Mura', 'Game Director at Neon Dreams', 'The terminal emulator with hacking minigames was delivered on time and has become a key feature in our upcoming cyberpunk game.', 5, 'takashi.jpg', '2022-12-30', 0, '2022-12-31 16:30:00'),
('Samara Zhou', 'AR Developer at VisionTech', 'The AR HUD prototype shows incredible promise. The cyberpunk styling makes it stand out from other AR interfaces.', 4, 'samara.jpg', '2023-08-20', 0, '2023-08-21 13:10:00'),
('Max Slade', 'Creative Director at Noir Interactive', 'The text adventure game captures the cyber-noir atmosphere perfectly. The writing and interface work seamlessly together.', 5, 'max.jpg', '2023-03-14', 0, '2023-03-15 15:50:00'),
('Eliot Graves', 'Crypto Analyst at BlockChain Dynamics', 'Our traders love the crypto visualizer. The real-time data with cyberpunk visuals makes market analysis more intuitive.', 4, 'eliot.jpg', '2023-01-08', 0, '2023-01-09 11:25:00'),
('Nina Sokolov', 'AI Researcher at Future Arts', 'The AI art generator prototype shows great potential. Looking forward to collaborating on the full version.', 4, 'nina.jpg', '2023-07-20', 0, '2023-07-21 14:40:00'),
('Carlos Mendez', 'IoT Specialist at Smart Light Systems', 'The neon light controller works flawlessly and the cyberpunk themes are exactly what our clients wanted.', 5, 'carlos.jpg', '2023-05-17', 0, '2023-05-18 12:15:00');

-- Contact messages table
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `messages` (`name`, `email`, `subject`, `message`, `ip_address`, `created_at`) VALUES
('Alex Rider', 'alex@example.com', 'Project Inquiry', 'I\'m interested in your Neon Grid CMS for my cyberpunk blog. Can you share more details about customization options?', '192.168.1.100', '2023-09-01 10:30:00'),
('Jordan Chase', 'jordan@neoncorp.com', 'Collaboration Opportunity', 'We\'re developing a cyberpunk-themed game and would like to discuss potential collaboration on UI elements.', '203.113.45.67', '2023-09-02 14:45:00'),
('Case Winters', 'case@digitalfrontier.net', 'AR Development', 'Impressed by your AR HUD project. Looking for a developer with cyberpunk aesthetic sense for our new product.', '178.23.156.89', '2023-09-03 11:20:00'),
('Mira Chen', 'mira@techart.org', 'Speaking Engagement', 'Would you be interested in speaking about cyberpunk UI design at our upcoming conference?', '45.67.123.234', '2023-09-04 16:10:00'),
('Dex Harris', 'dex@glitchlab.io', 'Freelance Work', 'We have ongoing needs for developers with your cyberpunk design sensibility. Are you available for freelance?', '98.76.54.32', '2023-09-05 09:15:00'),
('Raven Kaur', 'raven@neonwave.tech', 'Job Opportunity', 'Our startup is looking for a lead developer with expertise in cyberpunk aesthetics. Would you be interested?', '123.45.67.89', '2023-09-06 13:30:00'),
('Kai Zhang', 'kai@cryptoviz.dev', 'Feature Request', 'Love your crypto visualizer! Would you consider adding more cyberpunk-themed chart types?', '67.89.123.45', '2023-09-07 15:45:00'),
('Zoe Mitchell', 'zoe@interactivefiction.com', 'Game Development', 'Interested in commissioning a cyberpunk text adventure similar to your Neon Noir game for our platform.', '34.56.78.90', '2023-09-08 10:20:00'),
('Ethan Slate', 'ethan@lightingdesign.net', 'Product Inquiry', 'Does your neon light controller work with the SmartLux LX-300 series of LED strips?', '90.12.34.56', '2023-09-09 14:35:00'),
('Lena Park', 'lena@digitalartgallery.com', 'Exhibition Proposal', 'We\'d like to feature your AI-generated cyberpunk art in our upcoming digital exhibition.', '78.90.12.34', '2023-09-10 11:50:00');

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_title` varchar(255) NOT NULL,
  `section_subtitle` varchar(255) NOT NULL,
  `intro_paragraph` text NOT NULL,
  `secondary_paragraph` text NOT NULL,
  `skills_title` varchar(255) NOT NULL,
  `tools_title` varchar(255) NOT NULL,
  `cta_button_text` varchar(255) NOT NULL,
  `avatar_image` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Main about us entry
INSERT INTO `about_us` (`section_title`, `section_subtitle`, `intro_paragraph`, `secondary_paragraph`, `skills_title`, `tools_title`, `cta_button_text`, `avatar_image`) VALUES
('About Me', 'The Cyber Developer', 'I\'m a full-stack developer with a passion for creating immersive digital experiences. With over 7 years in the industry, I\'ve worked on everything from small business websites to large-scale enterprise applications.', 'My approach combines technical expertise with creative vision, resulting in solutions that are not only functional but visually striking.', 'Skills', 'Tools', 'Full Bio', 'avatar.png');

CREATE TABLE `about_skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `about_id` int(11) NOT NULL,
  `skill_name` varchar(255) NOT NULL,
  `skill_icon` varchar(255) NOT NULL,
  `icon_color` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `about_id` (`about_id`),
  CONSTRAINT `about_skills_ibfk_1` FOREIGN KEY (`about_id`) REFERENCES `about_us` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- Skills
INSERT INTO `about_skills` (`about_id`, `skill_name`, `skill_icon`, `icon_color`) VALUES
(1, 'PHP & MySQL', 'fa-code', 'text-cyberpunk-pink'),
(1, 'JavaScript', 'fab fa-js', 'text-cyberpunk-yellow'),
(1, 'Laravel', 'fab fa-laravel', 'text-cyberpunk-pink'),
(1, 'React', 'fab fa-react', 'text-cyberpunk-blue');

CREATE TABLE `about_tools` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `about_id` int(11) NOT NULL,
  `tool_name` varchar(255) NOT NULL,
  `tool_icon` varchar(255) NOT NULL,
  `icon_color` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `about_id` (`about_id`),
  CONSTRAINT `about_tools_ibfk_1` FOREIGN KEY (`about_id`) REFERENCES `about_us` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tools
INSERT INTO `about_tools` (`about_id`, `tool_name`, `tool_icon`, `icon_color`) VALUES
(1, 'VS Code', 'fas fa-terminal', 'text-cyberpunk-purple'),
(1, 'Git', 'fab fa-git-alt', 'text-cyberpunk-pink'),
(1, 'Docker', 'fas fa-server', 'text-cyberpunk-blue'),
(1, 'AWS', 'fas fa-cloud', 'text-cyberpunk-yellow');

CREATE TABLE `about_experience` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `about_id` int(11) NOT NULL,
  `position` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `period` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) NOT NULL,
  `icon_color` varchar(50) NOT NULL,
  `border_color` varchar(50) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `about_id` (`about_id`),
  CONSTRAINT `about_experience_ibfk_1` FOREIGN KEY (`about_id`) REFERENCES `about_us` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- Experience timeline
INSERT INTO `about_experience` (`about_id`, `position`, `company`, `period`, `description`, `icon`, `icon_color`, `border_color`, `display_order`) VALUES
(1, 'Senior Developer', 'NeonTech Solutions', '2021-Present', 'Leading a team of developers to build cutting-edge web applications for clients in the tech and entertainment industries.', 'fas fa-briefcase', 'text-cyberpunk-pink', 'border-cyberpunk-pink', 1),
(1, 'Web Developer', 'CyberCore Systems', '2018-2021', 'Developed and maintained web applications with PHP, JavaScript, and various frameworks.', 'fas fa-laptop-code', 'text-cyberpunk-blue', 'border-cyberpunk-blue', 2),
(1, 'Computer Science Degree', 'Tech University', '2014-2018', 'Specialized in web technologies and software engineering with a focus on user experience.', 'fas fa-graduation-cap', 'text-cyberpunk-yellow', 'border-cyberpunk-yellow', 3);