# ResumeForge AI - URL Map & API Reference

## 🌐 Main Pages

### Landing Page & Marketing
- **`/`** or `/index.php`
  - Hero section with CTA
  - Feature showcase
  - Template gallery
  - Pricing tiers
  - FAQ section
  - Testimonials

### Resume Builder
- **`/builder.php`**
  - Main resume creation interface
  - Dynamic form with all sections
  - Progress tracker
  - Auto-save functionality
  - Live preview
  - Query params:
    - `?id=<resume_id>` - Edit existing resume
    - `?template=<template_name>` - Select template

### Resume Preview
- **`/preview.php`**
  - Live resume preview
  - Zoom controls
  - Template switcher
  - Print functionality
  - Query params:
    - `?id=<resume_id>` - Preview specific resume
    - `?template=<template_name>` - Preview with template
    - `?demo=1` - Demo mode (sample data)

### Templates Gallery
- **`/templates.php`**
  - Browse all available templates
  - Template previews
  - Feature comparison
  - Template selection
  - Category filtering

### AI Tools
- **`/ai-tools.php`**
  - Bullet point generator
  - Grammar improver
  - ATS optimizer
  - Keyword suggester
  - Summary generator
  - Resume scorer

### LaTeX & PDF Generation
- **`/generate.php`**
  - LaTeX code viewer
  - PDF generation
  - Export options
  - File downloads
  - Query params:
    - `?id=<resume_id>` - Generate for specific resume
    - `?template=<template_name>` - Use specific template

### Setup Wizard
- **`/setup.php`**
  - Interactive installation wizard
  - Database configuration
  - Permission checker
  - System verification

---

## 📡 API Endpoints

### Resume Management

#### Save Resume
```
POST /api/save-resume.php
Content-Type: application/x-www-form-urlencoded

Parameters:
  resume_id      - Resume ID (required)
  template       - Template name (optional)
  fullName       - User's full name
  email          - Email address
  phone          - Phone number
  linkedin       - LinkedIn URL
  github         - GitHub URL
  portfolio      - Portfolio URL
  summary        - Professional summary
  [education_*]  - Education fields
  [experience_*] - Experience fields

Response:
{
  "success": true,
  "message": "Resume saved successfully",
  "resume_id": "123"
}
```

#### Get Resume
```
GET /api/get-resume.php?id=<resume_id>

Response:
{
  "success": true,
  "data": {
    "resume": {...},
    "personal": {...},
    "education": [...],
    "experience": [...],
    "skills": [...],
    "projects": [...]
  }
}
```

### AI Features

#### Enhance Bullet Points
```
POST /api/ai-enhance.php?action=enhance_bullet
Content-Type: application/x-www-form-urlencoded

Parameters:
  text - Text to enhance

Response:
{
  "success": true,
  "suggestions": [
    "Enhanced bullet point 1",
    "Enhanced bullet point 2",
    "Enhanced bullet point 3"
  ]
}
```

#### Check Grammar
```
POST /api/ai-enhance.php?action=check_grammar
Content-Type: application/x-www-form-urlencoded

Parameters:
  text - Text to check

Response:
{
  "success": true,
  "original": "original text",
  "improved": "improved text",
  "issues_found": 2,
  "tone": "professional"
}
```

#### Analyze ATS
```
POST /api/ai-enhance.php?action=ats_score
Content-Type: application/x-www-form-urlencoded

Parameters:
  text - Resume text

Response:
{
  "success": true,
  "ats_score": 92,
  "recommendations": [
    "Add more action verbs",
    "Include quantifiable results",
    "Use standard section headers"
  ]
}
```

#### Suggest Keywords
```
POST /api/ai-enhance.php?action=keywords
Content-Type: application/x-www-form-urlencoded

Parameters:
  text - Job title or industry

Response:
{
  "success": true,
  "keywords": [
    "Leadership",
    "Project Management",
    "Agile",
    "Communication"
  ]
}
```

### PDF Generation

#### Generate PDF
```
POST /api/generate-pdf.php
Content-Type: application/x-www-form-urlencoded

Parameters:
  resume_id - Resume ID (required)
  template  - Template name (optional)

Response:
{
  "success": true,
  "message": "PDF generated successfully",
  "pdf_url": "/resume/generated/resume_123.pdf",
  "file_size": 245000
}
```

---

## 🔐 Authentication

**Current Status:** No authentication required (per specifications)

Future authentication implementation:
- Session-based authentication
- JWT tokens for API
- Role-based access control

---

## 📁 File Upload Endpoints

(To be implemented)

### Upload Resume Photo
```
POST /api/upload.php
Content-Type: multipart/form-data

Parameters:
  file    - Image file
  type    - 'photo' or 'document'
  max_size - 5MB

Allowed types: jpg, jpeg, png, gif
```

---

## 🎨 Template System

