<?php
  $firstName = $lastName = $email = $password = $day = $month = $year = $gender = $country = $about = "";
  $errors = [];
  $success = "";

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["reset"])) {
      $firstName = $lastName = $email = $password = $day = $month = $year = $gender = $country = $about = "";
      $errors = [];
      $success = "";
    } else {
      // First name
      $firstName = trim($_POST['firstName']);
      if (strlen($firstName) < 2 || strlen($firstName) > 30) {
        $errors['firstName'] = "First name must be 2-30 characters.";
      }

      // Last name
      $lastName = trim($_POST['lastName']);
      if (strlen($lastName) < 2 || strlen($lastName) > 30) {
        $errors['lastName'] = "Last name must be 2-30 characters.";
      }

      // Email
      $email = trim($_POST['email']);
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
      }

      // Password
      $password = $_POST['password'];
      if (strlen($password) < 2 || strlen($password) > 30) {
        $errors['password'] = "Password must be 2-30 characters.";
      }

      // Birthday
      $day = $_POST['day'];
      $month = $_POST['month'];
      $year = $_POST['year'];
      if (empty($day) || empty($month) || empty($year)) {
        $errors['birthday'] = "Please select a valid birthday.";
      }

      // Gender
      if (empty($_POST['gender'])) {
        $errors['gender'] = "Please select a gender.";
      } else {
        $gender = $_POST['gender'];
      }

      // Country
      $country = $_POST['country'];
      if (empty($country)) {
        $errors['country'] = "Please select a country.";
      }

      // About
      $about = trim($_POST['about']);
      if (strlen($about) > 10000) {
        $errors['about'] = "About section must be less than 10000 characters.";
      }

      // Complete
      if (empty($errors)) {
        $success = "Complete!";
      }
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Member Registration Form</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-lg">
    <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">Member Registration Form</h1>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
      <!-- First Name -->
      <label for="firstName" class="block mb-2 font-semibold">First Name</label>
      <input type="text" name="firstName" value="<?php echo htmlspecialchars($firstName); ?>" class="border w-full p-2 rounded mb-1">
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['firstName'] ?? ''; ?></p>

      <!-- Last Name -->
      <label for="lastName" class="block mb-2 font-semibold">Last Name</label>
      <input type="text" name="lastName" value="<?php echo htmlspecialchars($lastName); ?>" class="border w-full p-2 rounded mb-1">
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['lastName'] ?? ''; ?></p>

      <!-- Email -->
      <label for="email" class="block mb-2 font-semibold">Email</label>
      <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>" class="border w-full p-2 rounded mb-1">
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['email'] ?? ''; ?></p>

      <!-- Password -->
      <label for="password" class="block mb-2 font-semibold">Password</label>
      <input type="password" name="password" value="<?php echo htmlspecialchars($password); ?>" class="border w-full p-2 rounded mb-1">
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['password'] ?? ''; ?></p>

      <!-- Birthday -->
      <label class="block mb-2 font-semibold">Birthday</label>
      <div class="flex space-x-2 mb-3">
        <select name="day" class="border p-2 rounded w-1/3">
          <option value="">Day</option>
          <?php for ($i = 1; $i <= 31; $i++) echo "<option " . ($day == $i ? "selected" : "") . ">$i</option>"; ?>
        </select>
        <select name="month" class="border p-2 rounded w-1/3">
          <option value="">Month</option>
          <?php for ($i = 1; $i <= 12; $i++) echo "<option " . ($month == $i ? "selected" : "") . ">$i</option>"; ?>
        </select>
        <select name="year" class="border p-2 rounded w-1/3">
          <option value="">Year</option>
          <?php for ($i = 1900; $i <= date("Y"); $i++) echo "<option " . ($year == $i ? "selected" : "") . ">$i</option>"; ?>
        </select>
      </div>
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['birthday'] ?? ''; ?></p>

      <!-- Gender -->
      <label class="block mb-2 font-semibold">Gender</label>
      <div class="flex items-center gap-4 mb-3">
        <label><input type="radio" name="gender" value="male" <?php if ($gender == "male") echo "checked"; ?>> Male</label>
        <label><input type="radio" name="gender" value="female" <?php if ($gender == "female") echo "checked"; ?>> Female</label>
        <label><input type="radio" name="gender" value="other" <?php if ($gender == "other") echo "checked"; ?>> Other</label>
      </div>
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['gender'] ?? ''; ?></p>

      <!-- Country -->
      <label class="block mb-2 font-semibold">Country</label>
      <select name="country" class="border w-full p-2 rounded mb-3">
        <option value="">Select country</option>
        <?php
        $countries = ["Vietnam", "Australia", "United States", "India", "Other"];
        foreach ($countries as $c) {
          $selected = ($country == $c) ? "selected" : "";
          echo "<option $selected>$c</option>";
        }
        ?>
      </select>
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['country'] ?? ''; ?></p>

      <!-- About -->
      <label for="about" class="block mb-2 font-semibold">About</label>
      <textarea name="about" class="border w-full p-2 rounded mb-1" rows="4"><?php echo htmlspecialchars($about); ?></textarea>
      <p class="text-red-500 text-sm mb-3"><?php echo $errors['about'] ?? ''; ?></p>

      <div class="flex justify-between mt-4">
        <button type="submit" name="reset" value="1" class="bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded">Reset</button>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">Submit</button>
      </div>
    </form>

    <?php if (!empty($success)) echo "<p class='text-green-600 font-semibold text-center mt-4'>$success</p>"; ?>
  </div>
</body>
</html>