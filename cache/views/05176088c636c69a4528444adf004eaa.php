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
    
    <?php if(is_array($students) && count($students) > 0): ?>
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
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($student['id']); ?></td>
                    <td><?php echo e($student['name']); ?></td>
                    <td><?php echo e($student['email']); ?></td>
                    <td><?php echo e($student['course']); ?></td>
                    <td class="actions">
                        <a href="index.php?action=edit&id=<?php echo e($student['id']); ?>">Edit</a>
                        <a href="index.php?action=delete&id=<?php echo e($student['id']); ?>" 
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-data">
            No students found. Add your first student!
        </div>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\xampp3\htdocs\workshop8\app\views/students/index.blade.php ENDPATH**/ ?>