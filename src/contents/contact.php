<?php
// Post messages data to database storage         
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Define create_message if not already defined
if (!function_exists('create_message')) {
    function create_message($data) {
        // Example implementation: insert into a database table called 'messages'
        // You should replace this with your actual database logic
        global $pdo; // Assuming $pdo is your PDO connection from config.php

        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message, ip_address, created_at) VALUES (:name, :email, :subject, :message, :ip_address, NOW())");
            return $stmt->execute([
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':subject' => $data['subject'],
                ':message' => $data['message'],
                ':ip_address' => $data['ip_address']
            ]);
        } catch (Exception $e) {
            // Optionally log error: error_log($e->getMessage());
            return false;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'subject' => $_POST['subject'],
        'message' => $_POST['message'],
        'ip_address' => $_SERVER['REMOTE_ADDR']
    ];

    if (create_message($data)) {
        $_SESSION['form_success'] = 'Your message has been sent successfully!';
    } else {
        $_SESSION['form_error'] = 'There was an error sending your message. Please try again.';
    }
}
?>
<!-- Call to Action Section -->
<section id="contact" class="py-16 bg-gradient-to-br from-cyberpunk-dark to-cyberpunk-darker relative overflow-hidden">
    <!-- Animated grid overlay -->
    <div class="absolute inset-0 opacity-10">
        <div class="grid grid-cols-12 grid-rows-12 h-full w-full">
            <?php for ($i = 0; $i < 144; $i++): ?>
                <div class="border border-cyberpunk-blue/10 hover:border-cyberpunk-pink/20 transition-colors duration-500"></div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                <span class="text-cyberpunk-pink">Ready</span>
                <span class="text-cyberpunk-blue">to</span>
                <span class="text-cyberpunk-yellow">Connect?</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-cyberpunk-pink via-cyberpunk-blue to-cyberpunk-yellow mx-auto mb-4"></div>
            <p class="max-w-2xl mx-auto">Whether you have a project in mind or just want to chat about tech, I'd love to hear from you.</p>
        </div>

        <?php if (isset($_SESSION['form_success'])): ?>
            <div class="max-w-3xl mx-auto mb-6 p-4 bg-green-500/20 border border-green-500/30 text-green-400 rounded-lg">
                <?= $_SESSION['form_success'] ?>
                <?php unset($_SESSION['form_success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['form_error'])): ?>
            <div class="max-w-3xl mx-auto mb-6 p-4 bg-red-500/20 border border-red-500/30 text-red-400 rounded-lg">
                <?= $_SESSION['form_error'] ?>
                <?php unset($_SESSION['form_error']); ?>
            </div>
        <?php endif; ?>

        <div class="max-w-3xl mx-auto bg-cyberpunk-dark/70 border border-cyberpunk-blue/20 rounded-lg p-8 backdrop-blur-md">
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-cyberpunk-blue mb-1">Your Name</label>
                    <input type="text" id="name" name="name" required
                        class="w-full bg-cyberpunk-darker border border-cyberpunk-blue/30 rounded-lg px-4 py-3 focus:outline-none focus:border-cyberpunk-pink focus:ring-1 focus:ring-cyberpunk-pink/50 transition-colors duration-300"
                        value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-cyberpunk-blue mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required
                        class="w-full bg-cyberpunk-darker border border-cyberpunk-blue/30 rounded-lg px-4 py-3 focus:outline-none focus:border-cyberpunk-pink focus:ring-1 focus:ring-cyberpunk-pink/50 transition-colors duration-300"
                        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-cyberpunk-blue mb-1">Subject</label>
                    <input type="text" id="subject" name="subject" required
                        class="w-full bg-cyberpunk-darker border border-cyberpunk-blue/30 rounded-lg px-4 py-3 focus:outline-none focus:border-cyberpunk-pink focus:ring-1 focus:ring-cyberpunk-pink/50 transition-colors duration-300"
                        value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>">
                </div>

                <div class="md:col-span-2">
                    <label for="message" class="block text-sm font-medium text-cyberpunk-blue mb-1">Message</label>
                    <textarea id="message" name="message" rows="5" required
                        class="w-full bg-cyberpunk-darker border border-cyberpunk-blue/30 rounded-lg px-4 py-3 focus:outline-none focus:border-cyberpunk-pink focus:ring-1 focus:ring-cyberpunk-pink/50 transition-colors duration-300"><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
                </div>

                <div class="md:col-span-2 flex justify-center">
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-cyberpunk-pink to-cyberpunk-purple text-cyberpunk-dark font-bold rounded-lg hover:opacity-90 transition-opacity duration-300 flex items-center">
                        <i class="fas fa-paper-plane mr-2"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>