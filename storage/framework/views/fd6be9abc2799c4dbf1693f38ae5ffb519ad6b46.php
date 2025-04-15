<!DOCTYPE html>
<html>
<head>
    <title>User Notification</title>
</head>
<body>
    <p>Hello,</p>
    <p><?php echo $details['message']; ?></p>
    <p><?php echo nl2br(e($details['message'])); ?></p>
    <p>Regards,<br>Admin Panel</p>
</body>
</html>
<?php /**PATH E:\laragon\www\property-managment\resources\views/email/bulk_email.blade.php ENDPATH**/ ?>