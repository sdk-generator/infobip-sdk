<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponseCodecs;
use \InfobipSDK\Enums\{
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AnonymizationType,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DtmfType,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FaxType,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611NumberPresentationFormat,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkLocation
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponse extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611BillingPackage $billingPackage;

    #[Format('int32')]
    public int $channelLimit;

    public string $id;

    public bool $internationalCallsAllowed;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkLocation $location;

    public string $name;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SbcHosts $sbcHosts;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusSipTrunkType $type;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611AnonymizationType $anonymization;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkAuthenticationWithCredentials $authentication;

    public N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fCreateAuthenticatedSipTrunkResponseCodecs $codecs;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DtmfType $dtmf;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611FaxType $fax;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611NumberPresentationFormat $numberFormat;

    public bool $tls;
}
