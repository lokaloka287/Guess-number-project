<!DOCTYPE html>
<html>
<body>
  <h1>Devine le nombre !</h1>
  <form method="POST">
    <input type="number" name="guess" placeholder="Entre un nombre">
    <input type="submit" value="Essayer !">
  </form>
  <?php
    include 'function.php';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $number = $_POST['guess'];
      check_guess($number);
    }
  ?>
</body>
</html>
