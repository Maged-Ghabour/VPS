    <!-- Footer Section -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-col footer-col-about">
                    <?php 
                        $logo_url = function_exists('get_field') && get_field('footer_logo', 'option') ? get_field('footer_logo', 'option') : get_template_directory_uri() . '/assets/logo.png';
                        $footer_text = function_exists('get_field') && get_field('footer_text', 'option') ? get_field('footer_text', 'option') : 'نقدم حلول صف سيارات احترافية وإدارة مواقف متكاملة للجهات الحكومية، والمستشفيات، والمولات، والمطاعم، والفعاليات، مع التزام بأعلى معايير الجودة والاحترافية في مختلف مناطق المملكة.';
                    ?>
                    <img src="<?php echo esc_url($logo_url); ?>" alt="VPS Logo" class="footer-logo">
                    <p><?php echo esc_html($footer_text); ?></p>
                </div>
                
                <div class="footer-col footer-col-links">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a></li>
                        <li><a href="#about">من نحن</a></li>
                        <li><a href="#services">خدماتنا</a></li>
                    </ul>
                </div>
                
                <div class="footer-col footer-col-links">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="#coverage">مناطق التغطية</a></li>
                        <li><a href="#contact">تواصل معنا</a></li>
                    </ul>
                </div>
                
                <div class="footer-col footer-col-contact">
                    <div class="newsletter">
                        <form action="#">
                            <div class="input-group">
                                <input type="email" placeholder="أدخل بريدك الالكتروني" required>
                                <button type="submit" aria-label="Subscribe">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="footer-contact-info">
                        <h3>تواصل معنا</h3>
                        <ul>
                            <?php 
                                $whatsapp_number = function_exists('get_field') && get_field('whatsapp_number', 'option') ? get_field('whatsapp_number', 'option') : '966506939654';
                                $whatsapp_link = "https://wa.me/" . $whatsapp_number;
                                $email = function_exists('get_field') && get_field('email_address', 'option') ? get_field('email_address', 'option') : 'care@vpsksa.com';
                                $address = function_exists('get_field') && get_field('physical_address', 'option') ? get_field('physical_address', 'option') : 'الرياض - حي النهضة';
                            ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
                                <a href="<?php echo esc_url($whatsapp_link); ?>" target="_blank"><span><?php echo esc_html($whatsapp_number); ?></span></a>
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                <span><?php echo esc_html($email); ?></span>
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                <span><?php echo esc_html($address); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="social-links">
                    <?php if(function_exists('have_rows') && have_rows('social_links', 'option')): 
                        while(have_rows('social_links', 'option')): the_row(); 
                            $url = get_sub_field('url');
                            $icon = get_sub_field('icon_svg'); // assuming raw SVG code
                    ?>
                        <a href="<?php echo esc_url($url); ?>" target="_blank" aria-label="Social Link">
                            <?php echo $icon; ?>
                        </a>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <!-- Fallback if ACF is not setup yet -->
                    <a href="#" aria-label="X (Twitter)">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="#" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.5 12 3.5 12 3.5s-7.505 0-9.377.55a3.016 3.016 0 0 0-2.122 2.136C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.55 9.376.55 9.376.55s7.505 0 9.377-.55a3.016 3.016 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="copyright">
                    <?php 
                        $copyright = function_exists('get_field') && get_field('footer_copyright', 'option') ? get_field('footer_copyright', 'option') : '© 2026 PARKSPOT INC. ALL RIGHTS RESERVED.';
                        echo esc_html($copyright); 
                    ?>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
