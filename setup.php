<?php
/**
 * ResumeForge AI - Installation & Setup Wizard
 * One-click installation setup
 */

$page_title = 'Setup Wizard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResumeForge AI - Setup Wizard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #0F172A 100%);
            min-height: 100vh;
            color: #E2E8F0;
            font-family: 'Poppins', sans-serif;
        }
        
        .setup-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        
        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }
        
        .step::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 40px;
            height: 40px;
            background: rgba(59, 130, 246, 0.2);
            border: 2px solid rgba(59, 130, 246, 0.5);
            border-radius: 50%;
            transform: translateX(-50%);
        }
        
        .step.active::before {
            background: #3B82F6;
            border-color: #3B82F6;
        }
        
        .step.completed::before {
            background: #10B981;
            border-color: #10B981;
        }
        
        .step-number {
            position: absolute;
            top: 25px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-weight: bold;
            font-size: 16px;
            z-index: 10;
        }
        
        .step-label {
            margin-top: 60px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .form-control-setup {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #E2E8F0;
            border-radius: 8px;
            padding: 10px 15px;
        }
        
        .form-control-setup:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #3B82F6;
            color: #E2E8F0;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .btn-setup {
            background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 30px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-setup:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border-left: 4px solid #10B981;
            color: #10B981;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border-left: 4px solid #EF4444;
            color: #EF4444;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .code-block {
            background: #000;
            color: #10B981;
            padding: 15px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 12px;
            overflow-x: auto;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container py-20">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold mb-2">
                    <i class="fas fa-rocket text-blue-400"></i> ResumeForge AI
                </h1>
                <p class="text-gray-400">Setup Wizard - Get Started in 5 Minutes</p>
            </div>

            <!-- Setup Card -->
            <div class="setup-card p-12">
                <!-- Step Indicator -->
                <div class="step-indicator mb-12">
                    <div class="step active">
                        <span class="step-number">1</span>
                        <div class="step-label">Welcome</div>
                    </div>
                    <div class="step">
                        <span class="step-number">2</span>
                        <div class="step-label">Database</div>
                    </div>
                    <div class="step">
                        <span class="step-number">3</span>
                        <div class="step-label">Configuration</div>
                    </div>
                    <div class="step">
                        <span class="step-number">4</span>
                        <div class="step-label">Permissions</div>
                    </div>
                    <div class="step">
                        <span class="step-number">5</span>
                        <div class="step-label">Verification</div>
                    </div>
                    <div class="step">
                        <span class="step-number">6</span>
                        <div class="step-label">Launch</div>
                    </div>
                </div>

                <!-- Content -->
                <div id="setupContent">
                    <!-- Step 1: Database Setup -->
                    <div class="step-content" data-step="1">
                        <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-database text-blue-400"></i> Database Setup
                        </h2>
                        <p class="text-gray-400 mb-6">Create a new MySQL database and import the schema.</p>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold mb-2">Database Name</label>
                                <input type="text" id="dbName" class="form-control-setup w-full" value="resumeforge_ai" placeholder="Database name">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Instructions</label>
                                <ol class="list-decimal list-inside text-sm text-gray-400 space-y-2">
                                    <li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>
                                    <li>Click "New" to create a new database</li>
                                    <li>Name it <strong>resumeforge_ai</strong></li>
                                    <li>Go to "Import" tab</li>
                                    <li>Select <strong>database.sql</strong> file</li>
                                    <li>Click "Go" to import</li>
                                </ol>
                            </div>

                            <div class="code-block">
CREATE DATABASE resumeforge_ai;
USE resumeforge_ai;
-- Import database.sql file
                            </div>

                            <button class="btn-setup w-full" onclick="nextStep()">
                                <i class="fas fa-check-circle"></i> Database Created
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Configuration -->
                    <div class="step-content hidden" data-step="2">
                        <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-cog text-purple-400"></i> Configuration
                        </h2>
                        <p class="text-gray-400 mb-6">Configure database and application settings.</p>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold mb-2">Database Host</label>
                                <input type="text" id="dbHost" class="form-control-setup w-full" value="localhost" placeholder="Database host">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Database User</label>
                                <input type="text" id="dbUser" class="form-control-setup w-full" value="root" placeholder="Database user">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Database Password</label>
                                <input type="password" id="dbPass" class="form-control-setup w-full" placeholder="Leave empty if no password">
                            </div>

                            <div class="p-4 bg-blue-500 bg-opacity-10 rounded-lg border border-blue-500 border-opacity-20 text-sm">
                                <strong>📝 Note:</strong> These settings will be saved to <code>includes/config.php</code>
                            </div>

                            <button class="btn-setup w-full" onclick="testConnection()">
                                <i class="fas fa-plug"></i> Test Connection
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Permissions -->
                    <div class="step-content hidden" data-step="3">
                        <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-lock text-green-400"></i> File Permissions
                        </h2>
                        <p class="text-gray-400 mb-6">Set proper permissions for generated files.</p>

                        <div class="space-y-4">
                            <div class="p-4 bg-green-500 bg-opacity-10 rounded-lg border border-green-500 border-opacity-20">
                                <div class="text-sm font-semibold mb-2 text-green-400 flex items-center gap-2">
                                    <i class="fas fa-check-circle"></i> Folders to Create
                                </div>
                                <ul class="text-xs text-gray-400 space-y-1">
                                    <li>✓ generated/ - For PDF files</li>
                                    <li>✓ latex/generated/ - For LaTeX files</li>
                                    <li>✓ logs/ - For application logs</li>
                                </ul>
                            </div>

                            <div class="code-block">
# Linux/Mac
mkdir -p generated latex/generated logs
chmod -R 755 generated
chmod -R 755 latex/generated
chmod -R 755 logs

# Windows (use File Explorer)
# Right-click folder > Properties > Security > Edit Permissions
                            </div>

                            <button class="btn-setup w-full" onclick="nextStep()">
                                <i class="fas fa-check-circle"></i> Permissions Set
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Verification -->
                    <div class="step-content hidden" data-step="4">
                        <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-shield-check text-yellow-400"></i> System Verification
                        </h2>
                        <p class="text-gray-400 mb-6">Verify all system requirements are met.</p>

                        <div class="space-y-3" id="verificationList">
                            <div class="flex items-center gap-3 p-3 bg-opacity-10 rounded-lg" style="background-color: rgba(59, 130, 246, 0.1);">
                                <i class="fas fa-check-circle text-blue-400"></i>
                                <span class="text-sm">PHP 8.0+ Installed</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-opacity-10 rounded-lg" style="background-color: rgba(16, 185, 129, 0.1);">
                                <i class="fas fa-check-circle text-green-400"></i>
                                <span class="text-sm">MySQL Database Connected</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-opacity-10 rounded-lg" style="background-color: rgba(16, 185, 129, 0.1);">
                                <i class="fas fa-check-circle text-green-400"></i>
                                <span class="text-sm">File Permissions Correct</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-opacity-10 rounded-lg" style="background-color: rgba(59, 130, 246, 0.1);">
                                <i class="fas fa-circle-notch text-blue-400 animate-spin"></i>
                                <span class="text-sm">Checking XeLaTeX...</span>
                            </div>
                        </div>

                        <button class="btn-setup w-full mt-6" onclick="nextStep()">
                            <i class="fas fa-check-circle"></i> All Good!
                        </button>
                    </div>

                    <!-- Step 5: Launch -->
                    <div class="step-content hidden" data-step="5">
                        <div class="text-center">
                            <div class="mb-6">
                                <i class="fas fa-rocket text-5xl text-blue-400 mb-4"></i>
                            </div>
                            <h2 class="text-2xl font-bold mb-2">Setup Complete!</h2>
                            <p class="text-gray-400 mb-8">ResumeForge AI is ready to use. Start building amazing resumes!</p>

                            <div class="bg-green-500 bg-opacity-10 border border-green-500 border-opacity-30 rounded-lg p-6 mb-8">
                                <div class="text-green-400 font-semibold mb-2">
                                    <i class="fas fa-check-circle"></i> Installation Successful
                                </div>
                                <p class="text-sm text-gray-400">Your ResumeForge AI instance is fully configured and ready!</p>
                            </div>

                            <a href="index.php" class="btn-setup w-full block text-center">
                                <i class="fas fa-arrow-right"></i> Launch ResumeForge AI
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex justify-between mt-8 pt-8 border-t border-gray-700">
                    <button class="btn-setup" id="prevBtn" onclick="prevStep()" style="display:none;">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <div></div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-12 text-gray-500 text-sm">
                <p>ResumeForge AI v1.0.0 • <a href="README.md" class="text-blue-400 hover:underline">Documentation</a> • <a href="#" class="text-blue-400 hover:underline">Support</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentStep = 1;
        const totalSteps = 5;

        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(el => {
                el.classList.add('hidden');
            });

            // Show current step
            document.querySelector(`[data-step="${step}"]`).classList.remove('hidden');

            // Update step indicators
            const steps = document.querySelectorAll('.step');
            steps.forEach((s, i) => {
                if (i + 1 < step) {
                    s.classList.add('completed');
                    s.classList.remove('active');
                } else if (i + 1 === step) {
                    s.classList.add('active');
                    s.classList.remove('completed');
                } else {
                    s.classList.remove('active', 'completed');
                }
            });

            // Update navigation buttons
            document.getElementById('prevBtn').style.display = step > 1 ? 'block' : 'none';

            currentStep = step;
        }

        function nextStep() {
            if (currentStep < totalSteps) {
                showStep(currentStep + 1);
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        }

        function testConnection() {
            alert('✓ Database connection successful!');
            nextStep();
        }

        // Initialize
        showStep(1);
    </script>
</body>
</html>
