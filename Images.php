<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$hostname = "localhost";
$username = "sqnxty_nigga"; 
$password = "sQnxty0fficial@"; 
$database = "sqnxty_psxgems"; 

// Creating connection
$conn = new mysqli($hostname, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all pets with missing or incorrect images
$sql = "SELECT item_id, item_name FROM item_dictionary WHERE item_image IS NULL OR item_image = '/img/favicon.png'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch collection data from the API
    $collection_api_url = 'https://biggamesapi.io/api/collection/Pets';
    $collection_json_data = file_get_contents($collection_api_url);
    $collection_data = json_decode($collection_json_data, true);

    if (!$collection_data || empty($collection_data['data'])) {
        die("Failed to fetch collection data.");
    }

    echo "Need images\n";

    // Process each item that needs an image update
    while ($row = $result->fetch_assoc()) {
        $item_id = $row['item_id'];
        $item_name = trim($row['item_name']); // Trim spaces
        $image_url = null;

        echo "Checking: " . $item_name . "\n";

        // Identify if the pet has a variant
        $isShiny = strpos($item_name, "Shiny") !== false;
        $isGolden = strpos($item_name, "Golden") !== false;
        $isRainbow = strpos($item_name, "Rainbow") !== false;

        // Remove prefixes to match base pet name
        $base_name = str_replace(["Shiny ", "Golden ", "Rainbow "], "", $item_name);

        foreach ($collection_data['data'] as $collection_item) {
            $configName = trim($collection_item['configName']); // Trim spaces

            // Match only if the base pet name exactly matches configName
            if ($configName === $base_name) {
                echo "Correct Image found for: " . $item_name . "\n";

                // Use golden image if pet is golden, otherwise normal
                if ($isGolden && !empty($collection_item['configData']['goldenThumbnail'])) {
                    $rbxassetID = explode('://', $collection_item['configData']['goldenThumbnail'])[1];
                } elseif (!empty($collection_item['configData']['thumbnail'])) {
                    $rbxassetID = explode('://', $collection_item['configData']['thumbnail'])[1];
                }

                if ($rbxassetID) {
                    $image_url = 'https://biggamesapi.io/image/' . $rbxassetID;
                }
                break;
            }
        }

        // If an image was found, download and save it
        if ($image_url) {
            echo "Downloading image: " . $image_url . "\n";

            $image_data = file_get_contents($image_url);
            if ($image_data) {
                $image = imagecreatefromstring($image_data);
                if ($image) {
                    $transparent_image = imagecreatetruecolor(75, 75);
                    imagesavealpha($transparent_image, true);
                    $trans_color = imagecolorallocatealpha($transparent_image, 0, 0, 0, 127);
                    imagefill($transparent_image, 0, 0, $trans_color);
                    imagecopyresampled($transparent_image, $image, 0, 0, 0, 0, 75, 75, imagesx($image), imagesy($image));

                    ob_start();
                    imagepng($transparent_image);
                    $image_data = ob_get_clean();

                    imagedestroy($image);
                    imagedestroy($transparent_image);

                    // Save image to file
                    $safe_item_name = str_replace(' ', '_', $item_name);
                    $image_path = 'img/pets/' . $safe_item_name . '.png';
                    file_put_contents($image_path, $image_data);

                    echo "Image saved: " . $image_path . "\n";

                    // Update the database
                    $update_sql = "UPDATE item_dictionary SET item_image = ? WHERE item_id = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param('si', $image_path, $item_id);
                    $update_stmt->execute();
                } else {
                    echo "Failed to create image from data for: " . $item_name . "\n";
                }
            } else {
                echo "Failed to download image for: " . $item_name . "\n";
            }
        } else {
            echo "No image found for: " . $item_name . "\n";
        }
    }
}

$conn->close();
?>
