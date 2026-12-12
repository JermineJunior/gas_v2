<?php

if (!function_exists('formatNumber')) {
    function formatNumber($value)
    {
        $value = $value ?? 0;
        return rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
    }
}

if (! function_exists('module_enabled')) {
    function module_enabled(string $name): bool
    {
        $enabled = config('modules.enabled', ['all']);

        return in_array('all', $enabled, true) || in_array($name, $enabled, true);
    }
}

if (! function_exists('module_can')) {
    function module_can(string $permission): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        try {
            return $user->can($permission);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
