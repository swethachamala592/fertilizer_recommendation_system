<?php
include "db.php";

$crop = $_POST['crop'];
$soil = $_POST['soil'];
$n = $_POST['n'];
$p = $_POST['p'];
$k = $_POST['k'];

$query = "SELECT fertilizer FROM fertilizer_data 
          WHERE crop='$crop' AND soil_type='$soil'";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fertilizer Recommendation</title>
    <style>
        /* body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #a8e063, #56ab2f);
            text-align: center;
            padding: 40px;
        } */

        .card {
            background: white;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            color: #2e7d32;
        }

        .details {
            text-align: left;
            margin: 15px 0;
            font-size: 16px;
        }

        .fertilizer {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 10px;
            font-size: 20px;
            color: #1b5e20;
            margin-top: 15px;
            font-weight: bold;
        }

        .eco {
            margin-top: 15px;
            color: #388e3c;
            font-style: italic;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #4caf50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        body {

       margin: 0;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    justify-content: center;   /* horizontal center */
     align-items: center;    
     display: flex;
    
    /* margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
 */

.container {
    text-align: center;
}

    background-image:
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("images/rb.png");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}


        a:hover {
            background: #2e7d32;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🌾 Fertilizer Recommendation</h2>

    <div class="details">
        <p><b>Crop:</b> <?php echo $crop; ?></p>
        <p><b>Soil Type:</b> <?php echo $soil; ?></p>
        <p><b>NPK Values:</b> N=<?php echo $n; ?>, 
            P=<?php echo $p; ?>, 
            K=<?php echo $k; ?>
        </p>
    </div>

    <?php
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo "<div class='fertilizer'>
                ✅ Recommended Fertilizer:<br>
                🌱 {$row['fertilizer']}
              </div>";
    } else {
        echo "<div class='fertilizer'>
                ⚠️ No exact match found<br>
                🌿 Use Balanced NPK Fertilizer
              </div>";
    }
    ?>

    <p class="eco">
        🌍 Using the right fertilizer improves yield and reduces environmental damage.
    </p>

    <a href="ferti.html">🔙 Check Another Crop</a>
</div>

</body>
</html>
