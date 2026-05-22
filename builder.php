<?php
/**
 * ResumeForge AI - Resume Builder
 * Main resume editing interface with live preview
 */
$page_title = 'Resume Builder';

include 'includes/config.php';
include 'includes/helpers.php';
include 'includes/database.php';
include 'includes/header.php';

// Generate new resume or get existing
$resume_id = isset($_GET['id']) ? intval($_GET['id']) : generateResumeId();
$template = validateTemplate($_GET['template'] ?? 'corporate');
$resume_data = [];

// Get existing resume data if editing
if (is_numeric($resume_id)) {
    $resume_data = getResumeData($conn, $resume_id);
}
?>

<!-- Dashboard Wrapper -->
<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-rocket"></i> ResumeForge
        </div>

        <ul class="sidebar-menu">
            <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="#" onclick="scrollToSection('personal')"><i class="fas fa-user"></i> Personal</a></li>
            <li><a href="#" onclick="scrollToSection('education')"><i class="fas fa-graduation-cap"></i> Education</a></li>
            <li><a href="#" onclick="scrollToSection('experience')"><i class="fas fa-briefcase"></i> Experience</a></li>
            <li><a href="#" onclick="scrollToSection('projects')"><i class="fas fa-code"></i> Projects</a></li>
            <li><a href="#" onclick="scrollToSection('skills')"><i class="fas fa-star"></i> Skills</a></li>
            <li><a href="#" onclick="scrollToSection('certifications')"><i class="fas fa-certificate"></i> Certifications</a></li>
            <li><a href="ai-tools.php"><i class="fas fa-wand-magic-sparkles"></i> AI Tools</a></li>
        </ul>

        <hr class="border-gray-700 my-6">

        <div class="space-y-3">
            <button class="w-full btn-modern btn-primary-modern text-sm" onclick="saveResume()">
                <i class="fas fa-cloud-arrow-up"></i> Save Resume
            </button>
            <button class="w-full btn-modern btn-secondary-modern text-sm" onclick="generatePDF()">
                <i class="fas fa-file-pdf"></i> Generate PDF
            </button>
            <button class="w-full btn-modern btn-secondary-modern text-sm" onclick="showPreview()">
                <i class="fas fa-eye"></i> Preview
            </button>
        </div>

        <hr class="border-gray-700 my-6">

        <div class="text-xs text-gray-500">
            <div class="mb-3">Resume ID: <code class="text-blue-400"><?php echo htmlspecialchars($resume_id); ?></code></div>
            <div>Template: <strong class="capitalize text-blue-400"><?php echo htmlspecialchars($template); ?></strong></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-main">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Resume Builder</h1>
                    <p class="text-gray-400">Complete your resume step by step</p>
                </div>
                <div class="flex gap-3">
                    <a href="templates.php" class="btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-palette"></i> Change Template
                    </a>
                    <a href="index.php" class="btn-modern btn-secondary-modern text-sm">
                        <i class="fas fa-home"></i> Back Home
                    </a>
                </div>
            </div>

            <!-- Progress Indicator -->
            <div class="glass-card p-6 mb-8">
                <div class="flex justify-between text-xs text-gray-400 mb-3">
                    <span>Resume Progress</span>
                    <span id="progress-percent">0%</span>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div id="progress-bar" class="bg-gradient-to-r from-blue-400 to-purple-400 h-2 rounded-full transition-all" style="width: 0%"></div>
                </div>
            </div>

            <!-- Main Form -->
            <form id="resumeForm" class="space-y-8">
                <!-- Personal Information Section -->
                <section id="personal" class="form-section scroll-mt-20">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <h2 class="section-title">Personal Information</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="form-floating-modern">
                            <input type="text" class="form-control-modern w-full" id="fullName" name="fullName" placeholder="Full Name" value="<?php echo isset($resume_data['personal']['full_name']) ? htmlspecialchars($resume_data['personal']['full_name']) : ''; ?>" required>
                            <label for="fullName">Full Name</label>
                        </div>

                        <div class="form-floating-modern">
                            <input type="email" class="form-control-modern w-full" id="email" name="email" placeholder="Email" value="<?php echo isset($resume_data['personal']['email']) ? htmlspecialchars($resume_data['personal']['email']) : ''; ?>" required>
                            <label for="email">Email Address</label>
                        </div>

                        <div class="form-floating-modern">
                            <input type="tel" class="form-control-modern w-full" id="phone" name="phone" placeholder="Phone" value="<?php echo isset($resume_data['personal']['phone']) ? htmlspecialchars($resume_data['personal']['phone']) : ''; ?>">
                            <label for="phone">Phone Number</label>
                        </div>

                        <div class="form-floating-modern">
                            <input type="url" class="form-control-modern w-full" id="linkedin" name="linkedin" placeholder="LinkedIn" value="<?php echo isset($resume_data['personal']['linkedin']) ? htmlspecialchars($resume_data['personal']['linkedin']) : ''; ?>">
                            <label for="linkedin">LinkedIn URL</label>
                        </div>

                        <div class="form-floating-modern">
                            <input type="url" class="form-control-modern w-full" id="github" name="github" placeholder="GitHub" value="<?php echo isset($resume_data['personal']['github']) ? htmlspecialchars($resume_data['personal']['github']) : ''; ?>">
                            <label for="github">GitHub URL</label>
                        </div>

                        <div class="form-floating-modern">
                            <input type="url" class="form-control-modern w-full" id="portfolio" name="portfolio" placeholder="Portfolio" value="<?php echo isset($resume_data['personal']['portfolio']) ? htmlspecialchars($resume_data['personal']['portfolio']) : ''; ?>">
                            <label for="portfolio">Portfolio Website</label>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="form-label-modern">Professional Summary</label>
                        <textarea class="form-control-modern w-full" id="summary" name="summary" rows="4" placeholder="Brief overview of your professional background and goals"><?php echo isset($resume_data['personal']['professional_summary']) ? htmlspecialchars($resume_data['personal']['professional_summary']) : ''; ?></textarea>
                    </div>
                </section>

                <!-- Education Section -->
                <section id="education" class="form-section scroll-mt-20">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h2 class="section-title">Education</h2>
                        <button type="button" class="btn-icon btn-primary-modern ml-auto" data-add-field="education" onclick="ResumeForge.addDynamicField('education')">
                            <i class="fas fa-plus text-sm"></i>
                        </button>
                    </div>

                    <div data-education-container class="space-y-6">
                        <!-- Template for cloning -->
                        <div data-education-template style="display: none;" data-field>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" id="degree_" placeholder="Degree" value="">
                                    <label for="degree_">Degree</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" id="university_" placeholder="University" value="">
                                    <label for="university_">University/College</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="number" class="form-control-modern w-full" id="startYear_" placeholder="Start Year" value="">
                                    <label for="startYear_">Start Year</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="number" class="form-control-modern w-full" id="endYear_" placeholder="End Year" value="">
                                    <label for="endYear_">End Year</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" id="cgpa_" placeholder="CGPA" value="">
                                    <label for="cgpa_">CGPA/Percentage</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" id="thesis_" placeholder="Thesis Title" value="">
                                    <label for="thesis_">Thesis Title</label>
                                </div>
                            </div>
                            <div class="mt-4">
                                <label class="form-label-modern">Description</label>
                                <textarea class="form-control-modern w-full" rows="3" placeholder="Additional details about your education"></textarea>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="button" class="btn-modern btn-secondary-modern text-sm" data-remove-field>
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Existing education entries -->
                        <?php if (isset($resume_data['education']) && count($resume_data['education']) > 0):
                            foreach ($resume_data['education'] as $edu):
                        ?>
                        <div data-field class="grid md:grid-cols-2 gap-6 pb-6 border-b border-gray-700">
                            <div class="form-floating-modern">
                                <input type="text" class="form-control-modern w-full" placeholder="Degree" value="<?php echo htmlspecialchars($edu['degree'] ?? ''); ?>">
                                <label>Degree</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="text" class="form-control-modern w-full" placeholder="University" value="<?php echo htmlspecialchars($edu['university'] ?? ''); ?>">
                                <label>University/College</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="number" class="form-control-modern w-full" placeholder="Start Year" value="<?php echo htmlspecialchars($edu['start_year'] ?? ''); ?>">
                                <label>Start Year</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="number" class="form-control-modern w-full" placeholder="End Year" value="<?php echo htmlspecialchars($edu['end_year'] ?? ''); ?>">
                                <label>End Year</label>
                            </div>
                        </div>
                        <?php endforeach; endif; ?>

                        <!-- Default empty entry if no education -->
                        <?php if (!isset($resume_data['education']) || count($resume_data['education']) === 0): ?>
                        <div data-field class="grid md:grid-cols-2 gap-6">
                            <div class="form-floating-modern">
                                <input type="text" class="form-control-modern w-full" placeholder="Degree">
                                <label>Degree</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="text" class="form-control-modern w-full" placeholder="University">
                                <label>University/College</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="number" class="form-control-modern w-full" placeholder="Start Year">
                                <label>Start Year</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="number" class="form-control-modern w-full" placeholder="End Year">
                                <label>End Year</label>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Experience Section -->
                <section id="experience" class="form-section scroll-mt-20">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h2 class="section-title">Experience</h2>
                        <button type="button" class="btn-icon btn-primary-modern ml-auto" onclick="ResumeForge.addDynamicField('experience')">
                            <i class="fas fa-plus text-sm"></i>
                        </button>
                    </div>

                    <div data-experience-container class="space-y-6">
                        <!-- Template for cloning -->
                        <div data-experience-template style="display: none;" data-field>
                            <div class="grid md:grid-cols-2 gap-6 mb-4">
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" placeholder="Company Name">
                                    <label>Company Name</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" placeholder="Job Title">
                                    <label>Job Title</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="date" class="form-control-modern w-full">
                                    <label>Start Date</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="date" class="form-control-modern w-full">
                                    <label>End Date</label>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-modern">Responsibilities</label>
                                <textarea class="form-control-modern w-full" rows="3" placeholder="Key responsibilities and duties"></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-modern">Achievements</label>
                                <textarea class="form-control-modern w-full" rows="3" placeholder="Major accomplishments and results"></textarea>
                            </div>
                            <div class="flex justify-end">
                                <button type="button" class="btn-modern btn-secondary-modern text-sm" data-remove-field>
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Default empty entry -->
                        <div data-field class="grid md:grid-cols-2 gap-6">
                            <div class="form-floating-modern">
                                <input type="text" class="form-control-modern w-full" placeholder="Company Name">
                                <label>Company Name</label>
                            </div>
                            <div class="form-floating-modern">
                                <input type="text" class="form-control-modern w-full" placeholder="Job Title">
                                <label>Job Title</label>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Skills Section -->
                <section id="skills" class="form-section scroll-mt-20">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h2 class="section-title">Skills</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="form-label-modern">Technical Skills</label>
                            <div class="glass-card p-4 rounded-lg">
                                <input type="text" class="form-control-modern w-full mb-2" placeholder="Add skill (press Enter)" id="techSkillInput" onkeypress="addSkillTag(event, 'technical')">
                                <div id="technical-skills" class="flex flex-wrap gap-2 mt-3">
                                    <?php if (isset($resume_data['skills'])):
                                        foreach ($resume_data['skills'] as $skill):
                                            if ($skill['skill_type'] === 'technical'):
                                    ?>
                                    <span class="px-3 py-1 bg-blue-500 bg-opacity-20 text-blue-400 rounded-full text-sm flex items-center gap-2">
                                        <?php echo htmlspecialchars($skill['skill_name']); ?>
                                        <button type="button" class="text-xs hover:text-red-400" onclick="this.parentElement.remove()">✕</button>
                                    </span>
                                    <?php endif; endforeach; endif; ?>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label-modern">Soft Skills</label>
                            <div class="glass-card p-4 rounded-lg">
                                <input type="text" class="form-control-modern w-full mb-2" placeholder="Add skill (press Enter)" id="softSkillInput" onkeypress="addSkillTag(event, 'soft')">
                                <div id="soft-skills" class="flex flex-wrap gap-2 mt-3">
                                    <?php if (isset($resume_data['skills'])):
                                        foreach ($resume_data['skills'] as $skill):
                                            if ($skill['skill_type'] === 'soft'):
                                    ?>
                                    <span class="px-3 py-1 bg-purple-500 bg-opacity-20 text-purple-400 rounded-full text-sm flex items-center gap-2">
                                        <?php echo htmlspecialchars($skill['skill_name']); ?>
                                        <button type="button" class="text-xs hover:text-red-400" onclick="this.parentElement.remove()">✕</button>
                                    </span>
                                    <?php endif; endforeach; endif; ?>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label-modern">Languages</label>
                            <div class="glass-card p-4 rounded-lg">
                                <input type="text" class="form-control-modern w-full mb-2" placeholder="Add language (press Enter)" id="languageInput" onkeypress="addSkillTag(event, 'language')">
                                <div id="languages" class="flex flex-wrap gap-2 mt-3">
                                    <?php if (isset($resume_data['skills'])):
                                        foreach ($resume_data['skills'] as $skill):
                                            if ($skill['skill_type'] === 'language'):
                                    ?>
                                    <span class="px-3 py-1 bg-green-500 bg-opacity-20 text-green-400 rounded-full text-sm flex items-center gap-2">
                                        <?php echo htmlspecialchars($skill['skill_name']); ?>
                                        <button type="button" class="text-xs hover:text-red-400" onclick="this.parentElement.remove()">✕</button>
                                    </span>
                                    <?php endif; endforeach; endif; ?>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="form-label-modern">Tools & Frameworks</label>
                            <div class="glass-card p-4 rounded-lg">
                                <input type="text" class="form-control-modern w-full mb-2" placeholder="Add tool (press Enter)" id="toolInput" onkeypress="addSkillTag(event, 'tool')">
                                <div id="tools" class="flex flex-wrap gap-2 mt-3">
                                    <?php if (isset($resume_data['skills'])):
                                        foreach ($resume_data['skills'] as $skill):
                                            if ($skill['skill_type'] === 'tool'):
                                    ?>
                                    <span class="px-3 py-1 bg-yellow-500 bg-opacity-20 text-yellow-400 rounded-full text-sm flex items-center gap-2">
                                        <?php echo htmlspecialchars($skill['skill_name']); ?>
                                        <button type="button" class="text-xs hover:text-red-400" onclick="this.parentElement.remove()">✕</button>
                                    </span>
                                    <?php endif; endforeach; endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Projects Section -->
                <section id="projects" class="form-section scroll-mt-20">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h2 class="section-title">Projects</h2>
                        <button type="button" class="btn-icon btn-primary-modern ml-auto" onclick="ResumeForge.addDynamicField('project')">
                            <i class="fas fa-plus text-sm"></i>
                        </button>
                    </div>

                    <div data-project-container class="space-y-6">
                        <!-- Template -->
                        <div data-project-template style="display: none;" data-field>
                            <div class="grid md:grid-cols-2 gap-6 mb-4">
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" placeholder="Project Title">
                                    <label>Project Title</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="url" class="form-control-modern w-full" placeholder="GitHub Link">
                                    <label>GitHub Link</label>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-modern">Description</label>
                                <textarea class="form-control-modern w-full" rows="3" placeholder="Project description and impact"></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-modern">Technologies Used</label>
                                <input type="text" class="form-control-modern w-full" placeholder="e.g., React, Node.js, PostgreSQL">
                            </div>
                            <div class="form-floating-modern">
                                <input type="url" class="form-control-modern w-full" placeholder="Live Demo Link">
                                <label>Live Demo Link</label>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="button" class="btn-modern btn-secondary-modern text-sm" data-remove-field>
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Default entry -->
                        <div data-field class="form-floating-modern">
                            <input type="text" class="form-control-modern w-full" placeholder="Project Title">
                            <label>Project Title</label>
                        </div>
                    </div>
                </section>

                <!-- Certifications Section -->
                <section id="certifications" class="form-section scroll-mt-20">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h2 class="section-title">Certifications</h2>
                        <button type="button" class="btn-icon btn-primary-modern ml-auto" onclick="ResumeForge.addDynamicField('certification')">
                            <i class="fas fa-plus text-sm"></i>
                        </button>
                    </div>

                    <div data-certification-container class="space-y-6">
                        <!-- Template -->
                        <div data-certification-template style="display: none;" data-field>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" placeholder="Certificate Name">
                                    <label>Certificate Name</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="text" class="form-control-modern w-full" placeholder="Organization">
                                    <label>Organization</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="number" class="form-control-modern w-full" placeholder="Year" min="1900" max="2100">
                                    <label>Year</label>
                                </div>
                                <div class="form-floating-modern">
                                    <input type="url" class="form-control-modern w-full" placeholder="Credential URL">
                                    <label>Credential URL</label>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="button" class="btn-modern btn-secondary-modern text-sm" data-remove-field>
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Default entry -->
                        <div data-field class="form-floating-modern">
                            <input type="text" class="form-control-modern w-full" placeholder="Certificate Name">
                            <label>Certificate Name</label>
                        </div>
                    </div>
                </section>

                <!-- Action Buttons -->
                <div class="flex justify-between gap-4 sticky bottom-0 bg-gradient-to-t from-slate-900 via-slate-900 to-transparent pt-6 pb-4">
                    <button type="button" class="btn-modern btn-secondary-modern" onclick="window.history.back()">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <div class="flex gap-4">
                        <button type="button" class="btn-modern btn-secondary-modern" onclick="showPreview()">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                        <button type="button" class="btn-modern btn-primary-modern" onclick="saveResume()">
                            <i class="fas fa-cloud-arrow-up"></i> Save & Next
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Add skill tag
function addSkillTag(event, skillType) {
    if (event.key !== 'Enter') return;
    event.preventDefault();

    const input = event.target;
    const skill = input.value.trim();
    if (!skill) return;

    const container = document.getElementById(skillType === 'technical' ? 'technical-skills' : skillType === 'soft' ? 'soft-skills' : skillType === 'language' ? 'languages' : 'tools');
    if (!container) return;

    const colors = {
        technical: 'bg-blue-500 text-blue-400',
        soft: 'bg-purple-500 text-purple-400',
        language: 'bg-green-500 text-green-400',
        tool: 'bg-yellow-500 text-yellow-400'
    };

    const tag = document.createElement('span');
    tag.className = `px-3 py-1 ${colors[skillType]} bg-opacity-20 rounded-full text-sm flex items-center gap-2`;
    tag.innerHTML = `
        ${skill}
        <button type="button" class="text-xs hover:text-red-400" onclick="this.parentElement.remove()">✕</button>
    `;

    container.appendChild(tag);
    input.value = '';
}

