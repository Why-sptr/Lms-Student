# Sistem Course, Module & Assignment

## Struktur Relasi

### 1. Course → CourseClass → Modules & Assignments
```
Course (Kursus)
├── CourseClass (Kelas per course)
    ├── Modules (Materi pembelajaran: VIDEO, DOCUMENT, QUIZ, TEXT)
    └── Assignments (Tugas: ASSIGNMENT, QUIZ, EXAM)
        ├── AssignmentQuestions (Soal-soal)
        │   └── AssignmentOptions (Pilihan jawaban untuk MC)
        └── AssignmentSubmissions (Jawaban siswa)
            └── AssignmentAnswers (Detail jawaban per soal)
```

## Model Relations

### Course Model
- `classes()` - hasMany CourseClass
- `modules()` - hasManyThrough Module via CourseClass
- `assignments()` - hasManyThrough Assignment via CourseClass
- `creator()` - morphTo (Admin/Teacher)
- `category()` - belongsTo CourseCategory
- `enrollments()` - hasMany Enrollment

### CourseClass Model
- `course()` - belongsTo Course
- `teacher()` - belongsTo Teacher
- `modules()` - hasMany Module
- `assignments()` - hasMany Assignment
- `enrollments()` - hasMany Enrollment

### Module Model
- `courseClass()` - belongsTo CourseClass
- Fields: title, type, content, attachment, order_no, is_published

### Assignment Model
- `courseClass()` - belongsTo CourseClass
- `questions()` - hasMany AssignmentQuestion
- `submissions()` - hasMany AssignmentSubmission
- Fields: title, description, question_type, due_date, max_score, order_no

### AssignmentQuestion Model
- `assignment()` - belongsTo Assignment
- `options()` - hasMany AssignmentOption (untuk multiple choice)
- `answers()` - hasMany AssignmentAnswer
- Fields: question_text, question_type (MULTIPLE_CHOICE/ESSAY), order_no

### AssignmentSubmission Model
- `assignment()` - belongsTo Assignment
- `student()` - belongsTo User
- `answers()` - hasMany AssignmentAnswer
- Fields: submitted_at, score, status (SUBMITTED/GRADED/LATE), feedback

### AssignmentAnswer Model
- `submission()` - belongsTo AssignmentSubmission
- `question()` - belongsTo AssignmentQuestion
- `option()` - belongsTo AssignmentOption (jika multiple choice)
- Fields: answer_text, option_id, is_correct

## Routes (Admin & Teacher Access)

```php
admin/modules             - GET/POST   (index, create, store)
admin/modules/{module}    - GET/PUT/DELETE (show, edit, update, destroy)

admin/assignments         - GET/POST   (index, create, store)
admin/assignments/{id}    - GET/PUT/DELETE (show, edit, update, destroy)
```

## Controller Features

### ModuleController
- Filter: search, class, published status
- Teacher hanya bisa manage modules di kelas mereka
- Upload attachment (max 5MB) ke storage/modules/attachments
- Type: VIDEO, DOCUMENT, QUIZ, TEXT

### AssignmentController  
- Filter: search, class, type
- Teacher hanya bisa manage assignments di kelas mereka
- Type: ASSIGNMENT, QUIZ, EXAM
- Deadline & max score management
- View submissions & statistics

## Sidebar Menu

**Admin:**
- Manajemen Materi → /admin/modules
- Manajemen Tugas → /admin/assignments

**Teacher:**
- Materi → /admin/modules (filtered by teacher's classes)
- Tugas → /admin/assignments (filtered by teacher's classes)

## Database Migrations Applied

1. `2025_11_21_230000_update_assignments_table.php`
   - Added: title, description, due_date, max_score
   - Removed: question_text (moved to assignment_questions)

2. `2025_11_21_230100_add_feedback_to_assignment_submissions.php`
   - Added: feedback column for teacher comments

## Usage Flow

1. **Admin/Teacher creates Course** → via /admin/courses
2. **Create CourseClass** for the course (manual via DB or future UI)
3. **Add Modules** to class → /admin/modules/create
4. **Add Assignments** to class → /admin/assignments/create
5. **Add Questions** to assignment (future feature)
6. **Students submit** answers via student portal
7. **Teacher grades** submissions and provides feedback

## Next Steps (Optional)

- [ ] Create CourseClass CRUD UI
- [ ] Build AssignmentQuestion CRUD (add/edit questions)
- [ ] Student portal for viewing & submitting assignments
- [ ] Grading interface for teachers
- [ ] File upload for assignment submissions
- [ ] Auto-grading for multiple choice questions
