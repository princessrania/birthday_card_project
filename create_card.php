<!DOCTYPE html>
<html>
<head>
  <title>Create Birthday Card</title>
</head>
<body>
  <h2>Create a Birthday Card</h2>
  <form action="save_card.php" method="POST" enctype="multipart/form-data">
    <label>Recipient Email:</label><br>
    <input type="email" name="recipient_email" required><br><br>

    <label>Message:</label><br>
    <textarea name="message" required></textarea><br><br>

    <label>Upload Images:</label><br>
    <input type="file" name="images[]" multiple accept="image/*"><br><br>

    <button type="submit">Create Card</button>
  </form>
</body>
</html>

