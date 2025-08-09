<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<main class="min-h-screen bg-cyberpunk-darker text-white">
    <!-- Hero Section -->
    <?php require_once 'src/contents/hero.php'; ?>
    <!-- About Section -->
    <?php require_once 'src/contents/about.php'; ?>

    <!-- Tape Section -->
    <?php require_once 'src/contents/tape-section.php'; ?>

    <!-- Projects Section -->
    <?php require_once 'src/contents/projects.php'; ?>

    <!-- Testimonials Section -->
    <?php require_once 'src/contents/testimonials.php'; ?>

    <!-- Contact Section -->
    <?php require_once 'src/contents/contact.php'; ?>

</main>

<?php
require_once 'includes/footer.php';
?>