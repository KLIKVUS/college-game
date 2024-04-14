<?

use Illuminate\Support\Facades\Route;

if (!function_exists('active_link')) :
    function active_link(string|array $names, string $class = 'active'): string|null
    {
        if (is_string($names)) $names = [$names];

        return Route::is($names) ? $class : null;
    }
endif;

if (!function_exists('alert')) :
    function alert(string|array $text, string|null $type = 'success'): void
    {
        session()->put('alert', [
            'type' => $type,
            'text' => $text,
        ]);
    }
endif;
