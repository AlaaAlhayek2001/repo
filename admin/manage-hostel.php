<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

// Delete hostel if requested
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $sql = "DELETE FROM hostels WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Hostel Deleted Successfully'); window.location='manage-hostel.php';</script>";
    exit;
}
?>

<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <title>Manage Hostels</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS Links -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include('includes/header.php'); ?>

    <div class="ts-main-content">
        <?php include('includes/sidebar.php'); ?>

        <div class="content-wrapper">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Manage Hostels</h2>

                        <div class="panel panel-default">
                            <div class="panel-heading">All Hostels Details</div>
                            <div class="panel-body">
                                <table id="hostelTable" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Hostel Name</th>
                                            <th>Location</th>
                                            <th>Capacity</th>
                                            <th>Image</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT * FROM hostels";
                                        $stmt = $mysqli->prepare($sql);
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        $cnt = 1;
                                        while ($row = $res->fetch_object()) {
                                            ?>
                                            <tr>
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo htmlentities($row->name); ?></td>
                                                <td><?php echo htmlentities($row->location); ?></td>
                                                <td><?php echo htmlentities($row->capacity); ?></td>
                                                <td>
                                                    <?php if (!empty($row->image1) && file_exists("img/hostels/" . $row->image1)) { ?>
                                                        <img src="img/hostels/<?php echo $row->image1; ?>" style="width:80px;height:60px;object-fit:cover;border-radius:5px;">
                                                    <?php } else {
                                                        echo "No Image";
                                                    } ?>
                                                </td>
                                                <td>
                                                    <a href="edit-hostel.php?id=<?php echo $row->id; ?>"><i class="fa fa-edit"></i></a>
                                                    &nbsp;&nbsp;
                                                    <a href="manage-hostel.php?del=<?php echo $row->id; ?>" onclick="return confirm('Do you want to delete this hostel?');"><i class="fa fa-close"></i></a>
                                                </td>
                                            </tr>
                                        <?php
                                            $cnt++;
                                        } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>ID</th>
                                            <th>Hostel Name</th>
                                            <th>Location</th>
                                            <th>Capacity</th>
                                            <th>Image</th>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>

    <script>
        $(document).ready(function() {
            $('#hostelTable').DataTable();
        });
    </script>
</body>

</html>
        