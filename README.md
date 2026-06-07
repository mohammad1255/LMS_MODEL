# University TMS

**University TMS** is a university-oriented web application built with **Laravel 12** and **Filament 3**.  
The system helps universities manage academic tasks, users, departments, courses, lecture materials, exams, news, comments, notifications, and student interaction from one modern dashboard.

---

## 📌 Project Overview

University TMS provides a centralized platform for academic administration and student follow-up.  
It supports multiple user roles such as super admin, dean, professor, representative student, and student, with different permissions and dashboard views for each role.

The project includes modules for:

- Managing users, profiles, roles, and permissions.
- Managing faculties, departments, academic years, and courses.
- Uploading course materials as PDF files.
- Extracting and summarizing PDF materials through an external AI service.
- Creating questions, exams, exam attempts, and exam answers.
- Managing university tasks, subtasks, priorities, deadlines, and attachments.
- Publishing news with global or department-specific visibility.
- Supporting comments, likes, reactions, and database notifications.
- Tracking student material progress and student course reviews.

---

## 🚀 Main Features

### 👥 User & Role Management

- User registration and authentication.
- User profiles with image, phone, address, bio, and department.
- Role-based access control using **Spatie Laravel Permission**.
- Supported roles:
  - `super_admin`
  - `dean`
  - `professor`
  - `representative_student`
  - `student`

### 🏛️ Academic Management

- Manage faculties.
- Manage departments.
- Manage academic years.
- Manage courses and assign them to departments and academic years.

### 📚 Course Materials

- Upload PDF lecture files.
- Store extracted text from course materials.
- Store AI-generated summaries.
- Track number of extracted paragraphs and chunks.
- Allow students to view materials based on their department and courses.

### 🤖 AI PDF Summarization

The system can communicate with an external Flask AI service using the environment variable:

```env
AI_API_URL=http://127.0.0.1:5000
```

The Laravel app sends uploaded PDF files to:

```text
/summarize-pdf
```

Expected AI response fields may include:

- `success`
- `extracted_text`
- `final_summary`
- `parts`
- `paragraphs_count`
- `chunks_count`

> Note: The AI service itself is external and must be running separately if AI extraction and summarization are required.

### ✅ Task Management

- Create and assign tasks.
- Set priority, status, due date, and attachments.
- Add subtasks to each task.
- Track pending, in-progress, and completed tasks.
- Support task comments and notifications.

### 📰 News Feed

- Publish university news.
- Add images to news posts.
- Control audience visibility:
  - Global news.
  - Department-only news.
- Support comments, likes, and reactions.

### 🧪 Exams & Questions

- Create question banks.
- Support multiple question types such as:
  - Multiple choice.
  - True / false.
  - Short answer.
- Create exams linked to courses.
- Store exam attempts and student answers.

### 📊 Dashboard & Widgets

The Filament dashboard includes widgets for:

- KPIs and statistics.
- Tasks by status.
- Created vs completed tasks.
- Upcoming deadlines.
- Overdue tasks.
- Notifications.
- Weekly calendar.
- Student progress.
- Department news chart.

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12 |
| PHP Version | PHP 8.2+ |
| Admin Panel | Filament 3 |
| Frontend Build Tool | Vite |
| UI | Blade, Tailwind CSS, Bootstrap |
| Interactivity | Livewire, Alpine.js |
| Database | MySQL / MariaDB / SQLite |
| Roles & Permissions | Spatie Laravel Permission |
| Notifications | Laravel Database Notifications |
| File Storage | Laravel Public Storage |
| Optional AI Service | Flask API for PDF extraction and summarization |

---

## 📁 Project Structure

```text
university_TMS/
├── app/
│   ├── Filament/
│   │   ├── Pages/
│   │   ├── Resources/
│   │   └── Widgets/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Livewire/
│   ├── Models/
│   ├── Observers/
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   ├── dashboard.php
│   └── filament/admin.php
├── public/
├── storage/
├── composer.json
├── package.json
└── README.md
```

---

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/your-username/university_TMS.git
cd university_TMS
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install JavaScript dependencies

```bash
npm install
```

### 4. Create environment file

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure database

#### Option A: MySQL / MariaDB

