<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('No Hostel Selected'); window.location='manage-hostel.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Fetch existing hostel data
$stmt = $mysqli->prepare("SELECT * FROM hostels WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "<script>alert('Hostel Not Found'); window.location='manage-hostel.php';</script>";
    exit;
}
$hostel = $result->fetch_assoc();

// Handle form submission
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];
    $image = $hostel['image1']; // keep existing image if no new upload

    if (!empty($_FILES['image']['name'])) {
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $filepath = "img/hostels/" . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
            $image = $filename;
        }
    }

    $update = "UPDATE hostels SET name=?, location=?, capacity=?, image1=? WHERE id=?";
    $stmt = $mysqli->prepare($update);
    $stmt->bind_param("ssisi", $name, $location, $capacity, $image, $id);
    if ($stmt->execute()) {
        echo "<script>alert('Hostel Updated Successfully'); window.location='manage-hostel.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: ".$stmt->error."');</script>";
    }
}
?>

<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <title>Edit Hostel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS Links -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f4f7f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-form-full {
            width: 100%;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        @media (min-width: 1200px) {
            .container-form-full {
                padding: 40px 60px;
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        label {
            font-weight: 600;
            color: #34495e;
        }

        input[type="text"], input[type="number"], input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0 20px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #3498db;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #2980b9;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .preview {
            margin-bottom: 20px;
            text-align: center;
        }

        .preview img {
            max-width: 150px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <?php include('includes/header.php'); ?>
    <div class="ts-main-content">
        <?php include('includes/sidebar.php'); ?>

        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 container-form-full">
                        <a href="manage-hostel.php" class="back-link">← Back to Manage Hostels</a>
                        <h2>Edit Hostel</h2>

                        <form method="post" enctype="multipart/form-data">
                            <label>Hostel Name</label>
                            <input type="text" name="name" value="<?php echo htmlentities($hostel['name']); ?>" required>

                            <label>Location</label>
                            <input type="text" name="location" value="<?php echo htmlentities($hostel['location']); ?>" required>

                            <label>Capacity</label>
                            <input type="number" name="capacity" value="<?php echo htmlentities($hostel['capacity']); ?>" required>

                            <label>Hostel Image</label>
                            <input type="file" name="image" accept="image/*">
                            <div class="preview">
                                <?php if (!empty($hostel['image1'])): ?>
                                    <img src="img/hostels/<?php echo htmlentities($hostel['image1']); ?>" alt="Hostel Image">
                                <?php endif; ?>
                            </div>

                            <input type="submit" name="submit" value="Update Hostel">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
        const imageInput = document.querySelector('input[name="image"]');
        const preview = document.querySelector('.preview');

        imageInput.addEventListener('change', function() {
            preview.innerHTML = '';
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
