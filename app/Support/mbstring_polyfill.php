<?php

if (!function_exists('mb_split')) {
    function mb_split(string $pattern, string $string, int $limit = -1): array|false {
        // pattern in mb_split is a regular expression without delimiters, or basic regex
        // Let's handle whitespace or standard regex
        $delimiter = '/';
        $patternDelimited = $delimiter . str_replace($delimiter, '\\' . $delimiter, $pattern) . $delimiter;
        $result = @preg_split($patternDelimited, $string, $limit);
        if ($result === false) {
            // fallback if preg_split fails
            return explode(' ', $string);
        }
        return $result;
    }
}

if (!function_exists('mb_internal_encoding')) {
    function mb_internal_encoding(?string $encoding = null): string|bool {
        return 'UTF-8';
    }
}

if (!function_exists('mb_regex_encoding')) {
    function mb_regex_encoding(?string $encoding = null): string|bool {
        return 'UTF-8';
    }
}
