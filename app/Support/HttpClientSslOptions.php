<?php

namespace App\Support;

final class HttpClientSslOptions
{
    /**
     * Provide a local CA bundle fallback on Windows when php.ini lacks curl.cainfo/openssl.cafile
     * (for example in long-running portable PHP dev processes), while keeping SSL verification enabled.
     *
     * @return array<string, mixed>
     */
    public static function forExternalHttps(): array
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return [];
        }

        if (
            trim((string) ini_get('curl.cainfo')) !== ''
            || trim((string) ini_get('openssl.cafile')) !== ''
            || trim((string) getenv('SSL_CERT_FILE')) !== ''
        ) {
            return [];
        }

        $candidates = [
            'C:\\php85\\extras\\ssl\\cacert.pem',
            'C:\\Program Files\\Git\\mingw64\\etc\\ssl\\certs\\ca-bundle.crt',
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return ['verify' => $path];
            }
        }

        return [];
    }
}
