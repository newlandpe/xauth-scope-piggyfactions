<img src=".github/logo.png" align="right" width="128" alt="XAuth logo">

# XAuthPiggyFactions

[![Build](https://github.com/newlandpe/xauth-scope-piggyfactions/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/xauth-scope-piggyfactions/actions/workflows/build.yml)

A PocketMine-MP 5 bridge plugin that exposes [PiggyFactions](https://github.com/DaPigGuy/PiggyFactions) membership, faction metadata, and player power to [xauthd](https://github.com/newlandpe/xauthd) OAuth2 `GET /user` responses through the [XAuth](https://github.com/newlandpe/xauth-pmmp) Plugin Scope Provider API (`FetchScopesEvent`).

Supports both online and offline players synchronously via `PlayerManager`.

## Requirements

- PocketMine-MP API `5.0.0` (including Axolotl-PM)
- [XAuth](https://github.com/newlandpe/xauth-pmmp) (`FetchScopesEvent`)
- [PiggyFactions](https://github.com/DaPigGuy/PiggyFactions) (PM5)

## Supported Scopes

| Config Key | Default Scope | Type | Description |
| --- | --- | --- | --- |
| `faction` | `faction` | `object` | Faction snapshot (`id`, `name`, `description`, `role`, `power`, `max_power`, `member_count`, `online_member_count`). Omitted if the player is not in a faction. |
| `power` | `faction:power` | `object` | Player power values (`power`, `max_power`). Available even if the player has no faction. |

## Configuration

`plugin_data/XAuthPiggyFactions/config.yml`:

```yaml
# Configure which OAuth2 scopes are exposed by XAuthPiggyFactions.
scopes:
  faction:
    enabled: true
    name: "faction"
  power:
    enabled: true
    name: "faction:power"
```

## Installation

Install the PiggyFactions scope extension on your server by following these steps:

1. Ensure `XAuth` and `PiggyFactions` are installed on your server.
2. Place `XAuthPiggyFactions.phar` into your `plugins/` directory.
3. Restart the server and adjust `plugin_data/XAuthPiggyFactions/config.yml` if needed.
4. Register the matching scope names in your `xauthd` OAuth2 client configuration.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
