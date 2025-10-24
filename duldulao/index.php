<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <?php 
    require_once "connection.php";

    $stmt=$conn->prepare("SELECT * FROM grades");
    $stmt->execute();
    
    $result = $stmt->get_result();

    ?>

    <h2>Grade List</h2>
    <table border="1px" cellpadding="10" cellspacing="0">
        <thead>
            <th>Name</th>
            <th>Subject</th>
            <th>Section</th>
            <th>MT Grade</th>
            <th>FT Grade</th>
            <th>Actions</th>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['subject']; ?></td>
                    <td><?php echo $row['section']; ?></td>
                    <td><?php echo $row['mt_grade']; ?></td>
                    <td><?php echo $row['ft_grade']; ?></td>
                    <td>
                        <a href="edit_grade.php?id=<?php echo $row['id']; ?>">Edit</a> | <a href="delete_grade.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <a href="add_grade.php">
        <button>Add Grade</button>
    </a>
</body>
</html>