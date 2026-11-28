<?php

namespace App\Console\Commands;

use App\Support\Canonical;
use App\Support\OgImage;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('site:check')]
#[Description('Pre-launch checklist: environment settings that affect SEO, email and security')]
class SiteCheck extends Command
{
    public function handle(): int
    {
        $env = app()->environment();
        $problems = Canonical::problems($env, config('app.url'));

        $checks = [
            [config('site.name') === '{SITE}', 'SITE_NAME is still the {SITE} placeholder.'],
            [$env === 'production' && ! in_array(parse_url((string) config('app.url'), PHP_URL_HOST), [config('site.domain'), 'www.'.config('site.domain')], true),
                'APP_URL is not on '.config('site.domain').'.'],
            [str_ends_with((string) config('mail.from.address'), '@example.com'), 'MAIL_FROM_ADDRESS is still an example.com address.'],
            [config('site.entity') === '{ENTITY}', 'SITE_ENTITY is still the {ENTITY} placeholder (shown in the footer and emails).'],
            [config('app.debug') && $env === 'production', 'APP_DEBUG is on in production.'],
            [config('mail.default') === 'log', 'MAIL_MAILER is “log”: confirmation and newsletter emails are not actually delivered.'],
            [config('queue.default') === 'sync', 'QUEUE_CONNECTION is sync: newsletter sending would block.'],
            [env('ADMIN_PASSWORD', 'password') === 'password' && $env === 'production', 'ADMIN_PASSWORD is the default.'],
            [! OgImage::fontPath(), 'No TrueType font found for the social-share image: it will have no text. Set SITE_OG_FONT to a .ttf path.'],
            [! config('site.whatsapp_channel_url') && ! config('site.linkedin_url'), 'No WhatsApp channel / LinkedIn URL configured (homepage links are hidden).'],
        ];
        foreach ($checks as [$bad, $msg]) {
            if ($bad) {
                $problems[] = $msg;
            }
        }

        if (! $problems) {
            $this->info('✓ Nothing to fix.');

            return self::SUCCESS;
        }
        foreach ($problems as $p) {
            $this->warn('• '.$p);
        }

        return $env === 'production' ? self::FAILURE : self::SUCCESS;
    }
}
