<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be 2 to 60 characters';
    }

    if (!validate_email($email)) {
        $errors['email'] = 'Enter a valid email';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be 10 to 1000 characters';
    }

    if (count($errors) == 0) {
        header('Location: index.php?success=1');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
   <?php if (isset($_GET['success'])) { ?>
    <p>Your message was sent successfully!</p>
  <?php } ?>

  <form method="post" action="index.php">

    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"></label><br>
    <?php if (isset($errors['name'])) { ?>
      <p style="color: red;"><?php echo htmlspecialchars($errors['name']); ?></p>
    <?php } ?>

    <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"></label><br>
    <?php if (isset($errors['email'])) { ?>
      <p style="color: red;"><?php echo htmlspecialchars($errors['email']); ?></p>
    <?php } ?>

    <label>Message <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea></label><br>
    <?php if (isset($errors['message'])) { ?>
      <p style="color: red;"><?php echo htmlspecialchars($errors['message']); ?></p>
    <?php } ?>

    <button type="submit">Send</button>
  </form>
</body>
</html>
