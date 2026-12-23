<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaBusinessStatus,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaIndustry,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaNumberOfEmployees
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicBusiness extends DTO
{
    #[Required]
    public string $businessId;

    #[Required]
    public string $city;

    public Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicContact $contact;

    #[Required]
    public string $country;

    public string $dunsNumber;

    public string $einVatNumber;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaIndustry $industry;

    #[Required]
    public string $legalName;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaNumberOfEmployees $numberOfEmployees;

    public string $postcode;

    #[Required]
    public string $primaryName;

    public string $region;

    #[Required]
    public string $registered;

    #[Required, Format('int32')]
    public int $registeredTns;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaBusinessStatus $status;

    public string $streetAddressLine1;

    public string $streetAddressLine2;

    #[Required]
    public string $updated;

    #[Required]
    public string $website;
}
