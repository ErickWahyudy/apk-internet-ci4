<?php

namespace Config;

use App\Filters\Auth;
use App\Filters\JwtMiddleware;  // Tambahkan ini
use App\Filters\NoAuth;
use App\Filters\NoAuthMiddleware;  // Tambahkan ini
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf' => CSRF::class,
        'toolbar' => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        // 'auth'          => Auth::class,            // Alias untuk Auth
        // 'noauth'        => NoAuth::class,          // Alias untuk NoAuth (jika ini memang diperlukan)
        'jwt' => \App\Filters\JwtMiddleware::class,
        'noauthmw' => NoAuthMiddleware::class,  // Alias untuk NoAuthMiddleware
        'cors' => \App\Filters\CorsFilter::class,  // Alias untuk CorsFilter
        'ratelimit' => \App\Filters\RateLimitFilter::class,  // Alias untuk RateLimitFilter
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
            'cors',  // Tambahkan ini untuk mengaktifkan CORS secara global
            'ratelimit',  // Tambahkan ini untuk mengaktifkan rate limiting secara global
        ],
        'after' => [
            'toolbar',
            'cors',  // Tambahkan ini untuk memastikan header CORS juga ditambahkan di response
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'post' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don’t expect could bypass the filter.
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     */
    public array $filters = [];
}