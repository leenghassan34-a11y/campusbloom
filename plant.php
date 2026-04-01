<?php
// Simple scoring → plant stage mapping (friendly & “human”)
function calc_checkin_score($sleep_hours, $study_hours, $water_intake, $activity_level, $mood, $energy_level) {
    $score = 0;

    // Sleep (0-3)
    if ($sleep_hours >= 7) $score += 3;
    else if ($sleep_hours >= 6) $score += 2;
    else if ($sleep_hours >= 5) $score += 1;

    // Study (0-3) - gentle: too much isn't always better
    if ($study_hours >= 2 && $study_hours <= 6) $score += 3;
    else if ($study_hours == 1 || $study_hours == 7) $score += 2;
    else if ($study_hours >= 8) $score += 1; // maybe tired

    // Water (0-2)
    if ($water_intake >= 6) $score += 2;
    else if ($water_intake >= 4) $score += 1;

    // Activity (0-2)
    if ($activity_level === 'high') $score += 2;
    else if ($activity_level === 'medium') $score += 1;

    // Mood (0-2)
    if (in_array($mood, ['happy','calm'])) $score += 2;
    else if (in_array($mood, ['okay'])) $score += 1;

    // Energy (0-2)
    if ($energy_level === 'high') $score += 2;
    else if ($energy_level === 'medium') $score += 1;

    return $score; // max 14
}

function plant_stage_from_score($score) {
    if ($score >= 12) return 'bloom';
    if ($score >= 9)  return 'lush';
    if ($score >= 6)  return 'growing';
    if ($score >= 3)  return 'sprout';
    return 'droop';
}

function feedback_message($stage) {
    $messages = [
        'bloom' => "You showed up for yourself today. Look at that bloom 🌸 — keep it soft and steady.",
        'lush' => "Nice balance today 🌿. Small routines really do add up.",
        'growing' => "Good progress 🌱. Even one healthy choice is a win.",
        'sprout' => "You’re starting — that matters 🌾. Try one tiny improvement tomorrow.",
        'droop' => "It’s okay to have an off day 🫶. Rest and reset — your garden will bounce back."
    ];
    return $messages[$stage] ?? "Keep going — gently.";
}
?>
