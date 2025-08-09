<!-- Tape Section -->
<section class="py-16 bg-cyberpunk-dark relative overflow-hidden">
    <!-- Animated diagonal stripes -->
    <div class="absolute inset-0 overflow-hidden opacity-10">
        <div class="absolute inset-0 bg-[linear-gradient(45deg,_transparent_75%,_#05d9e8_75%,_transparent_76%)] bg-[length:20px_20px]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(-45deg,_transparent_75%,_#ff2a6d_75%,_transparent_76%)] bg-[length:20px_20px]"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="bg-cyberpunk-darker/70 border border-cyberpunk-blue/20 rounded-lg p-8 md:p-12 backdrop-blur-md">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                    <h2 class="text-3xl font-bold mb-4">
                        <span class="text-cyberpunk-yellow">Digital</span>
                        <span class="text-cyberpunk-pink">Tape</span>
                    </h2>
                    <p class="text-lg mb-6">
                        Like an old-school cassette tape but for the cyber age.
                        This section showcases my latest updates, thoughts, and digital musings.
                    </p>
                    <a href="#" class="text-cyberpunk-blue hover:text-cyberpunk-pink transition-colors duration-300 flex items-center">
                        <i class="fas fa-headphones mr-2"></i> Listen to the full tape
                    </a>
                </div>

                <div class="md:w-1/2">
                    <!-- Tape player visualization -->
                    <div class="bg-cyberpunk-dark border border-cyberpunk-purple/30 rounded-lg p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div class="text-cyberpunk-yellow">
                                <i class="fas fa-volume-up text-xl"></i>
                            </div>
                            <div class="text-sm text-cyberpunk-blue">
                                NOW PLAYING
                            </div>
                        </div>

                        <!-- Tape visualization -->
                        <div class="relative h-32 mb-6">
                            <div class="absolute inset-0 border-2 border-cyberpunk-blue/30 rounded-lg flex items-center justify-center">
                                <div class="w-24 h-24 rounded-full border-4 border-cyberpunk-pink/30 flex items-center justify-center animation-spin">
                                    <div class="w-16 h-16 rounded-full border-4 border-cyberpunk-blue/30 flex items-center justify-center animation-spin" style="animation-direction: reverse; animation-duration: 8s;">
                                        <div class="w-8 h-8 rounded-full bg-cyberpunk-purple/20"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Track info -->
                        <div class="text-center mb-6">
                            <h3 class="text-xl font-bold text-cyberpunk-pink mb-1">Latest Updates</h3>
                            <p class="text-sm text-cyberpunk-blue">Version 2.0.3 - System Online</p>
                        </div>

                        <!-- Player controls -->
                        <div class="flex justify-center space-x-8">
                            <button class="text-cyberpunk-blue hover:text-cyberpunk-pink transition-colors duration-300">
                                <i class="fas fa-backward text-xl"></i>
                            </button>
                            <button class="w-12 h-12 rounded-full bg-cyberpunk-pink text-cyberpunk-dark flex items-center justify-center hover:bg-cyberpunk-purple transition-colors duration-300">
                                <i class="fas fa-play"></i>
                            </button>
                            <button class="text-cyberpunk-blue hover:text-cyberpunk-pink transition-colors duration-300">
                                <i class="fas fa-forward text-xl"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>