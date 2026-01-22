<!DOCTYPE html>
<html>
<head>
    <title>Fahrenheit to Celsius Converter</title>
    <style>
    h2{
        font-size:larger;
    }
    body{
        background-color: azure;
    }
</style>
</head>
<body>
    <h2>Temperature Converter</h2>
    <?php
        $celsius = null;
        $fahrenheit_input = '';
        if (isset($_POST['fahrenheit'])) {
            $fahrenheit = (float)$_POST['fahrenheit'];
            $fahrenheit_input = $fahrenheit; 
            $celsius = ($fahrenheit - 32) * (5/9);
            $celsius = number_format($celsius, 1);
        }
    ?>

    <?php if ($celsius !== null): ?>
        <p><strong><?php echo $fahrenheit_input; ?>°F</strong> is equal to <strong><?php echo $celsius; ?>°C</strong></p>
    <?php endif; ?>

    <form method="post">
        <label for="fahrenheit_input">Fahrenheit (°F):</label>
        <input type="number" step="0.1" name="fahrenheit" id="fahrenheit_input" required value="<?php echo $fahrenheit_input; ?>">
        <button type="submit">Convert to Celsius</button>
    </form>

</body>
</html>