Update the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=university_tms
DB_USERNAME=root
DB_PASSWORD=
```

Create the database manually, then continue with migrations.

#### Option B: SQLite

Create the SQLite database file:

```bash
touch database/database.sqlite
```

Then update `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/university_TMS/database/database.sqlite
```

### 7. Run migrations and seeders

```bash
php artisan migrate --seed
```

### 8. Create storage link

```bash
php artisan storage:link
```

### 9. Run the development server

```bash
php artisan serve
```

### 10. Run frontend assets

In another terminal:

```bash
npm run dev
```

---

## 🔐 Default Login Accounts

After running the seeders, the following test accounts are available:

| Role | Email | Password |
|---|---|---|
| Super Admin | `super@admin.com` | `password` |
| Dean | `dean@university.com` | `password` |
| Dean | `dean.eng@university.com` | `password` |
| Professor | `prof.john@university.com` | `password` |
| Professor | `prof.sara@university.com` | `password` |
| Professor | `prof.omar@university.com` | `password` |
| Representative Student | `leader@student.com` | `password` |
| Student | `student@university.com` | `password` |

---

## 🌐 Application URLs

| Page | URL |
|---|---|
| Home Page | `http://127.0.0.1:8000` |
| Filament Panel | `http://127.0.0.1:8000/adminPanel` |
| Filament Register | `http://127.0.0.1:8000/adminPanel/register` |

---

## 🧪 Useful Commands

Run migrations:

```bash
php artisan migrate
```

Run seeders:

```bash
php artisan db:seed
```

Refresh database with seeders:

```bash
php artisan migrate:fresh --seed
```

Clear application cache:

```bash
php artisan optimize:clear
```

Run tests:

```bash
php artisan test
```

Build frontend assets for production:

```bash
npm run build
```

Run the full development command defined in `composer.json`:

```bash
composer run dev
```

---

## 🔔 Notifications

The project uses Laravel database notifications and Filament database notifications.  
The panel is configured to poll notifications every 15 seconds.

---

## 📦 File Uploads

Uploaded files are stored using Laravel storage.  
Make sure to run:

```bash
php artisan storage:link
```

Uploaded public files will be accessible from:

```text
public/storage
```

---

## 🤖 AI Service Configuration

To enable PDF extraction and summarization, add this variable to `.env`:

```env
AI_API_URL=http://127.0.0.1:5000
```

The AI service should expose this endpoint:

```text
POST /summarize-pdf
```

The request sends the PDF file using multipart form data under the field name:

```text
file
```


---

## 🧠 Arabic PDF AI Service / Flask API

The project can be integrated with a separate **Flask-based Arabic PDF summarization service**.  
This service receives Arabic PDF files, extracts their text using **PyMuPDF**, splits long content into manageable chunks, summarizes each part using a locally saved **Transformer Seq2Seq model**, then returns both the extracted text and the final generated summary.

### Purpose

This service is used by the Laravel application to support automatic processing of lecture materials and PDF course files.  
When a professor or administrator uploads a PDF material, the Laravel system can send the file to the Flask API, receive the extracted text, generate an AI summary, and store the result inside the course material record.

### Service Location

The Flask service is implemented in:

```text
app.py
```

It expects the trained Arabic summarization model to exist in the following folder:

```text
final_arabic_summarization_model/
```

This folder must be placed in the same directory as `app.py`.

### Main Dependencies

The AI service depends on the following Python packages:

| Package | Usage |
|---|---|
| Flask | Exposes the API endpoints |
| PyMuPDF / fitz | Extracts text blocks from PDF files |
| torch | Runs the summarization model on CPU or GPU |
| transformers | Loads the tokenizer and Seq2Seq model |
| Werkzeug | Secures uploaded file names |

Install dependencies manually or through a `requirements.txt` file:

```bash
pip install flask torch pymupdf transformers sentencepiece
```

> Note: `sentencepiece` may be required depending on the tokenizer used by the Arabic summarization model.

### Running the AI Service

From the directory that contains `app.py` and `final_arabic_summarization_model/`, run:

```bash
python app.py
```

By default, the service runs on:

```text
http://127.0.0.1:5000
```

The Laravel `.env` file should include:

```env
AI_API_URL=http://127.0.0.1:5000
```

### Supported File Type and Upload Limit

