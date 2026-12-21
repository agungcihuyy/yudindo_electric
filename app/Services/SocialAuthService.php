<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

class SocialAuthService
{
    public const SUPPORTED_PROVIDERS = ['google', 'github'];

    public function isSupported(string $provider): bool
    {
        return in_array($provider, self::SUPPORTED_PROVIDERS, true);
    }

    public function isConfigured(string $provider): bool
    {
        if (! $this->isSupported($provider)) {
            return false;
        }

        return trim((string) config("services.{$provider}.client_id", '')) !== ''
            && trim((string) config("services.{$provider}.client_secret", '')) !== '';
    }

    public function redirectUri(string $provider): string
    {
        $configured = trim((string) config("services.{$provider}.redirect", ''));

        if ($configured !== '') {
            return $configured;
        }

        return route('customer.social.callback', ['provider' => $provider]);
    }

    public function authorizationUrl(string $provider, string $state): string
    {
        if (! $this->isConfigured($provider)) {
            throw new RuntimeException("OAuth {$provider} belum dikonfigurasi.");
        }

        $clientId = trim((string) config("services.{$provider}.client_id"));
        $redirectUri = $this->redirectUri($provider);

        return match ($provider) {
            'google' => 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
                'client_id' => $clientId,
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'prompt' => 'select_account',
            ]),
            'github' => 'https://github.com/login/oauth/authorize?'.http_build_query([
                'client_id' => $clientId,
                'redirect_uri' => $redirectUri,
                'scope' => 'read:user user:email',
                'state' => $state,
            ]),
            default => throw new InvalidArgumentException("Provider {$provider} tidak didukung."),
        };
    }

    /**
     * Exchange an OAuth 2.0 authorization code for normalized user profile data.
     *
     * @return array{provider: string, provider_id: string, name: string, email: string, avatar: ?string}
     */
    public function exchangeCodeForUser(string $provider, string $code): array
    {
        if (! $this->isConfigured($provider)) {
            throw new RuntimeException("OAuth {$provider} belum dikonfigurasi.");
        }

        return match ($provider) {
            'google' => $this->fetchGoogleUser($code),
            'github' => $this->fetchGithubUser($code),
            default => throw new InvalidArgumentException("Provider {$provider} tidak didukung."),
        };
    }

    /**
     * @return array{provider: string, provider_id: string, name: string, email: string, avatar: ?string}
     */
    private function fetchGoogleUser(string $code): array
    {
        $tokenResponse = Http::connectTimeout(5)
            ->timeout(10)
            ->asForm()
            ->acceptJson()
            ->post('https://oauth2.googleapis.com/token', [
                'client_id' => trim((string) config('services.google.client_id')),
                'client_secret' => trim((string) config('services.google.client_secret')),
                'redirect_uri' => $this->redirectUri('google'),
                'grant_type' => 'authorization_code',
                'code' => $code,
            ])
            ->throw();

        $accessToken = (string) $tokenResponse->json('access_token', '');
        if ($accessToken === '') {
            throw new RuntimeException('Google tidak mengembalikan access token.');
        }

        $profile = Http::connectTimeout(5)
            ->timeout(10)
            ->acceptJson()
            ->withToken($accessToken)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo')
            ->throw()
            ->json();

        $email = strtolower(trim((string) ($profile['email'] ?? '')));
        $providerId = trim((string) ($profile['sub'] ?? ''));

        if ($email === '' || $providerId === '') {
            throw new RuntimeException('Data akun Google tidak lengkap.');
        }

        return [
            'provider' => 'google',
            'provider_id' => $providerId,
            'name' => trim((string) ($profile['name'] ?? explode('@', $email)[0])),
            'email' => $email,
            'avatar' => isset($profile['picture']) ? (string) $profile['picture'] : null,
        ];
    }

    /**
     * @return array{provider: string, provider_id: string, name: string, email: string, avatar: ?string}
     */
    private function fetchGithubUser(string $code): array
    {
        $tokenResponse = Http::connectTimeout(5)
            ->timeout(10)
            ->acceptJson()
            ->post('https://github.com/login/oauth/access_token', [
                'client_id' => trim((string) config('services.github.client_id')),
                'client_secret' => trim((string) config('services.github.client_secret')),
                'redirect_uri' => $this->redirectUri('github'),
                'code' => $code,
            ])
            ->throw();

        $accessToken = (string) $tokenResponse->json('access_token', '');
        if ($accessToken === '') {
            throw new RuntimeException('GitHub tidak mengembalikan access token.');
        }

        $profile = Http::connectTimeout(5)
            ->timeout(10)
            ->acceptJson()
            ->withToken($accessToken)
            ->withHeaders(['User-Agent' => 'Yudindo-Elektrik-App'])
            ->get('https://api.github.com/user')
            ->throw()
            ->json();

        $email = strtolower(trim((string) ($profile['email'] ?? '')));

        if ($email === '') {
            $emails = Http::connectTimeout(5)
                ->timeout(10)
                ->acceptJson()
                ->withToken($accessToken)
                ->withHeaders(['User-Agent' => 'Yudindo-Elektrik-App'])
                ->get('https://api.github.com/user/emails')
                ->throw()
                ->json();

            if (is_array($emails)) {
                $primary = collect($emails)->first(
                    fn ($entry): bool => is_array($entry) && ! empty($entry['primary']) && ! empty($entry['verified']) && ! empty($entry['email'])
                ) ?? collect($emails)->first(
                    fn ($entry): bool => is_array($entry) && ! empty($entry['email'])
                );

                $email = strtolower(trim((string) ($primary['email'] ?? '')));
            }
        }

        $providerId = trim((string) ($profile['id'] ?? ''));

        if ($email === '' || $providerId === '') {
            throw new RuntimeException('Email akun GitHub tidak ditemukan. Pastikan email GitHub terverifikasi.');
        }

        return [
            'provider' => 'github',
            'provider_id' => $providerId,
            'name' => trim((string) ($profile['name'] ?? ($profile['login'] ?? explode('@', $email)[0]))),
            'email' => $email,
            'avatar' => isset($profile['avatar_url']) ? (string) $profile['avatar_url'] : null,
        ];
    }
}
