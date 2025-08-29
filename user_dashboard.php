<?php


echo "=== User Dashboard ===\n\n";


$username = "CARL CRISOSTOMO";
$role = "KING/BOSS";   
$isActive = true;
$isPremium = false;
$lastLoginDaysAgo = 2;

// Admin vs regular welcome (ternary)
$welcomeMessage = ($role === "administrator")
    ? "Welcome back, mighty Admin!"
    : "Welcome back, {$username}!";

// Last login message (ternary)
$loginMessage = ($lastLoginDaysAgo <= 1)
    ? "You last logged in recently."
    : "It has been {$lastLoginDaysAgo} days since your last login.";

echo $welcomeMessage . "\n";
echo $loginMessage . "\n\n";



echo "=== Feature Access ===\n";

if (!$isActive) {
    echo "Your account is inactive. Please contact support.\n";
} elseif ($role === "administrator") {
    echo "Access granted: Full administrator privileges.\n";
} elseif ($role === "moderator") {
    echo "Access granted: Moderator tools enabled.\n";
    if ($isPremium) {
        echo "You also have premium moderator features.\n";
    }
} elseif ($role === "member") {
    echo "Access granted: Member dashboard available.\n";
    if ($isPremium) {
        echo "Enjoy your premium membership perks!\n";
    }
} else {
    echo "Limited access: You are logged in as a guest.\n";
}

echo "\n";



echo "=== Notification Preferences ===\n";

$notificationPreference = "both"; 

switch ($notificationPreference) {
    case "email":
        echo "Notifications will be sent via Email.\n";
        break;
    case "sms":
        echo "Notifications will be sent via SMS.\n";
        break;
    case "both":
        echo "Notifications will be sent via Email and SMS.\n";
        break;
    case "none":
        echo "You have opted out of all notifications.\n";
        break;
    default:
        echo "Invalid notification preference. Please update your settings.\n";
        break;
}

?>
