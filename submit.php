<?php 
 
$conn = mysqli_connect('localhost','root','','latha_db'); 
 
// Check connection if (!$conn) {     die("Connection failed: " . mysqli_connect_error()); 
} 
 
// Process form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    // Retrieve form data 
    $name = $_POST["name"]; 
    $email = $_POST["email"]; 
    $message = $_POST["message"]; 
     
    // Insert data into database 
    $sql = "INSERT INTO contact_me (name, email, message) VALUES ('$name', '$email', 
'$message')"; 
    if (mysqli_query($conn, $sql)) {         echo "Data inserted successfully"; 
    } else {         echo "Error: " . $sql . "<br>" . mysqli_error($conn); 
    } 
} 
 
// Close connection mysqli_close($conn); ?> 
  
