<?php
include('header.php');
include('connection.inc.php');
?>

<style>
body {
    background-color: #e6beae;
}

.content {
    padding: 20px;
    text-align: center;
}

.image-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 20px;
}

.image-container img {
    width: 250px;
    height: 250px;
    margin: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 5px;
}

.card {
    background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
    border: 1px solid #ccc;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 1, 0.1);
    cursor: pointer;
    text-align: center;
    width: 600px;
    height: 200px;
    color: white;
    margin: 50px 500px 100px 400px;
}

.popup {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Black background with opacity */
    justify-content: center;
    align-items: center;
}

.popup-content {
    background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
    padding: 20px;
    height: auto;
    width: 500px;
    border: 1px solid #ccc;
    position: relative;
    display: flex;
    flex-direction: column; /* Stack buttons vertically */
    gap: 10px; /* Space between buttons */
    justify-content: center; /* Center the buttons */
    align-items: center; /* Center the buttons horizontally */
}

.popup-row {
    display: flex;
    gap: 10px;
}

.close {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 20px;
    cursor: pointer;
}

.popup-button {
    font-family: Times New Roman, serif;
    display: block;
    padding: 10px 20px;
    background-color: white;
    color: black;
    text-align: center;
    text-decoration: none;
    border-radius: 5px;
    flex: 1; /* Make buttons the same width */
}

.popup-button:hover {
    background-color: grey;
}
</style>

<div class="card" id="card">
    <h1>GIVE YOUR VALUABLE <br>FEEDBACK</h1>
    <h6>click here to know more</h6>
</div>

<div class="popup" id="popup">
    <div class="popup-content">
        <?php
        // Fetch user types from the database
        $sql = "SELECT * FROM usertype WHERE status=1 ORDER BY usertype ASC";
        $res = mysqli_query($con, $sql);

        while($row = mysqli_fetch_assoc($res)) {
            $usertype = strtolower($row['usertype']);
            $usertypePage = $usertype . '.php';
            echo '<div class="popup-row">';
            echo '<a href="' . $usertypePage . '" class="popup-button"><b><h3>'.strtoupper($row['usertype']).'</h3></b></a>';
            echo '</div>';
        }
        ?>
        <span class="close" id="close">&times;</span>
    </div>
</div>

<center>
    <h1><u>OUR DESKS</u></h1>
</center>

<div class="image-container">
    <img src="images/7.jpg" alt="Image 1">
    <img src="images/8.jpg" alt="Image 2">
    <img src="images/9.jpg" alt="Image 3">
    <img src="images/10.jpg" alt="Image 4">
</div>

<!-- Bootstrap JS and dependencies (jQuery, Popper.js) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var card = document.getElementById("card");
    var popup = document.getElementById("popup");
    var close = document.getElementById("close");

    card.addEventListener("click", function() {
        popup.style.display = "flex";
    });

    close.addEventListener("click", function() {
        popup.style.display = "none";
    });

    // Close the popup when clicking outside of the popup content
    window.addEventListener("click", function(event) {
        if (event.target === popup) {
            popup.style.display = "none";
        }
    });
});
</script>
<?php include "footer.php"; ?>
