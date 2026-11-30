#!/bin/sh
# The PHP test run for the wizrd gate (package.json "test"). Arguments are test files (the red-proof) or none (the suite).
# The gate runs the red-proof on the base checkout and the suite on the branch at the same time, and both use the one
# Postgres database from phpunit.xml: parallel runs corrupt each other (QueryException). A mkdir lock serializes them.
# A run killed hard can leave the lock behind: rmdir "${TMPDIR:-/tmp}/trypost-gate-test.lock".
lock="${TMPDIR:-/tmp}/trypost-gate-test.lock"
until mkdir "$lock" 2>/dev/null; do sleep 2; done
trap 'rmdir "$lock" 2>/dev/null' EXIT INT TERM
[ -d vendor ] || composer install --no-interaction --prefer-dist --quiet
php -d memory_limit=2G vendor/bin/pest --compact "$@"
