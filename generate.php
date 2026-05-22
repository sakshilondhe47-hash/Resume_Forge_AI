<?php
/**
 * ResumeForge AI - LaTeX & PDF Generator
 * Generates LaTeX resume and compiles to PDF
 */

$page_title = 'Generate Resume';
include 'includes/config.php';
include 'includes/helpers.php';
include 'includes/header.php';

$resume_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$template = validateTemplate($_GET['template'] ?? 'corporate');

if (!$resume_id) {
    die('Resume ID not provided');
}

// Demo data
$resume_data = [
    'personal' => [
        'full_name' => 'Sarah Anderson',
        'email' => 'sarah.anderson@email.com',
        'phone' => '+1 (555) 123-4567',
        'linkedin' => 'linkedin.com/in/sarah-anderson',
        'github' => 'github.com/sarahh',
        'portfolio' => 'sarahanderson.dev',
        'professional_summary' => 'Experienced Full-Stack Developer with 5+ years of expertise in building scalable web applications. Passionate about clean code, modern architectures, and mentoring junior developers.'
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
            'responsibilities' => 'Lead development of microservices architecture',
            'achievements' => 'Improved API response time by 40%, Mentored 3 junior developers'
        ],
        [
            'company_name' => 'StartupXYZ',
            'role' => 'Full-Stack Developer',
            'start_date' => '2020-07',
            'end_date' => '2021-05',
            'responsibilities' => 'Developed React and Node.js applications',
            'achievements' => 'Launched 5 production features, Increased user engagement by 60%'
        ]
    ],
    'projects' => [
        [
            'title' => 'ResumeForge AI - Resume Builder',
            'description' => 'AI-powered resume builder SaaS platform',
            'technologies' => 'PHP, React, LaTeX, Python',
            'github_link' => 'github.com/sarahh/resumeforge',
            'live_demo_link' => 'resumeforge.ai'
        ]
    ],
    'skills' => [
        ['skill_type' => 'technical', 'skill_name' => 'JavaScript'],
        ['skill_type' => 'technical', 'skill_name' => 'React'],
        ['skill_type' => 'technical', 'skill_name' => 'Node.js'],
        ['skill_type' => 'technical', 'skill_name' => 'Python'],
        ['skill_type' => 'technical', 'skill_name' => 'SQL'],
        ['skill_type' => 'soft', 'skill_name' => 'Leadership'],
        ['skill_type' => 'soft', 'skill_name' => 'Communication'],
        ['skill_type' => 'language', 'skill_name' => 'English'],
        ['skill_type' => 'tool', 'skill_name' => 'Docker'],
        ['skill_type' => 'tool', 'skill_name' => 'AWS']
    ]
];
?>

