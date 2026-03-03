<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!-- Latest compiled and minified CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Latest compiled JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<body>

    <?php
    include 'db.php';

    $sql = "SELECT * FROM view_employees_details1";
    $result = $conn->query($sql);
    ?>


    <div class="container">
        <h3 class="my-5">Employee's details </h3>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Job Title</th>
                    <th>Employment Date</th>
                    <th>Manager Name</th>
                    <th>Department</th>
                    <th>Location</th>
                </tr>
            </thead>

            <tbody>


                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                <td>{$row['employee_id']}</td>
                <td>{$row['Name']}</td>
                <td>{$row['job_title']}</td>
                <td>{$row['Employment Date']}</td>
                <td>{$row['Manager Name']}</td>
                <td>{$row['department_name']}</td>
                <td>{$row['Location']}</td>
              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No data found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>


</body>

</html>

<?php
$conn->close();
?>
</body>

</html>