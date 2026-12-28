<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NoIdProfileRequestEnabledSSLProtocols: string
{
    case TLSv12 = 'TLSv1.2';
    case TLSv13 = 'TLSv1.3';
}
