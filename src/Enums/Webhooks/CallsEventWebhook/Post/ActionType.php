<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webhooks\CallsEventWebhook\Post;

enum ActionType: string
{
    case CALLTRANSCRIPTION = 'CALL_TRANSCRIPTION';
    case CAPTUREDTMF = 'CAPTURE_DTMF';
    case CAPTURESPEECH = 'CAPTURE_SPEECH';
    case CREATEBULK = 'CREATE_BULK';
    case PLAY = 'PLAY';
    case SAY = 'SAY';
    case SENDDTMF = 'SEND_DTMF';
    case SENDRINGING = 'SEND_RINGING';
}
