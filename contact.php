<?php include("includes/header.php"); ?>

<?php
$success = "";
$error = "";

if(isset($_POST['send_message'])){

$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$phone = htmlspecialchars($_POST['phone']);
$message = htmlspecialchars($_POST['message']);

$to = "sarahdoememorialacademy@gmail.com";
$subject = "Website Contact Message";

$body = "
Name: $name
Email: $email
Phone: $phone

Message:
$message
";

$headers = "From: $email";

if(mail($to,$subject,$body,$headers)){
$success = "Your message has been sent successfully.";
}else{
$error = "Something went wrong. Please try again.";
}

}
?>


<!-- HERO -->
<section class="contact-hero d-flex align-items-center">
<div class="container text-center text-white" data-aos="fade-up">
<h1 class="display-4 fw-bold">Contact Us</h1>
<p class="lead">We would love to hear from you</p>
</div>
</section>


<!-- CONTACT INFO -->
<section class="py-5">
<div class="container">

<div class="text-center mb-5" data-aos="fade-down">
<h2 class="section-title">Get In Touch</h2>
<p class="text-muted">Sarah Doe Memorial Academy</p>
</div>

<div class="row g-4 text-center">

<div class="col-md-4" data-aos="flip-left" data-aos-delay="100">
<div class="contact-card">
<h5>Address</h5>
<p>New Georgia Gulf Community<br>
Montserrado County, Liberia</p>
</div>
</div>

<div class="col-md-4">
<div class="contact-card">
<h5>Phone</h5>
<p>0776061890<br>0555894933</p>
</div>
</div>

<div class="col-md-4">
<div class="contact-card">
<h5>Email</h5>
<p>info@sdma.org</p>
</div>
</div>

</div>

</div>
</section>



<!-- CONTACT FORM -->
<section class="bg-light py-5">
<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8" data-aos="fade-up" data-aos-delay="300">

<h2 class="section-title text-center mb-4">Send Us a Message</h2>

<?php if($success!=""){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<?php if($error!=""){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="row g-3">

<div class="col-md-6">
<input type="text" name="name" class="form-control" placeholder="Your Name" required>
</div>

<div class="col-md-6">
<input type="email" name="email" class="form-control" placeholder="Your Email" required>
</div>

<div class="col-md-12">
<input type="text" name="phone" class="form-control" placeholder="Phone Number">
</div>

<div class="col-md-12">
<textarea name="message" rows="5" class="form-control" placeholder="Write your message..." required></textarea>
</div>

<div class="col-md-12 text-center">
<button type="submit" name="send_message" class="btn btn-gold btn-lg">
Send Message
</button>
</div>

</div>

</form>

</div>

</div>

</div>
</section>



<!-- GOOGLE MAP -->
<section class="py-5">
<div class="container">

<div class="text-center mb-4" data-aos="fade-down">
<h2 class="section-title">Find Us</h2>
</div>

<div class="map-responsive" data-aos="zoom-in" data-aos-delay="200">

<iframe
src="https://www.google.com/maps?q=Montserrado%20County%20Liberia&output=embed"
width="100%"
height="400"
style="border:0;"
allowfullscreen=""
loading="lazy">
</iframe>

</div>

</div>
</section>


<?php include("includes/footer.php"); ?>