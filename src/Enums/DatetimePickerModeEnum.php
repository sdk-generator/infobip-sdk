<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Mode of the date/time picker.
 *
 * Used by:
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.DatetimePickerMode
 */
enum DatetimePickerModeEnum: string
{
    case DATE = 'DATE';
    case DATETIME = 'DATETIME';
    case TIME = 'TIME';
}
