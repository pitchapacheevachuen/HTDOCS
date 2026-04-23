<?php
require_once 'db.php';

try {
    // Create tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS `program_info` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `section` VARCHAR(50) NOT NULL,
        `title` VARCHAR(255) NOT NULL,
        `content` TEXT NOT NULL
    ) ENGINE=InnoDB;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `testimonials` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `role` VARCHAR(100) NOT NULL,
        `quote` TEXT NOT NULL,
        `image` VARCHAR(255) DEFAULT NULL
    ) ENGINE=InnoDB;");

    // Insert demo content if tables are empty
    $check = $pdo->query("SELECT COUNT(*) FROM `program_info`")->fetchColumn();
    if ($check == 0) {
        $stmt = $pdo->prepare("INSERT INTO `program_info` (`section`, `title`, `content`) VALUES (?, ?, ?)");
        $stmt->execute(['hero', 'Master the Art of Information', 'Our Bachelor of Arts in Information Studies bridges the gap between digital technology and human values, preparing you for the leadership roles of tomorrow.']);
        $stmt->execute(['about', 'What is Information Studies?', 'It is the study of how people communicate with and through information systems, focused on ethics, user experience, and data-driven insights.']);
        $stmt->execute(['stats', 'Global Reach', '95% employment rate with graduates working at top tech and cultural institutions.']);
    }

    $checkTes = $pdo->query("SELECT COUNT(*) FROM `testimonials`")->fetchColumn();
    if ($checkTes == 0) {
        $stmtTes = $pdo->prepare("INSERT INTO `testimonials` (`name`, `role`, `quote`) VALUES (?, ?, ?)");
        $stmtTes->execute(['Sarah Johnson', 'UX Researcher @ Google', 'The program gave me the perfect mix of technical skills and social understanding to excel in the industry.']);
        $stmtTes->execute(['Michael Chen', 'Data Analyst @ Spotify', 'I learned how to turn complex data into meaningful stories that drive decision making.']);
    }

    echo "<h1>Database Setup Successful!</h1>";
    echo "<p>The 'infostudies_db' has been initialized with demo content.</p>";
    echo "<a href='index.php'>Go to Homepage</a>";

} catch (PDOException $e) {
    die("Setup Error: " . $e->getMessage());
}
?>
