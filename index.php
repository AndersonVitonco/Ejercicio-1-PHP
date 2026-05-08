<!DOCTYPE html>
<html>
<head>
    <title>Validador de Palindromos</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input { padding: 8px; margin: 5px; }
        button { padding: 8px; }
        .resultado { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Validador de Palíndromos</h2>
    <form method="post">
        <label>Escribe una palabra o frase:</label><br>
        <input type="text" name="texto" required>
        <button type="submit">Verificar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $entrada = $_POST["texto"];

        // se normaliza: minúsculas y quite los espacios  
        $normalizado = strtolower(str_replace(' ', '', $entrada));

        // Invertir el texto
        $invertido = strrev($normalizado);

        // Comparare  y se mostrara el  resultado
        echo "<div class='resultado'>";
        if ($normalizado == $invertido) {
            echo "✅ '$entrada' es un palíndromo";
        } else {
            echo "❌ '$entrada' NO es un palíndromo";
        }
        echo "</div>";
    }
    ?>
</body>
</html>