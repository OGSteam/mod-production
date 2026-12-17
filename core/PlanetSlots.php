<?php

function productionPlanetSlots(array $buildings, int $start = 101): array
{
    $slots = [];
    $ids = [];
    foreach ($buildings as $objectId => $building) {
        if (($building['type'] ?? null) !== 'planet') {
            continue;
        }
        $slot = $start + count($ids);
        $ids[$slot] = (int)$objectId;
        $building['planet_name'] = $building['name'];
        $slots[$slot] = $building;
    }
    return [$slots, $ids];
}
