<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SpeechCaptureRequestProvider: string
{
    case AZURE = 'AZURE';
    case GOOGLE = 'GOOGLE';
}
