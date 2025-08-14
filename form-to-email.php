<?php
if(!isset($_POST['submit']))
{
	//This page should not be accessed directly. Need to submit the form.
	echo "algo salió mal!";
}

$name = $_POST['name'];
$visitor_email = $_POST['email'];
$message = $_POST['message'];

//Validate first
if(empty($name)||empty($visitor_email)) 
{
    echo "Los campos de nombre y correo son obligatorios!";
    exit;
}

if(IsInjected($visitor_email))
{
    echo "email no válido";
    exit;
}

$email_from = 'info@pulpafruit.com';//<== update the email address
$email_subject = "Formulario Funky";
$email_body = "Has recibido un nuevo mensaje de $name.\n\n".
    "Este es el mensaje:\n\n $message";
    
$to = "info@pulpafruit.com";//<== update the email address
//Send the email!
mail($to,$email_subject,$email_body,"Responder a: " .$visitor_email);
//done. redirect to thank-you page.
header('Location: thank-you.html');


// Function to validate against any email injection attempts
function IsInjected($str)
{
  $injections = array('(\n+)',
              '(\r+)',
              '(\t+)',
              '(%0A+)',
              '(%0D+)',
              '(%08+)',
              '(%09+)'
              );
  $inject = join('|', $injections);
  $inject = "/$inject/i";
  if(preg_match($inject,$str))
    {
    return true;
  }
  else
    {
    return false;
  }
}
   
?> 