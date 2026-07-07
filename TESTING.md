# Testing Notes

This project doesn't ship a PHPUnit/CI suite — it's a small admin app, and
setting one up would need a live MySQL instance to run against. Instead,
every flow below was traced line-by-line against the actual code (queries,
validation, redirects) to confirm the logic is correct, and a static check
confirmed every `.php` file has balanced braces/parentheses and a valid
`<?php` open tag (no syntax typos). **Before you rely on this for a
submission, spin it up locally (see README setup steps) and click through
the checklist yourself** — that's the only way to be 100% sure on your own
PHP/MySQL version.

## Manual QA checklist

### Auth
- [ ] Visiting any page while logged out redirects to `login.php`.
- [ ] Wrong username/password shows "Invalid username or password."
- [ ] Correct login (`admin` / `admin123`) redirects to the dashboard.
- [ ] Logout clears the session and redirects to `login.php`.

### Books
- [ ] Add a book with all fields → appears in the list.
- [ ] Add a book with a duplicate ISBN → blocked with an error, no duplicate row created.
- [ ] Add a book with a missing title/author/ISBN → validation errors shown, form re-populated.
- [ ] Search by title, author, and ISBN each return the expected row.
- [ ] Filter by category narrows the list correctly.
- [ ] Edit a book's `total_copies` up → `available_copies` increases by the same amount.
- [ ] Edit a book's `total_copies` down → `available_copies` decreases but never goes below 0.
- [ ] Delete a book with no active loans → removed successfully.
- [ ] Delete a book that is currently issued → blocked with "has copies currently on loan."

### Members
- [ ] Add a member → appears in the list with status "Active".
- [ ] Add a member with a duplicate email → blocked with an error.
- [ ] Add a member with an invalid email format → validation error shown.
- [ ] Edit a member's status to "Suspended" → they no longer appear in the
      Issue Book member dropdown.
- [ ] Delete a member with no active loan → removed successfully.
- [ ] Delete a member with an active loan → blocked with "still have books on loan."

### Issuing & returning
- [ ] Issuing a book decrements `available_copies` by 1 and creates a
      transaction with `status = issued` and `due_date = issue_date + loan period`.
- [ ] A book with 0 available copies does not appear in the Issue Book dropdown.
- [ ] A suspended member does not appear in the Issue Book dropdown.
- [ ] Returning a book on/before the due date → fine = R 0.00, status becomes "returned".
- [ ] Returning a book after the due date → fine = days late × `FINE_PER_DAY`, shown in the flash message and in history.
- [ ] Returning a book restores `available_copies` by 1.
- [ ] History filter (`all` / `issued` / `overdue` / `returned`) returns the correct subset.

### Reports & dashboard
- [ ] Dashboard totals (copies, active members, issued, overdue) match what's in the database.
- [ ] Overdue report lists only loans past their due date with `status = issued`,
      sorted soonest-due-first, with the correct days-late and fine.

### Security / robustness
- [ ] All form inputs are escaped on output (view page source — no raw
      `<script>` injection possible from a title/name field).
- [ ] Every query in `books/`, `members/`, `transactions/`, `reports/` uses
      `?` placeholders — confirmed by code review, no string-concatenated SQL anywhere.
- [ ] Direct navigation to any page without logging in redirects to `login.php`.

## Static checks already performed in this repo

- Every `.php` file was checked for balanced `{}`/`()` and a valid
  `<?php` tag — no mismatches found.
- Every SQL statement uses PDO prepared statements with bound parameters.
- `config/config.php` centralises all environment-specific values (DB
  credentials, `APP_URL`, currency, loan period, fine rate) so nothing is
  hard-coded elsewhere.
