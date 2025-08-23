<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header('Location: portfolio.php');
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM portfolio_items WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header('Location: portfolio.php');
    exit;
}

$page_title = $item['title'];
require_once 'includes/Header.php';
?>

<!-- Portfolio Single Hero -->
<section class="portfolio-single-hero py-5 bg-primary text-white">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown"><?php echo htmlspecialchars($item['title']); ?></h1>
                <p class="lead mb-0 animate__animated animate__fadeInUp"><?php echo htmlspecialchars($item['category']); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Single Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="portfolio-single-image mb-5">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="img-fluid rounded shadow-lg">
                </div>
                
                <div class="portfolio-single-content mb-5">
                    <h2 class="mb-4">Project Overview</h2>
                    <p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                </div>
                
                <div class="portfolio-details mb-5">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="detail-card p-4 border rounded h-100">
                                <h5 class="mb-3">Project Details</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><strong>Client:</strong> <?php echo htmlspecialchars($item['client'] ?? 'Private'); ?></li>
                                    <li class="mb-2"><strong>Category:</strong> <?php echo htmlspecialchars($item['category']); ?></li>
                                    <li class="mb-2"><strong>Date:</strong> <?php echo date('F j, Y', strtotime($item['created_at'])); ?></li>
                                    <li class="mb-2"><strong>URL:</strong> 
                                        <?php if (!empty($item['project_url'])): ?>
                                        <a href="<?php echo htmlspecialchars($item['project_url']); ?>" target="_blank">View Project</a>
                                        <?php else: ?>
                                        N/A
                                        <?php endif; ?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-4 border rounded h-100">
                                <h5 class="mb-3">Technologies Used</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php
                                    $technologies = explode(',', $item['technologies'] ?? 'PHP,HTML,CSS,JavaScript');
                                    foreach($technologies as $tech):
                                    ?>
                                    <span class="badge bg-primary p-2"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-navigation d-flex justify-content-between">
                    <?php
                    // Get previous project
                    $prev_query = "SELECT id, title FROM portfolio_items WHERE id < :id ORDER BY id DESC LIMIT 1";
                    $prev_stmt = $db->prepare($prev_query);
                    $prev_stmt->bindParam(':id', $id);
                    $prev_stmt->execute();
                    $prev_item = $prev_stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Get next project
                    $next_query = "SELECT id, title FROM portfolio_items WHERE id > :id ORDER BY id ASC LIMIT 1";
                    $next_stmt = $db->prepare($next_query);
                    $next_stmt->bindParam(':id', $id);
                    $next_stmt->execute();
                    $next_item = $next_stmt->fetch(PDO::FETCH_ASSOC);
                    ?>
                    
                    <?php if ($prev_item): ?>
                    <a href="portfolio-single.php?id=<?php echo $prev_item['id']; ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Previous Project
                    </a>
                    <?php else: ?>
                    <span class="btn btn-outline-secondary disabled">
                        <i class="fas fa-arrow-left me-2"></i> Previous Project
                    </span>
                    <?php endif; ?>
                    
                    <a href="portfolio.php" class="btn btn-outline-secondary mx-2">
                        <i class="fas fa-th-large me-2"></i> View All
                    </a>
                    
                    <?php if ($next_item): ?>
                    <a href="portfolio-single.php?id=<?php echo $next_item['id']; ?>" class="btn btn-outline-primary">
                        Next Project <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <?php else: ?>
                    <span class="btn btn-outline-secondary disabled">
                        Next Project <i class="fas fa-arrow-right ms-2"></i>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Related <span class="text-primary">Projects</span></h2>
            <p class="lead">More projects in this category</p>
        </div>
        
        <div class="row g-4">
            <?php
            $related_query = "SELECT * FROM portfolio_items WHERE category = :category AND id != :id ORDER BY RAND() LIMIT 3";
            $related_stmt = $db->prepare($related_query);
            $related_stmt->bindParam(':category', $item['category']);
            $related_stmt->bindParam(':id', $id);
            $related_stmt->execute();
            $related_items = $related_stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($related_items) > 0):
                foreach($related_items as $related_item):
            ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-effect">
                    <img src="<?php echo htmlspecialchars($related_item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($related_item['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($related_item['title']); ?></h5>
                        <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($related_item['category']); ?></span>
                        <p class="card-text"><?php echo htmlspecialchars(substr($related_item['description'], 0, 100)); ?>...</p>
                        <a href="portfolio-single.php?id=<?php echo $related_item['id']; ?>" class="btn btn-sm btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php
                endforeach;
            else:
            ?>
            <div class="col-12 text-center">
                <p>No related projects found.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
require_once 'includes/Footer.php';
?>