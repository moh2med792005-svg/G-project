# AI JobHub - Next Generation AI-Powered Job Matching System

AI JobHub is a production-style Laravel web application designed to connect job seekers (Candidates) and employers/recruiters (Admins) through smart algorithm-driven skill matching, automated qualification gap analysis, and interactive AI career assistants.

---

## 🚀 Key Features

### 1. Dual-Role Architecture (Admin & Candidate)
- **Role-based Authentication & Authorization:** Controlled access through dedicated middleware (`AdminMiddleware`) and granular route groups.
- **Admin Portal:**
  - Complete Job Posting CRUD with categories, salary, location, work type, and deadline.
  - Categories management with automatic slug generation.
  - Candidate directory & detailed profile inspection with resume viewer.
  - Job application workflow management (Pending, Reviewed, Interview, Accepted, Rejected).
  - Admin AI Assistant for hiring market trends, analytics, and drafting job specs.
- **Candidate Portal:**
  - Modern Dashboard featuring real-time AI Job Recommendations scored by skill compatibility.
  - Profile & Resume Management (PDF/DOCX upload, profile bio, job title, skills tagging).
  - Job Search & Exploration with multi-filter support (keyword, category, work type).
  - Single-click Job Applications with duplicate prevention and status tracker.
  - Interactive AI Career Assistant for interview preparation and skill gap recommendations.

### 2. Intelligent AI & Service Layer
- **`JobMatchingService`:** Computes match percentages between candidate profiles and job requirements in real time.
- **`SkillGapService`:** Compares candidate skills against requirements to highlight missing competencies and learning paths.
- **`AiService`:** Integrated with Google Gemini / Generative AI APIs with graceful fallback mechanisms.

---

## 🛠️ Tech Stack

- **Backend:** Laravel 13+, PHP 8.3+, Eloquent ORM, MySQL
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Testing:** PHPUnit / Pest Test Suite (100% passing tests)

---

## 🔑 Default Seeded Credentials

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@aijobhub.com` | `password` |
| **Candidate** | `candidate@aijobhub.com` | `password` |

*(Plus 9 additional seeded candidates and 20 sample job listings across multiple categories).*

---

## 💻 Installation & Setup

1. **Clone repository & enter directory:**
   ```bash
   cd ai-jobhub
   ```

2. **Install Composer dependencies:**
   ```bash
   composer install
   ```

3. **Configure Environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Migrations & Seeders:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **Run the Test Suite:**
   ```bash
   php artisan test
   ```

6. **Start Local Server:**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.
