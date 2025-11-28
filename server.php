<?php
header('Content-Type: application/json');

// Initialize response array
$response = array();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and validate input
    $fullName = sanitizeInput($_POST['fullName']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $dob = sanitizeInput($_POST['dob']);
    $gender = sanitizeInput($_POST['gender']);
    $address = sanitizeInput($_POST['address']);
    $course = sanitizeInput($_POST['course']);
    $terms = isset($_POST['terms']) ? true : false;
    
    // Validation
    $errors = array();
    
    // Validate name
    if (empty($fullName)) {
        $errors[] = "Name is required";
    } elseif (strlen($fullName) < 3) {
        $errors[] = "Name must be at least 3 characters";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $fullName)) {
        $errors[] = "Name can only contain letters and spaces";
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Validate phone
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must be 10 digits";
    }
    
    // Validate date of birth
    if (empty($dob)) {
        $errors[] = "Date of birth is required";
    } else {
        $dobDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($dobDate)->y;
        
        if ($age < 18) {
            $errors[] = "You must be at least 18 years old";
        }
    }
    
    // Validate gender
    if (empty($gender)) {
        $errors[] = "Gender is required";
    }
    
    // Validate address
    if (empty($address)) {
        $errors[] = "Address is required";
    } elseif (strlen($address) < 10) {
        $errors[] = "Address must be at least 10 characters";
    }
    
    // Validate course
    if (empty($course)) {
        $errors[] = "Course selection is required";
    }
    
    // Validate terms
    if (!$terms) {
        $errors[] = "You must agree to terms and conditions";
    }
    
    // If there are errors, return them
    if (!empty($errors)) {
        $response['success'] = false;
        $response['message'] = implode(", ", $errors);
        echo json_encode($response);
        exit;
    }
    
    // If validation passes, process the data
    // In a real application, you would save to database here
    
    // For demonstration, we'll just return success
    $registrationData = array(
        'fullName' => $fullName,
        'email' => $email,
        'phone' => $phone,
        'dob' => $dob,
        'gender' => $gender,
        'address' => $address,
        'course' => $course,
        'registeredDate' => date('Y-m-d H:i:s')
    );
    
    // Save to file (alternative to database for demonstration)
    $filename = 'registrations.txt';
    $dataString = json_encode($registrationData) . "\n";
    file_put_contents($filename, $dataString, FILE_APPEND);
    
    // Return success response
    $response['success'] = true;
    $response['message'] = "Registration successful! Thank you, " . $fullName;
    $response['data'] = $registrationData;
    
} else {
    $response['success'] = false;
    $response['message'] = "Invalid request method";
}

echo json_encode($response);

// Helper function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>