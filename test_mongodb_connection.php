<?php
echo "<h2>MongoDB Connection Test</h2>";

try {
    require_once 'vendor/autoload.php';
    
    // Try to connect to MongoDB
    $mongoClient = new MongoDB\Client("mongodb://localhost:27017");
    
    // List databases to test connection
    $databases = $mongoClient->listDatabases();
    
    echo "✅ MongoDB Connection: SUCCESS<br>";
    
    // Check if our database exists
    $database = $mongoClient->user_management;
    $collections = $database->listCollections();
    
    echo "✅ Database Connection: SUCCESS<br>";
    
    // Test creating a collection if it doesn't exist
    $users = $database->users;
    
    // Count documents
    $count = $users->countDocuments();
    echo "Total users in database: " . $count . "<br>";
    
    echo "<br><strong>MongoDB is working perfectly!</strong>";
    
} catch (Exception $e) {
    echo "❌ MongoDB Connection: FAILED<br>";
    echo "Error: " . $e->getMessage() . "<br>";
    echo "Make sure MongoDB is running on localhost:27017<br>";
}
?>