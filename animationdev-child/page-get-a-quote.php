<?php

if ( ! defined('ABSPATH') ) {
    exit;
}

get_header();

$quote_status = isset($_GET['quote_status']) ? sanitize_text_field(wp_unslash($_GET['quote_status'])) : '';
?>

<section class="quote-hero">

<div class="animationdev-container">

<span class="quote-tag">
START YOUR PROJECT
</span>

<h1>
Get A Free Quote
</h1>

<p>
Tell me about your project and I will help you create professional motion graphics, HTML5 banners, video ads, and creative digital solutions.
</p>

</div>

</section>



<section class="quote-wrapper">

<div class="animationdev-container quote-grid">


<!-- LEFT INFORMATION -->

<div class="quote-details">


<h2>
Let's Create Something Amazing
</h2>


<p>
Whether you need a single animation or a complete advertising campaign, I can help bring your ideas to life.
</p>



<div class="quote-services">


<div>
🎬
<span>
Motion Graphics
</span>
</div>


<div>
📢
<span>
HTML5 Banner Ads
</span>
</div>


<div>
🎥
<span>
Video Advertising
</span>
</div>


<div>
🎨
<span>
Creative Design
</span>
</div>


</div>



<div class="quote-trust">

<h3>
Why Work With AnimationDev?
</h3>

<ul>

<li>
✓ Professional Creative Experience
</li>

<li>
✓ Worldwide Remote Service
</li>

<li>
✓ Fast Communication
</li>

<li>
✓ High Quality Delivery
</li>

<li>
✓ NDA Available
</li>

</ul>


</div>


</div>





<!-- FORM -->

<div class="quote-form-box">


<h2>
Project Details
</h2>

<?php if ( 'sent' === $quote_status ) : ?>
<div class="quote-notice quote-notice-success" style="margin-bottom:20px;padding:15px 18px;border-radius:10px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;">
Thank you! Your quote request has been sent. We will get back to you shortly.
</div>
<?php elseif ( 'captcha' === $quote_status ) : ?>
<div class="quote-notice quote-notice-error" style="margin-bottom:20px;padding:15px 18px;border-radius:10px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;">
Captcha verification failed. Please try again.
</div>
<?php elseif ( 'error' === $quote_status ) : ?>
<div class="quote-notice quote-notice-error" style="margin-bottom:20px;padding:15px 18px;border-radius:10px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;">
Sorry, something went wrong sending your request. Please try again later.
</div>
<?php endif; ?>


<form 
method="post"
action="<?php echo esc_url( admin_url('admin-post.php') ); ?>"
enctype="multipart/form-data">
<input type="hidden" name="action" value="animationdev_quote_request">

<input 
type="text"
name="name"
placeholder="Your Name *"
required>


<input 
type="email"
name="email"
placeholder="Email Address *"
required>


<input 
type="text"
name="company"
placeholder="Company Name">


<input 
type="text"
name="website"
placeholder="Website">


<input 
type="text"
name="phone"
placeholder="Phone / WhatsApp">



<select name="service">

<option>
Select Service
</option>

<option>
Motion Graphics
</option>

<option>
HTML5 Banner Ads
</option>

<option>
Video Advertising
</option>

<option>
Creative Design
</option>

<option>
WordPress Development
</option>

</select>




<select name="budget">

<option>
Project Budget
</option>

<option>
Under £100
</option>

<option>
£100 - £500
</option>

<option>
£500 - £1000
</option>

<option>
£1000+
</option>

</select>




<textarea
name="message"
placeholder="Describe your project..."
rows="6"></textarea>



<label>
Upload Brief / Reference Files
</label>


<input 
type="file"
name="attachment">

<div class="quote-captcha">

<input 
type="hidden" 
name="recaptcha_response" 
id="recaptchaResponse">

</div>

<button type="submit">

Send Quote Request

</button>


</form>


</div>


</div>

</section>


<?php

get_footer();

?>
