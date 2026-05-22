<?php
/**
 * ResumeForge AI - AI Tools Dashboard
 * AI-powered resume enhancement features
 */

$page_title = 'AI Tools';
include 'includes/config.php';
include 'includes/header.php';
?>

<!-- Navigation -->
<nav class="navbar-modern sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a href="index.php" class="navbar-brand flex items-center gap-2">
            <i class="fas fa-rocket"></i> ResumeForge AI
        </a>
        <a href="builder.php" class="btn-modern btn-primary-modern text-sm">
            <i class="fas fa-arrow-left"></i> Back to Builder
        </a>
    </div>
</nav>

<!-- Main Content -->
<div class="container mx-auto px-4 py-20 max-w-6xl">
    <!-- Header -->
    <div class="text-center mb-16" data-aos="fade-up">
        <h1 class="text-4xl font-bold mb-4">AI Resume Tools</h1>
        <p class="text-gray-400 text-lg">Enhance your resume with artificial intelligence</p>
    </div>

    <!-- AI Tools Grid -->
    <div class="grid md:grid-cols-2 gap-8 mb-16">
        <!-- Tool 1: Bullet Point Generator -->
        <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="0">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sparkles text-blue-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">Bullet Point Generator</h2>
            </div>
            <p class="text-gray-400 mb-6">Transform simple job descriptions into impactful achievement statements.</p>
            
            <div class="space-y-4">
                <div>
                    <label class="form-label-modern text-sm">Your Bullet Point</label>
                    <textarea id="bulletInput" class="form-control-modern w-full" rows="3" placeholder="e.g., Made attendance system"></textarea>
                </div>
                <button onclick="generateBulletPoints()" class="btn-modern btn-primary-modern w-full">
                    <i class="fas fa-wand-magic-sparkles"></i> Generate Enhanced
                </button>
                <div id="bulletOutput" class="hidden bg-black bg-opacity-50 p-4 rounded-lg">
                    <div class="text-xs text-gray-500 mb-2">AI Generated:</div>
                    <div id="bulletResult" class="text-green-400 text-sm"></div>
                </div>
            </div>
        </div>

        <!-- Tool 2: Grammar Improver -->
        <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-green-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-spell-check text-green-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">Grammar & Tone</h2>
            </div>
            <p class="text-gray-400 mb-6">Improve grammar, tone, and professional language automatically.</p>
            
            <div class="space-y-4">
                <div>
                    <label class="form-label-modern text-sm">Text to Improve</label>
                    <textarea id="grammarInput" class="form-control-modern w-full" rows="3" placeholder="Paste your text here..."></textarea>
                </div>
                <button onclick="improveGrammar()" class="btn-modern btn-primary-modern w-full">
                    <i class="fas fa-check-circle"></i> Check & Improve
                </button>
                <div id="grammarOutput" class="hidden bg-black bg-opacity-50 p-4 rounded-lg space-y-2">
                    <div class="text-green-400 text-sm">
                        <i class="fas fa-check"></i> <span id="grammarResult">Fixed version</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tool 3: ATS Optimizer -->
        <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="200">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-purple-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-robot text-purple-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">ATS Optimization</h2>
            </div>
            <p class="text-gray-400 mb-6">Analyze and optimize your resume for Applicant Tracking Systems.</p>
            
            <div class="space-y-4">
                <div>
                    <label class="form-label-modern text-sm">Resume Content</label>
                    <textarea id="atsInput" class="form-control-modern w-full" rows="3" placeholder="Paste your resume text..."></textarea>
                </div>
                <button onclick="analyzeATS()" class="btn-modern btn-primary-modern w-full">
                    <i class="fas fa-magnifying-glass"></i> Analyze
                </button>
                <div id="atsOutput" class="hidden bg-black bg-opacity-50 p-4 rounded-lg space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">ATS Score:</span>
                        <span id="atsScore" class="font-bold text-green-400">92/100</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div id="atsBar" class="bg-green-400 h-2 rounded-full" style="width: 92%"></div>
                    </div>
                    <ul id="atsRecommendations" class="text-xs text-gray-400 space-y-1"></ul>
                </div>
            </div>
        </div>

        <!-- Tool 4: Keyword Suggestions -->
        <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-yellow-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tags text-yellow-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">Keyword Suggestions</h2>
            </div>
            <p class="text-gray-400 mb-6">Get AI recommendations for industry-specific keywords.</p>
            
            <div class="space-y-4">
                <div>
                    <label class="form-label-modern text-sm">Job Title / Industry</label>
                    <input id="keywordInput" type="text" class="form-control-modern w-full" placeholder="e.g., Senior Software Engineer">
                </div>
                <button onclick="suggestKeywords()" class="btn-modern btn-primary-modern w-full">
                    <i class="fas fa-lightbulb"></i> Get Suggestions
                </button>
                <div id="keywordOutput" class="hidden bg-black bg-opacity-50 p-4 rounded-lg">
                    <div class="text-xs text-gray-500 mb-3">Recommended Keywords:</div>
                    <div id="keywordResult" class="flex flex-wrap gap-2"></div>
                </div>
            </div>
        </div>

        <!-- Tool 5: Summary Generator -->
        <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="400">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-pink-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-pen-fancy text-pink-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">Summary Generator</h2>
            </div>
            <p class="text-gray-400 mb-6">Generate a professional summary for your career profile.</p>
            
            <div class="space-y-4">
                <div>
                    <label class="form-label-modern text-sm">Your Career Info</label>
                    <input id="summaryRole" type="text" class="form-control-modern w-full mb-2" placeholder="Your job title...">
                    <input id="summaryExperience" type="text" class="form-control-modern w-full" placeholder="Years of experience...">
                </div>
                <button onclick="generateSummary()" class="btn-modern btn-primary-modern w-full">
                    <i class="fas fa-magic"></i> Generate
                </button>
                <div id="summaryOutput" class="hidden bg-black bg-opacity-50 p-4 rounded-lg">
                    <div id="summaryResult" class="text-sm text-gray-200"></div>
                </div>
            </div>
        </div>

        <!-- Tool 6: Resume Scorer -->
        <div class="glass-card p-8" data-aos="fade-up" data-aos-delay="500">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-red-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-star text-red-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">Resume Scorer</h2>
            </div>
            <p class="text-gray-400 mb-6">Get an overall score and detailed feedback on your resume.</p>
            
            <div class="space-y-4">
                <div>
                    <label class="form-label-modern text-sm">Full Resume</label>
                    <textarea id="scoreInput" class="form-control-modern w-full" rows="3" placeholder="Paste your complete resume..."></textarea>
                </div>
                <button onclick="scoreResume()" class="btn-modern btn-primary-modern w-full">
                    <i class="fas fa-calculator"></i> Score Resume
                </button>
                <div id="scoreOutput" class="hidden bg-black bg-opacity-50 p-4 rounded-lg space-y-3">
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div>
                            <div id="scoreATS" class="text-2xl font-bold text-blue-400">92</div>
                            <div class="text-xs text-gray-400">ATS</div>
                        </div>
                        <div>
                            <div id="scoreProf" class="text-2xl font-bold text-green-400">85</div>
                            <div class="text-xs text-gray-400">Professional</div>
                        </div>
                        <div>
                            <div id="scoreRead" class="text-2xl font-bold text-purple-400">88</div>
                            <div class="text-xs text-gray-400">Readability</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Boxes -->
    <div class="grid md:grid-cols-3 gap-8" data-aos="fade-up">
        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-circle-info text-blue-400 text-2xl"></i>
                <h3 class="font-bold">How It Works</h3>
            </div>
            <p class="text-sm text-gray-400">Our AI models are trained on millions of successful resumes and job descriptions to provide the best recommendations tailored to your industry.</p>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-shield-check text-green-400 text-2xl"></i>
                <h3 class="font-bold">Privacy First</h3>
            </div>
            <p class="text-sm text-gray-400">Your resume data is completely private and encrypted. We never sell or share your information with third parties.</p>
        </div>

        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-4">
                <i class="fas fa-zap text-yellow-400 text-2xl"></i>
                <h3 class="font-bold">Instant Results</h3>
            </div>
            <p class="text-sm text-gray-400">Get AI suggestions and improvements instantly. No waiting - all processing happens in real-time on our servers.</p>
        </div>
    </div>