// Scroll to section
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Save resume
function saveResume() {
    const formData = new FormData(document.getElementById('resumeForm'));
    formData.append('resume_id', '<?php echo $resume_id; ?>');
    formData.append('template', '<?php echo $template; ?>');

    fetch('api/save-resume.php', {
        method: 'POST',
        body: formData
    })
    .then(async response => {
        const text = await response.text();

        try {
            return JSON.parse(text);
        } catch (error) {
            throw new Error(text || 'Invalid server response');
        }
    })
    .then(data => {
        if (data.success) {
            ResumeForge.showNotification('Resume saved successfully!', 'success');
        } else {
            ResumeForge.showNotification(data.message || 'Error saving resume', 'error');
        }
    })
    .catch(error => {
        ResumeForge.showNotification('Error: ' + error.message, 'error');
    });
}

// Generate PDF
function generatePDF() {
    window.location.href = 'generate.php?id=<?php echo $resume_id; ?>&template=<?php echo $template; ?>';
}

// Show preview
function showPreview() {
    window.open('preview.php?id=<?php echo $resume_id; ?>&template=<?php echo $template; ?>', '_blank');
}

// Update progress
function updateProgress() {
    const fullName = document.getElementById('fullName').value;
    const email = document.getElementById('email').value;
    let progress = 0;

    if (fullName) progress += 10;
    if (email) progress += 10;

    const educations = document.querySelectorAll('[data-education-container] [data-field]');
    if (educations.length > 0) progress += 15;

    const experiences = document.querySelectorAll('[data-experience-container] [data-field]');
    if (experiences.length > 0) progress += 20;

    const skills = document.querySelectorAll('[id$="-skills"] span, [id="languages"] span, [id="tools"] span');
    if (skills.length > 0) progress += 15;

    document.getElementById('progress-bar').style.width = progress + '%';
    document.getElementById('progress-percent').textContent = progress + '%';
}

// Update progress on input change
document.getElementById('resumeForm').addEventListener('input', updateProgress);
document.addEventListener('DOMContentLoaded', updateProgress);
</script>

<?php include 'includes/footer.php'; ?>
