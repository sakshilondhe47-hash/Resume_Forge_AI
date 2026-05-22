<?php
$page_title = 'Resume Templates';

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
        <h1 class="text-4xl font-bold mb-4">Professional Resume Templates</h1>
        <p class="text-gray-400 text-lg">Choose the perfect template for your career and industry</p>
    </div>

    <!-- Category Filters -->
    <div class="flex justify-center gap-4 mb-16 flex-wrap" data-aos="fade-up" data-aos-delay="100">
        <button type="button" data-filter="all" class="template-filter px-4 py-2 rounded-full bg-blue-500 bg-opacity-20 text-blue-400 border border-blue-500 border-opacity-30 cursor-pointer hover:bg-opacity-30 transition">
            <i class="fas fa-th"></i> All
        </button>
        <button type="button" data-filter="academic" class="template-filter px-4 py-2 rounded-full bg-gray-600 bg-opacity-20 text-gray-400 border border-gray-600 border-opacity-30 cursor-pointer hover:bg-opacity-30 transition">
            <i class="fas fa-graduation-cap"></i> Academic
        </button>
        <button type="button" data-filter="corporate" class="template-filter px-4 py-2 rounded-full bg-gray-600 bg-opacity-20 text-gray-400 border border-gray-600 border-opacity-30 cursor-pointer hover:bg-opacity-30 transition">
            <i class="fas fa-building"></i> Corporate
        </button>
        <button type="button" data-filter="developer" class="template-filter px-4 py-2 rounded-full bg-gray-600 bg-opacity-20 text-gray-400 border border-gray-600 border-opacity-30 cursor-pointer hover:bg-opacity-30 transition">
            <i class="fas fa-laptop-code"></i> Developer
        </button>
        <button type="button" data-filter="creative" class="template-filter px-4 py-2 rounded-full bg-gray-600 bg-opacity-20 text-gray-400 border border-gray-600 border-opacity-30 cursor-pointer hover:bg-opacity-30 transition">
            <i class="fas fa-palette"></i> Creative
        </button>
    </div>

    <!-- Templates Grid -->
    <div class="grid md:grid-cols-3 gap-8 mb-16">
        <!-- Academic Template -->
        <div class="glass-card overflow-hidden group template-card-item" data-category="academic" data-aos="fade-up" data-aos-delay="0">
            <div class="aspect-video bg-gradient-to-br from-blue-900 to-blue-800 flex items-center justify-center text-center p-8 relative overflow-hidden">
                <div class="text-white z-10">
                    <div class="text-4xl font-bold mb-2">CV</div>
                    <div class="text-sm text-blue-200">Academic Style</div>
                </div>
                <div class="absolute inset-0 opacity-20 group-hover:opacity-40 transition" style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%); animation: shimmer 3s infinite;"></div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-white">Academic CV</h3>
                <p class="text-gray-400 text-sm mb-4">Perfect for researchers, professors, and academic positions. Emphasizes publications and research.</p>
                <div class="flex gap-3">
                    <button onclick="useTemplate('academic')" class="flex-1 btn-modern btn-primary-modern text-sm">
                        <i class="fas fa-check"></i> Use This
                    </button>
                    <button onclick="previewTemplate('academic')" class="flex-1 btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                </div>
            </div>
        </div>

        <!-- ATS Template -->
        <div class="glass-card overflow-hidden group template-card-item" data-category="corporate" data-aos="fade-up" data-aos-delay="100">
            <div class="aspect-video bg-gradient-to-br from-green-900 to-green-800 flex items-center justify-center text-center p-8 relative overflow-hidden">
                <div class="text-white z-10">
                    <div class="text-4xl font-bold mb-2"><i class="fas fa-check"></i></div>
                    <div class="text-sm text-green-200">ATS Optimized</div>
                </div>
                <div class="absolute inset-0 opacity-20 group-hover:opacity-40 transition" style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%); animation: shimmer 3s infinite;"></div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-white">ATS Resume</h3>
                <p class="text-gray-400 text-sm mb-4">Clean and simple format designed to pass Applicant Tracking Systems. Highly scannable.</p>
                <div class="flex gap-3">
                    <button onclick="useTemplate('ats')" class="flex-1 btn-modern btn-primary-modern text-sm">
                        <i class="fas fa-check"></i> Use This
                    </button>
                    <button onclick="previewTemplate('ats')" class="flex-1 btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                </div>
            </div>
        </div>

        <!-- Corporate Template -->
        <div class="glass-card overflow-hidden group template-card-item" data-category="corporate" data-aos="fade-up" data-aos-delay="200">
            <div class="aspect-video bg-gradient-to-br from-purple-900 to-purple-800 flex items-center justify-center text-center p-8 relative overflow-hidden">
                <div class="text-white z-10">
                    <div class="text-4xl font-bold mb-2"><i class="fas fa-chart-line"></i></div>
                    <div class="text-sm text-purple-200">Professional</div>
                </div>
                <div class="absolute inset-0 opacity-20 group-hover:opacity-40 transition" style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%); animation: shimmer 3s infinite;"></div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-white">Corporate Resume</h3>
                <p class="text-gray-400 text-sm mb-4">Modern and professional design for corporate and management positions. Executive-focused.</p>
                <div class="flex gap-3">
                    <button onclick="useTemplate('corporate')" class="flex-1 btn-modern btn-primary-modern text-sm">
                        <i class="fas fa-check"></i> Use This
                    </button>
                    <button onclick="previewTemplate('corporate')" class="flex-1 btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                </div>
            </div>
        </div>

        <!-- Developer Template -->
        <div class="glass-card overflow-hidden group template-card-item" data-category="developer" data-aos="fade-up" data-aos-delay="300">
            <div class="aspect-video bg-gradient-to-br from-orange-900 to-orange-800 flex items-center justify-center text-center p-8 relative overflow-hidden">
                <div class="text-white z-10">
                    <div class="text-4xl font-bold mb-2">&lt;/&gt;</div>
                    <div class="text-sm text-orange-200">Developer Focused</div>
                </div>
                <div class="absolute inset-0 opacity-20 group-hover:opacity-40 transition" style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%); animation: shimmer 3s infinite;"></div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-white">Developer Resume</h3>
                <p class="text-gray-400 text-sm mb-4">Designed for software engineers and developers. Highlights projects, GitHub, and technical skills.</p>
                <div class="flex gap-3">
                    <button onclick="useTemplate('developer')" class="flex-1 btn-modern btn-primary-modern text-sm">
                        <i class="fas fa-check"></i> Use This
                    </button>
                    <button onclick="previewTemplate('developer')" class="flex-1 btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                </div>
            </div>
        </div>

        <!-- Creative Template -->
        <div class="glass-card overflow-hidden group template-card-item" data-category="creative" data-aos="fade-up" data-aos-delay="400">
            <div class="aspect-video bg-gradient-to-br from-pink-900 to-pink-800 flex items-center justify-center text-center p-8 relative overflow-hidden">
                <div class="text-white z-10">
                    <div class="text-4xl font-bold mb-2"><i class="fas fa-star"></i></div>
                    <div class="text-sm text-pink-200">Creative Design</div>
                </div>
                <div class="absolute inset-0 opacity-20 group-hover:opacity-40 transition" style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%); animation: shimmer 3s infinite;"></div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-white">Creative Resume</h3>
                <p class="text-gray-400 text-sm mb-4">Stylish and modern design for creative professionals. Showcases design and visual skills.</p>
                <div class="flex gap-3">
                    <button onclick="useTemplate('creative')" class="flex-1 btn-modern btn-primary-modern text-sm">
                        <i class="fas fa-check"></i> Use This
                    </button>
                    <button onclick="previewTemplate('creative')" class="flex-1 btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                </div>
            </div>
        </div>

        <!-- Research Template -->
        <div class="glass-card overflow-hidden group template-card-item" data-category="academic" data-aos="fade-up" data-aos-delay="500">
            <div class="aspect-video bg-gradient-to-br from-indigo-900 to-indigo-800 flex items-center justify-center text-center p-8 relative overflow-hidden">
                <div class="text-white z-10">
                    <div class="text-4xl font-bold mb-2"><i class="fas fa-flask"></i></div>
                    <div class="text-sm text-indigo-200">Research Style</div>
                </div>
                <div class="absolute inset-0 opacity-20 group-hover:opacity-40 transition" style="background: linear-gradient(45deg, transparent 30%, white 50%, transparent 70%); animation: shimmer 3s infinite;"></div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 text-white">Research CV</h3>
                <p class="text-gray-400 text-sm mb-4">Designed for researchers and scientists. Emphasizes publications, citations, and grants.</p>
                <div class="flex gap-3">
                    <button onclick="useTemplate('research')" class="flex-1 btn-modern btn-primary-modern text-sm">
                        <i class="fas fa-check"></i> Use This
                    </button>
                    <button onclick="previewTemplate('research')" class="flex-1 btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-eye"></i> Preview
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Comparison -->
    <section class="mb-16" data-aos="fade-up">
        <h2 class="text-2xl font-bold mb-8 text-center">Template Features Comparison</h2>
        <div class="glass-card overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-700">
                    <tr>
                        <th class="p-4 text-left">Feature</th>
                        <th class="p-4 text-center">Academic</th>
                        <th class="p-4 text-center">ATS</th>
                        <th class="p-4 text-center">Corporate</th>
                        <th class="p-4 text-center">Developer</th>
                        <th class="p-4 text-center">Creative</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-700">
                        <td class="p-4">Color Scheme</td>
                        <td class="p-4 text-center"><span class="text-blue-400">Professional</span></td>
                        <td class="p-4 text-center"><span class="text-green-400">Minimal</span></td>
                        <td class="p-4 text-center"><span class="text-purple-400">Modern</span></td>
                        <td class="p-4 text-center"><span class="text-orange-400">Bold</span></td>
                        <td class="p-4 text-center"><span class="text-pink-400">Vibrant</span></td>
                    </tr>
                    <tr class="border-b border-gray-700">
                        <td class="p-4">ATS Friendly</td>
                        <td class="p-4 text-center">Yes</td>
                        <td class="p-4 text-center">Best</td>
                        <td class="p-4 text-center">Yes</td>
                        <td class="p-4 text-center">Strong</td>
                        <td class="p-4 text-center">Yes</td>
                    </tr>
                    <tr class="border-b border-gray-700">
                        <td class="p-4">Customizable</td>
                        <td class="p-4 text-center">Yes</td>
                        <td class="p-4 text-center">Limited</td>
                        <td class="p-4 text-center">Yes</td>
                        <td class="p-4 text-center">Yes</td>
                        <td class="p-4 text-center">Yes</td>
                    </tr>
                    <tr>
                        <td class="p-4">Best For</td>
                        <td class="p-4 text-center text-gray-400 text-xs">Academia</td>
                        <td class="p-4 text-center text-gray-400 text-xs">Corporate</td>
                        <td class="p-4 text-center text-gray-400 text-xs">Executives</td>
                        <td class="p-4 text-center text-gray-400 text-xs">Tech</td>
                        <td class="p-4 text-center text-gray-400 text-xs">Design</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<style>
@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
</style>

<script>
function useTemplate(template) {
    localStorage.setItem('selectedTemplate', template);
    window.location.href = 'builder.php?template=' + template;
}

function previewTemplate(template) {
    window.open('preview.php?template=' + template + '&demo=1', '_blank');
}

document.querySelectorAll('.template-filter').forEach((button) => {
    button.addEventListener('click', () => {
        const filter = button.dataset.filter;

        document.querySelectorAll('.template-filter').forEach((item) => {
            item.classList.remove('bg-blue-500', 'text-blue-400', 'border-blue-500');
            item.classList.add('bg-gray-600', 'text-gray-400', 'border-gray-600');
        });

        button.classList.remove('bg-gray-600', 'text-gray-400', 'border-gray-600');
        button.classList.add('bg-blue-500', 'text-blue-400', 'border-blue-500');

        document.querySelectorAll('.template-card-item').forEach((card) => {
            card.style.display = filter === 'all' || card.dataset.category === filter ? '' : 'none';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
