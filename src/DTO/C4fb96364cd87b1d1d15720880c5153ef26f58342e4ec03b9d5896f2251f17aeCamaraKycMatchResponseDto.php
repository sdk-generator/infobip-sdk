<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchResponseDto extends DTO
{
    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $addressMatch;

    #[Format('int32')]
    public int $addressMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $birthdateMatch;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $countryMatch;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $emailMatch;

    #[Format('int32')]
    public int $emailMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $familyNameAtBirthMatch;

    #[Format('int32')]
    public int $familyNameAtBirthMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $familyNameMatch;

    #[Format('int32')]
    public int $familyNameMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $genderMatch;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $givenNameMatch;

    #[Format('int32')]
    public int $givenNameMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $houseNumberExtensionMatch;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $idDocumentMatch;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $localityMatch;

    #[Format('int32')]
    public int $localityMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $middleNamesMatch;

    #[Format('int32')]
    public int $middleNamesMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $nameKanaHankakuMatch;

    #[Format('int32')]
    public int $nameKanaHankakuMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $nameKanaZenkakuMatch;

    #[Format('int32')]
    public int $nameKanaZenkakuMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $nameMatch;

    #[Format('int32')]
    public int $nameMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $postalCodeMatch;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $regionMatch;

    #[Format('int32')]
    public int $regionMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $streetNameMatch;

    #[Format('int32')]
    public int $streetNameMatchScore;

    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeMatchResult $streetNumberMatch;

    #[Format('int32')]
    public int $streetNumberMatchScore;
}