| Setting | Value |
|---|---|
| Allowed file type | PDF only |
| Upload field name | `file` |
| Maximum upload size | 100 MB |
| Temporary upload folder | `uploads/` |

Uploaded files are stored temporarily, processed, and then deleted automatically after the request is completed.

### Available API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/` | Returns service status and available routes |
| GET | `/health` | Checks whether the Flask service is running and returns device/model info |
| POST | `/summarize-pdf` | Main endpoint used by Laravel to extract and summarize a PDF file |
| POST | `/extract` | Extracts PDF text only without summarization |
| POST | `/summarize` | Summarizes plain text sent directly in the request |

### Main Endpoint: `POST /summarize-pdf`

Laravel sends a PDF file using `multipart/form-data` with the field name:

```text
file
```

Example response:

```json
{
  "success": true,
  "filename": "lecture.pdf",
  "paragraphs_count": 25,
  "chunks_count": 4,
  "extracted_text": "...",
  "summary": "...",
  "final_summary": "...",
  "parts": [
    {
      "part_number": 1,
      "original_chars": 3200,
      "summary": "..."
    }
  ]
}
```

The response includes both `summary` and `final_summary` to keep compatibility with different Laravel-side implementations.

### Internal Processing Flow

```text
PDF Upload
   ↓
Validate file type and size
   ↓
Save PDF temporarily
   ↓
Extract text blocks from PDF pages using PyMuPDF
   ↓
Clean Arabic text and remove invisible characters
   ↓
Split long paragraphs into token-safe chunks
   ↓
Summarize each chunk using the local Transformer model
   ↓
Build a final summary from all partial summaries
   ↓
Return JSON response to Laravel
   ↓
Delete the temporary uploaded file
```

### Text Extraction Strategy

The service extracts text from PDF pages based on text blocks instead of reading the entire PDF as one continuous string.  
This helps preserve paragraph structure and improves summarization quality. Very short blocks, such as page numbers or small headers, are ignored.

### Summarization Strategy

Long PDF content is divided into smaller chunks to fit the model input limit. Each chunk is summarized individually, then the partial summaries are combined and summarized again when needed to produce one final summary.

Default summarization settings:

| Parameter | Value |
|---|---|
| Max input length | 512 tokens |
| Max chunk length | 430 tokens |
| Max summary length | 160 tokens |
| Min summary length | 20 tokens |
| Beam search | 4 beams |
| No-repeat n-gram size | 3 |
| Repetition penalty | 2.0 |

### Hardware Support

The service automatically uses GPU if CUDA is available; otherwise, it runs on CPU:

```text
cuda if available, otherwise cpu
```

### Important Notes

- The AI model folder is required and must not be missing.
- The service currently supports text-based PDF files only.
- Scanned PDF files or image-only PDFs may fail because OCR is not included.
- CORS is enabled for local testing.
- For production deployment, disable Flask debug mode and restrict CORS origins.
- Large AI model files should preferably be excluded from Git and documented separately.

---

## 🔒 Important Security Notes

Before pushing the project to GitHub:

1. Do **not** upload the real `.env` file.
2. Make sure `.env` exists inside `.gitignore`.
3. If `.env` was already added to Git tracking, remove it using:

```bash
git rm --cached .env
git commit -m "Remove .env from repository"
```

4. Do not push passwords, API keys, database credentials, or private tokens.
5. Use `.env.example` to document required environment variables safely.

---

## 🧾 Main Database Tables

The project includes migrations for the following main tables:

- `users`
- `profiles`
- `faculties`
- `departments`
- `academic_years`
- `courses`
- `course_materials`
- `questions`
- `exams`
- `exam_questions`
- `exam_attempts`
- `exam_answers`
- `tasks`
- `subtasks`
- `news`
- `comments`
- `likes`
- `news_reactions`
- `student_reviews`
- `student_material_progress`
- `notifications`
- `roles`
- `permissions`

---

## 👨‍💻 Development Notes

- The main administration interface is implemented using Filament resources.
- Authorization is handled through roles and permissions.
- Students, professors, deans, and admins see different data depending on their role and department.
- PDF summarization depends on an external AI API and is optional for basic project usage.
- The project supports both classic Laravel routes and Filament panel routes.

---

## 📄 License

This project is open-source and can be used for academic and educational purposes.

---

## ✨ Author

Developed as a university task and academic management system project.
