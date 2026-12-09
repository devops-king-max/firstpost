<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

/**
 * Sends the content plan module's emails in the planner's language (Vietnamese by default),
 * or only writes them to the log in dry-run mode.
 */
class PlanMail
{
    public static function send(string $to, Mailable $mail, ?string $locale = null): void
    {
        $mail->locale($locale ?? 'vi');
        $mailer = config('content_plans.dry_run') ? Mail::mailer('log') : Mail::mailer();

        $mailer->to($to)->send($mail);
    }
}
