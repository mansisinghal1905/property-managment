
<!DOCTYPE html>
<html>
<head>
    <title>Lease Reminder Notification</title>
</head>
<body>
    <p>Dear {{ $reminderData['first_name'] }} {{ $reminderData['last_name'] }},</p>
    <p>Your lease is expiring on {{ $reminderData['due_date'] }}.</p>
    <p>You have {{$reminderData['lease_days_left']}} days left.</p>
    <p>Please take necessary actions before expiration.</p>
    <p>Thank you!</p>
</body>
</html>
