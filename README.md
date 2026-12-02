# Unitdesk

Unitdesk keeps a conversion you care about: the from value, the unit, and the result.

![List of Unit Converter records in Unitdesk](docs/screenshots/list.svg)

![New Convert form in Unitdesk](docs/screenshots/form.svg)

![Pocket view of Unitdesk](docs/screenshots/pocket.svg)

Unitdesk is the Unit Converter for a person in Dhaka. The only working list in the admin is **Convert**. Records live in `conversions`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Unitdesk when they need label written down before the day moves on. Unitdesk keeps a conversion you care about: the from value, the unit, and the result. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Convert, and add a row. Each row is one unit converter entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Unitdesk screens, not a shared mock. The list shows saved rows. The form shows a new convert entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Label, From, Units, Result.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Label | `label` | string | free value |
| From | `from_value` | decimal | free value |
| Units | `unit_pair` | string | free value |
| Result | `result` | string | free value |

- **Label** (`label`) is the string a person fills when they are working in Unitdesk. On the Convert screen it is not optional decoration. Example: Label 1.
- **From** (`from_value`) is the decimal a person fills when they are working in Unitdesk. On the Convert screen it is not optional decoration. Example: 18.50.
- **Units** (`unit_pair`) is the string a person fills when they are working in Unitdesk. On the Convert screen it is not optional decoration. Example: Units 1.
- **Result** (`result`) is the string a person fills when they are working in Unitdesk. On the Convert screen it is not optional decoration. Example: Result 1.

## A worked week

| Label | From | Units | Result |
| --- | --- | --- | --- |
| Label 1 | 18.50 | Units 1 | Result 1 |
| Label 2 | 36.50 | Units 2 | Result 2 |
| Label 3 | 54.50 | Units 3 | Result 3 |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many convert rows exist.
3. Open **Convert**.
4. Create a row. Start with **Label**.
5. Fill From, Units, Result.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Unitdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on unit converter.

## Road ahead

- Export the `conversions` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **From** falls due.
- Let two people share one Unitdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open convert rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

