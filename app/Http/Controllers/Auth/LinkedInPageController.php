<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\SocialAccount\Platform as SocialPlatform;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Connects LinkedIn company pages through a LinkedIn app of their own
 * (`LINKEDIN_PAGE_CLIENT_ID`), for installs whose Community Management app
 * cannot also carry OpenID Connect sign-in. Without one it hands over to the
 * LinkedIn flow.
 */
class LinkedInPageController extends LinkedInController
{
    protected string $driver = 'linkedin-page';

    protected SocialPlatform $platform = SocialPlatform::LinkedInPage;

    protected function ensurePlatformEnabled(): void
    {
        if (! $this->platform->isEnabled()) {
            abort(Response::HTTP_FORBIDDEN, 'This platform is currently unavailable.');
        }
    }

    public function connect(Request $request): Response
    {
        if (! $this->platform->hasOwnApp()) {
            return redirect()->route('app.social.linkedin.connect', $request->query());
        }

        $this->ensurePlatformEnabled();

        $workspace = $request->user()->currentWorkspace;

        $this->authorize('manageAccounts', $workspace);

        $this->rememberConnectSession($request, $workspace);

        return Inertia::location(
            Socialite::driver($this->driver)
                ->scopes(config('trypost.platforms.linkedin-page.scopes'))
                ->redirect()
                ->getTargetUrl()
        );
    }

    public function callback(Request $request): RedirectResponse
    {
        $workspace = $this->connectWorkspace($request);

        try {
            $member = Socialite::driver($this->driver)->user();

            $credentials = [
                'access_token' => $member->token,
                'refresh_token' => $member->refreshToken,
                'token_expires_at' => $member->expiresIn ? now()->addSeconds($member->expiresIn) : null,
                'scopes' => $this->normalizeScopes($member->approvedScopes ?? []),
            ];

            $person = [
                'id' => (string) $member->getId(),
                'name' => $member->getName(),
            ];

            $identities = array_map(
                fn (array $organization): array => $this->organizationIdentity($organization, $person, $credentials),
                $this->fetchOrganizations($member->token),
            );

            if ($identities === []) {
                return $this->failConnection('page_not_found');
            }

            return $this->offerIdentities($workspace, $identities, $this->reconnectAccount($workspace), 'page_not_found');
        } catch (Exception $e) {
            Log::error('LinkedIn Page OAuth Error', [
                'error' => $e->getMessage(),
            ]);

            return $this->failConnection('error_connecting');
        }
    }
}
