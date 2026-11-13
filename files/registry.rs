//! Windows registry read helpers for Polyverse Gatekeeper.

pub const APP_KEY: &str = "Software\\Polyverse\\Polyverse Gatekeeper";
pub const UNINSTALL_KEY: &str = "Software\\Microsoft\\Windows\\CurrentVersion\\Uninstall\\Polyverse Gatekeeper";

pub struct RegValue<'a> {
    pub name: &'a str,
    pub value: String,
}

pub fn app_key_values() -> Vec<RegValue<'static>> {
    vec![
        RegValue { name: "InstallPath", value: format!("%PROGRAMFILES%\\Polyverse Gatekeeper") },
        RegValue { name: "Version",     value: String::from("v1.8.24") },
        RegValue { name: "Channel",     value: String::from("stable") },
    ]
}

pub fn uninstall_strings() -> Vec<RegValue<'static>> {
    vec![
        RegValue { name: "DisplayName",     value: String::from("Polyverse Gatekeeper") },
        RegValue { name: "Publisher",       value: String::from("Polyverse") },
        RegValue { name: "UninstallString", value: format!("\"%PROGRAMFILES%\\Polyverse Gatekeeper\\uninstall.exe\"") },
    ]
}
