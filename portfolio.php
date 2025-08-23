<?php
require_once 'includes/config.php';
$page_title = 'Portfolio';
require_once 'includes/Header.php';

// Get all portfolio categories
$query = "SELECT DISTINCT category FROM portfolio_items ORDER BY category";
$stmt = $db->query($query);
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get active category from URL
$active_category = isset($_GET['category']) ? $_GET['category'] : 'all';
?>

<!-- Portfolio Hero Section -->
<section class="portfolio-hero-section py-5 bg-primary text-white">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">My Portfolio</h1>
                <p class="lead mb-0 animate__animated animate__fadeInUp">A collection of my recent projects and work</p>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Filter Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <div class="btn-group filter-buttons" role="group">
                <button type="button" class="btn btn-outline-primary <?php echo $active_category === 'all' ? 'active' : ''; ?>" data-filter="all">All</button>
                <?php foreach($categories as $category): ?>
                <button type="button" class="btn btn-outline-primary <?php echo $active_category === strtolower($category) ? 'active' : ''; ?>" data-filter="<?php echo strtolower($category); ?>">
                    <?php echo htmlspecialchars($category); ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="row g-4 portfolio-container">
            <?php
            // Build query based on active category
            $query = "SELECT * FROM portfolio_items";
            if ($active_category !== 'all') {
                $query .= " WHERE category = :category";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':category', $active_category);
            } else {
                $stmt = $db->prepare($query);
            }
            
            $stmt->execute();
            $portfolio_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach($portfolio_items as $item):
                $category_class = strtolower(str_replace(' ', '-', $item['category']));
            ?>
            <div class="col-md-6 col-lg-4 portfolio-item <?php echo $category_class; ?>">
                <div class="card border-0 shadow-sm h-100 hover-effect">
                    <div class="portfolio-image-wrapper">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        <div class="portfolio-overlay">
                            <a href="portfolio-single.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                        <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($item['category']); ?></span>
                        <p class="card-text"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center py-4">
        <h2 class="mb-4">Have a project in mind?</h2>
        <p class="lead mb-4">I'm available for freelance work. Let's discuss how I can help you bring your ideas to life.</p>
        <a href="contact.php" class="btn btn-light btn-lg px-4">Get In Touch</a>
    </div>
</section>

<?php
require_once 'includes/Footer.php';
?>