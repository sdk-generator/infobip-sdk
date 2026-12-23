<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1612e6f124bb6c5b1f4f7b12ca64104d59fdfdf779c97454e478b219583b9d48SMSAdvancedTextualRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N1612e6f124bb6c5b1f4f7b12ca64104d59fdfdf779c97454e478b219583b9d48SMSAdvancedTextualRequest extends DTO
{
    public string $bulkId;

    public bool $includeSmsCountInResponse;

    #[Required, Items(min: 1)]
    public N1612e6f124bb6c5b1f4f7b12ca64104d59fdfdf779c97454e478b219583b9d48SMSAdvancedTextualRequestMessages $messages;

    public N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7SendingSpeedLimit $sendingSpeedLimit;

    public N87cf6d665490382407be009353007f071b1d6d4a375e96d31d3bf0b04b7fb3c7Tracking $tracking;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630UrlOptions $urlOptions;
}
