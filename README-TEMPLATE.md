# Setting up a repo created from this template

This file is a one-time checklist for whoever creates a new repository from
`template-moodle-plugin`. Work through it before the first real release,
then delete this file (or fold whatever is still relevant into the plugin's
real README -- your call).

## 1. Fill in `version.php`

Five fields drive everything else in this template; do not skip any of them:

- `$plugin->component` -- `<type>_<name>`, e.g. `local_servicemanager`,
  `mod_forum`. Must match the folder Moodle installs this plugin into.
  `release.yml` derives the release zip's filename and its internal folder
  name from this value (see the comment in that step).
- `$plugin->version` -- an integer `YYYYMMDDXX` with no quotes and no suffix
  (`2026101100`). `YYYYMMDD` is the date the branch (the line) was created and
  **stays fixed for it**; only the 2-digit counter `XX` goes up, and only when a
  change must reach the sites (an upgrade step, a new web service, a new table).
  A newer line starts at a later date than every number of the older one, so
  Moodle always upgrades towards the newer line. `release.yml` refuses a version
  that is not ten digits.
- `$plugin->release` -- `X.Y.Z-m<LLL>`: the delivery (semantic versioning, the
  same for the lines that ship the same changes) and the lowest Moodle version of
  the line (`1.1.0-m405`, `1.1.0-m503`). `release.yml` refuses any other form.
- `$plugin->requires` -- the lowest Moodle core version this plugin installs
  on, expressed as Moodle core's own `version.php` integer -- not one of the
  branch codes used by `$plugin->supported`. These are two different
  numbering systems; see the comment in `version.php`.
- `$plugin->supported` -- the range `[lowest, highest]` of Moodle versions (as
  integer branch codes: `405` = 4.5, `502` = 5.2, ...) this line supports.
  Always two elements, even for one version (`[503, 503]`): Moodle reads it as
  exactly `[min, max]`. See section 3 -- **this is the only place that range
  lives.**

