<?php
require_once 'includes/config.php';
$page_title = 'Home';
require_once 'includes/Header.php';
?>

<!-- Hero Section -->
<section class="hero-section vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInDown">Hi, I'm <span class="text-primary">Ali Jumani</span></h1>
                <p class="lead mb-4 animate__animated animate__fadeInUp animate__delay-1s">I'm a passionate web developer specializing in modern web technologies.</p>
                <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="#portfolio" class="btn btn-primary btn-lg px-4">View My Work</a>
                    <a href="#contact" class="btn btn-outline-primary btn-lg px-4">Contact Me</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block animate__animated animate__fadeInRight animate__delay-1s">
                <img src="assets/images/hero-img.png" alt="Hero Image" class="img-fluid floating-animation">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/images/about-img.png" alt="About Me" class="img-fluid rounded shadow-lg zoom-animation">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title mb-4">About <span class="text-primary">Me</span></h2>
                <p class="mb-4">I'm a full-stack developer with 5+ years of experience building modern web applications. I specialize in PHP, JavaScript, and database design.</p>
                
                <div class="skills mb-4">
                    <h5 class="mb-3">My Skills</h5>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>PHP</span>
                            <span>95%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 95%"></div>
                        </div>
                    </div>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>JavaScript</span>
                            <span>90%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 90%"></div>
                        </div>
                    </div>
                    <div class="skill-item mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>HTML/CSS</span>
                            <span>85%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
                
                <a href="about.php" class="btn btn-outline-primary">Read More</a>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section id="portfolio" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">My <span class="text-primary">Portfolio</span></h2>
            <p class="lead">Some of my recent projects</p>
        </div>
        
        <div class="row g-4">
            <?php
            // Fetch portfolio items from database
            $query = "SELECT * FROM portfolio_items ORDER BY created_at DESC LIMIT 6";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $portfolio_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach($portfolio_items as $item):
            ?>
            <div class="col-md-4">
                <div class="portfolio-item card border-0 shadow-sm h-100 hover-effect">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</p>
                        <a href="portfolio-item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="portfolio.php" class="btn btn-primary px-4">View All Projects</a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="section-title mb-4">Get In <span class="text-primary">Touch</span></h2>
                <p class="mb-5">Have a project in mind or want to discuss potential opportunities? Feel free to reach out!</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <form id="contactForm" action="process-contact.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                                <label for="email">Your Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                                <label for="subject">Subject</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" id="message" name="message" placeholder="Your Message" style="height: 150px" required></textarea>
                                <label for="message">Your Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary btn-lg w-100" type="submit">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-6">
                <div class="contact-info ps-lg-5">
                    <div class="d-flex mb-4">
                        <div class="icon-box bg-primary text-white me-4">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Location</h5>
                            <p class="mb-0">123 Street, City, Country</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="icon-box bg-primary text-white me-4">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Email</h5>
                            <p class="mb-0">contact@example.com</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="icon-box bg-primary text-white me-4">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Phone</h5>
                            <p class="mb-0">+123 456 7890</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/Footer.php';
?>