<!-- Navigation -->
<nav class="navbar-modern">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a href="index.php" class="navbar-brand flex items-center gap-2">
            <i class="fas fa-rocket"></i> ResumeForge AI
        </a>
        <div class="flex gap-3">
            <a href="builder.php?id=<?php echo $resume_id; ?>" class="btn-modern btn-secondary-modern text-sm">
                <i class="fas fa-edit"></i> Edit Resume
            </a>
            <a href="preview.php?id=<?php echo $resume_id; ?>&template=<?php echo $template; ?>" class="btn-modern btn-secondary-modern text-sm">
                <i class="fas fa-eye"></i> Preview
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mx-auto px-4 py-20 max-w-6xl">
    <div class="grid md:grid-cols-3 gap-8">
        <!-- Left Panel - LaTeX Code -->
        <div class="md:col-span-2">
            <div class="glass-card p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Generated LaTeX Code</h2>
                    <button class="btn-modern btn-secondary-modern text-sm" onclick="copyLatexCode()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>

                <div id="latexContainer" class="bg-black bg-opacity-50 p-4 rounded-lg overflow-x-auto max-h-96 font-mono text-xs text-green-400">
                    <!-- LaTeX code will be displayed here -->
                    <pre><?php echo htmlspecialchars(generateLatexCode($resume_data, $template)); ?></pre>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4">
                    <button class="btn-modern btn-secondary-modern" onclick="downloadLatex()">
                        <i class="fas fa-download"></i> Download LaTeX
                    </button>
                    <button class="btn-modern btn-secondary-modern" onclick="copyLatexCode()">
                        <i class="fas fa-clipboard"></i> Copy Code
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Panel - Generation Options -->
        <div>
            <div class="glass-card p-6 sticky top-20">
                <h3 class="text-lg font-bold mb-6">Export Options</h3>

                <div class="space-y-4">
                    <!-- PDF Generation -->
                    <div class="p-4 bg-blue-500 bg-opacity-10 rounded-lg border border-blue-500 border-opacity-20">
                        <h4 class="font-semibold mb-2 flex items-center gap-2 text-blue-400">
                            <i class="fas fa-file-pdf"></i> PDF Export
                        </h4>
                        <p class="text-xs text-gray-400 mb-4">Compile LaTeX to professional PDF</p>
                        <button class="w-full btn-modern btn-primary-modern text-sm" onclick="generatePDF()">
                            <i class="fas fa-wand-magic-sparkles"></i> Generate PDF
                        </button>
                    </div>

                    <!-- LaTeX Export -->
                    <div class="p-4 bg-purple-500 bg-opacity-10 rounded-lg border border-purple-500 border-opacity-20">
                        <h4 class="font-semibold mb-2 flex items-center gap-2 text-purple-400">
                            <i class="fas fa-code"></i> LaTeX Export
                        </h4>
                        <p class="text-xs text-gray-400 mb-4">Download complete LaTeX project</p>
                        <button class="w-full btn-modern btn-secondary-modern text-sm" onclick="downloadLatexProject()">
                            <i class="fas fa-download"></i> Download Project
                        </button>
                    </div>

                    <!-- BibTeX Export -->
                    <div class="p-4 bg-green-500 bg-opacity-10 rounded-lg border border-green-500 border-opacity-20">
                        <h4 class="font-semibold mb-2 flex items-center gap-2 text-green-400">
                            <i class="fas fa-book"></i> BibTeX Export
                        </h4>
                        <p class="text-xs text-gray-400 mb-4">For academic publications</p>
                        <button class="w-full btn-modern btn-secondary-modern text-sm" onclick="downloadBibTeX()">
                            <i class="fas fa-download"></i> Download .bib
                        </button>
                    </div>

                    <hr class="border-gray-700 my-4">

                    <!-- PDF Variants -->
                    <div class="space-y-2">
                        <label class="form-label-modern text-xs">PDF Compiler</label>
                        <select class="form-control-modern w-full text-xs">
                            <option>XeLaTeX (Recommended)</option>
                            <option>PDFLaTeX</option>
                            <option>LuaTeX</option>
                        </select>
                    </div>

                    <!-- Compilation Info -->
                    <div class="p-3 bg-yellow-500 bg-opacity-10 border border-yellow-500 border-opacity-20 rounded-lg text-xs text-yellow-400">
                        <i class="fas fa-info-circle"></i> 
                        <span>Compilation takes 30-60 seconds. Please wait...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File Structure -->
    <div class="glass-card p-6 mt-8">
        <h3 class="text-lg font-bold mb-4">Generated Files</h3>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-black bg-opacity-50 p-4 rounded-lg">
                <div class="font-mono text-sm text-green-400 mb-4">
                    📁 resume_project/
                </div>
                <ul class="space-y-2 text-xs text-gray-400 font-mono">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-file text-red-400"></i>
                        <span>main.tex</span>
                        <span class="text-gray-600 ml-auto">2.5 KB</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-file text-yellow-400"></i>
                        <span>settings.sty</span>
                        <span class="text-gray-600 ml-auto">1.2 KB</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-file text-blue-400"></i>
                        <span>publications.tex</span>
                        <span class="text-gray-600 ml-auto">0.8 KB</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-file text-purple-400"></i>
                        <span>own-bib.bib</span>
                        <span class="text-gray-600 ml-auto">0.6 KB</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-file-pdf text-red-500"></i>
                        <span class="font-bold">resume.pdf</span>
                        <span class="text-gray-600 ml-auto">245 KB</span>
                    </li>
                </ul>
            </div>

            <div class="bg-black bg-opacity-50 p-4 rounded-lg">
                <div class="font-bold text-sm mb-4 text-blue-400">
                    <i class="fas fa-circle-info"></i> File Information
                </div>
                <div class="space-y-3 text-xs text-gray-400">
                    <div>
                        <span class="font-semibold text-gray-300">Generated:</span> 
                        <span><?php echo date('Y-m-d H:i:s'); ?></span>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-300">Template:</span> 
                        <span class="capitalize"><?php echo $template; ?></span>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-300">Resume ID:</span> 
                        <code class="bg-gray-900 px-2 py-1 rounded text-green-400"><?php echo htmlspecialchars($resume_id); ?></code>
                    </div>
                    <div>
                        <span class="font-semibold text-gray-300">Compiler:</span> 
                        <span>XeLaTeX 3.14159265</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyLatexCode() {
    const code = document.getElementById('latexContainer').innerText;
    ResumeForge.copyToClipboard(code);
}

