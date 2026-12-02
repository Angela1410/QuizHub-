# QuizHub: Project proposal and Software Requirements Specification
## Problem and purpose
Manual classroom quizzes require preparation, checking, scoring and record keeping. QuizHub proposes a web-based platform to streamline assessment management and provide convenient access for students.
## Objectives
Create and administer quizzes; enforce separate roles; automate objective scoring; record attempts and timestamps; report performance; evaluate functionality, usability and reliability.
## Functional requirements
FR1: Users sign in with role-specific permissions. FR2: Administrators manage accounts and activation, view activity and basic settings. FR3: Instructors create, edit, publish and archive quizzes; manage multiple-choice and true/false questions. FR4: Instructors configure instructions, schedule, time limit, passing score and result visibility. FR5: Students access eligible quizzes, submit answers before deadline and view permitted results and previous attempts. FR6: System calculates scores and records attempts and timestamps. FR7: Instructors view performance reports.
## Nonfunctional requirements
Hash passwords, enforce server-side authorization and validation, use CSRF protection; provide readable navigation and responsive screens; store finalized scores consistently; use maintainable Laravel structure and documented setup. Performance target requires agreement and measurement under classroom conditions.
## Scope and implementation decisions
Laravel 12, SQLite, Blade, local demo accounts; one point per correct objective answer; repeated attempts allowed. No detailed feedback, question editing/deletion, dedicated settings module, or configurable attempt-history visibility in this prototype. These remain gaps against the source requirements. No deployment or runtime verification has occurred.
## Acceptance criteria
Each role accesses only its permitted functions; a published quiz can be taken and scored; submission time and score persist; hidden scores remain hidden from students; timed submissions are enforced. Validate using Testing.md before submission.
