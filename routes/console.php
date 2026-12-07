<?php

use App\Repositories\AdminRepository;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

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
    } catch (Throwable $e) {
        $this->error(get_class($e).': '.$e->getMessage());

        return 1;
    }

    $this->info('Accepted by the mail server.');

    return 0;
})->purpose('Send a test email through the configured mailer');

Artisan::command('admin:create {email} {--name=Administrateur}', function (AdminRepository $admins, string $email) {
    if ($admins->findByEmail($email)) {
        $this->error('An admin already uses this email.');

        return 1;
    }

    $password = (string) $this->secret('Password (12+ characters, letters and numbers)');
    $confirmation = (string) $this->secret('Confirm password');

    $validator = Validator::make(
        ['email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
        ['email' => ['required', 'email'], 'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()]],
    );

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    $admins->create((string) $this->option('name'), $email, $password);
    $this->info("Admin {$email} created. Sign in at ".url('/admin/connexion'));

    return 0;
})->purpose('Create a back-office administrator');
