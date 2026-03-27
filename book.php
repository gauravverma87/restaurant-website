<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $guests = $_POST['guests'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $message = $_POST['message'];

  // Email where you want to receive booking
  $to = "gauravverma68186@gmail.com";
  $subject = "New Table Booking";

  $body = "Name: $name\n";
  $body .= "Email: $email\n";
  $body .= "Phone: $phone\n";
  $body .= "Guests: $guests\n";
  $body .= "Date: $date\n";
  $body .= "Time: $time\n";
  $body .= "Message: $message\n";

  $headers = "From: $email";

  if(mail($to, $subject, $body, $headers)) {
    echo "Booking Successful!";
  } else {
    echo "Error sending booking.";
  }
}
?>