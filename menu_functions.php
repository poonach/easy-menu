<?php
/**
 * menu_functions.php
 * All business logic for menu generation and shopping list.
 * Contains NO HTML — purely data processing functions.
 */

require_once __DIR__ . '/db.php';

// ---------------------------------------------------------------------------
// Menu generation
// ---------------------------------------------------------------------------

/**
 * Fetches all dish names of a given type from the database.
 *
 * @param  mysqli $db   Active database connection
 * @param  string $tipo Dish type: 'pranzo' or 'cena'
 * @return string[]     Array of dish names
 */
function fetchDishes(mysqli $db, string $tipo): array
{
    $stmt = $db->prepare("SELECT nome FROM piatti WHERE tipo = ?");
    $stmt->bind_param('s', $tipo);
    $stmt->execute();
    $result = $stmt->get_result();

    return array_column($result->fetch_all(MYSQLI_ASSOC), 'nome');
}

/**
 * Generates a randomized weekly menu (7 days) from the available dishes.
 * Uses modulo cycling so the menu is always filled even if there are
 * fewer than 7 dishes of a type.
 *
 * @param  array $giorni Day names (expects exactly 7 elements)
 * @return array         Weekly menu, or [] if dishes are unavailable
 */
function generateWeeklyMenu(array $giorni): array
{
    $db     = getDB();
    $pranzi = fetchDishes($db, 'pranzo');
    $cene   = fetchDishes($db, 'cena');

    if (empty($pranzi) || empty($cene)) {
        return [];
    }

    shuffle($pranzi);
    shuffle($cene);

    $menu = [];
    for ($i = 0; $i < DAYS_IN_WEEK; $i++) {
        $menu[] = [
            'giorno' => $giorni[$i],
            'pranzo' => $pranzi[$i % count($pranzi)],
            'cena'   => $cene[$i  % count($cene)],
        ];
    }

    return $menu;
}

/**
 * Saves today's date as `ultima_volta` for every dish in the confirmed menu.
 * Uses a single prepared statement reused across all updates (efficient).
 *
 * @param array $menu Confirmed weekly menu from session
 */
function confirmMenu(array $menu): void
{
    $db   = getDB();
    $stmt = $db->prepare("UPDATE piatti SET ultima_volta = CURDATE() WHERE nome = ?");

    foreach ($menu as $giorno) {
        $stmt->bind_param('s', $giorno['pranzo']);
        $stmt->execute();

        $stmt->bind_param('s', $giorno['cena']);
        $stmt->execute();
    }
}

/**
 * Validates that a menu array has the expected structure.
 * Prevents processing a corrupted or tampered session value.
 *
 * @param  mixed $menu Value from $_SESSION
 * @return bool
 */
function isValidMenu(mixed $menu): bool
{
    if (!is_array($menu) || count($menu) !== DAYS_IN_WEEK) {
        return false;
    }

    foreach ($menu as $day) {
        if (!isset($day['giorno'], $day['pranzo'], $day['cena'])) {
            return false;
        }
        // Basic sanity check: values must be non-empty strings
        if (!is_string($day['giorno']) || !is_string($day['pranzo']) || !is_string($day['cena'])) {
            return false;
        }
        if (trim($day['giorno']) === '' || trim($day['pranzo']) === '' || trim($day['cena']) === '') {
            return false;
        }
    }

    return true;
}

// ---------------------------------------------------------------------------
// Shopping list
// ---------------------------------------------------------------------------

/**
 * Parses an ingredient string into its component parts.
 * Supports formats such as:
 *   "Pasta 500g"   → name: Pasta,   quantity: 500, unit: g
 *   "Pasta 500 g"  → name: Pasta,   quantity: 500, unit: g
 *   "Aglio"        → name: Aglio,   quantity: 1,   unit: qb
 *
 * @param  string $ingrediente Raw ingredient string
 * @return array{nome: string, quantita: float, unita: string}
 */
function parseIngredient(string $ingrediente): array
{
    // Pattern 1: "Name 500 g" (number and unit separated by space)
    if (preg_match('/^(.+?)\s+(\d+(?:\.\d+)?)\s+([a-zA-Zà-ù]+)$/', $ingrediente, $m)) {
        return ['nome' => trim($m[1]), 'quantita' => (float) $m[2], 'unita' => trim($m[3])];
    }

    // Pattern 2: "Name 500g" (unit attached directly to number)
    if (preg_match('/^(.+?)\s+(\d+(?:\.\d+)?)(g|kg|ml|l|pz)$/i', $ingrediente, $m)) {
        return ['nome' => trim($m[1]), 'quantita' => (float) $m[2], 'unita' => strtolower(trim($m[3]))];
    }

    // Fallback: name only, no measurable quantity
    return ['nome' => trim($ingrediente), 'quantita' => 0, 'unita' => 'qb'];
}

/**
 * Builds a deduplicated, alphabetically sorted shopping list
 * from all dishes in the weekly menu.
 *
 * Ingredients with the same name AND unit have their quantities summed.
 * Ingredients with the same name but different units are kept separate.
 *
 * @param  array $menu Weekly menu from session
 * @return array       Sorted list of ingredient arrays
 */
function buildShoppingList(array $menu): array
{
    // Collect all unique dish names from the menu
    $dishNames = array_unique(array_merge(
        array_column($menu, 'pranzo'),
        array_column($menu, 'cena')
    ));

    if (empty($dishNames)) {
        return [];
    }

    // Fetch ingredient strings for all dishes in one query
    $db           = getDB();
    $placeholders = implode(',', array_fill(0, count($dishNames), '?'));
    $types        = str_repeat('s', count($dishNames));

    $stmt = $db->prepare("SELECT nome, ingredienti FROM piatti WHERE nome IN ($placeholders)");
    $stmt->bind_param($types, ...$dishNames);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Parse and group ingredients
    $grouped = [];

    foreach ($rows as $row) {
        if (empty($row['ingredienti'])) {
            continue;
        }

        $parts = explode(',', $row['ingredienti']);

        foreach ($parts as $raw) {
            $raw = trim($raw);
            if ($raw === '') {
                continue;
            }

            $item       = parseIngredient($raw);
            $nameLower  = strtolower($item['nome']);
            $key        = $nameLower . '|' . $item['unita']; // unique key per name+unit combo

            if (isset($grouped[$key])) {
                $grouped[$key]['quantita'] += $item['quantita'];
            } else {
                $grouped[$key] = $item;
            }
        }
    }

    // Sort alphabetically by ingredient name
    usort($grouped, fn($a, $b) => strcasecmp($a['nome'], $b['nome']));

    return $grouped;
}
