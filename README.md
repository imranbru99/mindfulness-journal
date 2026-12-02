# Satijournal

Satijournal is one page of noticing: the date, what the body felt, and the mood you named without fixing it.

![List in Satijournal](docs/screenshots/list.svg)

![Form in Satijournal](docs/screenshots/form.svg)

![Pocket view of Satijournal](docs/screenshots/pocket.svg)

Satijournal is a Buddhism desk for **Mindfulness Journal**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Journal** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Satijournal, that week is not a banner. You open **Journal** and write **Page** while the date is still true. Satijournal is one page of noticing: the date, what the body felt, and the mood you named without fixing it.

## Screens

The three pictures are this product. The list shows saved journal rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Page | `page_title` | string | written by the steward |
| Date | `noted_on` | date | written by the steward |
| Body | `body_feel` | string | written by the steward |
| Mood | `mood_word` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Private | `private` | bool | written by the steward |
| Words | `words` | text | written by the steward |

**Page.** On the Journal form this is the string a steward fills for Satijournal. A saved example from the seeder looks like: Page 1.

**Date.** On the Journal form this is the date a steward fills for Satijournal. A saved example from the seeder looks like: 2026-12-02.

**Body.** On the Journal form this is the string a steward fills for Satijournal. A saved example from the seeder looks like: Body 1.

**Mood.** On the Journal form this is the string a steward fills for Satijournal. A saved example from the seeder looks like: Mood 1.

**Minutes.** On the Journal form this is the int a steward fills for Satijournal. A saved example from the seeder looks like: 3.

**Private.** On the Journal form this is the bool a steward fills for Satijournal. A saved example from the seeder looks like: yes.

**Words.** On the Journal form this is the text a steward fills for Satijournal. A saved example from the seeder looks like: Notes for words on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Page | Date | Body | Mood | Minutes | Private | Words |
| --- | --- | --- | --- | --- | --- | --- |
| Page 1 | 2026-12-02 | Body 1 | Mood 1 | 3 | yes | Notes for words on record 1. |
| Page 2 | 2026-12-03 | Body 2 | Mood 2 | 7 | no | Notes for words on record 2. |
| Page 3 | 2026-12-04 | Body 3 | Mood 3 | 11 | yes | Notes for words on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Journal can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts journal rows and circle.
3. Open **Journal**. Edit a seeded row or create one.
4. Fill Page, Date, Body, Mood, Minutes, Private, Words.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Satijournal does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sati_pages` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Satijournal row without overwriting each other’s last note.
- Keep a weekly digest that lists open journal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

