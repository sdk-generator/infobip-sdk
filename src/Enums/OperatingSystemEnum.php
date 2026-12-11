<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Operating system type can be `Android` or `iOS`
 *
 * Used by:
 * - 0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8.OperatingSystem
 */
enum OperatingSystemEnum: string
{
    case Android = 'Android';
    case IOS = 'iOS';
}
