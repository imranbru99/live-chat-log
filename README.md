# Chatlog

Chatlog keeps a chat transcript summary, the agent, and whether it was resolved.

![List of Live Chat Log records in Chatlog](docs/screenshots/list.svg)

![New Chats form in Chatlog](docs/screenshots/form.svg)

![Pocket view of Chatlog](docs/screenshots/pocket.svg)

Chatlog is the Live Chat Log for a person in Helsinki. The only working list in the admin is **Chats**. Records live in `chat_logs`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Chatlog when they need summary written down before the day moves on. Chatlog keeps a chat transcript summary, the agent, and whether it was resolved. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Chats, and add a row. Each row is one live chat log entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Chatlog screens, not a shared mock. The list shows saved rows. The form shows a new chats entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Summary, Agent, Date, Resolved.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Summary | `summary` | text | free value |
| Agent | `agent` | string | free value |
| Date | `on_date` | date | free value |
| Resolved | `resolved` | bool | free value |

- **Summary** (`summary`) is the text a person fills when they are working in Chatlog. On the Chats screen it is not optional decoration. Example: Notes for summary on record 1..
- **Agent** (`agent`) is the string a person fills when they are working in Chatlog. On the Chats screen it is not optional decoration. Example: Agent 1.
- **Date** (`on_date`) is the date a person fills when they are working in Chatlog. On the Chats screen it is not optional decoration. Example: 2026-12-02.
- **Resolved** (`resolved`) is the bool a person fills when they are working in Chatlog. On the Chats screen it is not optional decoration. Example: yes.

## Three saved records

| Summary | Agent | Date | Resolved |
| --- | --- | --- | --- |
| Notes for summary on record 1. | Agent 1 | 2026-12-02 | yes |
| Notes for summary on record 2. | Agent 2 | 2026-12-03 | no |
| Notes for summary on record 3. | Agent 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many chats rows exist.
3. Open **Chats**.
4. Create a row. Start with **Summary**.
5. Fill Agent, Date, Resolved.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Chatlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on live chat log.

## What ships next

- Export the `chat_logs` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Agent** falls due.
- Let two people share one Chatlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open chats rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

