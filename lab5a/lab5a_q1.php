<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
        $name    = "Chia Shin Torng";
        $matric  = "AI240188";
        $course  = "Bachelor of Computer Science (Multimedia Computing)";
        $year    = 3;
        $address = "No.18, Lorong Air Putih 137, 25300 Kuantan, Pahang.";
    ?>
    <table border="1">
        <tr><td>Name</td><td><?php echo $name; ?></td></tr>
        <tr><td>Matric number</td><td><?php echo $matric; ?></td></tr>
        <tr><td>Course</td><td><?php echo $course; ?></td></tr>
        <tr><td>Year of study</td><td><?php echo $year; ?></td></tr>
        <tr><td>Address</td><td><?php echo $address; ?></td></tr>
    </table>
</body>
</html>