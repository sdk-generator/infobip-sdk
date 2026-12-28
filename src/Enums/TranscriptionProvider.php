<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TranscriptionProvider: string
{
    case AZURE = 'AZURE';
    case DEEPGRAM = 'DEEPGRAM';
    case GOOGLE = 'GOOGLE';
    case SONIOX = 'SONIOX';
}
