<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class NgrokAssetUrl
{
    /**
     * Handle an incoming request to detect ngrok and adjust asset URLs accordingly.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if running in ngrok environment
        $isNgrok = $this->isNgrokEnvironment($request);
        
        if ($isNgrok) {
            // Set dynamic asset URL for ngrok
            $ngrokUrl = $request->getScheme() . '://' . $request->getHost();
            
            // Override asset URL for ngrok
            Config::set('app.asset_url', $ngrokUrl);
        }

        return $next($request);
    }

    /**
     * Check if the current environment is running through ngrok.
     */
    private function isNgrokEnvironment(Request $request): bool
    {
        $host = $request->getHost();
        $serverName = $request->server('SERVER_NAME');
        
        // Check for ngrok subdomain patterns
        if (preg_match('/\.ngrok\.io$/', $host) || 
            preg_match('/\.ngrok\.io$/', $serverName)) {
            return true;
        }
        
        // Check for localtunnel patterns
        if (preg_match('/\.localtunnel\.me$/', $host) || 
            preg_match('/\.localtunnel\.me$/', $serverName)) {
            return true;
        }
        
        // Check for Cloudflare tunnel patterns
        if (preg_match('/\.trycloudflare\.com$/', $host) || 
            preg_match('/\.trycloudflare\.com$/', $serverName)) {
            return true;
        }
        
        // Check for other common tunneling services
        if (preg_match('/\.lhr\.life$/', $host) || 
            preg_match('/\.lhr\.life$/', $serverName)) {
            return true;
        }

        // Check for NGROK environment variable
        if (env('NGROK_TUNNEL', false)) {
            return true;
        }

        // Check request headers for tunnel indicators
        $headers = $request->headers->all();
        foreach ($headers as $name => $values) {
            foreach ($values as $value) {
                if (str_contains(strtolower($value), 'ngrok') ||
                    str_contains(strtolower($value), 'localtunnel') ||
                    str_contains(strtolower($value), 'cloudflare')) {
                    return true;
                }
            }
        }

        return false;
    }
}
