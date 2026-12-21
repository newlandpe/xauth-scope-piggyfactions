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

use ChernegaSergiy\XAuth\Domain\Event\FetchScopesEvent;
use DaPigGuy\PiggyFactions\PiggyFactions;
use pocketmine\event\Listener;

use function count;

final class ScopeListener implements Listener {

    public function __construct(
        private readonly ScopeConfig $config,
    ) {}

    public function onFetchScopes(FetchScopesEvent $event): void {
        $wantFaction = $this->config->factionEnabled && $event->hasRequestedScope($this->config->factionScope);
        $wantPower = $this->config->powerEnabled && $event->hasRequestedScope($this->config->powerScope);

        if (!$wantFaction && !$wantPower) {
            return;
        }

        $playerManager = PiggyFactions::getInstance()->getPlayerManager();
        $player = $event->getPlayer();
        $factionsPlayer = $player !== null
            ? $playerManager->getPlayer($player)
            : $playerManager->getPlayerByName($event->getUsername());

        if ($factionsPlayer === null) {
            return;
        }

        if ($wantFaction) {
            $faction = $factionsPlayer->getFaction();
            if ($faction !== null) {
                $event->setScopeValue($this->config->factionScope, [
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

        if ($wantPower) {
            $event->setScopeValue($this->config->powerScope, [
                "power" => $factionsPlayer->getPower(),
                "max_power" => $factionsPlayer->getMaxPower(),
            ]);
        }
    }
}
