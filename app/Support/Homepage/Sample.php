<?php

namespace App\Support\Homepage;

/**
 * Placeholder homepage content, copied from design/Main.dc.html.
 *
 * This array IS the contract between the homepage partials and whatever feeds them.
 * The live homepage is built by App\Support\Homepage\Builder in the same shape; it also reuses the
 * fixed editorial copy from here (headings, neighbourhood names, guide titles). First-week steps here
 * are a design fixture only and are not shown on the live page when a track has no checklist steps.
 * Everything in [square brackets] is intentionally obvious placeholder text and never reaches the live page.
 *
 * Tones (1-4) map to CSS placeholder colours; real photos replace them later.
 */
class Sample
{
    /** @return array<string, mixed> */
    public static function all(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'This week in Cebu',
                'title' => ['Five things worth', 'leaving the house for.'],
                // 'intro' => 'Chosen by editors who live here. Every listing is checked by a person and dated.',
                'intro' => ' Chosen by people who live here. Every guide is dated and lists its sources.',
                'feature' => [
                    'url' => url('/whats-on/this-week'),
                    'badge' => 'Pick 1 · Festival',
                    'credit' => 'Photo: first-hand, credit here',
                    'meta' => 'Mactan · Fri–Sun · from ₱[price]',
                    'title' => '[Headline pick of the week]',
                    'blurb' => 'One-line “why go”: what it is, who it suits and the honest catch, in plain words.',
                    'checked' => 'Checked on 25 Nov',
                ],
                'picks' => [
                    ['cat' => 'Market', 'title' => '[Pick 2 title]', 'meta' => 'Cebu Business Park · Sun · Free', 'tone' => 1],
                    ['cat' => 'Music', 'title' => '[Pick 3 title]', 'meta' => 'IT Park · Sat · from ₱[price]', 'tone' => 2],
                    ['cat' => 'Food', 'title' => '[Pick 4 title]', 'meta' => 'Lahug · Thu–Sat · ₱[price]', 'tone' => 3],
                    ['cat' => 'Art', 'title' => '[Pick 5 title]', 'meta' => 'Downtown · All week · Free', 'tone' => 4],
                ],
                'today' => [
                    ['when' => '10:00', 'title' => '[Event title]', 'venue' => 'Venue · Area'],
                    ['when' => '14:00', 'title' => '[Event title]', 'venue' => 'Venue · Area'],
                    ['when' => '18:30', 'title' => '[Event title]', 'venue' => 'Venue · Area'],
                    ['when' => '20:00', 'title' => '[Event title]', 'venue' => 'Venue · Area'],
                    ['when' => 'Tmrw 09:00', 'title' => '[Event title]', 'venue' => 'Venue · Area'],
                    ['when' => 'Tmrw 19:00', 'title' => '[Event title]', 'venue' => 'Venue · Area'],
                ],
            ],

            'newsletter' => [
                'title' => 'Every Thursday: the 5 best things to do in Cebu this weekend.',
                'sub' => 'Free. Three minutes to read. Unsubscribe in one click.',
            ],

            'weekend' => [
                'title' => 'This weekend',
                'sub' => 'Friday to Sunday, plus the markets that run every week.',
                'items' => [
                    ['day' => 'Fri', 'title' => '[Event title]', 'meta' => 'Venue · Area · 7pm', 'price' => '₱[price]', 'url' => url('/whats-on/this-weekend')],
                    ['day' => 'Sat', 'title' => '[Event title]', 'meta' => 'Venue · Area · 4pm', 'price' => 'Free', 'url' => url('/whats-on/this-weekend')],
                    ['day' => 'Sat', 'title' => '[Event title]', 'meta' => 'Venue · Area · 9pm', 'price' => '₱[price]', 'url' => url('/whats-on/this-weekend')],
                    ['day' => 'Sun', 'title' => '[Event title]', 'meta' => 'Venue · Area · 8am', 'price' => 'Free', 'url' => url('/whats-on/this-weekend')],
                    ['day' => 'Weekly', 'title' => 'Recurring markets', 'meta' => 'Full list with schedules', 'price' => 'See list', 'url' => url('/whats-on')],
                ],
                'new_title' => 'New & noteworthy',
                'new_sub' => 'Openings we have actually visited.',
                'openings' => [
                    ['name' => '[New café]', 'meta' => 'IT Park · Opened [date]', 'tone' => 2, 'checked' => 'Checked on 24 Nov', 'url' => url('/eat-drink')],
                    ['name' => '[New restaurant]', 'meta' => 'Banilad · Opened [date]', 'tone' => 1, 'checked' => 'Checked on 24 Nov', 'url' => url('/eat-drink')],
                    ['name' => '[New bar]', 'meta' => 'SRP · Opened [date]', 'tone' => 4, 'checked' => 'Checked on 24 Nov', 'url' => url('/eat-drink')],
                ],
            ],

            'builders' => [
                'eyebrow' => 'Builders of Cebu · Interview',
                'feature' => [
                    'quote' => '“A pull quote from this week’s interview goes here, in the subject’s own words.”',
                    'name' => '[Name]',
                    'role' => '[Role], [Company]',
                    'url' => url('/people'),
                    'credit' => 'Portrait: same framing and light every time',
                ],
                'recent' => [
                    ['name' => '[Name]', 'role' => '[Role], [Company]', 'tone' => 1],
                    ['name' => '[Name]', 'role' => '[Role], [Company]', 'tone' => 2],
                    ['name' => '[Name]', 'role' => '[Role], [Company]', 'tone' => 3],
                ],
            ],

