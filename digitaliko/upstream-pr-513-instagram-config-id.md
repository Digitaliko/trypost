# Draft upstream PR for #513 (not opened)

Branch: `fix/instagram-unified-login-config-id` in Digitaliko/trypost, based on upstream `main` of 29. 11. 2026. Open it only on Filip's word, and only after the live check below.

## Title

Instagram through Facebook: log in with a Facebook Login for Business configuration

## Body

Refs #513.

Meta apps created in 2026 no longer offer "API setup with Instagram login" and refuse the Facebook dialog with a scope list ("Invalid Scopes: instagram_manage_insights"). They take Facebook Login for Business: the dialog gets a `config_id`, whose permissions are set in the Meta dashboard. This is the `INSTAGRAM_FACEBOOK_CONFIG_ID` suggestion from the issue.

- New optional `INSTAGRAM_FACEBOOK_CONFIG_ID` (`trypost.platforms.instagram-facebook.config_id`).
- Set: the connect URL drops `scope` and carries `config_id` plus `override_default_response_type=true` (the code flow of Facebook Login for Business). `auth_type=rerequest` and the redirect are kept.
- Unset: unchanged.
- The callback already reads the granted permissions from Facebook (`/me/permissions`), so what the configuration grants decides which features turn on, `instagram_manage_insights` included. The requested scope list stays what the connect is held to.
- `.env.example` explains it. A note for `docs/platforms/instagram` is still open (no docs folder in this repo).

Tests: two in `InstagramFacebookControllerTest` (URL with and without the id).

**Not verified, and why this is a draft**

We have not completed a connection against a freshly created Meta app. The reports on Postiz #2350 say a configuration with user access tokens offers no Instagram permissions in the dashboard (only system-user token configurations do), so the dialog may need a business portfolio sign-in. A maintainer or tester with a 2026 Meta app should run: create the app, create the configuration, set the id, connect, publish a Reel, read insights.

Not addressed here: "Instagram (direct)" needs an Instagram app id and secret that new apps do not have. That needs a design decision (drop it for new apps, or move it to Unified login's Instagram token flow), not a config switch.
