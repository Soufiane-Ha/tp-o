<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['name'])) {

    $email = $_POST['email'];
    $name = $_POST['name'];


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address.";
        exit;
    }
    if (!filter_var($name)) {
        echo "Invalid name.";
        exit;
    }
    sendEmail($email, $name);
}

function sendEmail($email, $name)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dshammadi@gmail.com';
        $mail->Password = 'ayyj xluq oohe aple';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('dshammadi@gmail.com');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'E S D shop';
        $mail->Body = '
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
           <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
           <meta name="viewport" content="width=device-width, initial-scale=1.0" />
       
       </head>
       
       <body style="margin: 0; padding: 0;">
           <table align="center" border="0" cellpadding="0" cellspacing="0" width="90%"
               style="border-collapse: collapse; border: 30px solid #e7e7e7;">
               <tbody style="padding:0px 30px; display: block;">
                   <tr>
                       <td height="42"
                           style="padding: 10px 0 4px 24px; color: #000000; font-family: Honeywell Sans Web; font-weight: 800; font-size: 26px;">
                           <b>Hi ' . $name . '!</b>
                       </td>
                   </tr>
                   <tr>
                       <td
                           style="padding:1px 24px 22px; color:#606060; font-size:14px; font-family: HoneywellSansWeb-Medium, Arial; line-height: 1.5;">
                           Products you may like.
                       </td>
       
                   </tr>
                   <tr>
                       <div class="product">
            <img src="https://www.esdjamaa.elementfx.com/img/products/675a0c79c3574.jpg" alt="Product 1" style="width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;">
            <div class="product-info">
                <h2>حقيبة صغيرة</h2>
                <p class="price">prix:1500DA </p>
                <a href="https://www.esdjamaa.elementfx.com/product/show_product.php" style=" display: inline-block;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 10px;">شراء الآن</a>
               </div>
                </div>

                   <div class="product">
            <img src="https://www.esdjamaa.elementfx.com/img/products/67714f9a53858.png" alt="Product 1" style="width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;">
            <div class="product-info">
                <h2>بذلة رياضية</h2>
                <p class="price">prix:9800DA </p>
                <a href="https://www.esdjamaa.elementfx.com/product/show_product.php" style=" display: inline-block;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 10px;">شراء الآن</a>
               </div>
                </div>
                   </tr>
       
                   <tr>
                       <td
                           style="padding:18px 0px 50px 25px; color:#606060; font-size:14px; font-family: HoneywellSansWeb-Medium, Arial; line-height: 20px;  text-align: left;">
                           Need help? Contact Customer support. <br>
                           email us at <a href="mailto:dshammadi@gmail.com"
                               style="color:#0889c4; font-family: HoneywellSansWeb-Medium, Arial, Helvetica, sans-serif; text-decoration:none">dshammadi@gmail.com</a>
                           <br><br>
       
                       </td>
                   </tr>
               </tbody>
               <tr>
                   <td
                       style="padding:28px 0 0; color: #606060; font-family: HoneywellSansWeb-Medium, Arial; font-size: 12px; background-color: #e7e7e7;">
                       &copy; Entente Sportif Djamaa (ESD) Inc. All Rights Reserved<br><br>
                       The content of this message, together with any attachments, are intended only for the use of the
                       person(s) to which they are addressed and may contain confidential and/or privileged information.
                       Further, any information herein is confidential and protected by law. It is unlawful for unauthorized
                       persons to use, review, copy, disclose, or disseminate confidential information. If you are not the
                       intended recipient, immediately advise the sender and delete this message and any attachments. Any
                       distribution, or copying of this message, or any attachment, is prohibited.
                   </td>
               </tr>
           </table>
       </body>
       </html>
        ';

        $mail->send();
    } catch (Exception $e) {
        echo "The message could not be sent. mistake:{$mail->ErrorInfo}";
    }

}

?>
<style>
    form {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    form input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }

    form input[type="text"]:focus {
        border-color: #007bff;
        outline: none;
    }

    form input[type="submit"] {
        width: 100%;
        padding: 10px;
        background: #007bff;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s;
    }

    form input[type="submit"]:hover {
        background: #0056b3;
    }

    form label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    form {
        text-align: center;
    }
</style>
<form action="" method="post">
<h3>Producat</h3>

    Name:
    <input type="text" name="name" id="">
    Email:
    <input type="text" name="email" id="">
    <input type="submit" value="Send">
</form>