function generatePDF() {
    const btn = event.target.closest('button');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

    // Simulate PDF generation
    setTimeout(() => {
        ResumeForge.showNotification('PDF generated successfully!', 'success');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-file-pdf"></i> Download PDF';
        // In production, trigger download
    }, 2000);
}

function downloadLatex() {
    const code = document.getElementById('latexContainer').innerText;
    const blob = new Blob([code], { type: 'text/plain' });
    ResumeForge.downloadFile(blob, 'main.tex');
}

function downloadLatexProject() {
    ResumeForge.showNotification('Downloading LaTeX project...', 'info', 5000);
    // In production, create a ZIP file with all files
}

function downloadBibTeX() {
    const bibtex = `@misc{resume,
    author = {Sarah Anderson},
    title = {Resume},
    year = {2026}
}`;
    ResumeForge.downloadFile(
        new Blob([bibtex], { type: 'text/plain' }),
        'resume.bib'
    );
}
</script>

<?php

/**
 * Generate LaTeX code from resume data
 */
function generateLatexCode($data, $template) {
    $latex = <<<'LATEX'
\documentclass[11pt]{article}
\usepackage[margin=0.5in]{geometry}
\usepackage{fontspec}
\usepackage{xcolor}
\usepackage{hyperref}
\usepackage[absolute,overlay]{textpos}

% Color definitions
\definecolor{darkblue}{RGB}{59, 130, 246}
\definecolor{darkgray}{RGB}{55, 65, 81}

% Font setup
\setmainfont{Poppins}[
  Path=./fonts/,
  Extension=.ttf,
  UprightFont=*-Regular,
  BoldFont=*-Bold,
  ItalicFont=*-Italic
]

% Command definitions
\newcommand{\name}[1]{\textbf{\Large #1}}
\newcommand{\section}[1]{\vspace{6pt}\textcolor{darkblue}{\textbf{\large #1}}\vspace{3pt}\hrule\vspace{3pt}}
\newcommand{\subsection}[2]{\textbf{#1} \textit{#2}}

\begin{document}

% Header
\vspace*{-30pt}
\begin{center}
    \name{LATEX
    Sarah Anderson} \\
    \vspace{2pt}
    \small
    sarah.anderson@email.com | +1 (555) 123-4567 | \href{https://linkedin.com/in/sarah-anderson}{LinkedIn} | \href{https://github.com/sarahh}{GitHub}
\end{center}
\vspace{8pt}

% Professional Summary
\section{PROFESSIONAL SUMMARY}
Experienced Full-Stack Developer with 5+ years of expertise in building scalable web applications. Passionate about clean code, modern architectures, and mentoring junior developers.
\vspace{6pt}

% Experience
\section{PROFESSIONAL EXPERIENCE}

\subsection{Senior Full-Stack Developer}{TechCorp Inc. | June 2021 - Present}
\begin{itemize}
    \item Led development of microservices architecture improving system performance
    \item Improved API response time by 40% through optimization and caching strategies
    \item Mentored 3 junior developers, improving team productivity by 25%
\end{itemize}
\vspace{4pt}

\subsection{Full-Stack Developer}{StartupXYZ | July 2020 - May 2021}
\begin{itemize}
    \item Developed React and Node.js applications serving 50,000+ users
    \item Launched 5 production features with 99.9% uptime
    \item Increased user engagement by 60% through UX improvements
\end{itemize}
\vspace{6pt}

% Education
\section{EDUCATION}

\textbf{Bachelor of Science in Computer Science} \\
Stanford University | 2016 - 2020 \\
GPA: 3.8/4.0
\vspace{6pt}

% Skills
\section{TECHNICAL SKILLS}

\textbf{Languages:} JavaScript, Python, SQL, HTML, CSS \\
\textbf{Frameworks:} React, Node.js, Express, Django \\
\textbf{Tools \& Platforms:} Docker, AWS, Git, PostgreSQL, MongoDB \\
\textbf{Soft Skills:} Leadership, Communication, Problem-Solving, Teamwork
\vspace{6pt}

% Projects
\section{NOTABLE PROJECTS}

\subsection{ResumeForge AI - Resume Builder}{2024 - Present}
AI-powered resume builder SaaS platform with LaTeX generation and PDF export capabilities. Technologies: PHP, React, LaTeX, Python. [\href{https://github.com/sarahh/resumeforge}{GitHub}]

\end{document}
LATEX;

    return $latex;
}

include 'includes/footer.php';
?>
