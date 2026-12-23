<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PublicHiyaBusinessStatus, PublicHiyaIndustry, PublicHiyaNumberOfEmployees};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PublicBusiness extends DTO
{
    #[Required]
    public string $businessId;

    #[Required]
    public string $city;

    public PublicContact $contact;

    #[Required]
    public string $country;

    public string $dunsNumber;

    public string $einVatNumber;

    #[Required]
    public PublicHiyaIndustry $industry;

    #[Required]
    public string $legalName;

    #[Required]
    public PublicHiyaNumberOfEmployees $numberOfEmployees;

    public string $postcode;

    #[Required]
    public string $primaryName;

    public string $region;

    #[Required]
    public string $registered;

    #[Required, Format('int32')]
    public int $registeredTns;

    #[Required]
    public PublicHiyaBusinessStatus $status;

    public string $streetAddressLine1;

    public string $streetAddressLine2;

    #[Required]
    public string $updated;

    #[Required]
    public string $website;
}
