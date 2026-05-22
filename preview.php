<?php
/**
 * ResumeForge AI - Live Preview Engine
 * Real-time resume preview with template switching
 */

$page_title = 'Resume Preview';

include 'includes/config.php';
include 'includes/helpers.php';
include 'includes/header.php';

$resume_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$template = validateTemplate($_GET['template'] ?? 'corporate');
$demo = isset($_GET['demo']) ? true : false;

// Demo resume data
$resume_data = [
    'personal' => [
        'full_name' => 'Sarah Anderson',
        'email' => 'sarah.anderson@email.com',
        'phone' => '+1 (555) 123-4567',
        'linkedin' => 'linkedin.com/in/sarah-anderson',
        'github' => 'github.com/sarahh',
        'portfolio' => 'sarahanderson.dev',
        'professional_summary' => 'Experienced Full-Stack Developer with 5+ years of expertise in building scalable web applications.'
    ],

    'education' => [
        [
            'degree' => 'Bachelor of Science in Computer Science',
            'university' => 'Stanford University',
            'start_year' => 2016,
            'end_year' => 2020,
            'cgpa' => '3.8/4.0'
        ]
    ],

    'experience' => [
        [
            'company_name' => 'TechCorp Inc.',
            'role' => 'Senior Full-Stack Developer',
            'start_date' => '2021-06',
            'end_date' => '2026-01',
            'achievements' => 'Improved API response time by 40%'
        ]
    ],

    'skills' => [
        'JavaScript',
        'React',
        'Node.js',
        'Python',
        'AWS',
        'Docker'
    ]
];

if (!$demo && $resume_id) {
    $saved_data = getResumeData($conn, $resume_id);
    if (!empty($saved_data['personal'])) {
        foreach (['personal', 'education', 'experience', 'skills', 'projects', 'certifications'] as $section) {
            if (!empty($saved_data[$section])) {
                $resume_data[$section] = $saved_data[$section];
            }
        }
    }
}
?>

<!-- Navigation -->
<nav class="navbar-modern sticky top-0 z-40">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">

        <a href="index.php" class="navbar-brand flex items-center gap-2">
            <i class="fas fa-rocket"></i> ResumeForge AI
        </a>

        <div class="flex gap-3 flex-wrap">

            <button onclick="changeZoom(-10)" class="btn-modern btn-secondary-modern text-sm">
                <i class="fas fa-minus"></i> Zoom Out
            </button>

            <button onclick="changeZoom(10)" class="btn-modern btn-secondary-modern text-sm">
                <i class="fas fa-plus"></i> Zoom In
            </button>

            <select onchange="changeTemplate(this.value)" class="form-control-modern text-sm">

                <option value="corporate" <?php echo $template === 'corporate' ? 'selected' : ''; ?>>
                    Corporate
                </option>

                <option value="ats" <?php echo $template === 'ats' ? 'selected' : ''; ?>>
                    ATS
                </option>

                <option value="academic" <?php echo $template === 'academic' ? 'selected' : ''; ?>>
                    Academic
                </option>

                <option value="developer" <?php echo $template === 'developer' ? 'selected' : ''; ?>>
                    Developer
                </option>

                <option value="creative" <?php echo $template === 'creative' ? 'selected' : ''; ?>>
                    Creative
                </option>

                <option value="research" <?php echo $template === 'research' ? 'selected' : ''; ?>>
                    Research
                </option>

            </select>

            <?php if (!$demo): ?>

            <a href="builder.php?id=<?php echo $resume_id; ?>&template=<?php echo $template; ?>" class="btn-modern btn-secondary-modern text-sm">
                <i class="fas fa-edit"></i> Edit
            </a>

            <?php endif; ?>

            <a href="generate.php?id=<?php echo $resume_id ?? 'demo'; ?>&template=<?php echo $template; ?>" class="btn-modern btn-primary-modern text-sm">
                <i class="fas fa-download"></i> Download PDF
            </a>

        </div>
    </div>
</nav>

<!-- Main Preview -->
<div class="container-fluid py-8">

    <div class="mx-auto" id="previewContainer" style="max-width: 850px;">

        <!-- Resume Preview -->
        <div id="resumePreview" class="bg-white text-black p-12 shadow-2xl" style="zoom: 1;">

            <?php renderTemplate($template, $resume_data); ?>

        </div>

    </div>

</div>

<style>

#resumePreview{
    page-break-after: always;
    page-break-inside: avoid;
    font-family: 'Segoe UI', sans-serif;
    line-height: 1.6;
    color: #333;
}