            'first_week' => [
                'title' => 'Start here: your first week',
                'sub' => 'Pick your track. Six steps, in order.',
                'url' => url('/first-time'),
                'tracks' => [
                    'visit' => ['label' => 'Visiting', 'steps' => [
                        ['label' => 'Airport to city', 'note' => 'Every option'], ['label' => 'SIM or eSIM', 'note' => 'What to buy'], ['label' => 'Grab and transport', 'note' => 'Getting around'],
                        ['label' => 'Money and ATMs', 'note' => 'Cards, e-wallets'], ['label' => 'Safety and scams', 'note' => 'Honest guide'], ['label' => '3-day itinerary', 'note' => 'Day by day'],
                    ]],
                    'move' => ['label' => 'Moving here', 'steps' => [
                        ['label' => 'Choose a district', 'note' => 'Matcher'], ['label' => 'Rent a condo', 'note' => 'Contract red flags'], ['label' => 'Open a bank account', 'note' => 'Foreigner guide'],
                        ['label' => 'ACR I-Card', 'note' => 'Immigration basics'], ['label' => 'Healthcare', 'note' => 'Where foreigners go'], ['label' => 'Internet and utilities', 'note' => 'By neighbourhood'],
                    ]],
                ],
                'areas_title' => 'Neighbourhoods',
                'areas_sub' => 'Metro Cebu explained, one district at a time.',
                'areas' => [
                    ['name' => 'IT Park', 'best' => 'working and eating', 'bar' => 'sea'], ['name' => 'Cebu Business Park', 'best' => 'offices and malls', 'bar' => 'mango'],
                    ['name' => 'Banilad / Talamban', 'best' => 'families', 'bar' => 'sea'], ['name' => 'Lahug / Busay', 'best' => 'views and uplands', 'bar' => 'mango'],
                    ['name' => 'Downtown & Parian', 'best' => 'heritage', 'bar' => 'sea'], ['name' => 'SRP', 'best' => 'the new south', 'bar' => 'mango'],
                    ['name' => 'Mandaue / Mandani', 'best' => 'waterfront living', 'bar' => 'sea'], ['name' => 'Mactan', 'best' => 'resorts and real life', 'bar' => 'mango'],
                ],
            ],

            'eat_trips' => [
                'lists_title' => 'Eat & Drink: the lists',
                'lists' => [
                    ['title' => 'Best lechon in Cebu', 'meta' => 'Ranked, tested first-hand', 'tone' => 2],
                    ['title' => 'Best coffee in IT Park', 'meta' => 'Ranked, tested first-hand', 'tone' => 1],
                    ['title' => 'Best brunch in Metro Cebu', 'meta' => 'Ranked, tested first-hand', 'tone' => 3],
                ],
                'trips_title' => 'Doable in a day?',
                'trips' => [
                    ['name' => 'Moalboal', 'time' => '[x] h each way', 'cost' => '₱[x] / person', 'verdict' => 'Yes, easily', 'kind' => 'yes'],
                    ['name' => 'Kawasan Falls', 'time' => '[x] h each way', 'cost' => '₱[x] / person', 'verdict' => 'Tight but yes', 'kind' => 'tight'],
                    ['name' => 'Bohol', 'time' => '[x] h by ferry', 'cost' => '₱[x] / person', 'verdict' => 'Stay overnight', 'kind' => 'stay'],
                    ['name' => 'Camotes', 'time' => '[x] h by ferry', 'cost' => '₱[x] / person', 'verdict' => 'Stay overnight', 'kind' => 'stay'],
                ],
            ],

            'developments' => [
                'title' => 'New developments tracker',
                'sub' => 'Facts only, each with a source and an “as of” date. Not investment advice.',
                'rows' => [
                    ['name' => '[Project name]', 'developer' => '[Developer]', 'area' => 'Cebu City', 'status' => 'Pre-selling', 'year' => '[year]'],
                    ['name' => '[Project name]', 'developer' => '[Developer]', 'area' => 'Mandaue', 'status' => 'Under construction', 'year' => '[year]'],
                    ['name' => '[Project name]', 'developer' => '[Developer]', 'area' => 'Lapu-Lapu', 'status' => 'Ready for occupancy', 'year' => 'Now'],
                    ['name' => '[Project name]', 'developer' => '[Developer]', 'area' => 'Talisay', 'status' => 'Pre-selling', 'year' => '[year]'],
                ],
                'guides_title' => 'Live here',
                'guides' => array_map(fn ($t) => ['title' => $t, 'url' => url('/live')], ['Cost of living', 'Renting a condo', 'Healthcare', 'Internet and utilities', 'Visas overview']),
                'guides_note' => 'Visa and legal guides are general information, not legal advice.',
            ],

            'brief' => [
                'eyebrow' => 'Cebu Business Brief · Mondays',
                'title' => 'Openings, expansions and appointments, in three minutes.',
                'items' => ['New openings and expansions', 'Appointments and business events', 'One interview and one number of the week'],
                'dir_title' => 'Directory',
                'dir_sub' => 'Find an English-speaking dentist, lawyer, coworking space and more. Every listing is verified by a person.',
                'dir_categories' => ['restaurant' => 'Restaurants', 'doctor' => 'Doctors', 'dentist' => 'Dentists', 'lawyer' => 'Lawyers', 'coworking' => 'Coworking', 'grocery' => 'Groceries'],
            ],

            'business_events' => [
                'title' => 'Events for the business community',
                'items' => [
                    ['mon' => 'DEC', 'day' => '[d]', 'title' => '[Chamber forum title]', 'meta' => 'Chamber · Venue'],
                    ['mon' => 'DEC', 'day' => '[d]', 'title' => '[Conference title]', 'meta' => 'Organiser · Venue'],
                    ['mon' => 'JAN', 'day' => '[d]', 'title' => 'Builders Breakfast', 'meta' => 'Invitation only · 12–20 guests'],
                ],
            ],
        ];
    }
}
