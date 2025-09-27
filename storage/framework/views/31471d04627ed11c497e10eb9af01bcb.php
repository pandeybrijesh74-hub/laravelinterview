<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            width: 50%;
        }
        th, td {
            padding: 10px;
        } 
    </style>      
</head>
<body>
    <tableborder="1">
    <form action="/user" method="post">
        <?php echo csrf_field(); ?>
        <br/>
        <?php if($errors->any()): ?>
            <div>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li style="color:red;"><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
            
            <tr>
                <th>Username</th>
                <td><input type="text" name="username" placeholder="Username" value="<?php echo e(old('username')); ?>"><br/></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><input type="email" name="email" placeholder="Email" ><br/></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><input type="password" name="password" placeholder="Password" >
            </td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="Register"/></td>
               
            </td>
        
    </form>
</body>
</html><?php /**PATH C:\xampp\htdocs\laravel-interview\my-interview\resources\views/register.blade.php ENDPATH**/ ?>