<?php
declare(strict_types=1);


const KM_NAAR_MI = 0.621371;
const MI_NAAR_KM = 1.609344;
const MAX_FIETS_KM = 30;
const WOORDEN = ["ver", "zwaar", "moeilijk"];

/**
 * Parses input like "16.8km", "12 mi" or "3,5KM".
 * Returns [km, mi] or an error string.
 */
function verwerkAfstand(string $invoer): array|string
{
    $invoer = trim($invoer);

    if ($invoer === "") {
        return "Het invoerveld mag niet leeg zijn.";
    }

    if (!preg_match('/^(\d+(?:[.,]\d+)?)\s*(km|mi)$/i', $invoer, $m)) {
        return "Geef een positief getal gevolgd door 'km' of 'mi' (bv. 16.8km of 12mi).";
    }

    $getal = (float) str_replace(",", ".", $m[1]);

    [$km, $mi] = match (strtolower($m[2])) {
        "km"    => [$getal, $getal * KM_NAAR_MI],
        default => [$getal * MI_NAAR_KM, $getal],
    };

    return [round($km, 2), round($mi, 2)];
}

$invoer = $fout = $uitvoer = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $invoer   = (string) ($_POST["afstand"] ?? "");
    $resultaat = verwerkAfstand($invoer);

    if (is_string($resultaat)) {
        $fout = $resultaat;
    } else {
        [$km, $mi] = $resultaat;
        $uitvoer = "De opgegeven afstand is {$km}km of {$mi}mi.";

        if ($km > MAX_FIETS_KM) {
            $x = WOORDEN[array_rand(WOORDEN)];
            $uitvoer .= " Deze afstand fiets ik niet, het is te {$x}.";
        }
    }
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Distance converter</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="normalize.css">

</head>
<body>
    <h1>Distance converter</h1>

    <form method="post">
        <label for="afstand">Afstand (bv. 16.8km of 12mi):</label>
        <input type="text" id="afstand" name="afstand" value="<?= e($invoer) ?>" required>
        <?php if ($fout !== ""): ?>
            <span class="fout"><?= e($fout) ?></span>
        <?php endif; ?>
        <br><br>
        <button type="submit">Omzetten</button>
    </form>

    <?php if ($uitvoer !== ""): ?>
        <p class="uitvoer"><?= e($uitvoer) ?></p>
    <?php endif; ?>
</body>
</html>