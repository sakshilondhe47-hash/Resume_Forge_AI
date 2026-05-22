<?php
require_once 'includes/config.php';

$page_title = 'AI-Powered Resume Builder';
include 'includes/header.php';
?>
<!-- Navigation -->
<nav class="navbar-modern sticky top-0 z-50 backdrop-blur-md">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <div class="navbar-brand flex items-center gap-2">
            <i class="fas fa-rocket text-blue-400 text-xl"></i>
            ResumeForge AI
        </div>
        <div class="hidden md:flex gap-8">
            <a href="#features" class="nav-link-modern">Features</a>
            <a href="#templates" class="nav-link-modern">Templates</a>
            <a href="#pricing" class="nav-link-modern">Pricing</a>
            <a href="#faq" class="nav-link-modern">FAQ</a>
        </div>
        <div class="flex gap-3">
            <a href="builder.php" class="btn-modern btn-secondary-modern hidden sm:inline-block">Sign In</a>
            <a href="builder.php" class="btn-modern btn-primary-modern">Start Building</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <div class="hero-content" data-aos="fade-up">
            <div class="inline-block mb-6 px-4 py-2 bg-blue-500 bg-opacity-10 rounded-full border border-blue-500 border-opacity-30">
                <span class="text-blue-400 text-sm font-semibold">
                    <i class="fas fa-sparkles mr-2"></i>
                    Powered by Advanced AI Technology
                </span>
            </div>

            <h1 class="hero-title mb-6">
                Build Your Perfect Resume
                <span class="text-gradient"> in Minutes</span>
            </h1>

            <p class="hero-subtitle">
                Create stunning, ATS-optimized resumes with AI assistance. Choose from professional templates, get real-time suggestions, and download your resume instantly.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="builder.php" class="btn-modern btn-primary-modern inline-flex items-center justify-center gap-2 text-lg px-8 py-3">
                    <i class="fas fa-play"></i> Start Free
                </a>
                <a href="#features" class="btn-modern btn-secondary-modern inline-flex items-center justify-center gap-2 text-lg px-8 py-3">
                    <i class="fas fa-arrow-down"></i> Learn More
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto mt-16">
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-400">50K+</div>
                    <div class="text-gray-400 text-sm mt-2">Resumes Created</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-400">98%</div>
                    <div class="text-gray-400 text-sm mt-2">ATS Pass Rate</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-400">4.9★</div>
                    <div class="text-gray-400 text-sm mt-2">User Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-24">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-4">Powerful Features for Success</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Everything you need to create a professional resume that gets you hired</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-icon">
                    <i class="fas fa-wand-magic-sparkles"></i>
                </div>
                <h3 class="feature-title">AI-Powered Enhancement</h3>
                <p class="feature-description">Get intelligent suggestions to improve bullet points, grammar, and overall content quality instantly.</p>
            </div>

            <!-- Feature 2 -->
            <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3 class="feature-title">Professional Templates</h3>
                <p class="feature-description">Choose from beautifully designed templates for different industries and career stages.</p>
            </div>

            <!-- Feature 3 -->
            <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="feature-title">Live Preview</h3>
                <p class="feature-description">See your resume update in real-time as you type with our advanced preview system.</p>
            </div>

            <!-- Feature 4 -->
            <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3 class="feature-title">ATS Optimization</h3>
                <p class="feature-description">Optimize your resume for Applicant Tracking Systems with AI-powered analysis.</p>
            </div>

            <!-- Feature 5 -->
            <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <h3 class="feature-title">Instant PDF Export</h3>
                <p class="feature-description">Download your perfectly formatted resume as PDF, instantly ready to send.</p>
            </div>

            <!-- Feature 6 -->
            <div class="glass-card feature-card" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-icon">
                    <i class="fas fa-cloud-arrow-down"></i>
                </div>
                <h3 class="feature-title">Cloud Storage</h3>
                <p class="feature-description">Save multiple versions of your resume and access them anywhere, anytime.</p>
            </div>
        </div>
    </div>
</section>

