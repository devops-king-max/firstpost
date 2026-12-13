<?php

declare(strict_types=1);

namespace App\Support\Mail;

use Illuminate\Mail\Message;

/**
 * The brand logo at the top of every email. It is attached to the email itself (an inline CID image), so it shows
 * in Gmail and other inboxes even when the app runs on a host they cannot reach (localhost). A view rendered
 * outside sending (a preview) has no message and gets the public URL.
 */
class EmailLogo
{
    public const string PATH = 'images/emails/logo-header.png';

    public static function src(?Message $message = null): string
    {
        if ($message instanceof Message) {
            return $message->embed(public_path(self::PATH));
        }

        return asset(self::PATH);
    }
}
