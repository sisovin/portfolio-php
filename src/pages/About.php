<?php
// Fetch about data from database
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

global $conn;

$about = new About($conn);
$aboutData = $about->getAboutData();
$skills = $about->getSkills();
$tools = $about->getTools();
$experience = $about->getExperience();

require_once __DIR__ . '/../../includes/header.php';
?>

<!-- About Section -->
<section id="about" class="py-16 bg-cyberpunk-dark relative overflow-hidden">
    <!-- Binary code animation in background -->
    <div class="absolute inset-0 overflow-hidden opacity-5">
        <div class="binary-animation">
            <?php
            $binary = ['0', '1'];
            for ($i = 0; $i < 200; $i++) {
                echo '<span class="binary-digit text-cyberpunk-blue">' . $binary[array_rand($binary)] . '</span>';
            }
            ?>
        </div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-12 md:mb-0 md:pr-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">
                    <span class="text-cyberpunk-blue"><?= htmlspecialchars($aboutData['section_title']) ?></span>
                    <span class="text-cyberpunk-pink">Me</span>
                </h2>

                <div class="mb-8">
                    <h3 class="text-xl font-bold text-cyberpunk-yellow mb-4"><?= htmlspecialchars($aboutData['section_subtitle']) ?></h3>
                    <p class="mb-4"><?= htmlspecialchars($aboutData['intro_paragraph']) ?></p>
                    <p><?= htmlspecialchars($aboutData['secondary_paragraph']) ?></p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div>
                        <h4 class="font-bold text-cyberpunk-blue mb-2"><?= htmlspecialchars($aboutData['skills_title']) ?></h4>
                        <ul class="space-y-1">
                            <?php foreach ($skills as $skill): ?>
                                <li class="flex items-center">
                                    <i class="<?= htmlspecialchars($skill['skill_icon']) ?> <?= htmlspecialchars($skill['icon_color']) ?> mr-2"></i>
                                    <span><?= htmlspecialchars($skill['skill_name']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-cyberpunk-blue mb-2"><?= htmlspecialchars($aboutData['tools_title']) ?></h4>
                        <ul class="space-y-1">
                            <?php foreach ($tools as $tool): ?>
                                <li class="flex items-center">
                                    <i class="<?= htmlspecialchars($tool['tool_icon']) ?> <?= htmlspecialchars($tool['icon_color']) ?> mr-2"></i>
                                    <span><?= htmlspecialchars($tool['tool_name']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <a href="about.php" class="inline-flex items-center px-6 py-3 bg-cyberpunk-blue text-cyberpunk-dark font-bold hover:bg-cyberpunk-purple transition-colors duration-300">
                    <?= htmlspecialchars($aboutData['cta_button_text']) ?>
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="md:w-1/2">
                <!-- Experience timeline -->
                <div class="border-l-2 border-cyberpunk-purple/30 pl-8 relative">
                    <!-- Timeline items -->
                    <?php foreach ($experience as $exp): ?>
                        <div class="mb-8 relative">
                            <div class="absolute -left-11 top-0 w-8 h-8 rounded-full bg-cyberpunk-dark border-4 <?= htmlspecialchars($exp['border_color']) ?> flex items-center justify-center">
                                <i class="<?= htmlspecialchars($exp['icon']) ?> <?= htmlspecialchars($exp['icon_color']) ?>"></i>
                            </div>
                            <div class="bg-cyberpunk-darker/70 border border-cyberpunk-blue/20 rounded-lg p-6">
                                <h3 class="font-bold text-cyberpunk-yellow mb-1"><?= htmlspecialchars($exp['position']) ?></h3>
                                <p class="text-sm text-cyberpunk-blue mb-2"><?= htmlspecialchars($exp['company']) ?> • <?= htmlspecialchars($exp['period']) ?></p>
                                <p class="text-sm"><?= htmlspecialchars($exp['description']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>