<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Whatsapp\Resource1\EmbeddedSignup\Registrations\BusinessAccount\ByBusinessAccountId\Senders\Post;

enum NumberType: string
{
    case EXTERNALSMS = 'EXTERNAL_SMS';
    case EXTERNALVOICE = 'EXTERNAL_VOICE';
}
