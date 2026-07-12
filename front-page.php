<?php
/**
 * Template Name: Front Page
 */
get_header(); ?>

    <section class="hero" id="hero">
        <?php 
            $hero_bg = function_exists('get_field') && get_field('hero_background_image') ? get_field('hero_background_image') : get_template_directory_uri() . '/assets/Hero-Section.png';
        ?>
        <div class="hero-bg" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
            <div class="overlay"></div>
        </div>
        
        <div class="container hero-content">
            <div class="hero-subtitle">
                <span class="line"></span>
                <span class="text"><?php echo function_exists('get_field') && get_field('hero_subtitle') ? esc_html(get_field('hero_subtitle')) : 'خدمات صف السيارات الفاخرة'; ?></span>
                <span class="line"></span>
            </div>
            
            <h1 class="hero-title">
                <span class="white-text"><?php echo function_exists('get_field') && get_field('hero_title_white') ? esc_html(get_field('hero_title_white')) : 'استقبال يليق'; ?></span>
                <br>
                <span class="gold-text"><?php echo function_exists('get_field') && get_field('hero_title_gold') ? esc_html(get_field('hero_title_gold')) : 'بفخامة سيارتك'; ?></span>
            </h1>
            
            <p class="hero-description">
                <?php echo function_exists('get_field') && get_field('hero_description') ? wp_kses_post(get_field('hero_description')) : 'نقدم تجربة ركن سيارات استثنائية بمعايير الضيافة العالمية، على يد فريق مدرب ومؤهل<br>بالكامل، في أرقى الوجهات والفعاليات بالمملكة العربية السعودية.'; ?>
            </p>
            
            <div class="hero-buttons">
                <?php 
                    $btn2_text = function_exists('get_field') && get_field('hero_button_2_text') ? get_field('hero_button_2_text') : 'اكتشف خدماتنا';
                    $btn2_url = function_exists('get_field') && get_field('hero_button_2_url') ? get_field('hero_button_2_url') : '#services';
                    
                    $btn1_text = function_exists('get_field') && get_field('hero_button_1_text') ? get_field('hero_button_1_text') : 'احجز خدمتك الان';
                    $whatsapp_number = function_exists('get_field') && get_field('whatsapp_number', 'option') ? get_field('whatsapp_number', 'option') : '966506939654';
                    $btn1_url = function_exists('get_field') && get_field('hero_button_1_url') ? get_field('hero_button_1_url') : "https://wa.me/" . $whatsapp_number;
                ?>
                <a href="<?php echo esc_url($btn2_url); ?>" class="btn btn-outline"><?php echo esc_html($btn2_text); ?></a>
                <a href="<?php echo esc_url($btn1_url); ?>" target="_blank" class="btn btn-primary">
                    <span><?php echo esc_html($btn1_text); ?></span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container about-container">
            <div class="about-content">
                <div class="section-subtitle">
                    <span class="line"></span>
                    <span class="text"><?php echo function_exists('get_field') && get_field('about_subtitle') ? esc_html(get_field('about_subtitle')) : 'من نحن'; ?></span>
                    <span class="line"></span>
                </div>
                
                <h2 class="section-title">
                    <span class="dark-text"><?php echo function_exists('get_field') && get_field('about_title_dark') ? esc_html(get_field('about_title_dark')) : 'شريككم الموثوق في'; ?></span>
                    <br>
                    <span class="gold-text"><?php echo function_exists('get_field') && get_field('about_title_gold') ? esc_html(get_field('about_title_gold')) : 'حلول صف السيارات الذكية'; ?></span>
                </h2>
                
                <p class="about-description">
                    <?php echo function_exists('get_field') && get_field('about_description') ? wp_kses_post(get_field('about_description')) : 'نحن في حلول الخدمة VPS، نوفر خدمات متكاملة لصف السيارات<br>في مختلف مناطق المملكة العربية السعودية.<br>نسعى لتقديم حلول ذكية وسلسة تضمن تجربة مريحة واستثنائية<br>للسائقين، عبر خدمات مصممة لتلبية احتياجاتك بكفاءة وجودة عالية'; ?>
                </p>
                
                <div class="features-list">
                    <?php if(function_exists('have_rows') && have_rows('about_features')): 
                        while(have_rows('about_features')): the_row(); 
                            $icon = get_sub_field('icon');
                            $title = get_sub_field('title');
                            $text = get_sub_field('text');
                    ?>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <img src="<?php echo esc_url($icon); ?>" alt="Icon">
                        </div>
                        <div class="feature-text">
                            <h3><?php echo esc_html($title); ?></h3>
                            <p><?php echo esc_html($text); ?></p>
                        </div>
                    </div>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <!-- Fallback Features -->
                    <div class="feature-item">
                        <div class="feature-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/about-icon1.png" alt="Icon">
                        </div>
                        <div class="feature-text">
                            <h3>45% كفاءة وراحة</h3>
                            <p>وفرناها باستخدام نفس المساحة عبر تنظيم ذكي لصف السيارات</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/about-icon2.png" alt="Icon">
                        </div>
                        <div class="feature-text">
                            <h3>+890 موقف إضافي</h3>
                            <p>أصبح موظفو شركائنا يداومون بسلاسة وبدون عناء المواقف</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/about-icon3.png" alt="Icon">
                        </div>
                        <div class="feature-text">
                            <h3>+6 مليون ريال توفير</h3>
                            <p>حققناها بدلاً من الاستثمار في توسعات</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="about-image-wrapper">
                <?php 
                    $about_img = function_exists('get_field') && get_field('about_image') ? get_field('about_image') : get_template_directory_uri() . '/assets/about-us.png';
                ?>
                <img src="<?php echo esc_url($about_img); ?>" alt="About VPS" class="about-img">
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="services-header">
                <div class="section-subtitle">
                    <span class="line"></span>
                    <span class="text"><?php echo function_exists('get_field') && get_field('services_subtitle') ? esc_html(get_field('services_subtitle')) : 'خدماتنا'; ?></span>
                    <span class="line"></span>
                </div>
                
                <h2 class="section-title">
                    <span class="white-text"><?php echo function_exists('get_field') && get_field('services_title_white') ? esc_html(get_field('services_title_white')) : 'حلول صف سيارات'; ?></span>
                    <br>
                    <span class="gold-text"><?php echo function_exists('get_field') && get_field('services_title_gold') ? esc_html(get_field('services_title_gold')) : 'مصمّمة لكل قطاع'; ?></span>
                </h2>
            </div>
            
            <div class="services-grid">
                <?php if(function_exists('have_rows') && have_rows('services_list')): 
                    $count = 0;
                    while(have_rows('services_list')): the_row(); 
                        $icon = get_sub_field('icon');
                        $title = get_sub_field('title');
                        $text = get_sub_field('text');
                        $count++;
                        $bottom_class = ($count > 3) ? ' bottom-card' : '';
                ?>
                <div class="service-card<?php echo $bottom_class; ?>">
                    <div class="service-icon">
                        <img src="<?php echo esc_url($icon); ?>" alt="Service Icon" onerror="this.style.display='none'">
                    </div>
                    <h3><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($text); ?></p>
                </div>
                <?php 
                    endwhile; 
                else: 
                ?>
                <!-- Fallback Services -->
                <div class="service-card">
                    <div class="service-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icon1.png" alt="Service Icon" onerror="this.style.display='none'">
                    </div>
                    <h3>مواقف الجهات الحكومية</h3>
                    <p>نقدم حلول ذكية لصف السيارات بالجهات الحكومية، بما يضمن انسيابية الحركة، رفع الكفاءة، وتحقيق تجربة فاخرة.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icon2.png" alt="Service Icon" onerror="this.style.display='none'">
                    </div>
                    <h3>مواقف المطاعم والمقاهي</h3>
                    <p>نوفر خدمات تنظيم وصف السيارات لقطاع الضيافة، لتجربة عميل سلسة تبدأ من أول لحظة.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icon3.png" alt="Service Icon" onerror="this.style.display='none'">
                    </div>
                    <h3>المستشفيات والمراكز الطبية</h3>
                    <p>نهتم بتسهيل وصول المرضى والزوار من خلال تنظيم دقيق وآمن لمواقف الرعاية الصحية، يراعي الحالات الطارئة والاحتياجات الخاصة.</p>
                </div>
                
                <!-- Bottom Row: 2 cards -->
                <div class="service-card bottom-card">
                    <div class="service-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icon4.png" alt="Service Icon" onerror="this.style.display='none'">
                    </div>
                    <h3>المولات والمجمعات التجارية</h3>
                    <p>نساهم في رفع رضا الزوار من خلال إدارة ذكية وفعّالة لمواقف المولات، تواكب كثافة الإقبال وتدعم تجربة تسوق مريحة.</p>
                </div>
                
                <div class="service-card bottom-card">
                    <div class="service-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/icon5.png" alt="Service Icon" onerror="this.style.display='none'">
                    </div>
                    <h3>الفعاليات والمعارض والمؤتمرات</h3>
                    <p>ندير مواقف الفعاليات باحترافية عالية تضمن انسيابية الدخول والخروج، وتحافظ على صورة الحدث بشكل راقٍ ومنظم.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Coverage Section -->
    <section class="coverage" id="coverage">
        <div class="container about-container">
            <!-- Text Content -->
            <div class="about-content">
                <div class="section-subtitle">
                    <span class="line"></span>
                    <span class="text"><?php echo function_exists('get_field') && get_field('coverage_subtitle') ? esc_html(get_field('coverage_subtitle')) : 'مناطق التغطية'; ?></span>
                    <span class="line"></span>
                </div>
                
                <h2 class="section-title">
                    <span class="dark-text"><?php echo function_exists('get_field') && get_field('coverage_title_dark') ? esc_html(get_field('coverage_title_dark')) : 'حضور فاخر في'; ?></span>
                    <br>
                    <span class="gold-text"><?php echo function_exists('get_field') && get_field('coverage_title_gold') ? esc_html(get_field('coverage_title_gold')) : 'أهم مدن المملكة'; ?></span>
                </h2>
                
                <p class="about-description">
                    <?php echo function_exists('get_field') && get_field('coverage_description') ? wp_kses_post(get_field('coverage_description')) : 'وين ماكنت نقدم لك تجربة صف سيارات استثنائية تجمع<br>لك بين السلاسة، التنظيم، الأمان، و الرفاهية ..'; ?>
                </p>
                
                <div class="zones-list">
                    <?php if(function_exists('have_rows') && have_rows('coverage_zones')): 
                        while(have_rows('coverage_zones')): the_row(); 
                            $zone_icon = get_sub_field('zone_icon');
                            $zone_name = get_sub_field('zone_name');
                    ?>
                    <div class="zone-item">
                        <img src="<?php echo esc_url($zone_icon); ?>" alt="Zone Icon" class="zone-icon">
                        <span class="zone-name"><?php echo esc_html($zone_name); ?></span>
                    </div>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <!-- Fallback Zones -->
                    <div class="zone-item">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/zone-icon.png" alt="Zone Icon" class="zone-icon">
                        <span class="zone-name">الرياض</span>
                    </div>
                    
                    <div class="zone-item">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/zone-icon.png" alt="Zone Icon" class="zone-icon">
                        <span class="zone-name">جدة</span>
                    </div>
                    
                    <div class="zone-item">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/zone-icon.png" alt="Zone Icon" class="zone-icon">
                        <span class="zone-name">منطقة الشرقية</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Image Content -->
            <div class="about-image-wrapper">
                <?php 
                    $coverage_img = function_exists('get_field') && get_field('coverage_image') ? get_field('coverage_image') : get_template_directory_uri() . '/assets/zones.png';
                ?>
                <img src="<?php echo esc_url($coverage_img); ?>" alt="Coverage Zones" class="about-img">
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="testimonials-header">
                <div class="section-subtitle">
                    <span class="line"></span>
                    <span class="text"><?php echo function_exists('get_field') && get_field('testimonials_subtitle') ? esc_html(get_field('testimonials_subtitle')) : 'آراء العملاء'; ?></span>
                    <span class="line"></span>
                </div>
                
                <h2 class="section-title">
                    <span class="dark-text"><?php echo function_exists('get_field') && get_field('testimonials_title_dark') ? esc_html(get_field('testimonials_title_dark')) : 'ثقة شركائنا هي أكبر'; ?></span>
                </h2>
            </div>
            
            <div class="swiper testimonials-slider">
                <div class="swiper-wrapper testimonials-grid">
                    <?php if(function_exists('have_rows') && have_rows('testimonials_list')): 
                        while(have_rows('testimonials_list')): the_row(); 
                            $text = get_sub_field('text');
                            $author = get_sub_field('author');
                            $location = get_sub_field('location');
                            $avatar = get_sub_field('avatar');
                            $stars = get_sub_field('stars') ? get_sub_field('stars') : '★★★★★';
                    ?>
                    <div class="swiper-slide testimonial-card">
                        <div class="stars"><?php echo esc_html($stars); ?></div>
                        <p class="testimonial-text">
                            <?php echo esc_html($text); ?>
                        </p>
                        <div class="testimonial-author">
                            <div class="author-info">
                                <h4><?php echo esc_html($author); ?></h4>
                                <span><?php echo esc_html($location); ?></span>
                            </div>
                            <?php if($avatar): ?>
                                <div class="author-avatar" style="background-image:url('<?php echo esc_url($avatar); ?>'); background-size:cover;"></div>
                            <?php else: ?>
                                <div class="author-avatar"></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <!-- Fallback Testimonials -->
                    <?php for($i = 0; $i < 3; $i++): ?>
                    <div class="swiper-slide testimonial-card">
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-text">
                            منذ بدء تعاوننا مع VPS أصبحت عملية استقبال الزوار أكثر تنظيماً واحترافية. سرعة الخدمة وحسن إدارة المواقف انعكسا بشكل مباشر على تجربة عملائنا
                        </p>
                        <div class="testimonial-author">
                            <div class="author-info">
                                <h4>محمد أحمد</h4>
                                <span>جدة</span>
                            </div>
                            <div class="author-avatar"></div>
                        </div>
                    </div>
                    <?php endfor; ?>
                    <?php endif; ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2 class="contact-title">
                <span class="white-text"><?php echo function_exists('get_field') && get_field('contact_title_white') ? esc_html(get_field('contact_title_white')) : 'نسعد بخدمتكم'; ?></span>
                <br>
                <span class="gold-text"><?php echo function_exists('get_field') && get_field('contact_title_gold') ? esc_html(get_field('contact_title_gold')) : 'في أي وقت'; ?></span>
            </h2>
            <p class="contact-description">
                <?php echo function_exists('get_field') && get_field('contact_description') ? esc_html(get_field('contact_description')) : 'يسعدنا تواصلك في أي وقت وفريقنا الاحترافي مستعد لخدمتك متى ما احتجت'; ?>
            </p>
            
            <?php 
                $contact_btn_text = function_exists('get_field') && get_field('contact_button_text') ? get_field('contact_button_text') : 'تواصل معنا الآن';
                $whatsapp_number = function_exists('get_field') && get_field('whatsapp_number', 'option') ? get_field('whatsapp_number', 'option') : '966506939654';
                $contact_btn_url = function_exists('get_field') && get_field('contact_button_url') ? get_field('contact_button_url') : "https://wa.me/" . $whatsapp_number;
            ?>
            <a href="<?php echo esc_url($contact_btn_url); ?>" target="_blank" class="contact-btn">
                <span><?php echo esc_html($contact_btn_text); ?></span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            
            <div class="contact-info">
                <?php 
                    $address = function_exists('get_field') && get_field('physical_address', 'option') ? get_field('physical_address', 'option') : 'الرياض - حي النهضة';
                    $email = function_exists('get_field') && get_field('email_address', 'option') ? get_field('email_address', 'option') : 'care@vpsksa.com';
                ?>
                <div class="contact-pill">
                    <span><?php echo esc_html($address); ?></span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <div class="contact-pill">
                    <span><?php echo esc_html($email); ?></span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <div class="contact-pill">
                    <a href="<?php echo esc_url($contact_btn_url); ?>" target="_blank"><span><?php echo esc_html($whatsapp_number); ?></span></a>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
