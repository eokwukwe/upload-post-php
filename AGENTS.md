## Upload-Post API Reference

The local API reference is:

`docs/upload-post-api.md`

It is sourced from:

https://docs.upload-post.com/llm.txt

When current API behavior matters and internet access is available, refresh the tracked reference before auditing or implementing changes:

```sh
curl -fsSL https://docs.upload-post.com/llm.txt -o docs/upload-post-api.md
```

Read the relevant sections of the local reference before implementing API changes. Treat it as authoritative. Use the dashboard as the minimum for features the API supports and MCP as a cross-check. Cover documented fields even when neither interface exposes them.

## AI Attribution

- **Never** add AI attribution to branch names, commit messages, PR descriptions or code comments: no "Generated with Claude Code" or "Generated with Codex"; no "Co-Authored-By: Claude" or "Co-Authored-By: Codex" etc; no AI footers or trailers of any kind.

## Commit Messages

- Follow the Conventional Commits format used in this repository, ending the title with one or more gitmoji shortcodes: `type(scope): summary :emoji:`, for example `fix(upload): preserve unnamed YouTube subtitles :bug::hammer:`.
- Use `feat`, `fix`, `refactor`, `chore`, `docs` or `test` as the type. Name the area as the scope, such as `upload`, `platforms`, `client`, `lint` or `deps`. Omit the scope only when no area fits, as in `chore: normalize line endings across the repository :hammer:`.
- Start the summary in lowercase with an imperative verb and end it without a period, before the emoji.
- Always add an emoji. Pick the ones that describe the change, combining them when it does several things, as in `:sparkles::zap:`:
  - `:sparkles:` new feature
  - `:bug:` bug fix
  - `:hammer:` refactoring, tooling or other development work
  - `:zap:` performance or behaviour improvement
  - `:lock:` security or access control
  - `:test_tube:` tests and regression coverage
  - `:wastebasket:` removal of unsupported platforms or obsolete code
  - `:rotating_light:` linter and static analysis fixes
  - `:arrow_up:` dependency upgrade
  - `:memo:` documentation
- To list the individual changes in a commit, add a blank line after the summary and a body of `-` bullet points, one change per item:

  ```text
  feat(upload): support LinkedIn document uploads :sparkles::test_tube:

  - Require explicit destinations in UploadDocumentData.
  - Send one platform[] field per selected destination.
  - Test LinkedIn uploads and reject unsupported destinations.
  ```

- Commit Pint and Rector output instead of reverting it, for example `chore(lint): apply Pint and Rector to upload DTOs :rotating_light:`.
- After committing, read the message with `git log -1 --format=%B` and amend away any trailer the tooling added, such as `Amp-Thread-ID` or `Co-Authored-By`.

## SDK scope

- Target YouTube, Instagram, X (Twitter), Facebook, Threads, TikTok and LinkedIn. Require LinkedIn for documents. Add other platforms only on request. Keep the downloaded reference complete.
- Keep all four upload requests: `UploadVideoData`, `UploadPhotosData`, `UploadTextData` and `UploadDocumentData`. Each enforces its endpoint's supported destinations and required media inputs.
- Keep application-specific permissions, defaults and UI decisions outside the SDK. Before the first release, favor correctness and developer experience over compatibility aliases.

## Naming and types

- Preserve exact API field names in request and response DTO properties and named arguments, including prefixes and capitalization. `privacyStatus` and `youtube_playlist_id` belong together in `YouTubeOptions`. Do not normalize API keys to a single case.
- Use PascalCase for classes, interfaces, enums and enum cases. Preserve brand spelling (`YouTube`, `TikTok`, `LinkedIn`). Use camelCase for methods, local variables and SDK-only properties. Enum backing values match the API exactly.
- Use typed, readonly DTOs with explicit constructor parameters for IDE completion. Use backed enums for closed choices, strings for open identifiers and dedicated DTOs for structured values that need validation.
- Keep `fromArray()` and direct construction equivalent. Accept native PHP structures in constructors, convert valid external values to native types and enums in `fromArray()`, and handle API serialization inside the SDK.

## Validation and error handling

- The SDK is a communication channel, not a second copy of Upload-Post's validation. Check only structure and type: PHP types and enums, required fields, unknown fields, non-blank date formats, the destinations each endpoint accepts, options only for selected platforms, one value per shared key, and file-only fields that cannot take a URL. Leave every other rule that depends on another field, the platform, or the upload or media type to Upload-Post, which rejects or ignores the value itself.
- Reject invalid request input with a field-specific exception before sending the request. Never silently discard an invalid value or treat it as absent. Blank optional values, including whitespace-only strings and empty lists, count as unset and are not sent. Apply this in one place: every `fromArray()` starts with `self::input($data)` (or `self::withoutBlankInput($data)` in the upload classes that accept the shared fields at the top level), and the payload builders drop blank output; do not add per-field blank checks. The one exception is `youtube_subtitle_name`, where the API reads an empty value as the default track. The rule covers top-level fields only: values inside lists and JSON objects are sent as the caller gives them, and Upload-Post judges them. `tests/Unit/BlankInputTest.php` finds every request class on disk and checks each of its top-level fields.
- Propagate API errors to the caller. Preserve the API error message, HTTP status and response payload. When a multi-platform upload partially fails, expose each platform's result, including successful posts.
- Leave error presentation, retry decisions and business rules to the consuming application.

## Publishing architecture

- Keep `PlatformOptions` a typed container with one nullable options DTO per platform under `src/Data/Platforms/`. Keep shared defaults in `CommonUploadData` and platform overrides such as `instagram_title` and `youtube_first_comment` in their platform DTOs.
- Require explicit destinations for every upload. Never infer a destination from options or substitute another platform. Reject unknown destinations and options for unselected platforms.
- Keep platform validation and serialization in separate methods on the owning DTO. Adding a platform field should not require edits to unrelated platforms.
- Use `multipart/form-data` for all four upload endpoints, including text and URL-only requests. Keep encoding inside the SDK with `MultipartPayload` and `Media`.
- Send every non-blank field the caller sets for a selected destination; Upload-Post decides whether the upload type uses it. Follow each field's documented form encoding: prefer JSON for structured values where supported, repeat literal names such as `platform[]` and `photos[]` where specified, and index subtitle tracks. Never infer `[]` from a PHP array alone. Preserve `false` and `0` and omit unset options.
- Emit a shared scalar key once. Reject conflicting values across platforms rather than choosing one silently.
- Test exact multipart names, values and multiplicity for single and mixed destinations. Cover invalid types, platform isolation and both construction paths. Keep line coverage at 100% (`composer test:coverage`). Update README examples when the public interface changes.
