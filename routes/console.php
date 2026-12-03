<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('mail:test {to? : Recipient (defaults to the contact inbox)}', function (?string $to = null) {
    $to ??= (string) config('mail.contact.address');
    $mailer = (string) config('mail.default');

    $this->line("Mailer   : {$mailer}");
    $this->line('Host     : '.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port'));
    $this->line('Username : '.config('mail.mailers.smtp.username'));
    $this->line('Password : '.(filled(config('mail.mailers.smtp.password')) ? 'set' : 'EMPTY'));
    $this->line('From     : '.config('mail.from.address'));
    $this->line("To       : {$to}");

    if ($mailer !== 'smtp') {
        $this->warn('MAIL_MAILER is not "smtp": nothing will leave this machine.');
    }

    try {
        Mail::raw('Test SMTP BSM-Services ('.now()->toDateTimeString().').', function ($message) use ($to) {
            $message->to($to)->subject('Test SMTP – BSM-Services');
        });
    } catch (\Throwable $e) {
        $this->error(get_class($e).': '.$e->getMessage());

        return 1;
    }

    $this->info('Accepted by the mail server.');

    return 0;
})->purpose('Send a test email through the configured mailer');