Also fill in `@copyright`/`@author` in the file's docblock and set
`$plugin->maturity` (`MATURITY_ALPHA` while unstable, `MATURITY_STABLE` once
you'd recommend it for production).

## 2. Rename `lang/en/PLUGINTYPE_PLUGINNAME.php`

Moodle requires `lang/en/<component>.php`: `moodle-plugin-ci validate` fails
immediately with "Failed to find required file: lang/en/<component>.php"
without it. The template ships one with the mandatory `pluginname` string;
rename it to match the component name from step 1 exactly --
`lang/en/local_servicemanager.php` for `local_servicemanager`, not
`lang/en/servicemanager.php` or anything else -- and fill in the string and
its docblock.

## 3. Declaring which Moodle versions this plugin supports

`$plugin->supported` in `version.php` is the single source of truth. Do not
also list Moodle versions anywhere in `ci.yml` -- there is nowhere left to
put them:

- `ci.yml`'s `setup` job reads `$plugin->supported` directly and builds the
  `php x moodle-branch x database` test matrix from it, so adding or
  dropping a Moodle version is a one-line change in `version.php` alone.
- `$plugin->supported` is a range, `[lowest, highest]`, and the matrix holds its
  two ends plus every LTS release (`MOODLE_LTS` in `ci.yml`) strictly between
  them, each with the PHP versions Moodle supports for it and on PostgreSQL and
  MariaDB. `[400, 502]` tests 4.0, 4.1, 4.5 and 5.2; `[503, 503]` tests 5.3
  alone. Add the code of a new LTS release to `MOODLE_LTS` when Moodle announces it.
- The only other input is `MOODLE_PHP_TABLE`, a small table inside that same
  `setup` job mapping each Moodle version to the PHP versions it supports.
  That is a fact about Moodle, not about this plugin, so it changes only
  when a new Moodle version ships (roughly twice a year) -- see the comment
  above the table in `ci.yml` for its source and the date it was last
  checked, and extend it (never guess) before adding a newer Moodle version
  to `$plugin->supported`.
- If you add a version to `$plugin->supported` with no matching row in
  `MOODLE_PHP_TABLE`, the `setup` job fails loudly instead of silently
  testing the wrong (or no) PHP versions for it.

This is a deliberate design choice: the previous, more obvious approach --
declaring supported Moodle versions in the matrix, in an `exclude:` list,
*and* in `version.php`, with a comment tying them together -- is what this
template replaces, because those three declarations drift out of sync in
practice and nothing catches it when they do.

## 4. Branch scheme: `main` plus every `MOODLE_XXX_STABLE` this template ships

- `main` is the newest line (and the default branch) and the one whose release is
  always the latest. There is no `develop`.
- **Each older line has one `MOODLE_<LLL>_STABLE` branch**, where `<LLL>` is the lowest
  Moodle version the line supports (`MOODLE_400_STABLE` for 4.0 to 5.2). The newest line
  lives on `main` alone, with no stable branch of its own for now; when a newer line is
  born, the line that was on `main` gets its `MOODLE_<LLL>_STABLE` then. A line is
  created only when executable work needs it (a Moodle version the older line cannot
  carry), never one per Moodle release and never empty.
- **This template ships three ready-made older lines**, all ending at 5.2 because
  `main` starts at 5.3: `MOODLE_400_STABLE` (`[400, 502]`), `MOODLE_401_STABLE`
  (`[401, 502]`, from the 4.1 LTS) and `MOODLE_405_STABLE` (`[405, 502]`, from the
  4.5 LTS). Their workflows and documentation are the same as `main`'s; only
  `version.php` differs. Keep the one whose floor is the oldest Moodle the plugin must
  support and delete the others -- or all of them, if the plugin only needs 5.3 and
  later.
- **Every change goes in by a pull request from a dedicated branch** (`feat/...`,
  `fix/...`, `chore/...`), one pull request per line: a fix that applies to two lines
  is ported with a pull request to each. **`main` and every `MOODLE_*_STABLE` are
  protected:** no direct pushes and `CI complete` as the required status check.
  `ci.yml` runs on pull requests targeting any of them (and by hand from the Actions
  tab); a push to them only runs `release.yml` and `docs-notify.yml`.
- Each line keeps its own `$plugin->release` and `$plugin->version`, see below.

### When a new line is needed

1. Add a row for the new Moodle version to `MOODLE_PHP_TABLE` in `ci.yml` (its PHP
   compatibility range -- see the comment above that table).
2. Cut `MOODLE_<LLL>_STABLE` for the line that was on `main` from the commit where the
   new line starts, and set `$plugin->requires` of the new line (on `main`) to that
   version's own GA build number from `https://moodledev.io/general/releases/<x.y>`
   (do not guess it).
3. Set `$plugin->supported` of each line to what it really supports, and
   `$plugin->version` of the new line to a date later than every number of the older
   line, counter `00`. The release is the same `X.Y.Z` with its own `-m<LLL>`.
4. If the plugin needs anything specific to that Moodle version, it goes on the line
   that needs it, not on the others.
5. Add `$plugin->incompatible` (the branch number) only to a line that is known not
   to work from that Moodle on.

This is the same operation the org would do to **this template itself** to
keep it current for the next plugin created from it.

## 5. Publishing a release

**The latest release is always the one of `main`.** A release published from a
`MOODLE_XXX_STABLE` branch is created with `--latest=false`, and every run of
`release.yml` ends by marking the release that `main` declares in
`version.php` as the latest, so a backport that is published after it never takes
the badge. The workflow runs on every change to `version.php` or `CHANGELOG.md`
and can be started by hand from the Actions tab.

There is no publish step to configure or credentials to set up. Bump
`$plugin->release` in `version.php` by hand (e.g. `1.2.0-m405`) on whichever
branch is finishing a release -- `main`, or a `MOODLE_XXX_STABLE` backporting
a fix to an older Moodle version -- as part of the same commit/PR that
finishes it, and add a matching `## [1.2.0-m405]` section to that branch's own
`CHANGELOG.md`. `release.yml` takes it from there: on every push to `main`
or any `MOODLE_XXX_STABLE` branch that touches `version.php` or `CHANGELOG.md`,
it checks that no `v<release>` tag exists yet and that `CHANGELOG.md` has the
`## [<release>]` section, and only then tags the commit, builds the plugin
zip, and publishes a GitHub Release with that zip attached and that section
as the release notes.

**The `CHANGELOG.md` section is what cuts a release, not `version.php`.** A
repository fresh from this template has only `## [Unreleased]`, so filling in
`version.php` (component, version, `0.1.0-m<LLL>`) publishes nothing; the first
release is the one you write a section for.

The `-m<LLL>` ending keeps the releases of two lines from ever colliding, so the same
`X.Y.Z` can be published by each line.

It is idempotent -- editing `version.php` for an unrelated reason, or
re-running the workflow, does nothing if the tag already exists or the
section is missing.

Keep an `## [Unreleased]` section at the top of `CHANGELOG.md` between
releases, and rename it to `## [<release>]` (matching `$plugin->release`) in
the commit that cuts the release.

## 6. What you do NOT need to add here

- `SECURITY.md`, `CONTRIBUTING.md`, `CODE_OF_CONDUCT.md` -- inherited
  automatically from the organization's `.github` repo as long as this repo
  doesn't have its own. Adding a local copy would silently stop that
  inheritance.
- `codeql.yml` -- code scanning is configured at the organization level via
  the default setup API, not a per-repo workflow.
- `dependabot.yml` and the workflows in `.github/workflows/` -- these do
  **not** inherit from `.github`, which is exactly why this template already
  includes them for you.
- **No GitHub Environments, and no tag/release structure to protect.**
  Unlike the org's npm packages, a Moodle plugin is not published to any
  registry and nothing is deployed anywhere -- the zip attached to each
  GitHub Release is the only artifact this repo ever produces, and it needs
  no environment to represent it.

## Other files this template includes, and why

- `.gitignore` -- keeps out the `phpunit.xml` that Moodle generates for each
  component (at the root of the plugin, or in `tests/` from Moodle 5.1), which
  is local to each checkout and would otherwise ship in the release zip.
- `.gitattributes` -- marks `.github/`, `.gitignore` and `.gitattributes`
  themselves as `export-ignore`, so `release.yml`'s `git archive` step ships
  a clean plugin zip without CI/VCS-only files inside it. It also leaves the
  non-English language packs out of the zip: the plugin keeps `lang/en`,
  `lang/es`, `lang/pt`, `lang/it` and `lang/fr` in the repository, and the
  release carries English only, as the Moodle plugins directory expects
  (other languages reach Moodle through AMOS). It leaves every `lang/*` folder
  out and lets `lang/en` back in, so a language added later is never shipped
  by mistake. `docs/` and `rup.config.json` stay out of the zip too. It also
  forces LF line endings on every platform (Moodle's checker rejects CRLF) and
  marks `amd/build/` and `js/esm/build/` as generated code.
- `.github/workflows/docs-notify.yml` -- when `docs/` or `version.php` changes
  on `main` or a `MOODLE_*_STABLE` branch, it calls the organisation's reusable
  workflow, which tells docs.didactika.org to build again. It needs the
  organisation secret `DOCS_DISPATCH_TOKEN`; without it the portal picks the
  change up in its daily build. Harmless while the plugin has no `docs/`.
- `CHANGELOG.md` -- starts with just `## [Unreleased]`, so no release is
  published until you write the section of the first one: see step 5.
- `.github/dependabot.yml` -- `github-actions` updates are active by
  default; the `composer` ecosystem is present but commented out, since most
  Moodle plugins have no `composer.json` of their own. Uncomment it if this
  plugin adds one.
