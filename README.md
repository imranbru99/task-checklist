# Checkpad

Checkpad is a named checklist with ordered steps you tick, not a free-form task pile.

![List of Task Checklist records in Checkpad](docs/screenshots/list.svg)

![New Checks form in Checkpad](docs/screenshots/form.svg)

![Pocket view of Checkpad](docs/screenshots/pocket.svg)

Checkpad is the Task Checklist for a person in Accra. The only working list in the admin is **Checks**. Records live in `check_steps`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Checkpad when they need checklist written down before the day moves on. Checkpad is a named checklist with ordered steps you tick, not a free-form task pile. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Checks, and add a row. Each row is one task checklist entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Checkpad screens, not a shared mock. The list shows saved rows. The form shows a new checks entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Checklist, Step, Step number, Checked.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Checklist | `checklist` | string | free value |
| Step | `step` | string | free value |
| Step number | `step_no` | int | free value |
| Checked | `checked` | bool | free value |
| Hint | `hint` | text | free value |

- **Checklist** (`checklist`) is the string a person fills when they are working in Checkpad. On the Checks screen it is not optional decoration. Example: Checklist 1.
- **Step** (`step`) is the string a person fills when they are working in Checkpad. On the Checks screen it is not optional decoration. Example: Step 1.
- **Step number** (`step_no`) is the int a person fills when they are working in Checkpad. On the Checks screen it is not optional decoration. Example: 3.
- **Checked** (`checked`) is the bool a person fills when they are working in Checkpad. On the Checks screen it is not optional decoration. Example: yes.
- **Hint** (`hint`) is the text a person fills when they are working in Checkpad. On the Checks screen it is not optional decoration. Example: Notes for hint on record 1..

## Three saved records

| Checklist | Step | Step number | Checked | Hint |
| --- | --- | --- | --- | --- |
| Checklist 1 | Step 1 | 3 | yes | Notes for hint on record 1. |
| Checklist 2 | Step 2 | 7 | no | Notes for hint on record 2. |
| Checklist 3 | Step 3 | 11 | yes | Notes for hint on record 3. |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many checks rows exist.
3. Open **Checks**.
4. Create a row. Start with **Checklist**.
5. Fill Step, Step number, Checked, Hint.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Checkpad does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on task checklist.

## What ships next

- Export the `check_steps` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Step** falls due.
- Let two people share one Checkpad login without overwriting each other's last edit.
- Add a quiet weekly email that lists open checks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

