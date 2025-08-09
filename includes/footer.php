        </main>

        <footer class="bg-cyberpunk-darker border-t border-cyberpunk-blue/20 py-12">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-cyberpunk-pink mb-4">CyberDev</h3>
                        <p class="text-gray-400">
                            Building digital experiences in the neon-lit corners of the web.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-bold text-cyberpunk-blue mb-4">Quick Links</h4>
                        <ul class="space-y-2">
                            <li><a href="index.php" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">Home</a></li>
                            <li><a href="projects.php" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">Projects</a></li>
                            <li><a href="about.php" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">About</a></li>
                            <li><a href="#contact" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">Contact</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-cyberpunk-blue mb-4">Technologies</h4>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">PHP</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">JavaScript</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">Tailwind CSS</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-cyberpunk-pink transition-colors duration-300">MySQL</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-cyberpunk-blue mb-4">Connect</h4>
                        <div class="flex space-x-4 mb-4">
                            <a href="#" class="w-10 h-10 rounded-full bg-cyberpunk-dark border border-cyberpunk-blue/30 flex items-center justify-center text-cyberpunk-blue hover:bg-cyberpunk-blue/10 hover:text-cyberpunk-pink transition-colors duration-300">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-cyberpunk-dark border border-cyberpunk-blue/30 flex items-center justify-center text-cyberpunk-blue hover:bg-cyberpunk-blue/10 hover:text-cyberpunk-pink transition-colors duration-300">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-cyberpunk-dark border border-cyberpunk-blue/30 flex items-center justify-center text-cyberpunk-blue hover:bg-cyberpunk-blue/10 hover:text-cyberpunk-pink transition-colors duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-cyberpunk-dark border border-cyberpunk-blue/30 flex items-center justify-center text-cyberpunk-blue hover:bg-cyberpunk-blue/10 hover:text-cyberpunk-pink transition-colors duration-300">
                                <i class="fab fa-codepen"></i>
                            </a>
                        </div>
                        <p class="text-sm text-gray-500">
                            Email: <a href="mailto:contact@cyberdev.com" class="text-cyberpunk-blue hover:text-cyberpunk-pink transition-colors duration-300">contact@cyberdev.com</a>
                        </p>
                    </div>
                </div>

                <div class="border-t border-cyberpunk-blue/10 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-500 text-sm mb-4 md:mb-0">
                        &copy; <?php echo date('Y'); ?> CyberDev. All rights reserved.
                    </p>

                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-500 hover:text-cyberpunk-pink transition-colors duration-300 text-sm">Privacy Policy</a>
                        <a href="#" class="text-gray-500 hover:text-cyberpunk-pink transition-colors duration-300 text-sm">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Back to top button -->
        <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-cyberpunk-pink text-cyberpunk-dark rounded-full flex items-center justify-center opacity-0 invisible transition-all duration-300 hover:bg-cyberpunk-purple">
            <i class="fas fa-arrow-up"></i>
        </button>
        
        <!-- Custom JS -->
        <script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>
        </body>

        </html>