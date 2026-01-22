<!DOCTYPE html>
<html>
<head>
    <title>Sphere Volume Calculator</title>
<style>
    h1{
        font-size:larger;
    }
    body{
        background-color: azure;
    }
</style>
</head>
<body>
    <h1>Sphere Volume Calculator</h1>

    <?php
        $volume = null;
        $radius_input = '';
        if (isset($_POST['radius']) && is_numeric($_POST['radius'])) {
            $radius = (float)$_POST['radius'];
            $radius_input = $radius;
            $volume = (4 / 3) * M_PI * pow($radius, 3);
            $volume = number_format($volume, 2);
        }
    ?>

    <?php if ($volume !== null): ?>
        <p>The volume of a sphere with a radius of <strong><?php echo $radius_input; ?></strong> is <strong><?php echo $volume; ?></strong> cubic units.</p>
    <?php endif; ?>

    <form method="post">
        <label for="radius_input">Enter Radius (r):</label>
        <input type="number" step="any" name="radius" id="radius_input" required value="<?php echo $radius_input; ?>">
        <button type="submit">Calculate Volume</button>
    </form>

</body>
</html>
