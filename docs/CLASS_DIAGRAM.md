# System class diagram

This diagram covers the main domain classes and attendance verification flow in the NUML student management and LMS system. It focuses on the student, academic, LMS, and face attendance areas; utility and lookup models are omitted for readability.

```mermaid
classDiagram
direction LR

class User {
  +id
  +name
  +user_type
  +reference_photo_path
  +student_record()
  +teacher_assignments()
}

class StudentRecord {
  +user_id
  +my_class_id
  +section_id
  +my_parent_id
  +adm_no
  +user()
  +my_class()
  +section()
}

class MyClass {
  +name
  +section()
  +student_record()
}

class Section {
  +name
  +active
  +student_record()
}

class Subject {
  +name
  +my_class_id
}

class Course {
  +title
  +code
  +my_class_id
  +subject_id
  +teacherAssignments()
}

class TeacherAssignment {
  +course_id
  +my_class_id
  +section_id
  +teacher_id
}

class TimeTableRecord {
  +my_class_id
  +section_id
  +year
}

class TimeTable {
  +ttr_id
  +ts_id
  +subject_id
  +day
  +time_slot()
  +tt_record()
}

class TimeSlot {
  +time_from
  +time_to
}

class StudentAttendance {
  +user_id
  +time_table_id
  +attendance_date
  +status
  +mode
  +facial_verified
  +marked_by
}

class AttendanceCheckIn {
  +user_id
  +time_table_id
  +attendance_date
  +status
  +image_path
}

class StudentFaceProfile {
  +user_id
  +face_template
  +face_image_path
  +is_active
}

class Assignment {
  +course_id
  +teacher_id
  +title
  +due_date
  +submissions()
}

class StudentAssignmentSubmission {
  +assignment_id
  +student_id
  +submitted_at
  +marks
}

class Quiz {
  +course_id
  +teacher_id
  +title
  +scheduled_at
  +attempts()
}

class StudentQuizAttempt {
  +quiz_id
  +student_id
  +submitted_at
  +marks
}

class StudentHelpSupport {
  +user_id
  +supervisor_id
  +subject
  +status
  +recipients()
}

class FaceAttendanceService {
  +mark(user, lesson, capture, verifier, location)
  -context(user, lesson)
  -assertWithinCampus(location)
}

class FaceVerificationService {
  +referencePath(student)
  +verify(student, capture, lesson)
}

class FaceVerificationAPI {
  +verify_face(reference_image, live_image)
  +health()
}

User "1" --> "0..*" StudentRecord : enrolled as
User "1" --> "0..*" StudentRecord : parent of
MyClass "1" --> "0..*" StudentRecord : contains
Section "1" --> "0..*" StudentRecord : contains
MyClass "1" --> "0..*" Section : groups
MyClass "1" --> "0..*" Subject : offers
Subject "1" --> "0..*" Course : represented by
MyClass "1" --> "0..*" Course : offers
Course "1" --> "0..*" TeacherAssignment : assigned through
User "1" --> "0..*" TeacherAssignment : teaches
Section "1" --> "0..*" TeacherAssignment : assigned for
TimeTableRecord "1" --> "0..*" TimeTable : schedules
Section "1" --> "0..*" TimeTableRecord : scheduled for
TimeSlot "1" --> "0..*" TimeTable : sets time
Subject "1" --> "0..*" TimeTable : scheduled in
User "1" --> "0..*" StudentAttendance : has attendance
TimeTable "1" --> "0..*" StudentAttendance : records
Course "1" --> "0..*" StudentAttendance : attendance for
User "1" --> "0..*" AttendanceCheckIn : checks in
TimeTable "1" --> "0..*" AttendanceCheckIn : check-in for
User "1" --> "0..*" StudentFaceProfile : has face profile
Course "1" --> "0..*" Assignment : contains
User "1" --> "0..*" Assignment : creates
Assignment "1" --> "0..*" StudentAssignmentSubmission : receives
User "1" --> "0..*" StudentAssignmentSubmission : submits
Course "1" --> "0..*" Quiz : contains
User "1" --> "0..*" Quiz : creates
Quiz "1" --> "0..*" StudentQuizAttempt : receives
User "1" --> "0..*" StudentQuizAttempt : attempts
User "1" --> "0..*" StudentHelpSupport : raises
User "1" --> "0..*" StudentHelpSupport : supervises
User "1" --> "0..*" StudentHelpSupport : receives

FaceAttendanceService ..> FaceVerificationService : requests verification
FaceAttendanceService ..> StudentRecord : validates enrollment
FaceAttendanceService ..> TimeTable : validates lesson
FaceAttendanceService ..> StudentAttendance : records present
FaceAttendanceService ..> AttendanceCheckIn : updates check-in
FaceVerificationService ..> FaceVerificationAPI : multipart HTTP request
FaceVerificationService ..> User : reads official photo
```

The PHP application stores the domain records. For facial check-in it validates the student's enrollment, lesson time, and campus location, calls the Python FastAPI verification endpoint, then stores attendance after a successful match. The API uses DeepFace and FaceNet512 for face comparison and anti-spoof checks.
