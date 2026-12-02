# Todayonly

Todayonly refuses any date except today. If it is not for today, it does not belong here.

![List of Today Tasks records in Todayonly](docs/screenshots/list.svg)

![New Today form in Todayonly](docs/screenshots/form.svg)

![Pocket view of Todayonly](docs/screenshots/pocket.svg)

Todayonly is the Today Tasks for a person in Penang. The only working list in the admin is **Today**. Records live in `today_items`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Todayonly when they need task written down before the day moves on. Todayonly refuses any date except today. If it is not for today, it does not belong here. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Today, and add a row. Each row is one today tasks entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Todayonly screens, not a shared mock. The list shows saved rows. The form shows a new today entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Must happen today, Order, Carried from yesterday.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Must happen today | `must` | bool | free value |
| Order | `order_no` | int | free value |
| Carried from yesterday | `carried` | bool | free value |
| Note | `note` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Todayonly. On the Today screen it is not optional decoration. Example: Task 1.
- **Must happen today** (`must`) is the bool a person fills when they are working in Todayonly. On the Today screen it is not optional decoration. Example: yes.
- **Order** (`order_no`) is the int a person fills when they are working in Todayonly. On the Today screen it is not optional decoration. Example: 3.
- **Carried from yesterday** (`carried`) is the bool a person fills when they are working in Todayonly. On the Today screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Todayonly. On the Today screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Task | Must happen today | Order | Carried from yesterday | Note |
| --- | --- | --- | --- | --- |
| Task 1 | yes | 3 | yes | Notes for note on record 1. |
| Task 2 | no | 7 | no | Notes for note on record 2. |
| Task 3 | yes | 11 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many today rows exist.
3. Open **Today**.
4. Create a row. Start with **Task**.
5. Fill Must happen today, Order, Carried from yesterday, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Todayonly does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on today tasks.

## What ships next

- Export the `today_items` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Must happen today** falls due.
- Let two people share one Todayonly login without overwriting each other's last edit.
- Add a quiet weekly email that lists open today rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

