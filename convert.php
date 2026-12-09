<?php
/**
 * Converts a time into 24-hour, 12-hour and Military Time formats.
 *
 * Compact numeric input must contain at least three digits:
 * 900 = 09:00, 1430 = 14:30.
 */
function convertTime($input, $format = '') {
    $input = strtolower(trim((string) $input));

    $result = [
        '24ore' => '',
        '12ore' => '',
        'military' => ''
    ];

    // Military time-zone letter names and their UTC offsets.
    $timeZones = [
        'a' => 'UTC+01:00 (Alfa Time Zone)', 'b' => 'UTC+02:00 (Bravo Time Zone)', 'c' => 'UTC+03:00 (Charlie Time Zone)',
        'd' => 'UTC+04:00 (Delta Time Zone)', 'e' => 'UTC+05:00 (Echo Time Zone)', 'f' => 'UTC+06:00 (Foxtrot Time Zone)',
        'g' => 'UTC+07:00 (Golf Time Zone)', 'h' => 'UTC+08:00 (Hotel Time Zone)', 'i' => 'UTC+09:00 (India Time Zone)',
        'k' => 'UTC+10:00 (Kilo Time Zone)', 'l' => 'UTC+11:00 (Lima Time Zone)', 'm' => 'UTC+12:00 (Mike Time Zone)',
        'n' => 'UTC–01:00 (Novembre Time Zone)', 'o' => 'UTC–02:00 (Oscar Time Zone)', 'p' => 'UTC–03:00 (Papa Time Zone)',
        'q' => 'UTC–04:00 (Quebec Time Zone)', 'r' => 'UTC–05:00 (Romeo Time Zone)', 's' => 'UTC–06:00 (Sierra Time Zone)',
        't' => 'UTC–07:00 (Tango Time Zone)', 'u' => 'UTC–08:00 (Uniform Time Zone)', 'v' => 'UTC–09:00 (Victor Time Zone)',
        'w' => 'UTC–10:00 (Whiskey Time Zone)', 'x' => 'UTC–11:00 (X-ray Time Zone)', 'y' => 'UTC–12:00 (Yankee Time Zone)',
        'z' => 'UTC+00:00 (Zulu Time Zone)'
    ];

    if ($input === '') {
        return json_encode(['error' => 'Formato orario non valido']);
    }

    // Extract AM/PM before normalising separators, so the dots in a.m. and p.m. are preserved.
    $period = '';
    if (preg_match('/\s*(a\.m\.|p\.m\.|am|pm)\s*$/i', $input, $periodMatch)) {
        $period = str_replace('.', '', strtolower($periodMatch[1]));
        $input = trim(substr($input, 0, -strlen($periodMatch[0])));
    }

    // Accept the existing alternative separators.
    $input = preg_replace('/[.,;\- ]+/', ':', $input);

    // Extract an optional final time-zone letter, separated or not by a separator.
    $letter = '';
    if (preg_match('/^(.+?):?([a-z])$/i', $input, $letterMatch)) {
        $input = $letterMatch[1];
        $letter = strtolower($letterMatch[2]);
    }

    $hours = null;
    $minutes = null;

    // Inputs with an explicit AM/PM indicator use the 12-hour clock.
    if ($period !== '') {
        if (!preg_match('/^(\d{1,2}):(\d{2})$/', $input, $matches)) {
            return json_encode(['error' => 'Formato orario non valido']);
        }

        $hours = (int) $matches[1];
        $minutes = (int) $matches[2];

        if ($hours < 1 || $hours > 12 || $minutes > 59 || $letter !== '') {
            return json_encode(['error' => 'Formato orario non valido']);
        }

        if ($period === 'pm' && $hours !== 12) {
            $hours += 12;
        } elseif ($period === 'am' && $hours === 12) {
            $hours = 0;
        }
    } elseif (preg_match('/^(\d{1,2}):(\d{2})$/', $input, $matches)) {
        // Clock time with a separator, optionally followed by a time-zone letter.
        $hours = (int) $matches[1];
        $minutes = (int) $matches[2];

        if ($hours > 23 || $minutes > 59) {
            return json_encode(['error' => 'Formato orario non valido']);
        }
    } elseif (preg_match('/^(\d{3,4})$/', $input, $matches)) {
        // Compact input requires at least three digits: 900 = 09:00; 1430 = 14:30.
        $numericPart = $matches[1];
        $hours = (int) substr($numericPart, 0, -2);
        $minutes = (int) substr($numericPart, -2);

        if ($hours > 23 || $minutes > 59) {
            return json_encode(['error' => 'Formato orario non valido']);
        }
    } else {
        return json_encode(['error' => 'Formato orario non valido']);
    }

    // Build the 12-hour representation directly, without server-timezone-dependent date functions.
    $hour12 = $hours % 12;
    if ($hour12 === 0) {
        $hour12 = 12;
    }
    $ampm = ($hours < 12) ? 'AM' : 'PM';

    $result['24ore'] = sprintf('%02d:%02d', $hours, $minutes);
    $result['12ore'] = sprintf('%d:%02d %s', $hour12, $minutes, $ampm);
    $result['military'] = sprintf('%02d%02d', $hours, $minutes);

    // Preserve the supplied letter in Military Time; add its UTC description when recognised.
    if ($letter !== '') {
        $result['military'] .= strtoupper($letter);
        if (isset($timeZones[$letter])) {
            $result['24ore'] .= ' ' . $timeZones[$letter];
            $result['12ore'] .= ' ' . $timeZones[$letter];
        }
    }

    return json_encode($result, JSON_UNESCAPED_UNICODE);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $timeInput = isset($_POST['timeInput']) ? $_POST['timeInput'] : '';
    $format = isset($_POST['format']) ? $_POST['format'] : '';

    echo convertTime($timeInput, $format);
    exit;
}

http_response_code(405);
header('Allow: POST');
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['error' => 'Metodo di richiesta non consentito'], JSON_UNESCAPED_UNICODE);
?>
