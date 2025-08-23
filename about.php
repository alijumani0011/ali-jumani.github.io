<?php
require_once 'includes/config.php';
$page_title = 'About';
require_once 'includes/Header.php';
?>

<!-- About Hero Section -->
<section class="about-hero-section py-5 bg-primary text-white">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">About Me</h1>
                <p class="lead mb-0 animate__animated animate__fadeInUp">Get to know more about my journey, skills, and experience</p>
            </div>
        </div>
    </div>
</section>

<!-- About Content Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="about-image-wrapper position-relative">
                    <img src="assets/images/about-main.jpg" alt="About Me" class="img-fluid rounded shadow-lg main-image">
                    <img src="assets/images/about-secondary.jpg" alt="About Me" class="position-absolute secondary-image animate__animated animate__fadeInRight">
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="section-title mb-4">My <span class="text-primary">Story</span></h2>
                <p class="mb-4">I'm a passionate web developer with over 5 years of experience creating modern, responsive websites and web applications. My journey began when I built my first website at the age of 16, and since then I've been constantly learning and improving my skills.</p>
                
                <div class="experience-timeline">
                    <div class="timeline-item mb-4">
                        <div class="timeline-date">2018 - Present</div>
                        <h5 class="timeline-title">Senior Web Developer</h5>
                        <p class="timeline-text">XYZ Company - Developing and maintaining enterprise web applications using modern technologies.</p>
                    </div>
                    <div class="timeline-item mb-4">
                        <div class="timeline-date">2016 - 2018</div>
                        <h5 class="timeline-title">Web Developer</h5>
                        <p class="timeline-text">ABC Agency - Worked on various client projects including e-commerce sites and custom web applications.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-date">2015 - 2016</div>
                        <h5 class="timeline-title">Junior Developer</h5>
                        <p class="timeline-text">Freelance - Started my career working on small projects and learning the fundamentals.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="section-title mb-4">Technical <span class="text-primary">Skills</span></h2>
                
                <div class="skill-category mb-4">
                    <h5 class="mb-3">Frontend Development</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-primary p-2">HTML5</span>
                        <span class="badge bg-primary p-2">CSS3</span>
                        <span class="badge bg-primary p-2">JavaScript</span>
                        <span class="badge bg-primary p-2">Bootstrap</span>
                        <span class="badge bg-primary p-2">jQuery</span>
                        <span class="badge bg-primary p-2">React</span>
                    </div>
                </div>
                
                <div class="skill-category mb-4">
                    <h5 class="mb-3">Backend Development</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-primary p-2">PHP</span>
                        <span class="badge bg-primary p-2">MySQL</span>
                        <span class="badge bg-primary p-2">Node.js</span>
                        <span class="badge bg-primary p-2">Python</span>
                        <span class="badge bg-primary p-2">Laravel</span>
                    </div>
                </div>
                
                <div class="skill-category">
                    <h5 class="mb-3">Tools & Platforms</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-primary p-2">Git</span>
                        <span class="badge bg-primary p-2">Photoshop</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Professional <span class="text-primary">Skills</span></h2>
                
                <div class="professional-skill mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Communication</span>
                        <span>90%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 90%"></div>
                    </div>
                </div>
                
                <div class="professional-skill mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Teamwork</span>
                        <span>85%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 85%"></div>
                    </div>
                </div>
                
                <div class="professional-skill mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Problem Solving</span>
                        <span>95%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 95%"></div>
                    </div>
                </div>
                
                <div class="professional-skill mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Creativity</span>
                        <span>80%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 80%"></div>
                    </div>
                </div>
                
                <div class="professional-skill">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Project Management</span>
                        <span>75%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 75%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Client <span class="text-primary">Testimonials</span></h2>
            <p class="lead">What people say about my work</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="quote-icon mb-3">
                            <i class="fas fa-quote-left text-primary"></i>
                        </div>
                        <p class="card-text mb-4">"Working with this developer was an absolute pleasure. They delivered our project on time and exceeded our expectations in terms of quality."</p>
                        <div class="d-flex align-items-center">
                            <img src="assets/images/client1.jpg" alt="Client" class="rounded-circle me-3" width="60">
                            <div>
                                <h6 class="mb-0">John Smith</h6>
                                <small class="text-muted">CEO, ABC Company</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="testimonial-card card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="quote-icon mb-3">
                            <i class="fas fa-quote-left text-primary"></i>
                        </div>
                        <p class="card-text mb-4">"The attention to detail and problem-solving skills demonstrated throughout our project were impressive. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <img src="assets/images/client2.jpg" alt="Client" class="rounded-circle me-3" width="60">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">Marketing Director, XYZ Corp</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="testimonial-card card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="quote-icon mb-3">
                            <i class="fas fa-quote-left text-primary"></i>
                        </div>
                        <p class="card-text mb-4">"Exceptional communication and technical skills. They transformed our vague ideas into a beautiful, functional website."</p>
                        <div class="d-flex align-items-center">
                            <img src="assets/images/client3.jpg" alt="Client" class="rounded-circle me-3" width="60">
                            <div>
                                <h6 class="mb-0">Michael Brown</h6>
                                <small class="text-muted">Founder, Startup Co</small>
                            </div>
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