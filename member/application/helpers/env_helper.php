<?php
if (!function_exists('env')) {
    function env($key, $default = null) {
        $file = FCPATH . '.env';
        if (file_exists($file)) {
            $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                list($envKey, $envValue) = array_map('trim', explode('=', $line, 2));
                if ($envKey === $key) {
                    return $envValue;
                }
            }
        }
        return $default;
    }
}
