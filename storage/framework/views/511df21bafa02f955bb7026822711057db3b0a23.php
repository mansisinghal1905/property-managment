
<!DOCTYPE html>
<html>
<head>
    <title>Lease Reminder Notification</title>
</head>
<body>
    <p>Dear <?php echo e($reminderData['first_name']); ?> <?php echo e($reminderData['last_name']); ?>,</p>
    <p>Your lease is expiring on <?php echo e($reminderData['due_date']); ?>.</p>
    <p>You have <?php echo e($reminderData['lease_days_left']); ?> days left.</p>
    <p>Please take necessary actions before expiration.</p>
    <p>Thank you!</p>
</body>
</html>
<?php /**PATH E:\laragon\www\property-managment\resources\views/email/reminder.blade.php ENDPATH**/ ?>