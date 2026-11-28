<?php

namespace Database\Seeders;

use App\Enums\ChecklistTrack;
use App\Enums\Role;
use App\Models\Area;
use App\Models\Checklist;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();
        $this->areas();
        $this->pages();
        $this->checklists();
    }

    protected function admin(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@cebunow.test');

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->name = 'Admin';
            $user->password = env('ADMIN_PASSWORD', 'password');
            $user->email_verified_at = now();
        }
        $user->role = Role::Admin;
        $user->save();
    }

    /** Initial neighbourhood set (plan §5/§7, spec §16.4). Drafts: an editor must write and verify them. */
    protected function areas(): void
    {
        $rows = [
            ['IT Park', 'Cebu City', 'Work, eat and live in the tech district', ['young professionals', 'remote workers']],
            ['Cebu Business Park & Ayala', 'Cebu City', 'Polished, walkable, mall-centred', ['expats', 'business travellers']],
            ['Banilad & Talamban', 'Cebu City', 'The family districts', ['families', 'long-term residents']],
            ['Lahug & Busay', 'Cebu City', 'City views and the uplands', ['views', 'quiet']],
            ['Downtown, Colon & Parian', 'Cebu City', 'The heritage core', ['history', 'street food']],
            ['SRP', 'Cebu City', 'SM Seaside, Il Corso and the new south', ['sea views', 'new builds']],
            ['Mandaue & Mandani Bay', 'Mandaue', 'Commercial hub with a new waterfront', ['investors', 'commuters']],
            ['Mactan / Lapu-Lapu', 'Lapu-Lapu', 'Airport, resorts and real island life', ['resorts', 'airport access']],
            ['Talisay & Minglanilla', 'Talisay', 'The affordable south', ['budget', 'families']],
        ];
        foreach ($rows as $i => [$name, $city, $line, $best]) {
            Area::firstOrCreate(['name' => $name], [
                'city' => $city, 'one_liner' => $line, 'best_for' => $best,
                'sort_order' => $i, 'featured_on_home' => $i < 8,
            ]);
        }
    }

    /** Trust & legal pages required from day one (plan §4, §13). Bodies are placeholders for the editor. */
    protected function pages(): void
    {
        $pages = [
            'About', 'Editorial standards', 'How we rank', 'Sponsored content policy',
            'Corrections', 'Privacy', 'Contact',
        ];
        foreach ($pages as $i => $title) {
            Page::firstOrCreate(['title' => $title], [
                'body' => "# {$title}\n\n_To be written by the editor before launch._",
                'sort_order' => $i,
            ]);
        }
    }

    protected function checklists(): void
    {
        Checklist::firstOrCreate(['track' => ChecklistTrack::Visiting->value], [
            'title' => 'Start here: visiting Cebu', 'intro' => 'Everything for your first days as a visitor.',
        ]);
        Checklist::firstOrCreate(['track' => ChecklistTrack::MovingHere->value], [
            'title' => 'Start here: moving to Cebu', 'intro' => 'Your first week as a newcomer.',
        ]);
    }
}
