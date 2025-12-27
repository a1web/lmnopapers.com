<?php 
set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
require "global.php";

$page->title = "Contact - $site->name";
$page->description = "";
$page->id = "contactpage";
$page->keywords = "";
$page->add_javascript("http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js");
$page->add_javascript("http://ajax.microsoft.com/ajax/jquery.validate/1.6/jquery.validate.pack.js");
$page->add_stylesheet("/assets/styles/".$site->key.".css", "screen");

$mailsent = false;
$errormsg = "";
$name = "";
$emailaddress = "";
$phone = "";
$message = "";
$subject = "";
$body = "";
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'not set';

// $subject_options = array{
	// array{ "name" => "", "value" => "" },
	// array{ "name" => "Schedule Consultation", "value" => "schedule consultation" },
	// array{ "name" => "General Inquiry", "value" => "general inquiry" },
	// array{ "name" => "Other", "value" => "other" }
// }

if($_SERVER['REQUEST_METHOD'] == 'POST'){	
	// Validate name
	if(isset($_POST['name']) && trim($_POST['name']) != "" ) {
		$name = h(trim($_POST['name']));
	} else {
		$errormsg .= '<label class="error" generated="true" for="name">Enter your name.</label>';
	}
	
	// Validate emailaddress
	if(isset($_POST['emailaddress']) && trim($_POST['emailaddress']) != "") {
		$emailaddress = h(trim($_POST['emailaddress']));
		$from = $emailaddress;
		/*
		if ( !$validate->email( $emailaddress, array('check_domain' => 'true'))) {
		//if ( !$validate->email( $emailaddress )) {
		  $errormsg = '<label class="error" generated="true" for="emailaddress">Email address not valid.</label>';
		}*/	
	} else {
		$errormsg .= '<label class="error" generated="true" for="emailaddress">Enter your email address.</label>';
	}

	// Validate message
	if(isset($_POST['message']) && trim($_POST['message']) != "") {
		$message = h(trim($_POST['message']));
	} else {
		$errormsg .= '<label class="error" generated="true" for="message">Enter a message.</label>';
	}
	
	// Validate phone
	if(isset($_POST['phone']) && trim($_POST['phone']) != "") {
		$phone = h(trim($_POST['phone']));
	}	
	
	// Validate subject
	if(isset($_POST['subject']) && trim($_POST['subject']) != "") {
		$subject = h(trim($_POST['subject']));
	} else {
		$errormsg .= '<label class="error" generated="true" for="subject">Select a subject.</label>';
	}	

	if ( $errormsg == "" ) {
		$msg = new a1_message;

		$msg->add_key_value_pair("Name", $name);
		$msg->add_key_value_pair("Phone", $phone);
		$msg->add_key_value_pair("Email", "<a href='mailto:$emailaddress'>$emailaddress</a>");
		$msg->add_key_value_pair("Subject", $subject);
		$msg->add_key_value_pair("Message", $message);

		$msg->from = $emailaddress;
		$msg->to = $site->emailaddress;
		$msg->subject = $subject;

		$msg->send();
		
		$mailsent = true;
	//	if( $errormsg == ""){ header("Location:thankyou/"); }
			//} catch (Exception $e) {
			//echo $e->getMessage();
			//die;
		//	$errormsg .= "<label class='error' generated='true'>An error has occurred. Please call $site_phone instead.</label>";
		//}
	// } else {
		// die($errormsg);
	}
}

?>
<?php $page->prolog(); ?>
<div id="header_container">
<?php include "header.php"; ?>
</div>

<div id="content_container" class="colmask fullwidth">
	<div id="content" class="col1">
		<h1>Contact <?php echo h($site->name); ?></h1>
<?php 
if($_SERVER['REQUEST_METHOD'] == 'POST'&&$mailsent){ 
	echo("<p>Thank you for contacting $site->name.</p>");
} else {
?>
		<form id="contactform" method="post" action="">
			<fieldset>
				<legend>Contact Form</legend>
				<p>Please provide your comments below.</p>
				<p>
					<label for="name">Name: <span>*</span></label>
					<input id="name" name="name" maxlength="70" value="<?php echo $name; ?>" />
				</p>	
				<p>

					<label for="emailaddress">Email: <span>*</span></label>
					<input id="emailaddress" name="emailaddress" maxlength="70" value="<?php echo $emailaddress; ?>" />
				</p>
				<p>
					<label for="phone">Phone:</label>
					<input id="phone" name="phone" maxlength="15" value="<?php echo $phone; ?>" />
				</p>
				<p>
					<label for="subject">Subject: <span>*</span></label>
					<select id="subject" name="subject">
						<option value=''></option>
						<option value='interested in schedule an appointment'>Schedule Appointment</option>
						<option value='general inquiry'>General Inquiry</option>
						<option value='other'>Other</option>
					</select>
				</p>
				<p>
					<label for="message">Message: <span>*</span></label>
					<textarea id="message" name="message" cols="80" rows="5"><?php echo $message; ?></textarea>
				 </p>
				<input type="submit" value="Send" />
				<div class="errorsummary"></div>
			</fieldset>
		</form>
<script type="text/javascript">
<!--
$(document).ready(function() {
	$("#name").focus();
	$("#contactform").validate({
		rules: {
			name: {
				required: true,
				minlength: 2
			},
			emailaddress: {
				required: true,
				email: true
			},
			subject: {
				required: true
			},
			message: {
				required: true,
				minlength: 2
			}
		},
		messages: { 
					name: "Enter your name.",
					emailaddress: "Enter your email address.",
					subject: "Choose why you are contacting <?php echo $site->name; ?>.",
					message: "Enter your reason for contacting <?php echo $site->name; ?>."
		}
	});
});
//-->
</script>
<?php } ?>
		<div class="breadcrumbs">
			<ol>
				<li><a href="/">Home</a> > </li>
				<li>Contact</li>
			</ol>		
		</div>
	</div>
</div>

<div id="footer_container">	
<?php include "footer.php"; ?>
</div>
<?php $page->epilog(); ?>