<!-- Templates Showcase -->
<section id="templates" class="py-24 bg-gradient-to-b from-transparent via-blue-500 via-opacity-5 to-transparent">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-4">Professional Templates</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Choose the perfect template for your career path</p>
        </div>

        <div class="template-grid">
            <!-- Academic Template -->
            <div class="glass-card template-card" data-aos="fade-up" data-aos-delay="0">
                <div class="template-preview">
                    <div class="font-bold text-white mb-3">Academic CV</div>
                    <div class="text-xs space-y-2">
                        <div class="font-semibold">Dr. Jane Smith</div>
                        <div>Ph.D. Computer Science</div>
                        <div class="mt-3 font-semibold">Education</div>
                        <div>Stanford University...</div>
                        <div class="mt-3 font-semibold">Publications</div>
                        <div>10+ Research Papers</div>
                    </div>
                </div>
                <div class="template-badge">Academic</div>
                <div class="template-overlay">
                    <span class="text-white font-semibold">Academic CV</span>
                    <button class="btn-modern btn-primary-modern" onclick="selectTemplate('academic')">
                        <i class="fas fa-arrow-right"></i> Use Template
                    </button>
                </div>
            </div>

            <!-- ATS Template -->
            <div class="glass-card template-card" data-aos="fade-up" data-aos-delay="100">
                <div class="template-preview">
                    <div class="font-bold text-white mb-3">ATS Resume</div>
                    <div class="text-xs space-y-2">
                        <div class="font-semibold">John Johnson</div>
                        <div>john@email.com | LinkedIn</div>
                        <div class="mt-3 font-semibold">Experience</div>
                        <div>Senior Developer at TechCorp</div>
                        <div class="mt-3 font-semibold">Skills</div>
                        <div>Python, JavaScript, React</div>
                    </div>
                </div>
                <div class="template-badge">ATS Optimized</div>
                <div class="template-overlay">
                    <span class="text-white font-semibold">ATS Resume</span>
                    <button class="btn-modern btn-primary-modern" onclick="selectTemplate('ats')">
                        <i class="fas fa-arrow-right"></i> Use Template
                    </button>
                </div>
            </div>

            <!-- Corporate Template -->
            <div class="glass-card template-card" data-aos="fade-up" data-aos-delay="200">
                <div class="template-preview">
                    <div class="font-bold text-white mb-3">Corporate Resume</div>
                    <div class="text-xs space-y-2">
                        <div class="font-semibold">Sarah Williams</div>
                        <div>Executive Profile</div>
                        <div class="mt-3 font-semibold">Leadership</div>
                        <div>Managed teams of 50+</div>
                        <div class="mt-3 font-semibold">Achievements</div>
                        <div>Increased revenue by 35%</div>
                    </div>
                </div>
                <div class="template-badge">Corporate</div>
                <div class="template-overlay">
                    <span class="text-white font-semibold">Corporate Resume</span>
                    <button class="btn-modern btn-primary-modern" onclick="selectTemplate('corporate')">
                        <i class="fas fa-arrow-right"></i> Use Template
                    </button>
                </div>
            </div>

            <!-- Developer Template -->
            <div class="glass-card template-card" data-aos="fade-up" data-aos-delay="300">
                <div class="template-preview">
                    <div class="font-bold text-white mb-3">Developer Resume</div>
                    <div class="text-xs space-y-2">
                        <div class="font-semibold">Alex Chen</div>
                        <div>Full Stack Developer</div>
                        <div class="mt-3 font-semibold">Projects</div>
                        <div>GitHub: 50+ repositories</div>
                        <div class="mt-3 font-semibold">Tech Stack</div>
                        <div>MERN, Python, DevOps</div>
                    </div>
                </div>
                <div class="template-badge">Developer</div>
                <div class="template-overlay">
                    <span class="text-white font-semibold">Developer Resume</span>
                    <button class="btn-modern btn-primary-modern" onclick="selectTemplate('developer')">
                        <i class="fas fa-arrow-right"></i> Use Template
                    </button>
                </div>
            </div>

            <!-- Creative Template -->
            <div class="glass-card template-card" data-aos="fade-up" data-aos-delay="400">
                <div class="template-preview">
                    <div class="font-bold text-white mb-3">Creative Resume</div>
                    <div class="text-xs space-y-2">
                        <div class="font-semibold">Emma Rodriguez</div>
                        <div>Creative Director</div>
                        <div class="mt-3 font-semibold">Expertise</div>
                        <div>UX/UI, Branding, Design</div>
                        <div class="mt-3 font-semibold">Portfolio</div>
                        <div>Award-winning designs</div>
                    </div>
                </div>
                <div class="template-badge">Creative</div>
                <div class="template-overlay">
                    <span class="text-white font-semibold">Creative Resume</span>
                    <button class="btn-modern btn-primary-modern" onclick="selectTemplate('creative')">
                        <i class="fas fa-arrow-right"></i> Use Template
                    </button>
                </div>
            </div>

            <!-- Research Template -->
            <div class="glass-card template-card" data-aos="fade-up" data-aos-delay="500">
                <div class="template-preview">
                    <div class="font-bold text-white mb-3">Research CV</div>
                    <div class="text-xs space-y-2">
                        <div class="font-semibold">Dr. Michael Brown</div>
                        <div>Research Scientist</div>
                        <div class="mt-3 font-semibold">Citations</div>
                        <div>500+ research citations</div>
                        <div class="mt-3 font-semibold">Grants</div>
                        <div>$2M+ in research funding</div>
                    </div>
                </div>
                <div class="template-badge">Research</div>
                <div class="template-overlay">
                    <span class="text-white font-semibold">Research CV</span>
                    <button class="btn-modern btn-primary-modern" onclick="selectTemplate('research')">
                        <i class="fas fa-arrow-right"></i> Use Template
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AI Features Section -->
<section class="py-24">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-4">AI-Powered Tools</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Advanced features to make your resume shine</p>
        </div>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- AI Bullet Points -->
            <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="0">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-lightbulb text-blue-400 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2">Smart Bullet Points</h3>
                        <p class="text-gray-400">Transform simple descriptions into impactful achievement statements using AI.</p>
                    </div>
                </div>
                <div class="bg-black bg-opacity-50 rounded-lg p-4 text-sm">
                    <div class="text-gray-500 mb-2">Input:</div>
                    <div class="text-blue-400 mb-4">"Made attendance system"</div>
                    <div class="text-gray-500 mb-2">AI Output:</div>
                    <div class="text-green-400">"Developed RFID-based attendance system improving efficiency by 80%"</div>
                </div>
            </div>

            <!-- ATS Optimization -->
            <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-purple-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-robot text-purple-400 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2">ATS Scoring</h3>
                        <p class="text-gray-400">Get real-time ATS compatibility scores and recommendations to optimize keywords.</p>
                    </div>
                </div>
                <div class="bg-black bg-opacity-50 rounded-lg p-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-400 text-sm">ATS Score</span>
                        <span class="text-green-400 font-bold">92/100</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-400 to-green-400 h-2 rounded-full" style="width: 92%"></div>
                    </div>
                </div>
            </div>

            <!-- Grammar & Tone -->
            <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-spell-check text-green-400 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2">Grammar & Tone</h3>
                        <p class="text-gray-400">Automatically fix grammar, improve tone, and enhance professional language.</p>
                    </div>
                </div>
                <div class="bg-black bg-opacity-50 rounded-lg p-4 text-sm space-y-2">
                    <div class="flex gap-2"><span class="text-green-400">✓</span> <span class="text-gray-400">Professional tone maintained</span></div>
                    <div class="flex gap-2"><span class="text-green-400">✓</span> <span class="text-gray-400">Grammar errors fixed: 2</span></div>
                    <div class="flex gap-2"><span class="text-green-400">✓</span> <span class="text-gray-400">Clarity improved</span></div>
                </div>
            </div>

            <!-- Keyword Suggestions -->
            <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 bg-yellow-500 bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-tags text-yellow-400 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-2">Keyword Suggestions</h3>
                        <p class="text-gray-400">Get AI recommendations for industry-specific keywords to include.</p>
                    </div>
                </div>
                <div class="bg-black bg-opacity-50 rounded-lg p-4">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-blue-500 bg-opacity-20 text-blue-400 rounded-full text-xs">Python</span>
                        <span class="px-3 py-1 bg-purple-500 bg-opacity-20 text-purple-400 rounded-full text-xs">AWS</span>
                        <span class="px-3 py-1 bg-green-500 bg-opacity-20 text-green-400 rounded-full text-xs">Leadership</span>
                        <span class="px-3 py-1 bg-pink-500 bg-opacity-20 text-pink-400 rounded-full text-xs">Agile</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-24 bg-gradient-to-b from-transparent via-purple-500 via-opacity-5 to-transparent">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-4">Simple, Transparent Pricing</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Choose the perfect plan for your needs</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <!-- Starter Plan -->
            <div class="glass-card pricing-card" data-aos="fade-up" data-aos-delay="0">
                <h3 class="pricing-title">Starter</h3>
                <div class="pricing-price">Free</div>
                <p class="text-gray-400 text-sm mb-6">Perfect to get started</p>
                <ul class="pricing-features">
                    <li>1 Resume</li>
                    <li>Basic Templates</li>
                    <li>PDF Export</li>
                    <li>Basic AI Suggestions</li>
                </ul>
                <button class="btn-modern btn-secondary-modern w-full">Get Started</button>
            </div>

            <!-- Pro Plan (Featured) -->
            <div class="glass-card pricing-card featured" data-aos="fade-up" data-aos-delay="100">
                <div class="badge">Most Popular</div>
                <h3 class="pricing-title">Professional</h3>
                <div class="pricing-price">$9.99</div>
                <p class="text-gray-400 text-sm mb-6">/month</p>
                <ul class="pricing-features">
                    <li>Unlimited Resumes</li>
                    <li>All Premium Templates</li>
                    <li>Advanced AI Tools</li>
                    <li>LaTeX Export</li>
                    <li>ATS Optimization</li>
                    <li>Priority Support</li>
                </ul>
                <button class="btn-modern btn-primary-modern w-full">Start Free Trial</button>
            </div>

            <!-- Enterprise Plan -->
            <div class="glass-card pricing-card" data-aos="fade-up" data-aos-delay="200">
                <h3 class="pricing-title">Enterprise</h3>
                <div class="pricing-price">$24.99</div>
                <p class="text-gray-400 text-sm mb-6">/month</p>
                <ul class="pricing-features">
                    <li>Everything in Pro</li>
                    <li>Custom Templates</li>
                    <li>API Access</li>
                    <li>Team Collaboration</li>
                    <li>Advanced Analytics</li>
                    <li>Dedicated Support</li>
                </ul>
                <button class="btn-modern btn-secondary-modern w-full">Contact Sales</button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-24">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-4">Frequently Asked Questions</h2>
            <p class="text-gray-400">Find answers to common questions</p>
        </div>

        <div class="space-y-4">
            <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="0">
                <button class="w-full text-left flex justify-between items-center faq-toggle" onclick="toggleFAQ(this)">
                    <span class="font-semibold">Is my resume data secure?</span>
                    <i class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div class="faq-content hidden mt-4 text-gray-400">
                    Yes, we use industry-standard encryption and secure servers to protect your data. All resumes are encrypted and backed up regularly.
                </div>
            </div>

            <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="100">
                <button class="w-full text-left flex justify-between items-center faq-toggle" onclick="toggleFAQ(this)">
                    <span class="font-semibold">Can I export to LaTeX format?</span>
                    <i class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div class="faq-content hidden mt-4 text-gray-400">
                    Yes! Professional and Enterprise plans include LaTeX export with automatic formatting and compilation.
                </div>
            </div>

            <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="200">
                <button class="w-full text-left flex justify-between items-center faq-toggle" onclick="toggleFAQ(this)">
                    <span class="font-semibold">How does the AI enhancement work?</span>
                    <i class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div class="faq-content hidden mt-4 text-gray-400">
                    Our AI analyzes your bullet points and suggests improvements for impact, clarity, and ATS optimization. Suggestions are tailored to your industry.
                </div>
            </div>

            <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="300">
                <button class="w-full text-left flex justify-between items-center faq-toggle" onclick="toggleFAQ(this)">
                    <span class="font-semibold">Can I cancel anytime?</span>
                    <i class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div class="faq-content hidden mt-4 text-gray-400">
                    Yes, no contracts or commitments. Cancel your subscription anytime from your account settings.
                </div>
            </div>

            <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="400">
                <button class="w-full text-left flex justify-between items-center faq-toggle" onclick="toggleFAQ(this)">
                    <span class="font-semibold">Is there a free trial?</span>
                    <i class="fas fa-chevron-down transition-transform"></i>
                </button>
                <div class="faq-content hidden mt-4 text-gray-400">
                    Yes! Get 14 days free trial of Professional plan with full access to all premium features.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-gradient-to-r from-blue-500 bg-opacity-10 via-purple-500 via-opacity-10 to-pink-500 bg-opacity-10 border-t border-blue-500 border-opacity-20">
    <div class="container mx-auto px-4 max-w-4xl text-center">
        <div data-aos="fade-up">
            <h2 class="text-4xl font-bold mb-6">Ready to Build Your Resume?</h2>
            <p class="text-gray-400 text-lg mb-8">Start for free and see why thousands choose ResumeForge AI</p>
            <a href="builder.php" class="btn-modern btn-primary-modern inline-block text-lg px-8 py-4">
                <i class="fas fa-rocket"></i> Start Building Now
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>

<script>
// Template selection
function selectTemplate(template) {
    localStorage.setItem('selectedTemplate', template);
    window.location.href = 'builder.php';
}

// FAQ Toggle
function toggleFAQ(btn) {
    const content = btn.nextElementSibling;
    const icon = btn.querySelector('i');
    
    content.classList.toggle('hidden');
    icon.style.transform = content.classList.contains('hidden') ? 'rotate(0)' : 'rotate(180deg)';
}
</script>
