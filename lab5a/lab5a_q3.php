<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
        function calculateArea($width, $height) {
            return $width * $height;
        }

        $w = 5;
        $h = 3;
        $area = calculateArea($w, $h);
    ?>
    <h3>The area of a rectangle with a width of <?php echo $w; ?> and <?php echo $h; ?> is <?php echo $area; ?></h3>
</body>
</html>