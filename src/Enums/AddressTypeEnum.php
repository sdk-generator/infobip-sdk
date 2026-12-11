<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the address. Can be `HOME` or `WORK`.
 *
 * Used by:
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.Address.Type
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.Email.Type
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.Url.Type
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.AddressType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.EmailType
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.UrlType
 */
enum AddressTypeEnum: string
{
    case HOME = 'HOME';
    case WORK = 'WORK';
}
