<?php
// C:\xampp3\htdocs\workshop8\app\Controllers\StudentController.php

class StudentController
{
    private $conn;
    private $blade;

    public function __construct($conn, $blade)
    {
        $this->conn = $conn;
        $this->blade = $blade;
    }

    public function index()
    {
        // Get data from database
        $result = $this->conn->query("SELECT id, name, email, course FROM students ORDER BY id DESC");
        
        if (!$result) {
            die("Query failed: " . $this->conn->error);
        }
        
        // Convert to array
        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        // Debug: Force display data first (temporary)
        $this->forceDisplay($students);
        
        // Later we'll use this line instead:
        // echo $this->blade->make('students.index', compact('students'))->render();
    }
    
    private function forceDisplay($students)
    {
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Students Management System</title>
            <style>
                * { font-family: Arial, sans-serif; }
                body { padding: 20px; }
                h1 { color: #333; }
                .btn {
                    background-color: #4CAF50;
                    color: white;
                    padding: 10px 15px;
                    text-decoration: none;
                    border-radius: 4px;
                    display: inline-block;
                    margin-bottom: 20px;
                }
                .btn:hover {
                    background-color: #45a049;
                }
                table {
                    border-collapse: collapse;
                    width: 100%;
                    margin-top: 20px;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 12px;
                    text-align: left;
                }
                th {
                    background-color: #4CAF50;
                    color: white;
                }
                tr:nth-child(even) {
                    background-color: #f2f2f2;
                }
                tr:hover {
                    background-color: #ddd;
                }
                .actions a {
                    margin-right: 10px;
                    color: #2196F3;
                    text-decoration: none;
                }
                .actions a:hover {
                    text-decoration: underline;
                }
                .no-data {
                    padding: 40px;
                    text-align: center;
                    color: #666;
                    font-size: 18px;
                    border: 1px solid #ddd;
                    margin-top: 20px;
                    background-color: #f9f9f9;
                }
            </style>
        </head>
        <body>
            <h1>📚 Students Management System</h1>';
        
        if (count($students) > 0) {
            echo '<a href="index.php?action=create" class="btn">➕ Add New Student</a>';
            echo '<table>';
            echo '<thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>';
            
            foreach ($students as $student) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($student['id']) . '</td>';
                echo '<td>' . htmlspecialchars($student['name']) . '</td>';
                echo '<td>' . htmlspecialchars($student['email']) . '</td>';
                echo '<td>' . htmlspecialchars($student['course']) . '</td>';
                echo '<td class="actions">
                    <a href="index.php?action=edit&id=' . $student['id'] . '">✏️ Edit</a>
                    <a href="index.php?action=delete&id=' . $student['id'] . '" 
                       onclick="return confirm(\'Are you sure?\')">🗑️ Delete</a>
                </td>';
                echo '</tr>';
            }
            
            echo '</tbody></table>';
        } else {
            echo '<a href="index.php?action=create" class="btn">➕ Add New Student</a>';
            echo '<div class="no-data">';
            echo '📝 No students found. Add your first student!';
            echo '</div>';
        }
        
        echo '</body></html>';
    }

    public function create()
    {
        $this->forceDisplayForm();
    }
    
