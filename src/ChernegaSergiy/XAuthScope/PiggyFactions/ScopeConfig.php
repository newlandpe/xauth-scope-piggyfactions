<?php

/*
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\PiggyFactions;

use pocketmine\utils\Config;

use function is_bool;
use function is_string;

final class ScopeConfig {

    public function __construct(
        public readonly bool $factionEnabled,
        public readonly string $factionScope,
        public readonly bool $powerEnabled,
        public readonly string $powerScope,
    ) {}

    public static function fromConfig(Config $config): self {
        return new self(
            factionEnabled: self::readBool($config, "scopes.faction.enabled", true),
            factionScope: self::readString($config, "scopes.faction.name", "faction"),
            powerEnabled: self::readBool($config, "scopes.power.enabled", true),
            powerScope: self::readString($config, "scopes.power.name", "faction:power"),
        );
    }

    private static function readBool(Config $config, string $path, bool $default): bool {
        $value = $config->getNested($path, $default);
        return is_bool($value) ? $value : $default;
    }

    private static function readString(Config $config, string $path, string $default): string {
        $value = $config->getNested($path, $default);
        return is_string($value) && $value !== "" ? $value : $default;
    }
}
