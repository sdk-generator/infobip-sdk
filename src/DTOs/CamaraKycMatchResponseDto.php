<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MatchResult;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CamaraKycMatchResponseDto extends DTO
{
    public MatchResult $addressMatch;

    #[Format('int32')]
    public int $addressMatchScore;

    public MatchResult $birthdateMatch;

    public MatchResult $countryMatch;

    public MatchResult $emailMatch;

    #[Format('int32')]
    public int $emailMatchScore;

    public MatchResult $familyNameAtBirthMatch;

    #[Format('int32')]
    public int $familyNameAtBirthMatchScore;

    public MatchResult $familyNameMatch;

    #[Format('int32')]
    public int $familyNameMatchScore;

    public MatchResult $genderMatch;

    public MatchResult $givenNameMatch;

    #[Format('int32')]
    public int $givenNameMatchScore;

    public MatchResult $houseNumberExtensionMatch;

    public MatchResult $idDocumentMatch;

    public MatchResult $localityMatch;

    #[Format('int32')]
    public int $localityMatchScore;

    public MatchResult $middleNamesMatch;

    #[Format('int32')]
    public int $middleNamesMatchScore;

    public MatchResult $nameKanaHankakuMatch;

    #[Format('int32')]
    public int $nameKanaHankakuMatchScore;

    public MatchResult $nameKanaZenkakuMatch;

    #[Format('int32')]
    public int $nameKanaZenkakuMatchScore;

    public MatchResult $nameMatch;

    #[Format('int32')]
    public int $nameMatchScore;

    public MatchResult $postalCodeMatch;

    public MatchResult $regionMatch;

    #[Format('int32')]
    public int $regionMatchScore;

    public MatchResult $streetNameMatch;

    #[Format('int32')]
    public int $streetNameMatchScore;

    public MatchResult $streetNumberMatch;

    #[Format('int32')]
    public int $streetNumberMatchScore;
}