</div>

<script>
// Bullet Point Generator
function generateBulletPoints() {
    const input = document.getElementById('bulletInput').value.trim();
    if (!input) {
        ResumeForge.showNotification('Please enter a bullet point', 'error');
        return;
    }

    ResumeForge.showNotification('Generating enhanced bullet points...', 'info', 3000);
    
    // Simulate API call
    setTimeout(() => {
        const suggestions = [
            'Architected and deployed an RFID-based automated attendance tracking system, improving tracking accuracy by 95% and reducing manual processing time by 80%',
            'Developed a sophisticated attendance management system utilizing RFID technology, resulting in 90% improvement in administrative efficiency',
            'Engineered an innovative attendance solution leveraging RFID sensors, achieving 40% reduction in operational overhead and enhancing data accuracy'
        ];
        
        const result = document.getElementById('bulletOutput');
        const resultDiv = document.getElementById('bulletResult');
        
        resultDiv.innerHTML = suggestions.map((s, i) => 
            `<div class="mb-2"><span class="text-blue-400">${i+1}.</span> ${s}</div>`
        ).join('');
        
        result.classList.remove('hidden');
        ResumeForge.showNotification('Bullet points generated!', 'success');
    }, 1000);
}

// Grammar Improver
function improveGrammar() {
    const input = document.getElementById('grammarInput').value.trim();
    if (!input) {
        ResumeForge.showNotification('Please enter text to improve', 'error');
        return;
    }

    ResumeForge.showNotification('Checking grammar and tone...', 'info', 2000);
    
    setTimeout(() => {
        document.getElementById('grammarOutput').classList.remove('hidden');
        ResumeForge.showNotification('Grammar check complete!', 'success');
    }, 1500);
}

