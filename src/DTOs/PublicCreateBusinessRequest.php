<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PublicHiyaIndustry, PublicHiyaNumberOfEmployees};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PublicCreateBusinessRequest extends DTO
{
    #[Required]
    public bool $authorized;

    #[Required]
    public string $city;

    #[Required]
    public PublicContact $contact;

    #[Required]
    public string $country;

    public string $dunsNumber;

    public string $einVatNumber;

    #[Required]
    public PublicHiyaIndustry $industry;

    #[Required, Length(min: 0, max: 150)]
    public string $legalName;

    #[Required]
    public PublicHiyaNumberOfEmployees $numberOfEmployees;

    public string $postcode;

    #[Required, Length(min: 0, max: 100)]
    public string $primaryName;

    public string $region;

    public string $streetAddressLine1;

    public string $streetAddressLine2;

    #[Required]
    public string $website;
}
