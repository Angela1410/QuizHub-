# Software testing report
Actual results: PHP lint passed for routes/web.php, bootstrap/app.php, public/index.php and migration. No Laravel runtime test performed: Composer and PDO SQLite unavailable. Do not report pending tests as passed.

| ID | Steps | Expected | Actual |
|---|---|---|---|
| T01 | Login with each sample account | Correct dashboard | Pending |
| T02 | Enter wrong password | Rejected | Pending |
| T03 | Student requests instructor edit URL | 403 | Pending |
| T04 | Admin creates and deactivates account | Account cannot log in after deactivation | Pending |
| T05 | Instructor creates draft, adds questions, publishes | Student sees quiz | Pending |
| T06 | Answer sample quiz correctly | 3/3 score | Pending |
| T07 | Submit after deadline | Late answers rejected | Pending |
| T08 | Submit same attempt twice | Second submission rejected | Pending |
| T09 | Hide results as instructor | Student sees Hidden | Pending |
| T10 | Open dashboard on phone | Readable responsive layout | Pending |
