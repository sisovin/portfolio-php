<?php
// Fetch featured projects from database
require_once __DIR__ . '/../../includes/config.php';
class Projects
{
    private $conn;

    public function __construct($db)
    {
        // If $db is a Database object, get the PDO connection
        if (method_exists($db, 'getConnection')) {
            $this->conn = $db->getConnection();
        } else {
            $this->conn = $db;
        }
    }

    public function getFeaturedProjects($limit = 3)
    {
        $query = "SELECT * FROM projects WHERE featured = 1 ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getAllProjects()
    {
        $query = "SELECT * FROM projects ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getProjectById($id)
    {
        $query = "SELECT * FROM projects WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getProjectsByStatus($status)
    {
        $query = "SELECT * FROM projects WHERE status = :status ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>
<!-- Featured Projects Section -->
<section id="projects" class="py-16 bg-cyberpunk-darker/50 relative overflow-hidden">
    <!-- Diagonal cut effect -->
    <div class="absolute top-0 left-0 right-0 h-16 bg-gradient-to-b from-cyberpunk-dark to-transparent"></div>

    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                <span class="text-cyberpunk-blue">Featured</span>
                <span class="text-cyberpunk-pink">Projects</span>
            </h2>
            <div class="w-24 h-1 bg-gradient-to-r from-cyberpunk-blue to-cyberpunk-pink mx-auto mb-4"></div>
            <p class="max-w-2xl mx-auto">A selection of my most recent work in the digital realm</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $projects = new Projects($db);
            $featuredProjects = $projects->getFeaturedProjects();

            foreach ($featuredProjects as $project):
                $statusClass = [
                    'completed' => 'bg-green-500/20 text-green-400',
                    'in-progress' => 'bg-yellow-500/20 text-yellow-400',
                    'planned' => 'bg-blue-500/20 text-blue-400'
                ][$project['status']] ?? 'bg-gray-500/20 text-gray-400';
            ?>
                <div class="group relative bg-cyberpunk-darker/70 border border-cyberpunk-blue/20 rounded-lg overflow-hidden transition-all duration-500 hover:border-cyberpunk-pink/50 hover:shadow-lg hover:shadow-cyberpunk-pink/10">
                    <!-- Project image -->
                    <div class="h-48 overflow-hidden relative">
                        <img src="<?php echo ASSETS_URL; ?>/images/projects/<?php echo htmlspecialchars($project['image']); ?>"
                            alt="<?php echo htmlspecialchars($project['title']); ?>"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-cyberpunk-dark/90 to-transparent"></div>
                    </div>

                    <!-- Project info -->
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-cyberpunk-blue group-hover:text-cyberpunk-pink transition-colors duration-300">
                                <?php echo htmlspecialchars($project['title']); ?>
                            </h3>
                            <span class="text-xs px-2 py-1 rounded-full <?php echo $statusClass; ?>">
                                <?php echo ucfirst($project['status']); ?>
                            </span>
                        </div>

                        <p class="text-sm text-gray-400 mb-4"><?php echo htmlspecialchars($project['excerpt']); ?></p>

                        <!-- Technologies used -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            <?php foreach (explode(',', $project['technologies']) as $tech): ?>
                                <span class="text-xs px-2 py-1 bg-cyberpunk-dark/50 rounded"><?php echo trim($tech); ?></span>
                            <?php endforeach; ?>
                        </div>

                        <!-- Project links -->
                        <div class="flex space-x-3">
                            <a href="project.php?id=<?php echo $project['id']; ?>"
                                class="text-sm text-cyberpunk-blue hover:text-cyberpunk-pink transition-colors duration-300 flex items-center">
                                <i class="fas fa-info-circle mr-1"></i> Details
                            </a>
                            <?php if ($project['demo_url']): ?>
                                <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" target="_blank"
                                    class="text-sm text-cyberpunk-blue hover:text-cyberpunk-pink transition-colors duration-300 flex items-center">
                                    <i class="fas fa-external-link-alt mr-1"></i> Demo
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-12">
            <a href="projects.php" class="inline-flex items-center px-6 py-3 border-2 border-cyberpunk-purple text-cyberpunk-purple font-bold hover:bg-cyberpunk-purple/10 transition-colors duration-300">
                View All Projects
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>