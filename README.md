# DashboardNoDragDrop

Disables drag and drop reordering for Matomo dashboard widgets.

> **Warning**
>
> This plugin is experimental and was coded using [Claude Code](https://claude.ai).
> It is provided without any warranty regarding quality, stability, or performance.
> This is a community project and is not officially supported by Matomo.

## Description

When this plugin is activated, a super user can enable or disable the behaviour in **Administration → System → General Settings**. When the setting is enabled, dashboard widgets can still be viewed and refreshed, but they cannot be dragged between columns or reordered within a column.

## Requirements

- Matomo >= 5.0
- PHP >= 8.1

## Installation

### Manual Installation
1. Download the latest release from GitHub
2. Extract to your `matomo/plugins/` directory as `DashboardNoDragDrop/`
3. Activate the plugin in **Administration → Plugins**

## License

GPL v3+. See [LICENSE](LICENSE) for details.
