<!DOCTYPE html>
<html>
<head>
    <title>Students Management System</title>
    <style>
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
        .no-data {
            padding: 40px;
            text-align: center;
            color: #666;
            font-size: 18px;
            border: 1px solid #ddd;
            margin-top: 20px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 10px 0;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .actions a {
            margin-right: 10px;
            color: #2196F3;
            text-decoration: none;
        }
        .actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Students Management System</h1>
    
    <a href="index.php?action=create" class="btn">Add New Student</a>
    
    <br><br>
    
    <?php 
    // Temporary PHP debug to check what we're receiving
    // echo "DEBUG: Students variable type: " . gettype($students) . "<br>";
    // echo "DEBUG: Is array? " . (is_array($students) ? 'YES' : 'NO') . "<br>";
    // echo "DEBUG: Count: " . (is_array($students) ? count($students) : 'N/A') . "<br>";
    ?>
    
    @if(is_array($students) && count($students) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student['id'] }}</td>
                    <td>{{ $student['name'] }}</td>
                    <td>{{ $student['email'] }}</td>
                    <td>{{ $student['course'] }}</td>
                    <td class="actions">
                        <a href="index.php?action=edit&id={{ $student['id'] }}">Edit</a>
                        <a href="index.php?action=delete&id={{ $student['id'] }}" 
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            No students found. Add your first student!
        </div>
    @endif
</body>
</html>