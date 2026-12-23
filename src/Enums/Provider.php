<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Provider: string
{
    case AZURE = 'AZURE';
    case DEEPGRAM = 'DEEPGRAM';
    case GOOGLE = 'GOOGLE';
    case SONIOX = 'SONIOX';
}
