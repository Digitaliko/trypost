# Running our fork (plan only, nothing here is done)

Why: upstream v2.1.0 cannot connect a LinkedIn Page with a Community Management-only app (#534) and cannot connect Instagram with a Meta app created in 2026 (#513). Our fork carries the two fixes until upstream merges them.

## Branches in Digitaliko/trypost

- `main`: mirrors upstream `main`, never our changes.
- `fix/linkedin-page-own-app`, `fix/instagram-unified-login-config-id`: one change each, on top of upstream `main`, the base of the upstream PRs.
- `digitaliko/release` (not created yet): the newest upstream tag plus the two fixes, what we run. Rebuilt on each new upstream tag.
- v2.1.0 itself cannot take the fixes by cherry-pick: `ChannelPermissions`, the `tests/Feature/App` folders and `connectRoutes.ts` came after the tag (tried 29. 11., six conflicts). A hand backport to v2.1.0 is about 1.5 to 2 hours. Cheaper: carry the branches onto the next tag (v2.2.0, expected mid December by the 2 to 4 week cadence), or build from a chosen upstream `main` commit. Until then the running v2.1.0 stays as it is (LinkedIn Page and Instagram are not connectable on it anyway).
- `digitaliko/docs`: these files.

## Steps (each outward step needs Filip's word)

1. Enable Actions on the fork (forks have them off). The workflow `.github/workflows/release-docker.yml` builds on a `v*.*.*` tag and pushes to `ghcr.io/${{ github.repository }}`, so it lands as `ghcr.io/digitaliko/trypost` with no edit.
2. Tag `<upstream tag>-dg.1` (for example `v2.2.0-dg.1`) on `digitaliko/release`. The metadata action turns it into image tag `<upstream tag>-dg.1` (a pre-release, so no `2.1` or `2` tags; the workflow also moves `latest`, which we never use).
3. Make the GHCR package public (a package of a public fork is private by default), or add a pull token to Coolify. Read the digest of `<upstream tag>-dg.1`.
4. In `Digitaliko/app-trypost`, one PR changing: `docker-compose.yml` and `docker-compose.coolify.yml` image lines to `ghcr.io/digitaliko/trypost:<tag>-dg.1@sha256:<digest>`; `wizrd-app.yaml` `upstream:` to `github:Digitaliko/trypost@<tag>-dg.1` and the `license:` note; `CLAUDE.md` and `README.md` lines that say "unmodified, no Dockerfile".
5. New secrets in `~/.secrets.env` and Coolify: `LINKEDIN_PAGE_CLIENT_ID`, `LINKEDIN_PAGE_CLIENT_SECRET`; for Instagram `INSTAGRAM_FACEBOOK_CONFIG_ID` plus `INSTAGRAM_FACEBOOK_ENABLED=true`. Add the first two to `secrets:` in `wizrd-app.yaml`. Redirect URI in the LinkedIn app: `https://trypost.digitaliko.com/accounts/linkedin-page/callback`.
6. Deploy through Coolify (Filip's gate), connect the Page, publish one post with approval.

## What changes in app-trypost, and the AGPL part

- Run modified: AGPL §13 says users of the network service must be offered the corresponding source. We are one team using it internally behind Cloudflare Access, but we treat it as applicable: the footer or README line links to `https://github.com/Digitaliko/trypost` at the running tag. The fork is public and keeps `LICENSE.md` and the upstream history.
- `wizrd-app.yaml`: `license: AGPL-3.0 (modified: github.com/Digitaliko/trypost, source offer = that link)`.
- The validator's check 29 (no Dockerfile, patches or build in the app repo) stays satisfied: the build lives in the fork, the app repo only names an image.
- The "never add its code" rule in `app-trypost/CLAUDE.md` changes to: code lives in `Digitaliko/trypost`, the app repo only pins its image.

## Where the checkout lives

`/Users/filip/digitaliko-wizrd/.trees/trypost-fork` is a plain clone of the fork (not a submodule), with `upstream` pointing at trypostit/trypost. The working branches are worktrees next to it (`trypost-linkedin-page`, `trypost-instagram-config-id`, `trypost-digitaliko-docs`). To make it `services/trypost` later: add the fork as a submodule at that path and drop the clone.

## Conflicts to expect

Upstream PR #520 (open, external) edits `LinkedInController` and `InstagramFacebookController`; whichever of ours or theirs lands second needs a small rebase.

## Upkeep

- Per upstream release: fetch the tag, rebase the two fix branches, rebuild `digitaliko/release` as `<tag>-dg.N`, run the suite, bump the pin. About 1 hour per release, less once upstream merges a fix (then drop that branch).
- If upstream merges both: move back to `ghcr.io/trypostit/trypost`, archive nothing, keep the fork for history.
