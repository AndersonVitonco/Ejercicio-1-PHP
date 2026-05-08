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
    <h2>Validador de Palindromos</h2>
    <form method="post">
        <label>Escribe una palabra o frase:</label><br>
        <input type="text" name="texto" required>
        <button type="submit">Verificar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $entrada = $_POST["texto"];

        $normalizado = strtolower(str_replace(' ', '', $entrada));

        $invertido = strrev($normalizado);

        echo "<div class='resultado'>";
        if ($normalizado == $invertido) {
            echo "Correcto: Es un palindromo '$entrada' es un palindromo";
        } else {
            echo "Incorrecto: No es un palindromo '$entrada' NO es un palindromo";
        }
        echo "</div>";
    }
    ?>
</body>
</html>
