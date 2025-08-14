-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2025 at 01:31 PM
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
-- Database: `ecolocate`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(5, 'test1', 'ewfs@cvsu.edu.ph', '$2y$10$2EMZY4/Zi1sYcgKK9YnqTOG.1gDkla.y/y3x./go99UwFWke6pZY.', '2025-08-04 13:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `trees`
--

CREATE TABLE `trees` (
  `id` int(11) NOT NULL,
  `common_name` varchar(100) DEFAULT NULL,
  `scientific_name` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `native_to_ph` tinyint(1) DEFAULT 0,
  `conservation_status` varchar(100) DEFAULT NULL,
  `flowering_season` varchar(255) DEFAULT NULL,
  `ecological_role` text DEFAULT NULL,
  `local_uses` text DEFAULT NULL,
  `environmental_impact` text DEFAULT NULL,
  `propagation_tips` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trees`
--

INSERT INTO `trees` (`id`, `common_name`, `scientific_name`, `image_path`, `native_to_ph`, `conservation_status`, `flowering_season`, `ecological_role`, `local_uses`, `environmental_impact`, `propagation_tips`) VALUES
(1, 'Balete', 'Ficus benjamina', 'images/balete.jpeg', 1, 'Least Concern', 'Year-round (especially rainy season)', 'Ficus provides food for birds and bats', 'Ornamental, spiritual/cultural significance', 'Can be invasive due to aggressive roots', 'Propagate via cuttings or seeds'),
(2, 'Mango', 'Mangifera indica', 'images/mango.jpg', 1, 'Not Threatened', 'Flower: Dec–Mar; Fruit: Apr–Jun', 'Food source for wildlife', 'Fruit, shade tree, timber', 'Fallen fruits can attract pests', 'Graft or grow from seed'),
(3, 'Lanzones', 'Lansium domesticum', 'images/lanzones.jpg', 1, 'Not Threatened', 'Flower: Apr–Jun; Fruit: Aug–Nov', 'Provides cover and fruits for insects and animals', 'Fruit consumption', 'Needs humid, shaded environments', 'Propagate via seeds or grafting'),
(4, 'Cacao', 'Theobroma cacao', 'images/cacao.jpeg', 1, 'Not Threatened', 'Flower: Year-round; Peak: May–Nov', 'Pollinator attraction (midges)', 'Chocolate production', 'Sensitive to climate changes', 'Grafting preferred; also from seed'),
(5, 'Tibig', 'Ficus nota', 'images/tibig.jpg', 1, 'Least Concern', 'Year-round', 'Fruit for birds and bats', 'Traditional medicine', 'Quick-growing, stabilizes soil', 'Grow from seed or cuttings'),
(6, 'Molave', 'Vitex parviflora', 'images/molave.jpeg', 1, 'Near Threatened', 'Flower: Feb–May', 'Supports insect pollinators', 'Hardwood timber', 'Drought-tolerant, slow-growing', 'Seed propagation'),
(7, 'Banana', 'Musa acuminata', 'images/banana.jpg', 1, 'Not Threatened', 'Year-round', 'Fruit for animals and humans', 'Fruit, leaves for cooking', 'High water demand', 'Rhizome division'),
(8, 'Malapapaya', 'Polyscias nodos', 'images/malapapaya.jpg', 1, 'Least Concern', 'Year-round', 'Cover and shade for small fauna', 'Ornamental and shade', 'Helps in erosion control', 'Seed or cutting'),
(9, 'Durian', 'Durio zibethinus', 'images/durian.jpg', 1, 'Not Threatened', 'Flower: Mar–Jun; Fruit: May–Aug', 'Pollinator and fruit bat attraction', 'Fruit (commercial value)', 'Heavy fruit drop risk', 'Seed or grafting'),
(10, 'Coconut', 'Cocos nucifera', 'images/coconut.jpeg', 1, 'Not Threatened', 'Year-round', 'Habitat and food for crabs, insects', 'Culinary, coir, oil, lumber', 'Can withstand typhoons, saltwater', 'Grow from mature nuts'),
(11, 'Coffee', 'Coffea arabica', 'images/coffee.jpg', 1, 'Not Threatened', 'Flower: Feb–Apr; Fruit: Oct–Dec', 'Pollinator plant', 'Beverage, local income source', 'Requires cool, shaded areas', 'Seed or grafting'),
(12, 'Narra', 'Pterocarpus indicus', 'images/narra.png', 1, 'Vulnerable', 'Flower: Feb–May', 'Nitrogen-fixing, shade provider', 'Timber, national tree', 'Valuable for reforestation', 'Grow from seed'),
(13, 'Lychee', 'Litchi chinensis', 'images/lychee.jpg', 1, 'Not Threatened', 'Flower: Feb–Mar; Fruit: May–Jun', 'Insect pollinators', 'Fruit', 'Sensitive to climate change', 'Air-layering or grafting'),
(14, 'Soursop', 'Annona muricata', 'images/soursop.jpeg', 1, 'Not Threatened', 'Flower: Year-round', 'Pollinators and frugivores', 'Fruit and medicinal uses', 'Adaptable to many soils', 'Seed or cuttings'),
(15, 'Black Pepper', 'Piper nigrum', 'images/bpepper.jpeg', 0, 'Not Threatened', 'Flower: May–Aug', 'Climber support for trees', 'Spice production', 'Requires support plants', 'Cuttings'),
(16, 'Mangosteen', 'Garcinia mangostana', 'images/mangosteen.jpeg', 1, 'Not Threatened', 'Flower: May–Aug; Fruit: Aug–Oct', 'Low ecological disturbance', 'Fruit', 'Slow-growing, needs humidity', 'Seed or grafting'),
(17, 'Rambutan', 'Nephelium lappaceum', 'images/rambutan.jpg', 1, 'Not Threatened', 'Flower: Mar–May; Fruit: Jun–Aug', 'Birds and bats feed on fruits', 'Fruit', 'Needs warm, wet climate', 'Grafting or seeds'),
(18, 'Santol', 'Sandoricum koetjape', 'images/santol.jpg', 1, 'Least Concern', 'Flower: Feb–Mar; Fruit: May–Jul', 'Fruit for animals', 'Fruit, hardwood', 'Deep-rooted, good for soil', 'Seed propagation'),
(19, 'Jackfruit', 'Artocarpus heterophyllus', 'images/jackfruit.jpg', 1, 'Not Threatened', 'Flower: Jan–Mar; Fruit: Mar–Jun', 'Supports wildlife with large fruit', 'Fruit, timber', 'Large tree footprint', 'Seed or graft'),
(20, 'Chestnut (Money Tree)', 'Pachira aquatica', 'images/chesnut.jpeg', 1, 'At Risk', 'Flower: Spring–Summer', 'Moderate habitat role', 'Ornamental, indoor plant', 'Air purifier, symbolic use', 'Cuttings or seeds'),
(21, 'Macapuno', 'Cocos nucifera', 'images/macapuno.jpeg', 1, 'Not Threatened', 'Year-round', 'Same as coconut', 'Specialty coconut product', 'Sensitive to pest/disease', 'Tissue culture or seed'),
(22, 'Bunga de Jolo', 'Areca catechu', 'images/bunga.jpeg', 1, 'Not Threatened', 'Year-round', 'Ornamental and light shade', 'Betel nut (chewing)', 'Can alter soil pH', 'Seed propagation'),
(23, 'Passion Fruit', 'Passiflora edulis', 'images/passionfruit.jpg', 0, 'Not Threatened', 'Flower: Year-round', 'Pollinator attractor', 'Fruit and juice', 'Requires trellising', 'Seeds or cuttings'),
(24, 'Dragon Fruit', 'Hylocereus undatus', 'images/dragonfruit.jpeg', 0, 'Not Threatened', 'Flower: May–Oct; Fruit: Jun–Dec', 'Pollinators (bats, moths)', 'Fruit', 'Cactus-like, low water need', 'Stem cuttings'),
(25, 'Rain Tree (Acacia)', 'Acacia auriculiformis', 'images/acacia.jpg', 0, 'Not Threatened', 'Flower: Feb–May', 'Shade, nitrogen-fixing', 'Shade, ornamental', 'Can crowd out native species', 'Seed (soak before planting)'),
(26, 'Lipote', 'Syzygium polycephaloides', 'images/lipote.jpeg', 0, 'Vulnerable', 'Flower: Apr–Jun; Fruit: Jun–Jul', 'Food for birds', 'Fruit, traditional medicine', 'Rare and underused species', 'Seed propagation'),
(27, 'Anabiong', 'Vitex negundo', 'images/anabiong.JPG', 1, 'Least Concern', 'Flower: Year-round', 'Pioneer species, fast-grower', 'Reforestation, erosion control', 'Helps improve degraded lands', 'Seeds'),
(28, 'Banaba', 'Lagerstroemia speciosa', 'images/banaba.JPG', 1, 'Not Threatened', 'Flower: Apr–Jun; Fruit: Jul–Sep', 'Pollinators and shade', 'Medicinal tea, ornamental', 'Good for urban planting', 'Seed or cuttings'),
(29, 'Royal Palm', 'Roystonea regia', 'images/royal palm.jpeg', 0, 'Least Concern', 'Year-round', 'Urban aesthetics', 'Ornamental', 'Minimal shade, wind-resistant', 'Seed'),
(31, 'Kamagong', 'Diospyros blancoi', 'images/kamagong.jpg', 1, 'Critically Endangered', 'Flower: Apr–Jun; Fruit: Jul–Sep', 'Provides dense shade', 'Fruit (mabolo), hardwood', 'Slow-growing, endangered', 'Seeds (rare), grafting');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `trees`
--
ALTER TABLE `trees`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trees`
--
ALTER TABLE `trees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