.resume-header{
    border-bottom: 2px solid #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
}

.resume-name{
    font-size: 24px;
    font-weight: bold;
}

.resume-contact{
    font-size: 11px;
    color: #666;
}

.resume-section{
    margin-top: 15px;
}

.resume-section-title{
    font-size: 13px;
    font-weight: bold;
    text-transform: uppercase;
    border-bottom: 1px solid #999;
    margin-bottom: 8px;
}

.resume-item{
    margin-bottom: 10px;
}

.resume-item-header{
    display: flex;
    justify-content: space-between;
    font-weight: bold;
}

.resume-item-subheader{
    font-style: italic;
    color: #666;
}

.resume-skills{
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.resume-skill{
    background: #f0f0f0;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 11px;
}

</style>

<script>

let currentZoom = 1;

function changeZoom(amount){

    currentZoom = Math.max(
        0.5,
        Math.min(2, currentZoom + amount / 100)
    );

    document.getElementById('resumePreview').style.zoom = currentZoom;
}

function changeTemplate(template){

    const currentUrl = new URL(window.location);

    currentUrl.searchParams.set('template', template);

    window.location.href = currentUrl.toString();
}

</script>

<?php

/**
 * Render Template
 */
function renderTemplate($template, $data){
    $themes = [
        'academic' => ['class' => 'template-academic', 'accent' => '#1d4ed8', 'label' => 'Curriculum Vitae'],
        'ats' => ['class' => 'template-ats', 'accent' => '#111827', 'label' => 'ATS Resume'],
        'corporate' => ['class' => 'template-corporate', 'accent' => '#6d28d9', 'label' => 'Professional Resume'],
        'developer' => ['class' => 'template-developer', 'accent' => '#c2410c', 'label' => 'Software Resume'],
        'creative' => ['class' => 'template-creative', 'accent' => '#be185d', 'label' => 'Creative Profile'],
        'research' => ['class' => 'template-research', 'accent' => '#4338ca', 'label' => 'Research CV'],
    ];

    $theme = $themes[$template] ?? $themes['corporate'];
    renderStyledTemplate($data, $theme);
}

function renderStyledTemplate($data, $theme){
    $personal = $data['personal'] ?? [];
    $experience = $data['experience'] ?? [];
    $education = $data['education'] ?? [];
    $skills = normalizePreviewSkills($data['skills'] ?? []);
?>

<style>
.<?php echo $theme['class']; ?> .resume-header { border-bottom-color: <?php echo $theme['accent']; ?>; }
.<?php echo $theme['class']; ?> .resume-name,
.<?php echo $theme['class']; ?> .resume-section-title { color: <?php echo $theme['accent']; ?>; }
.template-ats { font-family: Arial, sans-serif; }
.template-ats .resume-skill { background: transparent; border: 1px solid #d1d5db; }
.template-academic .resume-header { text-align: center; border-bottom-width: 3px; }
.template-developer .resume-section-title { font-family: Consolas, monospace; }
.template-creative { border-left: 10px solid <?php echo $theme['accent']; ?>; }
.template-research .resume-section-title::before { content: "Research "; }
</style>

<div class="<?php echo $theme['class']; ?>">
    <div class="resume-header">
        <div class="resume-contact" style="text-transform: uppercase; letter-spacing: 1px;">
            <?php echo htmlspecialchars($theme['label']); ?>
        </div>
        <div class="resume-name"><?php echo htmlspecialchars($personal['full_name'] ?? 'Your Name'); ?></div>
        <div class="resume-contact">
            <?php echo htmlspecialchars($personal['email'] ?? 'email@example.com'); ?> |
            <?php echo htmlspecialchars($personal['phone'] ?? '+1 555 000 0000'); ?> |
            <?php echo htmlspecialchars($personal['linkedin'] ?? 'linkedin.com/in/profile'); ?> |
            <?php echo htmlspecialchars($personal['github'] ?? 'github.com/profile'); ?>
        </div>
    </div>

    <div class="resume-section">
        <div class="resume-section-title">Professional Summary</div>
        <p><?php echo htmlspecialchars($personal['professional_summary'] ?? 'Add a clear summary that matches your target role.'); ?></p>
    </div>

    <div class="resume-section">
        <div class="resume-section-title">Experience</div>
        <?php foreach($experience as $exp): ?>
        <div class="resume-item">
            <div class="resume-item-header">
                <span><?php echo htmlspecialchars($exp['company_name'] ?? 'Company'); ?></span>
                <span><?php echo htmlspecialchars($exp['start_date'] ?? 'Start'); ?> - <?php echo htmlspecialchars($exp['end_date'] ?? 'End'); ?></span>
            </div>
            <div class="resume-item-subheader"><?php echo htmlspecialchars($exp['role'] ?? 'Role'); ?></div>
            <div>&bull; <?php echo htmlspecialchars($exp['achievements'] ?? $exp['responsibilities'] ?? 'Describe measurable achievements.'); ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="resume-section">
        <div class="resume-section-title">Education</div>
        <?php foreach($education as $edu): ?>
        <div class="resume-item">
            <div class="resume-item-header">
                <span><?php echo htmlspecialchars($edu['university'] ?? $edu['college'] ?? 'University'); ?></span>
                <span><?php echo htmlspecialchars($edu['start_year'] ?? 'Start'); ?> - <?php echo htmlspecialchars($edu['end_year'] ?? 'End'); ?></span>
            </div>
            <div class="resume-item-subheader"><?php echo htmlspecialchars($edu['degree'] ?? 'Degree'); ?></div>
            <div>GPA: <?php echo htmlspecialchars($edu['cgpa'] ?? ''); ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="resume-section">
        <div class="resume-section-title">Skills</div>
        <div class="resume-skills">
            <?php foreach($skills as $skill): ?>
            <span class="resume-skill"><?php echo htmlspecialchars($skill); ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
}

function normalizePreviewSkills($skills) {
    $normalized = [];

    foreach ($skills as $skill) {
        $normalized[] = is_array($skill) ? ($skill['skill_name'] ?? '') : $skill;
    }

    return array_filter($normalized);
}

/**
 * Corporate Template
 */
function renderCorporateTemplate($data){
?>

<div class="template-corporate">

    <div class="resume-header">

        <div class="resume-name">
            <?php echo htmlspecialchars($data['personal']['full_name']); ?>
        </div>

        <div class="resume-contact">

            <?php echo htmlspecialchars($data['personal']['email']); ?> |

            <?php echo htmlspecialchars($data['personal']['phone']); ?> |

            <?php echo htmlspecialchars($data['personal']['linkedin']); ?> |

            <?php echo htmlspecialchars($data['personal']['github']); ?>

        </div>

    </div>

    <!-- Summary -->
    <div class="resume-section">

        <div class="resume-section-title">
            Professional Summary
        </div>

        <p>
            <?php echo htmlspecialchars($data['personal']['professional_summary']); ?>
        </p>

    </div>

    <!-- Experience -->
    <div class="resume-section">

        <div class="resume-section-title">
            Experience
        </div>

        <?php foreach($data['experience'] as $exp): ?>

        <div class="resume-item">

            <div class="resume-item-header">

                <span>
                    <?php echo htmlspecialchars($exp['company_name']); ?>
                </span>

                <span>
                    <?php echo htmlspecialchars($exp['start_date']); ?>
                    -
                    <?php echo htmlspecialchars($exp['end_date']); ?>
                </span>

            </div>

            <div class="resume-item-subheader">
                <?php echo htmlspecialchars($exp['role']); ?>
            </div>

            <div>
                • <?php echo htmlspecialchars($exp['achievements']); ?>
            </div>

        </div>

        <?php endforeach; ?>

    </div>

    <!-- Education -->
    <div class="resume-section">

        <div class="resume-section-title">
            Education
        </div>

        <?php foreach($data['education'] as $edu): ?>

        <div class="resume-item">

            <div class="resume-item-header">

                <span>
                    <?php echo htmlspecialchars($edu['university']); ?>
                </span>

                <span>
                    <?php echo htmlspecialchars($edu['start_year']); ?>
                    -
                    <?php echo htmlspecialchars($edu['end_year']); ?>
                </span>

            </div>

            <div class="resume-item-subheader">
                <?php echo htmlspecialchars($edu['degree']); ?>
            </div>

            <div>
                GPA: <?php echo htmlspecialchars($edu['cgpa']); ?>
            </div>

        </div>

        <?php endforeach; ?>

    </div>

    <!-- Skills -->
    <div class="resume-section">

        <div class="resume-section-title">
            Skills
        </div>

        <div class="resume-skills">

            <?php foreach($data['skills'] as $skill): ?>

            <span class="resume-skill">
                <?php echo htmlspecialchars($skill); ?>
            </span>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<?php
}

include 'includes/footer.php';
?>
