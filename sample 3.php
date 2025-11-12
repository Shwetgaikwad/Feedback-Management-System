<?php
include('connection.inc.php');
include('header.php');
?>

<style>
body {
    background-color: #ffe2e2;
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
    background: linear-gradient(to right, rgba(232, 21, 35, 0.8), rgba(238, 16, 30, 0.8), rgba(211, 8, 21, 0.8)), url('images/1.jpg') no-repeat center center;
    background-size: cover;
    border: 1px solid #ccc;
    padding: 50px;
    box-shadow: 0 0 10px rgba(0, 0, 1, 0.1);
    cursor: pointer;
    text-align: center;
    width: 100%;
    max-width: 1000px;
    color: white;
    margin: 50px auto;
    border-radius: 15px;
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
    width: 90%;
    max-width: 700px;
    border: 1px solid #ccc;
    position: relative;
    display: flex;
    flex-direction: column; /* Stack rows vertically */
    gap: 10px; /* Space between rows */
    justify-content: center; /* Center the rows */
    align-items: center; /* Center the rows horizontally */
}

.popup-content h2 {
    color: white;
    padding-top: 10px;
}

.popup-row {
    display: flex;
    margin: 20px;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
}

.close {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 20px;
    color: white;
    cursor: pointer;
}

.popup-button {
    font-family: Times New Roman, serif;
    display: block;
    height: 100px;
    width: 150px;
    background-color: white;
    color: black;
    text-align: center;
    text-decoration: none;
    border-radius: 5px;
    flex: 1; /* Make buttons the same width */
    margin: 5px;
}

.popup-button:hover {
    background-color: grey;
}

@media (max-width: 768px) {
    .popup-row {
        flex-direction: column;
    }

    .popup-button {
        width: 100%;
    }

    .card {
        width: 95%;
        margin: 20px auto;
    }
}
button {
  width: 150px;
  height: 60px;
  border: 3px solid #315cfd;
  border-radius: 45px;
  transition: all 0.3s;
  cursor: pointer;
  background: white;
  font-size: 1.2em;
  font-weight: 550;
  font-family: 'times new roman';
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 20px auto;
}

button:hover {
  background: #315cfd;
  color: white;
  font-size: 1.5em;
}
</style>

<div class="card" id="card">
    <h1>GIVE YOUR VALUABLE <br>FEEDBACK</h1>
    
    <button id="cardButton">Click Here</button>
</div>

<div class="popup" id="popup">
    <div class="popup-content">
        <h2>Select Your Usertype</h2>
        <?php
        // Fetch user types from the database
        $sql = "SELECT * FROM usertype WHERE status=1 ORDER BY usertype ASC";
        $res = mysqli_query($con, $sql);
        $counter = 0;
        
        echo '<div class="popup-row">'; // Start the first row

        while ($row = mysqli_fetch_assoc($res)) {
            $usertype = strtolower($row['usertype']);
            $usertypePage = 'feedback_types.php?usertype=' . $usertype;
            echo '<a href="' . $usertypePage . '" class="popup-button"><b><h3>' . strtoupper($row['usertype']) . '</h3></b></a>';
            $counter++;

            if ($counter % 3 == 0) {
                echo '</div><div class="popup-row">'; // Close current row and start a new one
            }
        }

        echo '</div>'; // Close the last row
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    var cardButton = document.getElementById("cardButton");
    var popup = document.getElementById("popup");
    var close = document.getElementById("close");

    cardButton.addEventListener("click", function() {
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
