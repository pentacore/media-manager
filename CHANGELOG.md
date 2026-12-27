# [1.67.0](https://github.com/pentacore/media-manager/compare/v1.66.11...v1.67.0) (2026-12-27)

### Features

* **notifications:** alert admins about new, failed and old actions ([921d132](https://github.com/pentacore/media-manager/commit/921d13252047122431c7154e8275e672b8b0080b))

## [1.66.11](https://github.com/pentacore/media-manager/compare/v1.66.10...v1.66.11) (2026-12-26)

## [1.66.10](https://github.com/pentacore/media-manager/compare/v1.66.9...v1.66.10) (2026-12-26)

## [1.66.9](https://github.com/pentacore/media-manager/compare/v1.66.8...v1.66.9) (2026-12-25)

### Bug Fixes

* **ai:** check the hard budget before the first step too ([6baa9fa](https://github.com/pentacore/media-manager/commit/6baa9fa8a358fc97a7ad5369a20e7deecee3ad68))
* **ai:** keep the decision cooldown per connection ([a44ada8](https://github.com/pentacore/media-manager/commit/a44ada865ebcda678ba5164efb908e4497aa2c92))
* **ai:** price reasoning tokens and count them against free pools ([a8f0ee3](https://github.com/pentacore/media-manager/commit/a8f0ee3cd7eebcc59a62ea822c9f05de9a899e3b))
* **ai:** read rate limit windows on the app clock ([90330cc](https://github.com/pentacore/media-manager/commit/90330cce0df6516e859d29ba8a3e4f5f5b02ba84))
* **arr:** remove stuck season packs and downloads past the first queue page ([62cf971](https://github.com/pentacore/media-manager/commit/62cf97148e63faa15903b7e0dd5361bdb37a1f79))
* **auth:** confirm the email typed at a first Emby sign-in ([a993add](https://github.com/pentacore/media-manager/commit/a993add5e358ae8ec3163a92a8f7302cdc3460a6))
* **auth:** end an earlier SSO link and keep 2FA when an unverified account's password is reset ([8ee08c1](https://github.com/pentacore/media-manager/commit/8ee08c13e3ba477241f97890dcad2bc1e495c39d))
* **auth:** explain an Authentik sign-in without an email instead of failing ([cd0fb6b](https://github.com/pentacore/media-manager/commit/cd0fb6baffcfa76889bafa543063571062ceaf53))
* **auth:** remove earlier access when an unverified account's password is reset ([0b7e93e](https://github.com/pentacore/media-manager/commit/0b7e93e6382fe6db74a02cadf2a2c5d5f346c37a))
* **auth:** remove earlier access when Authentik takes over an unverified account ([1497776](https://github.com/pentacore/media-manager/commit/1497776f9f500d0efb256b03a265317bf124b192))
* **auth:** require the current password to change the email address ([d1da865](https://github.com/pentacore/media-manager/commit/d1da865a81f2666b3b4b83b286fe36c689e5ef4b))
* **auth:** sign out every session when a password is reset ([b5a7f04](https://github.com/pentacore/media-manager/commit/b5a7f04c261ed97b22998fa5e4cfb75b942804d6))
* **auth:** treat email addresses case-insensitively ([f420209](https://github.com/pentacore/media-manager/commit/f42020985f950b474597fbd2a919ef13636649ae))
* **bazarr:** find a subtitle listed after an embedded track ([1b21f2c](https://github.com/pentacore/media-manager/commit/1b21f2c40d46577e20c6aa5ed7bd314aecd0177d))
* **bazarr:** send the two-letter language code Bazarr looks up, validated by a LanguageCode rule ([d872125](https://github.com/pentacore/media-manager/commit/d872125ddd4cb39f5d1ff6709daf842139552ace))
* **chat:** keep a finished turn from taking over the conversation opened meanwhile ([32ab914](https://github.com/pentacore/media-manager/commit/32ab914906b261461ac9e7739422203cd7520d92))
* **chat:** keep attachments a message knows only by provider file id ([9d5ae31](https://github.com/pentacore/media-manager/commit/9d5ae31b696483c6aa2904a688e4dc9b003c5f09))
* **chat:** let Enter confirm an input method's suggestion ([480c91a](https://github.com/pentacore/media-manager/commit/480c91afab575706668b4b5111088b1008b1332f))
* **connections:** show why a connection test failed ([ea9c389](https://github.com/pentacore/media-manager/commit/ea9c389e479da98aa90b2f9a515518969190ba72))
* **connections:** stop reporting an older release as an update ([d3b1f2e](https://github.com/pentacore/media-manager/commit/d3b1f2e1319eb8b284496ff080bdcf695b19eb8e))
* **emby:** import users whose names reduce to the same placeholder address ([3d369b7](https://github.com/pentacore/media-manager/commit/3d369b7b1100671d9993f3dc3a24792d4b6b1a26))
* **exports:** stop skipping and repeating rows in long CSV exports ([b32cc35](https://github.com/pentacore/media-manager/commit/b32cc3584387a75d195ff254f30eb4a6125e646a))
* **health:** let the ping job outlast its client's retries ([0657007](https://github.com/pentacore/media-manager/commit/0657007947e185a45bd22b6a7f9501ea8563a155))
* **media-replacement:** read the right movie's Radarr history and match it on the stored file id ([44b2b0c](https://github.com/pentacore/media-manager/commit/44b2b0c2d245c36a1fb97628fdc9a976770dbd9d))
* **sabnzbd:** record jobs only once finished and read more than one page of history ([7896ed1](https://github.com/pentacore/media-manager/commit/7896ed16ddd14bfee4d2be80ab46300d54952602))
* **search:** limit instant search to the active connection ([f625ab8](https://github.com/pentacore/media-manager/commit/f625ab8ca44d48cb874109ff91dd9f02af21b20d))
* **seerr:** stop caching a placeholder title for a day ([44656ff](https://github.com/pentacore/media-manager/commit/44656ffecf420e5a506a13f96903fa0a672e104c))
* **statistics:** count every play and drop outdated action statuses ([0d6c912](https://github.com/pentacore/media-manager/commit/0d6c912758ec38b2271903fc9118caa2549e0777))
* **ui:** ignore late answers in the subtitle, manual import and release dialogs ([d7b71a7](https://github.com/pentacore/media-manager/commit/d7b71a78c9665004fd13f3691142c4578d9828f9))
* **ui:** release the price buttons after a failed request ([279a572](https://github.com/pentacore/media-manager/commit/279a572b96e687c3624fd947b583846ad0767d05))

## [1.66.8](https://github.com/pentacore/media-manager/compare/v1.66.7...v1.66.8) (2026-12-25)

## [1.66.7](https://github.com/pentacore/media-manager/compare/v1.66.6...v1.66.7) (2026-12-25)

## [1.66.6](https://github.com/pentacore/media-manager/compare/v1.66.5...v1.66.6) (2026-12-25)

### Bug Fixes

* **deps:** bump web-token/jwt-library to 4.2.10 ([6a0d484](https://github.com/pentacore/media-manager/commit/6a0d484f8be3f44d5d97ec457454f976fbd28d13))

## [1.66.5](https://github.com/pentacore/media-manager/compare/v1.66.4...v1.66.5) (2026-12-07)

## [1.66.4](https://github.com/pentacore/media-manager/compare/v1.66.3...v1.66.4) (2026-12-07)

### Bug Fixes

* **deps:** bump web-token/jwt-library to 4.2.10 for security advisories ([a2c1cd5](https://github.com/pentacore/media-manager/commit/a2c1cd584479a4233703ca6ad54619b41a725212))

## [1.66.3](https://github.com/pentacore/media-manager/compare/v1.66.2...v1.66.3) (2026-12-04)

## [1.66.2](https://github.com/pentacore/media-manager/compare/v1.66.1...v1.66.2) (2026-12-02)

### Bug Fixes

* **benchmarks:** keep the metric and "Show all cases" when the compare page revisits ([a23b243](https://github.com/pentacore/media-manager/commit/a23b243d45750a3fe14ac5fb12ed7205f8c28250))

## [1.66.1](https://github.com/pentacore/media-manager/compare/v1.66.0...v1.66.1) (2026-12-02)

### Bug Fixes

* **tests:** let Vitest start under CI past laravel-vite-plugin's env check ([c752408](https://github.com/pentacore/media-manager/commit/c75240820d7838b294d58736ea87f9ad1f9a5e18))

# [1.66.0](https://github.com/pentacore/media-manager/compare/v1.65.2...v1.66.0) (2026-12-02)

### Bug Fixes

* **inertia:** hold client replaces per visit while a response applies ([6aadfbd](https://github.com/pentacore/media-manager/commit/6aadfbd49e1d9470ec9abce4f3637e098d5adf13))
* **realtime:** close a stuck reconnect buffer and stop watch history rollbacks ([2e47021](https://github.com/pentacore/media-manager/commit/2e470219ca39fbefafec5144366979f94d79c2c4))

### Features

* **types:** generate Echo payload types with Typefinder broadcasting ([3c4b40a](https://github.com/pentacore/media-manager/commit/3c4b40a7a123c892cdaabfd11ebc03d019c60f2a)), closes [pentacore/Laravel-Typefinder#251](https://github.com/pentacore/Laravel-Typefinder/issues/251)

## [1.65.2](https://github.com/pentacore/media-manager/compare/v1.65.1...v1.65.2) (2026-12-02)

## [1.65.1](https://github.com/pentacore/media-manager/compare/v1.65.0...v1.65.1) (2026-12-02)

### Bug Fixes

* **tests:** match Playwright 1.65 servers in the orphan reaper ([e18004c](https://github.com/pentacore/media-manager/commit/e18004c4897fa0b8d2c9d5d2f682183af85af7fa))

# [1.65.0](https://github.com/pentacore/media-manager/compare/v1.64.0...v1.65.0) (2026-12-02)

### Bug Fixes

* **realtime:** final review fixes for live props minors ([37649c3](https://github.com/pentacore/media-manager/commit/37649c36fb5ac38694a3475af59a7633d1d14520))
* **realtime:** keep rows that arrive while a reconnect reload is in flight ([35eb9ee](https://github.com/pentacore/media-manager/commit/35eb9ee41d5b390cd54272c7de5e7f8deaed09af))
* **realtime:** keep the reconnect buffer across overlapping reloads ([6107a70](https://github.com/pentacore/media-manager/commit/6107a70a3d86f1d05f18fe9e58120956ae7f4ce4))
* **series:** keep deferred episodes through the deep-link cleanup ([c51083e](https://github.com/pentacore/media-manager/commit/c51083eb41ee67dfede4cdbf5fa2d18a34166b67))

### Features

* **emby:** now playing sessions as a live prop ([e88f7b3](https://github.com/pentacore/media-manager/commit/e88f7b33b1a4efc6bb1e2ee95608fadc858c5e24))
* **realtime:** show a notice when a paused list missed a reconnect ([a6eb7d0](https://github.com/pentacore/media-manager/commit/a6eb7d04fcb55cc85988d23d7c162066d75370c9))

### Performance Improvements

* **admin:** skip eager props on live reloads ([6971316](https://github.com/pentacore/media-manager/commit/697131655e9b45d07acaa717f931824226867a6f))

# [1.64.0](https://github.com/pentacore/media-manager/compare/v1.63.2...v1.64.0) (2026-11-29)

### Bug Fixes

* **a11y:** name the unnamed segmented-control groups ([de414c4](https://github.com/pentacore/media-manager/commit/de414c421cd81cade95798a4fa778d841d7e06a9))
* **ai-usage:** agreement panel minors ([bb31156](https://github.com/pentacore/media-manager/commit/bb31156e8f6d96857f697c23d77b49cb58c102a1))
* **ai-usage:** draw a stub for a 0 % classification gate band with resolved events ([3b1f4ca](https://github.com/pentacore/media-manager/commit/3b1f4ca0f3031e86c6367491ccc16b1efc2452e1))
* **ai:** bound the whole decision run, safer benchmark sweeps and AI routing minors ([c4f819e](https://github.com/pentacore/media-manager/commit/c4f819e99c908114611dd7f0a3718e06fe5fe95a))
* **ai:** don't count stopped zero-token calls as rate-limit requests ([488805a](https://github.com/pentacore/media-manager/commit/488805a68bf1d5302372adcc84d62c847e94ca6c))
* **ai:** gate chat ToolSearch on the primary provider only ([bf6d010](https://github.com/pentacore/media-manager/commit/bf6d010b5df2c34474db2c21b4c535f8fcf84858))
* **ai:** limit QueryActivityTool to the chat user's own rows without manage-library ([d6c1f85](https://github.com/pentacore/media-manager/commit/d6c1f859212ff43edc37c33ff86aad3ed9603a97))
* **ai:** name only the in-scope read tools in a scoped DecisionAgent prompt ([10f0a34](https://github.com/pentacore/media-manager/commit/10f0a34a683ee001a8cd3d01aabe5a0f1fd9f432))
* **ai:** neutralise fence tags in the decision prompt's webhook payload ([eda3db1](https://github.com/pentacore/media-manager/commit/eda3db1dceb75ee4d27f1d874a9749927e4fe3dd))
* **ai:** overrides page hints, every row error, skip-marker ground truth and phone fit ([5457a3d](https://github.com/pentacore/media-manager/commit/5457a3d951124401f97d6efc05ee7732e4b46a35))
* **ai:** replay an empty stopped or failed turn as a placeholder reply ([d6e7bb6](https://github.com/pentacore/media-manager/commit/d6e7bb6a45e3d685b2199b8ab3e30083baa61ec0))
* **ai:** report a throwing usage or failure write instead of replacing the call's outcome ([a2e0824](https://github.com/pentacore/media-manager/commit/a2e08242c9b8989445343ebddf6769aadb1f127c))
* **ai:** rewrite stops saved as failures before 2026-11-03 as stopped ([910556d](https://github.com/pentacore/media-manager/commit/910556d5abccbacbf6a8dacfb3b42d013f5fd4e0))
* **ai:** say only the tier filter leaves the AI Usage totals alone ([3229ff1](https://github.com/pentacore/media-manager/commit/3229ff1f12db4328217d235201d8ce360d59999f))
* **bazarr:** read history times in the timezone Bazarr reports ([07fd998](https://github.com/pentacore/media-manager/commit/07fd99835933062c10da4dfb22647c806c4086f0))
* **benchmarks:** block a blank event type, announce the decision prompt preview and store parsed payloads compact ([3d9b701](https://github.com/pentacore/media-manager/commit/3d9b701d7e517f3cfb4f40cf57d32f8971b143b9))
* **benchmarks:** chat case attachment cap, draft scoping, storage and preview ([973dc01](https://github.com/pentacore/media-manager/commit/973dc018cbef8721706ff2ee97057efe2bd1b8e2))
* **benchmarks:** close the scheduled benchmark review minors ([02af0ab](https://github.com/pentacore/media-manager/commit/02af0ab65320abd4572655175a748160912b08ca))
* **benchmarks:** draft old single-download stuck-import calls in today's form ([927524e](https://github.com/pentacore/media-manager/commit/927524e332d80315ba887198b4d2e4a3e9f83c86))
* **benchmarks:** ignore the judge when no compared case is judged and index the second-opinion lookup ([941420b](https://github.com/pentacore/media-manager/commit/941420b76de9230e172d68eb4acc004c8224cdb0))
* **benchmarks:** list the case attachment route in the phone gate and describe the attachments setting ([d0ee1d6](https://github.com/pentacore/media-manager/commit/d0ee1d69bb781d72fd94ce11eb6330be04667f94))
* **benchmarks:** migrate single download_id stuck-import fixtures to download_ids ([59dcc95](https://github.com/pentacore/media-manager/commit/59dcc951c4c16537ed23998f933424bfdfbce742))
* **benchmarks:** restore the BenchmarkRunStatus import the main merge needs ([540cf9c](https://github.com/pentacore/media-manager/commit/540cf9c93a8d2e64886cccbb9ec7a320cfb8a3d1))
* **benchmarks:** run pure tools such as OfferChoicesTool for real in replay ([b3ba67f](https://github.com/pentacore/media-manager/commit/b3ba67f0fb726e8ade93aec6a4f8d657ecc10e20))
* **benchmarks:** show the neutral judge's scores in the comparison drawer ([ec9f1cc](https://github.com/pentacore/media-manager/commit/ec9f1cceddca70ae97d9a2d9b1c8dfc540fb2035))
* **chat:** refetch tool-group availability on each panel mount and template pin ([9a9a274](https://github.com/pentacore/media-manager/commit/9a9a27445f9b77d26ffdab54feef9ff3ddf8d725))
* **chat:** show a partial batch chunk's true statuses before the next chunk ([51f359c](https://github.com/pentacore/media-manager/commit/51f359c93a423c5a7627f47b0e9545d67f398987))
* finish the glossary renames ([3fde571](https://github.com/pentacore/media-manager/commit/3fde5710f0c461f50c5e50c007c04bac99cc4b34))
* **library:** store *arr "added" and Emby last-played instants on the app timezone clock ([71abfff](https://github.com/pentacore/media-manager/commit/71abffff5845ef616f0cf586611545b0b699f0fa))
* **notifications:** stricter web push host check ([9e9055f](https://github.com/pentacore/media-manager/commit/9e9055f67e68910737cbb222113b8583bf9aa156))
* **notifications:** unique web push tags and a sender that survives bad devices ([eafad56](https://github.com/pentacore/media-manager/commit/eafad5696189324d43eee4493608b19c60c486d9))
* **pricing:** bound price verifier page fetches and step timeouts by the refresh time box ([1964702](https://github.com/pentacore/media-manager/commit/196470240b818e924a345eeed5eaed5fed3161ba))
* **push:** validate push keys, cap devices and report undelivered test pushes ([2f8fb90](https://github.com/pentacore/media-manager/commit/2f8fb900befde3e198ed5eceb7d2614e09988474))
* **pwa:** keep page state on enable, request permission first, renotify, badge and hint ([43e9d1f](https://github.com/pentacore/media-manager/commit/43e9d1f877b2bb58e2f8e2b10bb636352a376019))
* **pwa:** same-origin notification clicks and surfaced enable errors ([21c7b59](https://github.com/pentacore/media-manager/commit/21c7b59d1f96b5796be0f226eaba67df40b2d8ca))
* **realtime:** final review fixes for live props ([f44fcdb](https://github.com/pentacore/media-manager/commit/f44fcdb3608fec375abe03b997cfac712986e1ba))
* **realtime:** ignore a stale reconnect reload after a refresh click ([1a6bc32](https://github.com/pentacore/media-manager/commit/1a6bc320cd1f5047c9c746519de49332d4e0f0f7))
* **release:** give the PAT only to the semantic-release step ([945e6c3](https://github.com/pentacore/media-manager/commit/945e6c317d65f74453e55a3a234bb377bdadb83b))
* **release:** push the release commit with the admin PAT ([4f87fc9](https://github.com/pentacore/media-manager/commit/4f87fc9363636881e12a5869b3ece9bef4db5d96))
* **sabnzbd:** accept UUID nzo_ids so queue jobs can be deleted again ([695c40b](https://github.com/pentacore/media-manager/commit/695c40b9a2d6baeec2e4435614daab491a2f6168))
* **servers:** isolate bad rows in the monitoring sweeps and roll up on the app-timezone clock ([0ac1e22](https://github.com/pentacore/media-manager/commit/0ac1e22efcb95a72eebe8d95ff4659f1a4b52689))
* **servers:** start chart buckets longer than an hour on local wall-clock boundaries ([4ca6d57](https://github.com/pentacore/media-manager/commit/4ca6d571b6880f1c97a1bc58a5acdb5d066cb677))
* **servers:** store sample times as instants so the DST fall-back hour keeps both hours ([7920940](https://github.com/pentacore/media-manager/commit/79209403aa656b9de420e096b8f4f84e39a07407))
* **settings:** restrict web push endpoints to allowed push services ([b4d8570](https://github.com/pentacore/media-manager/commit/b4d8570a750a9e1a77463b46391ce6b89d49d9cf))
* **statistics:** read event timestamps on the app-timezone clock in the heatmap and rollups ([7906657](https://github.com/pentacore/media-manager/commit/79066576ca890828fa7cad75c1eadd11fe10c959))
* **subtitles:** sweep expired audit batches a chunk at a time ([41e9b71](https://github.com/pentacore/media-manager/commit/41e9b71d6240b6401ed7af96db8ca34fbdbeb94d))
* **types:** restore the Typefinder output a local build regenerated against an empty database ([fd8ae96](https://github.com/pentacore/media-manager/commit/fd8ae962dc0d89198eaabd8135347f3efed6b675))
* **ui:** apply the Media Replacement guidance caps from xl only ([bc3527f](https://github.com/pentacore/media-manager/commit/bc3527fc44bd836d52b4c891c6bb9b5f44ec6283))
* **ui:** cap the Media Replacement guidance blocks and the second-opinion overrides, check the caps at 1279 px ([633816d](https://github.com/pentacore/media-manager/commit/633816d3387ef33a9d6b10e6206c5af4d945bceb))
* **ui:** close the extra gap above the benchmark case fixtures and keep the inputs section natural height on wide screens ([65f26aa](https://github.com/pentacore/media-manager/commit/65f26aa8348502da31f0004398550dbb4ffeab00))
* **ui:** keep the new benchmark run page at its own cap ([14354d7](https://github.com/pentacore/media-manager/commit/14354d7e088365c2f9e854311a5a8e3df3b54f51))
* **ui:** keep the settings section capped unless a page opts in to the wide width ([bd4eb4c](https://github.com/pentacore/media-manager/commit/bd4eb4c08036a7efe2107d180001618d44697d5a))
* **ui:** keep the side-by-side editors' blocks at natural height and make the template preview keyboard-scrollable ([f8ca362](https://github.com/pentacore/media-manager/commit/f8ca3627b7b31cbeadbcfe00bed1798cd4f18a0d))
* **ui:** span the benchmark case fixtures across both columns on wide screens ([87cd46a](https://github.com/pentacore/media-manager/commit/87cd46ac9f11251c90bc18c53ac50237fa381e41))
* **ui:** stack the benchmark case basics above Scoring so the columns end level ([69f7263](https://github.com/pentacore/media-manager/commit/69f7263b13dc356cccc188a99d9829f93827f99a))
* **ui:** strengthen template preview layout tests and stack the message above its ledger from xl ([d744efb](https://github.com/pentacore/media-manager/commit/d744efb828c01118746e046456a6e93efc94bc79))
* **ui:** type the shared user from SharedUserResource and read avatar_url ([a6d4a77](https://github.com/pentacore/media-manager/commit/a6d4a77d16d46030b00be441b3a5e385e7581d61))
* use the glossary's words in UI copy, README and rules ([44770be](https://github.com/pentacore/media-manager/commit/44770be25f6e587f15d9e36c2b7e21c903f4775a))
* write Approval rules in sentence case in the sidebar and breadcrumb ([2703b5c](https://github.com/pentacore/media-manager/commit/2703b5c656d9ca7ab5b2a89ec07119327b17f036))

### Features

* **admin:** live props for servers and replacement attempts ([29814e9](https://github.com/pentacore/media-manager/commit/29814e973b403901460cdf49f3b99681570e94cb))
* **ai:** log errors providers send inside the stream ([75565af](https://github.com/pentacore/media-manager/commit/75565af5e426d9803f13f61b3a4343a338fc8db2))
* **ai:** store the error code and failed step of failed runs ([8042e4c](https://github.com/pentacore/media-manager/commit/8042e4cd785f99118281811006ad40ffea16a685))
* **benchmarks:** preview drafted and newly picked attachments in the case form ([0426324](https://github.com/pentacore/media-manager/commit/0426324b95cbf7404a2d2e54dffab12986041cfc))
* **broadcasting:** scoped live channels and a stored-notification event ([9a2dbde](https://github.com/pentacore/media-manager/commit/9a2dbde2fefa8b2865e0df9f4494a9451f7ead8c))
* **library:** live props for the library and Seerr pages ([a61312f](https://github.com/pentacore/media-manager/commit/a61312f28961abe4a8ec2f92ab88d659c55863fd))
* **notifications:** refresh the inbox page on every stored notification ([c8617d2](https://github.com/pentacore/media-manager/commit/c8617d26df50d2d9aa6293d7b785969f198d7f4a))
* **notifications:** web push channel ([f6518ce](https://github.com/pentacore/media-manager/commit/f6518ce751203dd69cb347fae2c2265298e89ea8))
* **notifications:** web push subscriptions and VAPID config ([da457f0](https://github.com/pentacore/media-manager/commit/da457f012fe363bb2c7bf335f04a6217e195d310))
* **pwa:** service worker, device card and manifest ([a9ad54b](https://github.com/pentacore/media-manager/commit/a9ad54b8da8ff5fffb3cc834c48778ceb0c160b3))
* **realtime:** catch up after a reconnect on patch-in-place pages ([d224f70](https://github.com/pentacore/media-manager/commit/d224f70b688cca41722ad42d704fa7ca834d0d68))
* **realtime:** route Inertia live props through channel leases ([d53b0da](https://github.com/pentacore/media-manager/commit/d53b0da42b404c53b9023fc810c667ccbb7a9e3c))
* **settings:** web push device endpoints ([117bca0](https://github.com/pentacore/media-manager/commit/117bca01172267f058c395aa57d9bcf80b883014))
* **ui:** lay settings fields out across wide screens, starting with AI Settings ([f53e8e3](https://github.com/pentacore/media-manager/commit/f53e8e3b5d9565f5ce2299c4f2b7d250a4041cb3))
* **ui:** lay the connection, benchmark and AI Models forms out across wide screens ([f79cdc5](https://github.com/pentacore/media-manager/commit/f79cdc5cd5c9ebca0391eaa19d75a783d32f61ef))
* **ui:** lay the other settings pages out across wide screens ([36bf04c](https://github.com/pentacore/media-manager/commit/36bf04cb5a60a2de8e91ffcf663dbdd0300722bc))
* **ui:** put benchmark case scoring beside the inputs on wide screens ([36c4f29](https://github.com/pentacore/media-manager/commit/36c4f29d8fec351b0977cfa75975410ce4cba924))
* **ui:** show the template preview beside the editor on wide screens ([8d9d9d1](https://github.com/pentacore/media-manager/commit/8d9d9d1d6ddef6756f19e00e5d7f11ab3c05a383))
* **ui:** stop the connection forms at two columns and pin the settings save row and dividers ([7270a92](https://github.com/pentacore/media-manager/commit/7270a924b4bc082411524dfcd0ce40765b506431))

## [1.63.2](https://github.com/pentacore/media-manager/compare/v1.63.1...v1.63.2) (2026-11-24)

### Bug Fixes

* **a11y:** name the template picker, its search boxes and the time window strip ([84ee7bf](https://github.com/pentacore/media-manager/commit/84ee7bf0742afeb8f916f418b808ab6e7512a40c))
* **ai:** group OpenAI tool search's deferred tools in a namespace ([cedf4b1](https://github.com/pentacore/media-manager/commit/cedf4b1166218cd3e82417f9c3cd9e5e4c9e40fc)), closes [laravel/ai#1259](https://github.com/laravel/ai/issues/1259) [laravel/ai#1255](https://github.com/laravel/ai/issues/1255)
* **ai:** let a human review override the cascade LLM's second-opinion outcome ([508740f](https://github.com/pentacore/media-manager/commit/508740fe04ded06cbc48554e28bfd19eb046991b))
* **chat-templates:** ignore stale list refreshes, double picks and raw network errors ([ae10188](https://github.com/pentacore/media-manager/commit/ae101885d9dd421ef65372c084a6d652939c4972))
* **chat-templates:** post a saved message's body instead of a ?body= query ([77f9a64](https://github.com/pentacore/media-manager/commit/77f9a64b2f1cecf022e9e6d3be18d0b9daa01508))

## [1.63.1](https://github.com/pentacore/media-manager/compare/v1.63.0...v1.63.1) (2026-11-24)

### Bug Fixes

* **ui:** keep the add form's root folder and the Subtitles connection mappings inside their cards on desktop ([859d741](https://github.com/pentacore/media-manager/commit/859d741165b9e7873ca77cf77fb3b045c34250ad))

# [1.63.0](https://github.com/pentacore/media-manager/compare/v1.62.3...v1.63.0) (2026-11-24)

### Features

* **branding:** replace the Laravel logo with the MediaManager mark ([4bc1bc1](https://github.com/pentacore/media-manager/commit/4bc1bc1bce517aa9105ca1c050f5c8b1ff4be779))
* **home:** redirect / to the dashboard or login instead of the Laravel starter page ([262870b](https://github.com/pentacore/media-manager/commit/262870ba83c583568811bdb7d9ac1cfbaffc1b53))

## [1.62.3](https://github.com/pentacore/media-manager/compare/v1.62.2...v1.62.3) (2026-11-23)

## [1.62.2](https://github.com/pentacore/media-manager/compare/v1.62.1...v1.62.2) (2026-11-23)

### Bug Fixes

* **ai:** align the gate calibration counts and share the decision pill variant ([73fbff4](https://github.com/pentacore/media-manager/commit/73fbff48d2058d2d1cfa17b0aff048189ae1d7d0))
* **ai:** lock pricing rows in id order during the feed write ([234bc78](https://github.com/pentacore/media-manager/commit/234bc78add9392399c840fbb35c0d7295f03ce76))
* **bazarr:** name history actions and format their time ([b119004](https://github.com/pentacore/media-manager/commit/b119004c5a5faf0f409ac45395c35ce0822d5d82))
* **bulk:** publish the tallest open bulk bar's height, and hit-test the dialog reach check ([be307a7](https://github.com/pentacore/media-manager/commit/be307a738a66f0897cd3f33d4e8cb916ad0ca66f))
* **chat:** keep each choice card's pick on its own card ([500f96a](https://github.com/pentacore/media-manager/commit/500f96a9401a58f9aa7ab0422363e886a8843f43))
* **emby:** fail item and session reads that answer with something other than JSON data ([767db78](https://github.com/pentacore/media-manager/commit/767db78e81161deced92c27ed379e7d2759e9ea3))
* **emby:** never read a non-JSON 200 as success on played-state writes or the user list ([a1aab4d](https://github.com/pentacore/media-manager/commit/a1aab4dda57f7da22630f9dedccea603ee3f1ea6))
* **layout:** keep the content box shrinkable after the clip change ([58df07b](https://github.com/pentacore/media-manager/commit/58df07be3ac42c91fbd39bd869b51011f34e31bb))
* **layout:** let bulk bars stick to the window bottom on desktop ([a308d4c](https://github.com/pentacore/media-manager/commit/a308d4c5ba68f4f5e059337ecf29e28ea8dc25ce))
* **library:** word an unconfirmed arr write as not confirmed, not as a failure ([e7b383a](https://github.com/pentacore/media-manager/commit/e7b383a7273e95cf739a2521ba214884778a8e4c))
* **prowlarr:** require JSON data from an indexer test before reporting a pass ([20e7361](https://github.com/pentacore/media-manager/commit/20e73610949a0dc33b512e3e7e4934d4287fa948))
* **ui:** end a cut select value in an ellipsis and drop the small poster word ([0831704](https://github.com/pentacore/media-manager/commit/083170467a96b2de9dfa9d518d38989467aa0868))

## [1.62.1](https://github.com/pentacore/media-manager/compare/v1.62.0...v1.62.1) (2026-11-23)

### Bug Fixes

* **ci:** keep CI builds from regenerating the committed Typefinder types ([352df98](https://github.com/pentacore/media-manager/commit/352df98fadb3f8620bcc08240f64ec8260731cfe))

# [1.62.0](https://github.com/pentacore/media-manager/compare/v1.61.2...v1.62.0) (2026-11-23)


### Features

* **connections:** edit subtitle repair search slots on Sonarr connections ([edce11e](https://github.com/pentacore/media-manager/commit/edce11e06b8d4ec4759c293130c79ba16d2b8f1e))
* **connections:** per-connection subtitle audit search slots ([c744fcc](https://github.com/pentacore/media-manager/commit/c744fccf41c8e49366e01f72e5b3852299b475cc))
* **settings:** edit subtitle repair limits on the media replacement page ([a04f37e](https://github.com/pentacore/media-manager/commit/a04f37eac118648f2faaf10d274d5b6051023bbd))
* **settings:** make subtitle audit tunables admin settings ([2c5c852](https://github.com/pentacore/media-manager/commit/2c5c852f2575b8cd1fd07e1973d395f8bf983b0e))

## [1.61.2](https://github.com/pentacore/media-manager/compare/v1.61.1...v1.61.2) (2026-11-22)


### Bug Fixes

* **a11y:** name switches outside settings rows by their row, column or heading ([a0ac5d0](https://github.com/pentacore/media-manager/commit/a0ac5d0f0151516a7cb7bf8fe566e006d5d14056))
* **a11y:** name the chat model picker's selects Model and Reasoning ([9e548e0](https://github.com/pentacore/media-manager/commit/9e548e0149cd44ab36263043e51a329299f4a6bd))

## [1.61.1](https://github.com/pentacore/media-manager/compare/v1.61.0...v1.61.1) (2026-11-22)


### Bug Fixes

* **a11y:** describe each settings control with its row hint ([cf161aa](https://github.com/pentacore/media-manager/commit/cf161aa027d1a0dbb59e58a4da26e2eccfc101c1))
* **a11y:** give collapsible triggers a real aria-controls id ([f157fb9](https://github.com/pentacore/media-manager/commit/f157fb908be6ae1eb3c1877a5b6abec0ec09cc52))
* **a11y:** hide the select name spans from browse mode ([24e294f](https://github.com/pentacore/media-manager/commit/24e294fe167516b463626ff2575d8d79ed28cce1))
* **a11y:** keep select values in their names and cover the add-override selects ([98087c3](https://github.com/pentacore/media-manager/commit/98087c394519c360271b300c6e007d949622f833))
* **a11y:** keep the scroll position when a connection delete reloads the list ([2159352](https://github.com/pentacore/media-manager/commit/21593525db1d154929a40686cb70c9f0421233b6))
* **a11y:** link admin settings labels to their controls ([1a89323](https://github.com/pentacore/media-manager/commit/1a89323d954ebe88086c92cffe7e076512cbb104))
* **a11y:** link settings labels to their controls and announce toggles as switches ([5698632](https://github.com/pentacore/media-manager/commit/5698632c7680f475769f39fe3b78f7f7f7fb0990))
* **a11y:** name each add-override select after its task ([4e57163](https://github.com/pentacore/media-manager/commit/4e57163b069b7e58d4808cfa5f160f09b40ae168))
* **a11y:** name multi-control settings rows without a label for, and drop a sleep from the toggle test ([7ba62e6](https://github.com/pentacore/media-manager/commit/7ba62e6bc27bc35f71a6eea723e3d559270fc3d0))
* **a11y:** name settings checkboxes by their row label and describe them by their own text ([5b31c76](https://github.com/pentacore/media-manager/commit/5b31c767678971d676616738cb4e5ca2361ecfd0))
* **a11y:** return focus to a row's menu after its confirm closes ([2f43b2e](https://github.com/pentacore/media-manager/commit/2f43b2e9d191303ab818f6680a6d02371dafbda2))
* **a11y:** return focus to the phone menu after its confirms close ([1c9dbd6](https://github.com/pentacore/media-manager/commit/1c9dbd63edc92c363e40c25d4cd55b3e2d85a6a3))

# [1.61.0](https://github.com/pentacore/media-manager/compare/v1.60.0...v1.61.0) (2026-11-22)


### Bug Fixes

* **ai:** stop the SDK's duplicate conversation title request ([a41913e](https://github.com/pentacore/media-manager/commit/a41913ecb55f791ef29bdf176096c8efda304b64))


### Features

* **ai:** validate tool arguments against their schema ([43bc9b9](https://github.com/pentacore/media-manager/commit/43bc9b92103960e04be4ae2b74c516814c95e8c7))

# [1.60.0](https://github.com/pentacore/media-manager/compare/v1.59.0...v1.60.0) (2026-11-22)


### Bug Fixes

* **ai:** record a sub-agent Stop from ToolFailed on laravel/ai 1.4 ([89d3398](https://github.com/pentacore/media-manager/commit/89d3398286c896f86b017e5f3fd3a3211f957255)), closes [laravel/ai#1191](https://github.com/laravel/ai/issues/1191)
* **mobile:** 40 px notification matrix cells and the remaining member and guest pages ([a4d9a7f](https://github.com/pentacore/media-manager/commit/a4d9a7f0d95285f9fd0e9c8f77b573e8ce9e6ef3))
* **mobile:** break long service names in activity-log rows and wrap the row below lg ([f8d5ea0](https://github.com/pentacore/media-manager/commit/f8d5ea05383cfe109d60c46c743f3cfe26c42948))
* **mobile:** cover the Sonarr connection form, webhook decisions and Whisparr outage states on phones ([70401dc](https://github.com/pentacore/media-manager/commit/70401dc00419f838478300a59b8cbca3fc6869fa))
* **mobile:** fit or scroll every dialog on a landscape phone ([b016ca4](https://github.com/pentacore/media-manager/commit/b016ca4335d08a5107c0f26cb39c25c864d4f704))
* **mobile:** fit the add forms and gate the guest auth pages on phones ([afde24f](https://github.com/pentacore/media-manager/commit/afde24f415109296649ce1385fe3636007f30a84))
* **mobile:** fold the routed gate and layout follow-ups into the phone gate ([5c68fa6](https://github.com/pentacore/media-manager/commit/5c68fa682eb345f7bb3eacecb0d4280223aa1fd7))
* **mobile:** keep row dividers and hover tint under the sticky admin column ([b2710ae](https://github.com/pentacore/media-manager/commit/b2710ae30b124a69825955d9b96623c2e75726e2))
* **mobile:** keep the library bar's over-limit note on its first phone row ([cf679c0](https://github.com/pentacore/media-manager/commit/cf679c00b5306291a40cacc36f43701ddcedcd79))
* **mobile:** keep the library bulk bar to three rows on phones ([e71f9d7](https://github.com/pentacore/media-manager/commit/e71f9d754bc469f434d02a9e888360083b263244))
* **mobile:** make the AI admin pages reachable with 40 px targets on phones ([26e0fa5](https://github.com/pentacore/media-manager/commit/26e0fa531094657e7c23d32352e40c9aa417a9a9))
* **mobile:** make the operations admin pages reachable with 40 px targets on phones ([64a8858](https://github.com/pentacore/media-manager/commit/64a88584ac160bda3a432466a431185c2f8a8559))
* **mobile:** pin the library bulk bars to the bottom of phone screens ([011af23](https://github.com/pentacore/media-manager/commit/011af23904e401e54fcfefd5b23c20b0e0ff06da))
* **mobile:** re-check the Subtitles and Anime pages with data and fix what they clip ([d95615e](https://github.com/pentacore/media-manager/commit/d95615e9eaa2779047a779d657206a8d256f08ea))
* **mobile:** scope the webhook actions scroller and Wanted title line to phones ([1c2fa1f](https://github.com/pentacore/media-manager/commit/1c2fa1f9d643ff31b77dbe16a8b44b91612b5c89))
* **mobile:** show one clamped line in the AI conversation title and gate the Security page ([6df74df](https://github.com/pentacore/media-manager/commit/6df74dfe2b77e0e7d92b1bd461b05f4d7576a89b))
* **mobile:** wrap activity-log rows on phones and hold statistics grids to their column ([288fdc4](https://github.com/pentacore/media-manager/commit/288fdc46921370b60e92a320dc63482d34a15da6))
* **mobile:** wrap Subtitles titles at spaces and fit the Subtitles admin on touch ([1ad1198](https://github.com/pentacore/media-manager/commit/1ad11988fbe08b9ba7ff29f8f42e497256083d88))
* **mobile:** wrap the benchmark run actions and size the decision event fields on phones ([28fd5d8](https://github.com/pentacore/media-manager/commit/28fd5d83944510cb510f517cc88fe718ff6280e9))
* **requests:** wrap a pending card's actions so they stay inside the card on desktop ([5113561](https://github.com/pentacore/media-manager/commit/5113561688150da1cf5d1d7f65cd761880f31113))
* **series:** drop a dismissed replace link's params again after a lost race ([88dec29](https://github.com/pentacore/media-manager/commit/88dec299ba7998f4b90cbec3886aea911e2721a4))
* **series:** keep a dismissed replace link closed when an async response restores it ([44a747b](https://github.com/pentacore/media-manager/commit/44a747b994945f473f1b963e92ce5287d10f9d5e))
* **types:** mark whenLoaded resource keys optional ([eab2b7c](https://github.com/pentacore/media-manager/commit/eab2b7cc85a342f69605f1e88b69fd6aa4c58a44))


### Features

* **mobile:** keep admin tables' name column on screen while they scroll ([8981152](https://github.com/pentacore/media-manager/commit/8981152bd0b6bffa5915045567bd13cb91a6a1f9))

# [1.59.0](https://github.com/pentacore/media-manager/compare/v1.58.3...v1.59.0) (2026-11-03)


### Bug Fixes

* **ai:** record a stopped sub-agent call as stopped and keep stopped turns out of routing outcomes ([006032f](https://github.com/pentacore/media-manager/commit/006032fce0cea5de6d375a4112697743e18167e4))


### Features

* **ai-usage:** record failed classification, embedding and rerank calls ([4f1d5a6](https://github.com/pentacore/media-manager/commit/4f1d5a64f0f228076ab46f4dbbcd3bc724796caf))
* **ai-usage:** record sub-agent runs and tool calls a user stop ended as stopped ([05ee1d6](https://github.com/pentacore/media-manager/commit/05ee1d6b3c84886842f77aeaf7ab08700b869f30))
* **ai:** end a stopped chat reply gracefully and record it as stopped ([d212594](https://github.com/pentacore/media-manager/commit/d212594fb4238ca92817f5fd687c9bbb4fa4fa1e))
* **ai:** show stopped replies and runs as stopped in the chat, transcript and AI Usage ([a9b1968](https://github.com/pentacore/media-manager/commit/a9b1968c66d4ada1006279f0ebbfd3430af38e9f))

## [1.58.3](https://github.com/pentacore/media-manager/compare/v1.58.2...v1.58.3) (2026-11-03)

## [1.58.2](https://github.com/pentacore/media-manager/compare/v1.58.1...v1.58.2) (2026-11-02)


### Bug Fixes

* **deps:** bump symfony/mime for CVE-2026-45070 and steady two flaky tests ([e65a8a3](https://github.com/pentacore/media-manager/commit/e65a8a328ac052ed74ec1d906d18b1ed68db7abd))

## [1.58.1](https://github.com/pentacore/media-manager/compare/v1.58.0...v1.58.1) (2026-10-26)


### Bug Fixes

* **tests:** reap orphaned Playwright servers and zombie Chrome processes ([5ade0d7](https://github.com/pentacore/media-manager/commit/5ade0d7d80c5dbe852b0a029e6ff5b5e1ce2242b))

# [1.58.0](https://github.com/pentacore/media-manager/compare/v1.57.0...v1.58.0) (2026-10-26)


### Bug Fixes

* **ai-usage:** count automatic runs and tint false alarms as a warning ([604f01a](https://github.com/pentacore/media-manager/commit/604f01a8a11e246abd24ddb3ffdf09dac61ab2e8))
* **ai-usage:** drop the phantom agreed field from breakdown rows ([f5bc2f8](https://github.com/pentacore/media-manager/commit/f5bc2f8edd8cef98841925c56a8356fc3e62fd57))
* **ai-usage:** leave deleted-reviewer rows unattributed ([6ff46e0](https://github.com/pentacore/media-manager/commit/6ff46e0fd054e5f6a25af3305c1b34a600cef75a))
* **ai-usage:** show agreement breakdowns as tabs with readable labels ([6e4fca7](https://github.com/pentacore/media-manager/commit/6e4fca79783f51e0ebb6fa80e036da0389baf5c7))


### Features

* **ai-usage:** add the second opinion agreement panel ([37fdae0](https://github.com/pentacore/media-manager/commit/37fdae0b3d9d8f68b23264a8bf558885e653b303))
* **ai-usage:** break agreement down by event, action and verifier ([bfd8fcd](https://github.com/pentacore/media-manager/commit/bfd8fcdeed144970aca536cecc288ce5d0aa07f3))
* **ai-usage:** defer the second-opinion agreement in its own group ([5d65228](https://github.com/pentacore/media-manager/commit/5d6522895f447d51285389527de9054104c513c0))
* **ai-usage:** report second-opinion agreement with reviewers ([0c4e2c1](https://github.com/pentacore/media-manager/commit/0c4e2c165a59654d8218b15d713a40322d249b83))


### Performance Improvements

* **docker:** cut production container memory ([d45ba76](https://github.com/pentacore/media-manager/commit/d45ba76dbdc19ca22c6c5f7a695c98df8a8796f3))

# [1.57.0](https://github.com/pentacore/media-manager/compare/v1.56.0...v1.57.0) (2026-10-26)


### Bug Fixes

* **actions:** end the phone page clear of the bulk bar and keep off-page deep links live ([8da9949](https://github.com/pentacore/media-manager/commit/8da9949c30765459a972c331de8d6edf332ece47))
* **actions:** keep the closing phone sheet on its own action, return focus to the card in view, and drop a used deep link ([3c9e04a](https://github.com/pentacore/media-manager/commit/3c9e04a71216e3248e42330a5fc9876b38bdf67b))
* **actions:** safe sheet focus, off-page deep links and menu dialog focus on phones ([5e257b1](https://github.com/pentacore/media-manager/commit/5e257b1b064c4e58000168ac0c2e2b08655c4712))
* **ai:** give the per-turn tools toggle a 40 px touch target ([198db85](https://github.com/pentacore/media-manager/commit/198db85453795bc415fc05a117b4f448f7617abd))
* **ai:** keep the phone chat sheet's close X, focus and entries in step with the sheet ([57a389f](https://github.com/pentacore/media-manager/commit/57a389f39a788c7d770ab9265caf46b518f0bc17))
* **calendar:** keep the phone day popover within the screen height and wrap agenda titles ([fe2aacb](https://github.com/pentacore/media-manager/commit/fe2aacb7bad27adf78421b98d060a24dac44bc40))
* **chat:** show true batch statuses after a partial review ([7e4448e](https://github.com/pentacore/media-manager/commit/7e4448ee87007d63c3312320049a49dfadccf3ca))
* **downloads:** wrap grab queue card titles between words and pin the phone card gates ([d03cf27](https://github.com/pentacore/media-manager/commit/d03cf2769b29e8fbdcdfe9319775549a200e0898))
* **library:** return focus to the header menu after a phone delete dialog closes and pin the toolbar review gaps ([0ff5611](https://github.com/pentacore/media-manager/commit/0ff5611250b5f907284ecfa54ab13c15b16d99bb))
* **subtitles:** drop deep-link params on close and quiet the batch view banner ([ae8753a](https://github.com/pentacore/media-manager/commit/ae8753ab8a1df1d3caf1ed90d6bf330ad5127b0d))
* **subtitles:** guard a search's outcome write against the expiry sweep ([75f2aab](https://github.com/pentacore/media-manager/commit/75f2aab224a9d1c122da9f765c43ad82d9cc69ac))
* **subtitles:** notify an expired batch nobody adopted ([e9a0e33](https://github.com/pentacore/media-manager/commit/e9a0e33d90a9b2589a1c6da4fe8f96d84f50bcf1))
* **subtitles:** sweep expired audit batches and tighten follow-ups ([e4a4802](https://github.com/pentacore/media-manager/commit/e4a4802f06595e8c7bf93eeaef761422cd027179))
* **ui:** give the phone-job pages 40 px touch targets ([b2a6dd8](https://github.com/pentacore/media-manager/commit/b2a6dd8934b57d330c757b176d02830820245ec3))
* **ui:** inherit the dialog body gap, shrink the palette results in landscape, and gutter the phone scroller ([c45e31c](https://github.com/pentacore/media-manager/commit/c45e31c29463de96a05d473604699b538c335a20))
* **ui:** keep the dialog and sheet close button on a phone screen and the palette in landscape ([e4c8c2a](https://github.com/pentacore/media-manager/commit/e4c8c2a4584cb8d9d4dc4bb8d26b30ab3a4a7930))
* **ui:** pin the compact bulk bar to the phone screen bottom and stop the statistics overflow ([fecd7ca](https://github.com/pentacore/media-manager/commit/fecd7caacea954433d57a769259899e189dd356e))
* **ui:** touch gaps, chat sheet consistency and monitoring cards on phones ([3bc2501](https://github.com/pentacore/media-manager/commit/3bc25011cbf8d5112ea4bcfd9f9ed1b396a8ccf2))
* **ui:** wrap long action titles in the phone action sheet and dashboard review queue ([76ac6c0](https://github.com/pentacore/media-manager/commit/76ac6c0cf4688db032a1bd61f3c721fe32a48e0f))


### Features

* **actions:** list the action queue as cards on a phone ([410df01](https://github.com/pentacore/media-manager/commit/410df01f1848e4596b335f8031893767b33d38cd))
* **actions:** open an action in a full-screen sheet on a phone ([bbd5054](https://github.com/pentacore/media-manager/commit/bbd5054ec79515fca4af9fc6094dbc8d1b9331fd))
* **ai:** open the chat as a full-screen sheet on a phone ([ba29764](https://github.com/pentacore/media-manager/commit/ba297648e23178c49854e11a25cc93bd5e6cb9a7))
* **bulk:** give phone bulk selections a compact bottom bar ([ae7ba34](https://github.com/pentacore/media-manager/commit/ae7ba344f44bea4b6e6b51fadc7df0c87ee8bec9))
* **calendar:** show day dots and a full-width day popover on a phone ([15cf2ca](https://github.com/pentacore/media-manager/commit/15cf2cac2a2b2f8ffed3a25d759797ad09ad005c))
* **downloads:** show the SABnzbd and grab queues as cards on a phone ([b158d73](https://github.com/pentacore/media-manager/commit/b158d7387652ae585326ffdb61b4a784f03653ec))
* **library:** move the series and movie toolbars onto PageHeader for phones ([a499c1d](https://github.com/pentacore/media-manager/commit/a499c1dce0ee53334a5ed455d980af7bd28c449f))
* **library:** show interactive search releases as cards on a phone ([8e445b5](https://github.com/pentacore/media-manager/commit/8e445b5b2b38eb8c3dcd4d128c0c6ee09e6035f6))
* **monitoring:** fit health, now playing and watch history to a phone ([82f7a4a](https://github.com/pentacore/media-manager/commit/82f7a4a710780142b9f654b8043cd44a7f1ec8cc))
* **notifications:** deep-link a single action request notification to its request ([8c75f69](https://github.com/pentacore/media-manager/commit/8c75f69ca9f4eebcaefef121d5981fcb14e9fa48))
* **requests:** keep request actions and title cards within reach on a phone ([d2acf8b](https://github.com/pentacore/media-manager/commit/d2acf8b570038c3b9e73d4f9df5f5b5ea641cd5a))

# [1.56.0](https://github.com/pentacore/media-manager/compare/v1.55.0...v1.56.0) (2026-10-26)


### Bug Fixes

* **actions:** live status updates under the batch filter ([86bf655](https://github.com/pentacore/media-manager/commit/86bf6559e9eba8849a64db5176b3178058d1719b))
* **ai-models:** clear stale event override errors on remove ([d8b5a6e](https://github.com/pentacore/media-manager/commit/d8b5a6ede828a189987284761ef7445dd15564a0))
* **chat:** show a searching batch card and approve big batches in chunks ([570f48b](https://github.com/pentacore/media-manager/commit/570f48b56528e0247caf5245e645efc45fec3f3e))
* **second-opinion:** drop an event's Jev threshold when its engine is the LLM ([871ec85](https://github.com/pentacore/media-manager/commit/871ec8518b74142f7153b8197345100ed2c55990))
* **second-opinion:** show when an event's Off skipped the check ([3b4646c](https://github.com/pentacore/media-manager/commit/3b4646cfdf305acd708de3a8629388a204fb285a))
* **series:** inspect the replace dialog when it mounts open ([7da9f11](https://github.com/pentacore/media-manager/commit/7da9f11df68b69114ad357a6e69224457434ab8b))
* **subtitles:** defer the batch notification to commit ([6dc0697](https://github.com/pentacore/media-manager/commit/6dc069738f3d2f7bed6f88d6e57059cd24bb7965))
* **subtitles:** never orphan a subtitle audit batch ([ea950cd](https://github.com/pentacore/media-manager/commit/ea950cdb7817ca434b3b03a1250658a975930e5a))
* **subtitles:** run audit release searches on the maintenance lane ([932f199](https://github.com/pentacore/media-manager/commit/932f199e1813acbf68fc3cc5817948c9e3719bab))
* **subtitles:** scale the search window with the batch size ([9462d0d](https://github.com/pentacore/media-manager/commit/9462d0d73987145576a0418ba287f9afdbf6dba0))
* **subtitles:** skip an audit episode with a replacement in flight ([7ea12cc](https://github.com/pentacore/media-manager/commit/7ea12cc9689663edac7037e04eb328546ead4897))


### Features

* **actions:** filter the action queue to a subtitle audit batch ([badba8d](https://github.com/pentacore/media-manager/commit/badba8db008a354572d904e9f5a81f7fbe94782a))
* **actions:** list a subtitle audit batch's manual picks ([652e9e2](https://github.com/pentacore/media-manager/commit/652e9e2393c6be9f022293252483d7a85d296fa2))
* **ai-models:** edit decision verifier event overrides on the AI Models page ([bcea487](https://github.com/pentacore/media-manager/commit/bcea4875d9ba96c12c74fd20cbac3e05853b1fd5))
* **ai-models:** let the decision verifier take per-event model tiers ([0d3390e](https://github.com/pentacore/media-manager/commit/0d3390ebb62b8f5e39bd829624490d173ee718ae))
* **ai-models:** save decision verifier event overrides ([0db1099](https://github.com/pentacore/media-manager/commit/0db109959fe8dd46586e165ceebb71427c0a0ecb))
* **chat:** audit and repair a series' subtitles from chat ([7190a59](https://github.com/pentacore/media-manager/commit/7190a59c5b96581b814ec90dad99eb7fed834a7a))
* **chat:** show a subtitle audit batch card with one-click approval ([577a1e6](https://github.com/pentacore/media-manager/commit/577a1e60d0dbd7f011c278d59112656343e47fc1))
* **second-opinion:** apply per-event verifier overrides to agent proposals ([99f395e](https://github.com/pentacore/media-manager/commit/99f395e0449a09c5d4fa33419d9468493fad55b8))
* **second-opinion:** edit per-event verifier overrides on the decision agent page ([2c05b7d](https://github.com/pentacore/media-manager/commit/2c05b7d82296bf053755ca75e4c032fdc4a278d6))
* **second-opinion:** save per-event verifier overrides from the decision agent settings ([b40f090](https://github.com/pentacore/media-manager/commit/b40f090c5804bcb08b37a37d0d729bf5e176889f))
* **second-opinion:** show when a per-event rule decided the second opinion ([98a7707](https://github.com/pentacore/media-manager/commit/98a77073417c0779376522d65d330efb006091f2))
* **second-opinion:** store per-event verifier overrides in decision agent settings ([09c6119](https://github.com/pentacore/media-manager/commit/09c61193f4235ac5bc0a55e888b288f4c82bcdd6))
* **series:** open the replace dialog from a link ([fcdf735](https://github.com/pentacore/media-manager/commit/fcdf735593ab5f4f85e322940791d27cbdad8bfb))
* **subtitles:** add subtitle audit batch tables ([b6543d7](https://github.com/pentacore/media-manager/commit/b6543d72db438ba0038eece378dccfcad9126770))
* **subtitles:** audit a whole series for missing subtitles ([1da9495](https://github.com/pentacore/media-manager/commit/1da9495e4f572c33d1181abb4c3ae59a6efc63f0))
* **subtitles:** repair a series' missing subtitles as one batch ([32ab0bd](https://github.com/pentacore/media-manager/commit/32ab0bdc20e838942ab3c88e91c5a433516c484a))
* **subtitles:** settle subtitle audit batches and notify on hand-off ([491d711](https://github.com/pentacore/media-manager/commit/491d7117640c2e2cfeaf6c1019442dbba9a09626))

# [1.55.0](https://github.com/pentacore/media-manager/compare/v1.54.0...v1.55.0) (2026-10-25)


### Bug Fixes

* **benchmarks:** harden verifier case capture drafts ([cd4dbb5](https://github.com/pentacore/media-manager/commit/cd4dbb501cf96311fa61604ac325feeee33c59fc))
* **benchmarks:** keep the verifier prompt preview untrimmed like the saved case ([abe6429](https://github.com/pentacore/media-manager/commit/abe6429ed22b3f5be6a0e3d7812da19824ab0c5d))
* **benchmarks:** only flag self-judged candidates on judge-scored tasks ([85ae517](https://github.com/pentacore/media-manager/commit/85ae517180726dfccaa48817ee67003055463ef2))
* **benchmarks:** show the action type value beside its label in the verifier form ([fe6c2c6](https://github.com/pentacore/media-manager/commit/fe6c2c6ff924e6da263f1f70e99a29f5e2e56472))


### Features

* **actions:** benchmark a second opinion from the action queue ([8c881ba](https://github.com/pentacore/media-manager/commit/8c881ba88876f752c84eee74f6674a9ee69dd3b9))
* **actions:** link second opinions to their verifier invocation ([5627e4a](https://github.com/pentacore/media-manager/commit/5627e4a9188241aa00b79f124c510c8dc1f16904))
* **benchmarks:** add the verifier case form ([7437f84](https://github.com/pentacore/media-manager/commit/7437f8489f9acf805475d885125a56a54b406295))
* **benchmarks:** build structured verifier cases from the production case file ([c41eb3b](https://github.com/pentacore/media-manager/commit/c41eb3b71732e6a9d849fcea46f1b0bc471f0c54))
* **benchmarks:** capture verifier cases from usage rows and action requests ([7484b4c](https://github.com/pentacore/media-manager/commit/7484b4c42920a00a69db20610896322732d5686a))
* **benchmarks:** score decision verifier cases by verdict ([e36e9b8](https://github.com/pentacore/media-manager/commit/e36e9b8b968ad32452484fcfe3dd989d875082f0))
* **benchmarks:** show missed and false-alarm verdicts on runs ([cc46b35](https://github.com/pentacore/media-manager/commit/cc46b353e835fe1ccc5c60146d4ef92b2fdf664b))

# [1.54.0](https://github.com/pentacore/media-manager/compare/v1.53.0...v1.54.0) (2026-10-25)


### Bug Fixes

* **benchmarks:** keep large payloads saveable, quiet the blank-case preview and clear stale event keys ([37acc42](https://github.com/pentacore/media-manager/commit/37acc42c76704f8a1d6a228118649e9d8d6c24f8))
* **benchmarks:** recover an empty payload from a trimmed decision run ([265846c](https://github.com/pentacore/media-manager/commit/265846cef67aec9bb8e8f5347c77c74a4c55ae8d))


### Features

* **benchmarks:** build decision cases from webhook events in the case form ([3a16972](https://github.com/pentacore/media-manager/commit/3a1697266ed407ec4fab8132bdccda9869a4ceec))
* **benchmarks:** capture the webhook event and gate scope of a decision ([6ca5b88](https://github.com/pentacore/media-manager/commit/6ca5b88a179a2a626add49f8439e42716b93b95d))
* **benchmarks:** preview the decision prompt of a webhook event ([db5b5b8](https://github.com/pentacore/media-manager/commit/db5b5b87b1c1f0c745fb8854df0488dae3aff11c))
* **benchmarks:** run decision cases under the case's run context ([ec6e09d](https://github.com/pentacore/media-manager/commit/ec6e09de1cff08d193de325313113cef6f870458))
* **benchmarks:** store decision cases as webhook events ([7815b9a](https://github.com/pentacore/media-manager/commit/7815b9a3e673f8fa542bfb4ccecb3029ebaf76fe))

# [1.53.0](https://github.com/pentacore/media-manager/compare/v1.52.0...v1.53.0) (2026-10-25)


### Bug Fixes

* **ai:** only catalogue tools the chat agent declares ([99b9cfb](https://github.com/pentacore/media-manager/commit/99b9cfb92b381c5ed2e5d6776daab99840fca98d))
* **ai:** only offer find/request tools on routed turns ([ffa0de9](https://github.com/pentacore/media-manager/commit/ffa0de982a00e402b1b97ff391eefeff82cee887))
* **ai:** tidy tool group pins, catalogue and request validation ([5a9fe43](https://github.com/pentacore/media-manager/commit/5a9fe43aaae938003eda00325788487885d6c93a))
* **chat:** don't mark ignored tool requests as declined on reload ([8247bbf](https://github.com/pentacore/media-manager/commit/8247bbf7644a65fb6e23e400d9809c936e2f497d))
* **chat:** show core tools on each reply's tool line ([c3c550f](https://github.com/pentacore/media-manager/commit/c3c550f67d46cae2563e30d4826c6df2aeb67079))


### Features

* **ai:** let the chat assistant ask to load a tool group ([383df9a](https://github.com/pentacore/media-manager/commit/383df9ab7d175fe99fedcdba69de12271ba07f0d))
* **ai:** let the chat assistant search every tool group ([2a3b1f0](https://github.com/pentacore/media-manager/commit/2a3b1f0130c47adf69dd2ec909c487073c2870ac))
* **ai:** pin tool groups to a conversation ([b1fa212](https://github.com/pentacore/media-manager/commit/b1fa2127c548741961656f982cee464299b5ff69))
* **ai:** record and expose each chat turn's tool groups ([bf13af5](https://github.com/pentacore/media-manager/commit/bf13af5785013954798ba5906809751962c59a24))
* **ai:** track the source of each routed chat tool group ([1663f8d](https://github.com/pentacore/media-manager/commit/1663f8d175e43a60d33eb4784e9e4dc603f667ac))
* **chat:** answer the assistant's tool request from a card ([fae99e2](https://github.com/pentacore/media-manager/commit/fae99e2bc50666da583d733c3c02763acfbc5b57))
* **chat:** let templates pre-select tool groups ([62fd433](https://github.com/pentacore/media-manager/commit/62fd4333d3c46c06e5230462416fc24fdbec9668))
* **chat:** show and pin the chat's tool groups ([627846f](https://github.com/pentacore/media-manager/commit/627846fb8aa0d73a0cb91572d13ad6cf08f2c297))

# [1.52.0](https://github.com/pentacore/media-manager/compare/v1.51.0...v1.52.0) (2026-10-25)


### Bug Fixes

* **agent:** run the payload limit before authentication and throttling ([ee2db85](https://github.com/pentacore/media-manager/commit/ee2db855923d8c59abb24d97fe8430651f25131a))
* **monitoring:** report the webhooks lane in the Uptime Kuma push and never leak the url ([23b6269](https://github.com/pentacore/media-manager/commit/23b62694e7df099f8c0e460ac85c918e3b08333f))
* **servers:** hold only disk usage incidents in the clear band ([ac6d0f0](https://github.com/pentacore/media-manager/commit/ac6d0f0c31b3e88f3b523255fd7d2b6a03ae5756))
* **servers:** hold the resolved push instead of silently reopening ([0435e86](https://github.com/pentacore/media-manager/commit/0435e86ac44c0f8c8f59fa1166b7859effa9a08e))
* **servers:** ignore a stale incident server filter and share the pill variant ([e1fb305](https://github.com/pentacore/media-manager/commit/e1fb3055c94861bc1bfdee87734151e7c045699a))
* **servers:** judge disk fill on the slower half of the window ([6238dd8](https://github.com/pentacore/media-manager/commit/6238dd8ef13eef32a9c26d3ca9f3f80118e1f2f1))
* **servers:** judge ingress outages on the live fleet and log suppression once per episode ([b10dd73](https://github.com/pentacore/media-manager/commit/b10dd737c38a703eb1f3cf7d46ba34c37330162f))
* **servers:** keep metric gaps and show chart times in the viewer's timezone ([155d558](https://github.com/pentacore/media-manager/commit/155d558dffd697a2c89fd43a1b462624a300e1a3))
* **servers:** keep outages and flapping problems from paging repeatedly ([820c47d](https://github.com/pentacore/media-manager/commit/820c47da2e9716b1bcac3da3a8f3d2b8666c90b1))
* **servers:** keep unchanged checks from bumping the config and tighten check params ([919e2ab](https://github.com/pentacore/media-manager/commit/919e2abd06a4aafe2796d5ab86d916bdbff96b4e))
* **servers:** require a sustained decline for fill alarms and detect reboots by uptime ([b5a64d4](https://github.com/pentacore/media-manager/commit/b5a64d4a405d9577d17126b8a6c4fbbe1d53e629))
* **servers:** test the live index, keep the enrollment dialog open and quote unusual platform urls ([01de662](https://github.com/pentacore/media-manager/commit/01de6623dd5e4fa81724591bff47943870a859be))


### Features

* **agent:** accept agent reports and store minute samples and check results ([49a528d](https://github.com/pentacore/media-manager/commit/49a528d1f8afce6fe035dfde018a5b5824d6139e))
* **agent:** add agent enrollment, bearer token auth and ingress limits ([1eb3192](https://github.com/pentacore/media-manager/commit/1eb3192805641e8b9c179188758fb3814eac0418))
* **monitoring:** push a heartbeat to an outside Uptime Kuma monitor ([ec720cb](https://github.com/pentacore/media-manager/commit/ec720cbd4605d9fa9a58498969ffd0cccd3dab13))
* **servers:** add the incidents admin page ([2eefd94](https://github.com/pentacore/media-manager/commit/2eefd947a247ee8638c11a580d035bbe3a2aadab))
* **servers:** add the server, check, incident and metric sample data model ([364c622](https://github.com/pentacore/media-manager/commit/364c622f84820ae051eef9e5ba3d87b97d53c1ea))
* **servers:** add the servers admin page with agent enrollment ([f2ef04d](https://github.com/pentacore/media-manager/commit/f2ef04dea2008f35111dd30397271266a4185953))
* **servers:** add, edit, pause and remove server checks ([85d56d1](https://github.com/pentacore/media-manager/commit/85d56d182d9911b7a57a52cc7d26a475efc14c86))
* **servers:** check the latest lookout release daily ([678eaf1](https://github.com/pentacore/media-manager/commit/678eaf19f404efae4fa1852999fdd08338b444f3))
* **servers:** evaluate check, disk usage and failed unit rules into incidents ([45d1cd8](https://github.com/pentacore/media-manager/commit/45d1cd8e8bed82fe11c7e2cca5138aeef08b58dc))
* **servers:** predict disk fill time and detect OOM kills and container restart loops ([bbad103](https://github.com/pentacore/media-manager/commit/bbad1038f986f920edd0ec745d205855103fd02d))
* **servers:** raise silent-agent incidents with platform downtime grace ([fc035be](https://github.com/pentacore/media-manager/commit/fc035beb23e14ef5b269ec18925f1fa3318f6841))
* **servers:** roll minute metrics up to five-minute and hourly tiers ([b0e5e24](https://github.com/pentacore/media-manager/commit/b0e5e24af4580736772cf0bc1573ae11654ec7a6))
* **servers:** show rejected agent reports and environment watcher urls ([e3cffd1](https://github.com/pentacore/media-manager/commit/e3cffd10f76bcbc60cc424332cee59be890773e4))
* **servers:** show server facts, metric graphs and incidents ([7c1363b](https://github.com/pentacore/media-manager/commit/7c1363bbc9c8c41e2d032e6679c88e8a3b2ab43b))
* **servers:** track host incidents and notify admins on open, escalation and resolve ([84bc2a7](https://github.com/pentacore/media-manager/commit/84bc2a7c658420fe0dae9bb590446b9acb7a25ff))

# [1.51.0](https://github.com/pentacore/media-manager/compare/v1.50.1...v1.51.0) (2026-10-25)


### Bug Fixes

* **benchmark:** keep transcripts on re-judge, budget scripted runs, tidy capture and attachment UX ([2ee40f0](https://github.com/pentacore/media-manager/commit/2ee40f002f3162d4fbf13835e10cc9b7c51de672))


### Features

* **benchmark:** capture chat turns with their attachments ([fc12383](https://github.com/pentacore/media-manager/commit/fc12383fd2884ae2550fe539f832346cc6b4646c))
* **benchmark:** edit chat case attachments and replay mode ([32bf82d](https://github.com/pentacore/media-manager/commit/32bf82da8bf336e2f1e01f7dcdff866c5e79f4f3))
* **benchmark:** estimate scripted and attachment cases ([f03652d](https://github.com/pentacore/media-manager/commit/f03652d7c7c3c391905722bd0d6f554b6bd790b7))
* **benchmark:** judge attachments and scripted transcripts ([4f6b128](https://github.com/pentacore/media-manager/commit/4f6b1283d6016d3fe0d82068942c8383a43a68cc))
* **benchmark:** run scripted multi-turn chat cases ([395c1ff](https://github.com/pentacore/media-manager/commit/395c1ff01383b5a76404444d5157f6b73c79b3d8))
* **benchmark:** save chat case attachments from the case form ([267fbac](https://github.com/pentacore/media-manager/commit/267fbac182ddbf676f75abbd6374761e105799c5))
* **benchmark:** send case attachments to the candidate ([bd122c6](https://github.com/pentacore/media-manager/commit/bd122c63c6d38597b541fe42fe7cbf1874a71880))
* **benchmark:** show scripted transcripts and case badges ([f1e2b35](https://github.com/pentacore/media-manager/commit/f1e2b35d3fdeb4a5fb1cf4b59c981c78cc0a11dd))
* **benchmark:** store attachments on benchmark cases ([0f740c7](https://github.com/pentacore/media-manager/commit/0f740c746ad588783cb953c5170a466908d733e1))

## [1.50.1](https://github.com/pentacore/media-manager/compare/v1.50.0...v1.50.1) (2026-10-25)

# [1.50.0](https://github.com/pentacore/media-manager/compare/v1.49.1...v1.50.0) (2026-10-25)


### Bug Fixes

* **benchmarks:** count only finished results as common cases, bill unscored judge calls, cap the re-judge cost ([6f05629](https://github.com/pentacore/media-manager/commit/6f056297c0123e29fe050c04352e3952bbbee0b3))
* **benchmarks:** size compare grid controls for touch ([0226d95](https://github.com/pentacore/media-manager/commit/0226d95a02c6ba635f606f283c9f9483fd6a43fb))
* **benchmarks:** sweep only lost neutral judgements, not queued ones ([dd00173](https://github.com/pentacore/media-manager/commit/dd0017342a69e6fc427546c649fd4866fd7987e0))


### Features

* **benchmarks:** compare runs side by side with deltas and manual pairs ([bff9627](https://github.com/pentacore/media-manager/commit/bff962781f9b3cb1894d17d38648b73c1b9621e7))
* **benchmarks:** line runs up against a baseline on their common cases ([4edbba8](https://github.com/pentacore/media-manager/commit/4edbba8e0a0e7814b9e5286530acf5d37b694d38))
* **benchmarks:** open comparisons from the runs list, a run and its regression banner ([11902f1](https://github.com/pentacore/media-manager/commit/11902f13efd64eb6069c5d406ed9e22479c9e159))
* **benchmarks:** re-judge compared runs with a neutral judge from the page ([53e0e6c](https://github.com/pentacore/media-manager/commit/53e0e6cb50be546294fd885f497819d929835e21))
* **benchmarks:** re-score compared runs with a neutral judge within a cap ([a0daf8c](https://github.com/pentacore/media-manager/commit/a0daf8c6b239f710b818679b6fc595f67512e4b0))
* **benchmarks:** serve the run comparison page ([64246ef](https://github.com/pentacore/media-manager/commit/64246ef220ca12905e2472398a865b4effb3cab8))
* **benchmarks:** show changed cases and compare outputs side by side ([64a90b1](https://github.com/pentacore/media-manager/commit/64a90b10568db26aa96200ceaf3ebc55e1ce1b76))
* **benchmarks:** start, estimate and cancel neutral re-judges ([c602b7b](https://github.com/pentacore/media-manager/commit/c602b7b29a63b034d9aad6f88738923c024a189e))
* **benchmarks:** store neutral judgements and re-judges ([c457773](https://github.com/pentacore/media-manager/commit/c4577730553a6b88160c7fa59b78b018007ff518))

## [1.49.1](https://github.com/pentacore/media-manager/compare/v1.49.0...v1.49.1) (2026-10-25)

# [1.49.0](https://github.com/pentacore/media-manager/compare/v1.48.1...v1.49.0) (2026-10-22)


### Bug Fixes

* **layout:** keep grids, cards and dialogs inside a phone screen ([bbc8009](https://github.com/pentacore/media-manager/commit/bbc80091b30f655824c23366dedb2ba1bda2e7c6))
* **ui:** close the phone sidebar on any nav tap and scroll the palette on short screens ([cf53e8a](https://github.com/pentacore/media-manager/commit/cf53e8a4309c4cab77cf972fd47ad5c34571bfb5))
* **ui:** give strip options and neighbouring icon buttons full touch targets ([4afdeb8](https://github.com/pentacore/media-manager/commit/4afdeb814ef3141f6d79b44aef10bd23b3ed35c6))
* **ui:** keep strips, breadcrumbs and the benchmark headers inside a phone screen ([80fdff5](https://github.com/pentacore/media-manager/commit/80fdff5987deb2af34771543ec8a25497a5369c1))
* **ui:** keep the selected segment in view on a phone ([a404d89](https://github.com/pentacore/media-manager/commit/a404d891aaf759c595e6222b724628f0dbaece26))
* **ui:** tighten strip focus and touch targets, row names and the phone gates ([38a678c](https://github.com/pentacore/media-manager/commit/38a678c7ddf447194894080035c0927b1d8b027e))
* **ui:** truncate parent breadcrumbs at tablet widths and tidy row names and gaps ([3915c7d](https://github.com/pentacore/media-manager/commit/3915c7d4f0db71173679db781ce9ae1931febc88))


### Features

* **ui:** 40 px touch targets, named icon buttons and a touch reveal ([00b09b6](https://github.com/pentacore/media-manager/commit/00b09b6f6ed83bb36bd0ac63e3d4c1aa9f64017d))
* **ui:** add PageHeader and move the library and dashboard headers onto it ([6d45124](https://github.com/pentacore/media-manager/commit/6d45124e1e83ab10c374c9d72af57d1097499f05))
* **ui:** add SettingsRow and stack settings rows on phones ([3fc1774](https://github.com/pentacore/media-manager/commit/3fc1774b8842c2b324c56284f159c0b6d9bac131))
* **ui:** close the phone sidebar on navigation, add header search, fit the palette and breadcrumbs ([d961276](https://github.com/pentacore/media-manager/commit/d96127616417299dcfdd90f6ae70e1c4ecb10932))
* **ui:** move the admin headers onto PageHeader ([2d597f5](https://github.com/pentacore/media-manager/commit/2d597f59d1c3a36646b51fe1eb4d5e300046404a))
* **ui:** move the downloads, monitoring and Action Queue headers onto PageHeader ([f1c8c7d](https://github.com/pentacore/media-manager/commit/f1c8c7dfe65143d0947dfb3b8235000b5a6fbaa8))
* **ui:** turn segmented filters into sideways strips and wrap chip rows ([809dc7f](https://github.com/pentacore/media-manager/commit/809dc7f3cd605ac78428d1c63f5fc232eec2b719))

## [1.48.1](https://github.com/pentacore/media-manager/compare/v1.48.0...v1.48.1) (2026-10-22)


### Bug Fixes

* **security:** pin production images to PHP 8.5.12 ([3a8e83a](https://github.com/pentacore/media-manager/commit/3a8e83a0ca4258de271b70fdbca26cec2bc3c655))

# [1.48.0](https://github.com/pentacore/media-manager/compare/v1.47.1...v1.48.0) (2026-10-21)


### Bug Fixes

* **benchmarks:** add the final breadcrumb to the schedule form ([70c34ae](https://github.com/pentacore/media-manager/commit/70c34aee85d80ced92aca0b082061e3013afd86b))
* **benchmarks:** fit the schedule row actions and drop the duplicate cap warning ([938669a](https://github.com/pentacore/media-manager/commit/938669a1385b4ad4ee2181db99d24683669ef6d7))
* **benchmarks:** follow the enum, job and route rules; cap schedule tags; cover detector edges ([00a8216](https://github.com/pentacore/media-manager/commit/00a8216b0634f7e5d5aa0de2769ea6720fd761f6))
* **benchmarks:** gate the schedule sweep on AI and isolate each schedule ([1e0ec0f](https://github.com/pentacore/media-manager/commit/1e0ec0f259bf18b1ffdadcd89e0ba13845ed1fd5))


### Features

* **benchmarks:** add benchmark schedule admin endpoints ([ba519b7](https://github.com/pentacore/media-manager/commit/ba519b78b67f9cac7960838efb088077f5b5ddf1))
* **benchmarks:** add benchmark schedules and their next-run clock ([2f8aeb7](https://github.com/pentacore/media-manager/commit/2f8aeb7132f9eb7a02b7f3fb383359ddd445bd3a))
* **benchmarks:** add the benchmark schedule pages ([1513391](https://github.com/pentacore/media-manager/commit/151339183c462ba39fd30f74f10c6f04ca23e847))
* **benchmarks:** add the scheduled benchmark alert notification ([6088523](https://github.com/pentacore/media-manager/commit/6088523838406e2e565e269b29232e2d48b8f921))
* **benchmarks:** compare finished scheduled runs and alert on regressions ([7fc408d](https://github.com/pentacore/media-manager/commit/7fc408d3dbb48bf23d90a863a36fbafb7ec1bdd9))
* **benchmarks:** launch due benchmark schedules from the scheduler ([889eaaf](https://github.com/pentacore/media-manager/commit/889eaafed14634d8da8431908715c4b2d1d003d8))
* **benchmarks:** show scheduled runs and their regression comparison ([f9e4c6d](https://github.com/pentacore/media-manager/commit/f9e4c6d20fa942e656f070da8d739413d7d2a51d))
* **benchmarks:** show the schedule timezone, keep the estimate on cap edits, label the toggle ([5eceebc](https://github.com/pentacore/media-manager/commit/5eceebc96bc1b312bf1189a36caa9c7f9a7b4af1))

## [1.47.1](https://github.com/pentacore/media-manager/compare/v1.47.0...v1.47.1) (2026-10-19)


### Bug Fixes

* **a11y:** name the header notifications link with its unread count ([65b44dd](https://github.com/pentacore/media-manager/commit/65b44dda007d25751023b583a68f637ed8c30a66))
* **a11y:** render every link styled as a button as one anchor ([41eeeb8](https://github.com/pentacore/media-manager/commit/41eeeb80e848366bbc2d97f69c29b13f79d0cd65))
* **actions:** a late ActionRequestCreated no longer rolls a newer row back ([3c3b00a](https://github.com/pentacore/media-manager/commit/3c3b00a6107e9f0e6ea47f09999ac3889d41dfff))
* **actions:** bind the Action Queue's live listeners once per subscribe ([3ac9451](https://github.com/pentacore/media-manager/commit/3ac9451313dd6415b7b81f2292a6912e1505b7e9))
* **ai-usage:** a price assignment no longer reopens a drill-down that was closed ([b3aad1f](https://github.com/pentacore/media-manager/commit/b3aad1fac889e68b5ef75e865721be8e3997af35))
* **series:** stop double-fetching episodes on the show page ([4b4db1f](https://github.com/pentacore/media-manager/commit/4b4db1fdba4d8defd701748c736cf8555ec3342f))

# [1.47.0](https://github.com/pentacore/media-manager/compare/v1.46.0...v1.47.0) (2026-10-19)


### Bug Fixes

* **actions:** show a second-opinion rejection once and no approver on rejected requests ([8a7d697](https://github.com/pentacore/media-manager/commit/8a7d6975cc38da5a24b3d23b04b8dd2631ab57f1))
* **actions:** show who rejected a request ([ec06ece](https://github.com/pentacore/media-manager/commit/ec06ecee9708dfcf12d0630be229a04c54555c44))
* **ai-models:** name tier selects by list, lock popover selects, drop per-summary price queries ([9ea84d8](https://github.com/pentacore/media-manager/commit/9ea84d8776a7f142779df33b0ca8ca1495ac455e))
* **ai:** count a hold as the second opinion's only when it caused it ([939187e](https://github.com/pentacore/media-manager/commit/939187eeb3e0ec3d927575a01d09f694a4149266))
* **ai:** count an event-scoped decision run on its own list as a fall-through ([92401d8](https://github.com/pentacore/media-manager/commit/92401d892530f0e507e86c1912ff0dace059c6d6))
* **ai:** fence verifier details, bound the decision agent's calls by the run deadline ([098116b](https://github.com/pentacore/media-manager/commit/098116bf2f78ea6bfa51b74ba0a2e8ab43740255))
* **ai:** keep a stored jev engine saveable, share the jev threshold default ([67b1b5a](https://github.com/pentacore/media-manager/commit/67b1b5a394d224fb5515db6170cf9c8e32accd42))
* **ai:** label failover reasoning against the configured failover model ([d6635c4](https://github.com/pentacore/media-manager/commit/d6635c46209c125e22c46326c0ae73f22cd410dd))
* **ai:** resolve provider drivers by config, adapt history for the failover provider, label failover answers ([fafe0fb](https://github.com/pentacore/media-manager/commit/fafe0fb8b2a5f3bfbc756f3e46c36b94a44085bb))
* **benchmark:** count free-pool forgiveness per benchmark filter, additively ([c586ce5](https://github.com/pentacore/media-manager/commit/c586ce5684b2dd36b17cfabd50980b42440b38b2))
* **benchmark:** filter usage totals, settle stalled runs, check prefills, hide case link on proposals ([0c8184f](https://github.com/pentacore/media-manager/commit/0c8184f3fe321e089804e489af0867a4d1377f1c))
* **benchmark:** keep free-pool forgiveness for live rows under the benchmark filter ([9795d80](https://github.com/pentacore/media-manager/commit/9795d809042a71c52f523c402fd4ce8b76f3c3f0))
* **benchmark:** settle stale results in runs that already ended ([c584d4d](https://github.com/pentacore/media-manager/commit/c584d4dc8958d55d357ee2787b9307eceed3655f))
* **chat:** show a template's model chip only when its preset applies ([6e4435a](https://github.com/pentacore/media-manager/commit/6e4435aacb97e2442baefbba33875084bf65ed0e))
* **chat:** templates only fill the composer while a workflow proposal is pending ([ba98220](https://github.com/pentacore/media-manager/commit/ba98220e73aab3a617accdb68d6ad71dc8bbc44f))
* **pricing:** count a capability-only update as updated, not as a price discrepancy ([a998c39](https://github.com/pentacore/media-manager/commit/a998c39d89120debd7958f82bb1f7a9b66b0a381))


### Features

* **ai-usage:** record which list a run followed and keep it out of fell-through ([1c61602](https://github.com/pentacore/media-manager/commit/1c61602a5794cd0d1c616244cb7c09897fc9faea))

# [1.46.0](https://github.com/pentacore/media-manager/compare/v1.45.0...v1.46.0) (2026-10-18)


### Bug Fixes

* **actions:** let a reload sent after a live status win over it, on the queue and the badge ([cae0ed5](https://github.com/pentacore/media-manager/commit/cae0ed5f88165d16ce27d6f0d30337c17c750cc6))
* **actions:** number builder status writes inside the UPDATE so a version never goes backwards ([89a5efd](https://github.com/pentacore/media-manager/commit/89a5efd9e5e3a4904443b126866627dd262e2553))
* **actions:** order live Action Queue statuses by status version ([d6bb210](https://github.com/pentacore/media-manager/commit/d6bb210da63ac22075709a41af5e06c315041f86))
* **actions:** skip the status_version sequence on non-Postgres drivers ([cda20e4](https://github.com/pentacore/media-manager/commit/cda20e4cc5181867ffecb182f776befa1ac35a8b))
* **ai-usage:** abort the run detail request on close and on reopen ([d1c4c07](https://github.com/pentacore/media-manager/commit/d1c4c0756315a9ad27cc1403da19a89ba51b85d3))
* **nav:** keep the newest pending-actions count by its status version ([f92e0fa](https://github.com/pentacore/media-manager/commit/f92e0fadd958374972f2895cfaf4b6afc7de65f1))
* **seerr:** honour blocklisted and deleted titles on Seasonal Anime and the Requests pages ([fdb600e](https://github.com/pentacore/media-manager/commit/fdb600e8120224f89a954abfee585f869036d53a))
* **seerr:** treat a non-JSON answer to a Seerr write as unconfirmed ([9fba663](https://github.com/pentacore/media-manager/commit/9fba663dbdf892934a478b11ba0247be51933975))
* **seerr:** word a login page in front of Seerr as a refusal on every read ([3b97c74](https://github.com/pentacore/media-manager/commit/3b97c74c78c4fcb77f1129d0d6b7b2f6bff8fc83))
* **seerr:** word every Seerr failure by who can fix it, and skip doomed anime lookups ([1efc5d2](https://github.com/pentacore/media-manager/commit/1efc5d2c1326e28d05a6b90846a88383c1c05d2f))


### Features

* **actions:** number every action request status change from a database sequence ([a047307](https://github.com/pentacore/media-manager/commit/a047307c9fb5abb16691ebc1e979ff15cff1f595))
* **library:** reload the Sonarr and Radarr title pages after a processed webhook ([24d66a2](https://github.com/pentacore/media-manager/commit/24d66a2ac5bbb11269c1903b136e30ba8e81825b))

# [1.45.0](https://github.com/pentacore/media-manager/compare/v1.44.0...v1.45.0) (2026-10-18)


### Bug Fixes

* **actions:** count only queued actions in decision notifications and label only second-opinion rejections ([43b7cea](https://github.com/pentacore/media-manager/commit/43b7cea041a6139ba813819ee950060ea5595643))
* **actions:** satisfy phpstan on the second-opinion payload and dispatch ([9f7147a](https://github.com/pentacore/media-manager/commit/9f7147a8658bcf3d7fa8ede78e2f009df76237e9))
* **ai:** fence the proposed payload and unverified title in the verifier prompt ([864af88](https://github.com/pentacore/media-manager/commit/864af889bbbdd8985cf8f7f4fe8c80bd41f2af5b))
* **ai:** give the decision verifier room for reasoning tokens ([94ee547](https://github.com/pentacore/media-manager/commit/94ee547a71b717b15e286e2115c67611b4620ef6))
* **ai:** keep the second opinion inside the decision run's deadline ([e772d4a](https://github.com/pentacore/media-manager/commit/e772d4a7a4cd496de8680d28dbb3b0532eaaf0fe))


### Features

* **actions:** choose a second opinion per approval rule ([3af9ad6](https://github.com/pentacore/media-manager/commit/3af9ad6b0155a08f5f6f32cd212094402f9a350e))
* **actions:** show the second opinion on the action queue card ([b9a681e](https://github.com/pentacore/media-manager/commit/b9a681e847a267decd78b80a3b13683504a97f3e))
* **actions:** store second-opinion settings, rule modes and verdicts ([4e24416](https://github.com/pentacore/media-manager/commit/4e24416c666cc4562e0b9c2f8a34a2b748184c67))
* **actions:** verify automated proposals before they are queued ([4e83d83](https://github.com/pentacore/media-manager/commit/4e83d83d78ba9127117dc57d96fdf54bbf874cf7))
* **ai-models:** warn when the decision verifier shares the decision model ([616121f](https://github.com/pentacore/media-manager/commit/616121f3343c81fe595d510841e6f4e576806670))
* **ai:** add the decision verifier task, agent and second-opinion enums ([b047325](https://github.com/pentacore/media-manager/commit/b0473250b6230019ed6525da7acf2d706f2b8bfa))
* **ai:** add the second-opinion verifier with llm, jev and cascade engines ([b8d0f61](https://github.com/pentacore/media-manager/commit/b8d0f6101769478f37079e41bdbb061db8db8fa1))
* **decision-agent:** choose the second-opinion engine and jev threshold ([a395271](https://github.com/pentacore/media-manager/commit/a39527106cbb106840cefad90cd62d8067cfada4))

# [1.44.0](https://github.com/pentacore/media-manager/compare/v1.43.0...v1.44.0) (2026-10-16)


### Bug Fixes

* **activity:** lock sample and unmapped candidates out of a manual import ([481d65e](https://github.com/pentacore/media-manager/commit/481d65e50ed201bc4e6d872d984aa40855e1fb5b))
* **ai:** compare OfferChoicesTool labels after trimming ([97058bf](https://github.com/pentacore/media-manager/commit/97058bf3b59976a5dd7b73185b7ec7fa50d625ec))
* **ai:** keep OfferChoicesTool on routed chat turns ([59e07ff](https://github.com/pentacore/media-manager/commit/59e07ff8eb8cf8fe703a79d1f9fdfc22ea02e0f3))
* **ai:** keep text-less assistant replies that carry cards; cover send cards ([6e0b955](https://github.com/pentacore/media-manager/commit/6e0b955c2d70910e46237478238c99ac0795bbfc))
* **ai:** keep the client retry for a single stuck-import inspection ([1ac41e6](https://github.com/pentacore/media-manager/commit/1ac41e6619c7e6dde04e5f6e19f0b1209698c257))
* **ai:** tell both stuck-download prompts about the 20-id inspection cap ([72c6369](https://github.com/pentacore/media-manager/commit/72c6369e6803d8fbe20ad7d9cf8767f63e614825))
* **chat:** rebuild cards from the stored tool_calls shape on reload ([7fe0c07](https://github.com/pentacore/media-manager/commit/7fe0c07782a857af6e2491ae72c84b04ae990979))
* **chat:** show choice descriptions, reject duplicate labels, cover inline reject ([688fcf1](https://github.com/pentacore/media-manager/commit/688fcf14b0a950eaa7bda2e4ae5d34e423b3c6f1))
* **chat:** stop reloading nav after an inline action review ([2e46ae4](https://github.com/pentacore/media-manager/commit/2e46ae42764c3c115b264399e27471aa45fc17f9))


### Features

* **ai:** choice and approval cards from chat tool results ([ba5fac9](https://github.com/pentacore/media-manager/commit/ba5fac9f3396cb4b7bcff670f3f4e8a5fc641e4f))
* **ai:** inspect several stuck downloads in one InspectStuckImportTool call ([8d026e5](https://github.com/pentacore/media-manager/commit/8d026e5f369530fa0abe929f256f3fb9102dc9b2))
* **ai:** investigate every stuck download in one sub-agent call ([0459a46](https://github.com/pentacore/media-manager/commit/0459a46f4e908e8ec843ffa89f27ddc2604eb3db))
* **ai:** let manual imports leave out excluded files ([f2aee24](https://github.com/pentacore/media-manager/commit/f2aee24dbf8019ad39d396cfa3244b6926de18d6))
* **ai:** tell MediaAgent about choice and approval cards ([4910047](https://github.com/pentacore/media-manager/commit/49100474dc6095b7fd7c89f692b5452c3b45034a))
* **arr:** pooled manual-import reads for batched stuck-download inspection ([42f5aa0](https://github.com/pentacore/media-manager/commit/42f5aa0f3d6e335b7cb33b0f55939da6985b5f51))
* **arr:** skip samples and excluded paths when resolving manual imports ([5150847](https://github.com/pentacore/media-manager/commit/51508473c54355580f3bb81eec37317e8af01546))
* **chat:** clickable choice cards and inline approval for queued actions ([87b4d8e](https://github.com/pentacore/media-manager/commit/87b4d8e332f8b3121ee53842fdae537d37c96a2a))
* **library:** choose which files a manual import takes ([69ad3f1](https://github.com/pentacore/media-manager/commit/69ad3f109e3d1d456172627eabfbd8e8d764b603))

# [1.43.0](https://github.com/pentacore/media-manager/compare/v1.42.0...v1.43.0) (2026-10-13)


### Bug Fixes

* **actions:** keep a newer live status when a late reload lands ([fd9fdf9](https://github.com/pentacore/media-manager/commit/fd9fdf94890de71a70f603e062fb11200a8ee016))
* **actions:** store a fixed sentence for an upstream HTTP failure ([a42d0a4](https://github.com/pentacore/media-manager/commit/a42d0a41d51c8c04087cba520028b25f87c886e5))
* **nav:** keep the pending badge right after bulk reviews and prefetched clicks ([c35cbd6](https://github.com/pentacore/media-manager/commit/c35cbd63c1ea2cdf408720aa5e94db0977a80d76))
* **realtime:** expire prefetch dates and keep viewers off the action channel ([647cad5](https://github.com/pentacore/media-manager/commit/647cad54d1a5f99c5c3eba68b78266999c3729a1))
* **realtime:** reload library pages after a webhook was processed ([47f7c6f](https://github.com/pentacore/media-manager/commit/47f7c6f8c8ab1bad1ad33879471d0afa7aa005ff))
* **seerr:** treat a login page or JSON scalar as a refusal, never as no requests ([f8e1c4d](https://github.com/pentacore/media-manager/commit/f8e1c4d1af99cb1a5f7037ef20078c4010b7d7c5))


### Features

* **library:** make Sync re-read Sonarr, Radarr and Whisparr ([71771f6](https://github.com/pentacore/media-manager/commit/71771f6d4f62e039e915006440386c08013cf352))
* **realtime:** keep live rows' permissions and make every dashboard feed live ([712b1a3](https://github.com/pentacore/media-manager/commit/712b1a385103e99b3c82061b9c3ce792b52e73a1))

# [1.42.0](https://github.com/pentacore/media-manager/compare/v1.41.1...v1.42.0) (2026-10-13)


### Bug Fixes

* **ai-chat:** stream the exact answered-by on RUN_FINISHED ([b1825ef](https://github.com/pentacore/media-manager/commit/b1825ef9fa5331de468107de0b428b8d7ed31330))
* **ai-models:** integer pool inputs, stable tier rows, and accessible tier pickers ([b25b516](https://github.com/pentacore/media-manager/commit/b25b516923b54726b259ccd1728e55d9b207981e))
* **ai-models:** keep other lists' errors when a tier list changes ([bd2aa48](https://github.com/pentacore/media-manager/commit/bd2aa48031fbdd7baac65f2d4688772e9466a840))
* **ai-pricing:** report capability-only changes as updates ([3d9a622](https://github.com/pentacore/media-manager/commit/3d9a6224497dcab11636a524b5a0abf4a1d20448))
* **ai-usage:** count untiered runs as tier 1 and index the tier filter ([b7dbe68](https://github.com/pentacore/media-manager/commit/b7dbe68a7d0b2c2b84edc54d7f49d28aad492396))
* **ai-usage:** follow migration naming and tighten CSV test ([e83d419](https://github.com/pentacore/media-manager/commit/e83d4191a3ed84861cc3d692f03add067be2e200))
* **ai:** check prices for every configured tier, not just the live one ([43843cf](https://github.com/pentacore/media-manager/commit/43843cf1c451f2bfa31dd4e8b0f93ebbf97ecd5f))
* **ai:** label tier outcomes that follow another task's list ([d037227](https://github.com/pentacore/media-manager/commit/d0372273d9d73c61f1683405cf3df0f46331221f))
* **ai:** name rate-limit lookup failures and report pool failures once ([605426f](https://github.com/pentacore/media-manager/commit/605426fe6e0508d9e80375e70d5ed8251dbf1c3c))
* **benchmark:** final review fixes ([c787321](https://github.com/pentacore/media-manager/commit/c7873213206503118d0d9f84b761773f6ff467d3))


### Features

* **benchmark:** capture cases from an invocation or chat reply ([26e5485](https://github.com/pentacore/media-manager/commit/26e5485b7dd813b683ccbe8c771bc918f9b8e2a0))
* **benchmark:** use a run candidate as an AI Models tier ([4731c12](https://github.com/pentacore/media-manager/commit/4731c1238efed8e1c4cb7a334f100c4be8dd4d96))
* **chat:** save a reply as a benchmark case ([52ef086](https://github.com/pentacore/media-manager/commit/52ef086f348bb7adc804a562bf719f4e305a282c))
* **webhooks:** save a decision run as a benchmark case ([fe7f50c](https://github.com/pentacore/media-manager/commit/fe7f50ca4b7df43ce844277215bf4b62dfba8fa2))

## [1.41.1](https://github.com/pentacore/media-manager/compare/v1.41.0...v1.41.1) (2026-10-12)


### Bug Fixes

* **ai-usage:** keep benchmark usage rows tagged after their run is deleted ([a3cc063](https://github.com/pentacore/media-manager/commit/a3cc06371e842afa7f4e2b3d73970409ce68fa7f))
* **ai:** keep a re-judge waiting for a run slot from reading as stalled ([458261d](https://github.com/pentacore/media-manager/commit/458261d3575d77b315081ec388e0cdc31a938df0))
* **ai:** keep identifier-like numeric strings as strings in benchmark arguments ([fdc3b6e](https://github.com/pentacore/media-manager/commit/fdc3b6e7e369d6ce4035159b92f4572a8eff0d23))
* **ai:** pick the best benchmark score only among fully scored candidates ([ec8ed78](https://github.com/pentacore/media-manager/commit/ec8ed78fab5511892e7ebb792aafebd44194ea0d))
* **ai:** recover stalled benchmark re-judges and running results ([133dab0](https://github.com/pentacore/media-manager/commit/133dab0fb22cc3c0782fb6a40833bbd1f946b4dd))
* **ai:** show stalled benchmark results and stop polling on them ([c8ca78a](https://github.com/pentacore/media-manager/commit/c8ca78a5c519e91cf28496e3ff698650ef50a611))
* **benchmark:** compare captured message times in the app timezone ([e02596f](https://github.com/pentacore/media-manager/commit/e02596fa26ddc01d6185832db381ced30fb8b8be))
* **benchmark:** drop same-second messages from captured history when the prompt was truncated ([b852a0d](https://github.com/pentacore/media-manager/commit/b852a0dd99bce29364fe5dad61349b29537172c9))

# [1.41.0](https://github.com/pentacore/media-manager/compare/v1.40.0...v1.41.0) (2026-10-12)


### Bug Fixes

* **library:** keep card controls out of the card link and restore focus after confirmed bulk runs ([56531ae](https://github.com/pentacore/media-manager/commit/56531ae7a1712bc342d542fa3b2baa1ee4458cb2))
* **library:** name the quality profile for viewers and hide seasons under an episodes outage ([09b9b8d](https://github.com/pentacore/media-manager/commit/09b9b8d0a6bd27a1a0ff78a1308ef4723ce2fd16))
* **sabnzbd:** say how many downloads the category filter hid ([d219e54](https://github.com/pentacore/media-manager/commit/d219e548e7bead0c3fd1a553975787d0ff3a56f7))
* **seerr:** free a deleted title's seasons only from completed requests ([4f147c6](https://github.com/pentacore/media-manager/commit/4f147c6c201de1a37f1b4ec39c025f4250f6c776))
* **seerr:** free every season of a deleted title, and pin the sheet pill and calendar keyboard access ([0ed3b82](https://github.com/pentacore/media-manager/commit/0ed3b8252edff7064437cc2b37a6b9d584a1e340))
* **seerr:** show blocklisted titles as unrequestable and free deleted seasons ([90cf6cf](https://github.com/pentacore/media-manager/commit/90cf6cfc678fcd21ddc7615be307a87a2c6fbe81))
* word coalesced scans by count and latest trigger, document framing, unify count formatting ([ca23ab9](https://github.com/pentacore/media-manager/commit/ca23ab9974387c87697b6587a4f5e57eca294e6b))


### Features

* **calendar:** open a day popover with full rows from the month grid ([0b4f50a](https://github.com/pentacore/media-manager/commit/0b4f50a14c09891a7588d86ddc11b7cf24ccea2b))

# [1.40.0](https://github.com/pentacore/media-manager/compare/v1.39.0...v1.40.0) (2026-10-12)


### Bug Fixes

* account for the benchmark judge task in budget and audit tests ([14ce06f](https://github.com/pentacore/media-manager/commit/14ce06f5e6cd6c2811db15da9d0781a05ed8f93f))
* **ai:** capture only the earlier chat turns and refuse benchmark rows as cases ([294e994](https://github.com/pentacore/media-manager/commit/294e994367cd92fe845169c1d951a440f7c7e613))
* **ai:** check the hard cap before judging without counting the candidate twice ([cc67e66](https://github.com/pentacore/media-manager/commit/cc67e66b650a884efc99ca2ba44f787406965f3c))
* **ai:** claim benchmark results as running so cancel and delete never orphan a job ([126ace8](https://github.com/pentacore/media-manager/commit/126ace888a82e53567fb081514f174427baccc9e))
* **ai:** drop NUL characters from tool I/O and never fail a run on its telemetry row ([705ea2b](https://github.com/pentacore/media-manager/commit/705ea2bba2a3566ff119717a7a3ca40a0abae058))
* **ai:** enforce the hard cap and run each benchmark result once ([9f4796e](https://github.com/pentacore/media-manager/commit/9f4796ecec62a933031249b3bee3b51a4f26f9f4))
* **ai:** harden benchmark case capture against unresolvable tools and misflagged truncation ([224d04f](https://github.com/pentacore/media-manager/commit/224d04fdfe552fe6692804e5c84432196f2a9794))
* **ai:** index ai_usage_records.benchmark_run_id and tighten case round-trip test ([b4f32e2](https://github.com/pentacore/media-manager/commit/b4f32e293040d438400d4786a13b47978f61d47e))
* **ai:** keep the AI usage header readable with three filters ([c6017a5](https://github.com/pentacore/media-manager/commit/c6017a5bc3b65c4138f2bad2bb6eb2bc5025375a))
* **ai:** keep tool telemetry row when I/O capture fails ([6cbf0f5](https://github.com/pentacore/media-manager/commit/6cbf0f5eee92ca5c6061defdb36bc9bf41405b09))
* **ai:** leave cost per case empty for candidates without ok results ([baee7bc](https://github.com/pentacore/media-manager/commit/baee7bc5b05e7ea3f19c5986670e22793bf49dc6))
* **ai:** log benchmark write calls and record replayed tools by their real class ([cef332e](https://github.com/pentacore/media-manager/commit/cef332ea95332a4da7b372ba95a8845342271570))
* **ai:** mark re-judged benchmark results queued so the run page polls ([074ef42](https://github.com/pentacore/media-manager/commit/074ef42e0de50562bdee90677925d8315d77ce03))
* **ai:** require benchmark tool arguments to be JSON objects ([5dfdecf](https://github.com/pentacore/media-manager/commit/5dfdecf7bc0a54390b231a258a18782e26e0013b))
* **ai:** show judge failed and re-judging states on benchmark runs ([d1ed23d](https://github.com/pentacore/media-manager/commit/d1ed23d8a945d55b8ec41c5bbab9ca0dcae0fb86))
* **ai:** show the provider in benchmark candidate labels ([11c2811](https://github.com/pentacore/media-manager/commit/11c281101bdca0d09048e07471e300d043be07b0))
* **ai:** take benchmark run cost from its usage rows and guard the judge with the hard cap ([8ca0242](https://github.com/pentacore/media-manager/commit/8ca0242c9f0668ad31c1b18731bb0d9923d4136a))


### Features

* **ai:** add benchmark case, run and result tables ([aa90d01](https://github.com/pentacore/media-manager/commit/aa90d01de33ee5e94deacde8a041e8022dc528ad))
* **ai:** add the benchmark judge task and agent ([e6df862](https://github.com/pentacore/media-manager/commit/e6df8624471154f2bbc42fd25a4a29c960354289))
* **ai:** benchmark case pages ([6328273](https://github.com/pentacore/media-manager/commit/63282737d4c058ee0ace979ae054a77b9da50835))
* **ai:** benchmark run pages ([6d72169](https://github.com/pentacore/media-manager/commit/6d72169c189ed9a414488c3ada59f862afa4e666))
* **ai:** let the benchmark judge grade chat mode compliance ([c831029](https://github.com/pentacore/media-manager/commit/c83102996119e9a9f80f3da685b4ba221dafe569))
* **ai:** manage benchmark cases and capture them from AI usage ([fc7d196](https://github.com/pentacore/media-manager/commit/fc7d1969155e70fd1685eea2534921f8acf0ee91))
* **ai:** normalise tool arguments and look up benchmark fixtures ([8ff301f](https://github.com/pentacore/media-manager/commit/8ff301fc1a551f28f0ae2c2a0ce9499267d903d3))
* **ai:** queue and run benchmark cases with a cost cap ([d9145d8](https://github.com/pentacore/media-manager/commit/d9145d8586c0ba4c9ac1747dd5c70bfe4702fd28))
* **ai:** record tool call arguments and results ([bfdb20d](https://github.com/pentacore/media-manager/commit/bfdb20d200657a711ab756d00c304e3075d42eb8))
* **ai:** replay recorded tools and pin candidates inside benchmark runs ([ff63d3f](https://github.com/pentacore/media-manager/commit/ff63d3f648c46c37a141763169d85e85df7957f0))
* **ai:** run benchmark cases and score them ([5a41975](https://github.com/pentacore/media-manager/commit/5a419753f393626c604257953a22c74acbad689c))
* **ai:** set up, estimate and inspect benchmark runs ([dec2f33](https://github.com/pentacore/media-manager/commit/dec2f3314af6a9aa557de24768049befb8079585))
* **ai:** show benchmark runs on AI usage and capture cases from it ([a10c007](https://github.com/pentacore/media-manager/commit/a10c0070faf14a93e393ec4b10c3f594de7ab87d))

# [1.39.0](https://github.com/pentacore/media-manager/compare/v1.38.0...v1.39.0) (2026-10-12)


### Bug Fixes

* **actions:** reload on every live admin failure and store only the member-safe result ([e1709f0](https://github.com/pentacore/media-manager/commit/e1709f0473dc4b5c9cd016799402c4a6b86a13d9))
* **actions:** share one member-safe action result across the resource and broadcasts ([b5a016f](https://github.com/pentacore/media-manager/commit/b5a016fbabc26beee490833879a95fffb08c81c6))
* **ai:** show the configured chat timeout and note when the server caps it ([4b188cc](https://github.com/pentacore/media-manager/commit/4b188cc750fa95374a5af9433cc26024e8a6f37e))
* **ai:** stop blaming an upstream service for agent failures without a message ([5c6fd12](https://github.com/pentacore/media-manager/commit/5c6fd1232df80762bfdc920ab88137acf6f49f96))
* **copy:** tell non-admins to ask an admin when a service refuses ([e56a92b](https://github.com/pentacore/media-manager/commit/e56a92bd0483eccb27416af4040060b228ea3691))
* **copy:** word missing and refused connections for who can fix them ([49fb019](https://github.com/pentacore/media-manager/commit/49fb0196fe1991a3f19e6b1e70a8cb67afdf169c))
* **seerr:** let a clear queued before slot tokens run after the deploy ([4df1095](https://github.com/pentacore/media-manager/commit/4df109536a17154448859631195611d5d2c6d95f))
* **seerr:** own the bulk-clear slot by token and restart it at dispatch ([75227b8](https://github.com/pentacore/media-manager/commit/75227b84f68c7fd1a568cbb1bb8838c4f2b0be04))
* **seerr:** word edit-options failures and refuse a second bulk clear while one runs ([5b54c7b](https://github.com/pentacore/media-manager/commit/5b54c7b09880d2d1b8d6f04de3ed696ffdea89eb))
* **ui:** toast Bazarr drawer server and network failures and drop the bare colon on untitled queue messages ([f19cf67](https://github.com/pentacore/media-manager/commit/f19cf67716d3fbab22a36f1ccee5119136f8a339))


### Features

* **actions:** show why an action failed and confirm before retrying an unknown outcome ([bbaf139](https://github.com/pentacore/media-manager/commit/bbaf139e8682a65e8a9455a0c3731abff6885532))

# [1.38.0](https://github.com/pentacore/media-manager/compare/v1.37.0...v1.38.0) (2026-10-09)


### Bug Fixes

* **admin:** denominate the audit-run summary by resolved rows ([989ecaf](https://github.com/pentacore/media-manager/commit/989ecaf7c26bc905e0428fc2d99a62c63f294a1c))
* **admin:** scale calibration bars to a fixed 0-100% axis ([87b36be](https://github.com/pentacore/media-manager/commit/87b36be9e2813f36297f0afa87f2a1e78808c237))
* **ai:** cap each stuck-import file's rejection text before classifying ([16ddfc5](https://github.com/pentacore/media-manager/commit/16ddfc516b28fa94a794bf0731eb61f583596dab))
* **ai:** keep chat routing outcome tracking from failing a turn ([27d4097](https://github.com/pentacore/media-manager/commit/27d409720ea182aafbb5ec293ccba9781a48926a))
* **ai:** log a warning when the fast path can't resolve a connection ([3829684](https://github.com/pentacore/media-manager/commit/382968423afc592e48c02e9ac4e08f1bafb65f1e))
* **ai:** match stuck-import outcomes to the predicted choice and notify outside the run ([4f05d73](https://github.com/pentacore/media-manager/commit/4f05d7330b6cbc20d520706787cca53bf0faa787))
* **ai:** resolve a nothing_importable fast-path row immediately ([3a45e5f](https://github.com/pentacore/media-manager/commit/3a45e5f244e592df8e8a3195e28be54f9e7ba6bc))
* **ai:** skip chat tool-use outcome writes when routing is off ([5b3294a](https://github.com/pentacore/media-manager/commit/5b3294a87c14d206f1494e6aa41111ef893a1b8b))
* **ai:** stop recording a confident "other" action kind as scoped ([ed0a0f2](https://github.com/pentacore/media-manager/commit/ed0a0f2210cdff004589a1853e110ae674220d6f))


### Features

* **admin:** classification gate calibration on AI usage and a classifier badge in the webhook log ([24c2107](https://github.com/pentacore/media-manager/commit/24c2107e159868d7b666227a46318c263ffff433))
* **admin:** settings for the stuck-import fast path, tool scoping and audit sampling ([fbe24fd](https://github.com/pentacore/media-manager/commit/fbe24fdf048dbc9640b20cc6094048b6c50f57a0))
* **ai:** add Jev usage settings and per-call classification timeouts ([fdbfc25](https://github.com/pentacore/media-manager/commit/fdbfc25e607278ab7954578d793e889619f0f727))
* **ai:** decide stuck imports from the inspection with one Jev call ([ad260db](https://github.com/pentacore/media-manager/commit/ad260dbec0f5e6db415a67b36b2f4cfbebd3e704))
* **ai:** give chat a fast classifier verdict on stuck downloads ([f95e8d6](https://github.com/pentacore/media-manager/commit/f95e8d6c8cd38a27a8f14a83ba3e69e7cf9c96af))
* **ai:** resolve confident stuck imports without a decision agent run ([cdc89c9](https://github.com/pentacore/media-manager/commit/cdc89c960315918c0c04b968652349db00f7b00f))
* **ai:** scope the decision agent's tools by a classified action kind ([75574e2](https://github.com/pentacore/media-manager/commit/75574e2539d9adb9b46de0b589e60765655a62b9))
* **ai:** store classification gate outcomes for calibration ([c6b6aaa](https://github.com/pentacore/media-manager/commit/c6b6aaa315f4fa4343a673b4b151cb391bddc771))
* **ai:** track subtitle triage outcomes and sample triaged-out cases ([2ae6648](https://github.com/pentacore/media-manager/commit/2ae66480ff653825d1cc7a5ad39cae02353d0541))
* **ai:** track webhook gate outcomes and sample skipped events as audit runs ([78159f6](https://github.com/pentacore/media-manager/commit/78159f602c8b5e0b6fade7e594d2f734d57242db))
* **ai:** track which routed chat tool groups each turn used ([e13645f](https://github.com/pentacore/media-manager/commit/e13645f0af08b3f56ce79ae9903fd6b438996069))

# [1.37.0](https://github.com/pentacore/media-manager/compare/v1.36.0...v1.37.0) (2026-10-08)


### Bug Fixes

* **ai:** clear tier conditions on pool-less models and show the real inherit target ([8b7aad2](https://github.com/pentacore/media-manager/commit/8b7aad2d95142a002f093c802f17b10240e32215))
* **ai:** keep AI models page up when pool status fails ([ffa2331](https://github.com/pentacore/media-manager/commit/ffa233113dae84b3f6120ce28ae8055333bb79cd))
* **ai:** let admins clear stale pool conditions, fix tier reasoning label, show override live line ([047d1d9](https://github.com/pentacore/media-manager/commit/047d1d9a1e042cd9a391d129b895920660128d40))
* **nav:** re-sync badges on a same-component full visit too ([6d679b0](https://github.com/pentacore/media-manager/commit/6d679b014696b0c281f7ec31797ac176f1c6475e))
* **webhooks:** clear Seerr's cache on MEDIA_AUTO_REQUESTED too ([aade51a](https://github.com/pentacore/media-manager/commit/aade51ae06e6879f7717b3a4602b633f068c63f5))


### Features

* **ai:** add tier position and pool conditions to ai_task_models ([3c255bf](https://github.com/pentacore/media-manager/commit/3c255bfa44b1826da890c60acd45e9fd5dacc1d5))
* **ai:** edit model tiers on the AI Models page ([f3fdf89](https://github.com/pentacore/media-manager/commit/f3fdf89b7062c747cb4cf0f16913cd6f8e5996b3))
* **ai:** measure free pool headroom and expose rate-limit reasons ([ec1ab03](https://github.com/pentacore/media-manager/commit/ec1ab03d0e75984fb0b53b9a79d014ccd16e1cdd))
* **ai:** pick each task's model from its tier list by pool headroom ([0fca609](https://github.com/pentacore/media-manager/commit/0fca609a4135ae89b9c38e9c7ecc58b26b4946a5))
* **ai:** record which model tier each run used ([93e102c](https://github.com/pentacore/media-manager/commit/93e102cedce0c309f145f71604c8942508da4db1))
* **ai:** save and show tier lists on the AI Models page backend ([6064150](https://github.com/pentacore/media-manager/commit/60641506b5a67499d793e31862e9871a7f597b8d))
* **ai:** show the answering tier in chat and on AI Usage ([54317f1](https://github.com/pentacore/media-manager/commit/54317f1588555f8e2732efc7a2b6d8dee2172f39))


### Performance Improvements

* **inertia:** build expensive shared props only for full visits ([6243f60](https://github.com/pentacore/media-manager/commit/6243f600a8eb398f8779bc9dbca97cc9b1c8a14e))
* **inertia:** give the connection edit page its own deferred groups ([8e2fde3](https://github.com/pentacore/media-manager/commit/8e2fde39e642a7cd7925081f37468c12b0341032))
* **inertia:** load independent upstream deferred props in parallel ([e8796af](https://github.com/pentacore/media-manager/commit/e8796af3ee86996cd46d82dfde069c1599ba7250))
* **nav:** prefetch sidebar links and library cards on hover ([aec5b08](https://github.com/pentacore/media-manager/commit/aec5b08704168aecd23bc0294500c63ff86031aa))
* **nav:** stop prefetching pages that are costly or act on GET ([f727619](https://github.com/pentacore/media-manager/commit/f727619977a24b9a66061430ac2a03c58b46ea3d))
* **prowlarr:** keep member indexer searches out of the release cache ([6016ab4](https://github.com/pentacore/media-manager/commit/6016ab4b73ae9d8fa09e6448a67ece00e14f2f94))
* **webhooks:** clear service caches only for events that change cached data ([22a139c](https://github.com/pentacore/media-manager/commit/22a139c54b2b522759dcee0ed5f23c403ada0233))

# [1.36.0](https://github.com/pentacore/media-manager/compare/v1.35.2...v1.36.0) (2026-10-08)


### Bug Fixes

* **admin:** let a removed event override be added again ([906f057](https://github.com/pentacore/media-manager/commit/906f057adbd343925dab0083d75668377670ee40))
* **admin:** return 422 for malformed AI model selections ([2512575](https://github.com/pentacore/media-manager/commit/25125756224da9f8abcd7a5b579343a07c1bc7da))
* **ai:** fall back to the config title model when auto cannot resolve ([480be80](https://github.com/pentacore/media-manager/commit/480be804a2853e2403c063219df05f96936513fe))
* **ai:** forget scoped instances after each in-process browser request ([6c915d8](https://github.com/pentacore/media-manager/commit/6c915d8b6d5bcca89fb949c7f9ff4b61c41751a0))
* **ai:** keep reasoning unchanged on upgrade for providers that never got it ([dbd0889](https://github.com/pentacore/media-manager/commit/dbd0889eee03b1569dfa2635136b2e9c573cf682))
* **ai:** map failover reasoning for the provider default model ([bcd9be6](https://github.com/pentacore/media-manager/commit/bcd9be64105e1c30e573f06d45dd12fd8e2dc4d5))
* **ai:** show the default provider for legacy rows without one ([be36a06](https://github.com/pentacore/media-manager/commit/be36a06f04373fb2d741ac1c3280ac4af0c8e6a0))
* **bazarr:** name the case in the Media Advisor retry confirmation ([d0afe2e](https://github.com/pentacore/media-manager/commit/d0afe2e1b3b118e8724412bc31e9bce8ca14435b))
* **chat:** lock the model picker until the conversation's override is known ([3d3705f](https://github.com/pentacore/media-manager/commit/3d3705fb007380f489271d68be1da14e21e0486e))
* **frontend:** settle the confirm dialog on unmount and drop the duplicate description ([ba77a1c](https://github.com/pentacore/media-manager/commit/ba77a1c78d7b0a326ddc3f33d05abd5d1b5771fb))
* **pricing:** clear stale reasoning levels when a feed marks a model unsupported ([b13a9a6](https://github.com/pentacore/media-manager/commit/b13a9a6b4de3e0f7c7c9fd1374b9219a80407df9))


### Features

* **admin:** add the AI Models page ([5703af1](https://github.com/pentacore/media-manager/commit/5703af1b0b2b50f590d91184e7ec903afe70521e))
* **admin:** add the AI Models settings endpoint ([545a547](https://github.com/pentacore/media-manager/commit/545a5478a47ebccc01407fcb4a1074009f8659c9))
* **ai:** add AI task model selections table ([4015b3c](https://github.com/pentacore/media-manager/commit/4015b3c79f75e9565c9df4dcef9fbdd5092e5653))
* **ai:** migrate saved model settings to task selections ([6156a69](https://github.com/pentacore/media-manager/commit/6156a6924464b8e0d59e96b2cb6b3780eb850ec6))
* **ai:** resolve task model and reasoning selections ([fc01e26](https://github.com/pentacore/media-manager/commit/fc01e26393a14dd6d87ca50557089bcd64207844))
* **ai:** send per-task reasoning translated for each provider ([82c299c](https://github.com/pentacore/media-manager/commit/82c299c6e4e9b15166e20e8c1a6322b7168f5baa))
* **chat:** let a conversation override its model and reasoning ([64e56ec](https://github.com/pentacore/media-manager/commit/64e56ec1f0efaf64b8eb748fe2ff4ed4328f33bb))
* **chat:** let chat templates preset a model and reasoning level ([aa36194](https://github.com/pentacore/media-manager/commit/aa36194f81e53e0efdea7dcc2916dce58d679d41))
* **chat:** pick a model and reasoning level per conversation ([7d13a04](https://github.com/pentacore/media-manager/commit/7d13a04f31013bc6c2b8b13a8f9bd08fa87d5e23))
* **chat:** record the reasoning level behind each answer ([e0ab5b6](https://github.com/pentacore/media-manager/commit/e0ab5b6157f032e5cd3193dee99f376e822c5e69))
* **frontend:** ask with a shared confirm dialog on the admin pages ([df9d1f1](https://github.com/pentacore/media-manager/commit/df9d1f1a10d6041c3c8b85f24154f2ca99dbdca1))
* **frontend:** finish moving confirmations to the shared dialog and ban confirm() ([c345b4b](https://github.com/pentacore/media-manager/commit/c345b4b3c55b60b6c857a51b149f4157997777c0))
* **library:** confirm grab-queue, history and SABnzbd actions in the app dialog ([a717505](https://github.com/pentacore/media-manager/commit/a717505677b7085798bca432ebbbda9b1cbf56e5))
* **pricing:** record model reasoning capabilities from the feeds ([ab6e12f](https://github.com/pentacore/media-manager/commit/ab6e12f780b9b899f442f712a0f3868bc7f4a2df))

## [1.35.2](https://github.com/pentacore/media-manager/compare/v1.35.1...v1.35.2) (2026-10-06)


### Bug Fixes

* **actions:** say whether a payload id is missing or malformed ([8b264d7](https://github.com/pentacore/media-manager/commit/8b264d72a8ac75bbcc4a97c783eb3346b9009d7d))
* **ai-prices:** cap bulk edit/delete selections at 500 ids ([c5435a4](https://github.com/pentacore/media-manager/commit/c5435a470970de310328c515c963e2ac1afbe074))
* **ai-prices:** let a whole-catalog select-all through the bulk cap ([b4625c0](https://github.com/pentacore/media-manager/commit/b4625c028792aacc704283c990e2390e634403dc))
* **ai:** keep the price-refresh time box through a failover and report partial verifier writes ([16bd709](https://github.com/pentacore/media-manager/commit/16bd709b17070f5e88b132109be13a6e92f956de))
* **ai:** stop the verifier tally from double-counting after a late failure ([e6d9d93](https://github.com/pentacore/media-manager/commit/e6d9d9336cffb638fe2c9671ef10cad2564e8def))
* **arr:** never read a write answered with a login page as success ([a098ba2](https://github.com/pentacore/media-manager/commit/a098ba26c069bcabfda6624e894b55c98840d192))
* **audit:** audit AI price bulk edits and deletes per row ([c739854](https://github.com/pentacore/media-manager/commit/c739854ad6d91d28685cfe06d42a0c7d23380e03))
* **audit:** commit role changes, deletes and Emby unlinks with their audit row ([e3cb98b](https://github.com/pentacore/media-manager/commit/e3cb98b7f4621d45401bc979e294a9a45790acda))
* **emby:** refuse a login page in place of system info ([b244feb](https://github.com/pentacore/media-manager/commit/b244feb61a2840ce7ba43b4e9b04a4ea5aa24b61))
* **health:** store a fixed sentence for an HTTP health failure ([92ea6b8](https://github.com/pentacore/media-manager/commit/92ea6b85aba82f1fd295263efdfff417c7e6ad45))
* **jobs:** keep the anime sync and the AI price refresh inside their timeout ([7b1b303](https://github.com/pentacore/media-manager/commit/7b1b303a9d522d0d7c5d54fd7bfd05401e3742dc))
* **library:** word an unconfirmed arr write as unknown, not refused ([cfb490f](https://github.com/pentacore/media-manager/commit/cfb490fc17e0a69c0ed1ef5aaa04fc49641027cc))
* **prowlarr:** report an unconfirmed grab as unknown, not refused ([f51be13](https://github.com/pentacore/media-manager/commit/f51be13662105d302ce713101a9a43b2eded0094))
* **prowlarr:** treat a 200 that is not JSON data as an upstream failure ([725723a](https://github.com/pentacore/media-manager/commit/725723a31141aa790d6d08f418feb47488ba8153))
* **search:** catch only upstream failures in the fallback searches ([b03463d](https://github.com/pentacore/media-manager/commit/b03463db2fcb8b886789cefee87d5e2c0355db84))
* **whisparr:** retry a login-page outage like Sonarr and Radarr ([fef2105](https://github.com/pentacore/media-manager/commit/fef2105a9727677a971802a9a839cc62b212934b))

## [1.35.1](https://github.com/pentacore/media-manager/compare/v1.35.0...v1.35.1) (2026-10-06)

# [1.35.0](https://github.com/pentacore/media-manager/compare/v1.34.0...v1.35.0) (2026-10-06)


### Bug Fixes

* **anime:** judge season 0 (Specials) at series level ([6cc79c4](https://github.com/pentacore/media-manager/commit/6cc79c450147150f59c15052e9c03b8a7450e05f))
* **anime:** keep a connection in use after a per-item 4xx in the library overlay ([4dd7add](https://github.com/pentacore/media-manager/commit/4dd7add64f63b94a203210aa593e4ef8f6c63f2e))
* **anime:** keep Monitor retryable after a refusal and label requested cards ([b5f0e96](https://github.com/pentacore/media-manager/commit/b5f0e960e1a606d17864ceb665e2deb193c8226b))
* **sonarr:** bust the cache when a monitor_season search fails ([4d6e605](https://github.com/pentacore/media-manager/commit/4d6e605732fa3db00a0428cc6c8070d17c5cc5a6))


### Features

* **actions:** add monitor_season action for Sonarr ([ff8d6f5](https://github.com/pentacore/media-manager/commit/ff8d6f55c6b65dd3bc534357996dcbf565e36921))
* **anime:** flag owned seasonal entries that Sonarr or Radarr does not monitor ([ab09897](https://github.com/pentacore/media-manager/commit/ab098970c173c1ed6e0df4275bd949b293d3d77e))
* **anime:** load seasonal entries in their own deferred group ([43717bb](https://github.com/pentacore/media-manager/commit/43717bb6c68a05b622e6c79c57a5ac241f2b64e4))
* **anime:** monitor, open and external links on seasonal anime cards ([62c3f12](https://github.com/pentacore/media-manager/commit/62c3f12e0e65d3de03d7669d9d480d63a47a4121))
* **anime:** store the TVDB season of each anime mapping ([866d2c3](https://github.com/pentacore/media-manager/commit/866d2c3ec8e5463faf9812528aaef33f0da1a6fb))
* **library:** add a monitor-season library action endpoint ([81ca6a1](https://github.com/pentacore/media-manager/commit/81ca6a102215eea18a86fb74f6638329831a6be4))
* **library:** name the Seasonal Anime page in action reasons ([9c12db5](https://github.com/pentacore/media-manager/commit/9c12db57fa296e629f872b9064455d368bdbd857))


### Performance Improvements

* **anime:** look up library monitoring concurrently ([70f8562](https://github.com/pentacore/media-manager/commit/70f856220093cacd40a6f3a353c4c187ece61201))
* **arr:** stop pooled reads after a batch fails entirely on transport ([eeba13e](https://github.com/pentacore/media-manager/commit/eeba13e75f3054d93c2d6e09d0268cedf8cddf33))

# [1.34.0](https://github.com/pentacore/media-manager/compare/v1.33.1...v1.34.0) (2026-10-05)


### Bug Fixes

* **chat-templates:** drop stale ledger parts and clarify the help copy ([c3c0b32](https://github.com/pentacore/media-manager/commit/c3c0b3245283e4eb7eb6a1e849f0b91f74273a7a))


### Features

* **chat-templates:** explain templates in the editor and switch preview mode ([210e78e](https://github.com/pentacore/media-manager/commit/210e78ec9a5df9553b29ba261331f22379bb630d))
* **chat-templates:** insert variables from a ledger beside the message ([2f42ee6](https://github.com/pentacore/media-manager/commit/2f42ee67e35e9b1886b46f98c4dc5b2515050638))
* **chat-templates:** preview with example values or placeholder names ([f9d20a8](https://github.com/pentacore/media-manager/commit/f9d20a8beb282cbd89519b074356faa112e01ae7))

## [1.33.1](https://github.com/pentacore/media-manager/compare/v1.33.0...v1.33.1) (2026-10-05)


### Performance Improvements

* **replacement:** run one release search per escalation ([5bb7e8a](https://github.com/pentacore/media-manager/commit/5bb7e8a15f255d050c45daa9e5d06cba21ae6605))

# [1.33.0](https://github.com/pentacore/media-manager/compare/v1.32.1...v1.33.0) (2026-10-05)


### Bug Fixes

* **actions:** tell a missing executor id apart from an invalid one ([780d39b](https://github.com/pentacore/media-manager/commit/780d39b01ba955fafb7ba6fc24ef0f018aef2bd1))
* **ai:** bound number template defaults to the fill-time range ([311cfde](https://github.com/pentacore/media-manager/commit/311cfdeb63965681df521697132721086c849a39))
* **ai:** run the template primary action on enter and close the chat sheet on template links ([7caf939](https://github.com/pentacore/media-manager/commit/7caf93980d2a3e00e1c28e5b429412b9dd99d462))
* **ai:** stamp template last use without touching updated_at ([d655d94](https://github.com/pentacore/media-manager/commit/d655d94d006821c930bae1e4a83defc1ede7bafc))
* **ai:** start the template preview on mount instead of during setup ([04b7c50](https://github.com/pentacore/media-manager/commit/04b7c50267c634b384f3303f78d91cf2d3ee3da9))
* **ai:** surface stale-template errors and drop late renders in the fill dialog ([f2f28b0](https://github.com/pentacore/media-manager/commit/f2f28b08ea58f47f1242af363e53dbd37970eab7))
* **ai:** word a non-string decision tool argument in the tool's own terms ([aaca139](https://github.com/pentacore/media-manager/commit/aaca1399a463d8d8d33637548260a92efcbe464a))
* **connections:** use findActive() for the remaining first-active-connection lookups ([46bcffa](https://github.com/pentacore/media-manager/commit/46bcffacd285f54194fb4e53df11fe116cca5a70))


### Features

* **ai:** add chat template editor with live variables and preview ([0ec2566](https://github.com/pentacore/media-manager/commit/0ec2566bbeace31265a7509ca4690635c2975a7e))
* **ai:** add chat template model and variable types ([f8e1e43](https://github.com/pentacore/media-manager/commit/f8e1e4358399f628ae47eeda1d22fef91a34b81c))
* **ai:** add chat template options, library search, preview and render endpoints ([7b4cc5b](https://github.com/pentacore/media-manager/commit/7b4cc5b1adf8004fa4c315f7482512fd3b314bfc))
* **ai:** apply chat templates from the assistant ([069db3f](https://github.com/pentacore/media-manager/commit/069db3f7fb1653d0c180269225cb516f6651fc68))
* **ai:** cross-check chat template bodies against variable settings ([8c369d3](https://github.com/pentacore/media-manager/commit/8c369d347d3bcab3e91ff7efc59f9d1d298304d7))
* **ai:** manage chat templates ([4156075](https://github.com/pentacore/media-manager/commit/415607539d5c1642799708ddd83f3671ecc475cf))
* **ai:** parse chat template placeholders ([e159b5f](https://github.com/pentacore/media-manager/commit/e159b5f1ceb676d905a6b387528c79211f137499))
* **ai:** render chat templates against the active library ([15c37be](https://github.com/pentacore/media-manager/commit/15c37be6dbe546bb661cf7e988de928c3242ec18))


### Performance Improvements

* **actions:** read the Whisparr library list once per request when describing ([b2f5864](https://github.com/pentacore/media-manager/commit/b2f5864499611260037b7e79bc793077eb05e88a))

## [1.32.1](https://github.com/pentacore/media-manager/compare/v1.32.0...v1.32.1) (2026-10-04)


### Bug Fixes

* **actions:** retry a 200-that-isn't-JSON upstream read instead of failing it permanently ([cbcdbee](https://github.com/pentacore/media-manager/commit/cbcdbee6077590057150d0b986773c4ed21144a5))
* **ai:** sanitize stored agent failure summaries and usage error messages ([16d9b32](https://github.com/pentacore/media-manager/commit/16d9b322eeb4a58a0addcde075a9789a79a10c46))
* **arr:** treat a 200 read that is not JSON data as an outage, not an empty list ([09deb58](https://github.com/pentacore/media-manager/commit/09deb581191fb37336726552ef8c59fb1e412222))
* **audit:** record action-rule changes and AI usage price assignments ([730cb17](https://github.com/pentacore/media-manager/commit/730cb17ec28a8e4fc2745743ce8d0f703a8b5847))
* **audit:** record Emby account links and imports ([2d23255](https://github.com/pentacore/media-manager/commit/2d2325550c5c9f685996eadd5326b744d83e2562))
* **chat:** match a stored attachment name literally in the orphan sweep ([7e23de3](https://github.com/pentacore/media-manager/commit/7e23de355a52ddecac64af2f1e544c45f8fba930))
* **health:** sanitize the stored and broadcast health message ([52d002c](https://github.com/pentacore/media-manager/commit/52d002cd3c6583e21625eaed20c8b84084863174))
* **jobs:** give every queued job a timeout below the worker's and prune uploads on maintenance ([1db764d](https://github.com/pentacore/media-manager/commit/1db764dfcc1bdd472ec1ec89d2f1a73c21c619d3))
* **library:** pin Grab-queue force grab and manual import to the rows' connection ([f242778](https://github.com/pentacore/media-manager/commit/f242778d5ef938438d62a191ae6d55ec6408170b))
* **sabnzbd:** honour the queue position SABnzbd returns for a priority change ([721df9d](https://github.com/pentacore/media-manager/commit/721df9d90a6c7c9dc33a4413d3d9ee8bba474e32))
* **sabnzbd:** treat a refused or non-JSON read as a failure, not an empty queue ([ae7f7a9](https://github.com/pentacore/media-manager/commit/ae7f7a9a0aefaac75d136e1efaa154c0ff7432f2))
* **settings:** save pools, model prices and notification destinations with their audit row ([3983bcc](https://github.com/pentacore/media-manager/commit/3983bcc3d99fe4696ec5a9dc999c4165b4fed81e))
* **settings:** save settings and their audit row in one transaction ([ef6fbba](https://github.com/pentacore/media-manager/commit/ef6fbbaac134b9e7f92a5f648807c47e21ac5393))
* **subtitles:** never prune an upload row whose file is still staged ([ef4b8be](https://github.com/pentacore/media-manager/commit/ef4b8be57bb7948ca0b87dad541d20b2a5c7b100))
* **users:** audit an invite before its email and report a failed send ([cdbb9cd](https://github.com/pentacore/media-manager/commit/cdbb9cdabe1fc70f9aab3a601380a4fb4fe1879d))

# [1.32.0](https://github.com/pentacore/media-manager/compare/v1.31.3...v1.32.0) (2026-10-02)


### Bug Fixes

* **actions:** close the final-review gaps in lost-worker and stale-approved recovery ([f935657](https://github.com/pentacore/media-manager/commit/f9356576cc15d7e10885fc75401e9256251b7d42))
* **actions:** count only dispatches that acquire their lock, and stop marking never-started rows indeterminate ([6f43094](https://github.com/pentacore/media-manager/commit/6f43094e48ee1057bd142b5af1fe41b402d8a2d5))
* **actions:** fail a lost-worker re-delivery for reconciliation instead of re-running it ([21203c0](https://github.com/pentacore/media-manager/commit/21203c0f03d1e6ad0fc87215c9ce1d639a2ae9f9))
* **actions:** keep replace_media_file out of the lost-worker resume allow-list and log/record the cause in failed() ([f31d0d9](https://github.com/pentacore/media-manager/commit/f31d0d9204d6bc2cf6193286e32a271a5bf87a06))
* **actions:** let programming errors surface from the activity observer ([aa79cb0](https://github.com/pentacore/media-manager/commit/aa79cb0af716965a6d4f486642cc4d9d5c06e7d7))
* **actions:** re-dispatch approved requests whose execution job was lost ([9f81853](https://github.com/pentacore/media-manager/commit/9f818536c55a34711551c6f340dbeda2178683f0))
* **actions:** write action activity rows and broadcasts only after commit ([428bc0d](https://github.com/pentacore/media-manager/commit/428bc0d9b6c047d6cd2994d94c8e94f82a646748))
* **arr:** read Radarr and Whisparr items uncached before an executor PUTs them back ([7311419](https://github.com/pentacore/media-manager/commit/7311419865d9f701091c9e68ebbdf23f07eb56ec))
* **emby:** fold or dispatch a manual library refresh under one lock ([d66f4d4](https://github.com/pentacore/media-manager/commit/d66f4d4cdf7fa1ef457d58664e8a3eaa6c19f5f8))
* **library:** file a delete and its audit row in one transaction ([11576df](https://github.com/pentacore/media-manager/commit/11576df024e599baacc68414af77a9e7195aa75f))
* **library:** pin Grab-queue removal to the connection its rows came from ([7e279c5](https://github.com/pentacore/media-manager/commit/7e279c5adb969bc8635aeacad97774be7d753919))
* **library:** refuse episode requests whose episodes are not the series' ([1de2b97](https://github.com/pentacore/media-manager/commit/1de2b977285ebc77933ae44315d31088d3536f97))
* **library:** reset the Grab-queue selection when the rendered connection changes ([1a64ac5](https://github.com/pentacore/media-manager/commit/1a64ac5ad78aeb7e4309a963690a857a3494209b))
* **media:** pin single series and movie deletes to the page's connection ([2b7cd56](https://github.com/pentacore/media-manager/commit/2b7cd562d75940903ab76557c2366fc8826cf853))
* **schedule:** assert the Bazarr schedule's cron expression directly ([bcb538b](https://github.com/pentacore/media-manager/commit/bcb538bc311160af5009ca0c8b35457cc1478307))
* **sonarr:** read the series uncached before an executor PUTs it back ([6163478](https://github.com/pentacore/media-manager/commit/616347866078e434ede56cbde27652d7ae1c1a22))
* **sonarr:** refuse episode ids that are not episodes of the request's series ([7d6bc60](https://github.com/pentacore/media-manager/commit/7d6bc60cd35bf82bc19a00b45eedb2d1e8ffc471))


### Features

* **actions:** mark a deliberate transient retry on the executing request ([91c042c](https://github.com/pentacore/media-manager/commit/91c042cda10b355f38a42afb883ab42a762fd8a5))
* **emby:** log each trigger folded into a waiting library scan ([3c250b1](https://github.com/pentacore/media-manager/commit/3c250b129fce543534326f1ba670fe466b7b8523))

## [1.31.3](https://github.com/pentacore/media-manager/compare/v1.31.2...v1.31.3) (2026-10-02)


### Bug Fixes

* **actions:** keep the abort message when a pinned connection was deleted ([b127af8](https://github.com/pentacore/media-manager/commit/b127af8493f1de684734d7981a086827d3aea195))
* **actions:** store sanitized failure messages on action requests ([a1ee8bb](https://github.com/pentacore/media-manager/commit/a1ee8bb68c2e0f9c9c0d310df7274d0a9b14bb5e))
* **admin:** sanitize upstream errors in connection and indexer tests ([9c03bbe](https://github.com/pentacore/media-manager/commit/9c03bbe56bf80dbfb15755b188718c54229ccf6b))
* **auth:** gate activity log, statistics and service health behind manage-library ([e4b40bf](https://github.com/pentacore/media-manager/commit/e4b40bfc0bf423f45bc9793ec94201ca5d51f33b))
* **auth:** gate every subtitle page behind manage-library ([0e2440b](https://github.com/pentacore/media-manager/commit/0e2440ba396f227247297be0d61cc151a58d257f))
* **auth:** limit a viewer's dashboard feed to their own activity ([ac79877](https://github.com/pentacore/media-manager/commit/ac798777146927e4c6edfc9cefc29488ea756fba))
* **errors:** keep URL hosts and redact Windows paths in upstream error text ([fc78544](https://github.com/pentacore/media-manager/commit/fc78544c608d43a58066d7359c35fdb136d8b5e2))
* **library:** only mark history rows failed that were rendered as grabs ([2b60f1c](https://github.com/pentacore/media-manager/commit/2b60f1cfceb2178dc53cfed75d9c6232458bf4cc))
* **library:** stop echoing raw arr errors and paths on the grab queue ([27fb5c8](https://github.com/pentacore/media-manager/commit/27fb5c88c86e9b5393325b4a6d4729496d10a792))
* **radarr:** show an outage instead of an empty library on movie pages ([b6f698a](https://github.com/pentacore/media-manager/commit/b6f698a5ba0d78d07dd9b8ac39bc2b4219bf48d5))
* **seerr:** keep the request lock for a cancel's worst case ([6d47a65](https://github.com/pentacore/media-manager/commit/6d47a65de46921b154a513e3888a7b61dc409d87))
* **seerr:** sanitize upstream error text in request and discover responses ([3f038de](https://github.com/pentacore/media-manager/commit/3f038defb23f5b61df02ad3ca8fa9a3d4f865380))
* **seerr:** serialise request cancel with approvals and never retry a delete ([c05cd0c](https://github.com/pentacore/media-manager/commit/c05cd0cd36381dc980fe300259138402b6eb8daf))
* **sonarr:** show an outage instead of an empty library on series pages ([7f963ba](https://github.com/pentacore/media-manager/commit/7f963ba1c179de91416fa0ece0171177225d52de))
* **webhooks:** drop the stale Bazarr match.unhandled baseline entries ([3e113ca](https://github.com/pentacore/media-manager/commit/3e113ca02eef50f0df410ff0f14ae303bc0c9756))
* **webhooks:** return 404 for Bazarr on the generic webhook endpoint ([2f5e380](https://github.com/pentacore/media-manager/commit/2f5e380be8eaa00c6f2ca7d8e442c7e09b217b7d))

## [1.31.2](https://github.com/pentacore/media-manager/compare/v1.31.1...v1.31.2) (2026-10-02)


### Bug Fixes

* **auth:** render the two-factor challenge page ([2ef31d0](https://github.com/pentacore/media-manager/commit/2ef31d049960351f4b8d0d1614cb20f633a13a40))
* **phpstan:** clear findings from phpstan 2.2.16 ([314d67a](https://github.com/pentacore/media-manager/commit/314d67ae39e9da32f2f6ac4e2eb3a7a031c2432f))

## [1.31.1](https://github.com/pentacore/media-manager/compare/v1.31.0...v1.31.1) (2026-10-01)


### Bug Fixes

* **bazarr:** retry capability discovery instead of disabling every operation ([453430c](https://github.com/pentacore/media-manager/commit/453430c869fe1ffec79b3b15968aa856030adab7))

# [1.31.0](https://github.com/pentacore/media-manager/compare/v1.30.1...v1.31.0) (2026-10-01)


### Bug Fixes

* **actions:** keep long reject reasons from breaking the activity log ([c0ea5dd](https://github.com/pentacore/media-manager/commit/c0ea5dd633eb18a59fc527406f6e73384750fa9b))
* **bulk:** bound bulk runs by a time budget and stop retrying an unreachable upstream ([0d8854e](https://github.com/pentacore/media-manager/commit/0d8854e46935f989dc7ae3742c5161cf7f768bd9))
* **bulk:** freeze the selection while a run is in flight and keep bulk UI honest ([fab7f12](https://github.com/pentacore/media-manager/commit/fab7f126dc3765284af3f881bb6ca73108ffe9ec))
* **bulk:** keep the time budget hard and cut descriptions by character ([7eacfa1](https://github.com/pentacore/media-manager/commit/7eacfa1221380a1abff6bc0b10f8afa571768c3e))
* **library:** address grab-queue bulk review findings ([2294b30](https://github.com/pentacore/media-manager/commit/2294b30a5c5812047a2835d99ca5a548efc3491d))
* **sabnzbd:** close review gaps in the bulk slot actions ([2e136a5](https://github.com/pentacore/media-manager/commit/2e136a510ad5fc483466a35a4aee97b8c4f87f08))
* **whisparr:** describe Whisparr actions only on their pinned connection ([ed6a376](https://github.com/pentacore/media-manager/commit/ed6a376e86b5dfcd61772daa33b880b65ad19314))
* **whisparr:** treat non-JSON reads and profile outages as errors, expose rejection reasons ([5b05302](https://github.com/pentacore/media-manager/commit/5b05302582b0de815fa345a080352fa0d64027b4))


### Features

* **actions:** add a bulk runner that fans out through the single-item path ([587dd00](https://github.com/pentacore/media-manager/commit/587dd003a2e8c1b4e0131f1234534f1769d06672))
* **actions:** approve or reject Action Queue requests in bulk ([59573f6](https://github.com/pentacore/media-manager/commit/59573f6166005388838398575318d8b61cd3ad87))
* **ai:** look up add options and start indexer searches from chat ([7a32754](https://github.com/pentacore/media-manager/commit/7a327548cfc43b990dcd3fb224322df4107e661f))
* **library:** add the Sonarr and Radarr bulk action endpoint ([cf1d139](https://github.com/pentacore/media-manager/commit/cf1d1392eb252a10064b5e25b1a589d6b62e3cd2))
* **library:** remove or blocklist many Grab-queue items per service ([efb843a](https://github.com/pentacore/media-manager/commit/efb843a5c8073e8c217de483bfe20563e40e2fe5))
* **library:** select series and movies and act on them in bulk ([cd685d0](https://github.com/pentacore/media-manager/commit/cd685d07a1d3cf979c7089eedc18ce002f0503fd))
* **sabnzbd:** pause, resume and delete many queue slots at once ([10bc7fc](https://github.com/pentacore/media-manager/commit/10bc7fcacdd4a39e4fdb2bc3744d683cb610f3d2))
* **settings:** add a per-user Whisparr poster blur and a blur-capable poster ([72e593b](https://github.com/pentacore/media-manager/commit/72e593b34eff27d053f2eaa5eca4eac501ec4d03))
* **whisparr:** add the admin-only Whisparr library and title pages ([8cdf377](https://github.com/pentacore/media-manager/commit/8cdf3773113b15a9fb09d2b8609f213c9ba9f50f))
* **whisparr:** add the pinned whisparr_search action type ([57858e9](https://github.com/pentacore/media-manager/commit/57858e9a5699e1f70379463f71befdbcc5f35a37))
* **whisparr:** bulk monitor, re-profile, search and delete from the library ([a4f0ea6](https://github.com/pentacore/media-manager/commit/a4f0ea68b0567932bc23d21b832b99e6f7d7bf73))
* **whisparr:** monitor, re-profile, search and delete from the title page ([8e885c5](https://github.com/pentacore/media-manager/commit/8e885c5086ce3234e1cdb0d54031dbb27741fa00))
* **whisparr:** present v2 sites and v3 movies as one row shape ([530bd96](https://github.com/pentacore/media-manager/commit/530bd96381e74aca91c4bcc64e571c3951eccb1d))

## [1.30.1](https://github.com/pentacore/media-manager/compare/v1.30.0...v1.30.1) (2026-10-01)


### Bug Fixes

* **admin:** keep long catalog model ids inside the picker dialogs ([2a840d4](https://github.com/pentacore/media-manager/commit/2a840d434d82bfc210a9a78d147a79e876c035ef))

# [1.30.0](https://github.com/pentacore/media-manager/compare/v1.29.0...v1.30.0) (2026-10-01)


### Bug Fixes

* **activity-log:** clear the new audit rows counter when a filter changes ([3f0eedc](https://github.com/pentacore/media-manager/commit/3f0eedcf6e182f0d166d94caab49a001125f3cfa))
* **ai-prices:** audit price rows created by a catalog bulk add ([03896fd](https://github.com/pentacore/media-manager/commit/03896fde0a86035875e7185ae12f6ea69fa7eb35))
* **audit:** audit Bazarr connection saves that only change the mapping ([36a1ee0](https://github.com/pentacore/media-manager/commit/36a1ee070fc32155b1c9d08bb189857aec8a7e0d))
* **audit:** record queue removals against their Sonarr or Radarr connection ([6a0b0c6](https://github.com/pentacore/media-manager/commit/6a0b0c6984236da49855895c125d9240c0db6318))
* **downloads:** surface poll outages, guard history paging and retry double-posts ([470fea9](https://github.com/pentacore/media-manager/commit/470fea9d49834f4c9ef918390aff2e8824f2ec58))
* **emby:** treat a non-list user answer as an error and tolerate bad dates ([9c2d8be](https://github.com/pentacore/media-manager/commit/9c2d8bea5abdae0b9bb95ae5ac75f465bda55142))
* **library:** scope the history title assertion instead of reshaping the row ([089c9e3](https://github.com/pentacore/media-manager/commit/089c9e3d7be3a1f4c10842076b7ff69920579b9a))
* **prowlarr:** key indexer search rows by indexer and release ([89161bf](https://github.com/pentacore/media-manager/commit/89161bf8bb388fa7d586e2f01a91b4c892afbc3c))
* **prowlarr:** redact indexer info urls and flag lost grab responses ([f809adb](https://github.com/pentacore/media-manager/commit/f809adbecff6609e57bc5c1b542e6de5674cb296))
* **sabnzbd:** honour status false on queue pause, resume and delete ([0d4120d](https://github.com/pentacore/media-manager/commit/0d4120dd8eba4e4f29f3caaca2a3ff31821ed48f))
* **sabnzbd:** strip filesystem paths from history failure text ([f214e3f](https://github.com/pentacore/media-manager/commit/f214e3fb9ace9c10005b6f22f94501e39266a4b3))
* **search:** drop only secret query parameters from Prowlarr info links ([5b7d95b](https://github.com/pentacore/media-manager/commit/5b7d95b064b066c841f9d74faa3ea1ac564ea2ba))


### Features

* **audit:** add an admin-only audit category to activity logs with its own retention ([f968641](https://github.com/pentacore/media-manager/commit/f968641d58117bda3859fa68f9568a4227cc90d2))
* **audit:** add the Audit category filter and masked change details to the Activity log ([a1aa484](https://github.com/pentacore/media-manager/commit/a1aa48458f1fd10d95d6181989900be45ae31e05))
* **audit:** add the AuditLogger with secret masking and settings snapshots ([68f471e](https://github.com/pentacore/media-manager/commit/68f471e9da6d32a3f6919ea84100cf67b40e9974))
* **audit:** keep the actor's name on audit rows after account deletion ([fe84774](https://github.com/pentacore/media-manager/commit/fe84774a99fb3f10fef49f02b5971d3c89d6c974))
* **audit:** record admin settings saves and AI pricing changes with masked diffs ([910ff52](https://github.com/pentacore/media-manager/commit/910ff522c07b96246a44e0ef6315648cfc98e0fd))
* **audit:** record user, invite, connection, Emby unlink and requested delete changes ([b5b554d](https://github.com/pentacore/media-manager/commit/b5b554dbd81e126f1622e1fa94f534685adaa628))
* **audit:** show audit rows to admins only across the log, export, dashboard, AI tools and broadcasts ([86a36a2](https://github.com/pentacore/media-manager/commit/86a36a250d1606b57026d8ed3aabe985a2d1ed44))
* **emby:** add an admin library refresh and owner-checked played state toggles ([d74387e](https://github.com/pentacore/media-manager/commit/d74387e2d4206d167f2fa1af60e9b88e96dccb5a))
* **emby:** add library refresh, played toggles and the Emby users list to the Emby pages ([85a2fd4](https://github.com/pentacore/media-manager/commit/85a2fd43a9019d0ced17f1c06563672095e4bc35))
* **emby:** list Emby users on User Links and let admins link from the list ([038f6ec](https://github.com/pentacore/media-manager/commit/038f6ec1d985f6e345d0fa01606e79ef4069508e))
* **library:** add Sonarr and Radarr history tabs with paging and mark failed ([6d68fcb](https://github.com/pentacore/media-manager/commit/6d68fcb8be00bf27faa86a2d9e57f4c981024e56))
* **library:** page Sonarr and Radarr history per service and let admins mark grabs failed ([3efc4aa](https://github.com/pentacore/media-manager/commit/3efc4aac5bca4f9ae6b6e4880aa9581d3cfd9fe4))
* **prowlarr:** link the indexer search in the nav and let admins grab releases ([0a168ff](https://github.com/pentacore/media-manager/commit/0a168ff641e663ec19fd79e66c20c49743624300))
* **sabnzbd:** add speed limit, paged history, retry and delete for admins ([74feeae](https://github.com/pentacore/media-manager/commit/74feeaeb52414fa9bc7ed5d990e456c120a159be))
* **sabnzbd:** add the speed limit control and a paged history with retry and delete ([1ff5f01](https://github.com/pentacore/media-manager/commit/1ff5f01d73abb51193b6c2548a1f1e671c268afe))

# [1.29.0](https://github.com/pentacore/media-manager/compare/v1.28.0...v1.29.0) (2026-10-01)


### Features

* **admin:** bulk edit and delete AI model prices ([17b1a47](https://github.com/pentacore/media-manager/commit/17b1a47da3046a596f8ec8089d0be85bebb0f603))

# [1.28.0](https://github.com/pentacore/media-manager/compare/v1.27.0...v1.28.0) (2026-10-01)


### Bug Fixes

* **admin:** explain a stale catalog pick saved as manual ([03bc3f0](https://github.com/pentacore/media-manager/commit/03bc3f0f04214a066df13d36ac6a6a2472fceaf9))
* **admin:** keep bulk catalog picks when the catalog is down ([0236cca](https://github.com/pentacore/media-manager/commit/0236cca23a58c7109139a6cae1806e2742a99579))
* **admin:** reload the catalog list each time the bulk dialog opens ([ed25342](https://github.com/pentacore/media-manager/commit/ed25342825158d270e0c3c5d2b16deffe51b677a))
* **admin:** tidy the catalog picker and add price form ([9f6ebc9](https://github.com/pentacore/media-manager/commit/9f6ebc9c22b75419800b34e12759ca2a7ee6183b))
* **ai-prices:** link the uncovered-provider message to AI settings ([0d3043c](https://github.com/pentacore/media-manager/commit/0d3043cdf6805e36ee26d369a08076e11018ce93))
* **pricing:** fingerprint the catalog cache key with the xai key state ([171bbb5](https://github.com/pentacore/media-manager/commit/171bbb5361549623eaa28451da8bcef3b935654c))
* **pricing:** load the catalog picker slice safely ([6968dec](https://github.com/pentacore/media-manager/commit/6968decc07f298f67573b2958336c42954fa2690))
* **pricing:** only count feeds that could cover a provider as an outage ([d928f6a](https://github.com/pentacore/media-manager/commit/d928f6a86fcf4ae1de8dfca3790b2486869ed779))


### Features

* **admin:** add models in bulk from the pricing catalog ([9644d19](https://github.com/pentacore/media-manager/commit/9644d19651f70d4d836bd6b27528fbccf0be0e8d))
* **admin:** bulk add picked catalog models as synced prices ([fa89ee2](https://github.com/pentacore/media-manager/commit/fa89ee25bca7f808149e9fc80103322830861f69))
* **admin:** keep feed provenance for an unedited catalog pick ([6336753](https://github.com/pentacore/media-manager/commit/6336753cb921ba8a4e6d0d709b7f79e8f549a8bc))
* **admin:** pick a catalog model inside the add price form ([6933e60](https://github.com/pentacore/media-manager/commit/6933e60bdfa96ab78694d72f921f726c72791334))
* **admin:** serve addable catalog models per provider ([d9b9f9a](https://github.com/pentacore/media-manager/commit/d9b9f9a47e76233364756dcc6bc1a710e664dd43))
* **pricing:** browse addable catalog models per provider ([cbdc288](https://github.com/pentacore/media-manager/commit/cbdc288445e19a023d1f6d78bcc8520b3c3d8aa1))
* **pricing:** let an admin's explicit catalog pick create rows ([611f7ac](https://github.com/pentacore/media-manager/commit/611f7acec0d97ea6d8fb6cd803e7fe871de867d9))

# [1.27.0](https://github.com/pentacore/media-manager/compare/v1.26.0...v1.27.0) (2026-09-30)


### Bug Fixes

* **actions:** describe the new arr actions only on their pinned connection ([68daa05](https://github.com/pentacore/media-manager/commit/68daa053b26cc2ff68881278c1a1f90bf8d1ba58))
* **actions:** keep the grab release guid out of the browser and the executor result ([a02d9ab](https://github.com/pentacore/media-manager/commit/a02d9ab98ba5d091fcce3b39368b8cdd32482c01))
* **actions:** refuse unpinned or mismatched connections for the new arr executors ([f99be69](https://github.com/pentacore/media-manager/commit/f99be69fd8d7af900378226558da4fd7da838dda))
* **anime:** file anime requests only as a validated Seerr user ([6610de0](https://github.com/pentacore/media-manager/commit/6610de0ed52a84dea2f3b8f09f37f16169d96680))
* **calendar:** drop malformed calendar and wanted entries at the client ([bb85a0f](https://github.com/pentacore/media-manager/commit/bb85a0ffe5e12975c7e7be56bb6b7cf599361fc8))
* **calendar:** toggle an episode's monitoring by its own flag ([6a9c733](https://github.com/pentacore/media-manager/commit/6a9c733c6413c472c9331991a26162baca17f364))
* **calendar:** UTC-bucket movie dates, non-retrying reads, wanted paging ([38fc664](https://github.com/pentacore/media-manager/commit/38fc664ddd99d01373912b78441af5160be8bb2f))
* **dashboard:** hide the Webhooks · 24h card from viewers ([11a3247](https://github.com/pentacore/media-manager/commit/11a32470807a187fa8d9d5d69f8719b74ab457d7))
* **dashboard:** keep approvals, webhook events and service versions from viewers ([1adcb8e](https://github.com/pentacore/media-manager/commit/1adcb8e4ab81ce22fabb76be21f137b09b73010d))
* **discover:** stop defaulting an unmatched chooser to the first Seerr user ([806415f](https://github.com/pentacore/media-manager/commit/806415fb15dfcc0a060b96c7eca4c929a19839bf))
* **library-actions:** rate-limit release search and close test gaps ([42c15b1](https://github.com/pentacore/media-manager/commit/42c15b13f1a174fd3fac7b304a3f9ab8531d8033))
* **library:** hide empty-season controls and show queued grabs as info ([dcbce11](https://github.com/pentacore/media-manager/commit/dcbce1112d8fbca1120399a3910f1955e14183ec))
* **library:** keep release guids server-side and bind grabs to the searched title ([5d1262f](https://github.com/pentacore/media-manager/commit/5d1262f5cc8e7362c098045c9030d51ee3273952))
* **library:** stop viewers triggering quality profile and badge upstream calls ([cdfca13](https://github.com/pentacore/media-manager/commit/cdfca13e90ecc145dc71c7dcb2b4d26e45937ac1))
* **search:** send viewers only the Seerr external url ([35fcc5a](https://github.com/pentacore/media-manager/commit/35fcc5aadf8d11ec5d4a239f2879bf0df5e6753e))
* **seerr:** keep a partial match on a failed page walk and add cache/edge tests ([70f0759](https://github.com/pentacore/media-manager/commit/70f07592797b438904c6cebd1d32882011c617a6))
* **seerr:** make TitleDetailSheet's manual user pick reset deterministic ([e56f66f](https://github.com/pentacore/media-manager/commit/e56f66f499e4f68be42e5391d794c466b2c02a3d))
* **seerr:** tighten Seerr identity resolution, caching and UX ([2e3940f](https://github.com/pentacore/media-manager/commit/2e3940f3cb1f39ea24ccf5e3426c8bfe2a5771de))
* **series:** derive the season monitor toggle from its episodes ([b0d89a6](https://github.com/pentacore/media-manager/commit/b0d89a67d1d465feb245709a620898cca46a7cad))
* **tests:** split viewer/member visit into separate browser tests ([26edeb8](https://github.com/pentacore/media-manager/commit/26edeb8d603f3bfe17058e21d3676d42b26a554a))
* **wanted:** refresh the wanted badge on a schedule and recompute inline once under a lock ([73a7003](https://github.com/pentacore/media-manager/commit/73a70034648475806746f3bde15cbe780b0ab414))


### Features

* **actions:** add episode monitoring, indexer search and release grab executors ([0a361ce](https://github.com/pentacore/media-manager/commit/0a361ce9537f80cf66dafe28d2dc993867fd23a9))
* **actions:** describe episode monitoring, searches and release grabs ([5beae45](https://github.com/pentacore/media-manager/commit/5beae451bd5e3029a48b845ff5707a92329bf2fd))
* **auth:** define role-derived abilities and share them as auth.can ([b506f14](https://github.com/pentacore/media-manager/commit/b506f1439b905147a4525f801a1e00a5dea249d5))
* **auth:** open library reads and Seerr search to viewers via abilities ([c82e09e](https://github.com/pentacore/media-manager/commit/c82e09e3e7c9088b7bbf7b2c8498cd00866a76d6))
* **calendar:** add the household calendar with month and agenda views ([7dd9042](https://github.com/pentacore/media-manager/commit/7dd9042bbe72c6f0d0666dabfc725a587d75f06b))
* **calendar:** read Sonarr/Radarr calendars and wanted lists and merge the calendar ([e3bbbfe](https://github.com/pentacore/media-manager/commit/e3bbbfe60444fcbec5821023cb2c426e080cf1cb))
* **discover:** add the Discover page with a title detail sheet and season picker ([de939ac](https://github.com/pentacore/media-manager/commit/de939acf32935d6a0185989424b1127edbc81ec8))
* **discover:** serve Seerr discover rows and file requests as the resolved user ([abd3840](https://github.com/pentacore/media-manager/commit/abd38404efef608c6aff6df720ededc8c200bc85))
* **library:** add monitor, quality profile, search and interactive grab controls ([0fe4eb1](https://github.com/pentacore/media-manager/commit/0fe4eb1977b4033aec86f3d190c04b8bdb65d080))
* **library:** route member library actions through the Action Queue ([1bbebc1](https://github.com/pentacore/media-manager/commit/1bbebc1de1adecc9aa2da2b7a49af111577a14df))
* **nav:** filter navigation and library controls by ability ([e7cb95b](https://github.com/pentacore/media-manager/commit/e7cb95bda9f1cc1b86e22c43aad8d5ac3dd4b216))
* **requests:** add My requests with cancel for your own pending requests ([a86b63c](https://github.com/pentacore/media-manager/commit/a86b63c8252f665255c302dae6e04a7222029d0d))
* **search:** list every Seerr title and request it from the detail sheet ([857ed05](https://github.com/pentacore/media-manager/commit/857ed05945b771d44d9ce7579be1e6a34cbca63c))
* **seerr:** add trending, upcoming and by-user reads plus a title presenter ([f22d314](https://github.com/pentacore/media-manager/commit/f22d3141d22bfe35b4e71139f075fb313a9d683d))
* **seerr:** resolve a user's Seerr account from their Emby link or email ([42ff6f8](https://github.com/pentacore/media-manager/commit/42ff6f8326bcc45a6d96b4d324da0ac41182111f))
* **wanted:** add the Wanted page with per-item and bulk searches and a missing badge ([3a87a42](https://github.com/pentacore/media-manager/commit/3a87a42546684f118620ec1980fb0bb06289f9ab))

# [1.26.0](https://github.com/pentacore/media-manager/compare/v1.25.0...v1.26.0) (2026-09-29)


### Bug Fixes

* **admin:** clear the stale failover model on a provider change and fix embeddings labels ([c7b54eb](https://github.com/pentacore/media-manager/commit/c7b54eb62854ca4634ed6052fa8bd6126813238c))
* **admin:** keep model select trigger ids and option labels for browser selectors ([5033b68](https://github.com/pentacore/media-manager/commit/5033b68319c9e493da89ac5475a3dc7efc08da32))
* **admin:** keep the OpenRouter picker open when an import fails ([a914209](https://github.com/pentacore/media-manager/commit/a91420977ace4a6f28dc76150d24786ea57f1801))
* **ai:** give each re-embed chain its own running-flag token ([861b577](https://github.com/pentacore/media-manager/commit/861b577dd3d17876ed14fc8737112ee288927ed7))
* **ai:** guard the library re-embed against parallel chains ([50bc631](https://github.com/pentacore/media-manager/commit/50bc6317aea94867e449ed2ddeb6252394c020ec))
* **ai:** let "OpenRouter default" sort override a configured env sort ([22a7475](https://github.com/pentacore/media-manager/commit/22a74755171d18b86c0b3b4a19a2d6977ec11efd))
* **ai:** send OpenRouter routing preferences on classify and rerank calls ([d62b5ad](https://github.com/pentacore/media-manager/commit/d62b5ad71aeb05c7ff149a889af11046be5393b2))
* **ai:** validate OpenRouter upstream provider slugs ([ef45879](https://github.com/pentacore/media-manager/commit/ef45879945cf51e49859f5f3754eb0f25ce2b5b7))
* **jobs:** expire the re-embed page lock and cover its dedup ([b87c757](https://github.com/pentacore/media-manager/commit/b87c757f6bc7a2609737ddbd4cc171ee88fda467))
* **jobs:** stamp the re-embed signature it ran with, not the one at completion ([44bf391](https://github.com/pentacore/media-manager/commit/44bf391f56173799520c66bd9750aa7e0786d086))
* **pricing:** count a blank embeddings model's provider default as in use ([e249c7f](https://github.com/pentacore/media-manager/commit/e249c7ff59fe5e31c94a5916970bad64fc5e5cee))
* **prowlarr:** stop sending release download links and guids to the browser ([5fe27cf](https://github.com/pentacore/media-manager/commit/5fe27cfec2afc31859d01be964c6233a00585bb2))
* **search:** treat wrong-dimensioned embedding vectors as failed ([d5f9554](https://github.com/pentacore/media-manager/commit/d5f9554eeed5958a3a0aa7776544484f4dddbc49))


### Features

* **admin:** add OpenRouter models from a searchable picker ([7cb4069](https://github.com/pentacore/media-manager/commit/7cb406903a337b286f7404af3c203d0414533461))
* **admin:** choose the embeddings model and re-embed the library on demand ([1b87085](https://github.com/pentacore/media-manager/commit/1b8708541005aee751aabfd18cf1d91727304776))
* **admin:** pick provider and model together and edit OpenRouter routing ([38c5eac](https://github.com/pentacore/media-manager/commit/38c5eacbc0a2d31bd39e0af196c06344c956aee5))
* **admin:** save provider selections and OpenRouter routing preferences ([bc4148f](https://github.com/pentacore/media-manager/commit/bc4148fe49eeb807af6e4e697ca7f81d7e7809bc))
* **ai:** run each agent on its own provider and model selection ([7ba429c](https://github.com/pentacore/media-manager/commit/7ba429ca5a29ce8381065d89edec38f7d6141e72))
* **ai:** send reasoning effort and routing preferences to OpenRouter ([253d931](https://github.com/pentacore/media-manager/commit/253d931e7289a72db401e27c67255c1a3d26e3dd))
* **ai:** store a provider alongside each model setting ([1138958](https://github.com/pentacore/media-manager/commit/1138958c46c02f289bc9da4efe954400843732b5))
* **pricing:** import selected OpenRouter models into the catalog ([b6806b7](https://github.com/pentacore/media-manager/commit/b6806b715e86264a9636364c3aa3dee8cb01b548))
* **search:** embed the library with an admin-selected provider and model ([2a9a5a5](https://github.com/pentacore/media-manager/commit/2a9a5a54df437d8187f0babee38e2784a90993c2))

# [1.25.0](https://github.com/pentacore/media-manager/compare/v1.24.0...v1.25.0) (2026-09-28)


### Bug Fixes

* **bazarr:** narrow the decider's inspection catch and surface tool rejection reasons ([a574796](https://github.com/pentacore/media-manager/commit/a57479691d7b0ef41e26f36770a12824f436f318))
* **chat:** poll the client with a flush at each step boundary before stopping ([f05bdd8](https://github.com/pentacore/media-manager/commit/f05bdd8948f48fad941241d14045113778722977))
* **chat:** stop a disconnected stream at its next step while still billing it ([b100790](https://github.com/pentacore/media-manager/commit/b10079009aba43815fc16c0c364977b6eaaab43d))
* **decision-agent:** record a failed decision when the worker stops a run ([aea0c1d](https://github.com/pentacore/media-manager/commit/aea0c1d0fa79c7e38097db769f38018eb0ef0972))
* **types:** declare the Advisor projection's exceptions and type the feed phase's providers ([9a78c64](https://github.com/pentacore/media-manager/commit/9a78c64719c2f6afd56c97a11730b79863f34d48))


### Features

* **chat:** add a stop button that aborts the streaming reply ([5bbdd7a](https://github.com/pentacore/media-manager/commit/5bbdd7aac62b469e1669bc54b5065d55b03e7442))

# [1.24.0](https://github.com/pentacore/media-manager/compare/v1.23.0...v1.24.0) (2026-09-28)


### Bug Fixes

* **chat:** group sweepOrphanedAttachments' OR branches before chunkById ([bd3382c](https://github.com/pentacore/media-manager/commit/bd3382cefec0bcf9267a490364c2fcbc3269c130))
* **metrics:** guard the pre-existing gauges against dependency failures ([daee0aa](https://github.com/pentacore/media-manager/commit/daee0aad93ee1d7a3e2a2322de671008c17f9bd4))
* **metrics:** isolate gauge failures, bound failed-jobs cardinality, index webhook lag query ([f846c3a](https://github.com/pentacore/media-manager/commit/f846c3a8c6c179a646e77130fab1816e26bc5200))
* **schedule:** give the ops heartbeat an overlap lock expiry ([5e811ad](https://github.com/pentacore/media-manager/commit/5e811adf4471c1e5a5ea9ca2bdcfb2ae70bdd1db))
* **scheduler:** size overlap locks to each task and clear stale locks at boot ([cf1747f](https://github.com/pentacore/media-manager/commit/cf1747fc2c8fe007104e50a4799f7a2d85ba0d6b))


### Features

* **health:** probe db and valkey on /up and check workers by heartbeat ([84f0f72](https://github.com/pentacore/media-manager/commit/84f0f72995e492e255fc5aab4cb995f6d37178fe))
* **metrics:** export failed jobs, queue backlog, heartbeat age and webhook lag ([8df0f19](https://github.com/pentacore/media-manager/commit/8df0f195d5b6fa703de7f4013c33044dbe5e6043))
* **queue:** route jobs onto named lanes with a dedicated ai worker ([45f771b](https://github.com/pentacore/media-manager/commit/45f771b180f81cd75716854104fb716d8c4500ac))
* **queue:** run long maintenance jobs on a maintenance lane drained by the queue-ai worker ([e93e897](https://github.com/pentacore/media-manager/commit/e93e897f8331bead0d6d697d5c138b92a57fb708))
* **retention:** opt-in conversation pruning and an orphaned chat attachment sweep ([e397f71](https://github.com/pentacore/media-manager/commit/e397f71704ee2f3e26e2418e5ad905f28cc1c139))
* **retention:** prune terminal action requests, subtitle cases, price runs, failed jobs and batches ([b594b20](https://github.com/pentacore/media-manager/commit/b594b20fc5c527eef8eedfdd77ef19b4b1abd91b))

# [1.23.0](https://github.com/pentacore/media-manager/compare/v1.22.0...v1.23.0) (2026-09-28)


### Bug Fixes

* **actions:** abort pinned actions whose connection was deactivated ([53130fb](https://github.com/pentacore/media-manager/commit/53130fb6a5c0463dc45df9ceb6fad40e5b20be49))
* **actions:** log the executing claim and worker_lost failures in the audit trail ([1238b55](https://github.com/pentacore/media-manager/commit/1238b55fe1ad26737e0d72087693095384cca6d3))
* **actions:** strip scheduler-owned keys from agent-authored emby_library_scan payloads ([631f34c](https://github.com/pentacore/media-manager/commit/631f34cccb3c23b3aa982e035ccd1caed27bb4e4))
* **auth:** create first-time Emby users through the bootstrap-role lock ([ebde88a](https://github.com/pentacore/media-manager/commit/ebde88a64239c95b12a195c970af402f1f8aa095))
* **dashboard:** queue the stats rebroadcast with a guaranteed trailing update ([0ef8a3d](https://github.com/pentacore/media-manager/commit/0ef8a3d44d256b6334fa258c567090445074db98))
* **deploy:** trust no proxy by default and keep the chat timeout below the Octane ceiling ([44d7fc8](https://github.com/pentacore/media-manager/commit/44d7fc8484da90c66148220727235d10577f7dd3))
* **emby:** coalesce webhook-triggered library scans into one trailing refresh ([d8a385b](https://github.com/pentacore/media-manager/commit/d8a385b54467f239acb2616a6d813d1c4191c35a))
* **emby:** keep the custom ModelNotFoundException message on a missing scan connection ([be69960](https://github.com/pentacore/media-manager/commit/be69960085decac7bf56cfb1e2bfc00bceef01c8))
* **media-replacement:** search candidates before taking the submit lock ([f142297](https://github.com/pentacore/media-manager/commit/f1422974fa8e9c9984df6213dc81968be63af907))
* **monitoring:** give health-check triggers their own throttle bucket ([997f58a](https://github.com/pentacore/media-manager/commit/997f58a8673af195fb81527adab7ef943563cafc))
* **monitoring:** restrict and throttle on-demand health checks to members ([68b574c](https://github.com/pentacore/media-manager/commit/68b574c4f93d29ece5ec38df1b46673640642fa9))
* **monitoring:** toast a throttled health-check trigger instead of the raw error dialog ([8a41fbb](https://github.com/pentacore/media-manager/commit/8a41fbb5dea5979b1abce10451f9c8bca43044e6))
* **seerr:** run bulk request clears in a queued job ([ceec46d](https://github.com/pentacore/media-manager/commit/ceec46d6731b3cbd9e14a733d2ab360011cba46d))
* **support:** flag the Symfony PRIVATE_SUBNETS and REMOTE_ADDR trusted-proxy keywords as broad ([2e99d2f](https://github.com/pentacore/media-manager/commit/2e99d2f3b86f13b4074bf64a81021f262d9b5291))
* **users:** never let a delete or role change remove the last admin ([995c16f](https://github.com/pentacore/media-manager/commit/995c16f0609e8c3043689a5d59db08270e7b04f2))
* **webhooks:** mark events processed after the handler returns so failed runs stay retryable ([3adc63e](https://github.com/pentacore/media-manager/commit/3adc63e41a57d09e574ae302213b1b60c3667edd))
* **webhooks:** mark no-handler events processed and fix misleading test names ([14575b4](https://github.com/pentacore/media-manager/commit/14575b42be7190f741683370dc7c345785f1e51a))
* **webhooks:** rate-limit and size-cap webhook ingress, dedupe with capture off, drop the query token ([ffebd4b](https://github.com/pentacore/media-manager/commit/ffebd4b8734e1cc09fb40e6224848631b485ea0f))


### Features

* **ai:** warn when a hard budget cannot price the selected models ([8041dc1](https://github.com/pentacore/media-manager/commit/8041dc1dbc79ec598b1ce09a37903044a5bf8ee4))
* **http:** send baseline security headers and opt-in HSTS ([29859e1](https://github.com/pentacore/media-manager/commit/29859e195e25812df0f9f166fbd5eab3b8955d65))

# [1.22.0](https://github.com/pentacore/media-manager/compare/v1.21.0...v1.22.0) (2026-09-27)


### Bug Fixes

* **actions:** describe delete rules as covering manual media-page deletes ([ddfbc13](https://github.com/pentacore/media-manager/commit/ddfbc139869f5c6393835f224852e233d923e334))
* **actions:** exempt manual requests from the chat AI advisory override ([b278e67](https://github.com/pentacore/media-manager/commit/b278e6755d0f201f319ca7244df3e5d0e6ae4432))
* **admin:** clarify the LiteLLM cross-check hint ([800e91b](https://github.com/pentacore/media-manager/commit/800e91b0f1247f0b5449e51b01fed95dad562322))
* **auth:** open self-registration only for the bootstrap admin unless enabled ([961f566](https://github.com/pentacore/media-manager/commit/961f56693ceda48cef7b045716c1a8610e7e11d9))
* **auth:** resolve the welcome page's canRegister per request ([be4206e](https://github.com/pentacore/media-manager/commit/be4206e437cf12f5a26a084235ef20cce2d5d8b9))
* **auth:** send 2FA users from Emby login to the two-factor challenge ([07509f5](https://github.com/pentacore/media-manager/commit/07509f56b9cbf55d7e3900d5a1ae4fc233e42dec))
* **chat:** use the full toolset when no tool group clears the inclusion threshold ([30fa8ac](https://github.com/pentacore/media-manager/commit/30fa8accdb467705ce2a19d8af4c11f536101ca9))
* **decision-agent:** bind stuck-download removals to downloadInfo.downloadId too ([cbdb2a6](https://github.com/pentacore/media-manager/commit/cbdb2a6792f33de8b0941f664726d19bebe705e4))
* **decision-agent:** force approval for destructive proposals and bind them to the event subject ([d8704c2](https://github.com/pentacore/media-manager/commit/d8704c22ace22a475f7eff9593a0bfa5fe182974))
* **decision-agent:** inspect stuck imports on the event's instance and bind imports to its download ([62a0ea0](https://github.com/pentacore/media-manager/commit/62a0ea070cdb4407e2728e070c208b92541963a5))
* **decision-agent:** keep subject binding and connection pinning when capture trims the event ([879526f](https://github.com/pentacore/media-manager/commit/879526f065e58481ffa1b65cb63ab583c18164d7))
* **decision-agent:** key stuck-import cooldowns on the download, not the series ([22fabf1](https://github.com/pentacore/media-manager/commit/22fabf15a5dfb6474d86be37536bb811d7e8e8a5))
* **emby:** rate-limit Emby account linking ([70fcb88](https://github.com/pentacore/media-manager/commit/70fcb88251486fd14f06aaefa580feb512dc43d9))
* **jobs:** expire unique-job locks so lost workers cannot block retries ([9c8050c](https://github.com/pentacore/media-manager/commit/9c8050c6c8b4e19961571c57cf60ab0f9d16cb93))
* **jobs:** hold the subtitle advisor unique lock for its full retry window ([65326f6](https://github.com/pentacore/media-manager/commit/65326f699cd7030906b47c9fd1c0ccc159757cfe))
* **media:** disable the delete confirm button while the delete is in flight ([8c1e364](https://github.com/pentacore/media-manager/commit/8c1e36471a5aa7c631741637be163d70682f9a41))
* **media:** queue manual series and movie deletes through the action pipeline ([9812e52](https://github.com/pentacore/media-manager/commit/9812e52fc60c61118925e5a38b42844c6add35d4))
* **notifications:** restrict the generic webhook channel to admins ([73e563f](https://github.com/pentacore/media-manager/commit/73e563f76442cfff4a659ec7d27876be93f8c105))
* **notifications:** use an after() hook instead of an inline closure rule ([49eae6c](https://github.com/pentacore/media-manager/commit/49eae6ccdc28db3635dddb76c7c2f5463c67b495))
* **pricing:** bill OpenRouter reasoning at the completion rate when unset ([c8ceb39](https://github.com/pentacore/media-manager/commit/c8ceb399913517cb4c72dc872a7ba05b916149ce))
* **pricing:** emit xai alias candidates and widen tier detection ([41265a2](https://github.com/pentacore/media-manager/commit/41265a24e31bc6b56a8cb7a5c0df01275b316f3e))
* **pricing:** merge xai per model and quiet an unconfigured xai toggle ([6189581](https://github.com/pentacore/media-manager/commit/61895815bcda476b94487c08d14f24b397d027f7))


### Features

* **ai-usage:** show each invocation's input and output in the drill-down ([581b025](https://github.com/pentacore/media-manager/commit/581b025e3a6ab3fbcfedc35e567a4b7c453686b0))
* **pricing:** litellm price map source ([c8bd38e](https://github.com/pentacore/media-manager/commit/c8bd38e1ff43d161c5b303f4ae2053e12fd073d7))
* **pricing:** openrouter models api pricing source ([d11b300](https://github.com/pentacore/media-manager/commit/d11b300fe3fb24e2da1e344e92cb3d46446fb5b1))
* **pricing:** pricing catalog with per-provider source precedence ([b784a76](https://github.com/pentacore/media-manager/commit/b784a76c9d55d4e954ecde32b98c501e6e4fb486))
* **pricing:** reconcile models.dev and litellm prices ([7b1b043](https://github.com/pentacore/media-manager/commit/7b1b04363f04000316d4f1fcea2348efa3b98899))
* **pricing:** refresh prices through the structured pricing catalog ([d403720](https://github.com/pentacore/media-manager/commit/d40372038b53ed87e1f7211cc5f829df52aa5603))
* **pricing:** settings and admin switches for structured pricing sources ([8127163](https://github.com/pentacore/media-manager/commit/81271638f3f147af6d24dbb6bcf576ea38fb5dfc))
* **pricing:** tag price candidates with their source and add structured source kinds ([3348122](https://github.com/pentacore/media-manager/commit/3348122aa0683fcae815c64956e3d44cd09b3475))
* **pricing:** xai first-party pricing api source ([ade5c7d](https://github.com/pentacore/media-manager/commit/ade5c7d4a5e867af984fb30b92f6a4eb1f900027))

# [1.21.0](https://github.com/pentacore/media-manager/compare/v1.20.0...v1.21.0) (2026-09-27)


### Features

* **pricing:** dedicated price updater model and in-use model creation ([b871b41](https://github.com/pentacore/media-manager/commit/b871b417141b8f79ebf7becb365228f82d099c43))

# [1.20.0](https://github.com/pentacore/media-manager/compare/v1.19.0...v1.20.0) (2026-09-26)


### Bug Fixes

* **actions:** keep replacement files and evidence beside described details ([87d2fc8](https://github.com/pentacore/media-manager/commit/87d2fc899126d240714dcc4828d19d2d90f06f98))
* **actions:** read describer payload flags the way the executors do ([a862799](https://github.com/pentacore/media-manager/commit/a86279964df2462ef519c73b943fbfccfa43dbdc))
* **actions:** tidy fallback nouns, agent schema example and demo actions ([76087a8](https://github.com/pentacore/media-manager/commit/76087a88577a67193bbfb7717ecdcea70ff30112))
* **chat:** write AG-UI frames when Octane hands back the generator ([ceace1b](https://github.com/pentacore/media-manager/commit/ceace1bbd97e7a89815cbea8a7762e57fcd74c11))
* **media-replacement:** drop LLM-written reason from the approval-card details ([ef6b490](https://github.com/pentacore/media-manager/commit/ef6b49035265861f18d4255770463e2edc989721))


### Features

* **actions:** add action request description columns and value objects ([8947c50](https://github.com/pentacore/media-manager/commit/8947c509da4695482447fbcf9ae1e54208baa3a8))
* **actions:** describe arr, seerr, emby and download actions ([5a53170](https://github.com/pentacore/media-manager/commit/5a5317075a121becb0ad448ef33553c73b7d1290))
* **actions:** describe webhook-triggered deletes and library scans ([2d6209b](https://github.com/pentacore/media-manager/commit/2d6209b26c33d07a7abbff7ab6215f5f75bdb945))
* **actions:** expose action descriptions to the queue and dashboard ([ae564ef](https://github.com/pentacore/media-manager/commit/ae564ef80ccda6968e9244b4dae3fa845b264c31))
* **actions:** persist action descriptions and gate unverified ones ([687e37c](https://github.com/pentacore/media-manager/commit/687e37ce371ff24ead6e1e12a1dca0969bbaf4f4))
* **actions:** require a description on every action request ([96521ea](https://github.com/pentacore/media-manager/commit/96521ea954a3440211662ba4f993926f28cfa7a8))
* **actions:** resolve action target names server-side ([23c6566](https://github.com/pentacore/media-manager/commit/23c656673efb561f72f8725f48cd1d7607f128a9))
* **actions:** show action descriptions, details and ai reasoning ([3925763](https://github.com/pentacore/media-manager/commit/39257636979384cdd35a9bc9e2500616cb15cd41))
* **ai:** describe chat-queued actions and tag them as chat origin ([3e96665](https://github.com/pentacore/media-manager/commit/3e966650ba52beefad84c86aff426c8f1f7f46dc))
* **ai:** describe decision agent proposals and download actions ([5c6ebe3](https://github.com/pentacore/media-manager/commit/5c6ebe3961e3a61284023bdc00899a88424f0a9a))
* **bazarr:** describe subtitle operations on the action queue ([6df285e](https://github.com/pentacore/media-manager/commit/6df285e1d55e70c2143d5e91bf18999fb5af370b))
* **media-replacement:** describe replacement requests on the action queue ([7e87453](https://github.com/pentacore/media-manager/commit/7e874531a5a277250c829a9e7b75491626db2e79))

# [1.19.0](https://github.com/pentacore/media-manager/compare/v1.18.1...v1.19.0) (2026-09-25)


### Bug Fixes

* **ai-usage:** bill steps completed before a provider failover ([0410e81](https://github.com/pentacore/media-manager/commit/0410e8170e8ebe20fbed8382b9c3dc648f976bc8))
* **ai-usage:** keep exclusive token columns under 1.0 inclusive usage ([170947d](https://github.com/pentacore/media-manager/commit/170947d39eed2b1ecc901f631edd420d73e9162a))
* **ai:** run structured sub-agents as prompts when a parent streams ([83c0f1e](https://github.com/pentacore/media-manager/commit/83c0f1e49a83e6a60c669a5409c384cdba8f2e89))
* **chat:** answer a mid-run hard-cap stop on send() with the budget message ([a178401](https://github.com/pentacore/media-manager/commit/a1784016616b5b7c906f8c508bf24c06eb216fab))
* **chat:** keep a failed turn's stored conversation active ([16b71f6](https://github.com/pentacore/media-manager/commit/16b71f6c6ba91dd202c9188e021dd6fbdd2e0505))
* **chat:** keep AG-UI frames inside a capturing output buffer ([4933cb3](https://github.com/pentacore/media-manager/commit/4933cb32ad54a60f9441f19ab2688a238d1752ff))
* **chat:** serve non-image attachments as hardened downloads ([1885f7a](https://github.com/pentacore/media-manager/commit/1885f7aa1664789a331d17499cd739f3bcb89808))
* **chat:** show a running sub-agent's output under its tool chip ([c26aff5](https://github.com/pentacore/media-manager/commit/c26aff5b9b07ee59552af226900ee8e98a9bbaf7))
* **chat:** show Files API attachments in conversation history ([0c6a7ea](https://github.com/pentacore/media-manager/commit/0c6a7ea193088e3a81927946c24c0a1691f5fd61))
* **chat:** show the explanation, not the error code, when a blocking turn fails ([ffe0dd6](https://github.com/pentacore/media-manager/commit/ffe0dd6f1bc814ce98d51f685bb4a2ee1ea82de8))
* **decision-agent:** claim the subject cooldown only for an agent run ([c2fecbe](https://github.com/pentacore/media-manager/commit/c2fecbea2090b6446a774df0e7c5b085bd1fa334))
* **decision-agent:** record the gate question in skipped_by_gate summaries ([86281c4](https://github.com/pentacore/media-manager/commit/86281c4126504f24d0d962bf26be7760aa3d0d48))


### Features

* **admin:** paginate AI conversation transcripts ([a1aaf79](https://github.com/pentacore/media-manager/commit/a1aaf79878501e09eeb198427c93c0cb846ea1f4))
* **admin:** render 1.0 conversation steps and turn status in transcripts ([4cf0a5e](https://github.com/pentacore/media-manager/commit/4cf0a5e88d8b068b7e6dd89f3b2f814610c61097))
* **ai-settings:** classification, reranking and sub-agent settings with capability checks ([976d3e4](https://github.com/pentacore/media-manager/commit/976d3e4f6f3723054f65ee91050800d938049c8e))
* **ai-tools:** validate tool arguments and report invalid_arguments ([f809f40](https://github.com/pentacore/media-manager/commit/f809f407187d3a59d69f8cdd14970e48b44850eb))
* **ai-usage:** add kind, failure and sub-agent telemetry columns ([39332a3](https://github.com/pentacore/media-manager/commit/39332a3162b91e9de6b23901ffa4b73f12463d80))
* **ai-usage:** bill completed steps of failed agent runs ([49cbbbe](https://github.com/pentacore/media-manager/commit/49cbbbeae640d856b0335a4cf5df5a00fdd1b6e4))
* **ai-usage:** bill embeddings and reranking, add search-unit pricing ([b6cd2cf](https://github.com/pentacore/media-manager/commit/b6cd2cfa77e4987cc8f9625e6d9dfcd3a9d72e14))
* **ai-usage:** kind filter, failed runs, tool stats and sub-agent drill-down ([92dc07b](https://github.com/pentacore/media-manager/commit/92dc07b3abd54e813d0286d557d7cfa87be0a167))
* **ai-usage:** link sub-agent usage rows to their parent run ([377859f](https://github.com/pentacore/media-manager/commit/377859f5f867e904f486788160995af624b19e20))
* **ai-usage:** record tool duration and failures ([694637c](https://github.com/pentacore/media-manager/commit/694637ccc349813ce5b4e3ea7fc587f83de3d6fd))
* **ai:** answer-on-final-step and per-step budget middleware ([2957295](https://github.com/pentacore/media-manager/commit/2957295da178c709bbd6c864d47ae8129013f3a9))
* **ai:** fail-open classifier with usage billing ([2521b76](https://github.com/pentacore/media-manager/commit/2521b76559bf4d23182b902cb51889ec4171a8df))
* **ai:** migrate conversation messages to 1.0 steps storage ([fe15564](https://github.com/pentacore/media-manager/commit/fe15564d2a8835ae44e55a3543b6b3f1645d520c))
* **ai:** read-only investigation sub-agents for stuck downloads and media files ([06863e8](https://github.com/pentacore/media-manager/commit/06863e81b94d90000213dc7d786196ffa68d1615))
* **ai:** repair unknown tool calls and cache stable prompts ([e39a6e7](https://github.com/pentacore/media-manager/commit/e39a6e7333f5a9da79e8510cb7f9ff66745b1000))
* **chat:** accept image, text and PDF attachments on chat turns ([0028faa](https://github.com/pentacore/media-manager/commit/0028faab943afafe597d1b5a65c8098c00044431))
* **chat:** classification-routed MediaAgent toolsets ([c16276b](https://github.com/pentacore/media-manager/commit/c16276b7ff3a7c944adbce152bb3ad130aa0ee06))
* **chat:** defer non-core tools behind hosted ToolSearch when the chain supports it ([4f42577](https://github.com/pentacore/media-manager/commit/4f425774fbb20ee45cc33d0d3f7d63cfcf41e374))
* **chat:** paginate history and show reasoning, attachments and failed turns ([a4ff6f5](https://github.com/pentacore/media-manager/commit/a4ff6f58781c51015cc2c98586b57d142af76ece))
* **chat:** parse AG-UI streams with tool chips, reasoning and attachments ([55f6d53](https://github.com/pentacore/media-manager/commit/55f6d53cd6a22194b18093a6dd8fba04addba605))
* **chat:** stream turns over AG-UI with friendly errors and fix channel ownership ([708183d](https://github.com/pentacore/media-manager/commit/708183dfdbbebd38ebf0e0ab13ba3d5a643edba1))
* **decision-agent:** classification gate before webhook agent runs ([1c1efe5](https://github.com/pentacore/media-manager/commit/1c1efe5579715e2a3f0c7014142a6b913c5c075f))
* **pricing:** code execution for the price verifier and citation audit trail ([4096490](https://github.com/pentacore/media-manager/commit/409649081ff7e48a697edf1d2fa826d356518000))
* **search:** admin-selectable reranking provider ([3fe6ee0](https://github.com/pentacore/media-manager/commit/3fe6ee095f9e95cfbe9016253e30eb299b3429f8))
* **subtitles:** classification triage before Media Advisor runs ([afbb193](https://github.com/pentacore/media-manager/commit/afbb193dad21d4ab9b8fffc2836a066241f608e0))

## [1.18.1](https://github.com/pentacore/media-manager/compare/v1.18.0...v1.18.1) (2026-09-24)


### Bug Fixes

* **ai:** adapt to laravel/ai 0.11 stream errors and event signatures ([5b4534a](https://github.com/pentacore/media-manager/commit/5b4534a402607b6c461c13de0e55201e130566ca))

# [1.18.0](https://github.com/pentacore/media-manager/compare/v1.17.0...v1.18.0) (2026-09-24)


### Bug Fixes

* **notifications:** guard destination channel changes, share destination validation rules, pin once-per-destination fan-out ([822ce4e](https://github.com/pentacore/media-manager/commit/822ce4ea6bab343601cd38e99b56ae74c25da061))
* **notifications:** guard PushChannel against an empty DRIVER and cover the base send() branches ([b685dc2](https://github.com/pentacore/media-manager/commit/b685dc267a1fbaa40f235ad0f6323b6ee6d499e8))
* **notifications:** hide destination config from serialization and refresh docblocks ([90fc21d](https://github.com/pentacore/media-manager/commit/90fc21d8fe7f685a9598b456a238606e142c5796))
* **notifications:** keep the preferences page to the channels it can persist until the push destinations land ([d4e35aa](https://github.com/pentacore/media-manager/commit/d4e35aac46f929aa15fcb8c080a64fd755dbaa10))
* **notifications:** scrub push test failures, keep typed secrets on validation errors, tighten test-send guards ([43a4144](https://github.com/pentacore/media-manager/commit/43a414424e698a25d78fb6753e76bec3669ae5d6))


### Features

* **ai:** enforce configured model rate limits behind an admin toggle ([3fc3377](https://github.com/pentacore/media-manager/commit/3fc3377761b3c5ff3143b42cfeaf0b398be9e189))
* **notifications:** add Discord webhook push channel ([b59976c](https://github.com/pentacore/media-manager/commit/b59976cc02fa1d9c4dda6cd732b4426e778f7bf2))
* **notifications:** add global NotificationDestination model routed through the preference resolver ([5ba1dd3](https://github.com/pentacore/media-manager/commit/5ba1dd3295c729107e851d3ff3ff9d9789b19f9d))
* **notifications:** add push channel type and severity enums, telegram token config ([1ffb6a5](https://github.com/pentacore/media-manager/commit/1ffb6a5559fb999b839d7758afc9b698bc04b7a4))
* **notifications:** add signed generic webhook push channel ([0eda417](https://github.com/pentacore/media-manager/commit/0eda4175ce7a65fa03b21b3e021e605500376399))
* **notifications:** add Telegram bot push channel ([69fe1e7](https://github.com/pentacore/media-manager/commit/69fe1e7a4769d16af877c889057db3157be7586b))
* **notifications:** admin page to manage global notification destinations ([ceb0556](https://github.com/pentacore/media-manager/commit/ceb05567b7195999986a709e5ae8274edcfe5657))
* **notifications:** let users set discord, telegram and webhook destinations and test each channel ([6e440a1](https://github.com/pentacore/media-manager/commit/6e440a1d366593e2b5c862cb059908ce09c6471e))
* **notifications:** per-user discord, telegram and webhook destinations with preference flags ([666b3f9](https://github.com/pentacore/media-manager/commit/666b3f907b9cc4023950918ddaae2a74f092b6a6))
* **pricing:** configure per provider whether the price refresh adds new models ([4fab365](https://github.com/pentacore/media-manager/commit/4fab365b6c0865bcc877664b583b8fa47efa1c60))

# [1.17.0](https://github.com/pentacore/media-manager/compare/v1.16.2...v1.17.0) (2026-09-04)


### Bug Fixes

* **actions:** corrected race test to verify catch block fires ([0b57408](https://github.com/pentacore/media-manager/commit/0b57408ab0688b29cdc498556aa12f1154039a54))
* **actions:** delegate race handling to Laravel 13 firstOrCreate ([d9897a5](https://github.com/pentacore/media-manager/commit/d9897a544c720077ab14f549b108fee90d6f988e))
* **actions:** self-heal action types without resetting admin gates ([70f3bbd](https://github.com/pentacore/media-manager/commit/70f3bbde3622788ff5959e9cbfb0217e5a197c0d))
* **deploy:** seed action types after migrations on both entrypoint paths ([08a80c0](https://github.com/pentacore/media-manager/commit/08a80c05b55d0727eacadfce0857beda7fe026bf))
* **media-replacement:** bound operator-cancel queue paging ([b3e63e8](https://github.com/pentacore/media-manager/commit/b3e63e864a00e1ccbda67a49528602aac1063ccd))
* **media-replacement:** cancel the attempts search debounce and unfilter the All tile ([ac29d08](https://github.com/pentacore/media-manager/commit/ac29d082a8a7bde442346de652ec53d599fcc066))
* **media-replacement:** close the manual replace review-fix gaps ([bfa5e9e](https://github.com/pentacore/media-manager/commit/bfa5e9e9303afa4f0e081ac6cbf494924d357fcd)), closes [guard-throu#dispatch](https://github.com/guard-throu/issues/dispatch)
* **media-replacement:** drop leaked snapshot fields, distinguish toasts ([f39f929](https://github.com/pentacore/media-manager/commit/f39f929497d4d3c0d04b0924297b8acf636620a0))
* **media-replacement:** gate the cancel confirm dialog on can.cancel ([785a0c5](https://github.com/pentacore/media-manager/commit/785a0c5ba03882bee9203a6b01075a1f4143471a))
* **media-replacement:** reset acknowledgement when an attempt re-enters the executor ([5c9d94c](https://github.com/pentacore/media-manager/commit/5c9d94c241bdd202cf73c20d2a0dc4b673b4015a))
* **media-replacement:** serialize replacements per installed file ([c43352d](https://github.com/pentacore/media-manager/commit/c43352d2636b2d2d8e603e9f4a9cc49880fcebed))
* **media-replacement:** skip subtitle verification only on literal false ([d67fed7](https://github.com/pentacore/media-manager/commit/d67fed773dd3dad81317c1a77239d1675f453b32))
* **tests:** use withoutVite() for feature tests instead of a Blade guard ([22c3c16](https://github.com/pentacore/media-manager/commit/22c3c1636d71937e91135262b78783fa3bc82343))


### Features

* **actions:** expose the replacement attempt summary and a request preselect ([ba92c4d](https://github.com/pentacore/media-manager/commit/ba92c4d391caeec4db30b36c357c70a65dc9f3c3))
* **actions:** show the replacement attempt on the queue and refresh it live ([4e58420](https://github.com/pentacore/media-manager/commit/4e5842045cf1895d4053466f3c2fb04858a006f4))
* **media-replacement:** add a server-computed target fingerprint ([e1d5772](https://github.com/pentacore/media-manager/commit/e1d5772f644d482695c56289749fd168c6ba8897))
* **media-replacement:** add acknowledge, restore-monitoring and cancel endpoints ([d0bb209](https://github.com/pentacore/media-manager/commit/d0bb20914f74e908781a36afdfab757c990f42fc))
* **media-replacement:** add attempt acknowledgement columns and helpers ([0d8b172](https://github.com/pentacore/media-manager/commit/0d8b1720baff71c5b97c29a5e1a204951a55d1fa))
* **media-replacement:** add operator actions service for attempts ([625cb5f](https://github.com/pentacore/media-manager/commit/625cb5fea70dbdfd1e5bc108affbf808db879652))
* **media-replacement:** add the admin attempt detail endpoint ([4768e23](https://github.com/pentacore/media-manager/commit/4768e2333ff2b961d3681f7aba04bd4c5ebf58bf))
* **media-replacement:** add the admin attempts index endpoint ([c5242e3](https://github.com/pentacore/media-manager/commit/c5242e31dc8d6ba17264d37f0576906d97efaade))
* **media-replacement:** add the attempt detail page with operator actions ([2092bc5](https://github.com/pentacore/media-manager/commit/2092bc5959ac7768b56b453ef8cd04b0fcb638e2))
* **media-replacement:** add the attempts tab and list page ([3f0489e](https://github.com/pentacore/media-manager/commit/3f0489e4909243a1677020d8b80eff273d7d2666))
* **media-replacement:** add the manual candidates endpoint ([fac2b07](https://github.com/pentacore/media-manager/commit/fac2b075bb6cb7b677e2880cfa63edfe61aac730))
* **media-replacement:** add the manual inspect endpoint ([d1cc78b](https://github.com/pentacore/media-manager/commit/d1cc78b8e8fac51025b07b4e203c0de14345e893))
* **media-replacement:** add the manual replace endpoint ([4425bde](https://github.com/pentacore/media-manager/commit/4425bde0c56480831ca59d9dbbcd33a048bfbd9d))
* **media-replacement:** add the Replace file dialog to series and movie pages ([89b9bd6](https://github.com/pentacore/media-manager/commit/89b9bd631c3c085550a2069a28cc9156a4eba39a))
* **media-replacement:** broadcast attempt changes on an admin channel ([45ae1c0](https://github.com/pentacore/media-manager/commit/45ae1c01d6504e6bae85d450c2ea003d2af6229d))
* **media-replacement:** link attempt notifications to the attempt page ([53ed85e](https://github.com/pentacore/media-manager/commit/53ed85e0c88d48de0df3be2fc177b2a135b5d1eb))
* **media-replacement:** make subtitle verification optional per request ([cc0ac17](https://github.com/pentacore/media-manager/commit/cc0ac17c277cca9046801be9b319490fda04fa3f))
* **media-replacement:** move settings to their own admin page ([5961e69](https://github.com/pentacore/media-manager/commit/5961e6927e01f86d46df4955b28a29148c2cd838))
* **media-replacement:** show open attention count on the sidebar badge ([78965c6](https://github.com/pentacore/media-manager/commit/78965c677db0f356c60084798162c815fe8a4fd7))
* **monitoring:** check SABnzbd upstream releases ([9cc209c](https://github.com/pentacore/media-manager/commit/9cc209c6d4daf93add90cecf08b87e64041c874c))

## [1.16.2](https://github.com/pentacore/media-manager/compare/v1.16.1...v1.16.2) (2026-08-13)


### Bug Fixes

* **library:** cache failed intervention recomputes to stop per-render stalls ([15aed87](https://github.com/pentacore/media-manager/commit/15aed873ed0a59554577d8ad8db7e6008a1f4eb0))

## [1.16.1](https://github.com/pentacore/media-manager/compare/v1.16.0...v1.16.1) (2026-08-12)

# [1.16.0](https://github.com/pentacore/media-manager/compare/v1.15.1...v1.16.0) (2026-08-06)


### Bug Fixes

* **media-replacement:** arm the competing-grab sweep only once the download id is known ([ca26156](https://github.com/pentacore/media-manager/commit/ca26156d6bbb05a5fb2d5de36af895d29cc128ab))
* **media-replacement:** carry an unlifted suspension across a fresh-path retry ([8fe178d](https://github.com/pentacore/media-manager/commit/8fe178d840713d28ef5e086fd1edafb2d581778d))
* **media-replacement:** carry the audit's state so capture-off cannot mute it ([d44ec90](https://github.com/pentacore/media-manager/commit/d44ec900deacbabf14cbbdcca78d20767e7520c4))
* **media-replacement:** compare the same download id the sweep was armed with ([0f94931](https://github.com/pentacore/media-manager/commit/0f9493174e6260093635cbe523e4bababf682b90))
* **media-replacement:** coordinate reconciliation ([495eb43](https://github.com/pentacore/media-manager/commit/495eb433a1bea1dbd5dc6701b278a94d48373358))
* **media-replacement:** finish competing grab sweeps ([0a3c25f](https://github.com/pentacore/media-manager/commit/0a3c25fa9e6913f40399dd962747e7a72dae0b1c))
* **media-replacement:** harden the job, the cutoff and two re-reads ([b5353c1](https://github.com/pentacore/media-manager/commit/b5353c14a7e0102dc833c17ea3259201ad9d1c79))
* **media-replacement:** inspect a fresh arr state in the subtitle auditor ([f568ea2](https://github.com/pentacore/media-manager/commit/f568ea2b79839842266730c833509298a753afda))
* **media-replacement:** keep notification failures out of the sweep outcome ([e5542a1](https://github.com/pentacore/media-manager/commit/e5542a1956cfbca49a19229693e1a57238944a78))
* **media-replacement:** keep the resume's restore obligation and age it correctly ([39ba2a8](https://github.com/pentacore/media-manager/commit/39ba2a824611e492ad1d3e2f65c455d8d8cc68ab))
* **media-replacement:** let an admin clear every subtitle-check tag ([b75fca4](https://github.com/pentacore/media-manager/commit/b75fca453a0f9a3cf6cc78b2bc9cce18919d77aa))
* **media-replacement:** make the sweep's service shape one decision, not two ([90d0e60](https://github.com/pentacore/media-manager/commit/90d0e60380f8483ea3cc20ca6b59bb931ee1462c))
* **media-replacement:** preserve download identity ([0a46979](https://github.com/pentacore/media-manager/commit/0a469794117d75af1a3b42ec5a2b98faa90e9da4))
* **media-replacement:** quieten and consolidate the competing-grab sweep ([31f7b28](https://github.com/pentacore/media-manager/commit/31f7b2874d9c6b65c0f05bfdf526a3618f3f2b83))
* **media-replacement:** re-assert the suspension when resuming a cleanup ([0126616](https://github.com/pentacore/media-manager/commit/012661621af655c6cc3b66061e4600837e5ba494))
* **media-replacement:** repair monitoring left suspended on a settled attempt ([1bfd13c](https://github.com/pentacore/media-manager/commit/1bfd13c9aa3b3f644912b6f57ada5cf9c9215009))
* **media-replacement:** report indeterminate cleanup accurately ([88112a4](https://github.com/pentacore/media-manager/commit/88112a4f1a0aeb3bf977ef544eeb41bbabea7ceb))
* **media-replacement:** serialize automatic checks ([1be3402](https://github.com/pentacore/media-manager/commit/1be340251de6b6a54f218537540f54a27d2f6052))
* **media-replacement:** stop a sweep from removing a sibling attempt's download ([dd723c5](https://github.com/pentacore/media-manager/commit/dd723c58c876892462ef5ca3571b3da8ce9c5467))
* **media-replacement:** stop the blocklist from starting a second download ([513f8ff](https://github.com/pentacore/media-manager/commit/513f8ff7ff76aa27cf9969a74a71828a2c3938f9))
* **media-replacement:** trim arr tag labels where they enter the app ([cd6cdce](https://github.com/pentacore/media-manager/commit/cd6cdce42ab947d858cddc88969ef69033c14f73))
* **media-replacement:** widen the sibling keep set to protect batch packs ([8770ade](https://github.com/pentacore/media-manager/commit/8770ade1fedb394aa0512a80236b9eed3de5fa92))


### Features

* **arr:** read instance tags ([a50767c](https://github.com/pentacore/media-manager/commit/a50767cb0770d2926e7cfda935d2fcb2c80379c3))
* **media-replacement:** accept the subtitle-check switches on the AI settings form ([8c33828](https://github.com/pentacore/media-manager/commit/8c33828d836d5befc97b744f470f7827fdc2673c))
* **media-replacement:** add competing-grab sweeper ([965f106](https://github.com/pentacore/media-manager/commit/965f106ffdf3d0d5d9d8fcaf7ce8f68d9b2e0ebd))
* **media-replacement:** add delayed competing-grab sweep passes ([c1a79f9](https://github.com/pentacore/media-manager/commit/c1a79f9447a6c61024b70fe7ed29029b19a98ac5))
* **media-replacement:** add the global subtitle-check switches ([3715f3c](https://github.com/pentacore/media-manager/commit/3715f3c3dff2759f3b5dddf3741a15addb0c3572))
* **media-replacement:** add the subtitle-check controls to the AI settings panel ([ae7b675](https://github.com/pentacore/media-manager/commit/ae7b675ea92cf9248a97da7ed3aa72ca2d08b52f))
* **media-replacement:** add the subtitle-check tag picker to the connection form ([1b26a24](https://github.com/pentacore/media-manager/commit/1b26a247388570ea805c3492257518ba43ef9b93))
* **media-replacement:** audit tagged imports for required subtitles ([adc1c12](https://github.com/pentacore/media-manager/commit/adc1c1260d5576fa0db14ebdd20a7ce9af21616f))
* **media-replacement:** expose download-to-attempt correlation ([f915f64](https://github.com/pentacore/media-manager/commit/f915f64ed4b5a532a062abfc9f6e19400011425d))
* **media-replacement:** read and persist subtitle-check tags on a connection ([ce30d8c](https://github.com/pentacore/media-manager/commit/ce30d8cca052e1477d6af2c9d6272c98f3bc4b57))
* **media-replacement:** run the subtitle check on import webhooks ([79b1b3e](https://github.com/pentacore/media-manager/commit/79b1b3e69750f0e7f497ecaef59cc4a8bf426497))
* **media-replacement:** store subtitle-check tag labels per connection ([41906a8](https://github.com/pentacore/media-manager/commit/41906a88220927176f46252b44703a30a9353f5d))
* **media-replacement:** sweep competing grabs detected via the Grab webhook ([3613376](https://github.com/pentacore/media-manager/commit/361337665e20c2bbb1cb95e28e066ed06b08f9a7))


### Performance Improvements

* **media-replacement:** defer the arr tags prop ([00f4fc7](https://github.com/pentacore/media-manager/commit/00f4fc781daeb58c8fe60471fbbc930cda8764a7))

## [1.15.1](https://github.com/pentacore/media-manager/compare/v1.15.0...v1.15.1) (2026-07-31)


### Bug Fixes

* **ssr:** inline npm deps into the SSR bundle ([4c14f7f](https://github.com/pentacore/media-manager/commit/4c14f7f5501b504866e98d1cf0d08cd27d11abf0))

# [1.15.0](https://github.com/pentacore/media-manager/compare/v1.14.1...v1.15.0) (2026-07-31)


### Features

* **ai:** make the assistant panel wider and drag-resizable ([4eea4d5](https://github.com/pentacore/media-manager/commit/4eea4d536a8b7a3014e80c0eb58ab4f2d5ef644b))

## [1.14.1](https://github.com/pentacore/media-manager/compare/v1.14.0...v1.14.1) (2026-07-31)


### Bug Fixes

* **ai:** raise the chat timeout and make it configurable ([d0d567b](https://github.com/pentacore/media-manager/commit/d0d567b19bfb20c5b74123c280952479c1097427))

# [1.14.0](https://github.com/pentacore/media-manager/compare/v1.13.2...v1.14.0) (2026-07-31)


### Bug Fixes

* **bazarr:** apply spec-audit remediation waves A-C ([9fa955c](https://github.com/pentacore/media-manager/commit/9fa955cd79a16e958eb4ac7ddc931c84e69919f1)), closes [#132](https://github.com/pentacore/media-manager/issues/132)
* **bazarr:** bypass cache for health checks ([95ef98b](https://github.com/pentacore/media-manager/commit/95ef98bd60868cd0336e8b0b0112ad26687b6c16))
* **bazarr:** close the fifth-round review findings ([84f2381](https://github.com/pentacore/media-manager/commit/84f23818845b92fe422f02064ca31026df83bb28))
* **bazarr:** close the fourth-round review findings ([56c7bb9](https://github.com/pentacore/media-manager/commit/56c7bb93d6305db58c3956e8694952e0f023b7dc))
* **bazarr:** close the lifecycle and upload-identity gaps found in review ([87a8ed4](https://github.com/pentacore/media-manager/commit/87a8ed4fb028f2949d9aa6686b56300d68a864e9))
* **bazarr:** close the second-round review findings ([8469e83](https://github.com/pentacore/media-manager/commit/8469e83ddf94036ca9b75d97e938e10e3e6c2aa3))
* **bazarr:** close the third-round review findings ([ea35da3](https://github.com/pentacore/media-manager/commit/ea35da32c445f9416d590858e0de0cbf547a49fc))
* **bazarr:** correct action locking, download correlation and live revalidation ([e653287](https://github.com/pentacore/media-manager/commit/e6532870599b8f243ce5453dd8452281c537cc9e)), closes [#132](https://github.com/pentacore/media-manager/issues/132)
* **bazarr:** correlate the verification claim to its own queue message and phase ([f03e594](https://github.com/pentacore/media-manager/commit/f03e594f5d71eb1678cfbe47c9730aa127ff4990))
* **bazarr:** drop the material-identity constraint portably in the partial index migration ([f128b52](https://github.com/pentacore/media-manager/commit/f128b522deb66019f1dfa9a34ea60268026b666e))
* **bazarr:** gate subtitle operations on discovered Bazarr capabilities ([f5fc636](https://github.com/pentacore/media-manager/commit/f5fc636dcef7860d996da8e8568f215a5a7e55cb))
* **bazarr:** guard mapping edit edge cases ([761dd0e](https://github.com/pentacore/media-manager/commit/761dd0e0605beed73f053ce5a3800a028095deaa))
* **bazarr:** harden advisor execution ([defbeae](https://github.com/pentacore/media-manager/commit/defbeaefcd679d11086f19e30bd1fc33c4a46b40))
* **bazarr:** harden subtitle workflow records ([e1138a6](https://github.com/pentacore/media-manager/commit/e1138a6505b5e6db67321274ee391f56a091f8fd))
* **bazarr:** honour capabilities and case-sensitive tool actions ([a49e694](https://github.com/pentacore/media-manager/commit/a49e694eec2e97e530451c399e9e19a427171d94))
* **bazarr:** let transient probe failures use the job's retries ([2982181](https://github.com/pentacore/media-manager/commit/2982181aabbde4091405397a1756714ceb70343f))
* **bazarr:** make the notification contract usable and redact durable text ([af20400](https://github.com/pentacore/media-manager/commit/af204009ce966e18bc8f226457e45fb4108ee6aa))
* **bazarr:** paginate the merged inventory stream and bound discovery scans ([143a990](https://github.com/pentacore/media-manager/commit/143a9905815428f7b537e602ee05014189d69fcc)), closes [#132](https://github.com/pentacore/media-manager/issues/132)
* **bazarr:** park a waiting case when targeted verification expires ([7c47f1d](https://github.com/pentacore/media-manager/commit/7c47f1daf583b3b2647bde88fb4094d8d7957bdd))
* **bazarr:** preserve json exception contract ([df35569](https://github.com/pentacore/media-manager/commit/df35569bae04ef374028c6cf4de048f7f2c874f3))
* **sidebar:** match nav active state by prefix so nested pages open their parent ([ee96722](https://github.com/pentacore/media-manager/commit/ee967228dcdf49f759ea4b13e9ddf03d361419a6))
* **tests:** stop browser fakes from swallowing the Inertia SSR render ([820424b](https://github.com/pentacore/media-manager/commit/820424b8183ad0633af541bf844f7466f1a7ebe7))


### Features

* **bazarr:** add advisor subtitle tools ([1d5e07a](https://github.com/pentacore/media-manager/commit/1d5e07a7fc57ff90ced44ef27af66948929ac155))
* **bazarr:** add paginator and filter controls to the Subtitle Center lists ([7191c6e](https://github.com/pentacore/media-manager/commit/7191c6e528972d270298830e54b866ac51d48ab6))
* **bazarr:** add read api client ([d77c4e3](https://github.com/pentacore/media-manager/commit/d77c4e3d0141596e74c2b0255a8b0f0b9d0a20ec))
* **bazarr:** add subtitle advisor agent ([a7aab72](https://github.com/pentacore/media-manager/commit/a7aab72883409b431e7005783e6457ea6b684ae8))
* **bazarr:** add subtitle center ([331e8ce](https://github.com/pentacore/media-manager/commit/331e8cef80f24c4fa16baf03a0f3168eb12c21e5))
* **bazarr:** add subtitle operation client ([b4ecb1f](https://github.com/pentacore/media-manager/commit/b4ecb1f044c5848d0750110a70a135d076915c40))
* **bazarr:** add subtitle workflow records ([5c03def](https://github.com/pentacore/media-manager/commit/5c03def433a86a2b7a1cc9568221d4a168ae35e7))
* **bazarr:** automate subtitle download requests ([075d796](https://github.com/pentacore/media-manager/commit/075d7965eefcf54fa1470e2a2297c8dc9393fac0))
* **bazarr:** configure connection mapping ([2d5d38a](https://github.com/pentacore/media-manager/commit/2d5d38a270a44aefe0a16bcacfb8e6701d969a89))
* **bazarr:** configure subtitle automation ([221db63](https://github.com/pentacore/media-manager/commit/221db6314be598b616a00610af007d8df3147c10))
* **bazarr:** correlate replacement outcomes ([9a40429](https://github.com/pentacore/media-manager/commit/9a40429c2105319a948ae947b3d897d710b0a8b7))
* **bazarr:** detect api capabilities ([a9855e8](https://github.com/pentacore/media-manager/commit/a9855e8297a7ec79ff6ec9f8a1059c8f7b9a3eca))
* **bazarr:** execute approved subtitle actions ([b24e0d9](https://github.com/pentacore/media-manager/commit/b24e0d9a5a3f233dfddcdf8314d81adfa759acc4))
* **bazarr:** fingerprint subtitle cases ([1a10cde](https://github.com/pentacore/media-manager/commit/1a10cdeacce34286378a0e151516a7f732d34983))
* **bazarr:** govern subtitle case lifecycle ([98736db](https://github.com/pentacore/media-manager/commit/98736db115569c15ae79556d56d459f560020277))
* **bazarr:** integrate service health ([c91a499](https://github.com/pentacore/media-manager/commit/c91a49951784656756696287047dea4e30f8c53b))
* **bazarr:** investigate escalations with advisor ([752ca7e](https://github.com/pentacore/media-manager/commit/752ca7e87238f6566228b5f03b6dbc5225673f12))
* **bazarr:** manage non-secret settings ([29c833d](https://github.com/pentacore/media-manager/commit/29c833de7b61d09a7bdb7d69271642d9f28921dd))
* **bazarr:** map arr connections ([8ed58f7](https://github.com/pentacore/media-manager/commit/8ed58f768492b844809b104655f3c48091fc323a))
* **bazarr:** project advisor escalation ([0b19fbc](https://github.com/pentacore/media-manager/commit/0b19fbc6061bb716b9b4757ce0bd88872840561f))
* **bazarr:** project subtitle inventory ([8e0925e](https://github.com/pentacore/media-manager/commit/8e0925e8f4b0ff297fe066b4e5b8bc8269ad6c6f))
* **bazarr:** queue safe advisor replacements ([5df93b5](https://github.com/pentacore/media-manager/commit/5df93b555635785b3b694b2c81d5d6a787eddf0b))
* **bazarr:** reconcile notification hints ([eff8b50](https://github.com/pentacore/media-manager/commit/eff8b5004a6daa2bb11c98380932e66823569560))
* **bazarr:** reconcile subtitle cases ([3c895c5](https://github.com/pentacore/media-manager/commit/3c895c559e8701ad884408dde55e12fedc7054ff))
* **bazarr:** register service type ([4d48ae1](https://github.com/pentacore/media-manager/commit/4d48ae19e1c27dcfda13f7ceb39240447c06d5f7))
* **bazarr:** request subtitle operations ([86ac057](https://github.com/pentacore/media-manager/commit/86ac057841e91d0dc64f379c1a278b4c1406d9f8))
* **bazarr:** run replacement advisor ([2ec06c0](https://github.com/pentacore/media-manager/commit/2ec06c028a16752b4c3f91618a3308b0a783e583))
* **bazarr:** stage subtitle uploads ([ad2d7f0](https://github.com/pentacore/media-manager/commit/ad2d7f04dd45bc65abf7240ae439439ae0683c34))
* **bazarr:** surface subtitle escalations ([4ab668e](https://github.com/pentacore/media-manager/commit/4ab668e2da9fed962499b8c5769f157f0a428dab))
* **sidebar:** collapsible sub-groups for the admin section ([b47aa98](https://github.com/pentacore/media-manager/commit/b47aa981d6ad7d12c0a56ea55efef1a7b45a0894))

## [1.13.2](https://github.com/pentacore/media-manager/compare/v1.13.1...v1.13.2) (2026-07-22)


### Bug Fixes

* **media-replacement:** supply seriesId and episodeIds on Sonarr override grabs ([0631e6f](https://github.com/pentacore/media-manager/commit/0631e6f7461c01ec5ba815c656c76feb525e3225))

## [1.13.1](https://github.com/pentacore/media-manager/compare/v1.13.0...v1.13.1) (2026-07-22)


### Bug Fixes

* **security:** update vulnerable runtime dependencies ([627f1f3](https://github.com/pentacore/media-manager/commit/627f1f3bb9f3c8397f311361fb68e99705ee742e))

# [1.13.0](https://github.com/pentacore/media-manager/compare/v1.12.0...v1.13.0) (2026-07-22)


### Features

* **ai:** sync model prices from the Models.dev feed with verified first-party fallback ([9b543b0](https://github.com/pentacore/media-manager/commit/9b543b044451b5b2787b6b5fca4e2f831bae1541))

# [1.12.0](https://github.com/pentacore/media-manager/compare/v1.11.1...v1.12.0) (2026-07-17)


### Bug Fixes

* **actions:** pin executors to the originating connection and sweep lost workers ([080fa1f](https://github.com/pentacore/media-manager/commit/080fa1f2bb5d810a67e66573f01890844fe6e973))
* **actions:** retry only genuinely transient executor failures ([90e865b](https://github.com/pentacore/media-manager/commit/90e865be89073e240152a84dbcaf16fca4ea2678))
* **ai:** atomic workflow resolution and safer pending-workflow claims ([b71371e](https://github.com/pentacore/media-manager/commit/b71371e4d503c557e5e0e8647f751bd738baa891))
* **ai:** bound-check LLM-written model prices ([0fab668](https://github.com/pentacore/media-manager/commit/0fab668655922190d6df74cbafd5f59d4712e4a2)), closes [A-HI#2](https://github.com/A-HI/issues/2)
* **ai:** damp DecisionAgent feedback loops ([ecef662](https://github.com/pentacore/media-manager/commit/ecef66285bd019046d710d9eb53e140fe84ae111))
* **ai:** enforce the monthly budget cap in the price refresh job ([0d6ff09](https://github.com/pentacore/media-manager/commit/0d6ff09eb5b12954b2cd6e40afb1af08d3b7e2ab)), closes [A-HI#2](https://github.com/A-HI/issues/2)
* **auth:** serialize first-user admin bootstrap across registration paths ([4fbd5d4](https://github.com/pentacore/media-manager/commit/4fbd5d459bc8f0d38b93addf6719de76205f2c1b))
* **chat:** rollback failed workflow approvals, stable message keys, SSR-safe markdown ([b6f574a](https://github.com/pentacore/media-manager/commit/b6f574a3d2024ccc368e0aaf778e74b82fe1f3c9))
* **ci:** portable migration SQL, pint style, stable tab locator ([15f934c](https://github.com/pentacore/media-manager/commit/15f934c61e8bbae18bba1a0d66636c0d67402a65))
* **db:** close data-integrity gaps and per-request hot paths ([b463bc3](https://github.com/pentacore/media-manager/commit/b463bc36da68cd7429f41e79463da406497560f3))
* **deployment:** give queue container a stop grace period above worker timeout ([bb4e929](https://github.com/pentacore/media-manager/commit/bb4e929596f2f39369dd512ed9946bd9f0cb854f))
* **octane:** scope AiSettings so the per-request mode override cannot leak ([fbef029](https://github.com/pentacore/media-manager/commit/fbef0294c845ca9dec475e11574ff316db44247a))
* **realtime:** ref-count Echo channel subscriptions and fix sidebar counters ([78c9a20](https://github.com/pentacore/media-manager/commit/78c9a20999694941b3f868b64db984fd243212e2))
* **realtime:** reseed live lists from fresh props and never drop reload events ([147fded](https://github.com/pentacore/media-manager/commit/147fded2ade74806e25b4322a4952cf071e1939c))
* **replacement:** close the residual duplicate-grab window ([34b5323](https://github.com/pentacore/media-manager/commit/34b5323813007fd42b65672a87f2c1cb24535ef9))
* **replacement:** make the sweep the true finalizer and transitions conditional ([00dc344](https://github.com/pentacore/media-manager/commit/00dc344f3bfa833431a158bae84c7d595231e8ce))
* **search:** never prune index rows because their upsert failed ([29a7319](https://github.com/pentacore/media-manager/commit/29a731939e072d425b80f9c49cdff0480b748441))
* **security:** gate SSO auto-link on the IdP email_verified claim ([1819412](https://github.com/pentacore/media-manager/commit/18194125bcef11c823d12f7369371bf5101298b9))
* **security:** harden the DecisionAgent against webhook prompt injection ([dfdbd0b](https://github.com/pentacore/media-manager/commit/dfdbd0bb4d51fc273df361e8f7eb90d5af4cc004))
* **security:** redact url query strings from service failure messages ([54c6396](https://github.com/pentacore/media-manager/commit/54c639628ffb386422c44d2be403e32746700df4))
* **security:** trust configured reverse proxies for forwarded headers ([5e9be77](https://github.com/pentacore/media-manager/commit/5e9be77a15e8f460f97eff513020a62c02a17ce9))
* **security:** validate every redirect hop in the price-fetcher web tool ([cb94a95](https://github.com/pentacore/media-manager/commit/cb94a9570503d60480b07186955d979593dcc069))
* **services:** honest intervention badge and resilient SAB history polling ([063e777](https://github.com/pentacore/media-manager/commit/063e7770cd67052b17ea19cfbdb4d6b4443acc7a))
* **services:** retry hygiene for non-idempotent calls and slow searches ([5e75aa4](https://github.com/pentacore/media-manager/commit/5e75aa4ac848285ad02d116ce1012fd4cf68ae3f))
* **ui:** remove dead Now Playing controls and scope subtitle rule errors ([6e3ecc9](https://github.com/pentacore/media-manager/commit/6e3ecc9969cedb187f34e2794319e21d451b78c9))
* **webhooks:** atomic processing claim and race-free intake dedupe ([66cd9ad](https://github.com/pentacore/media-manager/commit/66cd9ad92b8dc9d2fa6cef2cf738f5f22aa84e8a))


### Features

* **retention:** prune the fastest-growing tables on a nightly schedule ([cf009dd](https://github.com/pentacore/media-manager/commit/cf009dde767e85fe1257a82ec70938c411a63289))


### Performance Improvements

* **db:** index unindexed foreign key columns ([95ee389](https://github.com/pentacore/media-manager/commit/95ee3893e31dae627bb4accb1a3d8a7355b39d8a))

## [1.11.1](https://github.com/pentacore/media-manager/compare/v1.11.0...v1.11.1) (2026-07-16)


### Bug Fixes

* **ci:** increase browser test timeout ([0d7af8e](https://github.com/pentacore/media-manager/commit/0d7af8ed7d0a6f0eab3e4f79fe6d4a0c80ba9cab))

# [1.11.0](https://github.com/pentacore/media-manager/compare/v1.10.1...v1.11.0) (2026-07-16)


### Bug Fixes

* **media-replacement:** scope library types per Sonarr connection ([d99e6f8](https://github.com/pentacore/media-manager/commit/d99e6f8117d6c414f9bca33fc367932e8e1e08e0))
* **media-replacement:** support Sonarr subtitle downgrades ([f385a24](https://github.com/pentacore/media-manager/commit/f385a24a288e79229b5db3ae1b66610e54f2109c))


### Features

* **deployment:** add production Inertia SSR ([60037ce](https://github.com/pentacore/media-manager/commit/60037cee3900b2f88fb1b1c8379e98872a897f80))

## [1.10.1](https://github.com/pentacore/media-manager/compare/v1.10.0...v1.10.1) (2026-07-15)


### Bug Fixes

* media settings and expand browser coverage ([0194135](https://github.com/pentacore/media-manager/commit/0194135c228edafa8fd5219a496fbbd79f41d78e))

# [1.10.0](https://github.com/pentacore/media-manager/compare/v1.9.1...v1.10.0) (2026-07-15)


### Bug Fixes

* **ai:** atomic cleanup finalizer and exact pending verification predicate ([6f8dc79](https://github.com/pentacore/media-manager/commit/6f8dc791429b2b67a503090510a0a2311f7e64c1))
* **ai:** close lost-wakeup window in cleanup verification handoff ([13872b4](https://github.com/pentacore/media-manager/commit/13872b463b8d01e20e61931134d05eb352c25b16))
* **ai:** conditional resume reopen, phase-gated blocklist, accurate result status ([fffa908](https://github.com/pentacore/media-manager/commit/fffa908f81c7e161b8131cea4a40d361b754d6d2))
* **ai:** coordinate cleanup/remonitor phase and scope resumable retries precisely ([e320f74](https://github.com/pentacore/media-manager/commit/e320f74c4fa3153611f9ba6670e835e8577eefa4))
* **ai:** durable suspension state, resumable-to-trackable retry, race-safe blocklist ([30c6be0](https://github.com/pentacore/media-manager/commit/30c6be09d653aeb4db3f4aa9621b0838217e5d35))
* **ai:** harden connection pinning, grab idempotency, and monitor lifecycle ([bf0b2f7](https://github.com/pentacore/media-manager/commit/bf0b2f758ec45979b0e80e23803440b086ac083c))
* **ai:** idempotent retry, indeterminate-grab safety, and no terminal-state regression ([4a38102](https://github.com/pentacore/media-manager/commit/4a38102940a16f89c4203b633bd07ba88883e05e))
* **ai:** pin replacement to approved connection; degrade webhook tracking gracefully ([f2741d2](https://github.com/pentacore/media-manager/commit/f2741d242e0d412d94257f2c67616c58646dd010))
* **ai:** reset cleanup checkpoint on reclaim and defer mid-cleanup verification ([952b239](https://github.com/pentacore/media-manager/commit/952b2399620054debaddc72ec836bfeb635e5d99))
* **ai:** resumable retry, durable monitor restore, fresh verify, packs deferred ([dca4fe1](https://github.com/pentacore/media-manager/commit/dca4fe179e9f53cd8f46d2c1952690f42a35838a))
* **ai:** resume on unfinished cleanup (cleanup_completed_at), covering worker crashes ([1f5e275](https://github.com/pentacore/media-manager/commit/1f5e275d337f40b368d242eec41381945f99f118))
* **ai:** satisfy CI pint and typefinder type-check ([395d6ef](https://github.com/pentacore/media-manager/commit/395d6ef684a20fa3b782f4e9cad9e6fae775c215))
* **ai:** season 0, season-pack mapping, and history correlation ([5d7a73f](https://github.com/pentacore/media-manager/commit/5d7a73f49c1ab6bc84c8dd21876a31bdbfc83450))
* **ai:** suppress auto-redownload race and reconcile stuck replacements ([0d68936](https://github.com/pentacore/media-manager/commit/0d68936c9011a859804cf7762a9f9e85bb4d7539))
* **anime:** address code review findings ([243d536](https://github.com/pentacore/media-manager/commit/243d53660a45863a46ee9f9ee03c9af565a0e3cf))
* **anime:** address follow-up review findings ([015f8ec](https://github.com/pentacore/media-manager/commit/015f8ec222f7f521518df37f1448f007bd7367e9))


### Features

* **ai:** add media replacement settings domain ([a7253cd](https://github.com/pentacore/media-manager/commit/a7253cd18070cf60a202fc304f5376e8dfcbdc3f))
* **ai:** configure subtitle replacement guidance ([cd4a459](https://github.com/pentacore/media-manager/commit/cd4a459c43f22940e091149a4e91aed7a02930df))
* **ai:** execute safe media replacements ([b78b931](https://github.com/pentacore/media-manager/commit/b78b9312f066f5ccbb70cce84514bd9b8745f5f9))
* **ai:** expose subtitle replacement workflow ([8eee2dc](https://github.com/pentacore/media-manager/commit/8eee2dcb7fce43700af482957468fb2c8c936338))
* **ai:** find subtitle replacement candidates ([5089931](https://github.com/pentacore/media-manager/commit/50899311b0295824c6f44a2c6ea9b19345e1b836))
* **ai:** inspect installed media subtitles ([037844f](https://github.com/pentacore/media-manager/commit/037844fdfdf76371aed1d96d8300fd638b6480a5))
* **ai:** persist media replacement attempts ([a504b34](https://github.com/pentacore/media-manager/commit/a504b34b1009f4b87bdd47586c7f9a8b71626e88))
* **ai:** queue approval-gated media replacements ([4d0111a](https://github.com/pentacore/media-manager/commit/4d0111a9533a34bac817c5b8df7e3c9b8a848d14))
* **ai:** rank subtitle replacement releases ([f6acfa6](https://github.com/pentacore/media-manager/commit/f6acfa680578a4328d4a2dd38d0892809b545281))
* **ai:** verify replacement subtitles after import ([fb3fce3](https://github.com/pentacore/media-manager/commit/fb3fce35fe5e320bd0d9e8ce283c2684625525da))
* **anime:** seasonal anime discovery and requests ([0054ea8](https://github.com/pentacore/media-manager/commit/0054ea868fdfa3e156c606003f63585c30270a2e))
* **arr:** add native release and media file APIs ([cafbe00](https://github.com/pentacore/media-manager/commit/cafbe00af366deab82839512686383312cf0a3e5))

## [1.9.1](https://github.com/pentacore/media-manager/compare/v1.9.0...v1.9.1) (2026-07-10)

# [1.9.0](https://github.com/pentacore/media-manager/compare/v1.8.0...v1.9.0) (2026-07-10)


### Features

* **emby:** allow a user to link multiple Emby accounts (self-service) ([bbeb75f](https://github.com/pentacore/media-manager/commit/bbeb75f6f896d5277a7360f8c80f0b05870bdd46))
* **emby:** allow an admin to link multiple Emby accounts to a user ([f6abdf1](https://github.com/pentacore/media-manager/commit/f6abdf1037797e448ff41eb83c8a51d72e3971ea))
* **emby:** expose all of a user's Emby links on the profile page ([f88db5e](https://github.com/pentacore/media-manager/commit/f88db5ee9881f0e182b1d7aee51d126ff9d0f0cd))
* **emby:** list linked Emby accounts on the profile page ([a472bb9](https://github.com/pentacore/media-manager/commit/a472bb9d62c3e68f2c7dea7bc1ecab4a7d73c7e0))
* **webhooks:** add handling_status to webhook events ([6f7fdd3](https://github.com/pentacore/media-manager/commit/6f7fdd3b8eedf4ff83909494ae6c4fa63bdb73de))
* **webhooks:** handlers report a handling status ([84d6e33](https://github.com/pentacore/media-manager/commit/84d6e33e35663c5eed606d8b5add851879f67f30))
* **webhooks:** link activity log entries to webhook events ([cb157cb](https://github.com/pentacore/media-manager/commit/cb157cbf95c101fe25f7cc285d4a9c42e8eaa86e))
* **webhooks:** persist handling status when processing events ([2d2cbeb](https://github.com/pentacore/media-manager/commit/2d2cbeb6e56772416f243191288150123075b434))
* **webhooks:** show handling detail on webhook log pages ([7daccb1](https://github.com/pentacore/media-manager/commit/7daccb126c0d8216dc224354319fca45c1e9cdaf))
* **webhooks:** surface handling data on webhook log index ([c376687](https://github.com/pentacore/media-manager/commit/c3766872b16943d0946eaaa21d1070903d7b1a1b))

# [1.8.0](https://github.com/pentacore/media-manager/compare/v1.7.3...v1.8.0) (2026-07-09)


### Features

* add app:check-version command with daily schedule ([7d05b97](https://github.com/pentacore/media-manager/commit/7d05b975b91b3ab37750f23ef857370623d4134e))
* add AppVersion helper for current/latest version state ([576818c](https://github.com/pentacore/media-manager/commit/576818cb75cecf7deb66ed7a91862f2505d0a160))
* bake APP_VERSION into production images from release tag ([eb1f6da](https://github.com/pentacore/media-manager/commit/eb1f6da22036da10250de077d24875e452028f87))
* display app version in sidebar footer with update hint ([2e49ce7](https://github.com/pentacore/media-manager/commit/2e49ce7471c6b9b14b0bbdd0693729f3e9156842))
* share app version data via Inertia for authenticated users ([20b2cf6](https://github.com/pentacore/media-manager/commit/20b2cf66a1e42738bba360a381f688375ba9de8f))

## [1.7.3](https://github.com/pentacore/media-manager/compare/v1.7.2...v1.7.3) (2026-07-09)


### Bug Fixes

* **ai:** count cached read/write tokens toward free pool usage ([dc27fc6](https://github.com/pentacore/media-manager/commit/dc27fc6f6b3e75b3cd482f05fd820b8ddea10b74))

## [1.7.2](https://github.com/pentacore/media-manager/compare/v1.7.1...v1.7.2) (2026-07-09)


### Bug Fixes

* **broadcasting:** survive config:cache for reverb client config ([98abd9d](https://github.com/pentacore/media-manager/commit/98abd9df5e74f84ce0eab8504a608fb039bf2e1a))

## [1.7.1](https://github.com/pentacore/media-manager/compare/v1.7.0...v1.7.1) (2026-07-09)


### Bug Fixes

* **ui:** bind Inertia create forms to Wayfinder .form() instead of .post() ([df9fa9a](https://github.com/pentacore/media-manager/commit/df9fa9ac7aa81997c79cfd97dbf27b148432a5fc))

# [1.7.0](https://github.com/pentacore/media-manager/compare/v1.6.0...v1.7.0) (2026-07-09)


### Bug Fixes

* **tests:** use derived non-matching user id in email verification test ([23a8e97](https://github.com/pentacore/media-manager/commit/23a8e976029be1fe53208e6591efeaa95de805e8))


### Features

* **ai:** add per-pool overflow behavior for free usage pools ([d35d650](https://github.com/pentacore/media-manager/commit/d35d6503bee0db20835a4197de4b224d2e5580c0))

# [1.6.0](https://github.com/pentacore/media-manager/compare/v1.5.0...v1.6.0) (2026-07-08)


### Bug Fixes

* **notifications:** prefix ntfy warning titles with service name ([c326bc0](https://github.com/pentacore/media-manager/commit/c326bc0685c7f563ae01da194c5c33e4ba51f53d))


### Features

* **admin:** external_url field on connection create/edit forms ([cf4afba](https://github.com/pentacore/media-manager/commit/cf4afba9dfe9be57f9b9a38c7d0d23ba9e00fe80))
* **notifications:** live NtfyChannel and mail via preference resolver ([0c7a120](https://github.com/pentacore/media-manager/commit/0c7a1208243c8aa4b43b7559e22e2616888cdccb))
* **notifications:** ntfy config and per-user topic ([fd2d0cd](https://github.com/pentacore/media-manager/commit/fd2d0cdb0882f6ab4d535500b75f8c0159e5372a))
* **notifications:** toNtfy payloads and preference-driven update notices ([9e09d78](https://github.com/pentacore/media-manager/commit/9e09d78775a6e4d3da63da9eb4d7278d12099c7b))
* **services:** add external_url column and linkUrl() helper ([c98d828](https://github.com/pentacore/media-manager/commit/c98d828ee13067e4cae4ce9b7e40e9233c91a132))
* **services:** user-facing links use external_url via linkUrl() ([7f70751](https://github.com/pentacore/media-manager/commit/7f7075152499a120fc994c3e423975f53c434ff7))
* **settings:** live mail/ntfy toggles, ntfy topic and test button ([0e0c88c](https://github.com/pentacore/media-manager/commit/0e0c88c1868a98b38ee6df932c155457c5ff42c9))

# [1.5.0](https://github.com/pentacore/media-manager/compare/v1.4.0...v1.5.0) (2026-07-08)


### Bug Fixes

* **ai:** measure pool caps against full period usage, not the display window ([74a1773](https://github.com/pentacore/media-manager/commit/74a1773e40adee82ea69f7f0f350aef59ad57fb3))
* **lint:** exclude .claude worktrees from eslint ([d8eebc9](https://github.com/pentacore/media-manager/commit/d8eebc9042b117c76c5385f248312a9790e3c633))
* pin package name to media-manager so container npm installs keep lockfile stable ([ef80524](https://github.com/pentacore/media-manager/commit/ef8052421de1e79dfbd0219c2470b7956a4fb992))
* **statistics:** buffer period boundary against clock-read drift ([723a8fd](https://github.com/pentacore/media-manager/commit/723a8fd1594f6b7b0fe9a0e1392d1bb3c5ea84e8))
* **statistics:** include cache tokens in ai.tokens rollup ([53a989e](https://github.com/pentacore/media-manager/commit/53a989eca1bc137237ae9cee2507e8a24e73d11f))
* **statistics:** post-merge review fixes for the statistics feature ([3854037](https://github.com/pentacore/media-manager/commit/385403788cdd9c4fab7bf2d18390bd0d5a5c6b31))
* **statistics:** read one period by window size in total/breakdown ([e38f1c9](https://github.com/pentacore/media-manager/commit/e38f1c94fcd211cbf1b23a3fa58e4726e59637ff))
* **ui:** export BreakdownMeter from the mm component barrel ([12acc33](https://github.com/pentacore/media-manager/commit/12acc33f778e6262933088632569b2db6075bf9a))
* update typefinder ([26f45e1](https://github.com/pentacore/media-manager/commit/26f45e1b140459fcc1c4a61a59d25f85600fda6c))


### Features

* **admin:** gate AI admin pages behind ai.enabled middleware ([07e54ea](https://github.com/pentacore/media-manager/commit/07e54ea50b2469457565271171eb87ffb38929ef))
* **admin:** TimeWindow-backed window filter on AI usage ([255686e](https://github.com/pentacore/media-manager/commit/255686e7528bb4b60136cb47039b2d6a9c97c57f))
* **ai:** add free usage pools schema and migrate per-row free tiers ([99f4a8a](https://github.com/pentacore/media-manager/commit/99f4a8ad4a968b96624ca6063b2a96791ec25026))
* **ai:** add FreeUsagePeriod enum with UTC calendar period math ([3df1799](https://github.com/pentacore/media-manager/commit/3df179990767033c87cddecaa2ea888cdfb70f76))
* **ai:** ai_model_rate_limits schema, model and price relation ([2db9bc0](https://github.com/pentacore/media-manager/commit/2db9bc01337f331161c62ee583a5b74af51c4b7c))
* **ai:** expose free usage pools on the AI usage dashboard ([ced1b28](https://github.com/pentacore/media-manager/commit/ced1b28794b30bb283758f9d7edf42980eabedc5))
* **ai:** free usage pool CRUD endpoints and prices-page wiring ([c04f798](https://github.com/pentacore/media-manager/commit/c04f798b4d64c7d638559a9ded40e64350eb0149))
* **ai:** persist model rate limits through price store/update ([194f3ca](https://github.com/pentacore/media-manager/commit/194f3ca995364af4ce6af2b179a4c38f2f1b11de))
* **ai:** pool-aware free usage status and period-bucketed discount ([cfa3077](https://github.com/pentacore/media-manager/commit/cfa30779e92d9021c37dbcad0fd660227128195c))
* **ai:** pools panel and pool assignment on the AI prices page ([31f2799](https://github.com/pentacore/media-manager/commit/31f2799016fe6f003235db3376c4de4f5068bd63))
* **ai:** rate limit editing in price dialogs and usage panel ([04cfc0d](https://github.com/pentacore/media-manager/commit/04cfc0dadfa166a722a1d4acfdc40aff7f59a0a1))
* **ai:** rate limit metric and rolling period enums ([1661ba6](https://github.com/pentacore/media-manager/commit/1661ba6953439f96b9b57dd4263c278585035e93))
* **ai:** render free usage pools panel on the AI usage dashboard ([bd80c11](https://github.com/pentacore/media-manager/commit/bd80c113109ed6e309145869db52b6b75ce61845))
* **ai:** rolling-window rate limit status on the usage dashboard ([c9d2e85](https://github.com/pentacore/media-manager/commit/c9d2e85f4d37c2629595cb6d2d65c0cf417eb4ec))
* **emby:** shared TimeWindowFilter on watch history page ([45a959f](https://github.com/pentacore/media-manager/commit/45a959f400846c3ef979268a6253601133b6c47e))
* **emby:** TimeWindow-backed since filter on watch history ([60a9a51](https://github.com/pentacore/media-manager/commit/60a9a519baf98cd3dcbbb0dc93fcf7d8d2713d05))
* **media:** real posters in series and movies index views ([1b367dc](https://github.com/pentacore/media-manager/commit/1b367dc91aa6b4b8154fa8960f00d921c71572a5))
* **requests:** render tmdb posters on request cards ([782adcc](https://github.com/pentacore/media-manager/commit/782adcc13e2f0dc40c491351ffcd55a09ac6fbf2))
* **requests:** resolve seerr poster paths alongside titles ([dc83af2](https://github.com/pentacore/media-manager/commit/dc83af2857b0c1389c8004d25b47d6c8ca1563dd))
* **search:** render result posters ([73709ec](https://github.com/pentacore/media-manager/commit/73709ec8e09409f947ff16323778a1dffa071313))
* **statistics:** split approval and resolved rate stat cards ([3914cfa](https://github.com/pentacore/media-manager/commit/3914cfa5970440731798ee0693cf69aba5786695))
* **stats:** admin operational statistics page ([cceede3](https://github.com/pentacore/media-manager/commit/cceede33a65654701e57d27c54078b9d291fa3b3))
* **stats:** hourly statistics aggregator with watermark ([18f9afb](https://github.com/pentacore/media-manager/commit/18f9afbe93b130fcf6e57f083c99765361a99317))
* **stats:** ingest listener for trim-safe webhook streams ([fc82eb3](https://github.com/pentacore/media-manager/commit/fc82eb34133049aeaf5456a3156d735bc412f1e5))
* **stats:** navigation entries for statistics pages ([0e73f99](https://github.com/pentacore/media-manager/commit/0e73f99d2f7a2dd06f6f6078440259efc708aa69))
* **stats:** rollup and service-metric retention pruning ([70d4bab](https://github.com/pentacore/media-manager/commit/70d4babb9e8104c8d5246ac74b273d14f4ff0393))
* **stats:** service gauge poller and daily library snapshot ([7f7c0f5](https://github.com/pentacore/media-manager/commit/7f7c0f5b000f983460a966a12b15fc63887532ee))
* **stats:** stat_rollups table, model, factory ([c2b9eae](https://github.com/pentacore/media-manager/commit/c2b9eaef7310e135c19450269f0fa60ffd88ee40))
* **stats:** statistics:backfill command ([268cd13](https://github.com/pentacore/media-manager/commit/268cd13a837c91ec1f6598e8edbea27e1e5ba030))
* **stats:** StatisticsRepository read layer ([8f6b119](https://github.com/pentacore/media-manager/commit/8f6b1198ad6101c1f02bc1fdad9dc47be392633e))
* **stats:** StatsRecorder additive/overwrite upsert service ([07e6113](https://github.com/pentacore/media-manager/commit/07e61138849cc3e6fc0bebb72f2e8eec2a32681b))
* **stats:** token-gated prometheus metrics endpoint ([23b647e](https://github.com/pentacore/media-manager/commit/23b647e1d83f77308db8e1fae65dfbcf2b0f1330))
* **stats:** user statistics page with charts ([16b8d5e](https://github.com/pentacore/media-manager/commit/16b8d5e0917b3e173294756e6f311b0a0d357b82))
* TimeWindow enum for shared table time filters ([38637b3](https://github.com/pentacore/media-manager/commit/38637b3b10b142dd42102bced36548bdf0739b1f))
* **ui:** hide AI admin sidebar links when AI is disabled ([e56b452](https://github.com/pentacore/media-manager/commit/e56b4525bd8e088fb2835709c6be6584ba84bc61))
* **ui:** optional src prop on Poster with gradient fallback ([76eb979](https://github.com/pentacore/media-manager/commit/76eb9798bc622bb63910e80740b3dd79806da6db))
* **ui:** shared TimeWindowFilter component on AI usage page ([b2641e5](https://github.com/pentacore/media-manager/commit/b2641e599e7e8cb7b83f2a417932adce2b19e6da))
* **ui:** tmdb poster url helper ([16eda65](https://github.com/pentacore/media-manager/commit/16eda65dc804b7ffaa3d2456fa45212f48a510a4))

## [1.3.1](https://github.com/pentacore/media-manager/compare/v1.3.0...v1.3.1) (2026-06-23)


### Bug Fixes

* **ci:** create local refs for configured release branches ([7c71ada](https://github.com/pentacore/media-manager/commit/7c71adada1503558a14f94e20d1e99a405fac704))

# [1.3.0](https://github.com/pentacore/media-manager/compare/v1.2.0...v1.3.0) (2026-06-23)


### Bug Fixes

* **auth:** verify email for SSO and Emby logins ([03c65ee](https://github.com/pentacore/media-manager/commit/03c65ee1ddcd0875343743201dfa915c34ff1b99))


### Features

* **ai:** DecisionAgent — autonomous handling of inbound webhook events ([#41](https://github.com/pentacore/media-manager/issues/41)) ([b824fb5](https://github.com/pentacore/media-manager/commit/b824fb581cbdb358e775e6311ddd6c45f44d4978))

# [1.2.0](https://github.com/pentacore/media-manager/compare/v1.1.1...v1.2.0) (2026-05-03)


### Bug Fixes

* **emby:** collapse playback events into one row per PlaySession ([17a8194](https://github.com/pentacore/media-manager/commit/17a8194fe56f5adef67fd10774b2e7fe6883080a))


### Features

* **emby:** backfill watch history from Emby REST API ([b8d9b89](https://github.com/pentacore/media-manager/commit/b8d9b89d44668c2f2182dce5f58dea612a67318f))

## [1.1.1](https://github.com/pentacore/media-manager/compare/v1.1.0...v1.1.1) (2026-05-02)


### Bug Fixes

* fix trigger docker build on tag ([11ca4aa](https://github.com/pentacore/media-manager/commit/11ca4aad7da76c23495d367126fca25026a7b078))

# [1.1.0](https://github.com/pentacore/media-manager/compare/v1.0.3...v1.1.0) (2026-05-02)


### Bug Fixes

* **arr:** only treat existing Webhook notifications as upsert targets ([f0019b1](https://github.com/pentacore/media-manager/commit/f0019b1ac93e91c97bc8f0606ecd8500a54595c3))
* **ui:** use clipboard helper to avoid undefined navigator.clipboard in HTTP contexts ([46cd31b](https://github.com/pentacore/media-manager/commit/46cd31bbb482389a3c4a84bf98da423eb1fa1411))
* **webhooks:** extract event_type per service instead of camelCase only ([8ffbd71](https://github.com/pentacore/media-manager/commit/8ffbd713d4a133da7967d9bba5e638c3366cca6f))


### Features

* **admin:** add configureWebhook action to push our webhook into Sonarr/Radarr/Prowlarr ([709edee](https://github.com/pentacore/media-manager/commit/709edeeab3f46930a159b14da22cac542f31e1c0))
* **arr:** add notification CRUD + configureWebhook upsert on ArrClient ([bc3a4d9](https://github.com/pentacore/media-manager/commit/bc3a4d9a608a31a331cc659528ed3ffc6386990e))
* **ui:** add 'Configure on service' button on connection edit page ([2fd699b](https://github.com/pentacore/media-manager/commit/2fd699bb7c466c51d29672f936448f1fc7ac0900))
* **ui:** add copyToClipboard helper with secure-context fallback ([4253914](https://github.com/pentacore/media-manager/commit/4253914759a1f1fc8f57e0b6b1d2fca42185b7e8))

## [1.0.3](https://github.com/pentacore/media-manager/compare/v1.0.2...v1.0.3) (2026-05-02)

## [1.0.2](https://github.com/pentacore/media-manager/compare/v1.0.1...v1.0.2) (2026-05-02)


### Bug Fixes

* **release:** checkout branch tip, not workflow_run head_sha ([d1a2cdb](https://github.com/pentacore/media-manager/commit/d1a2cdb9482c6404d714cb495cf064439e82078a))

## [1.0.1](https://github.com/pentacore/media-manager/compare/v1.0.0...v1.0.1) (2026-05-02)


### Bug Fixes

* **reverb:** inject config at runtime via meta tag ([2a80ead](https://github.com/pentacore/media-manager/commit/2a80ead70e747c177956c618342eb270a57fbbd1))

# 1.0.0 (2026-05-01)


### Bug Fixes

* add success badge variant and status variant ([9c5b5fe](https://github.com/pentacore/media-manager/commit/9c5b5fef6de43ab9703bc46b6c6ff04dfa7868be))
* **ai-usage:** cast scenario rate parameters to ::numeric in Postgres ([c137569](https://github.com/pentacore/media-manager/commit/c137569462326f26912f4350fe7e8cb41846c428))
* **ai-usage:** match dated model ids against base price + emit ISO timestamps ([b3d1231](https://github.com/pentacore/media-manager/commit/b3d123172417ac235b13a4483327a04477283ac2))
* **ai:** add object schema for ProposeWorkflowTool steps array ([4cc25d6](https://github.com/pentacore/media-manager/commit/4cc25d6dced77114885613e777e167f6b4532513))
* **ai:** address Phase 2 review findings ([a62f13c](https://github.com/pentacore/media-manager/commit/a62f13c03b51d7567e03fb4c3e8690914944b3a7))
* **ai:** drop double-bound Event::listen calls in AIServiceProvider ([1f7370c](https://github.com/pentacore/media-manager/commit/1f7370c92691d6a10b45bb7beed6d3050beb0f28))
* **ai:** log full provider response body on AI request failure ([cff7c48](https://github.com/pentacore/media-manager/commit/cff7c486c691b20ffdf933ec0712ed9f1739e525))
* **ai:** mark every UpsertModelPriceTool property as required ([9fbc4b4](https://github.com/pentacore/media-manager/commit/9fbc4b4cf62a29a1f5579d4a6eaf2636a7a22ac7))
* **ai:** mark optional tool params required+nullable for OpenAI strict mode ([cf0f1a1](https://github.com/pentacore/media-manager/commit/cf0f1a1b6452bcbcf4337c75f3a63ce4faf5f369))
* **ai:** reset chat conversation on agent switch ([ae6a8ff](https://github.com/pentacore/media-manager/commit/ae6a8ff59021019b947cd356c4a5ac5dd51b01f5))
* **ai:** route to OpenAI by default; document the real env keys ([5e8c65a](https://github.com/pentacore/media-manager/commit/5e8c65a63b50ea08a45a147770700c08b0f28bd9))
* **ai:** safe-encode tool results + refresh README for new architecture ([9413f71](https://github.com/pentacore/media-manager/commit/9413f71fb0730edb8665a588f0fdd97650fe4f45))
* **ai:** steer TMDB/Trakt fallback on tool_failed envelope (not on raw exception text) ([2544880](https://github.com/pentacore/media-manager/commit/254488084d0189271766b7e6b6bc618dfe0ad0cf))
* all enums should use EnumUtils ([c44f7dc](https://github.com/pentacore/media-manager/commit/c44f7dc8250932d735f337fb553bef92bbeb688d))
* **ci:** force sqlite for js-lint type generation ([2e48a8a](https://github.com/pentacore/media-manager/commit/2e48a8afa82ac179ddfa1feedd5baff162c872e4))
* **ci:** migrate sqlite before typefinder so schema introspection works ([def95b0](https://github.com/pentacore/media-manager/commit/def95b0cd029c93f3b62641bf418dbbf0f471c32))
* **ci:** revert AI mode default + install Playwright browsers ([fd3b7e4](https://github.com/pentacore/media-manager/commit/fd3b7e4429c685d01376c39686f449c54f3b7922))
* cleanup and performance fixes ([e8d5c05](https://github.com/pentacore/media-manager/commit/e8d5c051b89dd360d2fb92fe44a8bf6af07be324))
* connection table restructuring, trigger check jobs on creation/update ([52cb2ef](https://github.com/pentacore/media-manager/commit/52cb2efc8b8a80800eee532330785f5854de1116))
* **docker:** create storage framework dirs before booting artisan in builder ([7f05ee5](https://github.com/pentacore/media-manager/commit/7f05ee515a206f1095a4437c6d6b2089378e6fe1))
* drop Postgres types + views on test DB refresh ([07445d7](https://github.com/pentacore/media-manager/commit/07445d7736cfbffdb80458caf730073bf9aeed0c))
* **env:** MEDIAMANAGER_AI_MODE=executive in dev .env.example ([954754a](https://github.com/pentacore/media-manager/commit/954754aee65585a254fbe0c58b19443b5185928a))
* **fortify:** keep views=true default; required for Inertia view bindings ([e46ccdf](https://github.com/pentacore/media-manager/commit/e46ccdf79dbb29736f4e2012a67487cd8a64519f))
* image ref ([4cb7d47](https://github.com/pentacore/media-manager/commit/4cb7d470b9a8da2d11cfcdf38b56f839bae104b6))
* **library:** humanize history + queue status labels ([0cd7c64](https://github.com/pentacore/media-manager/commit/0cd7c6472ec1ee76daacca6c444b97d755abea14))
* make default seeded user an admin ([10ee53b](https://github.com/pentacore/media-manager/commit/10ee53bda1211c7518de1e7c6f790de58a4d082f))
* null-safe JSON coercion on all service client array returns ([3b95d81](https://github.com/pentacore/media-manager/commit/3b95d8135cf5809b2e1207d18a673b823738d02c))
* **palette:** bind global Cmd/Ctrl+K listener inside onMounted ([384856d](https://github.com/pentacore/media-manager/commit/384856d487e8dde9a8202530456d7e53dfa11d90))
* price fetcher more providers ([48a5525](https://github.com/pentacore/media-manager/commit/48a5525da8cb7f7d22754af947649a8d0525f881))
* **prowlarr:** clear PROWLARR_* env in ServiceConnectionSeeder test setup ([4aa0e52](https://github.com/pentacore/media-manager/commit/4aa0e52de81d37954397dbbd54739d31f2513e0d))
* **prowlarr:** trim indexer payload + handle deferred prop in Edit.vue ([0b4f93f](https://github.com/pentacore/media-manager/commit/0b4f93fe331aad67d329ba9b271deb34a890ee8f))
* **realtime:** close four stale-data gaps on the live pages ([d86cd0f](https://github.com/pentacore/media-manager/commit/d86cd0f8838780512ca6624e58474782364dae2d))
* reasoning field not being retained ([5562993](https://github.com/pentacore/media-manager/commit/556299395da4c7bfb8a171a479039c8f02b782bf))
* **search:** split per-section result count ([fbb0ebc](https://github.com/pentacore/media-manager/commit/fbb0ebcc206b06c5adab19350f9b498a7a3ed8ae))
* **search:** surface existing Seerr requests via /search + details ([dbfa8e2](https://github.com/pentacore/media-manager/commit/dbfa8e23bc9db56d0698d258167ef0f7e5880930))
* **seerr:** correct request status filters and available count ([9fb1a71](https://github.com/pentacore/media-manager/commit/9fb1a7151495e3dd1832bf4e6618d03cd4749035))
* **seerr:** point Open-in-Emby button at the Emby connection ([3eecee8](https://github.com/pentacore/media-manager/commit/3eecee8751ad1548e7187919117d1f1570c1a7a7))
* stop leaking AI exception messages and authenticate GitHub release lookups ([d505ac5](https://github.com/pentacore/media-manager/commit/d505ac5075a5a62a6fdbe6756807ffe23759568b))
* **test:** unset SABNZBD env in ServiceConnectionSeederTest ([a5f88a1](https://github.com/pentacore/media-manager/commit/a5f88a19472cc6c9e16d3fa881cb77eba80b3b57))
* transient vs permanent failure handling in ExecuteActionRequest ([b129270](https://github.com/pentacore/media-manager/commit/b129270a5622b145046e44d2d28b27b613be9a46))
* tuning production image ([d2a7693](https://github.com/pentacore/media-manager/commit/d2a7693199e52ee5c6dc71d1da73643dd7036f35))
* **types:** add download_id to QueueRow + drop preserveScroll ([926e0ff](https://github.com/pentacore/media-manager/commit/926e0ffece708a828b030efe751d0abcb3084c89))
* **ui:** humanize activity-log labels, fix narrow-window clipping, warm intervention badge ([75586a1](https://github.com/pentacore/media-manager/commit/75586a1dc7de5fdcc45f508a37e7aaa2101818ea))
* useNotifications subscribes to the dashboard channel ([3135726](https://github.com/pentacore/media-manager/commit/3135726c0cce67538474ae98c4469ed54cb50a7c))


### Features

* a bunch of features and fixes ([182060b](https://github.com/pentacore/media-manager/commit/182060bed5b6c23a43059322b4bfe384bb3d2640))
* ActivityLog entries for ActionRequest lifecycle ([109efe9](https://github.com/pentacore/media-manager/commit/109efe90a072786439c4244f457ae4a50f49ed7f))
* add a custom user agent to clients ([50e07d4](https://github.com/pentacore/media-manager/commit/50e07d4c659648596a23d43254f74ffc16118eac))
* add admin navigation to sidebar ([31790cb](https://github.com/pentacore/media-manager/commit/31790cb03f6e593a922de6a25eb517e9f65f25dd))
* add all Phase 1 database migrations ([0fe4f03](https://github.com/pentacore/media-manager/commit/0fe4f03912837fec1b26906b67b309c2c0fc3b1c))
* add all Phase 1 models and factories ([633b85e](https://github.com/pentacore/media-manager/commit/633b85e230a928f8726a6419b883bbee5fb580cd))
* add Authentik OIDC authentication ([f60a07c](https://github.com/pentacore/media-manager/commit/f60a07cd42a7c8ce6164e4d9b5fe4069a5ea158e))
* add create local user from admin panel ([5e8eea4](https://github.com/pentacore/media-manager/commit/5e8eea48bbaa0132b7256ad5b110033bce9c1e38))
* add Emby credential authentication ([5ab51f6](https://github.com/pentacore/media-manager/commit/5ab51f65f7f9e961b2620f4ae2cf6a5cb2ca939b))
* add EnsureUserHasRole middleware ([8223762](https://github.com/pentacore/media-manager/commit/8223762cb7dee70db9e3de30d466157f0e6671de))
* add FindOrCreateSsoUser action with first-user-admin logic ([75af683](https://github.com/pentacore/media-manager/commit/75af683b6e861c9d16f97f3bf8d9dba6b2c617e7))
* add foundation enums and enable RefreshDatabase ([83f964d](https://github.com/pentacore/media-manager/commit/83f964d3f9bb51bf0792c021d1aa6d499e4f8d71))
* add Open-in-Service button across service pages ([658e51b](https://github.com/pentacore/media-manager/commit/658e51b4cc90a5e0f69e3af4b7d4777729d98a73))
* add option to set password directly when creating users ([684acc3](https://github.com/pentacore/media-manager/commit/684acc31e499e9798313d245725d54a7721b14cd))
* add service connection admin CRUD ([16f1102](https://github.com/pentacore/media-manager/commit/16f110285fc6103d884c8f70b0978e729ce9597a))
* add service connection admin frontend pages ([6f335a3](https://github.com/pentacore/media-manager/commit/6f335a32f951b2ff3204de093f171effdf311882))
* add user management admin backend ([7a14551](https://github.com/pentacore/media-manager/commit/7a14551d74559e6a9ce62ce3bcc9471a2da95a14))
* add user management admin frontend ([dd86cda](https://github.com/pentacore/media-manager/commit/dd86cdabe97fc5b51867bf3df7a66256a39bfc47))
* add webhook endpoint with token authentication ([a452400](https://github.com/pentacore/media-manager/commit/a4524007fcc6c8f55e06afe26b0e973ffe1b1d63))
* **admin:** read-only Jobs page ([5c73b14](https://github.com/pentacore/media-manager/commit/5c73b148789b27184691fed26c169a755de10ddf))
* **admin:** webhook log viewer + TODO checkboxes ([b23e0c5](https://github.com/pentacore/media-manager/commit/b23e0c5a496d8003faebbd36d3a80e3d5c0459b4))
* **ai-prices:** queue refresh job + websocket lifecycle ([0188a78](https://github.com/pentacore/media-manager/commit/0188a78e0e5621ba9fe18905e6fbbdc337f8f1f9))
* **ai-usage:** per-call price snapshot, drill-down detail modal, and triggering-user attribution ([ca44c8a](https://github.com/pentacore/media-manager/commit/ca44c8af86cfffd21618e61d5aa75a0d1afd91cc))
* **ai-usage:** persist agent response and make detail modal scrollable ([707714b](https://github.com/pentacore/media-manager/commit/707714b623f35099a4840925844635a7229d07ef))
* **ai-usage:** subtract per-model free quotas from spend + new panel ([0d9d5fb](https://github.com/pentacore/media-manager/commit/0d9d5fbb9f975124ed98c2e06061e000e81acfa3))
* **ai:** AddSeriesTool + add_series executor + seed ([97b5e5a](https://github.com/pentacore/media-manager/commit/97b5e5a87d60ac6083f97ad52df8ec4653c68893))
* **ai:** admin usage dashboard and model-price CRUD ([07e8a7b](https://github.com/pentacore/media-manager/commit/07e8a7b59ee82c26807f6376823cfba9f6d85f34))
* **ai:** ai_proposed_workflows table + model + status enum ([1af2f99](https://github.com/pentacore/media-manager/commit/1af2f9901209420213d35b3e1adfd14053bf1e75))
* **ai:** BaseTool with risk-tiered safety and never-throw guarantee ([b14b833](https://github.com/pentacore/media-manager/commit/b14b833d049a8c61d51790eadc1ab58bd94d314c))
* **ai:** batch pricing fields + tier toggle ([0ff3ea0](https://github.com/pentacore/media-manager/commit/0ff3ea0ad2584d54b7fcac0a55cc3781919484af))
* **ai:** chat confirm card + ProposeWorkflow continuation handling ([62ecd9e](https://github.com/pentacore/media-manager/commit/62ecd9e5551288a84a8b1cd38d6b7ec48ec9812c))
* **ai:** chat uses MediaAgent — drop agent picker from UI and API ([60755f1](https://github.com/pentacore/media-manager/commit/60755f142f58a593ba3e0f11e844656e45946e24))
* **ai:** conversation store decorator heals orphan tool calls ([12a3cb8](https://github.com/pentacore/media-manager/commit/12a3cb86fc69822fa58e542fcf15d78ace491b16))
* **ai:** Emby MarkAsWatched + MarkAsUnwatched tools (SafeWrite) ([0ac3057](https://github.com/pentacore/media-manager/commit/0ac3057d1bee62d74aaf66cb8965637e3901529b))
* **ai:** Emby tools (NowPlaying, WatchHistory, LibraryScan) on BaseTool ([6a126d3](https://github.com/pentacore/media-manager/commit/6a126d3ca00de4d4faa09776a191914f18ee379d))
* **ai:** MediaAgent registers Phase-2 tools + workflow-batching guidance ([f39e915](https://github.com/pentacore/media-manager/commit/f39e915e338a15dfc3c6bd139573e4b95611b130))
* **ai:** MediaAgent registers Phase-3 metadata tools + recommendation guidance ([271baab](https://github.com/pentacore/media-manager/commit/271baab02291f321ec70dca710874caa79013d51))
* **ai:** MediaAgent unified — 19 tools, single system prompt ([fa53e26](https://github.com/pentacore/media-manager/commit/fa53e26ec84352af04887d055b03a598050e6403))
* **ai:** MonitorSeries + SetSeriesQualityProfile tools + executors ([3ddbb4b](https://github.com/pentacore/media-manager/commit/3ddbb4b8c6728a657b538c3c3442008a5cba8f5c))
* **ai:** monthly budget caps — soft notify + hard halt ([512a650](https://github.com/pentacore/media-manager/commit/512a6509c8278675d5daa8d3a9f0053f9bc54ea9))
* **ai:** per-agent model selection, usage telemetry, advisory mode ([a686170](https://github.com/pentacore/media-manager/commit/a6861705e17ee2841d8651110bed78e1b362eb4b))
* **ai:** PriceFetcherAgent — live online pricing refresh + tests ([fa4b0b8](https://github.com/pentacore/media-manager/commit/fa4b0b8c1aa00573c1a7b5aeae2cae5bebf919f9))
* **ai:** ProposeWorkflowTool — store proposal, return awaiting_confirmation ([1a525d8](https://github.com/pentacore/media-manager/commit/1a525d804e02ebd5127c72ca8910c8da82d39e0a))
* **ai:** Prowlarr tools (SearchIndexers, ListIndexers) on BaseTool ([077df90](https://github.com/pentacore/media-manager/commit/077df90d03493d1eca64eca23494e7717392120c))
* **ai:** prune-proposed-workflows command + scheduler + browser e2e ([c3117f5](https://github.com/pentacore/media-manager/commit/c3117f56a8ca1fa451a8d1a88f63865779583125))
* **ai:** Radarr Add/Monitor/SetQualityProfile tools + executors ([af7c591](https://github.com/pentacore/media-manager/commit/af7c5915f108b3ccf22857a6f164330283d3d7c1))
* **ai:** Radarr tools (Search/Get/Delete) on BaseTool ([91e4fd4](https://github.com/pentacore/media-manager/commit/91e4fd48169fb62148a0b7d01e1eadce5c74df8b))
* **ai:** refresh prices, grouped model select ([bd2a08f](https://github.com/pentacore/media-manager/commit/bd2a08f6f98a82d23f04ad3a633910342dc83f97))
* **ai:** Seerr Approve/Decline tools + executors ([dfef265](https://github.com/pentacore/media-manager/commit/dfef265667c7322e05654f4a5c7b13ff03fe47d7))
* **ai:** Seerr tools (Search/Discover/GetTitle/ListPending/Cleanup) on BaseTool ([c8e437e](https://github.com/pentacore/media-manager/commit/c8e437e4924bbd5bff6f1f5b4257e23542611e4d))
* **ai:** Sonarr tools (Search/Get/Delete) on BaseTool ([cf06ffb](https://github.com/pentacore/media-manager/commit/cf06ffb70a8a7c45591c7cd5b8be488469759df2))
* **ai:** system tools (GetServiceStatus, QueryActivity) on BaseTool ([02791bc](https://github.com/pentacore/media-manager/commit/02791bca2e026be6c62d23b1dc1121bace8f8d46))
* **ai:** TMDB tools — TmdbGetTitle / TmdbGetSimilar / TmdbGetCredits ([7810d1f](https://github.com/pentacore/media-manager/commit/7810d1ff010d9a214bdf66e406b33e34b969089c))
* **ai:** TmdbClient::getSimilar + getCredits ([75f9924](https://github.com/pentacore/media-manager/commit/75f99240091fcaf9ce494ff30228fed0909d95a1))
* **ai:** TmdbClient::getTitle + services config entries (TMDB + Trakt) ([21a3482](https://github.com/pentacore/media-manager/commit/21a3482c2ad4184c4b6ceb2c3cdd468323c1c182))
* **ai:** Trakt tools — TraktGetTrending / TraktGetPopular / TraktGetList ([a2d71cb](https://github.com/pentacore/media-manager/commit/a2d71cbbc052a5be9bcb1ad1644ae1b79992a914))
* **ai:** TraktClient — getTrending / getPopular / getList ([0a655de](https://github.com/pentacore/media-manager/commit/0a655de4e276404f91af5c7047ba769a6f3bb861))
* **ai:** what-if scenario on usage dashboard ([a9c6c77](https://github.com/pentacore/media-manager/commit/a9c6c7759d37545db78cbdfbc25316342a02bdc7))
* broadcast activity, version, connection lifecycle, processed webhooks ([366acd0](https://github.com/pentacore/media-manager/commit/366acd0015be8e08971c4895562ac7014ff1d17a))
* **cache:** BaseServiceCache abstract + mediamanager.cache config (TTLs + driver) ([fbdf594](https://github.com/pentacore/media-manager/commit/fbdf594c412eb301d27940a6765dda529525506a))
* **cache:** ProwlarrCache wraps indexer reads (TTL-only invalidation) ([cc72d6e](https://github.com/pentacore/media-manager/commit/cc72d6e07f5fd5f1692f556e7cfe8277c3229f23))
* **cache:** RadarrCache wraps 5 read methods + busts on webhook + local writes ([fb3e932](https://github.com/pentacore/media-manager/commit/fb3e932b87b4f8f1934aff76885de08957fe136c))
* **cache:** SeerrCache wraps 8 read methods + busts on webhook + local writes (controller + actions) ([4989693](https://github.com/pentacore/media-manager/commit/4989693fd0962d2d8f01c412d4e01fca70bd80a6))
* **cache:** SonarrCache wraps 6 read methods + busts on webhook + local writes ([67e5dbf](https://github.com/pentacore/media-manager/commit/67e5dbf4964a1184a48204754158cf72136426ad))
* **cache:** TmdbCache wraps title/similar/credits (TTL-only metadata) ([17320b9](https://github.com/pentacore/media-manager/commit/17320b93ae9d853a81f77d5993f0a7dbcb18284d))
* **cache:** TraktCache wraps trending/popular/list (TTL-only) ([05df957](https://github.com/pentacore/media-manager/commit/05df9574b6c6bf5ca3697de19557f02688773cdb))
* check Emby version via MediaBrowser/Emby.Releases ([e22ab12](https://github.com/pentacore/media-manager/commit/e22ab12d9931219eaf45a484f13a7923de30ebb2))
* Cmd+K command palette and live Now Playing ([2ca2ae2](https://github.com/pentacore/media-manager/commit/2ca2ae26f66922d0f5f4df29bd390131935858ba))
* configure Authentik OIDC provider ([f871dfc](https://github.com/pentacore/media-manager/commit/f871dfc843301f25dd0f51dc6173b0bac5e619a8))
* **console:** users:create command ([f2bad73](https://github.com/pentacore/media-manager/commit/f2bad73ef9b77220812fbccb807c33fa76eff7f1))
* dedicated Activity Log page ([7e96ce6](https://github.com/pentacore/media-manager/commit/7e96ce6320bb242d169dcdaf9fc2d6a98dabf42e))
* demo:fake-webhooks artisan command for realtime smoke-testing ([8c9aca2](https://github.com/pentacore/media-manager/commit/8c9aca24fee7cfe67ca2edd59091c7b9edc49bd9))
* **d:** per-request AI mode + price refresh + notifications + topbar AI ([f6e5e90](https://github.com/pentacore/media-manager/commit/f6e5e90b89baf694b347ef8f58c04e3d88d2fa99))
* **emby:** Profile self-link card + admin link-by-username + Emby import ([459f671](https://github.com/pentacore/media-manager/commit/459f671901d84cacde9edd9ec55feae548d867da))
* expand Seerr client + point at canonical repo ([76fc272](https://github.com/pentacore/media-manager/commit/76fc272dc5e90874994dc70eb0f6c7a8f33794f1))
* expanded webhook coverage (Radarr + Seerr + Sonarr events) ([39b54ab](https://github.com/pentacore/media-manager/commit/39b54abb15f39ac610dae5a629dec5c85bed4e8d))
* **filters:** add Today preset to time-range pickers ([c8c2a52](https://github.com/pentacore/media-manager/commit/c8c2a5254b63db50842da0e458c746f393b424f2))
* generic realtime composables (useRealtimeList, useRealtimeReload, useConnectionState) ([2c294d8](https://github.com/pentacore/media-manager/commit/2c294d8212a21374dfb35334fae2366a5d675cf5))
* **library:** add a History tab next to the queue view ([2db67d3](https://github.com/pentacore/media-manager/commit/2db67d354af2f7f114102921153a41a07899ddc0))
* **library:** admin actions to remove or blocklist queue items ([384346f](https://github.com/pentacore/media-manager/commit/384346fb7806030a90d8d280e4cf7a52e4da8ba7))
* **library:** combined Sonarr + Radarr download queue page ([0c0eb4a](https://github.com/pentacore/media-manager/commit/0c0eb4a65ac2263ec0d956af9a23d820fd18692e))
* **library:** force-grab a delayed Sonarr/Radarr queue item ([18bbc83](https://github.com/pentacore/media-manager/commit/18bbc839ab44951e36db95b820c6f119b8584236))
* **library:** handle ManualInteractionRequired webhooks + intervention badge ([47b9a64](https://github.com/pentacore/media-manager/commit/47b9a645e9bc2294885d192e71377874dafa5f9d))
* **library:** link to Sonarr/Radarr activity log from index pages ([c056cd7](https://github.com/pentacore/media-manager/commit/c056cd7f8f846441560822a2a3268be341bc4c0b))
* **library:** manual import dialog for stuck queue items ([7fdc82a](https://github.com/pentacore/media-manager/commit/7fdc82ad7409455ad94ca0babf633bf3c990ea5f))
* live Activity Log, Action Requests, Watch History, Dashboard ([8f35c7f](https://github.com/pentacore/media-manager/commit/8f35c7fc63884a8691d055704eb88283ae479e28))
* live nav badges for Action Requests and Now Playing ([78a8ba1](https://github.com/pentacore/media-manager/commit/78a8ba1910b57f4640a9d7c47885d4264c947075))
* live Series/Movies/Requests indexes and admin Connections ([c95b7b9](https://github.com/pentacore/media-manager/commit/c95b7b9373de50b1c64f78d740ca8f7b01875dd5))
* **metrics:** Phase 3b sparklines + per-path disk display picker ([d50a773](https://github.com/pentacore/media-manager/commit/d50a77353c1904896aaf273aa5adba181d0edd94))
* **metrics:** service_metrics table + repository + UI wiring (Phase 3a) ([9a667e2](https://github.com/pentacore/media-manager/commit/9a667e201a593c23e27b691d9494e94772ba4a59))
* **notifications:** per-user channel preferences + ServiceWarning notification ([f80d0a5](https://github.com/pentacore/media-manager/commit/f80d0a57721ca0482512c17be4fb8e094b26e6c7))
* notify admins on detected service updates ([251c6a5](https://github.com/pentacore/media-manager/commit/251c6a5fa0e04379d63ee91c95d1c46f7352c8eb))
* per-user notification channel ([2da1a39](https://github.com/pentacore/media-manager/commit/2da1a39bb61d7ff0af4239d6798d381751d2937a))
* Phase 3 — service clients, test connection, EnumUtils adoption ([bc80d3a](https://github.com/pentacore/media-manager/commit/bc80d3ad6f4a4255348e234f99de0340be7d24d5))
* Phase 4 (real-time) + Phase 5 (media UI) ([e5399a5](https://github.com/pentacore/media-manager/commit/e5399a57c68d17307f3b09958431b5f26f773fd3))
* Phase 6 — Emby monitoring ([94a022c](https://github.com/pentacore/media-manager/commit/94a022c99da66453aff5bd6a3d88cca490a5bf04))
* Phase 7 — Action Orchestration ([d542626](https://github.com/pentacore/media-manager/commit/d542626d0299992f41463deb78c3811c6400bdd2))
* Phase 8 — Health & Versions ([0adaa5e](https://github.com/pentacore/media-manager/commit/0adaa5edb4f5ab3fa4043459f40af26300e21fb5))
* Phase 9 — AI Integration ([8d76503](https://github.com/pentacore/media-manager/commit/8d765038486b9e0051f3922ec0e5b177ccde0faf))
* production Docker image (FrankenPHP + Octane) and consolidated CI ([b219301](https://github.com/pentacore/media-manager/commit/b2193010dac5d0347b065db800419748f6f4e7e4))
* **prowlarr:** /prowlarr/search page + controller ([b38d456](https://github.com/pentacore/media-manager/commit/b38d456bb32af8f901284a48814d1f01bf3ec4f6))
* **prowlarr:** add ServiceType case + factory state ([c356c25](https://github.com/pentacore/media-manager/commit/c356c2505426527ee351ce7c1f5f93b559853607))
* **prowlarr:** admin endpoint to test a configured indexer ([d0ef4b4](https://github.com/pentacore/media-manager/commit/d0ef4b4a5636291aa81ca64370a9a8e8e8b58bda))
* **prowlarr:** deferred indexer list on Service Health page ([2a38f38](https://github.com/pentacore/media-manager/commit/2a38f3841ea15889737646ee75a60235d1aa3d01))
* **prowlarr:** dispatch ProwlarrWebhookHandler from ProcessWebhookEvent ([a660fb6](https://github.com/pentacore/media-manager/commit/a660fb68a6edce3a24c4870051a88e086b14d34d))
* **prowlarr:** ProwlarrClient with search/list/test/stats methods ([830bb70](https://github.com/pentacore/media-manager/commit/830bb70dfd7c6f0878823c32dd489868179b2d3b))
* **prowlarr:** show configured indexers + test buttons on connection edit ([3992315](https://github.com/pentacore/media-manager/commit/3992315b4d52b72e4e52a46cf66c1a8fe703f45d))
* **prowlarr:** sidebar nav, smoke test, seeder, env example ([237c0dc](https://github.com/pentacore/media-manager/commit/237c0dc3553c93f22702218984c2388e038aaf72))
* **prowlarr:** webhook handler for Test/Health/HealthRestored/ApplicationUpdate ([4b3c261](https://github.com/pentacore/media-manager/commit/4b3c261447b3dc98a6cb93408621ca7b4fcca883))
* **prowlarr:** wire latest-version checks to Prowlarr/Prowlarr GitHub repo ([68f858c](https://github.com/pentacore/media-manager/commit/68f858c93faa443146ccb96a0c29579d54005f7f))
* **prowlarr:** wire ProwlarrClient into ServiceClientFactory ([2ad8778](https://github.com/pentacore/media-manager/commit/2ad8778b4ec147beb50f5a23f155d25a134b2fbd))
* realtime connection indicator in sidebar header ([ba2819f](https://github.com/pentacore/media-manager/commit/ba2819f985d73c95394878998e5f11400c174288))
* rebroadcast dashboard stats on every relevant event ([116c749](https://github.com/pentacore/media-manager/commit/116c749ca59587885bbe283c9304b7cf46f56b61))
* replace user creation with invite flow ([6771a9b](https://github.com/pentacore/media-manager/commit/6771a9b47c2d3ec05dae53b7ddbf18a17f432ded))
* **sabnzbd:** brand color + drop /sabnzbd path prefix ([e453804](https://github.com/pentacore/media-manager/commit/e4538042d4d51e27c6ca4ad1c3515c715fe92600))
* **sabnzbd:** integrate downloader + queue page ([faa5be2](https://github.com/pentacore/media-manager/commit/faa5be22d2c816a761a572db6337d617f3b4957f))
* **sabnzbd:** per-connection hidden_categories filter ([8edd22c](https://github.com/pentacore/media-manager/commit/8edd22cebaef53c91b4b900dc8b65df45dad856d))
* **sabnzbd:** webhook intake via SAB notification script ([5856479](https://github.com/pentacore/media-manager/commit/58564799d9fc4323fa689dee41da6cc50611f744))
* **search:** Phase 3c — fold Prowlarr indexer search into unified Search ([aacee0f](https://github.com/pentacore/media-manager/commit/aacee0f02b39225e771927222eaefa844976bea3))
* **seeders:** demo activity timeline + sparkline zero-guard ([99f89cf](https://github.com/pentacore/media-manager/commit/99f89cfc8c0d571f47081965c403df28e58c6615))
* **seerr:** add Completed status tab and tighten Open Emby button ([02882c4](https://github.com/pentacore/media-manager/commit/02882c4718cc9ff98caa1a840b8f80e87c430178))
* **seerr:** add Requested tab for processing requests ([d14a335](https://github.com/pentacore/media-manager/commit/d14a33586eda380b6ec3e91fbf83618d2533a72a))
* **seerr:** bulk-clear requests by status ([5a23705](https://github.com/pentacore/media-manager/commit/5a23705392e2cda68c51bdb5363daa57d458244f))
* **seerr:** edit a request's quality profile and root folder ([447b72b](https://github.com/pentacore/media-manager/commit/447b72b46621a7e7086a172f3dc45457a6b4aff1))
* **seerr:** reorder request open-in buttons + handle Failed status ([27226c9](https://github.com/pentacore/media-manager/commit/27226c978ffe4681dea2d1a77505947c0d38e31f))
* SharedUserResource and transactional ActionRequest mutations ([5f7dd29](https://github.com/pentacore/media-manager/commit/5f7dd29cd332d238e1948b82df43ac505f346245))
* show service-specific placeholders on add connection page ([579b4bb](https://github.com/pentacore/media-manager/commit/579b4bbffb302e340ae9d4ab3d2ebe43024ad6c1))
* **sidebar:** downloads badge with queued + still-in-history counts ([019ec77](https://github.com/pentacore/media-manager/commit/019ec77be9bdd8bae8db3b961bc49d2b6f6e2af6))
* surface unhealthy reason on Service Health page ([dc6947a](https://github.com/pentacore/media-manager/commit/dc6947acf4f9733ded90d895eb9192e1fc285c0c))
* **ui:** Cluster A — sidebar reorder + Emby link in Users ([7a46552](https://github.com/pentacore/media-manager/commit/7a46552ad4e9f13d8c873eb5710b61b253b7d455))
* **ui:** Phase 3d — settings + show pages + api_key_set indicator ([656d8e9](https://github.com/pentacore/media-manager/commit/656d8e904f8c24c3f83d944646818e9780281b0d))
* **ui:** phase-1 redesign — oklch tokens, mm primitives, sidebar/topbar/dashboard ([5ed1449](https://github.com/pentacore/media-manager/commit/5ed1449d60386a909b0e9ba8308fe9cd24be187d))
* **ui:** phase-2 batch 1 — re-skin Action Queue, Activity Log, Series, Movies, Requests, Search ([6784a00](https://github.com/pentacore/media-manager/commit/6784a0046c2320f556ea08d1254604c2948339e9))
* **ui:** phase-2 batch 2 — Now Playing, Watch History, Service Health, AI Chat, Admin Connections, Settings ([72c1dfb](https://github.com/pentacore/media-manager/commit/72c1dfb9d93ff4b65bded891bb99f54d861f8653))
* **ui:** phase-2 batch 3 — Admin Users, Action Rules, AI Settings, AI Usage, AI Prices ([0ed2e5a](https://github.com/pentacore/media-manager/commit/0ed2e5ad5e9a0f18cabdcf03b0b48705c7ceab7a))
* **ui:** real filters + sync + recent searches ([24d4e76](https://github.com/pentacore/media-manager/commit/24d4e762b11228d216c4386d7dd54f58ff2a56ed))
* **ui:** wire dashboard refresh + activity/health/usage/history filters ([a299e60](https://github.com/pentacore/media-manager/commit/a299e60616697eecbc849831f12763e341fafad6))
* update login page with three auth methods ([c362204](https://github.com/pentacore/media-manager/commit/c362204bceeba31d0cdd9d76b16014d8e1abd241))
* **webhook:** query-param token fallback + copyable webhook URL ([e88ee17](https://github.com/pentacore/media-manager/commit/e88ee172034bfca951b6724763bd32c81f09bead))
* **webhooks:** add admin toggle to discard captured payloads ([5dd283f](https://github.com/pentacore/media-manager/commit/5dd283f5ea893858427b9ec78c3f5ec0d625250c))
