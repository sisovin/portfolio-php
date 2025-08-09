<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME; ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        cyberpunk: {
                            pink: '#ff2a6d',
                            blue: '#05d9e8',
                            purple: '#d300c5',
                            yellow: '#f9f002',
                            dark: '#0d0221',
                            darker: '#070113',
                        }
                    },
                    animation: {
                        'neon-pulse': 'neonPulse 2s infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glitch': 'glitch 2s linear infinite',
                    },
                    keyframes: {
                        neonPulse: {
                            '0%, 100%': {
                                opacity: 1
                            },
                            '50%': {
                                opacity: 0.5
                            }
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            }
                        },
                        glitch: {
                            '0%': {
                                transform: 'translate(0)'
                            },
                            '20%': {
                                transform: 'translate(-5px, 5px)'
                            },
                            '40%': {
                                transform: 'translate(-5px, -5px)'
                            },
                            '60%': {
                                transform: 'translate(5px, 5px)'
                            },
                            '80%': {
                                transform: 'translate(5px, -5px)'
                            },
                            '100%': {
                                transform: 'translate(0)'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link href="<?php echo ASSETS_URL; ?>/css/styles.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Framer Motion -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <!-- Move this script tag just before the closing </body> tag or ensure DOMContentLoaded is used in gsap-animations.js -->
    <!-- <script src="<?php echo ASSETS_URL; ?>/js/gsap-animations.js"></script> -->
    <!-- Framer Motion -->
    <script src="https://unpkg.com/framer-motion@10.16.4/dist/framer-motion.js"></script>
</head>

<body class="bg-cyberpunk-dark text-gray-200 font-mono">
    <!-- Glitch effect overlay -->
    <div id="glitch-overlay" class="fixed inset-0 pointer-events-none opacity-0"></div>

    <header class="border-b border-cyberpunk-blue/20 backdrop-blur-md fixed w-full z-50">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-cyberpunk-pink hover:text-cyberpunk-yellow transition-colors duration-300">
                    <span class="text-cyberpunk-blue">&lt;</span>
                    <?php echo SITE_NAME; ?>
                    <span class="text-cyberpunk-blue">/&gt;</span>
                </a>

                <div class="hidden md:flex space-x-8">
                    <a href="index.php" class="hover:text-cyberpunk-blue transition-colors duration-300">Home</a>
                    <a href="/portfolio-php/src/pages/projects.php" class="hover:text-cyberpunk-blue transition-colors duration-300">Projects</a>
                    <a href="/portfolio-php/src/pages/about.php" class="hover:text-cyberpunk-blue transition-colors duration-300">About</a>
                    <a href="/portfolio-php/src/pages/testimonials.php" class="hover:text-cyberpunk-blue transition-colors duration-300">Testimonials</a>
                    <a href="/portfolio-php/src/pages/contact.php" class="hover:text-cyberpunk-blue transition-colors duration-300">Contact</a>
                </div>

                <button id="mobile-menu-button" class="md:hidden text-cyberpunk-blue focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile menu -->
            <div id="mobile-menu" class="md:hidden hidden mt-4 space-y-4 pb-4">
                <a href="index.php" class="block hover:text-cyberpunk-blue transition-colors duration-300">Home</a>
                <a href="/portfolio-php/src/pages/projects.php" class="block hover:text-cyberpunk-blue transition-colors duration-300">Projects</a>
                <a href="/portfolio-php/src/pages/about.php" class="block hover:text-cyberpunk-blue transition-colors duration-300">About</a>
                <a href="/portfolio-php/src/pages/testimonials.php" class="block hover:text-cyberpunk-blue transition-colors duration-300">Testimonials</a>
                <a href="/portfolio-php/src/pages/contact.php" class="block hover:text-cyberpunk-blue transition-colors duration-300">Contact</a>
            </div>
        </nav>
    </header>

    <main class="pt-24">