### Available Templates
1. **academic** - Academic CV format
2. **ats** - ATS-optimized format
3. **corporate** - Corporate format
4. **developer** - Developer format
5. **creative** - Creative format
6. **research** - Research CV format

### Template Selection
```
// In builder.php
?template=corporate

// In templates.php
selectTemplate('corporate')
```

---

## 💾 Database Queries

### Get All Resumes
```sql
SELECT * FROM resumes ORDER BY created_at DESC;
```

### Get Resume with All Data
```sql
SELECT * FROM resumes r
LEFT JOIN personal_info p ON r.id = p.resume_id
LEFT JOIN education e ON r.id = e.resume_id
LEFT JOIN experience ex ON r.id = ex.resume_id
WHERE r.id = ?;
```

### Get Resume Overview
```sql
SELECT * FROM resume_overview;
```

### Update Resume
```sql
UPDATE resumes SET template = ?, updated_at = NOW() WHERE id = ?;
```

---

## 🔍 Search & Filter

### By Template
```
GET /api/get-resume.php?id=<id>&template=<template>
```

### By Date Range
```
GET /api/resumes.php?from=<date>&to=<date>
```

### By Status
```
GET /api/resumes.php?status=published|draft
```

---

## 📊 Analytics Endpoints

(To be implemented)

### Resume Creation Stats
```
GET /api/analytics/created.php?period=week|month|year
```

### AI Feature Usage
```
GET /api/analytics/ai-usage.php
```

### PDF Generation Stats
```
GET /api/analytics/pdf.php?template=<template>
```

---

## 🚨 Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Invalid input provided"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Resume not found"
}
```

### 500 Server Error
```json
{
  "success": false,
  "message": "Server error occurred"
}
```

---

## 📝 Webhook Events

(To be implemented)

### Resume Created
```
POST /webhook/resume-created
{
  "event": "resume.created",
  "resume_id": "123",
  "timestamp": "2026-05-10T10:00:00Z"
}
```

### PDF Generated
```
POST /webhook/pdf-generated
{
  "event": "pdf.generated",
  "resume_id": "123",
  "pdf_url": "...",
  "timestamp": "2026-05-10T10:00:00Z"
}
```

---

## 🔐 API Security

### CORS Headers
```
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET, POST, PUT, DELETE
Access-Control-Allow-Headers: Content-Type, Authorization
```

### Rate Limiting
- **Default:** 60 requests per minute
- **Authentication:** 300 requests per minute

### API Keys
(To be implemented)

```
Authorization: Bearer <API_KEY>
```

---

## 📚 API Documentation

**Base URL:** `http://localhost/resume/api/`

**Format:** JSON

**Status Codes:**
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `404` - Not Found
- `500` - Server Error

---

## 🧪 Testing API Endpoints

### Using cURL

```bash
# Save Resume
curl -X POST http://localhost/resume/api/save-resume.php \
  -d "resume_id=1&fullName=John Doe&email=john@example.com"

# Get Resume
curl -X GET "http://localhost/resume/api/get-resume.php?id=1"

# Enhance Bullet
curl -X POST "http://localhost/resume/api/ai-enhance.php?action=enhance_bullet" \
  -d "text=Made attendance system"

# Analyze ATS
curl -X POST "http://localhost/resume/api/ai-enhance.php?action=ats_score" \
  -d "text=resume content here"

# Generate PDF
curl -X POST http://localhost/resume/api/generate-pdf.php \
  -d "resume_id=1&template=corporate"
```

### Using Postman

1. Import collection from `/api/postman-collection.json`
2. Set environment variables:
   - `base_url`: `http://localhost/resume`
   - `resume_id`: `1`
3. Run requests

### Using JavaScript/AJAX

```javascript
// Fetch resume data
fetch('/resume/api/get-resume.php?id=1')
  .then(r => r.json())
  .then(data => console.log(data));

// Save resume
fetch('/resume/api/save-resume.php', {
  method: 'POST',
  body: new FormData(document.getElementById('resumeForm'))
})
  .then(r => r.json())
  .then(data => console.log(data));
```

---

## 📱 Mobile API

All endpoints support:
- **Response Format:** JSON
- **CORS:** Enabled
- **Compression:** Gzip
- **Cache:** Controlled

---

## 🔄 Data Flow

```
User Input
    ↓
builder.php Form
    ↓
Validation (main.js)
    ↓
AJAX Call to API
    ↓
api/save-resume.php
    ↓
Database (MySQL)
    ↓
JSON Response
    ↓
Update UI (main.js)
    ↓
Confirmation Message
```

---

## 📞 Support URLs

- **Documentation:** `/README.md`
- **API Docs:** `/api/docs.md`
- **Setup Guide:** `/setup.php`
- **Issues:** Report via GitHub

---

**Last Updated:** 2026-05-10
**Version:** 1.0.0
**Status:** Production Ready
