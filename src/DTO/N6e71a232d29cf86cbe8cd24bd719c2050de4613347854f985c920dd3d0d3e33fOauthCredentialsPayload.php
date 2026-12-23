<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fOauthCredentialsPayload extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $clientId;

    #[Length(min: 0, max: 255)]
    public string $clientSecret;

    #[Required, Length(min: 1, max: 255)]
    public string $grantType;

    public StringMap $headers;

    #[Length(min: 0, max: 255)]
    public string $password;

    #[Length(min: 0, max: 255)]
    public string $refreshToken;

    #[Length(min: 0, max: 255)]
    public string $resource;

    #[Length(min: 0, max: 255)]
    public string $scope;

    #[Required, Length(min: 1, max: 255)]
    public string $tokenUrl;

    #[Length(min: 0, max: 255)]
    public string $username;
}
