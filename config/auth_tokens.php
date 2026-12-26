<?php 

return [
    'access_expiration' => env('ACCESS_TOKEN_EXPIRATION_TIME', 15),
    'refresh_expiration' => env('REFRESH_TOKEN_EXPIRATION_TIME', 1440),
];

?>