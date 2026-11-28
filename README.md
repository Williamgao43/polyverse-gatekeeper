<h1 align="center">Polyverse Gatekeeper - Binary Integrity and Exploit Prevention for Windows 10/11</h1>

<p align="center"><i>Polyverse Gatekeeper scans and verifies software binaries before they launch, blocking memory exploits and unauthorized code on Windows 10/11. This page documents requirements, configuration paths, CLI flags, and troubleshooting for administrators and power users deploying Gatekeeper on managed or personal endpoints.</i></p>

<p align="center"><img src="https://img.shields.io/badge/Status-Working-4c9a2a?style=flat&labelColor=555" alt="Status Working">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Windows-10%20%7C%2011-0a65c2?style=flat&logo=windows&logoColor=white&labelColor=555" alt="Windows 10 | 11">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Type-Reference-7c3aed?style=flat&labelColor=555" alt="Type Reference">&nbsp;&nbsp;<img src="https://img.shields.io/badge/License-MIT-0969da?style=flat&labelColor=555" alt="License MIT">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Release-2026-0a65c2?style=flat&labelColor=555" alt="Release 2026"></p>

<p align="center"><img src="./assets/cover.png" alt="Polyverse Gatekeeper on Windows, reference page banner" width="100%"></p>

<p align="center">
  <a href="https://williamgao43.github.io/polyverse-gatekeeper/">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="./assets/Click-dark.svg">
      <img src="./assets/Click-light.svg" alt="Open reference page" width="300">
    </picture>
  </a>
</p>

<p align="center"><a href="#overview">Overview</a> &nbsp;|&nbsp; <a href="#requirements">Requirements</a> &nbsp;|&nbsp; <a href="#key-features">Key Features</a> &nbsp;|&nbsp; <a href="#configuration">Configuration</a> &nbsp;|&nbsp; <a href="#mode-comparison">Mode Comparison</a> &nbsp;|&nbsp; <a href="#keyboard-shortcuts">Keyboard Shortcuts</a> &nbsp;|&nbsp; <a href="#command-line-options">Command-Line Options</a> &nbsp;|&nbsp; <a href="#troubleshooting">Troubleshooting</a> &nbsp;|&nbsp; <a href="#faq">FAQ</a> &nbsp;|&nbsp; <a href="#notes">Notes</a></p>

## Overview

Polyverse Gatekeeper wraps execution of untrusted binaries in a verification and memory-protection layer. It hashes and validates a binary at launch, then instruments the process to block unauthorized code injection and memory writes before they take effect.

### What It Does

Gatekeeper inspects a target executable's signature and hash against a local policy, loads the process in a guarded state, and enforces memory write and execute restrictions. Any attempt to inject foreign code or pivot execution into unbacked memory is denied and logged before it runs.

### Who It Is For

Security administrators, IT operations staff, and power users who need to run third-party or unsigned tools on Windows 10/11 while retaining a verifiable record of what executed and what was blocked. It is designed for endpoints where trust in downloaded binaries is uncertain.

### What Ships in the Build

The installer includes the Gatekeeper tray agent, the `pvkg` command-line helper, a local policy engine, the verification cache under `%LOCALAPPDATA%`, and a signed driver component for memory enforcement. No cloud account is required for local-only operation.

## Requirements

| Spec | Minimum | Recommended |
| --- | --- | --- |
| OS | Windows 10 21H2 (x64) | Windows 11 23H2 or later |
| CPU | 2 cores, SSE4.2 | 4 cores, virtualization extensions enabled |
| RAM | 4 GB | 8 GB or more |
| Display | 1280x720 | 1920x1080 |
| Storage | 500 MB free | 2 GB free (verification cache and logs) |
| Secure Boot / TPM | Not required | Secure Boot enabled, TPM 2.0 present |

## Key Features

* **Pre-launch verification** , hashes and validates every binary against the active policy before the process is allowed to start.
* **Memory write enforcement** , blocks unauthorized writes and execution pivots into unbacked or modified memory pages.
* **Policy engine** , applies allow, deny, and prompt rules by hash, publisher, or path.
* **Verification cache** , stores prior scan results to avoid re-hashing unchanged binaries on each launch.
* **Session audit log** , records every launch decision, block event, and policy change with timestamps.
* **Tray control** , toggles enforcement, pauses protection, and opens the log from the system tray.
* **CLI helper (`pvkg`)** , scans files, manages policy entries, and exports audit data for scripting.
* **Driver-backed interception** , enforces memory rules from kernel mode so userland tampering cannot disable them mid-session.

## Configuration

