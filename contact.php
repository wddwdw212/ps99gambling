<?php include 'layout/head.php'; ?>

<div class="container my-5 text-white">  <div class="row justify-content-center">
    <div class="col-md-8">
      <h2 class="mb-4">Contact Us</h2>
      <form action="contact.php" method="post">
        <div class="mb-3">
          <label for="name" class="form-label">Name:</label>
          <input type="text" id="name" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email:</label>
          <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="subject" class="form-label">Subject:</label>
          <input type="text" id="subject" name="subject" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="message" class="form-label">Message:</label>
          <textarea id="message" name="message" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Send Message</button>
      </form>
      <?php
      if (isset($_POST['submit'])) {
          $name = htmlspecialchars($_POST['name']);
          $email = htmlspecialchars($_POST['email']);
          $subject = htmlspecialchars($_POST['subject']);
          $message = htmlspecialchars($_POST['message']);
          $to = 'okmymanm@gmail.com';
          $headers = "From: " . $email . "\r\n" .
                     "Reply-To: " . $email . "\r\n" .
                     "Content-Type: text/plain; charset=UTF-8";
          $mailBody = "Name: $name\nEmail: $email\nSubject: $subject\nMessage:\n$message";
          if (mail($to, $subject, $mailBody, $headers)) {
              echo '<div class="alert alert-success mt-3" role="alert">Message sent successfully!</div>';
          } else {
              echo '<div class="alert alert-danger mt-3" role="alert">Failed to send message. Please try again later.</div>';
          }
      }
      ?>
    </div>
  </div>
</div>

<div class="container my-5 text-white">  <div class="row justify-content-center">
    <div class="col-md-8">
      <h2 class="mb-4">Legal Information</h2>
      <p><strong>Copyright Notice:</strong> All content on this website, including but not limited to text, images, and design, is copyrighted and protected under applicable copyright laws. Unauthorized use, reproduction, or distribution of any content is strictly prohibited.</p>
      <p><strong>Content Removal Request:</strong> If you own content that appears on this site and wish to have it removed, please contact us through the form above or via email. Provide specific details of the content and proof of ownership. We will review and take appropriate action as soon as possible.</p>
    </div>
  </div>
</div>

<?php include 'layout/foot.php'; ?>