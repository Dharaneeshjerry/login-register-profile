<?php
echo "<h2>MongoDB Connection Test</h2>";

try {
    require_once 'vendor/autoload.php';
    $mongo = new MongoDB\Client("mongodb://localhost:27017");
    
    // Test connection
    $database = $mongo->user_management;
    $users = $database->users;
    
    echo "✅ MongoDB Connection: SUCCESS<br>";
    
    // Count users
    $userCount = $users->countDocuments();
    echo "Total users in database: " . $userCount . "<br>";
    
    // Test inserting a user
    $testUser = [
        'email' => 'test@example.com',
        'password' => password_hash('test123', PASSWORD_DEFAULT),
        'created_at' => new MongoDB\BSON\UTCDateTime()
    ];
    
    $result = $users->insertOne($testUser);
    echo "✅ Test insert: SUCCESS (ID: " . $result->getInsertedId() . ")<br>";
    
    // Clean up
    $users->deleteOne(['_id' => $result->getInsertedId()]);
    echo "✅ Test cleanup: SUCCESS<br>";
    
    echo "<br><strong>MongoDB is working perfectly!</strong>";
    
} catch (Exception $e) {
    echo "❌ MongoDB Connection: FAILED<br>";
    echo "Error: " . $e->getMessage() . "<br>";
}
?>