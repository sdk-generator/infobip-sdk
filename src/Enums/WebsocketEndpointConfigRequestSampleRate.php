<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebsocketEndpointConfigRequestSampleRate: string
{
    case N16000 = '16000';
    case N24000 = '24000';
    case N32000 = '32000';
    case N8000 = '8000';
}