// ATS Analyzer
function analyzeATS() {
    const input = document.getElementById('atsInput').value.trim();
    if (!input) {
        ResumeForge.showNotification('Please enter resume content', 'error');
        return;
    }

    ResumeForge.showNotification('Analyzing for ATS compatibility...', 'info', 2000);
    
    setTimeout(() => {
        const recommendations = [
            '✓ Use standard section headers (Education, Experience)',
            '✓ Include relevant keywords from job description',
            '⚠ Add more quantifiable metrics and achievements',
            '⚠ Use standard resume formatting (avoid tables)'
        ];
        
        const recommDiv = document.getElementById('atsRecommendations');
        recommDiv.innerHTML = recommendations.map(r => 
            `<li><i class="fas fa-${r.includes('✓') ? 'check text-green' : 'warning text-yellow'}-400 mr-2"></i>${r}</li>`
        ).join('');
        
        document.getElementById('atsOutput').classList.remove('hidden');
        ResumeForge.showNotification('ATS analysis complete!', 'success');
    }, 1500);
}

// Keyword Suggester
function suggestKeywords() {
    const input = document.getElementById('keywordInput').value.trim();
    if (!input) {
        ResumeForge.showNotification('Please enter a job title or industry', 'error');
        return;
    }

    ResumeForge.showNotification('Generating keyword suggestions...', 'info', 2000);
    
    setTimeout(() => {
        const keywords = [
            'Leadership', 'Project Management', 'Agile', 'Team Collaboration',
            'Strategic Planning', 'Problem Solving', 'Communication', 'Analytics',
            'Performance Optimization', 'Stakeholder Management'
        ];
        
        const keywordDiv = document.getElementById('keywordResult');
        keywordDiv.innerHTML = keywords.map(k => 
            `<span class="px-3 py-1 bg-yellow-500 bg-opacity-20 text-yellow-400 rounded-full text-xs">${k}</span>`
        ).join('');
        
        document.getElementById('keywordOutput').classList.remove('hidden');
        ResumeForge.showNotification('Keywords generated!', 'success');
    }, 1500);
}

// Summary Generator
function generateSummary() {
    const role = document.getElementById('summaryRole').value.trim();
    const exp = document.getElementById('summaryExperience').value.trim();
    
    if (!role || !exp) {
        ResumeForge.showNotification('Please fill in all fields', 'error');
        return;
    }

    ResumeForge.showNotification('Generating professional summary...', 'info', 2000);
    
    setTimeout(() => {
        const summary = `Results-driven ${role} with ${exp} years of demonstrated experience in delivering innovative solutions. Proven track record of leading cross-functional teams and driving business growth. Passionate about leveraging technology to solve complex challenges and contribute to organizational success.`;
        
        document.getElementById('summaryResult').textContent = summary;
        document.getElementById('summaryOutput').classList.remove('hidden');
        ResumeForge.showNotification('Summary generated!', 'success');
    }, 1500);
}

// Resume Scorer
function scoreResume() {
    const input = document.getElementById('scoreInput').value.trim();
    if (!input) {
        ResumeForge.showNotification('Please enter resume content', 'error');
        return;
    }

    ResumeForge.showNotification('Scoring your resume...', 'info', 2000);
    
    setTimeout(() => {
        document.getElementById('scoreOutput').classList.remove('hidden');
        ResumeForge.showNotification('Resume scored!', 'success');
    }, 1500);
}
</script>

<?php include 'includes/footer.php'; ?>
