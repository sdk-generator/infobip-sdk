<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SendToReports: string
{
    case ALWAYS = 'ALWAYS';
    case MASKED = 'MASKED';
    case NEVERModel = 'NEVER';
}
