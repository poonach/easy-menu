<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

//Checks if the weekly menu exists in the section
if (!isset($_SESSION['menu_settimanale']) || empty($_SESSION['menu_settimanale'])) {
    ?>
    <!DOCTYPE html>
    <html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>Errore - Lista della Spesa</title>
        <link rel="stylesheet" href="css/style.css">
        <style>
            .error-container {
                max-width: 600px;
                margin: 100px auto;
                padding: 40px;
                background: rgba(255, 255, 255, 0.95);
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                text-align: center;
            }
            .error-icon { font-size: 4em; color: #ff6b6b; margin-bottom: 20px; }
            .error-title { font-size: 2em; color: #333; margin-bottom: 15px; }
            .error-message { font-size: 1.2em; color: #666; margin-bottom: 30px; }
            .btn-back {
                display: inline-block;
                padding: 15px 30px;
                background: #4CAF50;
                color: white;
                text-decoration: none;
                border-radius: 50px;
                font-size: 1.1em;
                transition: all 0.3s ease;
            }
            .btn-back:hover { background: #45a049; transform: scale(1.05); }
        </style>
    </head>
    <body>
        <div class="texture-overlay"></div>
        <div class="error-container">
            <div class="error-icon">⚠️</div>
            <h1 class="error-title">Menu Non Trovato</h1>
            <p class="error-message">
                Per visualizzare la lista della spesa, devi prima:<br>
                1. Generare un menu settimanale<br>
                2. Confermare il menu
            </p>
            <a href="genera_menu.php" class="btn-back">
                ← Torna al Menu
            </a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "menu");
if ($mysqli->connect_error) {
    die("Connessione fallita: " . $mysqli->connect_error);
}

// منو رو از داخل سکشن برمیداره
$menu_settimanale = $_SESSION['menu_settimanale'];

// اسم تمام بشقاب ها رو از منو میکشه بیرون 
$nomi_piatti = [];
foreach ($menu_settimanale as $giorno) {
    $nomi_piatti[] = $giorno['pranzo'];
    $nomi_piatti[] = $giorno['cena'];
}

// removes duplication
$nomi_piatti = array_unique($nomi_piatti);

//Retrieves the ingredients for all the dishes on the menu.

$shopping_list = [];
if (!empty($nomi_piatti)) {
    $placeholders = implode(',', array_fill(0, count($nomi_piatti), '?'));
    $tipi = str_repeat('s', count($nomi_piatti));
    
    $sql = "SELECT nome, ingredienti FROM piatti WHERE nome IN ($placeholders)";
    
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        die("Errore preparazione query: " . $mysqli->error);
    }
    
    $stmt->bind_param($tipi, ...$nomi_piatti);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        if (!empty($row['ingredienti'])) {
            //  Splits the ingredient list by commas
            $ingredienti_array = explode(',', $row['ingredienti']);
            foreach ($ingredienti_array as $ingrediente) {
                $ingrediente = trim($ingrediente);
                if (!empty($ingrediente)) {
                    // Attempts to retrieve the value if it already exists
                    // Formato: "Pasta 500g" o "Aglio 2 spicchi" o solo "Basilico"
                    $parsed = parseIngrediente($ingrediente);
                    $shopping_list[] = $parsed;
                }
            }
        }
    }
}

// This section parses the ingredient from a string
function parseIngrediente($ingrediente) {
    // different pattern catch
    if (preg_match('/^(.+?)\s+(\d+(?:\.\d+)?)\s*([a-zA-Zà-ù]+)$/', $ingrediente, $matches)) {
        // Formato: "Pasta 500 g" o "Pasta 500g"
        return [
            'nome' => trim($matches[1]),
            'quantita' => floatval($matches[2]),
            'unita' => trim($matches[3])
        ];
    } elseif (preg_match('/^(.+?)\s+(\d+(?:\.\d+)?)(g|kg|ml|l|pz)$/', $ingrediente, $matches)) {
        // Formato: "Pasta 500g" (unità attaccata)
        return [
            'nome' => trim($matches[1]),
            'quantita' => floatval($matches[2]),
            'unita' => trim($matches[3])
        ];
    } else {
        
        return [
            'nome' => trim($ingrediente),
            'quantita' => 1,
            'unita' => 'qb'
        ];
    }
}

// Groups similar ingredients and sums their quantities
$grouped_list = [];
foreach ($shopping_list as $item) {
    $nome = $item['nome'];
    $nome_lower = strtolower($nome);
    
    // Checks if it already exists (case-insensitive)
    $found = false;
    foreach ($grouped_list as $key => &$existing) {
        if (strtolower($existing['nome']) == $nome_lower) {
            // Somma solo se hanno la stessa unità
            if ($existing['unita'] == $item['unita']) {
                $existing['quantita'] += $item['quantita'];
            } else {
                
                $grouped_list[$nome . '_' . $item['unita']] = $item;
            }
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $grouped_list[$nome] = $item;
    }
}

// Sorts alphabetically
usort($grouped_list, function($a, $b) {
    return strcasecmp($a['nome'], $b['nome']);
});
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Lista della Spesa</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Major+Mono+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .shopping-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 10;
        }
        
        .shopping-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .shopping-header h1 {
            font-family: 'Permanent Marker', cursive;
            color: #ff6b6b;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-family: 'Permanent Marker', cursive;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            background: #45a049;
            transform: scale(1.05);
        }
        
        .shopping-list {
            list-style: none;
            padding: 0;
        }
        
        .shopping-item {
            padding: 15px;
            margin: 10px 0;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 5px solid #4CAF50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.1em;
        }
        
        .item-name {
            font-weight: bold;
            color: #333;
        }
        
        .item-quantity {
            color: #ff6b6b;
            font-family: 'Permanent Marker', cursive;
        }
        
        .print-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-family: 'Permanent Marker', cursive;
            margin-top: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
        
        .no-items {
            text-align: center;
            padding: 40px;
            background: #fff3cd;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .no-items p {
            font-size: 1.2em;
            color: #856404;
            margin: 10px 0;
        }
        
        @media print {
            .back-button, .print-button {
                display: none;
            }
            
            .shopping-container {
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="texture-overlay"></div>
    <div class="food-collage" id="collage"></div>
    
    <div class="shopping-container">
        <div class="shopping-header">
            <h1><i class="fas fa-shopping-cart"></i> Lista della Spesa</h1>
            <p>Per il menu settimanale</p>
        </div>
        
        <?php if (empty($grouped_list)): ?>
            <div class="no-items">
                <p><i class="fas fa-exclamation-triangle" style="font-size: 3em; color: #ff6b6b;"></i></p>
                <p><strong>Nessun ingrediente trovato!</strong></p>
                <p>Assicurati di aver inserito gli ingredienti nella colonna "ingredienti" dei tuoi piatti.</p>
                <p>Formato consigliato: "Pasta 500g, Pomodoro 400g, Aglio 2 spicchi, Sale"</p>
            </div>
        <?php else: ?>
            <ul class="shopping-list">
                <?php foreach ($grouped_list as $item): ?>
                    <li class="shopping-item">
                        <span class="item-name">
                            <i class="fas fa-check-circle" style="color: #4CAF50; margin-right: 10px;"></i>
                            <?= htmlspecialchars($item['nome']) ?>
                        </span>
                        <span class="item-quantity">
                            <?php if ($item['quantita'] > 0 && $item['unita'] != 'qb'): ?>
                                <?= htmlspecialchars(number_format($item['quantita'], 0)) ?> <?= htmlspecialchars($item['unita']) ?>
                            <?php else: ?>
                                q.b.
                            <?php endif; ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <button onclick="window.print()" class="print-button">
                <i class="fas fa-print"></i> Stampa Lista
            </button>
        <?php endif; ?>
        
        <a href="genera_menu.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Torna al Menu
        </a>
    </div>
    
    <script>
        
        const icons = ['🛒','🥕','🍅','🥦','🥩','🧀','🥚','🍞','🍚','🍜','🌿'];
        const collage = document.getElementById('collage');
        
        if (collage) {
            for (let i = 0; i < 20; i++) {
                const item = document.createElement('div');
                item.className = 'collage-item';
                item.textContent = icons[Math.floor(Math.random() * icons.length)];
                item.style.left = `${Math.random() * 100}vw`;
                item.style.top = `${Math.random() * 100}vh`;
                item.style.animationDuration = `${15 + Math.random() * 30}s`;
                item.style.animationDelay = `${Math.random() * 5}s`;
                item.style.fontSize = `${1 + Math.random() * 3}rem`;
                item.style.color = `hsl(${Math.random() * 360}, 70%, 50%)`;
                collage.appendChild(item);
            }
        }
    </script>
</body>
</html>