<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2AddressType;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2AddressContent extends DTO
{
    public string $city;

    public string $country;

    public string $countryCode;

    public string $state;

    public string $street;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2AddressType $type;

    public string $zip;
}
