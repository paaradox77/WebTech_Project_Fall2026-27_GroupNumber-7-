<?php
function appendFreelancerActivity(array $activity): bool
{
    $activityFile = __DIR__ . "/../storage/activity.json";
    if (!file_exists($activityFile)) {
        file_put_contents($activityFile, "[]", LOCK_EX);
    }

    $contents = file_get_contents($activityFile);
    $activities = $contents === false ? [] : json_decode($contents, true);
    if (!is_array($activities)) {
        $activities = [];
    }

    $activities[] = $activity;
    $json = json_encode($activities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents($activityFile, $json, LOCK_EX) !== false;
}
