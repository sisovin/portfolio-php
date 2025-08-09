<?php
// Fetch featured projects from database
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php'; // Adjust the path if needed
class Testimonials
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllTestimonials()
    {
        $query = "SELECT * FROM testimonials ORDER BY date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getFeaturedTestimonials($limit = 3)
    {
        $query = "SELECT * FROM testimonials WHERE featured = 1 ORDER BY date DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function addTestimonial($data)
    {
        $query = "INSERT INTO testimonials (client_name, client_title, content, rating, avatar, date, featured) 
                  VALUES (:client_name, :client_title, :content, :rating, :avatar, NOW(), :featured)";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute($data);
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Testimonials Section -->
<section class="py-16 bg-cyberpunk-darker relative overflow-hidden">
    <!-- Floating grid dots -->
    <div class="absolute inset-0 opacity-10">
        <div class="grid grid-cols-12 grid-rows-12 h-full w-full">
            <?php for ($i = 0; $i < 144; $i++): ?>
                <div class="flex items-center justify-center">
                    <div class="w-1 h-1 rounded-full bg-cyberpunk-blue"></div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                <span class="text-cyberpunk-purple">Client</span>
                <span class="text-cyberpunk-yellow">Testimonials</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-cyberpunk-purple to-cyberpunk-yellow mx-auto mb-4"></div>
            <p class="max-w-2xl mx-auto">What people say about working with me</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            // Fetch testimonials from database
            $testimonials = new Testimonials($conn);
            $allTestimonials = $testimonials->getAllTestimonials();

            foreach ($allTestimonials as $testimonial):
                $ratingStars = str_repeat('<i class="fas fa-star text-cyberpunk-yellow"></i>', $testimonial['rating']);
                $ratingStars .= str_repeat('<i class="far fa-star text-cyberpunk-yellow"></i>', 5 - $testimonial['rating']);
            ?>
                <div class="bg-cyberpunk-dark/70 border border-cyberpunk-blue/20 rounded-lg p-6 hover:border-cyberpunk-pink/50 transition-colors duration-500 group">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-cyberpunk-purple mr-4">
                            <img src="<?php echo ASSETS_URL; ?>/images/testimonials/<?php echo htmlspecialchars($testimonial['avatar']); ?>"
                                alt="<?php echo htmlspecialchars($testimonial['client_name']); ?>"
                                class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-bold text-cyberpunk-blue group-hover:text-cyberpunk-pink transition-colors duration-300">
                                <?php echo htmlspecialchars($testimonial['client_name']); ?>
                            </h3>
                            <p class="text-sm text-gray-400"><?php echo htmlspecialchars($testimonial['client_title']); ?></p>
                        </div>
                    </div>

                    <div class="mb-4 text-yellow-400">
                        <?php echo $ratingStars; ?>
                    </div>

                    <p class="text-gray-300 mb-4 italic">"<?php echo htmlspecialchars($testimonial['content']); ?>"</p>

                    <div class="text-sm text-cyberpunk-blue">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        <?php echo date('M Y', strtotime($testimonial['date'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>