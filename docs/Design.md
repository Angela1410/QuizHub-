# System diagrams and wireframes
## Use case diagram (Mermaid)
```mermaid
flowchart LR
 A[Administrator] --> U((Manage accounts))
 A --> R((View reports))
 I[Instructor] --> Q((Manage quizzes))
 I --> R
 S[Student] --> T((Take quiz))
 S --> V((View results))
```
## Activity diagram
```mermaid
flowchart TD
 L[Sign in] --> D[Student dashboard] --> Q[Select published quiz] --> A[Answer questions] --> S[Submit or timer expires] --> G[Server calculates score] --> R[Store attempt] --> V[Show result if permitted]
```
## ERD
```mermaid
erDiagram
 USERS ||--o{ QUIZZES : owns
 USERS ||--o{ ATTEMPTS : submits
 QUIZZES ||--o{ QUESTIONS : contains
 QUIZZES ||--o{ ATTEMPTS : receives
```
Schema: users(id,name,email,password,role,active); quizzes(id,owner,title,instructions,minutes,passing,status,visible,opens,closes); questions(id,quiz_id,prompt,options,correct); attempts(id,quiz_id,user_id,started,submitted,score,total,answers,snapshot). All id fields primary keys; owner and user_id reference users; quiz_id references quizzes. Options and answer snapshots are JSON stored as text.
## Wireframes
```text
LOGIN                     INSTRUCTOR
+-------------------+     +------------------------+
| QuizHub           |     | Dashboard / Sign out   |
| Email             |     | Create quiz [fields]   |
| Password          |     | Quizzes [Manage]       |
| [Sign in]         |     | Attempt report         |
+-------------------+     +------------------------+
STUDENT                   ADMIN
+-------------------+     +------------------------+
| Available quizzes |     | Manage users           |
| [Start quiz]      |     | Create account         |
| Timer / questions |     | Account status [Toggle]|
| [Submit]          |     | Summary counts         |
| Attempt history   |     | Attempt report         |
+-------------------+     +------------------------+
```
