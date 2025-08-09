<?php
$pageTitle = "Cyberpunk Developer Portfolio";
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="container mx-auto px-6 py-12 md:py-24 relative overflow-hidden">
    <!-- Animated grid background -->
    <div class="absolute inset-0 overflow-hidden opacity-10">
        <div class="grid grid-cols-12 grid-rows-12 h-full w-full">
            <?php for ($i = 0; $i < 144; $i++): ?>
                <div class="border border-cyberpunk-blue/10"></div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Neon corner accents -->
    <div class="absolute top-0 left-0 w-32 h-32 border-t-2 border-l-2 border-cyberpunk-pink opacity-70"></div>
    <div class="absolute bottom-0 right-0 w-32 h-32 border-b-2 border-r-2 border-cyberpunk-blue opacity-70"></div>

    <div class="relative z-10 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mb-12 md:mb-0">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                <span class="text-cyberpunk-pink">Hi,</span> I'm
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyberpunk-blue to-cyberpunk-purple">Alex</span>
            </h1>
            <h2 class="text-2xl md:text-3xl mb-6 text-cyberpunk-yellow">Full-Stack Cyber Developer</h2>
            <p class="text-lg mb-8 leading-relaxed">
                Building digital experiences in the neon-lit corners of the web.
                Specializing in PHP, JavaScript, and bleeding-edge web technologies.
            </p>
            <div class="flex space-x-4">
                <a href="#projects" class="px-6 py-3 bg-cyberpunk-pink text-cyberpunk-dark font-bold hover:bg-cyberpunk-purple transition-colors duration-300">
                    View My Work
                </a>
                <a href="#contact" class="px-6 py-3 border-2 border-cyberpunk-blue text-cyberpunk-blue font-bold hover:bg-cyberpunk-blue/10 transition-colors duration-300">
                    Contact Me
                </a>
            </div>
        </div>

        <div class="md:w-1/2 flex justify-center">
            <div class="relative w-64 h-64 md:w-80 md:h-80">
                <!-- Avatar with neon glow -->
                <div class="absolute inset-0 rounded-full bg-cyberpunk-blue/20 blur-xl"></div>
                <img src="<?php echo ASSETS_URL; ?>/images/avatar.png" alt="Developer Avatar"
                    class="relative z-10 w-full h-full object-cover rounded-full border-4 border-cyberpunk-blue animation-neon-pulse">

                <!-- Floating tech icons around avatar -->
                <div class="absolute -top-8 -left-8 w-16 h-16 bg-cyberpunk-dark rounded-full border-2 border-cyberpunk-purple flex items-center justify-center animation-float">
                    <i class="fab fa-php text-3xl text-cyberpunk-purple"></i>
                </div>
                <div class="absolute -top-8 -right-8 w-16 h-16 bg-cyberpunk-dark rounded-full border-2 border-cyberpunk-blue flex items-center justify-center animation-float" style="animation-delay: 1s;">
                    <i class="fab fa-js text-3xl text-cyberpunk-blue"></i>
                </div>
                <div class="absolute -bottom-8 -left-8 w-16 h-16 bg-cyberpunk-dark rounded-full border-2 border-cyberpunk-pink flex items-center justify-center animation-float" style="animation-delay: 2s;">
                    <i class="fab fa-laravel text-3xl text-cyberpunk-pink"></i>
                </div>
                <div class="absolute -bottom-8 -right-8 w-16 h-16 bg-cyberpunk-dark rounded-full border-2 border-cyberpunk-yellow flex items-center justify-center animation-float" style="animation-delay: 3s;">
                    <i class="fab fa-react text-3xl text-cyberpunk-yellow"></i>
                </div>
            </div>
        </div>
    </div>
</section>