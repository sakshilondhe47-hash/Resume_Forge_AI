# 🚀 ResumeForge AI - Developer Quick Reference

## 📋 Quick Links

- [File Structure](#file-structure)
- [Key Files](#key-files)
- [Important Constants](#important-constants)
- [Common Functions](#common-functions)
- [Database Tables](#database-tables)
- [CSS Classes](#css-classes)
- [JavaScript Objects](#javascript-objects)
- [API Endpoints](#api-endpoints)
- [Debugging Tips](#debugging-tips)

---

## 📁 File Structure Quick Reference

```
resume/
├── index.php              ← Landing page (start here)
├── builder.php            ← Main resume form
├── preview.php            ← Live preview
├── generate.php           ← LaTeX/PDF
├── templates.php          ← Template gallery
├── ai-tools.php           ← AI features
├── setup.php              ← Setup wizard
├── assets/
│   ├── css/main.css       ← All styling (800+ lines)
│   └── js/main.js         ← All JS logic (400+ lines)
├── includes/
│   ├── config.php         ← Database connection
│   ├── database.php       ← Schema creation
│   ├── helpers.php        ← Utility functions
│   ├── header.php         ← Common header
│   └── footer.php         ← Common footer
├── api/
│   ├── save-resume.php
│   ├── ai-enhance.php
│   ├── generate-pdf.php
│   └── get-resume.php
├── database.sql           ← Full schema
└── README.md              ← Full documentation
```

---

## 🔑 Key Files to Know

### `includes/config.php`
- Database connection setup
- Global constants
- Session initialization
- Edit this with your DB credentials

### `includes/database.php`
- Creates all tables on include
- Run once, then safe to leave
- Contains `createDatabaseTables()` function

### `assets/css/main.css`
- All styling in one file
- CSS variables at top
- Animations defined with @keyframes
- Responsive media queries at bottom

### `assets/js/main.js`
- All JavaScript in one file
- Exports to `window.ResumeForge` global
- AJAX wrapper function `apiCall()`
- Event delegation for dynamic fields

---

## ⚙️ Important Constants

```php
// In includes/config.php

// Database
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'resumeforge_ai';

// Application
const APP_NAME = 'ResumeForge AI';
const APP_VERSION = '1.0.0';
const APP_URL = 'http://localhost/resume';

// Paths
const GENERATED_PATH = '/resume/generated/';
const LATEX_PATH = '/resume/latex/';

// Features
const MAX_FILE_SIZE = 50000000; // 50MB
```

---

## 🛠️ Common Functions

### PHP (in `includes/helpers.php`)

```php
// Sanitize user input
sanitize($string)

// Escape LaTeX special characters
escapeLaTeX($text)

// Generate unique resume ID
generateResumeId()

// Get all resume data
getResumeData($conn, $resume_id)

// Validate email
validateEmail($email)

// Log activity
logActivity($conn, $action, $details)

// Format file size
getFileSizeFormatted($bytes)
```

### JavaScript (in `assets/js/main.js`)

```javascript
// Initialize everything on page load
initializeAnimations()
initializeFormHandlers()
initializeDynamicFields()
initializeButtons()

// Dynamic field management
addDynamicField(fieldType)
removeField(btn)

// UI helpers
showNotification(message, type, duration)
showLoading(elementId)
copyToClipboard(text)

// API communication
apiCall(endpoint, method, data)

// Form operations
setupAutoSave(formId, endpoint)
exportToJSON()
downloadFile(data, filename)

// Utilities
debounce(func, delay)
formatDate(date)
calculateReadingTime(text)
```

---

## 💾 Database Tables

### `resumes` (Main table)
```sql
id            INT PRIMARY KEY AUTO_INCREMENT
user_id       INT (for future auth)
title         VARCHAR(255)
template      VARCHAR(50) DEFAULT 'corporate'
data          JSON (stores form data)
created_at    TIMESTAMP
updated_at    TIMESTAMP
is_published  BOOLEAN DEFAULT FALSE
```

### `personal_info`
```sql
id           INT PRIMARY KEY AUTO_INCREMENT
resume_id    INT FOREIGN KEY
fullName     VARCHAR(255)
email        VARCHAR(255)
phone        VARCHAR(20)
linkedin     VARCHAR(255)
github       VARCHAR(255)
portfolio    VARCHAR(255)
summary      LONGTEXT
```

### Other Tables
- `education` - University, degree, graduation date
- `experience` - Company, position, dates, description
- `skills` - Skill name, proficiency level, category
- `projects` - Project name, description, link, tech stack
- `publications` - Title, venue, date, link
- `certifications` - Cert name, issuer, date
- `references` - Name, title, company, contact
- `generated_pdfs` - Track PDF generation history

---

## 🎨 CSS Classes Reference

### Layout
```css
.glass-card        /* Glassmorphism effect */
.dashboard-sidebar /* Fixed left sidebar */
.dashboard-main    /* Main content area */
.container-fluid   /* Full width container */
```

### Buttons
```css
.btn-modern        /* Base button style */
.btn-primary       /* Primary blue button */
.btn-secondary     /* Secondary purple button */
.btn-danger        /* Danger red button */
.btn-success       /* Success green button */
```

### Forms
```css
.form-control-modern    /* Input field */
.form-floating-modern   /* Floating label input */
.form-group             /* Form group wrapper */
```

### Text
```css
.gradient-text     /* Gradient text color */
.text-muted        /* Dimmed text */
.text-primary      /* Primary color text */
```

### Animations
```css
[data-aos]         /* AOS animated element */
@keyframes fadeInUp
@keyframes slideInLeft
@keyframes pulse-glow
@keyframes float
```

---

## 💻 JavaScript Objects & Methods

### Global Object
```javascript
window.ResumeForge = {
  // All functions exported here
  addDynamicField: function(type) {...}
  removeField: function(btn) {...}
  apiCall: function(endpoint, method, data) {...}
  // ... etc
}

// Usage
ResumeForge.addDynamicField('education')
ResumeForge.apiCall('/api/save-resume.php', 'POST', data)
```

### Form Data Structure
```javascript
{
  resume_id: "abc123",
  template: "corporate",
  fullName: "John Doe",
  email: "john@example.com",
  education: [
    {
      school: "MIT",
      degree: "BS",
      field: "Computer Science",
      startDate: "2020-01",
      endDate: "2024-05"
    }
  ],
  experience: [...],
  skills: {...},
  projects: [...]
}
```

---

## 🌐 API Endpoints

### Endpoints Overview
```
POST   /api/save-resume.php      ← Save resume data
GET    /api/get-resume.php       ← Get resume data
POST   /api/generate-pdf.php     ← Generate PDF
POST   /api/ai-enhance.php       ← AI features
```

### Response Format
```javascript
{
  success: true,              // Always present
  message: "...",             // Status message
  data: {...},                // Response data
  error: "..."                // Error details if failed
}
```

---

## 🐛 Debugging Tips

### Enable Debug Mode
Edit `includes/config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Check Database Connection
```php
// In any PHP file
echo $conn->connect_error;
```

### Debug AJAX
```javascript
// In browser console
ResumeForge.apiCall('/api/get-resume.php', 'GET', {id: 1})
  .then(r => r.json())
  .then(data => console.log(data))
```

### View Network Requests
1. Open DevTools (F12)
2. Go to Network tab
3. Perform action
4. Check request/response

### Check Local Storage
```javascript
// In console
localStorage.getItem('selectedTemplate')
localStorage.getItem('resumeDraft')
```

### Database Queries
```sql
-- Check if resume exists
SELECT * FROM resumes WHERE id = 1;

-- Check personal info
SELECT * FROM personal_info WHERE resume_id = 1;

-- Count records
SELECT COUNT(*) FROM resumes;
```

---

## 🔧 Common Tasks

### Add a New Form Field

1. Add input in HTML (builder.php)
   ```html
   <input type="text" name="newField" class="form-control-modern">
   ```

2. Add database column
   ```sql
   ALTER TABLE personal_info ADD newField VARCHAR(255);
   ```

3. Update `getResumeData()` in helpers.php
   ```php
   $data['newField'] = $row['newField'];
   ```

### Add a New AI Feature

1. Create function in ai-tools.php
   ```php
   function newAIFeature() { ... }
   ```

2. Add case in api/ai-enhance.php
   ```php
   case 'new_feature':
     // Logic here
     break;
   ```

3. Add UI in ai-tools.php
   ```html
   <div class="glass-card">...</div>
   ```

### Add a New Template

1. Create template CSS in main.css
   ```css
   .template-newtemplate { ... }
   ```

2. Add renderer function in preview.php
   ```php
   function renderNewTemplateTemplate() { ... }
   ```

3. Add to templates.php gallery
   ```php
   $templates[] = ['name' => 'newtemplate', ...];
   ```

### Change Color Scheme

Edit main.css variables:
```css
:root {
  --primary: #3B82F6;      /* Primary blue */
  --secondary: #8B5CF6;    /* Secondary purple */
  --success: #10B981;      /* Success green */
  --dark: #0F172A;         /* Dark background */
}
```

---

## 📝 Code Standards

### PHP
- Use mysqli prepared statements
- Always sanitize user input
- Use proper indentation (4 spaces)
- Comment complex logic
- Return JSON from API endpoints

### JavaScript
- Use const/let (not var)
- Use arrow functions when possible
- Use async/await for promises
- Modular, reusable functions
- Export to global object

### CSS
- Use CSS variables for colors
- Mobile-first responsive design
- BEM naming convention
- Group related styles
- Animations use @keyframes

---

## 🚀 Deployment Checklist

- [ ] Update database credentials in config.php
- [ ] Set APP_DEBUG to false
- [ ] Create necessary directories (generated, latex, logs)
- [ ] Set proper file permissions (755)
- [ ] Install XeLaTeX on server
- [ ] Configure SSL certificate
- [ ] Test all API endpoints
- [ ] Test PDF generation
- [ ] Verify email sending (if configured)
- [ ] Set up database backups
- [ ] Configure CDN for static assets
- [ ] Enable caching in .htaccess
- [ ] Monitor error logs

---

## 📞 Quick Support

### Common Errors

**"Database connection failed"**
- Check includes/config.php credentials
- Verify MySQL is running
- Check database exists

**"Permission denied" on PDF generation**
- Run: `chmod -R 755 generated latex/`
- Check Apache user permissions
- Verify XeLaTeX is installed

**"AJAX requests failing"**
- Check browser console for errors
- Verify API endpoint file exists
- Check Content-Type headers

**"Styles not loading"**
- Clear browser cache (Ctrl+Shift+Del)
- Verify assets/css/main.css exists
- Check browser DevTools console

---

## 📚 Documentation Files

- **README.md** - Complete user & developer guide
- **PROJECT_SUMMARY.md** - Project overview & stats
- **API_REFERENCE.md** - Full API documentation
- **SETUP_GUIDE.md** - Installation instructions
- **this file** - Developer quick reference

---

## 🎯 Key Takeaways

1. **Entry Point**: Start at `index.php`
2. **Main Logic**: `assets/js/main.js` & `assets/css/main.css`
3. **Database**: Initialized via `database.sql`
4. **API**: All endpoints in `/api/` folder
5. **Configuration**: Edit `includes/config.php`
6. **Styling**: Use CSS variables for consistency
7. **Errors**: Check browser console & error logs

---

**Happy Coding! 🎉**

*For full documentation, see README.md*
*For API details, see API_REFERENCE.md*
*For setup help, see SETUP_GUIDE.md*
