<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaIndustry,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaNumberOfEmployees
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicCreateBusinessRequest extends DTO
{
    #[Required]
    public bool $authorized;

    #[Required]
    public string $city;

    #[Required]
    public Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicContact $contact;

    #[Required]
    public string $country;

    public string $dunsNumber;

    public string $einVatNumber;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaIndustry $industry;

    #[Required, Length(min: 0, max: 150)]
    public string $legalName;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaNumberOfEmployees $numberOfEmployees;

    public string $postcode;

    #[Required, Length(min: 0, max: 100)]
    public string $primaryName;

    public string $region;

    public string $streetAddressLine1;

    public string $streetAddressLine2;

    #[Required]
    public string $website;
}
