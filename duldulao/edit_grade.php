<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grade</title>
</head>
<body>
    <?php 
    require_once "connection.php";

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $stmt=$conn->prepare("SELECT * FROM grades WHERE `id`=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
    }

    if (isset($_POST['submit'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $section = $_POST['section'];
        $subject = $_POST['subject'];
        $mt_grade = $_POST['mt_grade'];
        $ft_grade = $_POST['ft_grade'];

        $stmt = $conn->prepare("UPDATE `grades` SET `name`=?,`section`=?,`subject`=?,`mt_grade`=?,`ft_grade`=? WHERE `id`=?");
        $stmt->bind_param("sssddi", $name, $section, $subject, $mt_grade, $ft_grade, $id);

        if($stmt->execute()) {
            echo "Update success";
            header("location: index.php");
        } else {
            echo "Update failed";
        }

    }
    
    
    
    ?>

    <form action="" method="post">
        <label for="name">Name</label>
        <input type="text" name="name" value="<?php echo $row['name'];?>">
        <br>
        <label for="section">Section</label>
        <input type="text" name="section" value="<?php echo $row['section'];?>">
        <br>
        <label for="subject">Subject</label>
        <input type="text" name="subject" value="<?php echo $row['subject'];?>">
        <br>
        <label for="mt_grade">MT Grade</label>
        <input type="number" name="mt_grade" value="<?php echo $row['mt_grade'];?>">
        <br>
        <label for="ft_grade">FT Grade</label>
        <input type="number" name="ft_grade" value="<?php echo $row['ft_grade'];?>">
        <br>
        <input type="submit" name="submit" value="Update">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    </form>
</body>
</html>