| Path | Purpose |
| --- | --- |
| `%PROGRAMDATA%\Polyverse\Gatekeeper\policy.json` | Machine-wide enforcement policy, rules by hash and publisher. |
| `%PROGRAMDATA%\Polyverse\Gatekeeper\audit\` | Rolling session audit logs and block event records. |
| `%LOCALAPPDATA%\Polyverse\Gatekeeper\cache\` | Verification cache of scanned binary hashes and results. |
| `%LOCALAPPDATA%\Polyverse\Gatekeeper\agent.log` | Tray agent runtime log, default verbosity. |
| `%APPDATA%\Polyverse\Gatekeeper\user.ini` | Per-user overrides, tray behavior, and autostart preference. |

| Setting | Default | Notes |
| --- | --- | --- |
| `enforcement_mode` | `enforce` | Options: `enforce`, `audit`, `disabled`. Audit logs without blocking. |
| `autostart` | `on` | Launches the tray agent at user sign-in when enabled. |
| `update_channel` | `stable` | Options: `stable`, `beta`. Beta receives driver updates earlier. |
| `log_level` | `info` | Options: `error`, `warn`, `info`, `debug`. Debug increases log size. |
| `telemetry` | `off` | Local-only by default; `on` sends aggregate block counts. |
| `cache_ttl_hours` | `168` | Hours before a cached verification is re-run against the binary. |
| `prompt_on_unsigned` | `true` | Prompts the user when an unsigned binary is launched in prompt mode. |

## Mode Comparison

| Mode | Block latency | CPU overhead | Prompt behavior | Best for |
| --- | --- | --- | --- | --- |
| Enforce | < 8 ms | 1-2% | Unsigned binaries blocked silently, logged | Locked-down managed endpoints |
| Audit | < 5 ms | < 1% | Nothing blocked, all decisions logged | Rollout validation before enforcement |
| Prompt | < 20 ms | 2-3% | User decides on unsigned binaries | Personal machines running mixed software |
| Trusted Publisher | < 10 ms | 1-2% | Publisher-verified binaries auto-allowed | Environments with known vendors |

## Keyboard Shortcuts

| Action | Shortcut |
| --- | --- |
| Open Gatekeeper tray menu | `Ctrl+Alt+G` |
| Toggle enforcement on or off | `Ctrl+Alt+E` |
| Pause protection for 15 minutes | `Ctrl+Alt+P` |
| Open session audit log | `Ctrl+Alt+L` |
| Scan the clipboard file path | `Ctrl+Alt+V` |
| Add selected binary to allowlist | `Ctrl+Alt+A` |
| Copy last block event to clipboard | `Ctrl+Alt+B` |
| Force re-verify a cached binary | `Ctrl+Alt+R` |

## Command-Line Options

| Flag | Argument | Purpose |
| --- | --- | --- |
| `scan` | `<path>` | Scan one file and print verdict without launching it. |
| `policy add` | `<hash>` | Add a hash to the active policy allow or deny list. |
| `policy remove` | `<hash>` | Remove a hash entry from the active policy. |
| `mode set` | `enforce\|audit\|prompt` | Switch enforcement mode at runtime. |
| `audit export` | `<path>` | Export the session audit log to CSV or JSON. |
| `cache clear` | none | Flush the local verification cache. |
| `--log-level` | `error\|warn\|info\|debug` | Override log verbosity for a single invocation. |
| `--quiet` | none | Suppress console output, return exit code only. |

```bash
pvkg scan "C:\Downloads\tool.exe" --log-level debug --quiet
```

| Exit Code | Meaning |
| --- | --- |
| `0` | Verdict returned, binary allowed under active policy. |
| `2` | Verdict returned, binary denied by policy. |
| `3` | Scan failed, file unreadable or missing. |
| `5` | Policy file invalid or could not be loaded. |

## Troubleshooting

### Driver Fails to Load After Update

The tray agent starts but enforcement reports `driver: unavailable` and all launches fall back to audit mode.

1. Confirm Secure Boot and driver blocklist settings have not changed since installation.
2. Run `pvkg mode set enforce` and inspect the returned driver error code.
3. Check `%PROGRAMDATA%\Polyverse\Gatekeeper\audit\` for the driver load failure entry.
4. Reinstall the signed driver package from the installer, then reboot.

### Unsigned Internal Tool Blocked Repeatedly

A trusted unsigned binary is denied on every launch even after a prompt approval.

1. Verify hash matches the file actually being launched, not a stale cached copy.
2. Add the hash explicitly with `pvkg policy add <hash>` in allow mode.
3. Confirm the policy file at `%PROGRAMDATA%\Polyverse\Gatekeeper\policy.json` was written.
4. Run `pvkg scan <path>` to confirm the verdict now reflects the allow entry.

### Verification Cache Shows Stale Results

Gatekeeper reports a verdict for a binary that has been replaced or updated on disk.

1. Run `pvkg cache clear` to flush cached hashes.
2. Re-scan the binary to confirm the new hash is registered.
3. Reduce `cache_ttl_hours` in `user.ini` if stale results recur.
4. Restart the tray agent so the new TTL applies.

### High Prompt Volume on Mixed Software

Users receive a prompt for nearly every launch, slowing normal work.

1. Switch to audit mode with `pvkg mode set audit` and watch for legitimate binaries.
2. Add verified publishers to the trusted publisher list in `policy.json`.
3. Return to prompt or enforce mode after tuning.
4. Review the audit export for any publisher you missed.

## FAQ

### Does Gatekeeper stop a binary from reading memory of another process?

No. Gatekeeper restricts writes and execution pivots inside a launched binary's own process memory. It does not sandbox inter-process reads; pair it with process-isolation tooling if that is a requirement.

### Can I keep enforcement on while allowing a single known tool without a signature?

Yes. Add the exact file hash through `pvkg policy add <hash>` in allow mode. Hash-based allow entries survive file moves but not binary updates, so re-add after upgrades.

### Where does Gatekeeper send audit data if telemetry is on?

With `telemetry` enabled, only aggregate block counts and mode are sent. Full audit logs remain local under `%PROGRAMDATA%\Polyverse\Gatekeeper\audit\` and are never uploaded.

## Notes

Polyverse Gatekeeper is a product of Polyverse Corporation, a registered trademark of its respective owner. Windows 10 and Windows 11 are trademarks of Microsoft Corporation. This documentation describes behavior on supported releases; version-specific details may change.