<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the phone number. Can be `CELL`, `MAIN`, `IPHONE`, `HOME` or `WORK`.
 *
 * Used by:
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.Phone.Type
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.InboundPhone.Type
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.PhoneType
 */
enum PhoneTypeEnum: string
{
    case CELL = 'CELL';
    case HOME = 'HOME';
    case IPHONE = 'IPHONE';
    case MAIN = 'MAIN';
    case WORK = 'WORK';
}
