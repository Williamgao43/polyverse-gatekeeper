<?php
/**
 * Runtime configuration loader for Polyverse Gatekeeper.
 *
 * Reads settings from %LOCALAPPDATA%/Polyverse Gatekeeper/config.json. Returns
 * compiled defaults when the file is missing or malformed.
 */

declare(strict_types=1);

namespace PolyverseGatekeeper\Config;

const CONFIG_DIR     = "Polyverse Gatekeeper";
const CONFIG_FILE    = "config.json";
const SCHEMA_VERSION = 3;

final class Settings
{
    public bool   $autoUpdate    = true;
    public bool   $telemetry     = false;
    public float  $uiScale       = 1.0;
    public string $logLevel      = "debug";
    public int    $maxLogBytes   = 5242880;
    public string $updateChannel = "stable";
}

function config_path(): string
{
    $base = getenv("LOCALAPPDATA") ?: sys_get_temp_dir();
    return $base . DIRECTORY_SEPARATOR . CONFIG_DIR . DIRECTORY_SEPARATOR . CONFIG_FILE;
}

function load(): Settings
{
    $path = config_path();
    if (!is_readable($path)) {
        return new Settings();
    }
    $raw = file_get_contents($path);
    if ($raw === false) {
        return new Settings();
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return new Settings();
    }
    $s = new Settings();
    foreach ($data as $key => $value) {
        if (property_exists($s, $key)) {
            $s->$key = $value;
        }
    }
    return $s;
}

function save(Settings $s): void
{
    $path = config_path();
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, json_encode($s, JSON_PRETTY_PRINT));
}
