#!/bin/bash
# ResumeForge AI - Quick Start Script
# Run this to set up the project quickly

echo "🚀 ResumeForge AI - Quick Setup Script"
echo "======================================"
echo ""

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# Step 1: Check PHP
echo "Step 1: Checking PHP installation..."
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -v | head -n 1)
    print_success "PHP found: $PHP_VERSION"
else
    print_warning "PHP not found. Please install PHP 8.0+"
fi

# Step 2: Check MySQL
echo ""
echo "Step 2: Checking MySQL installation..."
if command -v mysql &> /dev/null; then
    print_success "MySQL found"
else
    print_warning "MySQL not found. Make sure MySQL is installed"
fi

# Step 3: Create required directories
echo ""
echo "Step 3: Creating required directories..."
mkdir -p generated
mkdir -p latex/generated
mkdir -p logs
print_success "Directories created"

# Step 4: Set permissions
echo ""
echo "Step 4: Setting file permissions..."
chmod -R 755 generated
chmod -R 755 latex/generated
chmod -R 755 logs
chmod -R 755 includes
print_success "Permissions set"

# Step 5: Check XeLaTeX
echo ""
echo "Step 5: Checking XeLaTeX installation..."
if command -v xelatex &> /dev/null; then
    print_success "XeLaTeX found"
else
    print_warning "XeLaTeX not found. Install it for PDF generation:"
    echo "  Ubuntu/Debian: sudo apt-get install texlive-xetex"
    echo "  Mac: brew install --cask mactex"
    echo "  Windows: Download from https://miktex.org/download"
fi

# Step 6: Database setup
echo ""
echo "Step 6: Database setup"
print_info "Import database.sql into your MySQL database"
print_info "Run the following in phpMyAdmin or MySQL CLI:"
echo "  CREATE DATABASE resumeforge_ai;"
echo "  USE resumeforge_ai;"
echo "  SOURCE database.sql;"

# Step 7: Configuration
echo ""
echo "Step 7: Configuration"
print_info "Edit includes/config.php with your database credentials:"
echo "  DB_HOST: localhost"
echo "  DB_USER: root"
echo "  DB_PASS: your_password"
echo "  DB_NAME: resumeforge_ai"

# Summary
echo ""
echo "======================================"
echo -e "${GREEN}Setup Complete!${NC}"
echo "======================================"
echo ""
echo "Next steps:"
echo "1. Access setup wizard: http://localhost/resume/setup.php"
echo "2. Or go directly to: http://localhost/resume/"
echo ""
echo "Documentation:"
echo "  - Main: README.md"
echo "  - Project Summary: PROJECT_SUMMARY.md"
echo "  - Database: database.sql"
echo ""
print_success "Ready to build amazing resumes!"
