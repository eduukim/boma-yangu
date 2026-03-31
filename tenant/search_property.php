<?php
session_start();
include('../config/db.php');

// Initialize the filter variable
$filter = "";
if (isset($_GET['category']) && $_GET['category'] != "") {
    $cat = $_GET['category'];
    $filter = "WHERE category = '$cat' AND status = 'Vacant'";
} else {
    $filter = "WHERE status = 'Vacant'";
}

$query = "SELECT * FROM properties $filter ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Find Your Home</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Available Properties</h2>

        <form action="search_property.php" method="GET">
            <select name="category">
                <option value="">-- All Property Types --</option>
                <option value="Single Room">Single Room</option>
                <option value="Bedsitter">Bedsitter</option>
                <option value="1 Bedroom">1 Bedroom</option>
                <option value="2 Bedroom">2 Bedroom</option>
                <option value="3 Bedroom">3 Bedroom</option>
                <option value="Bungalow">Bungalow</option>
                <option value="Mansion">Mansion</option>
                <option value="Apartment">Apartment</option>
            </select>
            <button type="submit">Filter Houses</button>
        </form>

        <hr>

        <div class="property-grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <img src="../assets/property_images/<?php echo $row['image']; ?>" width="200">
                    <h3><?php echo $row['title']; ?></h3>
                    <p><strong>Type:</strong> <?php echo $row['category']; ?></p>
                    <p><strong>Location:</strong> <?php echo $row['location']; ?></p>
                    <p><strong>Rent:</strong> KSh <?php echo number_get_format($row['rent_amount']); ?></p>
                    <a href="view_property.php?id=<?php echo $row['id']; ?>">View Details</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>