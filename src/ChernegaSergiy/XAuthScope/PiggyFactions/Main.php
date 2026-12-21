<?php

/*
 *
 * __  __    _         _   _       ____
 * \ \/ /   / \  _   _| |_| |__   / ___|  ___ ___  _ __   ___
 *  \  /   / _ \| | | | __| '_ \  \___ \ / __/ _ \| '_ \ / _ \
 *  /  \  / ___ \ |_| | |_| | | |  ___) | (_| (_) | |_) |  __/
 * /_/\_\/_/   \_\__,_|\__|_| |_| |____/ \___\___/| .__/ \___|
 *                                                |_|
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
 *
 */

declare(strict_types=1);

namespace ChernegaSergiy\XAuthScope\PiggyFactions;

use ChernegaSergiy\XAuth\Presentation\Scope\ScopePlugin;
use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use DaPigGuy\PiggyFactions\PiggyFactions;

use function count;

final class Main extends ScopePlugin {

    protected function getDefaultScopes(): array {
        return [
            "faction" => "faction",
            "power" => "faction:power",
        ];
    }

    protected function resolveScopes(FetchScopesEvent $event): void {
        $playerManager = PiggyFactions::getInstance()->getPlayerManager();
        $player = $event->getPlayer();
        $factionsPlayer = $player !== null
            ? $playerManager->getPlayer($player)
            : $playerManager->getPlayerByName($event->getUsername());

        if ($factionsPlayer === null) {
            return;
        }

        if ($this->scopes->isRequested($event, "faction")) {
            $faction = $factionsPlayer->getFaction();
            if ($faction !== null) {
                $this->scopes->set($event, "faction", [
                    "id" => $faction->getId(),
                    "name" => $faction->getName(),
                    "description" => $faction->getDescription(),
                    "role" => $factionsPlayer->getRole(),
                    "power" => $faction->getPower(),
                    "max_power" => $faction->getMaxPower(),
                    "member_count" => count($faction->getMembers()),
                    "online_member_count" => count($faction->getOnlineMembers()),
                ]);
            }
        }

        if ($this->scopes->isRequested($event, "power")) {
            $this->scopes->set($event, "power", [
                "power" => $factionsPlayer->getPower(),
                "max_power" => $factionsPlayer->getMaxPower(),
            ]);
        }
    }
}
