# Draft upstream PR for #534 (not opened)

Branch: `fix/linkedin-page-own-app` in Digitaliko/trypost, based on upstream `main` of 29. 11. 2026. Open it against `trypostit/trypost` only on Filip's word.

## Title

Connect LinkedIn Pages through a LinkedIn app of their own

## Body

Closes #534.

A LinkedIn app that has the Community Management API cannot also have "Sign In with LinkedIn using OpenID Connect": LinkedIn requires Community Management to be the only product on the app. Since #112 every LinkedIn connect goes through `linkedin-openid` and always asks for `openid profile email`, so a self-hosted install could not connect a Page at all.

This adds a second LinkedIn app for Pages, as #534 suggests, and leaves the default behaviour unchanged.

**Config**

- `LINKEDIN_PAGE_CLIENT_ID`, `LINKEDIN_PAGE_CLIENT_SECRET`, `LINKEDIN_PAGE_CLIENT_REDIRECT` (`/accounts/linkedin-page/callback`).
- Unset: nothing changes, Pages connect through the LinkedIn app as before.
- Set: `LINKEDIN_PAGE_SCOPES` defaults to `r_basicprofile,w_organization_social,r_organization_social,rw_organization_admin` (no `openid`).

**What changes when it is set**

- New `linkedin-page` Socialite driver (`LinkedInPageProvider`): requests only the configured scopes and reads the member from `/v2/me` instead of `/v2/userinfo`.
- New `LinkedInPageController` (`connect/linkedin-page`, `accounts/linkedin-page/callback`), a subclass of `LinkedInController` that offers the Pages the member administers, with the same publish-scope check and confirmation page.
- The LinkedIn card connects the profile only and its consent asks for no organization scope. LinkedIn Page gets its own card (`Platform::hasOwnApp()`, `isConnectable()`). A page-only install can set `LINKEDIN_ENABLED=false`.
- Reconnecting a Page goes to its own route (`connectRoutes.ts`); without a Page app that route hands over to the LinkedIn one, so the frontend needs no switch.
- Token refresh uses the Page app's credentials for Page channels.

**Tests**

`tests/Feature/App/Social/LinkedInPageControllerTest.php` (10 tests): fallback to the unified flow, scopes of both consent screens, the callback offering only organizations, the publish-scope refusal, cards, the provider (no `openid`, `/v2/me`), refresh credentials. `ConnectUrlTest` updated. Existing LinkedIn tests unchanged and green.

**Not verified**

Against a live LinkedIn app (we have no Community Management approval yet): the `/v2/me` call under `r_basicprofile`, as the issue reports it works on v2.0.0. Please check the redirect URI on the Page app.
