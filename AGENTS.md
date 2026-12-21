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

## SDK scope

- Target YouTube, Instagram, X (Twitter), Facebook, Threads, TikTok, LinkedIn and Telegram. Add other platforms only on request. Keep the downloaded reference complete.
- Keep all four upload requests: `UploadVideoData`, `UploadPhotosData`, `UploadTextData` and `UploadDocumentData`. Each enforces its endpoint's supported destinations and media requirements.
- Keep application-specific permissions, defaults and UI decisions outside the SDK. Before the first release, favor correctness and developer experience over compatibility aliases.

## Naming and types

- Preserve exact API field names in request and response DTO properties and named arguments, including prefixes and capitalization. `privacyStatus` and `youtube_playlist_id` belong together in `YouTubeOptions`. Do not normalize API keys to a single case.
- Use PascalCase for classes, interfaces, enums and enum cases. Preserve brand spelling (`YouTube`, `TikTok`, `LinkedIn`). Use camelCase for methods, local variables and SDK-only properties. Enum backing values match the API exactly.
- Use typed, readonly DTOs with explicit constructor parameters for IDE completion. Use backed enums for closed choices, strings for open identifiers and dedicated DTOs for structured values that need validation.
- Keep `fromArray()` and direct construction equivalent. Convert valid external values to native types and enums. Reject invalid request values with a field-specific exception instead of silently treating them as absent.

## Publishing architecture

- Keep `PlatformOptions` a typed container with one nullable options DTO per platform under `src/Data/Platforms/`. Keep shared defaults in `CommonUploadData` and platform overrides such as `instagram_title` and `youtube_first_comment` in their platform DTOs.
- Require explicit destinations for every upload. Never infer a destination from options or substitute another platform. Reject unknown destinations and options for unselected platforms.
- Keep platform validation and serialization in separate methods on the owning DTO. Adding a platform field should not require edits to unrelated platforms. Validate deterministic API rules locally and leave account-dependent checks to Upload-Post.
- Serialize only fields supported by the selected destinations and upload type. Use `MultipartPayload` and `Media` for transport. Handle JSON, repeated `[]` fields, indexed tracks and files explicitly. Preserve `false` and `0` and omit unset options.
- Emit a shared scalar key once. Reject conflicting values across platforms rather than choosing one silently.
- Test exact multipart names, values and multiplicity for single and mixed destinations. Cover invalid combinations, platform isolation and both construction paths. Update README examples when the public interface changes.

## Commits

- Use `type(scope): imperative summary` and end every subject with relevant emoji shortcodes, for example `fix(upload): preserve Telegram content protection :bug::hammer:`.
