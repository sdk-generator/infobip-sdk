<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WaitForEom: string
{
    case ALWAYS = 'ALWAYS';
    case NEVERModel = 'NEVER';
    case ONDETECTING = 'ON_DETECTING';
}
