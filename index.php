<?php
// index.php - الصفحة الرئيسية المتكاملة ثنائية اللغة
require_once 'includes/db.php';
require_once 'includes/lang.php';
$page_title = __('site_title');

// جلب الخدمات
$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order LIMIT 6")->fetchAll();

// جلب المشاريع المميزة
$featuredProjects = $pdo->query("SELECT * FROM projects WHERE is_featured = 1 ORDER BY completion_date DESC LIMIT 6")->fetchAll();

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-gradient"></div>
        <div class="hero-particles"></div>
    </div>
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <div class="hero-badge">
                <span class="badge-icon">✨</span>
                <span><?php echo __('hero_badge'); ?></span>
            </div>
            <h1 class="hero-title">
                <?php echo __('hero_title'); ?> <span class="title-gradient"><?php echo __('hero_title_gradient'); ?></span><br>
                <?php echo __('hero_subtitle'); ?>
            </h1>
            <p class="hero-desc"><?php echo __('hero_desc'); ?></p>
            <div class="hero-buttons">
                <a href="#services" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket"></i> <?php echo __('explore_services'); ?>
                </a>
                <a href="/contact.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-headset"></i> <?php echo __('contact_us'); ?>
                </a>
            </div>
        </div>
        
        <div class="stats-grid" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-project-diagram"></i></div>
                <div class="stat-number" data-count="350">0</div>
                <div class="stat-label"><?php echo __('projects_completed'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-smile"></i></div>
                <div class="stat-number" data-count="100">0</div>
                <div class="stat-label"><?php echo __('client_satisfaction'); ?> %</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-headset"></i></div>
                <div class="stat-number" data-count="24">0</div>
                <div class="stat-label"><?php echo __('support_247'); ?> /7</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-number" data-count="15">0</div>
                <div class="stat-label"><?php echo __('tech_experts'); ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services" id="services">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge"><?php echo __('our_services'); ?></span>
            <h2 class="section-title"><?php echo __('services_title'); ?> <span class="highlight"><?php echo __('services_title_highlight'); ?></span></h2>
            <p class="section-desc"><?php echo __('services_desc'); ?></p>
        </div>
        
        <div class="services-grid">
            <?php foreach($services as $index => $service): ?>
            <div class="service-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="service-icon">
                    <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                </div>
                <h3><?php echo $current_lang === 'ar' ? htmlspecialchars($service['title_ar']) : htmlspecialchars($service['title_en']); ?></h3>
                <p><?php echo $current_lang === 'ar' ? htmlspecialchars(substr($service['description_ar'], 0, 100)) . '...' : htmlspecialchars(substr($service['description_en'], 0, 100)) . '...'; ?></p>
                <?php if($service['price']): ?>
                    <div class="service-price"><?php echo number_format($service['price']); ?> <?php echo __('currency'); ?></div>
                <?php endif; ?>
                <a href="/contact.php?service=<?php echo $service['id']; ?>" class="service-link">
                    <?php echo __('request_service'); ?> <i class="fas fa-arrow-left"></i>
                </a>
                <div class="service-hover-effect"></div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="services-cta" data-aos="fade-up">
            <a href="/services.php" class="btn btn-outline"><?php echo __('all_services'); ?> <i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
</section>

<!-- Tech Strip -->
<section class="tech-strip">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">نعمل بأحدث <span class="highlight">التقنيات</span></h2>
        </div>
        <div class="tech-slider swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-python"></i><span>Python</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-java"></i><span>Java</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fas fa-code"></i><span>C++</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-php"></i><span>PHP</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-html5"></i><span>HTML5</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-css3-alt"></i><span>CSS3</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-js"></i><span>JavaScript</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fas fa-database"></i><span>MySQL</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-react"></i><span>React</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-node"></i><span>Node.js</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-laravel"></i><span>Laravel</span></div></div>
                <div class="swiper-slide"><div class="tech-item"><i class="fab fa-vuejs"></i><span>Vue.js</span></div></div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="featured-projects">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">أعمالنا</span>
            <h2 class="section-title">أحدث <span class="highlight">المشاريع المنجزة</span></h2>
            <p class="section-desc">نفخر بتقديم أفضل الحلول لعملائنا حول العالم</p>
        </div>
        
        <div class="projects-grid">
            <?php foreach($featuredProjects as $project): ?>
            <div class="project-card" data-aos="fade-up">
                <div class="project-image">
                    <img src="/assets/images/<?php echo htmlspecialchars($project['image']); ?>" alt="<?php echo $current_lang === 'ar' ? htmlspecialchars($project['title_ar']) : htmlspecialchars($project['title_en']); ?>">
                    <div class="project-overlay">
                        <a href="/projects/project-details.php?id=<?php echo $project['id']; ?>" class="project-link">
                            <i class="fas fa-search-plus"></i> <?php echo __('view_details'); ?>
                        </a>
                    </div>
                </div>
                <div class="project-info">
                    <h3><?php echo $current_lang === 'ar' ? htmlspecialchars($project['title_ar']) : htmlspecialchars($project['title_en']); ?></h3>
                    <p><?php echo $current_lang === 'ar' ? htmlspecialchars(substr($project['description_ar'], 0, 80)) . '...' : htmlspecialchars(substr($project['description_en'], 0, 80)) . '...'; ?></p>
                    <div class="project-tech">
                        <?php $techs = explode(',', $project['technologies']); foreach($techs as $tech): ?>
                            <span><?php echo htmlspecialchars(trim($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="how-it-works">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title">كيف <span class="highlight">نعمل</span>؟</h2>
            <p class="section-desc">عملية بسيطة وسلسة لتحقيق أفضل النتائج</p>
        </div>
        
        <div class="steps-grid">
            <div class="step" data-aos="fade-up" data-aos-delay="0">
                <div class="step-number">01</div>
                <div class="step-icon"><i class="fas fa-pen-alt"></i></div>
                <h3><?php echo __('step1_title'); ?></h3>
                <p><?php echo __('step1_desc'); ?></p>
            </div>
            <div class="step" data-aos="fade-up" data-aos-delay="100">
                <div class="step-number">02</div>
                <div class="step-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <h3><?php echo __('step2_title'); ?></h3>
                <p><?php echo __('step2_desc'); ?></p>
            </div>
            <div class="step" data-aos="fade-up" data-aos-delay="200">
                <div class="step-number">03</div>
                <div class="step-icon"><i class="fas fa-code-branch"></i></div>
                <h3><?php echo __('step3_title'); ?></h3>
                <p><?php echo __('step3_desc'); ?></p>
            </div>
            <div class="step" data-aos="fade-up" data-aos-delay="300">
                <div class="step-number">04</div>
                <div class="step-icon"><i class="fas fa-handshake"></i></div>
                <h3><?php echo __('step4_title'); ?></h3>
                <p><?php echo __('step4_desc'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title"><?php echo __('what_clients_say'); ?></h2>
        </div>
        
        <div class="testimonials-slider swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">★★★★★</div>
                        <p class="testimonial-text">"خدمة ممتازة وفريق محترف. سلموا المشروع قبل الموعد المحدد وبجودة عالية جداً."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar"><i class="fas fa-user-circle"></i></div>
                            <div class="author-info">
                                <h4>أحمد محمد</h4>
                                <span>مطور برمجيات</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">★★★★★</div>
                        <p class="testimonial-text">"أفضل فريق تعاملت معهم. دعم فني على مدار الساعة وحلول مبتكرة."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar"><i class="fas fa-user-circle"></i></div>
                            <div class="author-info">
                                <h4>سارة عبدالله</h4>
                                <span>مديرة مشاريع</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-rating">★★★★★</div>
                        <p class="testimonial-text">"احترافية في التعامل ودقة في التنفيذ. سأعمل معهم مرة أخرى بالتأكيد."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar"><i class="fas fa-user-circle"></i></div>
                            <div class="author-info">
                                <h4>محمد السيد</h4>
                                <span>رائد أعمال</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="fade-up">
            <h2><?php echo __('ready_to_start'); ?></h2>
            <p><?php echo __('free_consultation'); ?></p>
            <a href="/contact.php" class="btn btn-primary btn-lg">
                <i class="fas fa-headset"></i> <?php echo __('contact_us'); ?>
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
