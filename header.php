<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'TerraceCraft - Premium Terrace & Rooftop Solutions'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="container">
            <div class="logo">
                <h1>🌿 TerraceCraft</h1>
                <p class="tagline">Transform Your Rooftop into Paradise</p>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" <?php if (basename($_SERVER['PHP_SELF']) == 'index.php') echo 'class="active"'; ?>>Home</a></li>
                    <li><a href="about.php" <?php if (basename($_SERVER['PHP_SELF']) == 'about.php') echo 'class="active"'; ?>>About Us</a></li>
                    <li><a href="services.php" <?php if (basename($_SERVER['PHP_SELF']) == 'services.php') echo 'class="active"'; ?>>Services</a></li>
                    <li><a href="contact.php" <?php if (basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'class="active"'; ?>>Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>