# Upstream maintenance check, 29. 11. 2026

Source: `gh` against github.com/trypostit/trypost, read 29. 11. 2026. Our fork: Digitaliko/trypost.

## Release cadence

- 14 releases in 6 months: v1.0.0 on 22. 5., v1.0.1 to v1.0.9 until 4. 9., v1.1.0 on 21. 9., v2.0.0 on 10. 10., v2.0.1 on 1. 11., v2.1.0 on 19. 11. 2026.
- The gap between releases is 2 to 4 weeks lately. `main` was 20 commits ahead of v2.1.0 on 29. 11., and the 28. 11. commits restructure the frontend (`app/` and shared) and the test folders, so a branch for v2.1.0 and a branch for `main` differ in paths.
- License AGPL-3.0, 1,579 stars, pushed the same day we checked.

## Contributions

- One maintainer does the work: of 129 commits since 31. 8., 115 are Paulo Castellano; the rest come from a handful of outside contributors.
- Of the last 80 merged PRs (10. 10. to 28. 11.), 9 are from outside contributors (Bluesky aspect ratio, passport docs fix, MCP rate limit, GIFs and GIPHY, Indonesian translation, time zone aliases, post deletion webhooks, browser language sign-up, MCP discovery fix).
- Time to merge for those 9: median 18 hours, from 5 hours to 6.4 days. Small, focused, tested PRs merge fast.
- Open outside PRs wait much longer: 7 are open, the oldest from 30. 8. (#309, #311), 14. 9. (#354) and 15. 10. (#430). These are feature-sized (a platform, OIDC login, WebDAV). Of the last 100 closed PRs, 5 were closed without merge, 4 of them the maintainer's own.
- No CONTRIBUTING.md, no CLA, no DCO. README: "Pull requests of any size are welcome." Conventions live in `AGENTS.md`, `.ai/rules/` (read before editing: per-area rules), Pest tests, Pint. CI runs tests on Postgres and MySQL, plus browser tests.
- Issue triage is thin: #534 (LinkedIn Page, 22. 11.) and #513 (Instagram, 18. 11.) have zero comments and no labels after 7 and 11 days. #534's reporter offers a PR and has not opened one.

## Does anyone work on our two issues?

- #534: no PR links to it. The reporter (formatlos) offers a patch and a PR. Open PR #520 (external, 19. 11., waiting 10 days with one maintainer comment "i will check it soon") adds "LinkedIn Page refresh" in `LinkedInController` and touches `InstagramFacebookController`, so it will conflict textually with both our branches. It does not solve #534.
- #513: no PR. The reporter proposes `config_id` and suggests documentation. The same Meta change hit Postiz (#2350, open) and OpenPost (#495, closed after adding `config_id`).

## Verdict

1. Actively maintained by one person, fast on small outside PRs (median 18 h), slow on big ones, silent on issues.
2. Contributing is open and unceremonious (no CLA), so a small tested PR has a good chance, but only if we match `.ai/rules` and open it against `main`.
3. Running our own fork is cheap to keep in step: releases every 2 to 4 weeks, so we rebase our two branches onto each tag until upstream takes them.
