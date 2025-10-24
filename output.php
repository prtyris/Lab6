<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .output-field {
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .output-field strong {
            display: inline-block;
            width: 150px;
            color: #2c3e50;
        }
        
        .back-button {
            display: block;
            width: 200px;
            margin: 30px auto 0;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        
        .back-button:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registration Details</h1>
        
        <?php
        class FormInfoClass {
            private $lastName;
            private $firstName;
            private $middleInitial;
            private $age;
            private $contactNo;
            private $email;
            private $address;
            
            // Getters
            public function getLastName() {
                return $this->lastName;
            }
            
            public function getFirstName() {
                return $this->firstName;
            }
            
            public function getMiddleInitial() {
                return $this->middleInitial;
            }
            
            public function getAge() {
                return $this->age;
            }
            
            public function getContactNo() {
                return $this->contactNo;
            }
            
            public function getEmail() {
                return $this->email;
            }
            
            public function getAddress() {
                return $this->address;
            }
            
            // Setters
            public function setLastName($lastName) {
                $this->lastName = $lastName;
            }
            
            public function setFirstName($firstName) {
                $this->firstName = $firstName;
            }
            
            public function setMiddleInitial($middleInitial) {
                $this->middleInitial = $middleInitial;
            }
            
            public function setAge($age) {
                $this->age = $age;
            }
            
            public function setContactNo($contactNo) {
                $this->contactNo = $contactNo;
            }
            
            public function setEmail($email) {
                $this->email = $email;
            }
            
            public function setAddress($address) {
                $this->address = $address;
            }
        }
        
        // Create object and set data from URL parameters
        $formData = new FormInfoClass();
        $formData->setLastName($_GET["lastName"] ?? '');
        $formData->setFirstName($_GET["firstName"] ?? '');
        $formData->setMiddleInitial($_GET["middleInitial"] ?? '');
        $formData->setAge($_GET["age"] ?? '');
        $formData->setContactNo($_GET["contactNo"] ?? '');
        $formData->setEmail($_GET["email"] ?? '');
        $formData->setAddress($_GET["address"] ?? '');
        ?>
        
        <div class="output-field">
            <strong>Last Name:</strong> <?php echo htmlspecialchars($formData->getLastName()); ?>
        </div>
        
        <div class="output-field">
            <strong>First Name:</strong> <?php echo htmlspecialchars($formData->getFirstName()); ?>
        </div>
        
        <div class="output-field">
            <strong>Middle Initial:</strong> <?php echo htmlspecialchars($formData->getMiddleInitial() ?: 'N/A'); ?>
        </div>
        
        <div class="output-field">
            <strong>Age:</strong> <?php echo htmlspecialchars($formData->getAge()); ?>
        </div>
        
        <div class="output-field">
            <strong>Contact No.:</strong> <?php echo htmlspecialchars($formData->getContactNo()); ?>
        </div>
        
        <div class="output-field">
            <strong>E-mail:</strong> <?php echo htmlspecialchars($formData->getEmail()); ?>
        </div>
        
        <div class="output-field">
            <strong>Address:</strong> <?php echo htmlspecialchars($formData->getAddress()); ?>
        </div>
        
        <a href="index.php" class="back-button">Back to Registration Form</a>
    </div>
</body>
</html>