    private function forceDisplayForm()
    {
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Add New Student</title>
            <style>
                * { font-family: Arial, sans-serif; }
                body { padding: 20px; }
                h1 { color: #333; }
                .form-container {
                    max-width: 500px;
                    margin: 20px auto;
                    padding: 30px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    background-color: #f9f9f9;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .form-group {
                    margin-bottom: 20px;
                }
                label {
                    display: block;
                    margin-bottom: 8px;
                    font-weight: bold;
                    color: #555;
                }
                input[type="text"],
                input[type="email"] {
                    width: 100%;
                    padding: 10px;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                    box-sizing: border-box;
                    font-size: 16px;
                }
                input:focus {
                    outline: none;
                    border-color: #4CAF50;
                }
                .btn {
                    background-color: #4CAF50;
                    color: white;
                    padding: 12px 20px;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 16px;
                    margin-right: 10px;
                }
                .btn:hover {
                    background-color: #45a049;
                }
                .btn-cancel {
                    background-color: #f44336;
                    text-decoration: none;
                    padding: 10px 15px;
                    border-radius: 4px;
                    color: white;
                }
                .btn-cancel:hover {
                    background-color: #da190b;
                }
                .error {
                    color: #f44336;
                    background-color: #ffebee;
                    padding: 12px;
                    border-radius: 4px;
                    margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <h1>➕ Add New Student</h1>
            
            <div class="form-container">';
        
        if (isset($_GET['error'])) {
            echo '<div class="error">Error: ' . htmlspecialchars($_GET['error']) . '</div>';
        }
        
        echo '<form action="index.php?action=store" method="POST">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required placeholder="Enter student name">
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="Enter student email">
                </div>
                
                <div class="form-group">
                    <label for="course">Course:</label>
                    <input type="text" id="course" name="course" required placeholder="Enter course name">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn">✅ Create Student</button>
                    <a href="index.php" class="btn-cancel">❌ Cancel</a>
                </div>
            </form>
        </div>
    </body>
    </html>';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $course = $_POST['course'] ?? '';

            $stmt = $this->conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $course);
            
            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                header("Location: index.php?action=create&error=" . urlencode($stmt->error));
                exit();
            }
        }
    }

    public function edit($id)
    {
        $stmt = $this->conn->prepare("SELECT id, name, email, course FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $student = $result->fetch_assoc();
        
        if (!$student) {
            header("Location: index.php");
            exit();
        }
        
        $this->forceDisplayEditForm($student);
    }
    
    private function forceDisplayEditForm($student)
    {
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Edit Student</title>
            <style>
                * { font-family: Arial, sans-serif; }
                body { padding: 20px; }
                h1 { color: #333; }
                .form-container {
                    max-width: 500px;
                    margin: 20px auto;
                    padding: 30px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    background-color: #f9f9f9;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .form-group {
                    margin-bottom: 20px;
                }
                label {
                    display: block;
                    margin-bottom: 8px;
                    font-weight: bold;
                    color: #555;
                }
                input[type="text"],
                input[type="email"] {
                    width: 100%;
                    padding: 10px;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                    box-sizing: border-box;
                    font-size: 16px;
                }
                input:focus {
                    outline: none;
                    border-color: #2196F3;
                }
                .btn {
                    background-color: #2196F3;
                    color: white;
                    padding: 12px 20px;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 16px;
                    margin-right: 10px;
                }
                .btn:hover {
                    background-color: #0b7dda;
                }
                .btn-cancel {
                    background-color: #f44336;
                    text-decoration: none;
                    padding: 10px 15px;
                    border-radius: 4px;
                    color: white;
                }
                .btn-cancel:hover {
                    background-color: #da190b;
                }
                .error {
                    color: #f44336;
                    background-color: #ffebee;
                    padding: 12px;
                    border-radius: 4px;
                    margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <h1>✏️ Edit Student</h1>
            
            <div class="form-container">';
        
        if (isset($_GET['error'])) {
            echo '<div class="error">Error: ' . htmlspecialchars($_GET['error']) . '</div>';
        }
        
        echo '<form action="index.php?action=update&id=' . $student['id'] . '" method="POST">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="' . htmlspecialchars($student['name']) . '" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="' . htmlspecialchars($student['email']) . '" required>
                </div>
                
                <div class="form-group">
                    <label for="course">Course:</label>
                    <input type="text" id="course" name="course" value="' . htmlspecialchars($student['course']) . '" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn">💾 Update Student</button>
                    <a href="index.php" class="btn-cancel">❌ Cancel</a>
                </div>
            </form>
        </div>
    </body>
    </html>';
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $course = $_POST['course'] ?? '';

            $stmt = $this->conn->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $email, $course, $id);
            
            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                header("Location: index.php?action=edit&id=" . $id . "&error=" . urlencode($stmt->error));
                exit();
            }
        }
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            header("Location: index.php?error=delete_failed");
            exit();
        }
    }
}