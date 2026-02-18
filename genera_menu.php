<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

$mysqli = new mysqli("localhost", "root", "", "menu");
if ($mysqli->connect_error) {
    die("Connessione fallita: " . $mysqli->connect_error);
}

// set first render appearance
$show_generate_button = true;
$show_table = false;
$show_confirm_button = false;
$show_shopping_sticker = false;
$menu_settimanale = [];
$giorni = ['Lunedì', 'Martedì', 'Mercoledì', 'Giovedì', 'Venerdì', 'Sabato', 'Domenica'];

function genera_menu($mysqli, $giorni) {
    
    $pranzi = [];
    $cene = [];

    $result_pranzo = $mysqli->query("SELECT nome FROM piatti WHERE tipo = 'pranzo'");
    if ($result_pranzo) {
        while ($row = $result_pranzo->fetch_assoc()) {
            $pranzi[] = $row['nome'];
        }
    }

    $result_cena = $mysqli->query("SELECT nome FROM piatti WHERE tipo = 'cena'");
    if ($result_cena) {
        while ($row = $result_cena->fetch_assoc()) {
            $cene[] = $row['nome'];
        }
    }

    // checks that there are enough plates available
    if (empty($pranzi) || empty($cene)) {
        return [];
    }

    shuffle($pranzi);
    shuffle($cene);

    // creates the weekly menu
    $menu_settimanale = [];
    for ($i = 0; $i < 7; $i++) {
        $menu_settimanale[] = [
            'giorno' => $giorni[$i % count($giorni)],
            'pranzo' => $pranzi[$i % count($pranzi)],
            'cena' => $cene[$i % count($cene)]
        ];
    }
    return $menu_settimanale;
}

// POST management
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['genera'])) {
        $_SESSION['menu_settimanale'] = genera_menu($mysqli, $giorni);
        $show_generate_button = false;
        $show_table = true;
        $show_confirm_button = true;
    } elseif (isset($_POST['conferma'])) {
        $show_table = true;
        $show_shopping_sticker = true;
        $show_confirm_button = false;
        $show_generate_button = false;
        
        // confirmation in the database.
        if (!empty($_SESSION['menu_settimanale'])) {
            foreach ($_SESSION['menu_settimanale'] as $giorno) {
                $stmt = $mysqli->prepare("UPDATE piatti SET ultima_volta = CURDATE() WHERE nome = ?");
                $stmt->bind_param("s", $giorno['pranzo']);
                $stmt->execute();
                
                $stmt = $mysqli->prepare("UPDATE piatti SET ultima_volta = CURDATE() WHERE nome = ?");
                $stmt->bind_param("s", $giorno['cena']);
                $stmt->execute();
            }
        }
    }
}

// It retrieves the menu again if it exists in a section 
if (isset($_SESSION['menu_settimanale']) && !empty($_SESSION['menu_settimanale'])) {
    $menu_settimanale = $_SESSION['menu_settimanale'];
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Generatore Menu Settimanale</title>
    <link rel="stylesheet" href="css/style.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Major+Mono+Display&display=swap" rel="stylesheet">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="texture-overlay"></div>
    <div class="food-collage" id="collage"></div>
    
    <h1 class="avantgarde-title">
        <span>Menù</span>
        <span>della</span>
        <span>settimana</span>
    </h1>
    
    <!-- Filtro SVG -->
    <svg style="display: none">
        <filter id="distort">
            <feTurbulence type="fractalNoise" baseFrequency="0.01" numOctaves="1" />
            <feDisplacementMap in="SourceGraphic" scale="10" />
        </filter>
    </svg>

    <!-- Sticker Lista Spesa -->
    <?php if ($show_shopping_sticker): ?>
        <a href="shopping-list.php" id="sticker-button">
            <img src="img/shopping-list.png" alt="Lista della Spesa">
        </a>
    <?php endif; ?>

    <!-- button Genera -->
    <?php if ($show_generate_button): ?>
        <div class="center-form">
            <form method="POST">
                <button name="genera" type="submit" class="btn-icon btn-genera-icon" style="background: none; border: none; padding: 0;">
                    <i class="fas fa-random"></i>
                    <img id="click" src="img/do-magic.png" alt="Genera Menu" style="height: 5em;"/>
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- Menu table -->
    <?php if ($show_table && !empty($_SESSION['menu_settimanale'])): ?>
        <div class="table-container">
            <table>
                <tr>
                    <th>Giorno</th>
                    <th>Pranzo</th>
                    <th>Cena</th>
                </tr>
                <?php foreach ($_SESSION['menu_settimanale'] as $giorno): ?>
                    <tr>
                        <td><?= htmlspecialchars($giorno['giorno']) ?></td>
                        <td><?= htmlspecialchars($giorno['pranzo']) ?></td>
                        <td><?= htmlspecialchars($giorno['cena']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>

    <!-- button Conferma -->
    <?php if ($show_confirm_button): ?>
        <div class="center-form">
            <form method="POST">
                <button name="conferma" type="submit" class="btn-icon btn-conferma-icon" style="background: none; border: none; padding: 0;">
                    <i class="fas fa-check-circle"></i>
                    <img id="click" src="img/okay.png" alt="Conferma Menu" style="height: 5em;"/>
                </button>
            </form>
        </div>
    <?php endif; ?>

    <script>
        // Creates a dynamic collage
        const icons = ['🍣','🍋','🥩','🌶','🧀','🍄','🥦','🍊'];
        const collage = document.getElementById('collage');
        
        if (collage) {
            for (let i = 0; i < 25; i++) {
                const item = document.createElement('div');
                item.className = 'collage-item';
                item.textContent = icons[Math.floor(Math.random() * icons.length)];
                item.style.left = `${Math.random() * 100}vw`;
                item.style.top = `${Math.random() * 100}vh`;
                item.style.animationDuration = `${15 + Math.random() * 30}s`;
                item.style.animationDelay = `${Math.random() * 5}s`;
                item.style.fontSize = `${1 + Math.random() * 4}rem`;
                item.style.color = `hsl(${Math.random() * 360}, 70%, 60%)`;
                collage.appendChild(item);
            }
        }
        
        // Interactive title
        const title = document.querySelector('.avantgarde-title');
        if (title) {
            title.addEventListener('mousemove', (e) => {
                const x = e.clientX / window.innerWidth - 0.5;
                const y = e.clientY / window.innerHeight - 0.5;
                title.style.transform = `rotate3d(${y}, ${x}, 0, 15deg) rotate(-2deg)`;
            });
            
            title.addEventListener('mouseleave', () => {
                title.style.transform = 'rotate(-2deg)';
            });
        }
    </script>
</body>
</html>