<?php
session_start();
include('../dbconfig.php');

$currentPage = 'homepage'; 

$sql = "SELECT title, description, keywords FROM seo_settings WHERE page_name = '$currentPage'";
$result = $conn->query($sql);

$seoSettings = [];
if ($result->num_rows > 0) {
    $seoSettings = $result->fetch_assoc();  
} else {
    echo "No SEO settings found for this page.";
}


$keywords = !empty($seoSettings['keywords']) ? explode(',', $seoSettings['keywords']) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php if (!empty($seoSettings['description'])): ?>
        <meta name="description" content="<?php echo htmlspecialchars($seoSettings['description']); ?>">
    <?php endif; ?>

    <?php if (!empty($keywords)): ?>
        <!-- Loop through the keywords and create a separate meta tag for each one -->
        <?php foreach ($keywords as $keyword): ?>
            <meta name="keywords" content="<?php echo htmlspecialchars(trim($keyword)); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
</head>

